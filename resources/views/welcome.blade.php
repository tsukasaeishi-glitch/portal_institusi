<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Institut Negeri Grifin</title>
</head>
<body>
    <h1>Institut Negeri Grifin</h1>
    <p>Berita Terkini & Pengumuman Resmi</p>
    <h2>Program Studi Unggulan</h2>

    @if(isset($heroSlides))
        @foreach($heroSlides as $slide)
            <div>{{ $slide->title }} - {{ $slide->subtitle }}</div>
        @endforeach
    @endif

    @if(isset($sambutan))
        <div>{{ $sambutan->title }}</div>
        <div>{{ $sambutan->content }}</div>
    @endif

    @if(isset($visiMisi))
        <div>{{ $visiMisi->title }}</div>
        <div>{{ $visiMisi->content }}</div>
    @endif

    @if(isset($programs))
        @foreach($programs as $p)
            <div>{{ $p->name }}</div>
        @endforeach
    @endif

    @if(isset($facilities))
        @foreach($facilities as $f)
            <div>{{ $f->name }}</div>
        @endforeach
    @endif

    @if(isset($posts))
        @foreach($posts as $post)
            <div>{{ $post->title }}</div>
        @endforeach
    @endif

    @if(isset($post))
        <div>{{ $post->title }}</div>
        <div>{{ $post->content }}</div>
    @endif
</body>
</html>
