<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route(Route::has('admin.dashboard') ? 'admin.dashboard' : 'admin.paket-jasa.index');
        }

        if ($user->isPhotographer()) {
            $photographer = $user->photographer;
            $upcomingBookings = $photographer
                ? Booking::query()
                    ->with(['user', 'package'])
                    ->where('photographer_id', $photographer->id)
                    ->where('status', '!=', Booking::STATUS_CANCELLED)
                    ->orderBy('shoot_date')
                    ->orderBy('start_time')
                    ->limit(5)
                    ->get()
                : collect();

            $stats = [
                'total' => $photographer ? Booking::where('photographer_id', $photographer->id)->count() : 0,
                'confirmed' => $photographer
                    ? Booking::where('photographer_id', $photographer->id)->where('status', Booking::STATUS_CONFIRMED)->count()
                    : 0,
                'completed' => $photographer
                    ? Booking::where('photographer_id', $photographer->id)->where('status', Booking::STATUS_COMPLETED)->count()
                    : 0,
            ];

            return view('dashboard.photographer', compact('photographer', 'upcomingBookings', 'stats'));
        }

        $bookings = Booking::query()
            ->with(['package', 'photographer.user', 'payments'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total' => Booking::where('user_id', $user->id)->count(),
            'pending' => Booking::where('user_id', $user->id)->where('status', Booking::STATUS_PENDING_PAYMENT)->count(),
            'active' => Booking::where('user_id', $user->id)
                ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_SHOT_DONE, Booking::STATUS_DELIVERED])
                ->count(),
            'completed' => Booking::where('user_id', $user->id)->where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        return view('dashboard.customer', compact('bookings', 'stats'));
    }
}
