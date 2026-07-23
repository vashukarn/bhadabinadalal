<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $defaultTitle = 'Find a rental in Kathmandu — direct from owners';
        $defaultDesc = 'Browse verified rental homes, apartments and rooms in Kathmandu, Lalitpur, and Bhaktapur. Talk directly to owners — no brokers.';
        $defaultImage = asset('og-cover.jpg');
        $pageTitle = trim(View::yieldContent('title', $defaultTitle));
        $pageDesc = trim(View::yieldContent('description', $defaultDesc));
        $pageImage = trim(View::yieldContent('og_image', $defaultImage));
        $canonicalUrl = trim(View::yieldContent('canonical', url()->current()));
        $fullTitle = $pageTitle.' · '.config('app.name', 'BhadaBinaDalal');
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta name="theme-color" content="#0e1a14">

    {{-- Open Graph --}}
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($pageImage)<meta property="og:image" content="{{ $pageImage }}">@endif
    <meta property="og:locale" content="en_NP">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    @if ($pageImage)<meta name="twitter:image" content="{{ $pageImage }}">@endif

    {{-- Organization JSON-LD (shown site-wide) --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('app.name'),
        'url' => url('/'),
        'logo' => asset('logo.png'),
        'description' => $defaultDesc,
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Kathmandu Valley, Nepal',
        ],
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>

    @fonts
    @if (config('firebase.enabled'))
        <script>window.FirebaseConfig = @json(config('firebase.web'));</script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="h-full bg-ink-50 text-ink-900 antialiased">

<header class="bg-ink-950 text-white">
    <div class="mx-auto flex max-w-screen-2xl items-center gap-8 px-6 py-4">
        <nav class="flex items-center gap-7 text-sm">
            <a href="{{ route('properties.index') }}" class="font-medium hover:text-brand-400">Browse</a>
            @auth
                <a href="{{ route('dashboard.overview') }}" class="font-medium hover:text-brand-400">Dashboard</a>
            @endauth
        </nav>

        <a href="{{ route('home') }}" class="ml-auto mr-auto">
            <x-brand-logo :inverted="true" />
        </a>

        <div class="flex items-center gap-5 text-sm">
            @auth
                <a href="{{ route('owner.properties.create') }}" class="hidden md:inline font-medium hover:text-brand-400">Post a Property</a>
                <a href="#" class="hidden md:inline font-medium hover:text-brand-400">Help</a>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2">
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="" class="h-9 w-9 rounded-full bg-white object-cover ring-2 ring-white/10">
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 z-50 mt-2 w-52 rounded-xl bg-white py-2 text-ink-900 shadow-lg ring-1 ring-ink-100" x-cloak>
                        <div class="px-4 py-2 text-xs text-ink-500">{{ auth()->user()->email }}</div>
                        <a href="{{ route('dashboard.overview') }}" class="block px-4 py-2 text-sm hover:bg-ink-100">Dashboard</a>
                        <a href="{{ route('dashboard.listings') }}" class="block px-4 py-2 text-sm hover:bg-ink-100">My Listings</a>
                        <a href="{{ route('dashboard.bids.received') }}" class="block px-4 py-2 text-sm hover:bg-ink-100">Bids Received</a>
                        <a href="{{ route('dashboard.saved') }}" class="block px-4 py-2 text-sm hover:bg-ink-100">Saved Properties</a>
                        <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 text-sm hover:bg-ink-100">Profile</a>
                        @if (in_array(auth()->user()->email, config('admin.emails', []), true))
                            <div class="my-1 border-t border-ink-100"></div>
                            <a href="{{ route('admin.intake') }}" class="block px-4 py-2 text-sm text-brand-700 hover:bg-brand-50">⚡ Admin · Intake</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm hover:bg-ink-100">Log out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="font-medium hover:text-brand-400">Log in</a>
                <a href="{{ route('register') }}" class="rounded-full bg-white/10 px-4 py-1.5 font-medium ring-1 ring-white/20 hover:bg-white/15">Sign up</a>
            @endauth
        </div>
    </div>

    @hasSection('subheader')
        <div class="border-t border-white/5">
            <div class="mx-auto max-w-screen-2xl px-6 py-3">
                @yield('subheader')
            </div>
        </div>
    @endif
</header>

<main class="min-h-[calc(100vh-80px)]">
    @yield('content')
</main>

<footer class="border-t border-ink-100 bg-white">
    <div class="mx-auto max-w-screen-2xl px-6 py-10 text-sm text-ink-500">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-2">
                <x-brand-logo size="sm" />
                <span>· Rent direct from owners across Kathmandu, Lalitpur &amp; Bhaktapur.</span>
            </div>
            <div class="flex flex-wrap gap-x-5 gap-y-2">
                <a href="{{ route('pages.about') }}" class="hover:text-ink-900">About</a>
                <a href="{{ route('pages.how-it-works') }}" class="hover:text-ink-900">How it works</a>
                <a href="{{ route('pages.safety-tips') }}" class="hover:text-ink-900">Safety tips</a>
                <a href="{{ route('pages.contact') }}" class="hover:text-ink-900">Contact</a>
                <a href="{{ route('pages.terms') }}" class="hover:text-ink-900">Terms</a>
                <a href="{{ route('pages.privacy') }}" class="hover:text-ink-900">Privacy</a>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-400">
            <span>© {{ date('Y') }} {{ config('app.name') }}. Built by <a href="https://vijaykarn.com.np/" target="_blank" rel="noopener" class="text-ink-500 hover:text-ink-900">Vashu Karn</a>. Map data © OpenStreetMap contributors.</span>
        </div>
    </div>
</footer>

@livewireScripts
@stack('scripts')
</body>
</html>
