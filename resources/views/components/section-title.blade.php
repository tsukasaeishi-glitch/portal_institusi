@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
    'headingTag' => 'h2',
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        @if ($eyebrow)
            <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">
                {{ $eyebrow }}
            </span>
        @endif

        <{{ $headingTag }} @class([
            'text-light-primary text-balance',
            'font-display text-display-md-mobile md:text-display-md' => $headingTag === 'h1',
            'font-headline text-headline-md md:text-headline-lg' => $headingTag !== 'h1',
        ])>
            {{ $title }}
        </{{ $headingTag }}>

        @if ($description)
            <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionHref)
        <a
            href="{{ $actionHref }}"
            class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change shrink-0"
        >
            {{ $actionLabel }}
        </a>
    @endif
</div>
