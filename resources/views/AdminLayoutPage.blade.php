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
 <body class="h-screen bg-slate-50 text-slate-900 flex overflow-hidden" data-mc-toast="{{ session('toast') }}">
     @php
         $adminUser = null;
         $doctorProfile = null;

         $adminId = (int) session('admin_user_id');
         if ($adminId) {
             $adminUser = \App\Models\AdminUser::query()->find($adminId);
             if ($adminUser?->doctor_id) {
                 $doctorProfile = \App\Models\Doctor::query()->find($adminUser->doctor_id);
             }
         }

         $doctorProfile ??= \App\Models\Doctor::query()->where('name', 'Dr. Liza Mendoza')->first();
         $doctorName = $doctorProfile?->name ?? 'MediCare Admin';
         $doctorInitial = strtoupper(substr($doctorName, 0, 1));
         $doctorPhoto = $doctorProfile?->photo ? public_path('images/' . $doctorProfile->photo) : null;
         $hasDoctorPhoto = $doctorPhoto ? file_exists($doctorPhoto) : false;
     @endphp

     <aside class="w-72 shrink-0 border-r border-slate-200 bg-white h-screen">
         <div class="flex h-full flex-col px-5 py-5">
             <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-extrabold text-blue-700">
                 <img src="{{ asset('images/logo2.png') }}" alt="MediCare logo" class="h-8 w-8 object-contain" />
                 <span>MediCare Admin</span>
             </a>

             <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                 <div class="flex items-center gap-3">
                     <div class="h-12 w-12 overflow-hidden rounded-full border border-slate-200 bg-white">
                         @if($hasDoctorPhoto)
                             <img src="{{ asset('images/' . $doctorProfile->photo) }}" alt="Doctor photo" class="h-full w-full object-cover object-top" />
                         @else
                             <div class="grid h-full w-full place-items-center text-sm font-extrabold text-blue-700">{{ $doctorInitial }}</div>
                         @endif
                     </div>

                     <div class="min-w-0">
                         <div class="truncate text-sm font-extrabold text-slate-900">{{ $doctorProfile?->name ?? 'Doctor' }}</div>
                         <div class="truncate text-xs font-semibold text-slate-500">{{ $doctorProfile?->specialization ?? '' }}</div>
                     </div>
                 </div>
             </div>

             <nav class="mt-6 grid gap-2 text-sm font-extrabold">
                 <a
                     class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 text-white' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-800' }}"
                     href="{{ route('admin.dashboard') }}"
                 >
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                         <path d="M3 13.5 12 4l9 9.5" />
                         <path d="M5 10.5V20h14v-9.5" />
                     </svg>
                     <span>Dashboard</span>
                 </a>

                 <a
                     class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('admin.appointments.*') ? 'bg-blue-700 text-white' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-800' }}"
                     href="{{ route('admin.appointments.index') }}"
                 >
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                         <path d="M8 7V3" />
                         <path d="M16 7V3" />
                         <path d="M3 11h18" />
                         <path d="M5 5h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" />
                     </svg>
                     <span>Appointments</span>
                 </a>

                 <a
                     class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('admin.leave.*') ? 'bg-blue-700 text-white' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-800' }}"
                     href="{{ route('admin.leave.index') }}"
                 >
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                         <path d="M8 7V3" />
                         <path d="M16 7V3" />
                         <path d="M3 11h18" />
                         <path d="M5 5h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" />
                         <path d="M8 15h8" />
                         <path d="M12 19v-8" />
                     </svg>
                     <span>Doctor's Calendar</span>
                 </a>
             </nav>

             <div class="mt-auto pt-6">
                 <form method="POST" action="{{ route('admin.logout') }}">
                     @csrf
                     <button type="submit" class="w-full rounded-xl bg-blue-700 px-4 py-3 text-sm font-extrabold text-white hover:bg-blue-800">Logout</button>
                 </form>
             </div>
         </div>
     </aside>

     <div class="flex min-w-0 flex-1 flex-col h-screen overflow-hidden">
         @php
             $isFullWidth = trim($__env->yieldContent('fullWidth')) === 'true';
         @endphp
         <main class="flex-1 overflow-y-auto {{ $isFullWidth ? 'w-full px-0 py-0' : 'mx-auto w-full max-w-6xl px-4 py-8' }}">
             @php
                 $hideGlobalErrors = trim($__env->yieldContent('hideGlobalErrors')) === 'true';
             @endphp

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

         <footer class="border-t border-slate-200 bg-white">
             <div class="mx-auto max-w-6xl px-4 py-5 text-center text-xs font-semibold text-slate-500">
                 Admin Portal • &copy; {{ date('Y') }} MediCare
             </div>
         </footer>
     </div>

    <div id="mcGlobalToast" class="fixed right-4 top-4 z-[70] hidden max-w-sm rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-black text-emerald-800 shadow-lg"></div>

    @stack('page_scripts')
 </body>
 </html>
