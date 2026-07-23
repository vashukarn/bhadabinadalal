@extends('layouts.app')

@section('title', 'Saved properties')

@section('content')
<div class="mx-auto max-w-screen-2xl px-6 py-10">
    <h1 class="text-2xl font-bold text-ink-900">Saved properties</h1>
    <p class="mt-1 text-sm text-ink-500">Rentals you've bookmarked. Owners can't see this list.</p>

    @if ($properties->isEmpty())
        <div class="card mt-8 grid place-items-center py-20 text-center">
            <p class="text-lg font-semibold text-ink-900">Nothing saved yet.</p>
            <p class="mt-1 text-sm text-ink-500">Tap the heart on any listing to add it here.</p>
            <a href="{{ route('properties.index') }}" class="btn-primary mt-5">Browse rentals</a>
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($properties as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
        <div class="mt-8">{{ $properties->links() }}</div>
    @endif
</div>
@endsection
