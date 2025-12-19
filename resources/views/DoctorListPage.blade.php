@extends('LayoutPage')

@section('title', 'Doctor List')

@push('page_styles')
    @vite(['resources/css/doctor-list.css'])
@endpush

@section('content')
    <div class="mc-doctors">
        <div class="mc-doctors-head">
            <div>
                <h1 class="mc-doctors-title">Doctor List</h1>
                <p class="mc-doctors-sub">Select a doctor to see available schedules.</p>
            </div>
            <a href="{{ route('home') }}" class="mc-doctors-link">Back to Home <span aria-hidden="true">→</span></a>
        </div>

        <form class="mc-doctors-search" method="GET" action="{{ route('booking.doctors') }}">
            <div class="mc-search-wrap">
                <div class="mc-search-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                </div>
                <input
                    class="mc-search-input"
                    type="text"
                    name="q"
                    value="{{ $query ?? '' }}"
                    placeholder="Search doctor name or specialization"
                />
                @if (!empty($query))
                    <a class="mc-search-clear" href="{{ route('booking.doctors') }}" aria-label="Clear search">×</a>
                @endif
            </div>
        </form>

        <div class="mc-grid">
            @forelse ($doctors as $doctor)
                @php
                    $rawName = (string) $doctor->name;
                    $clean = trim(str_ireplace(['dr.', 'dr'], '', $rawName));
                    $parts = array_values(array_filter(preg_split('/\s+/', $clean) ?: []));
                    $first = $parts[0] ?? '';
                    $last = $parts[count($parts) - 1] ?? '';
                    $initials = strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
                    $photo = $doctor->photo;
                    $photoUrl = null;
                    if ($photo) {
                        if (\Illuminate\Support\Str::startsWith($photo, ['http://', 'https://'])) {
                            $photoUrl = $photo;
                        } elseif (file_exists(public_path('images/' . ltrim($photo, '/')))) {
                            $photoUrl = asset('images/' . ltrim($photo, '/'));
                        }
                    }

                    $availableCount = (int) ($doctor->available_this_month_count ?? 0);
                    $availabilityLabel = $availableCount > 0 ? 'Available' : 'Fully booked';
                    $availabilityClass = $availableCount > 0 ? 'available' : 'full';
                @endphp

                <div class="mc-card">
                    <div class="mc-card-top">
                        <div class="mc-avatar">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $doctor->name }}" />
                            @else
                                <span>{{ $initials }}</span>
                            @endif
                        </div>

                        <div>
                            <div class="mc-name">{{ $doctor->name }}</div>
                            <div class="mc-spec">{{ $doctor->specialization }}</div>
                        </div>
                    </div>

                    @if ($doctor->bio)
                        <div class="mc-bio">{{ $doctor->bio }}</div>
                    @endif

                    <div class="mc-action">
                        <div class="mc-badge {{ $availabilityClass }}">{{ $availabilityLabel }}</div>
                        <a class="mc-cta" href="{{ route('booking.datetime', $doctor) }}">Choose date &amp; time →</a>
                    </div>
                </div>
            @empty
                <div class="mc-empty">
                    No doctor available
                </div>
            @endforelse
        </div>
    </div>
@endsection
