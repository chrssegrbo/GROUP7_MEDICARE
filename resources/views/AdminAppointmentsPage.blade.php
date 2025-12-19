@extends('AdminLayoutPage')

@section('title', 'Appointments')

@section('content')
    @php
        $monthLabel = $month->format('F Y');
        $prevMonth = $month->copy()->subMonthNoOverflow()->format('Y-m');
        $nextMonth = $month->copy()->addMonthNoOverflow()->format('Y-m');
        $activeView = $view ?? 'month';
        $selectedDateKey = isset($selectedDate) ? $selectedDate->format('Y-m-d') : now()->format('Y-m-d');

        $minMonth = now()->startOfMonth();
        $disablePrev = $month->lte($minMonth);
    @endphp

    <div class="mx-auto max-w-6xl">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 px-4 py-4 md:px-6">
                <div class="flex items-center gap-3">
                    @if($disablePrev)
                        <div class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-slate-50 text-slate-300" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                                <path d="M15 6L9 12L15 18" />
                            </svg>
                        </div>
                    @else
                        <a class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" aria-label="Previous month" href="{{ route('admin.appointments.index') }}?month={{ $prevMonth }}&view={{ $activeView }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                                <path d="M15 6L9 12L15 18" />
                            </svg>
                        </a>
                    @endif

                    <div class="min-w-[180px] text-center text-sm font-extrabold text-slate-900">{{ $monthLabel }}</div>

                    <a class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" aria-label="Next month" href="{{ route('admin.appointments.index') }}?month={{ $nextMonth }}&view={{ $activeView }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                            <path d="M9 6L15 12L9 18" />
                        </svg>
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.appointments.index') }}?month={{ $month->format('Y-m') }}&view=day&date={{ $selectedDateKey }}" class="rounded-lg px-4 py-2 text-xs font-extrabold {{ $activeView === 'day' ? 'bg-blue-700 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800' }}">Day</a>
                    <a href="{{ route('admin.appointments.index') }}?month={{ $month->format('Y-m') }}&view=week&date={{ $selectedDateKey }}" class="rounded-lg px-4 py-2 text-xs font-extrabold {{ $activeView === 'week' ? 'bg-blue-700 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800' }}">Week</a>
                    <a href="{{ route('admin.appointments.index') }}?month={{ $month->format('Y-m') }}&view=month" class="rounded-lg px-4 py-2 text-xs font-extrabold {{ $activeView === 'month' ? 'bg-blue-700 text-white' : 'border border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800' }}">Month</a>
                </div>
            </div>

            <div class="divide-y divide-slate-200">
                @php
                    $todayKey = now()->toDateString();
                @endphp

                @if(count($days ?? []) > 0)
                    @foreach($days as $day)
                    @php
                        $date = \Carbon\Carbon::parse($day['date']);
                        $isToday = $date->toDateString() === $todayKey;
                        $count = count($day['appointments'] ?? []);
                    @endphp

                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 px-4 py-3 md:px-6">
                            <div class="flex items-center gap-3">
                                <div class="text-sm font-extrabold text-slate-900">{{ $date->format('l, F d') }}</div>
                                @if($isToday)
                                    <span class="rounded-full bg-blue-700 px-2.5 py-1 text-[11px] font-extrabold text-white">TODAY</span>
                                @endif
                            </div>
                            <div class="text-xs font-bold text-slate-500">{{ $count }} appointment{{ $count === 1 ? '' : 's' }}</div>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @if(count($day['appointments'] ?? []) > 0)
                                @foreach($day['appointments'] as $appt)
                                @php
                                    $start = $appt->schedule?->start_time ? \Carbon\Carbon::parse($appt->schedule->start_time)->format('g:i A') : '';
                                    $end = $appt->schedule?->end_time ? \Carbon\Carbon::parse($appt->schedule->end_time)->format('g:i A') : '';
                                    $name = $appt->user?->name ?? 'Patient';
                                    $initial = strtoupper(substr($name, 0, 1));
                                    $apptDateKey = $appt->schedule?->date ? \Carbon\Carbon::parse($appt->schedule->date)->toDateString() : null;
                                    $isApptToday = $apptDateKey === now()->toDateString();
                                @endphp

                                <div class="flex flex-wrap items-center justify-between gap-4 px-4 py-4 md:px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="min-w-[120px] text-xs font-bold text-slate-700">{{ $start }} - {{ $end }}</div>

                                        <div class="flex items-center gap-3">
                                            <div class="grid h-10 w-10 place-items-center rounded-xl bg-violet-500 text-sm font-extrabold text-white">{{ $initial }}</div>
                                            <div>
                                                <div class="text-sm font-extrabold text-slate-900">{{ $name }}</div>
                                                <div class="text-xs font-semibold text-slate-500">Appointment ID#: {{ $appt->id }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        @php
                                            $statusClass = $appt->status === 'COMPLETED'
                                                ? 'bg-emerald-100 text-emerald-800'
                                                : ($appt->status === 'PENDING'
                                                    ? 'bg-amber-100 text-amber-800'
                                                    : 'bg-red-100 text-red-800');
                                        @endphp
                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-[11px] font-extrabold {{ $statusClass }}">
                                            @if($appt->status === 'COMPLETED')
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Completed
                                            @elseif($appt->status === 'PENDING')
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Upcoming
                                            @else
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Cancelled
                                            @endif
                                        </span>

                                        @if($appt->status === 'PENDING' && $isApptToday)
                                            <form method="POST" action="{{ route('admin.appointments.complete', $appt) }}">
                                                @csrf
                                                <button type="submit" class="rounded-lg bg-blue-700 px-4 py-2 text-xs font-extrabold text-white hover:bg-blue-800">Mark Complete</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="px-4 py-5 text-sm font-semibold text-slate-500 md:px-6">No appointments.</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="px-4 py-10 text-center text-sm font-semibold text-slate-600 md:px-6">
                        No appointments found.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
