<?php

namespace App\Http\Controllers;

use App\Models\PhotoBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PhotographerBookingController extends Controller
{
    public function index(): View
    {
        $bookings = PhotoBooking::query()->orderBy('shoot_at')->paginate(10);

        return view('photographer.index', [
            'bookings' => $bookings,
            'todayCount' => PhotoBooking::whereDate('shoot_at', today())->count(),
            'inProgressCount' => PhotoBooking::whereIn('status', ['Sedang Pemotretan', 'Editing'])->count(),
            'sentCount' => PhotoBooking::whereNotNull('result_sent_at')->count(),
        ]);
    }

    public function updateStatus(Request $request, PhotoBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', PhotoBooking::STATUSES)],
        ]);

        $currentIndex = array_search($booking->status, PhotoBooking::STATUSES, true);
        $nextIndex = array_search($validated['status'], PhotoBooking::STATUSES, true);

        if ($currentIndex === false || $nextIndex !== $currentIndex + 1) {
            return back()->withErrors(['status' => 'Status hanya dapat dimajukan satu tahap.'])->withInput();
        }

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pemotretan '.$booking->customer_name.' berhasil diperbarui.');
    }

    public function sendResult(Request $request, PhotoBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'result_url' => ['nullable', 'required_without:result_file', 'url', 'max:2048'],
            'result_file' => ['nullable', 'required_without:result_url', 'file', 'mimes:jpg,jpeg,png,zip,pdf', 'max:20480'],
        ], [
            'result_url.required_without' => 'Masukkan link atau pilih file hasil foto.',
            'result_file.required_without' => 'Pilih file hasil foto atau masukkan link.',
        ]);

        $data = ['result_url' => $validated['result_url'] ?? null];
        if ($request->hasFile('result_file')) {
            $data['result_file'] = $request->file('result_file')->store('photo-results', 'public');
        }
        $data['result_sent_at'] = now();
        $booking->update($data);

        return back()->with('success', 'Hasil foto untuk '.$booking->customer_name.' berhasil ditandai terkirim.');
    }
}
