<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product->name }} - Nuris Shop</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #FAF9F5; color: #1C2B23; }
    a { color: inherit; text-decoration: none; }
    .wrap { max-width: 860px; margin: 0 auto; padding: 0 24px; }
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
    <a href="{{ route('home') }}#produk" style="font-size: 14px; font-weight: 600; color: #8A6D1F;">&larr; Kembali ke Nuris Shop</a>

    <div style="margin-top: 20px; background: #FFFFFF; border: 1px solid #EDE7D6; border-radius: 18px; overflow: hidden; display: flex; flex-wrap: wrap;">
        <div style="flex: 1 1 320px; aspect-ratio: 1; background: #0F4A34; display: flex; align-items: center; justify-content: center;">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <span style="color: rgba(244,240,227,0.6); font-size: 13px;">Tidak ada foto</span>
            @endif
        </div>
        <div style="flex: 1 1 320px; padding: 32px; display: flex; flex-direction: column; gap: 10px; min-width: 0;">
            <div style="font-size: 13px; font-weight: 700; color: #B8902C;">{{ $product->shop->name ?? 'Nuris Shop' }} &middot; {{ $product->category->name ?? '-' }}</div>
            <h1 style="margin: 0; font-size: 26px; font-weight: 800; color: #0A3627;">{{ $product->name }}</h1>
            <div style="font-size: 24px; font-weight: 800; color: #0F4A34;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <div style="font-size: 13px; font-weight: 600; color: {{ $product->stock > 0 ? '#5B6B63' : '#C0392B' }};">
                {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Stok habis' }}
            </div>
            @if ($product->description)
                <p style="margin-top: 12px; font-size: 15px; line-height: 1.6; color: #2F3E37;">{{ $product->description }}</p>
            @endif
            <a href="/web/" style="margin-top: 16px; display: inline-block; font-size: 15px; font-weight: 700; color: #0A3627; background: #D8B04A; padding: 14px 26px; border-radius: 10px; text-align: center;">Pesan di Aplikasi</a>
        </div>
    </div>
</div>
</body>
</html>
