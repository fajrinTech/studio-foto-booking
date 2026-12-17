<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyPaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with(['booking.user:id,name', 'booking.package:id,name', 'verifier:id,name'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->input('search'));
                $q->whereHas('booking', function ($b) use ($search) {
                    $b->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statuses' => Payment::STATUS_LABELS,
        ]);
    }

    public function verify(VerifyPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $decision = $request->validated('decision');
        $reason = $request->validated('rejection_reason');

        DB::transaction(function () use ($request, $payment, $decision, $reason) {
            $lockedBooking = Booking::whereKey($payment->booking_id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== Payment::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'decision' => 'Pembayaran ini sudah diverifikasi sebelumnya.',
                ]);
            }

            if ($decision === Payment::STATUS_APPROVED && $lockedBooking->status === Booking::STATUS_CANCELLED) {
                throw ValidationException::withMessages([
                    'decision' => 'Tidak dapat menerima pembayaran untuk pemesanan yang sudah dibatalkan.',
                ]);
            }

            $lockedPayment->update([
                'status' => $decision,
                'rejection_reason' => $decision === Payment::STATUS_REJECTED ? trim((string) $reason) : null,
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            if ($decision === Payment::STATUS_APPROVED && $lockedBooking->status === Booking::STATUS_PENDING_PAYMENT) {
                $lockedBooking->update(['status' => Booking::STATUS_CONFIRMED]);
            }
        });

        $message = $decision === Payment::STATUS_APPROVED
            ? 'Pembayaran diterima. Status pemesanan diperbarui bila masih menunggu pembayaran.'
            : 'Pembayaran ditolak beserta alasan. Pelanggan dapat mengunggah ulang bukti transfer.';

        return redirect()
            ->route('admin.bookings.show', $payment->booking_id)
            ->with('success', $message);
    }
}
