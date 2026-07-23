@props(['eyebrow' => null, 'title', 'subtitle' => null])

<div class="bg-ink-50">
    <section class="bg-ink-950 text-white">
        <div class="mx-auto max-w-4xl px-6 py-16">
            @if ($eyebrow)
                <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium uppercase tracking-wider ring-1 ring-white/20">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-4 max-w-3xl text-lg text-white/80">{{ $subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-6 py-12">
        <article {{ $attributes->class('prose prose-ink max-w-none prose-headings:scroll-mt-24 prose-headings:tracking-tight prose-h2:mt-12 prose-h2:text-2xl prose-h2:font-bold prose-h3:mt-8 prose-h3:text-lg prose-h3:font-semibold prose-p:leading-relaxed prose-a:text-brand-700 prose-a:no-underline hover:prose-a:underline prose-strong:text-ink-900 prose-ul:my-4 prose-li:my-1') }}>
            {{ $slot }}
        </article>
    </section>
</div>
