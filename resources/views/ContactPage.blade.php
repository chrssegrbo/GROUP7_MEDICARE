@extends('LayoutPage')

@section('title', 'Contact')

@section('fullWidth', 'true')

@section('content')
    <div class="relative overflow-hidden">
        <img src="{{ asset('images/bg.jpg') }}" alt="Contact background" class="absolute inset-0 h-full w-full object-cover object-center" />
        <div class="absolute inset-0 bg-blue-950/75"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-16 text-center md:px-6 md:py-24">
            <h1 class="text-4xl font-extrabold tracking-tight text-white md:text-5xl">Contact Us</h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm font-semibold leading-7 text-white/85 md:text-base">
                We’re here to help you with your appointment needs. Get in touch and we’ll respond as soon as possible.
            </p>
        </div>
    </div>

    <div class="bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-12 md:px-6 md:py-16">
            <div class="grid gap-8 lg:grid-cols-2">
                <div>
                    <div class="text-lg font-extrabold text-slate-900">Get in touch</div>

                    <div class="mt-6 grid gap-6">
                        <div>
                            <div class="text-sm font-extrabold text-slate-900">Phone Number:</div>
                            <div class="mt-2 flex items-center gap-3 text-sm font-semibold text-slate-700">
                                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white text-blue-700 shadow-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                                        <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1A19.3 19.3 0 0 1 3.1 10.8 19.8 19.8 0 0 1 0 2.2 2 2 0 0 1 2 0h3a2 2 0 0 1 2 1.7c.1.8.3 1.6.6 2.3a2 2 0 0 1-.5 2.1L6 7a16 16 0 0 0 11 11l.9-1.1a2 2 0 0 1 2.1-.5c.7.3 1.5.5 2.3.6A2 2 0 0 1 22 16.9Z" />
                                    </svg>
                                </span>
                                <a class="text-blue-700 hover:underline" href="tel:+6332556780">(032) 255-6780</a>
                            </div>
                        </div>

                        <div>
                            <div class="text-sm font-extrabold text-slate-900">Email Address:</div>
                            <div class="mt-2 flex items-center gap-3 text-sm font-semibold text-slate-700">
                                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white text-blue-700 shadow-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5">
                                        <path d="M4 4h16v16H4z" />
                                        <path d="m4 6 8 7 8-7" />
                                    </svg>
                                </span>
                                <a class="text-blue-700 hover:underline" href="mailto:support@medicare.local">support@medicare.local</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="text-sm font-extrabold text-slate-900">Location</div>
                        <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                            <iframe
                                title="MediCare location map"
                                class="h-64 w-full"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://www.google.com/maps?q=Barangay%20Health%20Center%20Danao%20City%20Cebu&output=embed"
                            ></iframe>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="text-center">
                            <div class="text-lg font-extrabold text-slate-900">Send us a message</div>
                            <div class="mt-2 text-sm font-semibold text-slate-600">Fill out the form below and we’ll get back to you.</div>
                        </div>

                        <form class="mt-6 grid gap-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="text-xs font-extrabold text-slate-700">First name</label>
                                    <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" placeholder="First name" />
                                </div>
                                <div>
                                    <label class="text-xs font-extrabold text-slate-700">Last name</label>
                                    <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" placeholder="Last name" />
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-extrabold text-slate-700">Subject</label>
                                <select class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100">
                                    <option selected>Select a subject</option>
                                    <option>Booking concern</option>
                                    <option>Account support</option>
                                    <option>Clinic inquiry</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-extrabold text-slate-700">Message</label>
                                <textarea rows="5" class="mt-2 w-full resize-none rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100" placeholder="Tell us more about your inquiry..."></textarea>
                            </div>

                            <button type="button" class="mt-2 w-full rounded-xl bg-blue-700 px-4 py-3 text-sm font-extrabold text-white hover:bg-blue-800">Send message</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="mt-20">
                <div class="text-center">
                    <div class="text-lg font-extrabold text-slate-900">Frequently Asked Questions</div>
                </div>

                <div class="mx-auto mt-8 grid max-w-3xl gap-3">
                    <details class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-extrabold text-slate-900">
                            <span>What are your business hours?</span>
                            <span class="text-blue-700 group-open:rotate-45 transition">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5"><path d="M12 5v14" /><path d="M5 12h14" /></svg>
                            </span>
                        </summary>
                        <div class="mt-3 text-sm font-semibold text-slate-600">Monday to Friday, 9:00 AM – 5:00 PM.</div>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-extrabold text-slate-900">
                            <span>How do I book an appointment?</span>
                            <span class="text-blue-700 group-open:rotate-45 transition">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5"><path d="M12 5v14" /><path d="M5 12h14" /></svg>
                            </span>
                        </summary>
                        <div class="mt-3 text-sm font-semibold text-slate-600">Go to Booking, choose a doctor, then select an available date and time.</div>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-extrabold text-slate-900">
                            <span>Can I cancel my appointment?</span>
                            <span class="text-blue-700 group-open:rotate-45 transition">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" class="h-5 w-5"><path d="M12 5v14" /><path d="M5 12h14" /></svg>
                            </span>
                        </summary>
                        <div class="mt-3 text-sm font-semibold text-slate-600">Yes. You can cancel from the My Appointments page if the appointment is still upcoming.</div>
                    </details>
                </div>
            </div>
        </div>
    </div>
@endsection
