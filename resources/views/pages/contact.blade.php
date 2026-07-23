@extends('layouts.app')

@section('title', 'Contact — get in touch with BhadaBinaDalal')
@section('description', 'Reach the BhadaBinaDalal team. Built by Vashu Karn — Nepali software engineer.')
@section('canonical', url('/contact'))

@section('content')
<x-page-shell
    eyebrow="Contact"
    title="Get in touch"
    subtitle="There's one person behind {{ config('app.name') }} right now — me. I read every message.">

    <h2>Quickest ways to reach me</h2>

    <div class="not-prose mt-6 grid gap-4 sm:grid-cols-2">
        <a href="https://vijaykarn.com.np/" target="_blank" rel="noopener"
           class="group flex items-start gap-4 rounded-2xl bg-white p-5 ring-1 ring-ink-200 transition hover:ring-brand-300 hover:bg-brand-50/40">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
            </span>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <h3 class="m-0 text-base font-semibold text-ink-900 group-hover:text-brand-800">My portfolio</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-ink-400 group-hover:text-brand-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                </div>
                <p class="mt-1 text-sm text-ink-600">
                    See who I am, the other things I've built, and the projects I'm working on. <span class="font-mono text-xs text-ink-500">vijaykarn.com.np</span>
                </p>
            </div>
        </a>

        <a href="mailto:hello@bhadabinadalal.com"
           class="group flex items-start gap-4 rounded-2xl bg-white p-5 ring-1 ring-ink-200 transition hover:ring-brand-300 hover:bg-brand-50/40">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
            </span>
            <div class="min-w-0">
                <h3 class="m-0 text-base font-semibold text-ink-900 group-hover:text-brand-800">Email</h3>
                <p class="mt-1 text-sm text-ink-600">
                    <span class="font-mono text-xs">hello@bhadabinadalal.com</span><br>
                    For listing reports, partnership ideas, or anything you can't say in 280 characters.
                </p>
            </div>
        </a>
    </div>

    <h2>What I'd love to hear about</h2>
    <ul>
        <li><strong>Bug reports</strong> — describe what you did, what you expected, what happened.</li>
        <li><strong>Suspicious listings</strong> — easier to use the "Report this listing" button on the listing page, but email works too.</li>
        <li><strong>Locality requests</strong> — outside the Kathmandu valley? Tell me where, and I'll prioritize based on demand.</li>
        <li><strong>Press / partnership</strong> — university housing offices, employers relocating staff, payment-gateway integrations.</li>
    </ul>

    <h2>What this is <em>not</em></h2>
    <ul>
        <li>Not a rental agency. I won't show you a flat or negotiate on your behalf.</li>
        <li>Not customer support for an individual landlord-tenant dispute — once you exchange contacts on the platform, the relationship is between the two of you.</li>
        <li>Not the place to ask for free legal advice. I'll point you toward a Nepali property lawyer if you need one.</li>
    </ul>

    <p class="mt-10 text-sm text-ink-500">
        Response time: usually under 48 hours. Faster if you mention "{{ config('app.name') }}" in the subject line so it doesn't get buried.
    </p>
</x-page-shell>
@endsection
