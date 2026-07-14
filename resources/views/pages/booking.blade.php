@extends('layouts.app')

@section('title', 'Schedule A Pickup - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Schedule A Pickup" />

    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Book Your Laundry Pickup</h3>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                        <form method="POST" action="{{ route('booking.store') }}" class="row gy-3">
                            @csrf
                            <div class="col-md-6"><label>Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name', optional(auth()->user())->name) }}" required></div>
                            <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', optional(auth()->user())->email) }}" required></div>
                            <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', optional(auth()->user())->phone) }}" required></div>
                            <div class="col-md-6">
                                <label>Service</label>
                                <select name="service_id" class="form-select">
                                    <option value="">Select Service</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8"><label>Pickup Address</label><input type="text" name="pickup_address" class="form-control" value="{{ old('pickup_address') }}" required></div>
                            <div class="col-md-4"><label>Pickup Date</label><input type="date" name="pickup_date" class="form-control" value="{{ old('pickup_date', now()->addDay()->toDateString()) }}" required></div>
                            <div class="col-12"><label>Notes / Special Instructions</label><textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea></div>
                            <div class="col-12 text-center"><button class="th-btn">Request Pickup</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
