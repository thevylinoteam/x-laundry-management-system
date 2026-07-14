@extends('layouts.app')

@section('title', ucfirst('checkout').' - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="{{ ucfirst('checkout') }}" />
    <section class="space">
        <div class="container text-center">
            <h2 class="sec-title">{{ ucfirst('checkout') }}</h2>
            <p>The shop module is part of the X-Laundry store. Enable and configure products from the admin panel.</p>
            <a href="{{ route('home') }}" class="th-btn">Back To Home</a>
        </div>
    </section>
@endsection
