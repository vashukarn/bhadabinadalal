@extends('layouts.app')

@section('title', 'Terms & Conditions — BhadaBinaDalal')
@section('description', 'The rules of using BhadaBinaDalal: what you may post, what we may remove, and the limits of our responsibility.')
@section('canonical', url('/terms'))

@section('content')
<x-page-shell
    eyebrow="Terms & Conditions"
    title="Terms & Conditions"
    subtitle="Last updated {{ \Carbon\Carbon::create(2026, 5, 26)->format('d F Y') }}. Please read these before posting a listing or making a bid. By using {{ config('app.name') }} you agree to all of the below.">

    <div class="not-prose mb-6 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">
        <strong>Plain-English summary:</strong> Be honest in what you post. Don't be a broker pretending to be an owner. We can remove your listing if you break the rules. We don't get involved in disputes once you exchange contacts. Nepal law applies. Have a lawyer review the formal version below before relying on it for anything important.
    </div>

    <h2>1. Who these terms apply to</h2>
    <p>
        These Terms govern the relationship between you ("you", "user", "owner", "renter") and {{ config('app.name') }} ("we", "us", "the platform"), an independent project operated by Vashu Karn from Kathmandu, Nepal.
        By creating an account, posting a listing, sending a bid, or otherwise using the platform, you accept these Terms and our <a href="{{ url('/privacy') }}">Privacy Policy</a>.
    </p>
    <p>You must be at least 18 years old and legally capable of entering a rental agreement in Nepal to use the platform.</p>

    <h2>2. The platform is a directory, not an agent</h2>
    <p>
        {{ config('app.name') }} provides a neutral marketplace where property owners post rental listings and prospective renters discover them. We do not own, lease, manage, broker, or guarantee any property listed on the platform. We are not a real estate agent, broker (<em>dalal</em>), or property manager under any Nepali statute.
    </p>
    <p>
        Any agreement — viewing, rental, deposit, lease, or otherwise — is made directly between the property owner and the renter. We are not a party to it and accept no liability arising from it.
    </p>

    <h2>3. Account and identity rules</h2>
    <ul>
        <li>One person, one account. Multiple accounts by the same person to evade limits is prohibited.</li>
        <li>One verified Nepali mobile number per account, unique across the platform.</li>
        <li>Maximum two (2) active or draft listings per account, enforced by the platform.</li>
        <li>You are responsible for the security of your account credentials and any activity that happens under your account.</li>
        <li>You may not transfer, sell, or share your account.</li>
    </ul>

    <h2>4. The no-broker rule</h2>
    <p>
        {{ config('app.name') }} exists specifically to remove intermediaries from the rental relationship. <strong>You may not use the platform if you are acting as a broker, agent, or intermediary on behalf of a property you do not personally own.</strong>
    </p>
    <p>
        Pretending to be the owner of a property when you are in fact a broker, sub-letter without owner consent, or other intermediary, is a material breach of these Terms and grounds for immediate account termination, listing removal, and a permanent ban of your phone number and IP from the platform.
    </p>
    <p>
        We use automated systems — including but not limited to perceptual photo hashing, address-geohash matching, behavioural analysis, and renter-submitted reports — to detect broker activity. We may shadow-ban, suspend, or terminate listings and accounts based on these signals at our sole discretion.
    </p>

    <h2>5. Listing content rules</h2>
    <p>You may only post a property if:</p>
    <ul>
        <li>You are the legal owner of the property or have explicit written permission from the owner;</li>
        <li>The property is genuinely available for rent at the price and terms you state;</li>
        <li>The photos are of the actual property — not stock images, not photos from another listing;</li>
        <li>The address, locality, rent, bedroom count and other facts are accurate to the best of your knowledge.</li>
    </ul>
    <p>You may not post:</p>
    <ul>
        <li>Properties that are not actually available, are already rented, or are listed as "bait" to collect leads;</li>
        <li>Discriminatory rental terms based on caste, religion, ethnicity, gender, marital status, sexual orientation, or disability — Nepali constitutional protections apply;</li>
        <li>Properties for unlawful use (commercial activities in residential zones without permit, etc.);</li>
        <li>Sexually explicit content, hate speech, or anything otherwise illegal under Nepali law.</li>
    </ul>

    <h2>6. License you grant us for your content</h2>
    <p>
        By posting a listing, you grant {{ config('app.name') }} a worldwide, non-exclusive, royalty-free, sub-licensable license to host, display, reproduce, modify (for display purposes such as resizing and cropping), and distribute your listing text and photos for the purpose of operating, promoting, and improving the platform. This license ends when you delete the listing, except for content reasonably retained in backups for a limited period.
    </p>
    <p>
        You represent and warrant that you own or have the necessary rights to grant this license, and that your content does not infringe third-party rights.
    </p>

    <h2>7. Bids, counter-offers, and contact reveals</h2>
    <p>
        Counter-offers ("bids") sent through the platform are non-binding expressions of interest until both parties confirm in writing (digital signature, signed rental agreement, or equivalent). Acceptance of a bid on the platform reveals the owner's phone number to the renter and opens a chat thread but does not in itself create a rental agreement.
    </p>
    <p>
        You may not use bid messages to send spam, advertise unrelated services, or harass another user.
    </p>

    <h2>8. Reports and moderation</h2>
    <p>
        Any user may report a listing or another user. Three (3) independent reports against the same listing will automatically place it under review and hide it from public search until reviewed. We may also act on a single report if the evidence is strong (e.g. obvious scam).
    </p>
    <p>
        We do not guarantee a specific response time on reports. We may remove content, suspend or terminate accounts, and ban phone numbers, IPs, or device fingerprints at our sole discretion, with or without prior notice, when we reasonably believe these Terms or Nepali law have been violated.
    </p>

    <h2>9. Fees</h2>
    <p>
        The core platform — creating an account, posting up to two listings, browsing listings, bidding, and contacting verified owners — is currently free of charge. We reserve the right to introduce paid features (premium placement, professional photo service, verified-owner badges) with at least 30 days' notice via the platform and email.
    </p>
    <p>
        We will <strong>never</strong> charge a renter a commission, finder's fee, or success fee on a successful rental.
    </p>

    <h2>10. Listing expiry and renewal</h2>
    <p>
        Published listings automatically expire 60 days after publication. The owner receives a renewal reminder via SMS and dashboard before expiry. Expired listings drop out of public search but remain in the owner's dashboard for 90 additional days before permanent deletion.
    </p>

    <h2>11. Aggregated listings ("posted on behalf")</h2>
    <p>
        To bootstrap the platform we may seed listings from publicly visible sources (e.g. publicly accessible Facebook groups, classified ads). These listings are clearly marked <em>"Posted on owner's behalf — unclaimed"</em> and credit the original phone number as the contact.
    </p>
    <p>
        If you are the actual owner of an aggregated listing, you may claim ownership at any time via the on-page "Claim this listing" flow, which verifies you via SMS to the listed phone number. After claiming, the listing is transferred to your account and counts toward your 2-listing cap. If you object to your property being listed at all, email us at <a href="mailto:hello@bhadabinadalal.com">hello@bhadabinadalal.com</a> with proof of ownership and we will remove it within 7 days.
    </p>

    <h2>12. Disclaimers</h2>
    <p>
        The platform is provided <strong>"as is"</strong> and <strong>"as available"</strong>. We make no warranty that the platform will be uninterrupted, error-free, secure against all attacks, or that any listing is accurate, available, or fairly priced.
    </p>
    <p>
        Information about properties — including rent, deposit, area, photos, owner identity, ownership status, and availability — is provided by users, not verified by us in every case. <strong>You are responsible for verifying any property in person before paying any money, signing any agreement, or committing in any way.</strong>
    </p>
    <p>
        We do not endorse any user or property. The presence of a "Verified Owner" or similar badge means we performed a specific verification (e.g. phone OTP, document upload) — it does not guarantee the legitimacy of any commercial transaction.
    </p>

    <h2>13. Limitation of liability</h2>
    <p>
        To the maximum extent permitted by Nepali law, in no event shall {{ config('app.name') }}, Vashu Karn, or any contributor to the platform be liable for any indirect, incidental, special, consequential, or punitive damages, including but not limited to loss of rent, lost deposits, scams perpetrated by other users, property damage, or personal injury arising from your use of the platform.
    </p>
    <p>
        Our aggregate liability for any direct damages, if any, shall not exceed the greater of (a) the fees you paid to us in the 12 months preceding the claim, or (b) NPR 5,000.
    </p>

    <h2>14. Indemnity</h2>
    <p>
        You agree to indemnify, defend, and hold harmless {{ config('app.name') }}, Vashu Karn, and any contributors from any claim, demand, loss, or expense (including reasonable legal fees) arising from (a) your use of the platform, (b) your content, (c) your breach of these Terms, or (d) your violation of any law or third-party right.
    </p>

    <h2>15. Termination</h2>
    <p>
        You may close your account at any time from your dashboard. We may suspend or terminate your account, with or without notice, for any breach of these Terms or for any conduct we reasonably believe harms the platform or other users. Termination does not refund any prepaid fees.
    </p>
    <p>
        Sections 6 (License), 12 (Disclaimers), 13 (Limitation of liability), 14 (Indemnity), 17 (Governing law) and any obligations that by their nature should survive termination, do survive.
    </p>

    <h2>16. Changes to these Terms</h2>
    <p>
        We may update these Terms from time to time. Material changes will be notified via the platform and, where appropriate, by email at least 14 days before they take effect. Continued use after the change date constitutes acceptance.
    </p>

    <h2>17. Governing law and dispute resolution</h2>
    <p>
        These Terms are governed by the laws of <strong>Nepal</strong>. Any dispute that cannot be resolved amicably shall be subject to the exclusive jurisdiction of the competent courts in <strong>Kathmandu, Nepal</strong>. You agree that small-claims style disputes (under NPR 500,000) will first be attempted to be resolved via direct written communication for 30 days before any formal proceedings.
    </p>

    <h2>18. Contact</h2>
    <p>
        Questions about these Terms? Email <a href="mailto:hello@bhadabinadalal.com">hello@bhadabinadalal.com</a>, or visit the <a href="{{ url('/contact') }}">contact page</a>.
    </p>

    <p class="mt-10 text-xs text-ink-500">
        These Terms are provided as a working starting point. They have not been reviewed by a Nepali advocate. Before relying on them for a material business decision, please have a qualified Nepali lawyer review and adapt them to your circumstances.
    </p>
</x-page-shell>
@endsection
