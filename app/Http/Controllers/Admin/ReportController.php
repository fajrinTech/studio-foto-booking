<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        $startDate = $request->validated('start_date') ?? now()->startOfMonth()->toDateString();
        $endDate = $request->validated('end_date') ?? now()->endOfMonth()->toDateString();

        $startAt = Carbon::parse($startDate)->startOfDay();
        $endAt = Carbon::parse($endDate)->endOfDay();

        $periodBookings = Booking::query()
            ->whereDate('shoot_date', '>=', $startDate)
            ->whereDate('shoot_date', '<=', $endDate);

        $summary = [
            'total_bookings' => (clone $periodBookings)->count(),
            'active_bookings' => (clone $periodBookings)->where('status', '!=', Booking::STATUS_CANCELLED)->count(),
            'cancelled_bookings' => (clone $periodBookings)->where('status', Booking::STATUS_CANCELLED)->count(),
            'active_booking_value' => (int) (clone $periodBookings)->where('status', '!=', Booking::STATUS_CANCELLED)->sum('total_price'),
            'verified_revenue' => (int) Payment::query()
                ->where('status', Payment::STATUS_APPROVED)
                ->whereBetween('verified_at', [$startAt, $endAt])
                ->sum('amount'),
        ];

        $statusBreakdown = (clone $periodBookings)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $topPackages = Booking::query()
            ->join('packages', 'packages.id', '=', 'bookings.package_id')
            ->whereDate('bookings.shoot_date', '>=', $startDate)
            ->whereDate('bookings.shoot_date', '<=', $endDate)
            ->where('bookings.status', '!=', Booking::STATUS_CANCELLED)
            ->groupBy('packages.id', 'packages.name', 'packages.category')
            ->selectRaw('packages.id, packages.name, packages.category, COUNT(bookings.id) as total_bookings, SUM(bookings.total_price) as total_value')
            ->orderByDesc('total_bookings')
            ->orderByDesc('total_value')
            ->limit(10)
            ->get();

        $bookings = (clone $periodBookings)
            ->with(['user:id,name', 'package:id,name', 'photographer.user:id,name', 'payments'])
            ->orderBy('shoot_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'summary',
            'statusBreakdown',
            'topPackages',
            'bookings',
        ));
    }
}
