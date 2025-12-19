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
    <header class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-extrabold text-blue-700">
                <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="h-8 w-8 object-contain" />
                <span>MediCare Admin</span>
            </a>

            <nav class="flex items-center gap-6 text-sm">
                <a
                    class="{{ request()->routeIs('admin.dashboard') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('admin.dashboard') }}"
                >Dashboard</a>

                <a
                    class="{{ request()->routeIs('admin.appointments.*') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('admin.appointments.index') }}"
                >Appointments</a>

                <a
                    class="{{ request()->routeIs('admin.leave.*') ? 'text-blue-700 border-b-2 border-blue-700 font-semibold' : 'text-slate-600 border-b-2 border-transparent hover:text-blue-700 hover:border-blue-700 font-semibold' }} pb-1"
                    href="{{ route('admin.leave.index') }}"
                >Doctor Leave</a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl bg-blue-700 px-4 py-2 text-sm font-extrabold text-white hover:bg-blue-800">Logout</button>
                </form>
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

    <footer class="bg-white border-t border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-5 text-center text-xs font-semibold text-slate-500">
            Admin Portal • &copy; {{ date('Y') }} MediCare
        </div>
    </footer>

    <div id="mcGlobalToast" class="fixed right-4 top-4 z-[70] hidden max-w-sm rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-black text-emerald-800 shadow-lg"></div>

    @stack('page_scripts')
</body>
</html>
