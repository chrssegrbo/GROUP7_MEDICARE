@extends('AdminLayoutPage')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="text-3xl font-extrabold text-slate-900">Appointments</div>
                <div class="mt-2 text-sm font-semibold text-slate-600">
                    {{ $doctor?->name ?? 'Doctor' }}
                </div>
            </div>

            <div class="shrink-0">
                <div class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4 text-slate-500">
                        <path d="M8 7V3" />
                        <path d="M16 7V3" />
                        <path d="M3 11h18" />
                        <path d="M5 5h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z" />
                    </svg>
                    <span>{{ $rangeStart->format('M d') }} - {{ $rangeEnd->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-extrabold text-slate-500">Total Appointments</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalAppointments ?? 0 }}</div>
                <div class="mt-2 text-xs font-bold text-emerald-700">↑ This week</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-extrabold text-slate-500">Completed Today</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $completedToday ?? 0 }}</div>
                <div class="mt-2 text-xs font-bold text-emerald-700">{{ $completionRate ?? 0 }}% completion rate</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-extrabold text-slate-500">Cancelled</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $cancelledCount ?? 0 }}</div>
                <div class="mt-2 text-xs font-bold text-red-700">Cancelled appointments</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs font-extrabold text-slate-500">Upcoming</div>
                <div class="mt-2 text-3xl font-extrabold text-slate-900">{{ $upcomingCount ?? 0 }}</div>
                <div class="mt-2 text-xs font-bold text-emerald-700">{{ $nextUpcomingLabel ?? '—' }}</div>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-700 px-4 py-2 text-sm font-extrabold text-white hover:bg-blue-800">
                <span>View appointments</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4">
                    <path d="M5 12h14" />
                    <path d="m13 6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
@endsection
