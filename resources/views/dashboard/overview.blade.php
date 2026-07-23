@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<x-dashboard.shell active="overview">
    <h1 class="text-2xl font-bold text-ink-900">Welcome back, {{ $user->name }} 👋</h1>
    <p class="mt-1 text-sm text-ink-500">Here's what's happening with your account on {{ config('app.name') }}.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Active listings', 'value' => $stats['listings_published'].' / '.$stats['cap'], 'sub' => $stats['listings'].' total (incl. drafts)', 'link' => 'dashboard.listings'],
                ['label' => 'Bids received', 'value' => $stats['bids_received_open'], 'sub' => $stats['bids_received_total'].' total', 'link' => 'dashboard.bids.received'],
                ['label' => 'Total views', 'value' => number_format($stats['views_total']), 'sub' => $stats['reveals_total'].' contact reveals', 'link' => 'dashboard.listings'],
                ['label' => 'My bids on others', 'value' => $stats['bids_sent_open'], 'sub' => 'pending', 'link' => 'dashboard.bids.sent'],
            ];
        @endphp
        @foreach ($cards as $card)
            <a href="{{ route($card['link']) }}" class="card group p-5 transition hover:ring-brand-200">
                <div class="text-xs font-medium uppercase tracking-wider text-ink-500">{{ $card['label'] }}</div>
                <div class="mt-2 text-3xl font-bold text-ink-900">{{ $card['value'] }}</div>
                <div class="mt-1 text-xs text-ink-500">{{ $card['sub'] }}</div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="card p-5">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink-900">Recent listings</h2>
                <a href="{{ route('dashboard.listings') }}" class="text-xs font-medium text-brand-700 hover:underline">View all →</a>
            </div>
            @if ($recentProperties->isEmpty())
                <p class="text-sm text-ink-500">You haven't posted any listings yet. <a href="{{ route('owner.properties.create') }}" class="font-medium text-brand-700 hover:underline">Post one →</a></p>
            @else
                <div class="divide-y divide-ink-100">
                    @foreach ($recentProperties as $p)
                        @php $cover = $p->coverPhotoUrl(); @endphp
                        <a href="{{ route('properties.show', $p) }}" class="flex items-center gap-3 py-3 hover:bg-ink-50/50">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-ink-100">
                                @if ($cover)<img src="{{ $cover }}" alt="" class="h-full w-full object-cover">@endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-ink-900">{{ $p->title }}</p>
                                <p class="text-xs text-ink-500">{{ $p->locality }} · Rs. {{ number_format($p->rent_npr) }}/mo · {{ $p->view_count }} views</p>
                            </div>
                            @if ($p->status === 'published')
                                <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-medium text-brand-800">Live</span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-ink-100 px-2 py-0.5 text-[10px] font-medium text-ink-600">Draft</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="card p-5">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink-900">Recent bids received</h2>
                <a href="{{ route('dashboard.bids.received') }}" class="text-xs font-medium text-brand-700 hover:underline">View all →</a>
            </div>
            @if ($recentBidsReceived->isEmpty())
                <p class="text-sm text-ink-500">No bids yet. Bids show up here when renters offer on your listings.</p>
            @else
                <div class="divide-y divide-ink-100">
                    @foreach ($recentBidsReceived as $bid)
                        <div class="py-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-ink-900">{{ $bid->renter->name }}</p>
                                    <p class="text-xs text-ink-500">offered <strong class="text-ink-900">Rs. {{ number_format($bid->proposed_rent_npr) }}/mo</strong> on {{ $bid->property->title }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-ink-100 px-2 py-0.5 text-[10px] font-medium text-ink-600">{{ $bid->statusLabel() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-dashboard.shell>
@endsection
