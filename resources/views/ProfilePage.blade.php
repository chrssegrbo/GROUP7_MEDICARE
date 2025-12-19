@extends('LayoutPage')

@section('title', 'Profile')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black tracking-tight">Profile</h1>
            <p class="mt-1 text-slate-600">View your information and manage your details.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col items-center text-center">
                    <div class="relative">
                        <div class="h-40 w-40 rounded-full flex items-center justify-center shadow-sm" style="background: radial-gradient(110% 110% at 20% 10%, #7c83ff 0%, #6d42c7 55%, #3a2b84 100%);">
                            @if ($user->profile_photo)
                                <img class="h-36 w-36 rounded-full object-cover border border-white/70" src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile photo" />
                            @else
                                <div class="h-36 w-36 rounded-full flex items-center justify-center text-white font-black text-5xl" style="background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.22);">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <button
                            type="button"
                            class="absolute bottom-2 right-2 inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/70 bg-white/95 shadow-sm"
                            data-profile-photo-open
                            aria-label="Change profile photo"
                        >
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 7L10.2 5.4C10.5 5 11 4.8 11.5 4.8H12.5C13 4.8 13.5 5 13.8 5.4L15 7" stroke="rgba(79,70,229,.95)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M7 7H17C19.2 7 21 8.8 21 11V16C21 18.2 19.2 20 17 20H7C4.8 20 3 18.2 3 16V11C3 8.8 4.8 7 7 7Z" stroke="rgba(79,70,229,.95)" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M12 17C13.7 17 15 15.7 15 14C15 12.3 13.7 11 12 11C10.3 11 9 12.3 9 14C9 15.7 10.3 17 12 17Z" stroke="rgba(79,70,229,.95)" stroke-width="2"/>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-7 text-2xl font-black text-slate-900">{{ $user->name }}</div>
                    <div class="mt-1 text-xs text-slate-500">Patient ID: #{{ str_pad((string) $user->id, 5, '0', STR_PAD_LEFT) }}</div>

                    <div class="mt-6 w-full rounded-2xl border border-slate-200 bg-slate-50 p-4 text-left">
                        <div class="grid">
                            <div class="flex items-center justify-between py-2.5 text-sm">
                                <span class="text-slate-500">Total Visits</span>
                                <span class="font-black text-slate-900">{{ $totalVisits ?? 0 }}</span>
                            </div>
                            <div class="h-px bg-slate-200"></div>
                            <div class="flex items-center justify-between py-2.5 text-sm">
                                <span class="text-slate-500">Upcoming</span>
                                <span class="font-black text-slate-900">{{ $upcoming ?? 0 }}</span>
                            </div>
                            <div class="h-px bg-slate-200"></div>
                            <div class="flex items-center justify-between py-2.5 text-sm">
                                <span class="text-slate-500">Last Visit</span>
                                <span class="font-black text-slate-900">{{ $lastVisit ?? '—' }}</span>
                            </div>
                            <div class="h-px bg-slate-200"></div>
                            <div class="flex items-center justify-between py-2.5 text-sm">
                                <span class="text-slate-500">Member Since</span>
                                <span class="font-black text-slate-900">{{ $memberSince ?? '—' }}</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="hidden" data-profile-photo-form>
                        @csrf
                        <input type="hidden" name="name" value="{{ $user->name }}" />
                        <input type="hidden" name="age" value="{{ $user->age }}" />
                        <input type="hidden" name="address" value="{{ $user->address }}" />
                        <input type="hidden" name="date_of_birth" value="{{ $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '' }}" />
                        <input type="hidden" name="gender" value="{{ $user->gender }}" />
                        <input type="hidden" name="blood_type" value="{{ $user->blood_type }}" />
                        <input type="hidden" name="phone_number" value="{{ $user->phone_number }}" />
                        <input type="hidden" name="emergency_contact_name" value="{{ $user->emergency_contact_name }}" />
                        <input type="hidden" name="emergency_contact_phone" value="{{ $user->emergency_contact_phone }}" />
                        <input type="file" name="profile_photo" accept="image/*" class="hidden" data-profile-photo-input />
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-lg font-black text-slate-900">Personal Information</div>
                        <div class="mt-1 text-sm text-slate-600">Your profile details are shown below.</div>
                    </div>
                    <button type="button" class="inline-flex items-center gap-2 rounded-2xl border border-indigo-200 bg-white px-4 py-2 text-sm font-black text-indigo-700" data-profile-edit-open>
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-xl bg-indigo-50 border border-indigo-200">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="M16.5 3.5C17.3 2.7 18.7 2.7 19.5 3.5C20.3 4.3 20.3 5.7 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        Edit Info
                    </button>
                </div>

                @php
                    $mcProfileIncomplete = !($user?->phone_number) || !($user?->address) || !($user?->date_of_birth) || !($user?->gender);
                @endphp
                @if ($mcProfileIncomplete)
                    <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50 p-4">
                        <div class="text-sm font-black text-slate-900">Your profile is incomplete</div>
                        <div class="mt-1 text-sm font-semibold text-slate-600">Please click <span class="font-black text-blue-700">Edit Info</span> and fill out the required details so you can book your appointments smoothly.</div>
                    </div>
                @endif

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">FULL NAME</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->name }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">DATE OF BIRTH</div>
                        <div class="mt-2 font-semibold text-slate-900">
                            {{ $user->date_of_birth ? $user->date_of_birth->format('F j, Y') : '—' }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">GENDER</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->gender ?? '—' }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">BLOOD TYPE</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->blood_type ?? '—' }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">EMAIL ADDRESS</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->email }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">PHONE NUMBER</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->phone_number ?? '—' }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 md:col-span-2" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">ADDRESS</div>
                        <div class="mt-2 font-semibold text-slate-900">{{ $user->address ?? '—' }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 md:col-span-2" style="border: 1px solid rgba(148,163,184,.40); border-left: 4px solid #4f46e5;">
                        <div class="text-[11px] font-black tracking-wider text-slate-500">EMERGENCY CONTACT</div>
                        <div class="mt-2 font-semibold text-slate-900">
                            @php
                                $mcEcName = $user->emergency_contact_name;
                                $mcEcPhone = $user->emergency_contact_phone;
                            @endphp
                            {{ $mcEcName ? $mcEcName : '—' }}{{ $mcEcPhone ? ' - ' . $mcEcPhone : '' }}
                        </div>
                    </div>
                </div>

                <div class="mt-6 hidden" data-profile-edit-panel>
                    <div class="rounded-3xl border border-slate-200 bg-white p-5">
                        <div class="text-sm font-black text-slate-900">Edit details</div>
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold">Full Name</label>
                                <input name="name" value="{{ old('name', $user->name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold">Date of Birth</label>
                                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold">Gender</label>
                                    <select name="gender" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100">
                                        @php($mcGender = old('gender', $user->gender))
                                        <option value="" {{ $mcGender === null || $mcGender === '' ? 'selected' : '' }}>—</option>
                                        <option value="Male" {{ $mcGender === 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $mcGender === 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ $mcGender === 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold">Blood Type</label>
                                    <input name="blood_type" value="{{ old('blood_type', $user->blood_type) }}" placeholder="e.g. O+" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold">Phone Number</label>
                                    <input name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="e.g. +63..." class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold">Age</label>
                                    <input name="age" value="{{ old('age', $user->age) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold">Address</label>
                                    <input name="address" value="{{ old('address', $user->address) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold">Emergency Contact Name</label>
                                    <input name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold">Emergency Contact Phone</label>
                                    <input name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold">Change Profile Picture</label>
                                <input type="file" name="profile_photo" accept="image/*" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" />
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <button class="rounded-2xl bg-slate-900 px-4 py-2.5 text-white text-sm font-black" type="submit">Save changes</button>
                                <button class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold" type="button" data-profile-edit-close>Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10">
        <div class="mx-auto grid max-w-xl gap-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-black text-red-700">
                    Logout
                </button>
            </form>

            <form method="POST" action="{{ route('profile.destroy') }}" data-delete-account-form>
                @csrf
                @method('DELETE')
                <button type="button" class="w-full rounded-2xl border border-red-300 bg-red-600 px-4 py-3 text-sm font-black text-white hover:bg-red-700" data-delete-account-open>
                    Delete Account
                </button>
            </form>
        </div>
    </div>

    <div id="mcDeleteAccountModal" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-900/60 px-4">
        <div class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="text-lg font-black text-slate-900">Delete account?</div>
            <div class="mt-2 text-sm font-semibold text-slate-600">
                This action will permanently delete your account and remove your appointment history.
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button type="button" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-700" data-delete-account-cancel>
                    Cancel
                </button>
                <button type="button" class="rounded-2xl bg-red-600 px-4 py-2.5 text-sm font-black text-white hover:bg-red-700" data-delete-account-confirm>
                    Yes, delete
                </button>
            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const panel = document.querySelector('[data-profile-edit-panel]');
            const openers = Array.from(document.querySelectorAll('[data-profile-edit-open]'));
            const closer = document.querySelector('[data-profile-edit-close]');

            const photoBtn = document.querySelector('[data-profile-photo-open]');
            const photoForm = document.querySelector('[data-profile-photo-form]');
            const photoInput = document.querySelector('[data-profile-photo-input]');

            function openPanel() {
                if (!panel) return;
                panel.classList.remove('hidden');
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function closePanel() {
                if (!panel) return;
                panel.classList.add('hidden');
            }

            openers.forEach((btn) => btn.addEventListener('click', openPanel));
            if (closer) closer.addEventListener('click', closePanel);

            if (photoBtn && photoInput) {
                photoBtn.addEventListener('click', () => {
                    photoInput.click();
                });
            }

            if (photoInput && photoForm) {
                photoInput.addEventListener('change', () => {
                    if (!photoInput.files || photoInput.files.length === 0) return;
                    photoForm.submit();
                });
            }

            const deleteForm = document.querySelector('[data-delete-account-form]');
            const deleteOpen = document.querySelector('[data-delete-account-open]');
            const deleteModal = document.getElementById('mcDeleteAccountModal');
            const deleteCancel = document.querySelector('[data-delete-account-cancel]');
            const deleteConfirm = document.querySelector('[data-delete-account-confirm]');

            function openDeleteModal() {
                if (!deleteModal) return;
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            }

            function closeDeleteModal() {
                if (!deleteModal) return;
                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');
            }

            if (deleteOpen) deleteOpen.addEventListener('click', openDeleteModal);
            if (deleteCancel) deleteCancel.addEventListener('click', closeDeleteModal);
            if (deleteModal) {
                deleteModal.addEventListener('click', (e) => {
                    if (e.target === deleteModal) closeDeleteModal();
                });
            }

            if (deleteConfirm && deleteForm) {
                deleteConfirm.addEventListener('click', () => {
                    deleteForm.submit();
                });
            }
        });
    </script>
@endpush
