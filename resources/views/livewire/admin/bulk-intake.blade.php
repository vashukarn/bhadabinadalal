<div class="mx-auto max-w-6xl px-6 py-10">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-brand-700">Admin · Intake (bulk)</p>
            <h1 class="text-2xl font-bold text-ink-900">Bulk smart-paste</h1>
            <p class="mt-1 text-sm text-ink-500">
                Paste multiple listing posts, separated by a line containing only <code>---</code>. Claude parses them all in parallel.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.intake') }}" class="rounded-full bg-white px-3 py-1.5 text-xs font-medium text-ink-700 ring-1 ring-ink-200 hover:bg-ink-50">Single mode</a>
            @if ($pendingCaptures > 0)
                <button wire:click="loadFromCaptures"
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100">
                    📥 Load {{ $pendingCaptures }} pending {{ \Illuminate\Support\Str::plural('capture', $pendingCaptures) }}
                </button>
            @endif
        </div>
    </div>

    {{-- Step 1: paste --}}
    <section class="card p-5">
        <label class="field-label">Paste posts (separated by lines with <code>---</code>)</label>
        <textarea wire:model.blur="rawText" rows="12"
                  class="field-input mt-2 font-mono text-xs"
                  placeholder="2 BHK in Sanepa, modular kitchen, parking, Rs 25000/month. Call 9812345678&#10;&#10;---&#10;&#10;Spacious 3BHK flat in Baneshwor near supermarket. 35k/month, 1 month deposit. Family preferred. Contact 9841234567&#10;&#10;---&#10;&#10;Room available in Pulchowk for bachelor. 7k/mo. 9803456789"></textarea>

        @if ($parseError)
            <p class="mt-2 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700 ring-1 ring-red-200">{{ $parseError }}</p>
        @endif

        <div class="mt-3 flex items-center gap-3">
            <button wire:click="parseAll" wire:loading.attr="disabled" wire:target="parseAll"
                    class="btn-primary px-5 py-2.5">
                <span wire:loading.remove wire:target="parseAll">Parse all</span>
                <span wire:loading wire:target="parseAll">Parsing in parallel…</span>
            </button>
            @if (count($rows) > 0)
                <span class="text-xs text-ink-500">
                    <strong class="text-ink-900">{{ count($rows) }}</strong> total ·
                    <strong class="text-brand-700">{{ $this->parsedCount() }}</strong> parsed ·
                    <strong class="text-brand-800">{{ $this->publishedCount() }}</strong> published ·
                    <strong class="text-red-600">{{ $this->errorCount() }}</strong> errors
                </span>
            @endif
        </div>
    </section>

    {{-- Step 2: per-row review + publish --}}
    @if (count($rows) > 0)
        <div class="mt-6 flex items-center justify-between">
            <h2 class="text-base font-semibold text-ink-900">Parsed listings</h2>
            @if ($this->parsedCount() > 0)
                <button wire:click="publishAll" wire:confirm="Publish all {{ $this->parsedCount() }} parsed listings as posted-on-behalf?"
                        class="btn-primary px-4 py-2 text-sm">
                    Publish all {{ $this->parsedCount() }} parsed
                </button>
            @endif
        </div>

        <div class="mt-3 space-y-3">
            @foreach ($rows as $i => $row)
                <article class="card overflow-hidden p-0">
                    <div class="flex items-start gap-4 p-4">
                        <div class="shrink-0">
                            @switch($row['status'])
                                @case('parsed')
                                    @php $c = $row['data']['confidence'] ?? 'low'; @endphp
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium
                                        {{ $c === 'high' ? 'bg-brand-50 text-brand-800 ring-1 ring-brand-200' : '' }}
                                        {{ $c === 'medium' ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-200' : '' }}
                                        {{ $c === 'low' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : '' }}">
                                        {{ ucfirst($c) }}
                                    </span>
                                    @break
                                @case('published')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-500 px-2.5 py-0.5 text-xs font-semibold text-white">✓ Live</span>
                                    @break
                                @case('error')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200">Error</span>
                                    @break
                                @case('skipped')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-100 px-2.5 py-0.5 text-xs font-medium text-ink-500">Skipped</span>
                                    @break
                            @endswitch
                        </div>

                        <div class="min-w-0 flex-1">
                            @if ($row['data'])
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $row['data']['title'] ?? '(no title)' }}</p>
                                <p class="mt-0.5 truncate text-xs text-ink-500">
                                    {{ $row['data']['locality'] ?: '—' }}, {{ $row['data']['city'] ?? '—' }}
                                    · <strong class="text-ink-900">Rs. {{ number_format((int) ($row['data']['rent_npr'] ?? 0)) }}/mo</strong>
                                    · {{ $row['data']['bedrooms'] ?? 0 }} bed
                                    · phone {{ $row['data']['phone'] ?? '—' }}
                                </p>
                            @elseif ($row['status'] === 'error')
                                <p class="text-sm text-red-700">{{ $row['error'] }}</p>
                                <p class="mt-1 truncate text-xs text-ink-400 font-mono">{{ \Illuminate\Support\Str::limit($row['raw'], 100) }}</p>
                            @endif

                            @if ($row['property_slug'])
                                <a href="{{ url('/rentals/'.$row['property_slug']) }}" target="_blank"
                                   class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-brand-700 hover:underline">
                                    View live listing →
                                </a>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            @if ($row['status'] === 'parsed')
                                <button wire:click="publishRow({{ $i }})"
                                        class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">Publish</button>
                                <button wire:click="skipRow({{ $i }})"
                                        class="rounded-md px-3 py-1.5 text-xs font-medium text-ink-600 ring-1 ring-ink-200 hover:bg-ink-50">Skip</button>
                            @endif
                        </div>
                    </div>

                    @if ($row['status'] === 'parsed' && $row['data'])
                        <details class="border-t border-ink-100">
                            <summary class="cursor-pointer bg-ink-50/50 px-4 py-2 text-xs font-medium text-ink-600 hover:bg-ink-100/50">Show original text + parsed data</summary>
                            <div class="grid gap-4 p-4 md:grid-cols-2">
                                <div>
                                    <p class="mb-1 text-[10px] font-semibold uppercase text-ink-400">Original</p>
                                    <pre class="whitespace-pre-wrap break-words rounded-md bg-ink-50 p-2 text-[11px] text-ink-700">{{ $row['raw'] }}</pre>
                                </div>
                                <div>
                                    <p class="mb-1 text-[10px] font-semibold uppercase text-ink-400">Parsed</p>
                                    <pre class="overflow-x-auto rounded-md bg-ink-50 p-2 text-[11px] text-ink-700">{{ json_encode($row['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                </div>
                            </div>
                        </details>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
