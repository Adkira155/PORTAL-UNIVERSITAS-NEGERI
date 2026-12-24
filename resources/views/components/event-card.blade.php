@props([
    'title',
    'startDate' => null,
    'endDate' => null,
    'category' => null,
    'categoryColor' => 'primary',
    'academicYear' => null,
    'semester' => null,
    'description' => null,
    'location' => null,
])

@php
    $formatDate = function ($value) {
        if ($value instanceof \Carbon\CarbonInterface) {
            return $value->copy()->locale('id')->translatedFormat('j M Y');
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('d/m/Y');
        }

        return $value;
    };

    $start = $formatDate($startDate);
    $end = $formatDate($endDate);

    $day = $startDate instanceof \Carbon\CarbonInterface
        ? $startDate->copy()->locale('id')->translatedFormat('d')
        : null;
    $month = $startDate instanceof \Carbon\CarbonInterface
        ? $startDate->copy()->locale('id')->translatedFormat('M')
        : null;

    $palette = [
        'primary' => 'bg-primary-container text-on-primary-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
        'success' => 'bg-success-container text-success',
        'warning' => 'bg-warning-container text-warning',
        'error' => 'bg-error-container text-error',
    ];
    $badgeClass = $palette[$categoryColor] ?? $palette['primary'];
@endphp

<article class="flex gap-3 rounded-xl border border-outline-variant bg-surface p-4 transition hover:border-primary/40 hover:shadow-md hover:shadow-charcoal/5 sm:gap-4 sm:p-5">
    @if ($day)
        <div class="flex h-16 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-primary text-on-primary">
            <span class="font-display text-headline-sm font-bold leading-none">{{ $day }}</span>
            <span class="mt-1 font-mono text-label-md uppercase">{{ $month }}</span>
        </div>
    @endif

    <div class="flex min-w-0 flex-1 flex-col gap-2">
        <div class="flex flex-wrap items-center gap-2">
            @if ($category)
                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-label-md {{ $badgeClass }}">{{ $category }}</span>
            @endif

            @if ($semester)
                <span class="inline-flex items-center rounded-full bg-surface-default px-2.5 py-1 text-label-md text-on-surface-variant">Semester {{ $semester }}</span>
            @endif

            @if ($academicYear)
                <span class="font-mono text-mono-sm text-outline">{{ $academicYear }}</span>
            @endif
        </div>

        <h3 class="font-display text-title-lg text-on-surface">{{ $title }}</h3>

        @if ($description)
            <p class="text-body-md text-on-surface-variant">{{ $description }}</p>
        @endif

        @if ($start || $location)
            <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-body-sm text-outline">
                @if ($start)
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">event</span>
                        {{ $start }}@if ($end && $end !== $start) – {{ $end }}@endif
                    </span>
                @endif

                @if ($location)
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                        {{ $location }}
                    </span>
                @endif
            </div>
        @endif
    </div>
</article>
