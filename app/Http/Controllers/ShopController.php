<?php

namespace App\Http\Controllers;

class ShopController extends Controller
{
    public function __construct()
    {
        // Shop is an optional module; hide entirely when disabled.
        abort_unless(module_enabled('shop'), 404);
    }

    public function index()
    {
        return view('pages.shop');
    }

    public function cart()
    {
        return view('pages.cart');
    }

    public function wishlist()
    {
        return view('pages.wishlist');
    }

    public function checkout()
    {
        return view('pages.checkout');
    }
}
