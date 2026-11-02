<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $info->title }} - Masjid Nurul Islam</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #FAF9F5; color: #1C2B23; }
    a { color: inherit; text-decoration: none; }
    .wrap { max-width: 760px; margin: 0 auto; padding: 0 24px; }
</style>
</head>
<body>
<header style="padding: 18px 24px; background: #0A3627;">
    <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 12px;">
        <img src="{{ asset('images/logo-mni.png') }}" alt="" style="height: 38px;">
        <span style="font-size: 16px; font-weight: 800; color: #F4F0E3;">NURUL ISLAM</span>
    </a>
</header>

<div class="wrap" style="padding: 32px 24px 64px;">
    @php($anchor = $info->category === 'kajian' ? 'kajian' : 'kegiatan')
    <a href="{{ route('home') }}#{{ $anchor }}" style="font-size: 14px; font-weight: 600; color: #8A6D1F;">&larr; Kembali ke {{ ucfirst($anchor) }}</a>

    <div style="margin-top: 20px; background: #FFFFFF; border: 1px solid #EDE7D6; border-radius: 18px; overflow: hidden;">
        @if ($info->image_url)
            <div style="aspect-ratio: 16 / 9; background: #0F4A34;">
                <img src="{{ $info->image_url }}" alt="{{ $info->title }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            </div>
        @endif
        <div style="padding: 28px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: #8A6D1F; margin-bottom: 8px;">{{ ucfirst($info->category) }}</div>
            <h1 style="margin: 0 0 12px; font-size: 24px; font-weight: 800; color: #0A3627;">{{ $info->title }}</h1>
            @if ($info->description)
                <p style="margin: 0; font-size: 15px; line-height: 1.7; color: #2F3E37; white-space: pre-line;">{{ $info->description }}</p>
            @endif
        </div>
    </div>
</div>
</body>
</html>
