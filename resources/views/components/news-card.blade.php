@props(['article'])

<a
    href="{{ route('portal.news.show', $article['slug']) }}"
    class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change flex flex-col h-full"
>
    @if (! empty($article['image']))
        <img
            src="{{ $article['image'] }}"
            alt="{{ $article['image_alt'] ?? $article['title'] }}"
            class="w-full h-48 object-cover"
        >
    @endif

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <header class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span @class([
                    'inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md',
                    'bg-light-secondary-container text-light-on-secondary-container' => ($article['badge_variant'] ?? 'neutral') === 'gold',
                    'bg-light-surface-variant text-light-on-surface-variant' => ($article['badge_variant'] ?? 'neutral') !== 'gold',
                ])>
                    {{ $article['category'] }}
                </span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                    {{ $article['date_short'] }}
                </span>
            </div>
            <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                {{ $article['title'] }}
            </h3>
        </header>

        <div>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ $article['excerpt'] }}
            </p>
        </div>
    </div>
</a>
