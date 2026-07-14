@extends('layouts.app')

@section('title', 'My Profile - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="My Profile" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    <h3 class="mb-4">Profile Details</h3>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between"><strong>Name</strong><span>{{ $user->name }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Email</strong><span>{{ $user->email }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Phone</strong><span>{{ $user->phone ?? '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>City / State</strong><span>{{ $user->city ?? '—' }}, {{ $user->state ?? '—' }}</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
