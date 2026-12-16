@props(['article'])

@php
    use App\Support\Media;
    use Illuminate\Support\Str;

    $image = Media::url($article->image);
    $isAnnouncement = $article->type === 'announcement';
    $category = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $date = $article->published_at?->translatedFormat('d M Y') ?? '-';
    $excerpt = Str::limit(strip_tags($article->content), 140);
@endphp

<a
    href="{{ route('portal.news.show', $article->slug) }}"
    class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change flex flex-col h-full"
>
    @if ($image)
        <img
            src="{{ $image }}"
            alt="{{ $article->title }}"
            class="w-full h-48 object-cover"
        >
    @endif

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <header class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span @class([
                    'inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md',
                    'bg-light-secondary-container text-light-on-secondary-container' => $isAnnouncement,
                    'bg-light-surface-variant text-light-on-surface-variant' => ! $isAnnouncement,
                ])>
                    {{ $category }}
                </span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                    {{ $date }}
                </span>
            </div>
            <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change">
                {{ $article->title }}
            </h3>
        </header>

        <div>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ $excerpt }}
            </p>
        </div>
    </div>
</a>
