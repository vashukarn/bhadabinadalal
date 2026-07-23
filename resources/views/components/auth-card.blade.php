@props(['title', 'subtitle' => null, 'wide' => false])

<div class="bg-ink-50 min-h-[calc(100vh-120px)] py-12">
    <div class="mx-auto {{ $wide ? 'max-w-2xl' : 'max-w-md' }} px-6">
        <div class="card p-8">
            <div class="mb-6 flex flex-col items-center text-center">
                <x-brand-logo size="lg" />
                <h1 class="mt-4 text-2xl font-semibold tracking-tight text-ink-900">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-1 text-sm text-ink-500">{{ $subtitle }}</p>
                @endif
            </div>

            @if (session('flash'))
                <div class="mb-4 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-800 ring-1 ring-brand-200">
                    {{ session('flash') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
