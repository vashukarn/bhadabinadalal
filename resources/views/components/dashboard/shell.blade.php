@props(['active' => 'overview', 'title' => 'Dashboard'])

@php
    $user = auth()->user();
    $listingsCount = $user->properties()->count();
    $cap = \App\Models\Property::MAX_PER_USER;
    $bidsReceivedCount = \App\Models\Bid::query()
        ->whereIn('property_id', $user->properties()->pluck('id'))
        ->open()
        ->count();
    $bidsSentCount = $user->bidsMade()->open()->count();
    $savedCount = $user->favorites()->count();

    $items = [
        ['key' => 'overview',    'label' => 'Overview',       'route' => 'dashboard.overview',     'icon' => 'home'],
        ['key' => 'listings',    'label' => 'My Listings',    'route' => 'dashboard.listings',     'icon' => 'building', 'badge' => "$listingsCount/$cap"],
        ['key' => 'bids_received','label' => 'Bids Received', 'route' => 'dashboard.bids.received','icon' => 'inbox',    'badge' => $bidsReceivedCount ?: null],
        ['key' => 'bids_sent',   'label' => 'My Bids',        'route' => 'dashboard.bids.sent',    'icon' => 'paper',    'badge' => $bidsSentCount ?: null],
        ['key' => 'saved',       'label' => 'Saved',          'route' => 'dashboard.saved',        'icon' => 'heart',    'badge' => $savedCount ?: null],
        ['key' => 'conversations','label' => 'Conversations', 'route' => 'dashboard.conversations','icon' => 'chat'],
        ['key' => 'profile',     'label' => 'Profile',        'route' => 'dashboard.profile',      'icon' => 'user'],
    ];
@endphp

<div class="bg-ink-50 min-h-[calc(100vh-120px)]">
    <div class="mx-auto max-w-screen-2xl px-6 py-6 lg:flex lg:gap-6">
        <aside class="lg:w-64 lg:shrink-0">
            <div class="card sticky top-4 overflow-hidden">
                <div class="border-b border-ink-100 bg-ink-950 p-5 text-white">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatarUrl() }}" alt="" class="h-11 w-11 rounded-full ring-2 ring-white/10">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-semibold">{{ $user->name }}</div>
                            <div class="truncate text-xs text-white/60">{{ $user->phone ?: $user->email }}</div>
                        </div>
                    </div>
                    @if (!$user->isPhoneVerified())
                        <a href="{{ route('phone.verify') }}" class="mt-3 block rounded-md bg-amber-500/20 px-3 py-2 text-xs text-amber-200 hover:bg-amber-500/30">
                            ⚠ Verify your phone
                        </a>
                    @endif
                </div>
                <nav class="p-2">
                    @foreach ($items as $item)
                        @php $isActive = $active === $item['key']; @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm transition {{ $isActive ? 'bg-brand-50 font-semibold text-brand-800' : 'text-ink-700 hover:bg-ink-50' }}">
                            <span class="flex items-center gap-2.5">
                                @switch($item['icon'])
                                    @case('home')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 12 2.25l9.75 9.75M4.5 9.75v10.125a1.125 1.125 0 0 0 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                        @break
                                    @case('building')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                        @break
                                    @case('inbox')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z"/></svg>
                                        @break
                                    @case('paper')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
                                        @break
                                    @case('heart')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                                        @break
                                    @case('chat')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
                                        @break
                                    @case('user')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                        @break
                                @endswitch
                                {{ $item['label'] }}
                            </span>
                            @if (!empty($item['badge']))
                                <span class="rounded-full {{ $isActive ? 'bg-brand-100 text-brand-800' : 'bg-ink-100 text-ink-600' }} px-2 py-0.5 text-[10px] font-semibold">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>

        <main class="mt-6 min-w-0 flex-1 lg:mt-0">
            @if (session('flash'))
                <div class="mb-4 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-800 ring-1 ring-brand-200">{{ session('flash') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ session('error') }}</div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
