@extends('LayoutPage')

@section('title', 'Doctor List Page')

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
            <a href="{{ route('home') }}" class="mc-doctors-link">Back to Home</a>
        </div>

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
                        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($photo)) {
                            $photoUrl = asset('storage/' . ltrim($photo, '/'));
                        }
                    }
                @endphp

                <a href="{{ route('booking.datetime', $doctor) }}" class="mc-card">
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
                        <div class="mc-pill">Available schedules</div>
                        <div class="mc-cta">Choose date &amp; time →</div>
                    </div>
                </a>
            @empty
                <div class="mc-empty">
                    No doctors yet. Add doctors via database/seeders so this page has data.
                </div>
            @endforelse
        </div>
    </div>
@endsection
