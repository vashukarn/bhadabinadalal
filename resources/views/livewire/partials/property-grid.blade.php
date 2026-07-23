@if ($properties->isEmpty())
    <div class="space-y-6">
        <div class="card grid place-items-center px-8 py-12 text-center">
            <p class="text-lg font-semibold text-ink-900">No rentals match those filters.</p>
            <p class="mt-1 text-sm text-ink-500">Try clearing some filters or expanding your price range.</p>
        </div>
        <livewire:rental-alert-form />
    </div>
@else
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
        @foreach ($properties as $property)
            <x-property-card :property="$property" />
        @endforeach
    </div>
@endif
