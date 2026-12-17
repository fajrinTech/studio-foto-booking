<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['user:id,name,phone', 'package:id,name', 'photographer.user:id,name', 'payments'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->input('search'));
                $q->where(function ($nested) use ($search) {
                    $nested->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('shoot_date'), fn ($q) => $q->whereDate('shoot_date', $request->input('shoot_date')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => Booking::STATUS_LABELS,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load([
            'user:id,name,email,phone',
            'package',
            'photographer.user:id,name',
            'payments' => fn ($q) => $q->latest(),
            'payments.verifier:id,name',
        ]);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'nextStatuses' => $booking->allowedNextStatuses(),
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $target = $request->validated('status');

        DB::transaction(function () use ($booking, $target) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canTransitionTo($target)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status dari '.$locked->statusLabel().' ke '.(Booking::STATUS_LABELS[$target] ?? $target).' tidak diizinkan.',
                ]);
            }

            $locked->update(['status' => $target]);
        });

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', 'Status pemesanan diperbarui menjadi '.(Booking::STATUS_LABELS[$target] ?? $target).'.');
    }
}
