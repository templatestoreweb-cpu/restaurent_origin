<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): View
    {
        $query = Order::with('user', 'branch')->latest();

        if ($request->search) {
            $query->where(fn($q) => $q->where('order_number','LIKE',"%{$request->search}%")->orWhere('customer_name','LIKE',"%{$request->search}%")->orWhere('customer_email','LIKE',"%{$request->search}%"));
        }
        if ($request->status)  { $query->where('status', $request->status); }
        if ($request->type)    { $query->where('type', $request->type); }
        if ($request->payment) { $query->where('payment_status', $request->payment); }
        if ($request->date)    { $query->whereDate('created_at', $request->date); }

        $orders = $query->paginate(20)->withQueryString();
        $stats  = $this->orderService->getStats('today');

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order): View
    {
        $order->load('items.menuItem', 'user', 'branch', 'coupon');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:confirmed,preparing,ready,out_for_delivery,delivered,cancelled']);

        $this->orderService->updateStatus($order, $request->status);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $order->fresh()->status]);
        }

        return back()->with('success', 'Order status updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }
}
