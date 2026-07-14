@extends('layouts.app')

@section('title', 'My Orders - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="My Orders" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    <h3 class="mb-4">My Orders</h3>
                    <div class="alert alert-info">Order tracking will appear here once you place your first booking. <a href="{{ route('booking.create') }}">Schedule a pickup</a>.</div>
                </div>
            </div>
        </div>
    </section>
@endsection
