@extends('LayoutPage')

@section('title', 'About')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold text-slate-900">About MediCare</h1>
        <p class="mt-3 text-slate-600">
            MediCare is a doctor appointment system built to make booking faster and managing appointments easier.
        </p>

        <div class="mt-8 grid gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="font-extrabold text-slate-900">What you can do</div>
                <div class="mt-2 text-slate-600">
                    Book appointments, view your schedules, cancel when needed, and keep your profile information updated.
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="font-extrabold text-slate-900">Our goal</div>
                <div class="mt-2 text-slate-600">
                    Provide a smooth and accessible experience for patients to connect with healthcare providers.
                </div>
            </div>
        </div>
    </div>
@endsection
