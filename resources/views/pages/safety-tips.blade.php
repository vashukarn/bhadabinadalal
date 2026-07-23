@extends('layouts.app')

@section('title', 'Safety tips — rent smart in Kathmandu')
@section('description', 'Visit before you pay. Verify the owner. Get the agreement in writing. Quick safety rules for renting through BhadaBinaDalal.')
@section('canonical', url('/safety-tips'))

@section('content')
<x-page-shell
    eyebrow="Safety tips"
    title="Rent smart. Don't get scammed."
    subtitle="A few minutes of checking up front saves months of headaches later. Most rental scams in Nepal share the same patterns — and most are easy to avoid.">

    <h2>The five rules that catch 90% of scams</h2>

    <ol>
        <li>
            <strong>Always visit the property in person before paying anything.</strong>
            No advance payment of any kind — not a "booking fee," not "blocking money," not a small token to "hold" the flat for you.
            If the listed owner won't let you visit, walk away.
        </li>
        <li>
            <strong>Verify the owner is the actual owner.</strong>
            Ask to see the <em>Lal Purja</em> (land title certificate) and a citizenship (<em>Nagarikta</em>) ID with a matching name.
            A real owner will show you. A broker pretending to be the owner will dodge.
        </li>
        <li>
            <strong>Pay rent and deposit only after a written agreement is signed.</strong>
            Use a standard Nepali rental agreement that includes both parties' names, address of the property, monthly rent, deposit amount, notice period (usually 1 month), and a clear refund clause for the deposit.
        </li>
        <li>
            <strong>Always pay through traceable methods.</strong>
            Prefer eSewa, Khalti, IMEPay, or bank transfer to the owner's account in their own name. Avoid cash where possible. Get a written receipt for any cash.
        </li>
        <li>
            <strong>Never share your OTP.</strong>
            {{ config('app.name') }} will never call or message you asking for your phone verification code. Neither will any genuine landlord.
        </li>
    </ol>

    <h2>Red flags that should make you pause</h2>

    <ul>
        <li><strong>Rent that's way below market</strong> — if a 2BHK in Sanepa is listed at Rs. 8,000, it's almost certainly a scam.</li>
        <li><strong>"Owner is out of country, I'm their relative/agent"</strong> — classic scam setup to justify advance payments.</li>
        <li><strong>The owner refuses to meet at the property</strong> — there's no good reason for this.</li>
        <li><strong>Pressure to pay today "before someone else takes it"</strong> — real landlords don't move at gunpoint pace.</li>
        <li><strong>Asks for ID copies via WhatsApp before even meeting</strong> — a normal landlord asks for ID at signing, not during chat.</li>
        <li><strong>Photos look professional but interior matches a different building</strong> — reverse-image search the cover photo on Google to check.</li>
    </ul>

    <h2>If you're an owner, protecting yourself matters too</h2>

    <ul>
        <li><strong>Vet the renter as much as they vet you.</strong> Ask for a citizenship copy, employer details, and a reference from their previous landlord.</li>
        <li><strong>Write the agreement clearly.</strong> Specify what's included (water, electricity meter, parking) and what isn't.</li>
        <li><strong>Take photos of the property's condition</strong> at handover. Saves arguments about damage at move-out.</li>
        <li><strong>Don't accept advance payment to "block" the property without an agreement.</strong> If something goes sideways, you'll be the one in trouble.</li>
    </ul>

    <h2>Reporting suspicious listings</h2>

    <p>
        Every listing on {{ config('app.name') }} has a <strong>Report this listing</strong> button at the bottom of the page.
        Three reports auto-hides a property from search results pending our review.
        Common reasons to report:
    </p>
    <ul>
        <li>Broker pretending to be the owner</li>
        <li>Fake or non-existent property</li>
        <li>Stolen / misleading photos</li>
        <li>Price differs from what the "owner" is asking</li>
        <li>Already rented but still listed</li>
    </ul>

    <h2>What we do on our end</h2>

    <ul>
        <li>Every owner must verify their <strong>Nepali phone number</strong> by SMS before posting.</li>
        <li><strong>One phone, one account, max two listings</strong> — this is how we make the platform expensive for brokers to game.</li>
        <li>We <strong>detect duplicate photos</strong> across accounts using perceptual hashing — same photo posted from different accounts gets flagged.</li>
        <li>We <strong>detect duplicate addresses</strong> via geohashing — same property posted by two accounts gets flagged.</li>
        <li>Listings <strong>expire after 60 days</strong> so stale inventory doesn't pile up.</li>
    </ul>

    <p>
        We're not a rental agency. We can't show up at your viewing or arbitrate a deposit dispute.
        What we can do is make it much harder for bad actors to operate on the platform, and give you the tools to verify the people you meet here.
    </p>

    <div class="mt-12 rounded-2xl bg-amber-50 p-6 ring-1 ring-amber-200">
        <p class="mb-0 text-sm text-amber-900">
            <strong>If you've been scammed:</strong> report the listing immediately, contact the Nepal Police Cyber Bureau (1144 or <a href="https://nepalpolice.gov.np/" target="_blank" rel="noopener">nepalpolice.gov.np</a>),
            and email us at <a href="mailto:support@bhadabinadalal.com">support@bhadabinadalal.com</a> so we can ban the responsible account.
        </p>
    </div>
</x-page-shell>
@endsection
