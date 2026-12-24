@props([
    'title',
    'description' => null,
])

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="font-display text-headline-md text-on-surface">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 text-body-md text-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @if (! $slot->isEmpty())
        <div class="flex shrink-0 flex-wrap gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
