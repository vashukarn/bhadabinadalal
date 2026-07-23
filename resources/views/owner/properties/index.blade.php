@extends('layouts.app')
@section('title', 'My listings')

@section('content')
<div class="mx-auto max-w-screen-2xl px-6 py-10">

    @if (session('flash'))
        <div class="mb-6 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-800 ring-1 ring-brand-200">
            {{ session('flash') }}
        </div>
    @endif

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-ink-900">My listings</h1>
            <p class="mt-1 text-sm text-ink-500">
                <span class="font-semibold text-ink-900">{{ $properties->count() }}</span> of <span class="font-semibold text-ink-900">{{ $cap }}</span> listings used.
                @if ($remaining === 0)
                    <span class="ml-2 inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-red-200">
                        Limit reached
                    </span>
                @endif
            </p>
        </div>
        @if ($remaining > 0)
            <a href="{{ route('owner.properties.create') }}" class="btn-primary px-5 py-2.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Post a new listing
            </a>
        @else
            <span class="rounded-full bg-ink-100 px-4 py-2 text-sm text-ink-600">
                Delete or unpublish an old listing to free up a slot.
            </span>
        @endif
    </div>

    <div class="card mb-6 flex items-center gap-3 p-4 text-sm text-ink-600 ring-1 ring-ink-100">
        <span class="grid h-8 w-8 place-items-center rounded-full bg-brand-50 text-brand-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
        </span>
        <p>
            <strong>Why a 5-listing limit?</strong> {{ config('app.name') }} is built for property owners, not brokers. The cap keeps the marketplace authentic.
        </p>
    </div>

    @if ($properties->isEmpty())
        <div class="card grid place-items-center py-20 text-center">
            <div class="grid h-14 w-14 place-items-center rounded-full bg-brand-50 text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 12 2.25l9.75 9.75M4.5 9.75v10.125a1.125 1.125 0 0 0 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
            </div>
            <p class="mt-4 text-lg font-semibold text-ink-900">No listings yet</p>
            <p class="mt-1 text-sm text-ink-500">Post your first property to start receiving renter enquiries directly.</p>
            <a href="{{ route('owner.properties.create') }}" class="btn-primary mt-6">Post my first listing</a>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-ink-100">
            <table class="min-w-full divide-y divide-ink-100">
                <thead class="bg-ink-50 text-left text-xs font-semibold uppercase tracking-wider text-ink-500">
                    <tr>
                        <th class="px-4 py-3">Listing</th>
                        <th class="px-4 py-3">Rent</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Views</th>
                        <th class="px-4 py-3">Reveals</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100 text-sm">
                    @foreach ($properties as $property)
                        <tr class="hover:bg-ink-50/50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @php $cover = $property->coverPhotoUrl(); @endphp
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-ink-100">
                                        @if ($cover)
                                            <img src="{{ $cover }}" alt="" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('properties.show', $property) }}" target="_blank" class="font-medium text-ink-900 hover:text-brand-700">{{ $property->title }}</a>
                                        <p class="text-xs text-ink-500">{{ $property->locality }}, {{ $property->city }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-medium text-ink-900">Rs. {{ number_format($property->rent_npr) }}<span class="text-xs font-normal text-ink-500">/mo</span></td>
                            <td class="px-4 py-3">
                                @if ($property->status === 'published')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-800 ring-1 ring-brand-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span> Live
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-100 px-2.5 py-0.5 text-xs font-medium text-ink-600 ring-1 ring-ink-200">Draft</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-ink-700">{{ number_format($property->view_count) }}</td>
                            <td class="px-4 py-3 text-ink-700">{{ number_format($property->reveals()->count()) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('owner.properties.edit', $property) }}" class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-100">Edit</a>
                                    <form method="POST" action="{{ route('owner.properties.publish', $property) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-100">
                                            {{ $property->status === 'published' ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('owner.properties.destroy', $property) }}" onsubmit="return confirm('Delete this listing? This cannot be undone.');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-md px-3 py-1.5 text-xs font-medium text-red-600 ring-1 ring-red-200 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
