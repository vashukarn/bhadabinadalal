@extends('layouts.app')
@section('title', 'Saved')

@section('content')
<x-dashboard.shell active="saved">
    <h1 class="text-2xl font-bold text-ink-900">Saved properties</h1>
    <p class="mt-1 text-sm text-ink-500">Listings you've bookmarked. Owners can't see this list.</p>

    @if ($properties->isEmpty())
        <div class="card mt-6 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">Nothing saved yet</p>
            <p class="mt-1 text-sm text-ink-500">Tap the heart on any listing to add it here.</p>
            <a href="{{ route('properties.index') }}" class="btn-primary mt-5">Browse rentals</a>
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($properties as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
        <div class="mt-6">{{ $properties->links() }}</div>
    @endif
</x-dashboard.shell>
@endsection
