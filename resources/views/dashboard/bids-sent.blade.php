@extends('layouts.app')
@section('title', 'My bids')

@section('content')
<x-dashboard.shell active="bids_sent">
    <h1 class="text-2xl font-bold text-ink-900">My bids</h1>
    <p class="mt-1 text-sm text-ink-500">Offers you've sent to owners. Owners may accept, decline, or counter.</p>

    @if ($bids->isEmpty())
        <div class="card mt-6 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">You haven't bid on anything yet</p>
            <p class="mt-1 text-sm text-ink-500">Browse rentals and use the counter-offer form on any listing.</p>
            <a href="{{ route('properties.index') }}" class="btn-primary mt-5">Browse rentals</a>
        </div>
    @else
        <div class="mt-6 space-y-4">
            @foreach ($bids as $bid)
                <article class="card p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        @php $cover = $bid->property->coverPhotoUrl(); @endphp
                        <a href="{{ route('properties.show', $bid->property) }}" class="flex min-w-0 flex-1 items-start gap-3">
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-ink-100">
                                @if ($cover)<img src="{{ $cover }}" alt="" class="h-full w-full object-cover">@endif
                            </div>
                            <div class="min-w-0">
                                <p class="line-clamp-1 font-semibold text-ink-900 hover:text-brand-700">{{ $bid->property->title }}</p>
                                <p class="text-xs text-ink-500">{{ $bid->property->locality }}, {{ $bid->property->city }} · owner {{ $bid->property->owner->name }}</p>
                                <p class="mt-1 text-xs text-ink-500">{{ $bid->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                        <div class="text-right">
                            <div class="text-lg font-bold text-ink-900">Rs. {{ number_format($bid->proposed_rent_npr) }}<span class="text-xs font-normal text-ink-500">/mo</span></div>
                            <div class="text-[11px] text-ink-500">listed at Rs. {{ number_format($bid->property->rent_npr) }}</div>
                            <span class="mt-2 inline-flex items-center gap-1.5 rounded-full {{ match ($bid->status) { 'accepted' => 'bg-brand-50 text-brand-800 ring-brand-200', 'rejected' => 'bg-red-50 text-red-700 ring-red-200', 'withdrawn' => 'bg-ink-100 text-ink-500 ring-ink-200', 'countered' => 'bg-amber-50 text-amber-900 ring-amber-200', default => 'bg-ink-100 text-ink-700 ring-ink-200' } }} px-2.5 py-0.5 text-xs font-medium ring-1">
                                {{ $bid->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    @if ($bid->status === 'countered' && $bid->counter_amount)
                        <div class="mt-3 rounded-lg bg-amber-50 p-3 text-sm ring-1 ring-amber-200">
                            <p class="text-xs text-ink-700">Owner counter: <strong class="text-ink-900">Rs. {{ number_format($bid->counter_amount) }}/mo</strong></p>
                            @if ($bid->counter_message)<p class="mt-1 text-xs italic text-ink-700">"{{ $bid->counter_message }}"</p>@endif
                            <p class="mt-2 text-xs text-ink-500">Go to the <a href="{{ route('properties.show', $bid->property) }}" class="font-medium text-brand-700 hover:underline">property page</a> to accept or decline.</p>
                        </div>
                    @endif

                    @if ($bid->status === 'accepted')
                        <div class="mt-3 rounded-lg bg-brand-50 p-3 text-sm ring-1 ring-brand-200">
                            <p class="text-xs font-medium text-brand-800">🎉 Accepted! Owner contact: <strong>{{ $bid->property->owner->phone }}</strong></p>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $bids->links() }}</div>
    @endif
</x-dashboard.shell>
@endsection
