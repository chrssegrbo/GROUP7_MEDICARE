@extends('LayoutPage')

@section('title', 'Landing Page')

@push('page_styles')
    @vite(['resources/css/landing.css'])
@endpush

@section('content')
    <div class="mc-splash">
        <div class="mc-card">
            <div class="mc-glow"></div>

            <div class="mc-logo" aria-hidden="true">
                <img src="{{ asset('images/logo1.png') }}" alt="MediCare logo" class="mc-logo-img" />
            </div>

            <div class="mc-title">MediCare</div>
            <div class="mc-subtitle">Doctor Appointment System</div>

            <div class="mc-cta">
                @auth
                    <a href="{{ route('home') }}" class="mc-btn">Continue</a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="mc-btn">Get Started</a>
                @endguest
            </div>
        </div>
    </div>
@endsection
