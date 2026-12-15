@extends('layouts.public')

@section('title', 'Request a demo — Daxivo')
@section('meta_description', 'Contact Daxivo Analytics Solutions or request a workspace walkthrough.')

@section('content')
<section class="bg-bg py-20">
    <div class="mx-auto w-full max-w-shell px-margin grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5 space-y-4">
            <p class="text-xs tracking-label text-text-faint case-label">Contact &amp; Demo</p>
            <h1 class="font-display text-4xl font-heading tracking-heading">Request a demo</h1>
            <p class="text-base text-text-muted">Tell us about your API portfolio and team structure. We will follow up to schedule a walkthrough.</p>
            <div class="border-t border-border pt-6 text-sm text-text-muted space-y-1">
                <p class="font-strong text-text">Daxivo Analytics Solutions (Pvt) Ltd</p>
                <p>No. 33, Station Road, Matara, 81000, Sri Lanka</p>
            </div>
        </div>

        <div class="lg:col-span-7 border border-border bg-surface p-8">
            @if(session('status'))
                <div class="mb-6 border border-link bg-bg p-4 text-sm text-text" role="status">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 border border-border-strong bg-bg p-4 text-sm text-text" role="alert">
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
                    <span>I consent to Daxivo storing this inquiry to respond to my demo request.</span>
                </label>

                <button type="submit" class="bg-accent px-6 py-3 text-base text-on-accent hover:bg-accent-hover">
                    Submit request
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
