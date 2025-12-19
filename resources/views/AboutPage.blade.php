@extends('LayoutPage')

@section('title', 'About')

@section('fullWidth', 'true')

@section('content')
    <div class="relative overflow-hidden">
        <img src="{{ asset('images/bg.jpg') }}" alt="About background" class="absolute inset-0 h-full w-full object-cover object-center" />
        <div class="absolute inset-0 bg-blue-950/70"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-14 md:px-6 md:py-20">
            <div class="mx-auto flex max-w-3xl flex-col items-center text-center">
                <h1 class="text-4xl font-extrabold tracking-tight text-white md:text-5xl">About Us</h1>
                <p class="mt-4 text-sm font-semibold leading-7 text-white/80 md:text-base">
                    MediCare is a doctor appointment system built to make booking faster, reduce waiting time, and help staff manage schedules with confidence.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-12 md:px-6 md:py-16">
            <div class="grid gap-12">
                <div class="grid items-center gap-8 lg:grid-cols-2">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1 text-xs font-extrabold text-blue-800">Our story</div>
                        <h2 class="mt-4 text-2xl font-extrabold text-slate-900 md:text-3xl">Built for faster, clearer clinic appointments</h2>
                        <p class="mt-3 text-sm font-semibold leading-7 text-slate-600 md:text-base">
                            MediCare started as a simple idea: make clinic appointments easier for everyone. Instead of long lines, repeated calls, and missed schedules, we built a system where patients can book in a few steps and staff can manage doctor availability with clarity.
                        </p>
                    </div>
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-[28px] bg-blue-100/50 blur-2xl"></div>
                        <img src="{{ asset('images/story.png') }}" alt="Clinic team" class="relative w-full rounded-[28px] border border-slate-200 bg-white object-cover shadow-sm" />
                    </div>
                </div>

                <div class="grid items-center gap-8 lg:grid-cols-2">
                    <div class="relative order-2 lg:order-1">
                        <div class="absolute -inset-3 rounded-[28px] bg-indigo-100/50 blur-2xl"></div>
                        <img src="{{ asset('images/care.jpg') }}" alt="Vision" class="relative w-full rounded-[28px] border border-slate-200 bg-white object-cover shadow-sm" />
                    </div>
                    <div class="order-1 lg:order-2">
                        <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-extrabold text-indigo-800">Vision</div>
                        <h2 class="mt-4 text-2xl font-extrabold text-slate-900 md:text-3xl">Accessible healthcare scheduling for everyone</h2>
                        <p class="mt-3 text-sm font-semibold leading-7 text-slate-600 md:text-base">
                            To be a trusted and accessible platform that helps patients connect with the right healthcare provider anytime, while supporting clinics with organized and reliable scheduling.
                        </p>
                    </div>
                </div>

                <div class="grid items-center gap-8 lg:grid-cols-2">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-800">Mission</div>
                        <h2 class="mt-4 text-2xl font-extrabold text-slate-900 md:text-3xl">Deliver a smooth patient experience and strong staff tools</h2>
                        <p class="mt-3 text-sm font-semibold leading-7 text-slate-600 md:text-base">
                            To provide a fast, user-friendly appointment experience by enabling real-time availability, clear booking details, and efficient clinic tools for managing appointments and doctor calendars.
                        </p>
                    </div>
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-[28px] bg-emerald-100/50 blur-2xl"></div>
                        <img src="{{ asset('images/elder2.jpg') }}" alt="Mission" class="relative w-full rounded-[28px] border border-slate-200 bg-white object-cover shadow-sm" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
