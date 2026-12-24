@props([
    'title',
    'excerpt' => null,
    'image' => null,
    'imageAlt' => null,
    'date' => null,
    'category' => null,
    'href' => '#',
])

<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-charcoal/5">
    <a href="{{ $href }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary/40" tabindex="-1" aria-hidden="true">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $imageAlt ?? $title }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
        @else
            <span class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary-container to-surface-default text-primary">
                <span class="material-symbols-outlined text-[48px]" aria-hidden="true">newspaper</span>
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-3 p-4 sm:p-5">
        <div class="flex flex-wrap items-center gap-2">
            @if ($category)
                <span class="inline-flex items-center rounded-full bg-primary-container px-2.5 py-1 font-mono text-mono-sm text-on-primary-container">{{ $category }}</span>
            @endif

            @if ($date)
                <time class="inline-flex items-center gap-1 text-body-sm text-outline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                    {{ $date }}
                </time>
            @endif
        </div>

        <h3 class="font-display text-title-lg text-on-surface">
            <a href="{{ $href }}" class="flex min-h-11 items-center rounded-sm transition hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                <span>{{ $title }}</span>
            </a>
        </h3>

        @if ($excerpt)
            <p class="line-clamp-3 text-body-md text-on-surface-variant">{{ $excerpt }}</p>
        @endif

        <div class="mt-auto pt-2">
            <a href="{{ $href }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-md text-label-lg text-primary transition hover:text-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-[18px] transition group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
