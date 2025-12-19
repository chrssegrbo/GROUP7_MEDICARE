<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo2.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo2.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('page_styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900" data-mc-toast="{{ session('toast') }}">
    <header class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold text-blue-700">
                <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="h-8 w-8 object-contain" />
                <span>MediCare</span>
            </a>

            <nav class="flex items-center gap-6 text-sm">
                <a
                    class="{{ request()->routeIs('home') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('home') }}"
                >Home</a>
                <a
                    class="{{ request()->routeIs('booking.*') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('booking.doctors') }}"
                >Booking</a>
                <a
                    class="{{ request()->routeIs('appointments.*') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('appointments.index') }}"
                >Appointments</a>

                <a
                    class="{{ request()->routeIs('about') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('about') }}"
                >About</a>

                <a
                    class="{{ request()->routeIs('contact') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('contact') }}"
                >Contact</a>

                @auth
                    <a href="{{ route('profile.show') }}" class="ml-1 grid h-9 w-9 place-items-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                        @php($photo = Auth::user()?->profile_photo)
                        @if ($photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($photo))
                            <img src="{{ asset('storage/' . $photo) }}" alt="Profile" class="h-full w-full object-cover" />
                        @else
                            <span class="text-sm font-extrabold text-blue-700">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                        @endif
                    </a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="ml-1 grid h-9 w-9 place-items-center overflow-hidden rounded-full border border-slate-200 bg-slate-50" aria-label="Login">
                        <span class="text-sm font-extrabold text-blue-700">U</span>
                    </a>
                @endguest
            </nav>
        </div>
    </header>

    @php($isFullWidth = trim($__env->yieldContent('fullWidth')) === 'true')
    <main class="{{ $isFullWidth ? 'w-full px-0 py-0' : 'mx-auto max-w-6xl px-4 py-8' }}">
        @php($hideGlobalErrors = trim($__env->yieldContent('hideGlobalErrors')) === 'true')

        @unless($hideGlobalErrors)
            @if ($errors->any())
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <div class="font-medium mb-2">Please fix the following:</div>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endunless

        @yield('content')
    </main>

    <footer class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-10 text-sm text-slate-600">
            <div class="grid gap-12 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2 font-extrabold text-blue-700">
                        <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="h-7 w-7 object-contain" />
                        <span>MediCare</span>
                    </div>
                    <div class="mt-3 max-w-sm text-sm text-slate-500">
                        Book doctor appointments with ease, manage your schedules, and keep your health profile updated.
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <a href="https://facebook.com" target="_blank" rel="noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-blue-700 bg-blue-700 text-white hover:border-blue-800 hover:bg-blue-800" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="h-4 w-4"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.6 1.6-1.6H17V4.8c-.4-.1-1.7-.2-3.1-.2-3.1 0-5.2 1.9-5.2 5.3V11H6.2v3h2.5v8h4.8Z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-blue-700 bg-blue-700 text-white hover:border-blue-800 hover:bg-blue-800" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4"><rect x="5" y="5" width="14" height="14" rx="4"/><path d="M16.5 7.6h.01"/><circle cx="12" cy="12" r="3.5"/></svg>
                        </a>
                        <a href="https://x.com" target="_blank" rel="noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-blue-700 bg-blue-700 text-white hover:border-blue-800 hover:bg-blue-800" aria-label="X">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="h-4 w-4"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.6l-5.1-6.7L5.4 22H2.3l7.3-8.3L2 2h6.8l4.6 6.1L18.9 2Zm-1.2 18h1.7L7.9 3.9H6.1L17.7 20Z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="md:pl-12">
                    <div class="font-extrabold text-slate-800">Quick Links</div>
                    <div class="mt-3 grid gap-2">
                        <a class="text-slate-600 hover:text-blue-700" href="{{ route('home') }}">Home</a>
                        <a class="text-slate-600 hover:text-blue-700" href="{{ route('booking.doctors') }}">Booking</a>
                        <a class="text-slate-600 hover:text-blue-700" href="{{ route('appointments.index') }}">Appointments</a>
                        @auth
                            <a class="text-slate-600 hover:text-blue-700" href="{{ route('profile.show') }}">Profile</a>
                        @endauth
                        <a class="text-slate-600 hover:text-blue-700" href="{{ route('about') }}">About</a>
                        <a class="text-slate-600 hover:text-blue-700" href="{{ route('contact') }}">Contact</a>
                    </div>
                </div>

                <div>
                    <div class="font-extrabold text-slate-800">Contact</div>
                    <div class="mt-3 grid gap-4 text-sm text-slate-600">
                        <div class="grid grid-cols-[16px_1fr] gap-3">
                            <div class="mt-0.5 text-blue-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4">
                                    <path d="M12 21s7-4.4 7-11a7 7 0 1 0-14 0c0 6.6 7 11 7 11Z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                            </div>
                            <div class="leading-5">Sabang, Danao City, Cebu, 6004, Philippines</div>
                        </div>

                        <div class="grid grid-cols-[16px_1fr] gap-3">
                            <div class="mt-0.5 text-blue-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4">
                                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1A19.3 19.3 0 0 1 3.1 10.8 19.8 19.8 0 0 1 0 2.2 2 2 0 0 1 2 0h3a2 2 0 0 1 2 1.7c.1.8.3 1.6.6 2.3a2 2 0 0 1-.5 2.1L6 7a16 16 0 0 0 11 11l.9-1.1a2 2 0 0 1 2.1-.5c.7.3 1.5.5 2.3.6A2 2 0 0 1 22 16.9Z" />
                                </svg>
                            </div>
                            <a class="hover:text-blue-700" href="tel:+639123456789">+63 912 345 6789</a>
                        </div>

                        <div class="grid grid-cols-[16px_1fr] gap-3">
                            <div class="mt-0.5 text-blue-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4">
                                    <path d="M4 4h16v16H4z" />
                                    <path d="m4 6 8 7 8-7" />
                                </svg>
                            </div>
                            <a class="hover:text-blue-700" href="mailto:support@medicare.com">support@medicare.com</a>
                        </div>
                    </div>

                    <div class="mt-6 font-extrabold text-slate-800">Newsletter</div>
                    <div class="mt-3 text-sm text-slate-500">Get updates and announcements from MediCare.</div>

                    <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-4 flex gap-2">
                        @csrf
                        <input
                            name="email"
                            type="email"
                            required
                            placeholder="Enter your email"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100"
                        />
                        <button type="submit" class="rounded-xl bg-blue-700 px-4 py-2 text-sm font-extrabold text-white hover:bg-blue-800">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-4 text-center text-xs text-slate-500">
                © {{ date('Y') }} MediCare. All rights reserved.
            </div>
        </div>
    </footer>

    <div id="mcGlobalToast" class="fixed right-4 top-4 z-[70] hidden max-w-sm rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-black text-emerald-800 shadow-lg"></div>

    @stack('page_scripts')
</body>
</html>
