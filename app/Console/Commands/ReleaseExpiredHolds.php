<?php

namespace App\Console\Commands;

use App\Models\CalendarSchedule;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[Signature('app:release-expired-holds')]
#[Description('Release calendar dates with PENDING_HOLD status that have exceeded the 24-hour hold window')]
class ReleaseExpiredHolds extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memeriksa jadwal kalender berstatus PENDING_HOLD yang kedaluwarsa (> 24 jam)...');

        $cutoffTime = Carbon::now()->subHours(24);

        $expiredSchedules = CalendarSchedule::query()
            ->where('status', 'PENDING_HOLD')
            ->where(function ($query) use ($cutoffTime) {
                $query->where('updated_at', '<=', $cutoffTime)
                    ->orWhereHas('reservation', function ($rq) use ($cutoffTime) {
                        $rq->where('created_at', '<=', $cutoffTime)
                            ->where('status', 'PENDING');
                    });
            })
            ->get();

        if ($expiredSchedules->isEmpty()) {
            $this->info('Tidak ada slot PENDING_HOLD yang kedaluwarsa.');

            return Command::SUCCESS;
        }

        $releasedCount = 0;

        foreach ($expiredSchedules as $schedule) {
            DB::transaction(function () use ($schedule, &$releasedCount) {
                // If associated with a pending reservation, mark reservation as CANCELLED
                if ($schedule->reservation_id) {
                    $reservation = Reservation::find($schedule->reservation_id);
                    if ($reservation && $reservation->status === 'PENDING') {
                        $reservation->update([
                            'status' => 'CANCELLED',
                            'special_requests' => trim(($reservation->special_requests ?? '').' [Sistem: Dibatalkan otomatis karena melewati batas waktu hold 24 jam]'),
                        ]);
                    }
                }

                $dateStr = $schedule->schedule_date;
                $session = $schedule->session;

                $schedule->update([
                    'status' => 'AVAILABLE',
                    'blocked_reason' => null,
                    'reservation_id' => null,
                ]);

                $releasedCount++;
                Log::info("Slot kalender {$dateStr} sesi {$session} telah dilepas kembali ke AVAILABLE (expired 24h hold).");
            });
        }

        $this->info("Berhasil melepaskan {$releasedCount} slot kalender yang kedaluwarsa kembali menjadi AVAILABLE.");

        return Command::SUCCESS;
    }
}
