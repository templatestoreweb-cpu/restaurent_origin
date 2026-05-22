<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Review;
use App\Models\ContactMessage;
use App\Services\OrderService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(): View
    {
        $todayStats   = $this->orderService->getStats('today');
        $monthStats   = $this->orderService->getStats('month');
        $revenueChart = $this->orderService->getRevenueChart();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        $upcomingReservations = Reservation::upcoming()
            ->orderBy('reservation_date')
            ->orderBy('reservation_time')
            ->take(8)
            ->get();

        $pendingReviews  = Review::where('status', 'pending')->with('user', 'menuItem')->latest()->take(5)->get();
        $unreadMessages  = ContactMessage::where('status', 'unread')->latest()->take(5)->get();

        $topDishes = MenuItem::orderByDesc('total_orders')->take(5)->get();

        $stats = [
            'total_customers'   => User::role('customer')->count(),
            'total_menu_items'  => MenuItem::count(),
            'pending_orders'    => Order::where('status', 'pending')->count(),
            'today_reservations'=> Reservation::whereDate('reservation_date', today())->whereNotIn('status', ['cancelled', 'no_show'])->count(),
            'today_revenue'     => $todayStats['total_revenue'],
            'month_revenue'     => $monthStats['total_revenue'],
            'today_orders'      => $todayStats['total_orders'],
            'pending_reviews'   => Review::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard.index', compact(
            'stats', 'recentOrders', 'upcomingReservations',
            'pendingReviews', 'unreadMessages', 'topDishes',
            'revenueChart', 'todayStats', 'monthStats'
        ));
    }
}
