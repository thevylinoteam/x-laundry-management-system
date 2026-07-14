<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('customer.dashboard', ['user' => auth()->user()]);
    }

    public function orders()
    {
        // Order management lands in the operational phase; placeholder for now.
        return view('customer.orders', ['user' => auth()->user()]);
    }

    public function profile()
    {
        return view('customer.profile', ['user' => auth()->user()]);
    }
}
