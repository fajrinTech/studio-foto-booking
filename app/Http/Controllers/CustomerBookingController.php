<?php

namespace App\Http\Controllers;

use App\Models\PhotoBooking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerBookingController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $email = $validated['email'] ?? null;
        $bookings = $email
            ? PhotoBooking::query()->where('customer_email', $email)->orderByDesc('shoot_at')->get()
            : collect();

        return view('customer.index', [
            'email' => $email,
            'bookings' => $bookings,
            'totalPrice' => $bookings->sum('total_price'),
        ]);
    }
}
