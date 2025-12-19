@extends('AdminLayoutPage')

@section('title', "Doctor's Calendar")

@section('content')
    @php
        $monthLabel = $month->format('F Y');
        $prevMonth = $month->copy()->subMonthNoOverflow()->format('Y-m');
        $nextMonth = $month->copy()->addMonthNoOverflow()->format('Y-m');
        $dow = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    @endphp

    <div class="mx-auto max-w-6xl">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="text-3xl font-extrabold text-slate-900">Doctor's Calendar</div>
                <div class="mt-2 text-sm font-semibold text-slate-600">
                    {{ $doctor?->name ?? 'Doctor' }}
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <a class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" aria-label="Previous month" href="{{ route('admin.leave.index') }}?month={{ $prevMonth }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                            <path d="M15 6L9 12L15 18" />
                        </svg>
                    </a>

                    <div class="min-w-[180px] text-center text-sm font-extrabold text-slate-900">{{ $monthLabel }}</div>

                    <a class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" aria-label="Next month" href="{{ route('admin.leave.index') }}?month={{ $nextMonth }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                            <path d="M9 6L15 12L9 18" />
                        </svg>
                    </a>
                </div>

                <div class="text-sm font-bold text-slate-600">
                    Click a date to toggle leave
                </div>
            </div>

            <div class="mt-6 grid grid-cols-7 gap-2">
                @foreach($dow as $d)
                    <div class="text-center text-xs font-extrabold text-slate-500">{{ $d }}</div>
                @endforeach

                @foreach($days as $day)
                    @php
                        $dayDate = \Carbon\Carbon::parse($day['date']);
                        $isOut = ! $day['inMonth'];
                        $isLeave = (bool) ($day['isLeave'] ?? false);
                        $isSunday = (bool) ($day['isSunday'] ?? false);
                        $isToday = (bool) ($day['isToday'] ?? false);
                        $isHoliday = (bool) ($day['isHoliday'] ?? false);
                        $isPast = (bool) ($day['isPast'] ?? false);
                        $isLocked = $isOut || $isPast || $isHoliday;

                        $base = 'rounded-2xl border p-3 text-left transition';
                        $state = $isOut
                            ? 'border-slate-100 bg-slate-50 text-slate-300'
                            : (($isPast || $isHoliday)
                                ? 'border-slate-200 bg-slate-50 text-slate-500'
                                : ($isLeave
                                ? 'border-red-200 bg-red-50 text-red-800 hover:bg-red-100'
                                : 'border-slate-200 bg-white text-slate-800 hover:bg-slate-50'));
                    @endphp

                    <div class="{{ $base }} {{ $state }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-sm font-extrabold">{{ $day['day'] }}</div>
                            @if($isToday && ! $isOut)
                                <span class="rounded-full bg-blue-700 px-2 py-0.5 text-[10px] font-extrabold text-white">TODAY</span>
                            @endif
                        </div>

                        @if(! $isOut)
                            <div class="mt-2">
                                @if($isLocked)
                                    <div class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-center text-xs font-extrabold text-slate-500">
                                        {{ $isHoliday ? 'Holiday' : ($isPast ? 'Past date' : '') }}
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.leave.toggle') }}">
                                        @csrf
                                        <input type="hidden" name="date" value="{{ $day['date'] }}" />
                                        <input type="hidden" name="month" value="{{ $month->format('Y-m') }}" />
                                        <button type="submit" class="w-full rounded-xl px-3 py-2 text-xs font-extrabold
                                            {{ $isLeave ? 'bg-red-600 text-white hover:bg-red-700' : 'bg-blue-700 text-white hover:bg-blue-800' }}">
                                            {{ $isLeave ? 'Remove leave' : 'Mark leave' }}
                                        </button>
                                    </form>
                                @endif

                                <div class="mt-2 text-[11px] font-bold {{ $isHoliday ? 'text-slate-500' : ($isSunday ? 'text-slate-400' : ($isLeave ? 'text-red-700' : 'text-slate-500')) }}">
                                    {{ $isLeave ? 'On leave' : ($isHoliday ? 'Holiday' : ($isSunday ? 'Sunday' : ($isPast ? 'Past date' : 'Available'))) }}
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
