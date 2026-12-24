@props([
    'title' => null,
    'eyebrow' => null,
    'description' => null,
    'align' => 'left',
    'tag' => 'h2',
    'id' => null,
])

@php
    $isCenter = $align === 'center';
@endphp

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="flex max-w-2xl flex-col gap-2 {{ $isCenter ? 'items-center text-center sm:mx-auto' : 'items-start text-left' }}">
        @if ($eyebrow)
            <span class="font-mono text-mono-sm uppercase tracking-wider text-primary">{{ $eyebrow }}</span>
        @endif

        <{{ $tag }} @if ($id) id="{{ $id }}" @endif class="font-display text-headline-md text-on-surface text-balance sm:text-headline-lg">
            {{ $title }}
        </{{ $tag }}>

        @if ($description)
            <p class="text-body-lg text-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @if ($slot->isNotEmpty())
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</div>
