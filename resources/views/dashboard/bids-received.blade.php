@extends('layouts.app')
@section('title', 'Bids received')

@section('content')
<x-dashboard.shell active="bids_received">
    <h1 class="text-2xl font-bold text-ink-900">Bids received</h1>
    <p class="mt-1 text-sm text-ink-500">Offers from renters on your listings. Accept, decline, or counter with your own number.</p>

    @if ($bids->isEmpty())
        <div class="card mt-6 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">No bids yet</p>
            <p class="mt-1 text-sm text-ink-500">When renters offer on your properties, they'll appear here.</p>
        </div>
    @else
        <div class="mt-6 space-y-4">
            @foreach ($bids as $bid)
                <article class="card p-5" x-data="{ openCounter: false }">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 flex-1 items-start gap-3">
                            <img src="{{ $bid->renter->avatarUrl() }}" alt="" class="h-11 w-11 rounded-full ring-2 ring-white">
                            <div class="min-w-0">
                                <p class="font-semibold text-ink-900">{{ $bid->renter->name }}</p>
                                <p class="text-xs text-ink-500">
                                    offered on <a href="{{ route('properties.show', $bid->property) }}" class="font-medium text-brand-700 hover:underline">{{ $bid->property->title }}</a>
                                    · {{ $bid->created_at->diffForHumans() }}
                                </p>
                                @if ($bid->status === 'accepted')
                                    <p class="mt-1 text-xs text-ink-500">Contact: <strong class="text-ink-900">{{ $bid->renter->phone ?? $bid->renter->email }}</strong></p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-ink-900">Rs. {{ number_format($bid->proposed_rent_npr) }}<span class="text-xs font-normal text-ink-500">/mo</span></div>
                            <div class="text-[11px] text-ink-500">listed at Rs. {{ number_format($bid->property->rent_npr) }}</div>
                            @php
                                $delta = $bid->proposed_rent_npr - $bid->property->rent_npr;
                                $pct = $bid->property->rent_npr ? round($delta / $bid->property->rent_npr * 100) : 0;
                            @endphp
                            @if ($delta !== 0)
                                <div class="mt-1 text-[11px] {{ $delta > 0 ? 'text-brand-700' : 'text-red-600' }} font-medium">{{ $delta > 0 ? '+' : '' }}{{ $pct }}%</div>
                            @endif
                        </div>
                    </div>

                    @if ($bid->proposed_move_in || $bid->message)
                        <div class="mt-4 grid gap-3 sm:grid-cols-2 text-sm">
                            @if ($bid->proposed_move_in)
                                <div class="rounded-lg bg-ink-50 px-3 py-2 text-xs">
                                    <span class="text-ink-500">Move-in:</span> <strong class="text-ink-900">{{ $bid->proposed_move_in->format('d M Y') }}</strong>
                                </div>
                            @endif
                            @if ($bid->message)
                                <div class="rounded-lg bg-ink-50 px-3 py-2 text-xs text-ink-700 sm:col-span-2">
                                    "{{ $bid->message }}"
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full {{ match ($bid->status) { 'accepted' => 'bg-brand-50 text-brand-800 ring-brand-200', 'rejected' => 'bg-red-50 text-red-700 ring-red-200', 'withdrawn' => 'bg-ink-100 text-ink-500 ring-ink-200', 'countered' => 'bg-amber-50 text-amber-900 ring-amber-200', default => 'bg-ink-100 text-ink-700 ring-ink-200' } }} px-2.5 py-0.5 text-xs font-medium ring-1">
                            {{ $bid->statusLabel() }}
                            @if ($bid->status === 'countered' && $bid->counter_amount)
                                — your counter Rs. {{ number_format($bid->counter_amount) }}
                            @endif
                        </span>

                        @if (in_array($bid->status, ['pending', 'countered'], true))
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('owner.bids.accept', $bid) }}" onsubmit="return confirm('Accept this offer? Your phone number will be visible to this renter.');">
                                    @csrf
                                    <button class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">Accept</button>
                                </form>
                                <button type="button" @click="openCounter = !openCounter" class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Counter</button>
                                <form method="POST" action="{{ route('owner.bids.reject', $bid) }}" onsubmit="return confirm('Decline this offer?');">
                                    @csrf
                                    <button class="rounded-md px-3 py-1.5 text-xs font-medium text-red-600 ring-1 ring-red-200 hover:bg-red-50">Decline</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('owner.bids.counter', $bid) }}" x-show="openCounter" x-cloak class="mt-4 rounded-lg bg-amber-50 p-3 ring-1 ring-amber-200">
                        @csrf
                        <p class="mb-2 text-xs font-semibold text-amber-900">Send a counter-offer</p>
                        <div class="grid gap-2 sm:grid-cols-3">
                            <input type="number" name="counter_amount" required min="1000" value="{{ $bid->property->rent_npr }}" placeholder="Your number" class="field-input">
                            <input type="text" name="counter_message" maxlength="1000" placeholder="Short note (optional)" class="field-input sm:col-span-2">
                        </div>
                        <button class="btn-primary mt-2 px-4 py-1.5 text-xs">Send counter-offer</button>
                    </form>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $bids->links() }}</div>
    @endif
</x-dashboard.shell>
@endsection
