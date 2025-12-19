@extends('LayoutPage')

@section('title', 'Home')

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

        @auth
            @php
                $mcUser = Auth::user();
                $mcProfileIncomplete = !($mcUser?->phone_number) || !($mcUser?->address) || !($mcUser?->date_of_birth) || !($mcUser?->gender);
                $mcShowProfilePrompt = session('mc_prompt_profile') && $mcProfileIncomplete;
            @endphp

            @if ($mcShowProfilePrompt)
                <div id="mcProfilePrompt" class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/60 px-4">
                    <div class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-7 shadow-2xl">
                        <div class="flex items-center gap-3">
                            <div class="grid h-12 w-12 place-items-center rounded-2xl bg-blue-50 border border-blue-100">
                                <img src="{{ asset('images/logo2.png') }}" alt="MediCare" class="h-8 w-8 object-contain" />
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-blue-700">Welcome to MediCare</div>
                                <div class="text-xl font-black text-slate-900">Complete your profile</div>
                            </div>
                        </div>

                        <div class="mt-4 text-sm font-semibold text-slate-600">
                            Before you can completely book your appointment, we need you to fill out the information on your Profile.
                        </div>

                        <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="text-xs font-black tracking-wider text-slate-500">REQUIRED DETAILS</div>
                            <div class="mt-2 text-sm font-semibold text-slate-700">Phone number, Address, Date of birth, and Gender</div>
                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('profile.show') }}" class="rounded-2xl bg-blue-700 px-4 py-2.5 text-sm font-black text-white hover:bg-blue-800">
                                Go to Profile
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endauth
    </div>
@endsection
