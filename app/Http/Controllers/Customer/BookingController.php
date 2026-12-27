<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use Carbon\Carbon;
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
            ->with(['package', 'photographer.user', 'payments'])
            ->where('user_id', $request->user()->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->input('search'));
                $q->where('booking_code', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statuses' => Booking::STATUS_LABELS,
        ]);
    }

    public function create(Request $request): View
    {
        $packages = Package::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $photographers = Photographer::query()
            ->with(['user:id,name', 'packages:id'])
            ->where('is_active', true)
            ->get()
            ->sortBy(fn (Photographer $p) => $p->user->name)
            ->values();

        return view('bookings.create', [
            'packages' => $packages,
            'photographers' => $photographers,
            'selectedPackageId' => old('package_id', $request->integer('package') ?: null),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $package = Package::whereKey($validated['package_id'])->where('is_active', true)->firstOrFail();

        $start = Carbon::createFromFormat('Y-m-d H:i', $validated['shoot_date'].' '.$validated['start_time']);
        $end = $start->copy()->addHours($package->duration_hours);
        $openAt = $start->copy()->setTime(Booking::OPEN_HOUR, 0, 0);
        $closeAt = $start->copy()->setTime(Booking::CLOSE_HOUR, 0, 0);

        if ($start->lt($openAt) || $end->gt($closeAt)) {
            throw ValidationException::withMessages([
                'start_time' => 'Jam pemotretan harus berada di antara 06:00 dan 22:00 WIB sesuai durasi paket.',
            ]);
        }

        $booking = DB::transaction(function () use ($request, $validated, $package, $start, $end) {
            $photographer = Photographer::whereKey($validated['photographer_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $photographer->packages()->whereKey($package->id)->exists()) {
                throw ValidationException::withMessages([
                    'photographer_id' => 'Fotografer terpilih tidak melayani paket tersebut.',
                ]);
            }

            if (Booking::hasScheduleConflict(
                $photographer->id,
                $start->toDateString(),
                $start->format('H:i:s'),
                $end->format('H:i:s'),
            )) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal fotografer sudah terisi pada tanggal dan jam yang beririsan.',
                ]);
            }

            return Booking::create([
                'booking_code' => Booking::generateCode(),
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'photographer_id' => $photographer->id,
                'shoot_date' => $start->toDateString(),
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'location' => trim($validated['location']),
                'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
                'total_price' => $package->price,
                'dp_amount' => Booking::calculateDp($package->price),
                'status' => Booking::STATUS_PENDING_PAYMENT,
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat. Silakan lanjutkan unggah bukti pembayaran DP.');
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $booking->load(['package', 'photographer.user', 'payments' => fn ($q) => $q->latest(), 'payments.verifier:id,name']);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $cancelled = DB::transaction(function () use ($booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canBeCancelledByCustomer()) {
                return false;
            }

            $locked->update(['status' => Booking::STATUS_CANCELLED]);

            return true;
        });

        if (! $cancelled) {
            return redirect()
                ->route('bookings.show', $booking)
                ->with('error', 'Pemesanan tidak dapat dibatalkan karena sudah diproses atau dibayar.');
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}
