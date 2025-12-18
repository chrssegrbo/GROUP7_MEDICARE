@extends('LayoutPage')

@section('title', 'Login Page')

@section('hideGlobalErrors', 'true')

@push('page_styles')
    @vite(['resources/css/login.css'])
@endpush

@push('page_scripts')
    @vite(['resources/js/password-toggle.js'])
@endpush

@section('content')
    <div class="mc-auth">
        <div class="mc-auth-card">
            <div class="mc-auth-glow"></div>

            <div class="mc-brand">
                <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="mc-brand-logo" />
                <div>
                    <div class="mc-brand-title">MediCare</div>
                    <span class="mc-brand-sub">Sign in to continue</span>
                </div>
            </div>

            @if ($errors->any())
                <div class="mc-links" style="text-align:left; background: rgba(11,75,216,.06); border: 1px solid rgba(11,75,216,.16); padding: 10px 12px; border-radius: 12px;">
                    <div style="font-weight:700; color: rgba(11,42,106,.95); margin-bottom:6px;">Please fix the following:</div>
                    <ul style="margin:0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mc-form">
                @csrf

                <div class="mc-field">
                    <label>Email</label>
                    <input class="mc-input" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" />
                </div>

                <div class="mc-field mc-password">
                    <label>Password</label>
                    <input id="login_password" class="mc-input" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" />
                    <button type="button" class="mc-eye" data-password-toggle="#login_password" aria-label="Toggle password visibility"></button>
                </div>

                <div class="mc-row">
                    <label class="mc-check">
                        <input type="checkbox" name="remember" value="1" />
                        Remember me
                    </label>
                </div>

                <button class="mc-btn" type="submit">Login</button>
            </form>

            <div class="mc-links">
                No account yet?
                <a href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </div>
@endsection
