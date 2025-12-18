@extends('LayoutPage')

@section('title', 'Contact')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold text-slate-900">Contact</h1>
        <p class="mt-3 text-slate-600">
            Need help or have questions? Reach out and we’ll get back to you.
        </p>

        <div class="mt-8 grid gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="font-extrabold text-slate-900">Email</div>
                <div class="mt-2 text-slate-600">
                    <a class="text-blue-700 underline underline-offset-4" href="mailto:support@medicare.local">support@medicare.local</a>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="font-extrabold text-slate-900">Office hours</div>
                <div class="mt-2 text-slate-600">Monday to Friday, 9:00 AM – 5:00 PM</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="font-extrabold text-slate-900">Location</div>
                <div class="mt-2 text-slate-600">Barangay Health Center</div>
            </div>
        </div>
    </div>
@endsection
