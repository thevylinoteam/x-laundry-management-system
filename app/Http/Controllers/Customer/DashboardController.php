<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'user' => $user,
            'activeOrders' => $user->orders()->active()->count(),
            'totalOrders' => $user->orders()->count(),
            'recentOrders' => $user->orders()->latest()->limit(5)->get(),
        ]);
    }

    public function orders()
    {
        return view('customer.orders', [
            'user' => auth()->user(),
            'orders' => auth()->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function showOrder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items', 'history.changedBy', 'rider');

        return view('customer.order-show', [
            'order' => $order,
            'statuses' => config('xlaundry.order_statuses'),
        ]);
    }

    public function profile()
    {
        return view('customer.profile', ['user' => auth()->user()]);
    }
}
