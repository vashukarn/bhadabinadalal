@extends('layouts.app')

@section('title', 'How it works — renting in Kathmandu without a broker')
@section('description', 'A two-minute walkthrough of how to find a rental, make an offer, and move in — all directly with the property owner.')
@section('canonical', url('/how-it-works'))

@section('content')
<x-page-shell
    eyebrow="How it works"
    title="Find your next home in three steps. Skip the broker."
    subtitle="The whole flow is designed so renters and owners talk to each other directly. No agents, no commissions, no fake leads.">

    <h2>If you're looking to rent</h2>

    <h3>1 · Browse without signing up</h3>
    <p>
        Open <a href="{{ route('properties.index') }}">Browse Rentals</a> and filter by locality,
        price range, bedroom count or amenities. Use the map view to see exactly where each property sits in the valley.
        You don't need an account just to look — that's the whole point.
    </p>

    <h3>2 · Make a counter-offer or save it</h3>
    <p>
        Found a place you like? You can:
    </p>
    <ul>
        <li>Tap the heart to save it to your account.</li>
        <li>Send a <strong>counter-offer</strong> — your proposed rent + ideal move-in date + a short note. The owner can accept, decline, or counter you back.</li>
    </ul>
    <p>
        Counter-offers are how we let you negotiate without a broker in the middle. The owner sees exactly what you've offered. No "broker forgot to mention" surprises.
    </p>

    <h3>3 · Owner accepts → contact + chat unlocked</h3>
    <p>
        When the owner accepts your offer (or you accept their counter), two things happen:
    </p>
    <ul>
        <li>Their phone number becomes visible to you. Call them, visit the property.</li>
        <li>A private chat thread opens on your dashboard so you can sort out viewing times and paperwork in writing.</li>
    </ul>
    <p>
        From here on, everything is between you and the owner. We never take a cut.
    </p>

    <hr class="my-12 border-ink-200">

    <h2>If you own a property to rent out</h2>

    <h3>1 · Sign up with your Nepali mobile</h3>
    <p>
        Create a free account in 60 seconds. We send a one-time code to your <strong>+977</strong> phone number to verify it's really you.
        That phone number ties to your account — one phone, one account, max two listings. This is how we keep brokers out.
    </p>

    <h3>2 · Post your listing</h3>
    <p>
        Fill in the basics (rent, bedrooms, area), drop the map pin on your property, pick a few amenities, and upload photos.
        Most owners finish in 5–10 minutes. Your listing is live the moment you publish.
    </p>

    <h3>3 · Review bids, accept the renter you like</h3>
    <p>
        Renters send counter-offers with their proposed rent, move-in date and a short note about themselves.
        Accept the one that fits, decline the rest, or send back your own number. Once you accept, the renter sees your phone — and you see theirs.
    </p>

    <hr class="my-12 border-ink-200">

    <h2>What it costs</h2>
    <p>
        <strong>Nothing.</strong> Posting a property is free. Browsing is free. Contacting owners is free.
        We make no commission on a successful rental — ever. We may offer optional paid extras in the future
        (premium placement, professional photos), but the core marketplace stays free.
    </p>

    <h2>How we keep it broker-free</h2>
    <ul>
        <li><strong>One phone per account</strong> — Nepali mobile, verified by SMS.</li>
        <li><strong>Two-listing cap per account</strong> — enough for a genuine multi-property owner, not enough for a broker.</li>
        <li><strong>Renter reports</strong> — three reports auto-hides a suspicious listing.</li>
        <li><strong>Duplicate detection</strong> — same address + same photos posted by a different account gets flagged automatically.</li>
        <li><strong>60-day listing freshness</strong> — stale broker inventory drops out of search naturally.</li>
    </ul>

    <p class="mt-10">
        Got a question we didn't answer? <a href="{{ url('/contact') }}">Get in touch</a>.
    </p>
</x-page-shell>
@endsection
