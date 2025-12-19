@extends('LayoutPage')

@section('title', 'Date And Time')

@push('page_styles')
    @vite(['resources/css/date-time.css'])
@endpush

@push('page_scripts')
    @vite(['resources/js/date-time.js'])
@endpush

@section('content')
    <div class="mc-dt">
        <div class="mc-dt-head">
            <div>
                <h1 class="mc-dt-title">Date &amp; Time</h1>
                <p class="mc-dt-sub">Choose an available schedule for <span class="font-medium">{{ $doctor->name }}</span> ({{ $doctor->specialization }}).</p>
            </div>
            <a href="{{ route('booking.doctors') }}" class="mc-dt-link">Back to Doctor List</a>
        </div>

        @php
            $monthLabel = $month->format('F Y');
            $prevMonth = $month->copy()->subMonthNoOverflow()->format('Y-m');
            $nextMonth = $month->copy()->addMonthNoOverflow()->format('Y-m');
            $todayMonth = now()->startOfMonth()->format('Y-m');

            $dow = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        @endphp

        <section class="mc-cal" data-mc-step-select>
            <div class="mc-cal-top">
                <div class="mc-cal-month">{{ $monthLabel }}</div>
                <div class="mc-cal-actions">
                    <a class="mc-cal-btn" aria-label="Previous month" href="{{ route('booking.datetime', $doctor) }}?month={{ $prevMonth }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a class="mc-cal-btn" aria-label="Next month" href="{{ route('booking.datetime', $doctor) }}?month={{ $nextMonth }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mc-cal-grid">
                @foreach ($dow as $d)
                    <div class="mc-cal-dow">{{ $d }}</div>
                @endforeach

                @foreach ($days as $day)
                    @php
                        $dateKey = $day['date'];
                        $am = $availability[$dateKey]['AM']['count'] ?? 0;
                        $pm = $availability[$dateKey]['PM']['count'] ?? 0;
                        $isOut = ! $day['inMonth'];
                        $isHoliday = (bool) ($day['isHoliday'] ?? false);
                        $isSunday = (bool) ($day['isSunday'] ?? false);
                        $isLeave = (bool) ($day['isLeave'] ?? false);
                    @endphp

                    <div class="mc-day {{ $isOut ? 'out' : '' }} {{ ($isHoliday || $isLeave) ? 'holiday' : '' }}">
                        <div class="mc-day-num">
                            <span>{{ $day['day'] }}</span>
                            @if (($isHoliday || $isLeave) && ! $isOut)
                                <span class="mc-holiday">{{ $isLeave ? 'LEAVE' : 'HOLIDAY' }}</span>
                            @endif
                        </div>

                        <div class="mc-pill-row">
                            @if (! $isOut && ! $isSunday && ! $isHoliday && ! $isLeave && $am > 0)
                                <a class="mc-slot-pill" href="#slots" data-mc-date="{{ $dateKey }}" data-mc-session="AM">
                                    <span>AM</span>
                                    <small>{{ $am }} slots</small>
                                </a>
                            @endif
                            @if (! $isOut && ! $isSunday && ! $isHoliday && ! $isLeave && $pm > 0)
                                <a class="mc-slot-pill pm" href="#slots" data-mc-date="{{ $dateKey }}" data-mc-session="PM">
                                    <span>PM</span>
                                    <small>{{ $pm }} slots</small>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div id="slots" class="mc-slot-section" data-mc-panel data-mc-step-select>
            <div class="mc-panel-title" data-mc-panel-title>Select a time slot</div>
            <div class="mc-panel-sub" data-mc-panel-sub>Pick a day above to see available AM/PM slots.</div>

            <div class="mc-slots" data-mc-slots>
                
            </div>

            <div class="mc-flow-actions hidden" data-mc-flow-actions>
                <button type="button" class="mc-btn" data-mc-next disabled>Next</button>
            </div>
        </div>

        <div class="mc-review hidden" data-mc-review>
            <div class="mc-review-head">
                <div>
                    <div class="mc-review-title">Booking Details</div>
                    <div class="mc-review-sub">Review your appointment before confirming.</div>
                </div>
                <button type="button" class="mc-review-close" data-mc-review-close aria-label="Close">×</button>
            </div>

            <div class="mc-review-grid">
                <div class="mc-review-item">
                    <div class="mc-review-label">Patient</div>
                    <div class="mc-review-value" data-mc-patient>—</div>
                </div>
                <div class="mc-review-item">
                    <div class="mc-review-label">Appointment ID</div>
                    <div class="mc-review-value" data-mc-appointment-id>—</div>
                </div>
                <div class="mc-review-item">
                    <div class="mc-review-label">Doctor</div>
                    <div class="mc-review-value" data-mc-doctor>—</div>
                </div>
                <div class="mc-review-item">
                    <div class="mc-review-label">Date</div>
                    <div class="mc-review-value" data-mc-review-date>—</div>
                </div>
                <div class="mc-review-item">
                    <div class="mc-review-label">Time</div>
                    <div class="mc-review-value" data-mc-time>—</div>
                </div>
            </div>

            <div class="mc-review-actions">
                <button type="button" class="mc-btn secondary" data-mc-back>Edit</button>
                <button type="button" class="mc-btn" data-mc-confirm disabled>Confirm booking</button>
            </div>
        </div>

        <script>
            window.mcAvailability = @json($availability);
            window.mcBookingRoutes = {
                preview: @json(route('booking.preview')),
                confirm: @json(route('booking.confirm')),
                appointments: @json(route('appointments.index')),
            };
        </script>
    </div>
@endsection
