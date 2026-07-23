@props(['size' => 'md', 'inverted' => false])
@php
    $name = config('app.name', 'BhadaBinaDalal');
    $sizeClass = match($size) {
        'lg' => 'text-3xl',
        'sm' => 'text-base',
        default => 'text-xl sm:text-2xl',
    };
    $dotColor = $inverted ? 'text-brand-400' : 'text-brand-500';
@endphp
<span {{ $attributes->class("inline-flex items-baseline gap-0.5 font-semibold tracking-tight whitespace-nowrap {$sizeClass}") }}>
    <span>{{ $name }}</span><span class="{{ $dotColor }}">.</span>
</span>
