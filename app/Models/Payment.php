<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reservation_id',
        'payment_type',
        'amount',
        'proof_file',
        'notes',
        'status',
        'verified_at',
        'verified_by',
    ];

    /**
     * Get attributes to cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Associated reservation.
     *
     * @return BelongsTo<Reservation, $this>
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * User who verified the payment.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifiedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Status badge styling classes.
     *
     * @return array{badge: string, text: string}
     */
    public function getStatusStyleAttribute(): array
    {
        return match ($this->status) {
            'VERIFIED' => [
                'badge' => 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30',
                'text' => 'Terverifikasi (VERIFIED)',
            ],
            'UNVERIFIED' => [
                'badge' => 'bg-amber-500/15 text-amber-400 border border-amber-500/30',
                'text' => 'Menunggu Verifikasi (UNVERIFIED)',
            ],
            'REJECTED' => [
                'badge' => 'bg-rose-500/15 text-rose-400 border border-rose-500/30',
                'text' => 'Ditolak (REJECTED)',
            ],
            default => [
                'badge' => 'bg-zinc-700/30 text-zinc-300 border border-zinc-600/30',
                'text' => $this->status,
            ],
        };
    }

    /**
     * URL to the payment proof image/document.
     */
    public function getProofUrlAttribute(): ?string
    {
        if (! $this->proof_file) {
            return null;
        }

        if (filter_var($this->proof_file, FILTER_VALIDATE_URL)) {
            return $this->proof_file;
        }

        if (Storage::disk('public')->exists($this->proof_file) || file_exists(public_path('storage/'.$this->proof_file))) {
            return asset('storage/'.$this->proof_file);
        }

        if (file_exists(public_path($this->proof_file))) {
            return asset($this->proof_file);
        }

        return null;
    }

    /**
     * Check if the proof file is an image.
     */
    public function getIsImageProofAttribute(): bool
    {
        if (! $this->proof_file) {
            return false;
        }

        $extension = strtolower(pathinfo($this->proof_file, PATHINFO_EXTENSION));

        return in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
    }
}
