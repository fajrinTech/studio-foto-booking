<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'packages' => Package::count(),
            'photographers' => Photographer::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'bookings' => Booking::count(),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'verified_revenue' => (int) Payment::where('status', Payment::STATUS_APPROVED)->sum('amount'),
        ];

        $pendingPayments = Payment::query()
            ->with(['booking.user:id,name', 'booking.package:id,name'])
            ->where('status', Payment::STATUS_PENDING)
            ->latest()
            ->limit(5)
            ->get();

        $recentBookings = Booking::query()
            ->with(['user:id,name', 'package:id,name', 'photographer.user:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingPayments', 'recentBookings'));
    }
}
