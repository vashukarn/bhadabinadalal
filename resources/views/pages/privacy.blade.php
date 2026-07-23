@extends('layouts.app')

@section('title', 'Privacy Policy — BhadaBinaDalal')
@section('description', 'How BhadaBinaDalal collects, uses, and protects your personal data — written in plain English.')
@section('canonical', url('/privacy'))

@section('content')
<x-page-shell
    eyebrow="Privacy Policy"
    title="Privacy Policy"
    subtitle="Last updated {{ \Carbon\Carbon::create(2026, 5, 26)->format('d F Y') }}. Plain-English explanation of what we collect, what we do with it, and what your rights are.">

    <div class="not-prose mb-6 rounded-xl bg-brand-50 px-4 py-3 text-sm text-brand-900 ring-1 ring-brand-200">
        <strong>One-paragraph summary:</strong> we collect what we need to run the platform (your name, email, Nepali phone for OTP verification, listing details). We never sell your data. We share your phone number with another user only after you accept a bid or click "Reveal contact". You can delete your account anytime.
    </div>

    <h2>1. Who we are</h2>
    <p>
        {{ config('app.name') }} ("we", "us") is an independent platform operated by Vashu Karn from Kathmandu, Nepal. This Privacy Policy explains how we handle personal information when you visit or use the platform. If you have questions, contact us at <a href="mailto:hello@bhadabinadalal.com">hello@bhadabinadalal.com</a>.
    </p>

    <h2>2. What we collect</h2>

    <h3>Information you give us</h3>
    <ul>
        <li><strong>Account info:</strong> name, email address, Nepali mobile number, password (stored as a one-way hash — we never see the plaintext).</li>
        <li><strong>Listing content:</strong> property title, description, address, locality, latitude/longitude, rent, photos, amenities, available-for preferences.</li>
        <li><strong>Bid &amp; conversation content:</strong> the rent you offered, your move-in date, the note you sent the owner; chat messages once a conversation opens.</li>
        <li><strong>Profile changes &amp; password updates</strong> you make in your dashboard.</li>
        <li><strong>Reports &amp; support messages</strong> you submit.</li>
    </ul>

    <h3>Information we collect automatically</h3>
    <ul>
        <li><strong>Device &amp; browser info:</strong> IP address, browser type, screen size, referrer URL, pages visited, timestamps.</li>
        <li><strong>Listing engagement:</strong> view counts on listings, favourites you save, your search filter history (linked to your account if logged in, otherwise anonymous).</li>
        <li><strong>Cookies:</strong> a single session cookie to keep you logged in, plus a CSRF token cookie for security. No advertising or tracking cookies.</li>
    </ul>

    <h3>Information from third parties</h3>
    <ul>
        <li><strong>Phone OTP verification</strong> via Firebase Authentication: when you verify your phone, Firebase confirms to us that the number you control matches the one on your account. We do not receive your password from Firebase.</li>
        <li><strong>Map tiles &amp; geocoding</strong> via OpenStreetMap: when you load a map, OpenStreetMap servers see your IP and the map tiles you request. We do not control their data handling.</li>
    </ul>

    <h2>3. What we do with it</h2>
    <ul>
        <li><strong>Run the platform:</strong> show your listings to renters, deliver bids to owners, route chats to the right account.</li>
        <li><strong>Verify identity:</strong> SMS OTP to confirm your phone is real and uniquely yours.</li>
        <li><strong>Detect abuse:</strong> match photo hashes, address geohashes, IP and behavioural signals to detect brokers, scams, and duplicate accounts.</li>
        <li><strong>Improve the product:</strong> aggregate anonymous engagement statistics (which localities people search most, which filters get used) to prioritise features.</li>
        <li><strong>Communicate with you:</strong> send transactional emails (bid received, bid accepted, listing about to expire) and infrequent product updates. You can opt out of non-essential emails anytime.</li>
        <li><strong>Comply with the law:</strong> respond to lawful requests from Nepali authorities.</li>
    </ul>
    <p><strong>We do not sell your personal data to anyone, ever.</strong></p>

    <h2>4. When we share data with other people</h2>
    <ul>
        <li><strong>Other users you interact with:</strong> your name and avatar are visible to anyone who sees your listing or your bid. Your phone number is shown to the other party only after a bid acceptance or a successful "Reveal contact" action. Your email is never shown to other users.</li>
        <li><strong>Service providers we use:</strong>
            <ul>
                <li>Firebase (Google) for phone OTP and chat — see <a href="https://firebase.google.com/support/privacy" target="_blank" rel="noopener">Firebase privacy</a>.</li>
                <li>OpenStreetMap for map tiles — see <a href="https://wiki.osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener">OSMF privacy</a>.</li>
                <li>Our hosting provider in Nepal stores the database and uploaded files in their data centre.</li>
                <li>SMS gateway (e.g. Sparrow SMS) — receives the recipient phone number and message body for each OTP/notification we send.</li>
            </ul>
        </li>
        <li><strong>Legal requests:</strong> we may disclose information if required by a valid Nepali court order or government request, after assessing the legitimacy of the request.</li>
        <li><strong>Business transfer:</strong> if {{ config('app.name') }} is acquired or its operations are transferred, we'll notify you and your data may transfer along with the platform under the same terms.</li>
    </ul>

    <h2>5. How long we keep your data</h2>
    <ul>
        <li><strong>Account info:</strong> as long as your account exists, plus 90 days after deletion for legal/dispute purposes.</li>
        <li><strong>Published listings:</strong> until you delete them or 60 days after they expire (whichever is earlier), then archived for 90 more days.</li>
        <li><strong>Bid &amp; chat history:</strong> retained while either party still has an account, then deleted within 12 months after the last interaction.</li>
        <li><strong>OTP codes:</strong> 10 minutes from creation, then physically deleted.</li>
        <li><strong>Logs:</strong> 30 days for routine logs, up to 1 year for security/abuse logs.</li>
    </ul>

    <h2>6. Your rights</h2>
    <p>You can, at any time:</p>
    <ul>
        <li><strong>Access</strong> the personal data we hold about you (visible in your dashboard, or on request).</li>
        <li><strong>Correct</strong> your name, email, or password via your profile page.</li>
        <li><strong>Delete</strong> your account — this removes your listings, bids, and chat history except where we are legally required to retain them.</li>
        <li><strong>Export</strong> your listings and chat history in a machine-readable format on request.</li>
        <li><strong>Object</strong> to specific processing — e.g. opt out of non-essential emails.</li>
        <li><strong>Withdraw consent</strong> to phone OTP verification, in which case you can no longer post listings or reveal owner contacts.</li>
    </ul>
    <p>Requests go to <a href="mailto:hello@bhadabinadalal.com">hello@bhadabinadalal.com</a>. We'll respond within 30 days.</p>

    <h2>7. Security</h2>
    <p>
        We take reasonable technical and organisational measures to protect your data: passwords are hashed (bcrypt with cost 12), connections are HTTPS-only in production, database access is restricted, and we keep our software up to date.
    </p>
    <p>
        No system is 100% secure. If we ever discover a breach affecting your personal data, we'll notify affected users within 72 hours and explain what happened and what we're doing about it.
    </p>

    <h2>8. Children</h2>
    <p>
        {{ config('app.name') }} is not intended for users under 18. We do not knowingly collect personal data from anyone under 18. If you believe we have, please contact us so we can delete it.
    </p>

    <h2>9. International data transfers</h2>
    <p>
        Some of our service providers (Firebase, OSM, Google Fonts) store data outside Nepal — primarily in the EU and the USA. By using the platform you consent to your data being processed in those jurisdictions, which may have different privacy laws than Nepal.
    </p>

    <h2>10. Changes to this policy</h2>
    <p>
        Material changes will be notified via the platform and email at least 14 days before they take effect. The "last updated" date at the top of this page always reflects the current version.
    </p>

    <h2>11. Contact</h2>
    <p>
        For any privacy question, request, or complaint:<br>
        Email: <a href="mailto:hello@bhadabinadalal.com">hello@bhadabinadalal.com</a><br>
        Postal: BhadaBinaDalal, Kathmandu, Nepal (full address provided on request).
    </p>
</x-page-shell>
@endsection
