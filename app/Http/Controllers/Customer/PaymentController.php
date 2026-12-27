<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $type = $request->validated('type');

        DB::transaction(function () use ($request, $booking, $type) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, [Booking::STATUS_CANCELLED, Booking::STATUS_COMPLETED], true)) {
                throw ValidationException::withMessages([
                    'type' => 'Pemesanan sudah selesai atau dibatalkan.',
                ]);
            }

            $remaining = $locked->remainingAmount();
            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'type' => 'Tagihan pemesanan ini sudah lunas.',
                ]);
            }

            $hasBlockingSameType = $locked->payments()
                ->where('type', $type)
                ->whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_APPROVED])
                ->exists();

            if ($hasBlockingSameType) {
                throw ValidationException::withMessages([
                    'type' => 'Bukti pembayaran untuk jenis ini masih menunggu verifikasi atau sudah diterima.',
                ]);
            }

            if ($type === Payment::TYPE_FINAL) {
                $hasPendingDp = $locked->payments()
                    ->where('type', Payment::TYPE_DP)
                    ->where('status', Payment::STATUS_PENDING)
                    ->exists();

                if ($hasPendingDp) {
                    throw ValidationException::withMessages([
                        'type' => 'Tunggu verifikasi bukti DP yang sedang diperiksa sebelum mengirim pelunasan.',
                    ]);
                }

                $amount = $remaining;
            } else {
                if ($remaining < $locked->dp_amount) {
                    throw ValidationException::withMessages([
                        'type' => 'Pilih pelunasan untuk menyelesaikan sisa tagihan.',
                    ]);
                }

                $amount = $locked->dp_amount;
            }

            $path = $request->file('proof')->store('payment-proofs', 'public');

            Payment::create([
                'booking_id' => $locked->id,
                'type' => $type,
                'amount' => $amount,
                'proof_path' => $path,
                'status' => Payment::STATUS_PENDING,
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }
}
