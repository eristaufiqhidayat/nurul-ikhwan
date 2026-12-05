<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<title>Masjid Nurul Ikhwan 018 Grand Puri Laras - Website Resmi DKM</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap">
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #FAF9F5; color: #2B2B2D; }
    a { color: inherit; text-decoration: none; }
    a:hover { opacity: 0.85; }
    .wrap { max-width: 1280px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }
    @media (max-width: 720px) {
        nav.main-nav { display: none !important; }
        .grid-4 { grid-template-columns: repeat(2, minmax(0,1fr)) !important; }
        .grid-3 { grid-template-columns: repeat(1, minmax(0,1fr)) !important; }
    }
    .slideshow { position: relative; width: 100%; aspect-ratio: 16 / 7; border-radius: 18px; overflow: hidden; background: #223D17; }
    .slideshow .slide { position: absolute; inset: 0; background-size: contain; background-position: center; background-repeat: no-repeat; opacity: 0; transition: opacity 1s ease; }
    .slideshow .slide.active { opacity: 1; }
    .slideshow .dots { position: absolute; bottom: 14px; left: 0; right: 0; display: flex; justify-content: center; gap: 7px; z-index: 2; }
    .slideshow .dot { width: 7px; height: 7px; border-radius: 999px; background: rgba(244,240,227,0.35); transition: background 0.3s; }
    .slideshow .dot.active { background: #F4A62A; }
    @media (max-width: 720px) { .slideshow { aspect-ratio: 4 / 3; } }
</style>
</head>
<body>

<!-- ============ HEADER ============ -->
<header style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding: 18px 24px; background: #2F5220;">
    <a href="/" style="display: flex; align-items: center; gap: 14px;">
        <img src="{{ asset('images/logo-mark.png') }}" alt="Logo Masjid Nurul Ikhwan" style="height: 44px; width: auto; background: #FAF9F5; padding: 5px 7px; border-radius: 10px;">
        <span style="font-size: 18px; font-weight: 800; color: #F4F0E3;">NURUL IKHWAN</span>
    </a>
    <nav class="main-nav" style="display: flex; align-items: center; gap: 26px; flex-wrap: wrap;">
        <a href="#top" style="font-size: 15px; font-weight: 600; color: #F4F0E3;">Home</a>
        <a href="#kegiatan" style="font-size: 15px; font-weight: 600; color: #F4F0E3;">Kegiatan</a>
        <a href="#kajian" style="font-size: 15px; font-weight: 600; color: #F4F0E3;">Kajian</a>
        <a href="#produk" style="font-size: 15px; font-weight: 600; color: #F4F0E3;">Ikhwan Shop</a>
        <a href="#kontak" style="font-size: 15px; font-weight: 600; color: #F4F0E3;">Kontak</a>
        <a href="/web/" style="font-size: 14px; font-weight: 700; color: #2F5220; background: #F4A62A; padding: 10px 20px; border-radius: 999px;">Buka Aplikasi</a>
    </nav>
</header>

<!-- ============ HERO ============ -->
<section id="top" style="position: relative; background: linear-gradient(160deg, rgba(34,61,23,0.92) 0%, rgba(63,107,41,0.78) 55%, rgba(34,61,23,0.92) 100%), url('{{ asset('images/masjid/masjid-1.jpg') }}') center 35%/cover; color: #F4F0E3; padding: 72px 24px 84px; overflow: hidden; text-align: center;">
    <svg width="560" height="560" viewBox="0 0 520 520" aria-hidden="true" style="position: absolute; top: -200px; left: 50%; transform: translateX(-50%); opacity: 0.08;">
        <circle cx="260" cy="260" r="259" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
        <circle cx="260" cy="260" r="200" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
        <circle cx="260" cy="260" r="140" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
    </svg>
    <div style="max-width: 680px; margin: 0 auto; position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; gap: 16px;">
        <img src="{{ asset('images/logo-nurul-ikhwan.png') }}" alt="Logo Masjid Nurul Ikhwan 018 Grand Puri Laras" style="width: 132px; height: 132px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
        <div style="font-family: 'Amiri', serif; font-size: 22px; color: #F4A62A;">بسم الله الرحمن الرحيم</div>
        <h1 style="margin: 0; font-size: 34px; font-weight: 800; line-height: 1.2;">Masjid Nurul Ikhwan 018 Grand Puri Laras</h1>
        <p style="margin: 0; font-size: 15px; line-height: 1.6; color: rgba(244,240,227,0.8);">Website resmi DKM Nurul Ikhwan &mdash; informasi kegiatan, kajian, dan Ikhwan Shop dalam satu tempat.</p>
        <div style="display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 8px;">
            <a href="#produk" style="font-size: 15px; font-weight: 700; color: #2F5220; background: #F4A62A; padding: 14px 26px; border-radius: 10px;">Kunjungi Ikhwan Shop</a>
            <a href="/web/" style="font-size: 15px; font-weight: 700; color: #F4F0E3; background: rgba(244,240,227,0.08); border: 1px solid rgba(244,240,227,0.35); padding: 14px 26px; border-radius: 10px;">Buka Aplikasi</a>
        </div>
    </div>
</section>

<!-- ============ SLIDESHOW FOTO (sumber sama dengan /tv-nuris) ============ -->
@if ($slides->isNotEmpty())
<section class="wrap" style="margin-top: -30px; position: relative; z-index: 1; padding-bottom: 8px;">
    <div class="slideshow" id="home-slideshow">
        @foreach ($slides as $i => $s)
            <div class="slide {{ $i === 0 ? 'active' : '' }}" style="background-image: url('{{ $s['image'] }}');"></div>
        @endforeach
        <div class="dots">
            @foreach ($slides as $i => $s)
                <div class="dot {{ $i === 0 ? 'active' : '' }}"></div>
            @endforeach
        </div>
    </div>
</section>
<script>
(function () {
    var root = document.getElementById('home-slideshow');
    if (!root) return;
    var slides = root.querySelectorAll('.slide');
    var dots = root.querySelectorAll('.dot');
    if (slides.length < 2) return;
    var i = 0;
    setInterval(function () {
        slides[i].classList.remove('active');
        dots[i].classList.remove('active');
        i = (i + 1) % slides.length;
        slides[i].classList.add('active');
        dots[i].classList.add('active');
    }, 5000);
})();
</script>
@endif

<!-- ============ KEGIATAN ============ -->
<section id="kegiatan" class="wrap" style="margin-top: 24px; padding-bottom: 8px;">
    <h2 style="margin: 0 0 20px; font-size: 22px; font-weight: 800; color: #2F5220;">Kegiatan</h2>
    @if ($kegiatan->isEmpty())
        <p style="color:#6B6B6E; font-size: 14px;">Belum ada info kegiatan.</p>
    @else
        <div class="grid-3" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
            @foreach ($kegiatan as $g)
                <a href="{{ route('home.info', $g) }}" style="aspect-ratio: 4 / 3; border-radius: 14px; background: #3F6B29 url('{{ $g->image_url }}') center/cover; display: flex; align-items: flex-end; padding: 16px; position: relative; overflow: hidden;">
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(34,61,23,0.88), rgba(34,61,23,0) 55%);"></div>
                    <div style="position: relative; z-index: 1;">
                        <div style="font-size: 15px; font-weight: 700; color: #F4F0E3;">{{ $g->title }}</div>
                        <div style="font-size: 12px; color: rgba(244,240,227,0.75); margin-top: 2px;">{{ \Illuminate\Support\Str::limit($g->description, 60) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

<!-- ============ KAJIAN ============ -->
<section id="kajian" class="wrap" style="padding: 24px 0 8px;">
    <h2 style="margin: 0 0 20px; font-size: 22px; font-weight: 800; color: #2F5220;">Kajian</h2>
    @if ($kajian->isEmpty())
        <p style="color:#6B6B6E; font-size: 14px;">Belum ada info kajian.</p>
    @else
        <div class="grid-3" style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
            @foreach ($kajian as $k)
                <a href="{{ route('home.info', $k) }}" style="aspect-ratio: 4 / 3; border-radius: 14px; background: #3F6B29 url('{{ $k->image_url }}') center/cover; display: flex; align-items: flex-end; padding: 16px; position: relative; overflow: hidden;">
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(34,61,23,0.88), rgba(34,61,23,0) 55%);"></div>
                    <div style="position: relative; z-index: 1;">
                        <div style="font-size: 15px; font-weight: 700; color: #F4F0E3;">{{ $k->title }}</div>
                        <div style="font-size: 12px; color: rgba(244,240,227,0.75); margin-top: 2px;">{{ \Illuminate\Support\Str::limit($k->description, 60) }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

<!-- ============ SEKILAS INFO ============ -->
@if ($info)
<section class="wrap" style="padding: 16px 0 8px;">
    <div style="background: #FFFFFF; border-radius: 18px; box-shadow: 0 12px 32px rgba(47,82,32,0.12); overflow: hidden; display: flex; flex-wrap: wrap;">
        <div style="flex: 1 1 220px; background: linear-gradient(160deg, #3F6B29, #2F5220); padding: 26px; display: flex; flex-direction: column; justify-content: center; gap: 6px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: #F4A62A;">Sekilas Info</div>
            <div style="font-size: 19px; font-weight: 800; color: #F4F0E3;">{{ $info->title }}</div>
        </div>
        <div style="flex: 2 1 380px; padding: 26px; display: flex; align-items: center; min-width: 0;">
            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #3A3A3C;">{!! nl2br(e($info->description)) !!}</p>
        </div>
    </div>
</section>
@endif

<!-- ============ NURIS SHOP ============ -->
<section id="produk" class="wrap" style="padding: 56px 0 24px;">
    <div style="text-align: center; max-width: 640px; margin: 0 auto 36px;">
        <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #A35F0B;">Ikhwan Shop</div>
        <h2 style="margin: 10px 0 0; font-size: 26px; font-weight: 800; color: #2F5220;">Produk &amp; Layanan Jamaah</h2>
    </div>

    @if ($productsByCategory->isEmpty())
        <p style="text-align:center; color:#6B6B6E; font-size: 14px;">Belum ada produk.</p>
    @else
        @foreach ($productsByCategory as $categoryName => $products)
            <div style="margin-bottom: 32px;">
                <h3 style="margin: 0 0 14px; font-size: 17px; font-weight: 700; color: #2F5220;">{{ $categoryName }}</h3>
                <div class="grid-4" style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px;">
                    @foreach ($products as $p)
                        @php $habis = $p->stock <= 0; @endphp
                        <a href="{{ route('home.produk', $p) }}" style="background: #FFFFFF; border: 1px solid #EDE7D6; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column;">
                            <div style="aspect-ratio: 4 / 3; background: {{ $habis ? '#C9C2AE' : '#3F6B29' }}; display: flex; align-items: center; justify-content: center;">
                                @if ($p->image_url)
                                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" style="width:100%; height:100%; object-fit:cover;">
                                @elseif ($habis)
                                    <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: rgba(244,240,227,0.75);">Belum Tersedia</span>
                                @endif
                            </div>
                            <div style="padding: 14px; display: flex; flex-direction: column; gap: 4px;">
                                <div style="font-size: 14px; font-weight: 700; color: {{ $habis ? '#9AA39C' : '#2F5220' }};">{{ $p->name }}</div>
                                <div style="font-size: 12px; font-weight: 600; color: #D9861A;">{{ $p->shop->name ?? 'Ikhwan Shop' }}</div>
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-top: 4px;">
                                    <span style="font-size: 15px; font-weight: 800; color: {{ $habis ? '#9AA39C' : '#3F6B29' }};">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                    <span style="font-size: 12px; font-weight: 600; color: {{ $habis ? '#C0392B' : '#6B6B6E' }};">{{ $habis ? 'Habis' : 'Stok ' . $p->stock }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</section>

<!-- ============ FOOTER ============ -->
<footer id="kontak" style="background: #2F5220; color: rgba(244,240,227,0.75); padding: 48px 24px 24px;">
    <div class="wrap" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 28px;">
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" style="height: 30px; width: auto; background: #FAF9F5; padding: 5px 7px; border-radius: 10px;">
                <span style="font-size: 14px; font-weight: 800; color: #F4F0E3;">NURUL IKHWAN</span>
            </div>
            <p style="margin: 0; font-size: 13px; line-height: 1.6; max-width: 240px;">Dewan Kemakmuran Masjid Nurul Ikhwan 018, Grand Puri Laras.</p>
        </div>
        <div>
            <div style="font-size: 13px; font-weight: 700; color: #F4F0E3; margin-bottom: 12px;">Menu</div>
            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                <a href="#top">Home</a>
                <a href="#kegiatan">Kegiatan</a>
                <a href="#kajian">Kajian</a>
                <a href="#produk">Ikhwan Shop</a>
            </div>
        </div>
        <div>
            <div style="font-size: 13px; font-weight: 700; color: #F4F0E3; margin-bottom: 12px;">Aplikasi</div>
            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                <a href="/web/">Buka Aplikasi Masjid</a>
                <a href="/admin-nuris">Admin</a>
            </div>
        </div>
    </div>
    <div class="wrap" style="margin-top: 32px; padding-top: 18px; border-top: 1px solid rgba(244,240,227,0.12); font-size: 12px; color: rgba(244,240,227,0.5); text-align: center;">
        &copy; {{ date('Y') }} DKM Masjid Nurul Ikhwan 018 Grand Puri Laras.
    </div>
</footer>

</body>
</html>
