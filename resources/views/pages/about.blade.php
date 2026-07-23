@extends('layouts.app')

@section('title', 'About — built by Vashu Karn, made for Kathmandu renters')
@section('description', 'BhadaBinaDalal is a one-person mission to free Kathmandu\'s rental market from brokers. Built by Vashu Karn, a Nepali software engineer.')
@section('canonical', url('/about'))

@section('content')
<x-page-shell
    eyebrow="About us"
    title="A no-broker rental platform, built for Kathmandu"
    subtitle="We're trying to fix something that's been broken for decades: paying a stranger 25–100% of one month's rent just to introduce you to your future landlord.">

    <h2>The problem we exist for</h2>
    <p>
        If you've rented in Kathmandu valley in the last ten years, you know the dance.
        You see a "TO LET" sign, you call a number, a broker shows up.
        You pay <strong>"khoji bharna"</strong> just to be told the rent.
        You pay a commission if you take it.
        You pay another commission to the next broker for the next flat you check.
    </p>
    <p>
        Brokers <em>do</em> add value sometimes — when you're new to a city, when you're remote.
        But for the millions of Kathmandu residents who already know which locality they want,
        paying a middleman to do what Google Maps could do feels wrong. We agree.
    </p>

    <h2>What {{ config('app.name') }} does differently</h2>
    <ul>
        <li><strong>Owners post their own properties.</strong> Every listing is uploaded by the actual property owner — verified by SMS to a Nepali phone number, and capped at two listings per account so brokers can't quietly take over.</li>
        <li><strong>Renters talk directly to owners.</strong> We never sit between you. When you make a counter-offer, the owner sees it. When they accept, you see their phone number. No middleman, no commission, no "introduction fee."</li>
        <li><strong>Open-source maps.</strong> We use OpenStreetMap data so nobody pays Google rent on top.</li>
        <li><strong>It's free to post and free to rent.</strong> Always will be for the first version. If we charge later, it'll be for premium boosts — never for the basic listing or contact reveal.</li>
    </ul>

    <h2>Who's behind this</h2>
    <p>
        Hi, I'm <a href="https://vijaykarn.com.np/" target="_blank" rel="noopener">Vashu Karn</a> —
        a Nepali software engineer who built {{ config('app.name') }} as a single-person project
        because I got tired of paying brokers in Kathmandu's rental market.
        You can find more about me, my work and my other projects at
        <a href="https://vijaykarn.com.np/" target="_blank" rel="noopener">vijaykarn.com.np</a>.
    </p>
    <p>
        This site is not a registered company yet — it's an independent project trying to prove
        the idea works for Kathmandu before scaling. Feedback, listing reports, and feature ideas
        all go directly to me, not a support queue in another country.
    </p>

    <h2>Where we cover</h2>
    <p>
        Right now we focus on <strong>Kathmandu, Lalitpur and Bhaktapur</strong> — the three districts
        of the Kathmandu valley. We have particularly active coverage in
        <a href="/rentals-in/baneshwor">Baneshwor</a>, <a href="/rentals-in/sanepa">Sanepa</a>,
        <a href="/rentals-in/jhamsikhel">Jhamsikhel</a>, <a href="/rentals-in/pulchowk">Pulchowk</a>,
        <a href="/rentals-in/thamel">Thamel</a>, <a href="/rentals-in/boudha">Boudha</a>,
        <a href="/rentals-in/maharajgunj">Maharajgunj</a>, and <a href="/rentals-in/lazimpat">Lazimpat</a>.
        Want us in your area next? <a href="/contact">Tell us</a>.
    </p>

    <h2>How we make money (or don't, yet)</h2>
    <p>
        Honestly: we don't, yet. The current version of {{ config('app.name') }} is free for everyone.
        If this becomes a sustainable product, our pricing principles will be:
    </p>
    <ul>
        <li>The core marketplace — browsing, contacting owners, posting listings — stays free.</li>
        <li>Optional paid extras: premium placement, professional photo service, verified-owner badge.</li>
        <li>We will <strong>never</strong> charge renters a commission. That's the broker pattern we're built to replace.</li>
    </ul>

    <div class="mt-12 rounded-2xl bg-brand-50 p-6 ring-1 ring-brand-200">
        <h3 class="text-base font-semibold text-brand-900 mt-0">Got 30 seconds?</h3>
        <p class="mt-2 mb-0 text-sm text-brand-900">
            If you're a Kathmandu landlord, <a href="{{ route('register') }}" class="font-semibold underline">post your property for free</a>.
            If you're looking to rent, <a href="{{ route('properties.index') }}" class="font-semibold underline">start browsing</a>.
            If you'd just like to support a fellow Nepali project, share the site with one person who's apartment-hunting.
        </p>
    </div>
</x-page-shell>
@endsection
