<?php

namespace App\Http\Controllers;

use App\Models\PhotoBooking;
use App\Models\PhotoPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingRequestController extends Controller
{
    public function create(Request $request): View
    {
        return view('booking.create', [
            'packages' => PhotoPackage::query()->where('is_active', true)->orderBy('price')->get(),
            'selectedPackage' => $request->query('package'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:160'],
            'customer_email' => ['required', 'email', 'max:255'],
            'package_id' => ['required', 'integer', 'exists:photo_packages,id'],
            'shoot_date' => ['required', 'date', 'after_or_equal:today'],
            'shoot_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $package = PhotoPackage::query()->where('is_active', true)->findOrFail($validated['package_id']);
        $shootAt = $validated['shoot_date'].' '.$validated['shoot_time'];

        PhotoBooking::create([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'package_name' => $package->name,
            'total_price' => $package->price,
            'payment_status' => 'Belum Bayar',
            'payment_note' => 'Permintaan booking diterima. Tim studio akan menghubungi Anda untuk konfirmasi.',
            'customer_note' => $validated['notes'] ?? null,
            'shoot_at' => $shootAt,
            'location' => $validated['location'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('customer.bookings', ['email' => $validated['customer_email']])
            ->with('success', 'Permintaan booking berhasil dikirim. Tim studio akan menghubungi Anda untuk konfirmasi.');
    }
}
