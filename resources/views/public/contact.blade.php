@extends('layouts.public')

@section('title', 'Request a demo — Daxivo')
@section('meta_description', 'Contact Daxivo Analytics Solutions or request a walkthrough of Daxivo Console.')

@if(config('daxivo.turnstile_site_key'))
@push('head')
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
@endif

@section('content')
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5 space-y-6">
            <div class="space-y-3">
                <p class="text-xs tracking-label text-link case-label">Contact &amp; Demo</p>
                <h1 class="font-display text-4xl font-heading tracking-heading">Request a demo</h1>
                <p class="text-base text-text-muted leading-relaxed">Tell us about your API portfolio and team structure. We will follow up via email to schedule a walkthrough of Daxivo Console.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=900&q=80" alt="Product walkthrough and consultation" loading="lazy" class="w-full h-48 object-cover border border-border bg-plate">
            <div class="border-t border-border pt-6 text-sm text-text-muted space-y-4">
                <div>
                    <p class="font-strong text-text">Daxivo Analytics Solutions (Pvt) Ltd, Sri Lanka</p>
                    <p>No. 33, Station Road, Matara, Sri Lanka, 81000</p>
                    <p class="text-xs mt-1">Phone: <a href="tel:+94410950281" class="text-link hover:underline">+94 41 095 0281</a></p>
                </div>
                <div>
                    <p class="font-strong text-text">Daxivo Analytics Solutions Inc., United States</p>
                    <p>101 Park Avenue, New York, NY 10178, USA</p>
                    <p class="text-xs mt-1">Phone: <a href="tel:+12125550147" class="text-link hover:underline">+1 (212) 555-0147</a></p>
                </div>
                <div>
                    <p class="font-strong text-text">Support &amp; General Inquiries</p>
                    <p class="text-xs mt-1">Email: <a href="mailto:hello@daxivo.net" class="text-link hover:underline">hello@daxivo.net</a></p>
                </div>
                <x-social-links size="sm" :show-labels="true" />
            </div>
        </div>

        <div class="lg:col-span-7 border border-border bg-surface p-8">
            @if(session('status'))
                <div class="mb-6 border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-text" role="status">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-text" role="alert">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-5">
                @csrf
                <!-- Honeypot -->
                <div class="hidden" aria-hidden="true">
                    <label for="website_url">Website</label>
                    <input id="website_url" type="text" name="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="name" class="block text-sm font-strong mb-1.5">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border border-border-strong bg-bg px-3.5 py-2.5 text-sm text-text">
                </div>

                <div>
                    <label for="work_email" class="block text-sm font-strong mb-1.5">Work email</label>
                    <input id="work_email" type="email" name="work_email" value="{{ old('work_email') }}" required
                           class="w-full border border-border-strong bg-bg px-3.5 py-2.5 text-sm text-text">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="company" class="block text-sm font-strong mb-1.5">Company</label>
                        <input id="company" type="text" name="company" value="{{ old('company') }}" required
                               class="w-full border border-border-strong bg-bg px-3.5 py-2.5 text-sm text-text">
                    </div>
                    <div>
                        <label for="team_size" class="block text-sm font-strong mb-1.5">Team size</label>
                        <select id="team_size" name="team_size" class="w-full border border-border-strong bg-bg px-3.5 py-2.5 text-sm text-text">
                            <option value="">Select...</option>
                            @foreach(['1-10', '11-50', '51-200', '201+'] as $size)
                                <option value="{{ $size }}" @selected(old('team_size') === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-strong mb-1.5">Message</label>
                    <textarea id="message" name="message" rows="4" required
                              class="w-full border border-border-strong bg-bg px-3.5 py-2.5 text-sm text-text">{{ old('message') }}</textarea>
                </div>

                <label class="flex items-start gap-2.5 text-sm text-text-muted">
                    <input type="checkbox" name="consent_given" value="1" @checked(old('consent_given')) required class="mt-1">
                    <span>I consent to Daxivo storing this inquiry to respond to my demo request in accordance with the <a href="{{ route('legal.show', 'privacy') }}" class="text-link hover:underline">Privacy Policy</a>.</span>
                </label>

                @if(config('daxivo.turnstile_site_key'))
                    <div class="cf-turnstile" data-sitekey="{{ config('daxivo.turnstile_site_key') }}" data-theme="dark"></div>
                @endif

                <button type="submit" class="inline-flex items-center gap-2 bg-accent px-6 py-3 text-base font-medium text-on-accent hover:bg-accent-hover transition-quiet">
                    <span>Submit request</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
