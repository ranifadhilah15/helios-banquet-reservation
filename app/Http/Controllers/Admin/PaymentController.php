<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Display a listing of payment transactions.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Payment::with(['reservation.customer', 'verifiedByUser'])->latest();

        if ($status && in_array($status, ['UNVERIFIED', 'VERIFIED', 'REJECTED'])) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    /**
     * Verify or reject a payment.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:VERIFIED,REJECTED,UNVERIFIED'],
        ]);

        $payment = Payment::findOrFail($id);
        $newStatus = $request->input('status');

        $payment->status = $newStatus;
        if ($newStatus === 'VERIFIED') {
            $payment->verified_at = Carbon::now();
            $payment->verified_by = Auth::id();
        } else {
            $payment->verified_at = null;
            $payment->verified_by = null;
        }
        $payment->save();

        return redirect()->back()
            ->with('success', "Status pembayaran DP berhasil diubah menjadi {$newStatus}.");
    }

    /**
     * Store manual payment recorded by admin with optional proof photo.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'reservation_id' => ['required', 'exists:reservations,id'],
            'payment_type' => ['required', 'in:DOWN_PAYMENT,FULL_PAYMENT'],
            'amount' => ['required', 'numeric', 'min:100000'],
            'proof_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'proof_file' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $proofFilePath = null;
        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $filename = 'proof_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $proofFilePath = $file->storeAs('payments', $filename, 'public');
        } elseif ($request->filled('proof_file')) {
            $proofFilePath = $request->input('proof_file');
        }

        $notes = $request->input('notes') ?? $request->input('proof_file');

        Payment::create([
            'reservation_id' => $request->input('reservation_id'),
            'payment_type' => $request->input('payment_type'),
            'amount' => $request->input('amount'),
            'proof_file' => $proofFilePath,
            'notes' => $notes,
            'status' => 'VERIFIED',
            'verified_at' => Carbon::now(),
            'verified_by' => Auth::id(),
        ]);

        return redirect()->back()
            ->with('success', 'Pembayaran dan bukti transfer berhasil dicatat serta diverifikasi.');
    }

    /**
     * Upload or update proof image for an existing payment.
     */
    public function uploadProof(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = Payment::findOrFail($id);

        if ($request->hasFile('proof_image')) {
            if ($payment->proof_file && Storage::disk('public')->exists($payment->proof_file)) {
                Storage::disk('public')->delete($payment->proof_file);
            }

            $file = $request->file('proof_image');
            $filename = 'proof_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $payment->proof_file = $file->storeAs('payments', $filename, 'public');
        }

        if ($request->filled('notes')) {
            $payment->notes = $request->input('notes');
        }

        $payment->save();

        return redirect()->back()
            ->with('success', 'Foto bukti pembayaran berhasil disimpan.');
    }
}
