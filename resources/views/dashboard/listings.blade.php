@extends('layouts.app')
@section('title', 'My listings')

@section('content')
<x-dashboard.shell active="listings">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-ink-900">My listings</h1>
            <p class="mt-1 text-sm text-ink-500">
                <strong class="text-ink-900">{{ $properties->count() }}</strong> of <strong class="text-ink-900">{{ $cap }}</strong> listings used.
                @if ($remaining === 0)
                    <span class="ml-2 inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-red-200">Limit reached</span>
                @endif
            </p>
        </div>
        @if ($remaining > 0)
            <a href="{{ route('owner.properties.create') }}" class="btn-primary px-5 py-2.5">+ Post a new listing</a>
        @endif
    </div>

    @if ($properties->isEmpty())
        <div class="card mt-6 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">No listings yet</p>
            <p class="mt-1 text-sm text-ink-500">Post your first property to start receiving bids directly.</p>
            <a href="{{ route('owner.properties.create') }}" class="btn-primary mt-5">Post my first listing</a>
        </div>
    @else
        <div class="card mt-6 overflow-hidden">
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
                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-ink-100">
                                        @if ($cover)<img src="{{ $cover }}" alt="" class="h-full w-full object-cover">@endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('properties.show', $property) }}" target="_blank" class="line-clamp-1 font-medium text-ink-900 hover:text-brand-700">{{ $property->title }}</a>
                                        <p class="text-xs text-ink-500">{{ $property->locality }}, {{ $property->city }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-medium text-ink-900">Rs. {{ number_format($property->rent_npr) }}<span class="text-xs font-normal text-ink-500">/mo</span></td>
                            <td class="px-4 py-3">
                                @php $days = $property->daysUntilExpiry(); @endphp
                                @if ($property->status === 'published')
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-800"><span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span> Live</span>
                                        @if ($days !== null)
                                            @if ($days <= 0)
                                                <div class="text-[10px] font-medium text-red-600">Expires today</div>
                                            @elseif ($days <= 7)
                                                <div class="text-[10px] font-medium text-amber-700">Expires in {{ $days }}d</div>
                                            @else
                                                <div class="text-[10px] text-ink-500">{{ $days }}d left</div>
                                            @endif
                                        @endif
                                    </div>
                                @elseif ($property->status === 'expired')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-red-200">Expired</span>
                                @elseif ($property->status === 'under_review')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 ring-1 ring-amber-200" title="Hidden from search after multiple reports">Under review</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-100 px-2.5 py-0.5 text-xs font-medium text-ink-600">Draft</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-ink-700">{{ number_format($property->view_count) }}</td>
                            <td class="px-4 py-3 text-ink-700">{{ number_format($property->reveals_count) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    @if (in_array($property->status, ['expired', 'under_review'], true) || ($property->daysUntilExpiry() !== null && $property->daysUntilExpiry() <= 7))
                                        <form method="POST" action="{{ route('owner.properties.renew', $property) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">Renew</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('owner.properties.edit', $property) }}" class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-100">Edit</a>
                                    <form method="POST" action="{{ route('owner.properties.publish', $property) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-100">{{ $property->status === 'published' ? 'Unpublish' : 'Publish' }}</button>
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
</x-dashboard.shell>
@endsection
