@extends('LayoutPage')

@section('title', 'Home Page')

@section('fullWidth', 'true')

@push('page_styles')
    @vite(['resources/css/home.css'])
@endpush

@section('content')
    <div class="mc-home">
        <section class="mc-home-hero">
            <div class="mc-home-hero-inner">
                <div class="mc-home-left">
                    <h1 class="mc-home-title">Book Your Doctor<br>Appointment Online</h1>
                    <p class="mc-home-subtitle">
                        Find a doctor, choose an available schedule, and track your appointment status.
                    </p>

                    <div class="mc-home-cta">
                        <a class="mc-home-btn" href="{{ route('booking.doctors') }}">Book an Appointment</a>

                        @auth
                            <a class="mc-home-btn secondary" href="{{ route('appointments.index') }}">My Appointments</a>
                        @endauth

                        @guest
                            <a class="mc-home-btn secondary" href="{{ route('login') }}">Login</a>
                            <a class="mc-home-btn secondary" href="{{ route('register') }}">Create Account</a>
                        @endguest
                    </div>
                </div>
            </div>

            <img src="{{ asset('images/doctors.png') }}" alt="Doctors" class="mc-home-doctors" />
        </section>

        <section class="mc-home-section">
            <h2 class="mc-home-section-title">How It Works</h2>
            <p class="mc-home-section-sub">Discover, book, and manage your consultations with a user-friendly experience.</p>

            <div class="mc-steps">
                <div class="mc-step">
                    <div class="mc-step-badge">1</div>
                    <div class="mc-step-title">Choose a Doctor</div>
                    <div class="mc-step-desc">Browse doctors by specialization and pick the best fit for your needs.</div>
                </div>

                <div class="mc-step">
                    <div class="mc-step-badge">2</div>
                    <div class="mc-step-title">Pick Date &amp; Time</div>
                    <div class="mc-step-desc">Select an available schedule that works for you.</div>
                </div>

                <div class="mc-step">
                    <div class="mc-step-badge">3</div>
                    <div class="mc-step-title">Manage Appointments</div>
                    <div class="mc-step-desc">Track BOOKED appointments, cancel if needed, and keep your profile updated.</div>
                </div>
            </div>
        </section>
    </div>
@endsection
