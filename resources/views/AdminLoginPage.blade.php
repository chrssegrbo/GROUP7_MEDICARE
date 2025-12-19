@extends('LayoutPage')

@section('title', 'Login')

@section('hideGlobalErrors', 'true')

@push('page_styles')
    @vite(['resources/css/admin-login.css'])
@endpush

@push('page_scripts')
    @vite(['resources/js/admin-pin.js'])
@endpush

@section('content')
    <div class="mc-auth">
        <div class="mc-auth-card">
            <div class="mc-auth-glow"></div>

            <div class="mc-brand">
                <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="mc-brand-logo" />
                <div>
                    <div class="mc-brand-title">MediCare</div>
                    <span class="mc-brand-sub">Admin / Secretary Login</span>
                </div>
            </div>

            @if ($errors->any())
                <div class="mc-error">
                    <div style="margin-bottom:6px;">Please fix the following:</div>
                    <ul style="margin:0; padding-left: 18px; font-weight:600;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mc-form">
                @csrf

                <input type="hidden" name="pin" data-mc-admin-pin value="{{ old('pin') }}" />

                <div style="text-align:center; font-size: 13px; color: rgba(11,42,106,.72); font-weight: 700;">
                    Enter your 6-digit PIN
                </div>

                <div class="mc-otp" data-mc-admin-otp>
                    <input type="password" inputmode="numeric" autocomplete="one-time-code" maxlength="1" data-mc-otp aria-label="PIN digit 1" />
                    <input type="password" inputmode="numeric" maxlength="1" data-mc-otp aria-label="PIN digit 2" />
                    <input type="password" inputmode="numeric" maxlength="1" data-mc-otp aria-label="PIN digit 3" />
                    <input type="password" inputmode="numeric" maxlength="1" data-mc-otp aria-label="PIN digit 4" />
                    <input type="password" inputmode="numeric" maxlength="1" data-mc-otp aria-label="PIN digit 5" />
                    <input type="password" inputmode="numeric" maxlength="1" data-mc-otp aria-label="PIN digit 6" />
                </div>

                <button class="mc-btn" type="submit">Login</button>
            </form>
        </div>
    </div>
@endsection
