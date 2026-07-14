@extends('layouts.app')

@section('title', 'My Dashboard - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Customer Dashboard" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    <h3 class="mb-4">Welcome back, {{ $user->name }}!</h3>
                    <div class="row gy-4">
                        <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ money($user->wallet_balance) }}</h2><p class="box-text">Wallet Balance</p></div></div></div>
                        <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $user->loyalty_points }}</h2><p class="box-text">Loyalty Points</p></div></div></div>
                        <div class="col-md-4"><div class="counter-card"><div class="media-body"><h2 class="box-number">{{ $user->referral_code }}</h2><p class="box-text">Referral Code</p></div></div></div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('booking.create') }}" class="th-btn">Schedule a Pickup</a>
                        <a href="{{ route('services.index') }}" class="th-btn style3">Browse Services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
