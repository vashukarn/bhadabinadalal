@extends('layouts.app')
@section('title', 'Conversations')

@section('content')
<x-dashboard.shell active="conversations">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-ink-900">Conversations</h1>
            <p class="mt-1 text-sm text-ink-500">
                A chat is opened automatically when a bid is accepted by either side.
            </p>
        </div>
        @unless ($firebaseEnabled)
            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-800 ring-1 ring-amber-200">
                Real-time chat needs Firebase — see SETUP-FIREBASE.md
            </span>
        @endunless
    </div>

    @if ($conversations->isEmpty())
        <div class="card mt-6 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">No conversations yet</p>
            <p class="mt-1 max-w-md text-sm text-ink-500">
                When an owner accepts a bid (or you accept their counter-offer), a private conversation thread opens here.
                Until then, the bidding flow handles negotiation.
            </p>
            <a href="{{ route('dashboard.bids.received') }}" class="btn-primary mt-5">See bids received</a>
        </div>
    @else
        <div class="card mt-6 divide-y divide-ink-100">
            @foreach ($conversations as $convo)
                @php
                    $isOwner = $convo->owner_id === auth()->id();
                    $other = $isOwner ? $convo->renter : $convo->owner;
                    $unread = $isOwner ? $convo->owner_unread_count : $convo->renter_unread_count;
                    $cover = $convo->property->coverPhotoUrl();
                @endphp
                <a href="#" data-firestore-path="{{ $convo->firestore_path }}"
                   class="flex items-center gap-4 p-4 hover:bg-ink-50/50">
                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-ink-100">
                        @if ($cover)<img src="{{ $cover }}" alt="" class="h-full w-full object-cover">@endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $other->name }}</p>
                            <span class="rounded-full bg-ink-100 px-2 py-0.5 text-[10px] font-medium text-ink-600">{{ $isOwner ? 'Renter' : 'Owner' }}</span>
                        </div>
                        <p class="truncate text-xs text-ink-500">on {{ $convo->property->title }}</p>
                        @if ($convo->last_message_preview)
                            <p class="mt-1 truncate text-sm text-ink-600">{{ $convo->last_message_preview }}</p>
                        @else
                            <p class="mt-1 truncate text-sm italic text-ink-400">No messages yet — say hi.</p>
                        @endif
                    </div>
                    <div class="text-right">
                        @if ($convo->last_message_at)
                            <p class="text-[11px] text-ink-500">{{ $convo->last_message_at->diffForHumans() }}</p>
                        @endif
                        @if ($unread > 0)
                            <span class="mt-1 inline-flex rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $unread }} new</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if (!$firebaseEnabled)
            <div class="card mt-6 p-5 text-sm">
                <p class="font-semibold text-ink-900">Hook up real-time chat</p>
                <p class="mt-1 text-ink-600">
                    Each conversation already has a Firestore path ({{ $conversations->first()->firestore_path ?? '...' }}).
                    Once Firebase is configured (see <code>SETUP-FIREBASE.md</code>), this page will subscribe to message streams
                    and render an inline chat panel — no extra migration needed.
                </p>
            </div>
        @endif
    @endif
</x-dashboard.shell>
@endsection
