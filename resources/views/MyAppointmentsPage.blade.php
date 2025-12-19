@extends('LayoutPage')

@section('title', 'My Appointments')

@push('page_styles')
    @vite(['resources/css/appointments.css'])
@endpush

@push('page_scripts')
    @vite(['resources/js/appointments.js'])
@endpush

@section('content')
    @php
        $order = [
            'PENDING' => 'Upcoming',
            'COMPLETED' => 'Completed',
            'CANCELLED' => 'Cancelled',
        ];
        $grouped = $appointments->groupBy('status');
        $countPending = ($grouped->get('PENDING') ?? collect())->count();
        $countCompleted = ($grouped->get('COMPLETED') ?? collect())->count();
        $countCancelled = ($grouped->get('CANCELLED') ?? collect())->count();
        $defaultStatus = $countPending > 0 ? 'PENDING' : ($countCompleted > 0 ? 'COMPLETED' : 'CANCELLED');
    @endphp

    <div class="mc-appts">
        <div class="mc-appts-head">
            <div>
                <h1 class="mc-appts-title">Manage Appointments</h1>
                <p class="mc-appts-sub">View your bookings by status.</p>
            </div>
        </div>

        <div class="mc-tabs" data-mc-tabs data-mc-default="{{ $defaultStatus }}">
            <button type="button" class="mc-tab" data-mc-tab="PENDING">
                Upcoming
                <span class="mc-tab-count">{{ $countPending }}</span>
            </button>
            <button type="button" class="mc-tab" data-mc-tab="COMPLETED">
                Completed
                <span class="mc-tab-count">{{ $countCompleted }}</span>
            </button>
            <button type="button" class="mc-tab" data-mc-tab="CANCELLED">
                Cancelled
                <span class="mc-tab-count">{{ $countCancelled }}</span>
            </button>
        </div>

        <div class="mc-sections">
            @foreach ($order as $status => $label)
                @php
                    $items = $grouped->get($status, collect());
                @endphp

                <section class="mc-section" data-mc-section="{{ $status }}">
                    <div class="mc-section-head">
                        <div class="mc-section-title">{{ $label }}</div>
                        <div class="mc-section-count">{{ $items->count() }} total</div>
                    </div>

                    <div class="mc-list">
                        @forelse ($items as $appointment)
                            <div class="mc-card">
                                <div class="mc-card-top">
                                    <div>
                                        @php
                                            $startTime = $appointment->schedule?->start_time;
                                            $endTime = $appointment->schedule?->end_time;
                                            $startFmt = $startTime ? \Carbon\Carbon::parse($startTime)->format('g:i A') : '';
                                            $endFmt = $endTime ? \Carbon\Carbon::parse($endTime)->format('g:i A') : '';
                                        @endphp
                                        <div class="mc-doc">{{ $appointment->doctor?->name }}</div>
                                        <div class="mc-meta">
                                            {{ optional($appointment->schedule?->date)->format('Y-m-d') }}
                                            ({{ $startFmt }} - {{ $endFmt }})
                                        </div>
                                        <div class="mc-id">Appointment ID: {{ $appointment->id }}</div>
                                    </div>

                                    <div class="flex items-center gap-8">
                                        <div class="mc-badge
                                            @if ($appointment->status === 'PENDING') pending
                                            @elseif ($appointment->status === 'COMPLETED') completed
                                            @else cancelled @endif
                                        ">
                                            {{ $appointment->status === 'PENDING' ? 'UPCOMING' : $appointment->status }}
                                        </div>

                                        @if ($appointment->status === 'CANCELLED')
                                            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" data-mc-delete-form>
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    class="mc-icon-danger"
                                                    data-mc-delete
                                                    data-mc-doctor="{{ $appointment->doctor?->name }}"
                                                    aria-label="Delete appointment"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-4 w-4">
                                                        <path d="M3 6h18" stroke-linecap="round" />
                                                        <path d="M8 6V4h8v2" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M6 6l1 16h10l1-16" stroke-linejoin="round" />
                                                        <path d="M10 11v6" stroke-linecap="round" />
                                                        <path d="M14 11v6" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if ($appointment->status === 'PENDING')
                                    <div class="mc-actions">
                                        <button
                                            type="button"
                                            class="mc-ticket"
                                            data-mc-ticket
                                            data-mc-ticket-id="{{ $appointment->id }}"
                                            data-mc-ticket-doctor="{{ $appointment->doctor?->name }}"
                                            data-mc-ticket-date="{{ optional($appointment->schedule?->date)->format('Y-m-d') }}"
                                            data-mc-ticket-time="{{ $startFmt }} - {{ $endFmt }}"
                                            data-mc-ticket-patient="{{ auth()->user()?->name }}"
                                        >
                                            View ticket
                                        </button>
                                        <button
                                            type="button"
                                            class="mc-cancel"
                                            data-mc-cancel
                                            data-mc-action="{{ route('appointments.cancel', $appointment) }}"
                                            data-mc-doctor="{{ $appointment->doctor?->name }}"
                                        >
                                            Cancel appointment
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="mc-empty">
                                <div class="mc-empty-illu" aria-hidden="true">
                                    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22 52C22 35.431 35.431 22 52 22H68C84.569 22 98 35.431 98 52V68C98 84.569 84.569 98 68 98H52C35.431 98 22 84.569 22 68V52Z" fill="rgba(22,119,255,0.10)"/>
                                        <path d="M45 39H75C79.418 39 83 42.582 83 47V71C83 75.418 79.418 79 75 79H45C40.582 79 37 75.418 37 71V47C37 42.582 40.582 39 45 39Z" fill="#FFFFFF" stroke="rgba(15,23,42,0.12)" stroke-width="2"/>
                                        <path d="M45 50H75" stroke="rgba(15,23,42,0.22)" stroke-width="3" stroke-linecap="round"/>
                                        <path d="M45 60H67" stroke="rgba(15,23,42,0.22)" stroke-width="3" stroke-linecap="round"/>
                                        <path d="M45 70H60" stroke="rgba(15,23,42,0.22)" stroke-width="3" stroke-linecap="round"/>
                                        <circle cx="86" cy="34" r="10" fill="rgba(22,119,255,0.14)" stroke="rgba(22,119,255,0.22)" stroke-width="2"/>
                                        <path d="M86 29V39M81 34H91" stroke="rgba(11,42,106,0.95)" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="mc-empty-title">No {{ strtolower($label) }} appointments</div>
                                <div class="mc-empty-sub">When you have {{ strtolower($label) }} appointments, they will appear here.</div>
                            </div>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>

        @if ($appointments->isEmpty())
            <div class="mc-section" style="margin-top: 16px;">
                <div style="color: rgba(15,23,42,.72);">No appointments found for this user.</div>
            </div>
        @endif
    </div>

    <div class="mc-modal" id="mcCancelModal" aria-hidden="true">
        <div class="mc-modal-backdrop" id="mcCancelBackdrop"></div>
        <div class="mc-modal-card" role="dialog" aria-modal="true">
            <div class="mc-modal-icon" aria-hidden="true">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 9V13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M12 16H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M10.29 4.86L2.82 18.5C2.24 19.55 3 20.86 4.23 20.86H19.77C21 20.86 21.76 19.55 21.18 18.5L13.71 4.86C13.1 3.75 11.9 3.75 10.29 4.86Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="mc-modal-title" id="mcCancelTitle">Cancel appointment?</div>
            <div class="mc-modal-sub">Are you sure you want to cancel your booking? Select a reason to proceed.</div>

            <form id="mcCancelForm" method="POST" action="#" style="margin-top: 0;">
                @csrf
                <input id="mcCancelReason" type="hidden" name="reason" value="" />
            </form>

            <div class="mc-reasons">
                <button type="button" class="mc-reason" data-mc-reason="Not available on that date/time">Not available on that date/time</button>
                <button type="button" class="mc-reason" data-mc-reason="Booked by mistake">Booked by mistake</button>
                <button type="button" class="mc-reason" data-mc-reason="Found another clinic/doctor">Found another clinic/doctor</button>
            </div>

            <button type="button" class="mc-confirm" data-mc-confirm>Cancel appointment</button>
            <button type="button" class="mc-keep" data-mc-close-modal>Close</button>
        </div>
    </div>

    <div class="mc-modal" id="mcDeleteModal" aria-hidden="true">
        <div class="mc-modal-backdrop" id="mcDeleteBackdrop"></div>
        <div class="mc-modal-card" role="dialog" aria-modal="true">
            <div class="mc-modal-icon" aria-hidden="true" style="background: rgba(239,68,68,.10);">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M8 6V4h8v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6 6l1 16h10l1-16" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                    <path d="M10 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M14 11v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>

            <div class="mc-modal-title" id="mcDeleteTitle">Delete appointment?</div>
            <div class="mc-modal-sub">Are you sure you want to delete this cancelled appointment?</div>

            <form id="mcDeleteForm" method="POST" action="#" style="margin-top: 16px;">
                @csrf
                @method('DELETE')
                <button type="submit" class="mc-confirm" style="margin-top: 0;">Yes, delete</button>
            </form>

            <button type="button" class="mc-keep" data-mc-delete-close>Cancel</button>
        </div>
    </div>

    <div class="mc-modal" id="mcTicketModal" aria-hidden="true">
        <div class="mc-modal-backdrop" id="mcTicketBackdrop"></div>
        <div class="mc-modal-card" role="dialog" aria-modal="true">
            <div class="mc-ticket-wrap">
                <div class="mc-ticket-head">
                    <div class="mc-ticket-title">Appointment Ticket</div>
                    <div class="mc-ticket-sub">Show this to the clinic assistant/secretary.</div>
                </div>

                <div class="mc-ticket-body">
                    <div class="mc-ticket-row">
                        <div class="mc-ticket-label">Appointment ID</div>
                        <div class="mc-ticket-value" data-mc-ticket-out-id>—</div>
                    </div>
                    <div class="mc-ticket-row">
                        <div class="mc-ticket-label">Patient</div>
                        <div class="mc-ticket-value" data-mc-ticket-out-patient>—</div>
                    </div>
                    <div class="mc-ticket-row">
                        <div class="mc-ticket-label">Doctor</div>
                        <div class="mc-ticket-value" data-mc-ticket-out-doctor>—</div>
                    </div>
                    <div class="mc-ticket-row">
                        <div class="mc-ticket-label">Date</div>
                        <div class="mc-ticket-value" data-mc-ticket-out-date>—</div>
                    </div>
                    <div class="mc-ticket-row">
                        <div class="mc-ticket-label">Time</div>
                        <div class="mc-ticket-value" data-mc-ticket-out-time>—</div>
                    </div>

                    <div class="mc-ticket-bar" aria-hidden="true"></div>
                </div>

                <div class="mc-ticket-actions">
                    <button type="button" class="mc-ticket-print" data-mc-ticket-print>Print</button>
                    <button type="button" class="mc-keep" data-mc-ticket-close>Close</button>
                </div>
            </div>
        </div>
    </div>

    <div id="mcToast" class="mc-toast">Booking cancelled successfully</div>
@endsection
