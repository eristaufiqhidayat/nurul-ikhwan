<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Layar Informasi Masjid Nurul Islam</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap">
<style>
    :root { --accent: #D8B04A; }
    * { box-sizing: border-box; }
    html, body {
        margin: 0; padding: 0; width: 100%; height: 100%;
        background: #0A3627; overflow: hidden;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        color: #F4F0E3;
    }
    .screen {
        width: 100vw; height: 100vh;
        box-sizing: border-box;
        position: relative;
        overflow: hidden;
        background: linear-gradient(160deg, #0A3627 0%, #0F4A34 55%, #0A3627 100%);
        display: flex;
        flex-direction: column;
    }
    .motif {
        position: absolute; top: -140px; right: -140px; opacity: 0.08;
    }
    .header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 3vh 4vw 2vh 4vw; position: relative; z-index: 1;
    }
    .brand { display: flex; align-items: center; gap: 24px; }
    .brand-badge {
        width: 92px; height: 92px; border-radius: 999px; border: 2px solid var(--accent);
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .bismillah { font-family: 'Amiri', serif; font-size: 22px; color: var(--accent); margin-bottom: 2px; }
    .brand h1 { margin: 0; font-size: 34px; font-weight: 800; letter-spacing: 0.5px; line-height: 1.15; }
    .brand .sub { font-size: 17px; font-weight: 500; color: rgba(244,240,227,0.7); letter-spacing: 0.5px; }
    .clock { text-align: right; }
    .clock .time { font-size: 76px; font-weight: 800; font-variant-numeric: tabular-nums; line-height: 1; }
    .clock .date { font-size: 20px; font-weight: 500; color: rgba(244,240,227,0.75); margin-top: 6px; }

    .divider { position: relative; z-index: 1; border-top: 1px solid rgba(244,240,227,0.25); margin: 0 4vw; }

    .middle {
        flex-grow: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 22px; padding: 10px 4vw 0 4vw; position: relative; z-index: 1; min-height: 0;
    }
    .countdown-pill {
        display: flex; align-items: baseline; gap: 16px; background: rgba(244,240,227,0.06);
        border-radius: 999px; padding: 12px 36px; flex-shrink: 0;
    }
    .countdown-pill .label { font-size: 18px; font-weight: 600; color: rgba(244,240,227,0.75); text-transform: uppercase; letter-spacing: 1.5px; }
    .countdown-pill .value { font-size: 32px; font-weight: 800; font-variant-numeric: tabular-nums; color: var(--accent); }

    .panels { display: flex; gap: 24px; width: 100%; max-width: 1472px; flex-grow: 1; min-height: 0; }

    .finance {
        flex: 1 1 0; min-width: 0; background: rgba(244,240,227,0.06); border-radius: 20px;
        padding: 26px 30px; display: flex; flex-direction: column; gap: 14px;
    }
    .finance .title { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: var(--accent); }
    .finance .period { font-size: 13px; color: rgba(244,240,227,0.55); margin-top: 2px; }
    .finance .rows { display: flex; flex-direction: column; gap: 10px; margin-top: 4px; }
    .finance .row { display: flex; justify-content: space-between; align-items: baseline; padding-bottom: 10px; border-bottom: 1px solid rgba(244,240,227,0.12); }
    .finance .row:last-child { border-bottom: none; padding-bottom: 0; }
    .finance .row .label { font-size: 16px; color: rgba(244,240,227,0.8); }
    .finance .row .value { font-size: 20px; font-weight: 700; }
    .finance .balance {
        margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(244,240,227,0.2);
        display: flex; justify-content: space-between; align-items: baseline;
    }
    .finance .balance .label { font-size: 17px; font-weight: 700; }
    .finance .balance .value { font-size: 28px; font-weight: 800; color: var(--accent); }

    .slideshow { flex: 1 1 0; min-width: 0; position: relative; border-radius: 20px; overflow: hidden; background: #09291D; }
    .slide {
        position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center;
        justify-content: center; gap: 16px; opacity: 0; transition: opacity 1s ease;
    }
    .slide.active { opacity: 1; }
    .slide .caption { font-size: 19px; font-weight: 700; letter-spacing: 0.3px; color: #F4F0E3; text-align: center; padding: 0 32px; }
    .dots { position: absolute; bottom: 18px; left: 0; right: 0; display: flex; justify-content: center; gap: 8px; z-index: 2; }
    .dot { width: 8px; height: 8px; border-radius: 999px; background: rgba(244,240,227,0.3); transition: background 0.3s; }
    .dot.active { background: var(--accent); }

    .prayer-bar {
        position: relative; z-index: 1; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr));
        background: rgba(5,26,18,0.55); border-top: 1px solid rgba(244,240,227,0.15);
    }
    .prayer-item { padding: 26px 8px; text-align: center; background: transparent; transition: background 0.3s; }
    .prayer-item.active { background: var(--accent); }
    .prayer-item .label { font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(244,240,227,0.6); }
    .prayer-item.active .label { color: rgba(10,54,39,0.75); }
    .prayer-item .time { font-size: 36px; font-weight: 800; font-variant-numeric: tabular-nums; color: #F4F0E3; margin-top: 6px; }
    .prayer-item.active .time { color: #0A3627; }
</style>
</head>
<body>
<div class="screen">
    <svg class="motif" width="520" height="520" viewBox="0 0 520 520" aria-hidden="true">
        <circle cx="260" cy="260" r="259" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
        <circle cx="260" cy="260" r="200" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
        <circle cx="260" cy="260" r="140" fill="none" stroke="#F4F0E3" stroke-width="1"></circle>
    </svg>

    <div class="header">
        <div class="brand">
            <div class="brand-badge">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" role="img" aria-label="Lambang masjid">
                    <path d="M24 4c3 4 3 7 0 10-3-3-3-6 0-10Z" fill="var(--accent)"></path>
                    <path d="M10 44V26c0-7.7 6.3-14 14-14s14 6.3 14 14v18" stroke="var(--accent)" stroke-width="2.4" fill="none"></path>
                    <rect x="6" y="40" width="36" height="4" rx="1" fill="var(--accent)"></rect>
                    <path d="M20 44V34c0-2.2 1.8-4 4-4s4 1.8 4 4v10" stroke="var(--accent)" stroke-width="2.4" fill="none"></path>
                </svg>
            </div>
            <div>
                <div class="bismillah">بسم الله الرحمن الرحيم</div>
                <h1>MASJID NURUL ISLAM</h1>
                <div class="sub">Dewan Kemakmuran Masjid &middot; Pondok Kopi</div>
            </div>
        </div>
        <div class="clock">
            <div class="time" id="clock-time">--:--:--</div>
            <div class="date" id="clock-date">-</div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="middle">
        <div class="countdown-pill">
            <span class="label">Menuju <span id="next-label">-</span></span>
            <span class="value" id="countdown">00:00:00</span>
        </div>

        <div class="panels">
            <div class="finance">
                <div>
                    <div class="title">Laporan Keuangan Masjid</div>
                    <div class="period">Periode <span id="finance-period">{{ $finance['periode'] ?? '-' }}</span></div>
                </div>
                <div class="rows">
                    <div class="row">
                        <span class="label">Pemasukan (Infaq Jumat)</span>
                        <span class="value">Rp {{ $finance['infaq'] ?? '[ISI NOMINAL]' }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Pemasukan Donasi Lain</span>
                        <span class="value">Rp {{ $finance['donasi'] ?? '[ISI NOMINAL]' }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Pengeluaran Bulan Ini</span>
                        <span class="value">Rp {{ $finance['pengeluaran'] ?? '[ISI NOMINAL]' }}</span>
                    </div>
                </div>
                <div class="balance">
                    <span class="label">Saldo Kas Masjid</span>
                    <span class="value">Rp {{ $finance['saldo'] ?? '[ISI SALDO]' }}</span>
                </div>
            </div>

            <div class="slideshow" id="slideshow">
                <div class="dots" id="dots"></div>
            </div>
        </div>
    </div>

    <div class="prayer-bar" id="prayer-bar"></div>
</div>

<script>
// ------- Data jadwal sholat: dari database (controller TvController) kalau ada,
// fallback ke nilai statis supaya halaman tetap tampil sebelum admin mengisi data. -------
const DB_PRAYERS = @json($prayers ?? null);
const HAS_DB_FINANCE = {{ $finance ? 'true' : 'false' }};

function parseHM(str) {
    const [h, m] = str.split(':').map(Number);
    return { h, m };
}

const PRAYER_DEFS = DB_PRAYERS
    ? DB_PRAYERS.map((p) => ({ label: p.label, ...parseHM(p.time) }))
    : [
        { label: 'Imsak', h: 3, m: 58 },
        { label: 'Subuh', h: 4, m: 8 },
        { label: 'Terbit', h: 5, m: 23 },
        { label: 'Dzuhur', h: 11, m: 40 },
        { label: 'Ashar', h: 14, m: 55 },
        { label: 'Maghrib', h: 17, m: 49 },
        { label: 'Isya', h: 19, m: 1 },
    ];

const DB_SLIDES = @json($slides ?? null);

// Kalau belum ada foto di Galeri Kegiatan (admin), pakai placeholder bergradasi.
const FALLBACK_SLIDES = [
    { caption: 'Kegiatan Pengajian Rutin', bg: 'linear-gradient(135deg, #1C5F45, #0A3627)' },
    { caption: 'Sholat Jumat Berjamaah', bg: 'linear-gradient(135deg, #2A4A6B, #0A3627)' },
    { caption: 'Santunan Yatim & Dhuafa', bg: 'linear-gradient(135deg, #6B4A2A, #0A3627)' },
    { caption: 'Renovasi Serambi Masjid', bg: 'linear-gradient(135deg, #3E2A6B, #0A3627)' },
    { caption: 'Pembagian Zakat Fitrah', bg: 'linear-gradient(135deg, #2A6B52, #0A3627)' },
];

const SLIDES = DB_SLIDES ?? FALLBACK_SLIDES;

const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function pad(n) { return String(n).padStart(2, '0'); }

// Render slideshow + dots once
const slideshowEl = document.getElementById('slideshow');
const dotsEl = document.getElementById('dots');
SLIDES.forEach((s, i) => {
    const div = document.createElement('div');
    div.className = 'slide';

    if (s.image) {
        // Foto asli dari Galeri Kegiatan
        div.style.backgroundImage = `linear-gradient(to top, rgba(9,41,29,0.85), rgba(9,41,29,0.05) 40%), url('${s.image}')`;
        div.style.backgroundSize = 'cover';
        div.style.backgroundPosition = 'center';
        div.innerHTML = `<div class="caption" style="position:absolute; bottom:28px; left:0; right:0;">${s.caption}</div>`;
    } else {
        // Placeholder bergradasi (belum ada foto di admin)
        div.style.background = s.bg;
        div.innerHTML = `
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <rect x="6" y="10" width="52" height="44" rx="6" stroke="#F4F0E3" stroke-opacity="0.8" stroke-width="2.5"></rect>
                <circle cx="22" cy="24" r="5" stroke="#F4F0E3" stroke-opacity="0.8" stroke-width="2.5"></circle>
                <path d="M10 46l14-13 9 8 8-9 13 14" stroke="#F4F0E3" stroke-opacity="0.8" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"></path>
            </svg>
            <div class="caption">${s.caption}</div>
        `;
    }
    slideshowEl.insertBefore(div, dotsEl);

    const dot = document.createElement('div');
    dot.className = 'dot';
    dotsEl.appendChild(dot);
});
const slideEls = slideshowEl.querySelectorAll('.slide');
const dotEls = dotsEl.querySelectorAll('.dot');
let slideIndex = 0;
function showSlide(i) {
    slideEls.forEach((el, idx) => el.classList.toggle('active', idx === i));
    dotEls.forEach((el, idx) => el.classList.toggle('active', idx === i));
}
showSlide(0);
setInterval(() => {
    slideIndex = (slideIndex + 1) % SLIDES.length;
    showSlide(slideIndex);
}, 6000);

// Render prayer bar once
const prayerBarEl = document.getElementById('prayer-bar');
PRAYER_DEFS.forEach((p) => {
    const div = document.createElement('div');
    div.className = 'prayer-item';
    div.dataset.label = p.label;
    div.innerHTML = `
        <div class="label">${p.label}</div>
        <div class="time">${pad(p.h)}:${pad(p.m)}</div>
    `;
    prayerBarEl.appendChild(div);
});
const prayerItemEls = prayerBarEl.querySelectorAll('.prayer-item');

// Tick every second: clock, date, countdown, active prayer highlight
function tick() {
    const now = new Date();

    document.getElementById('clock-time').textContent =
        `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    const dateStr = `${DAYS[now.getDay()]}, ${now.getDate()} ${MONTHS[now.getMonth()]} ${now.getFullYear()}`;
    document.getElementById('clock-date').textContent = dateStr;
    if (!HAS_DB_FINANCE) {
        document.getElementById('finance-period').textContent = dateStr;
    }

    const todayTimes = PRAYER_DEFS.map((p) => ({
        ...p,
        date: new Date(now.getFullYear(), now.getMonth(), now.getDate(), p.h, p.m, 0),
    }));

    let next = todayTimes.find((p) => p.date.getTime() > now.getTime());
    let nextLabel, nextDate;
    if (next) {
        nextLabel = next.label;
        nextDate = next.date;
    } else {
        const first = PRAYER_DEFS[0];
        nextDate = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, first.h, first.m, 0);
        nextLabel = first.label;
    }
    document.getElementById('next-label').textContent = nextLabel;

    const diffSec = Math.max(0, Math.floor((nextDate.getTime() - now.getTime()) / 1000));
    const hh = Math.floor(diffSec / 3600);
    const mm = Math.floor((diffSec % 3600) / 60);
    const ss = diffSec % 60;
    document.getElementById('countdown').textContent = `${pad(hh)}:${pad(mm)}:${pad(ss)}`;

    let activeIdx = -1;
    todayTimes.forEach((p, i) => { if (p.date.getTime() <= now.getTime()) activeIdx = i; });
    if (activeIdx === -1) activeIdx = todayTimes.length - 1;

    prayerItemEls.forEach((el, i) => el.classList.toggle('active', i === activeIdx));
}
tick();
setInterval(tick, 1000);

// Auto-refresh halaman secara berkala supaya perubahan dari admin (foto kegiatan baru,
// update laporan keuangan, jadwal sholat) otomatis muncul di layar TV tanpa refresh manual.
const AUTO_REFRESH_MS = 3 * 60 * 1000; // 3 menit
setTimeout(() => window.location.reload(), AUTO_REFRESH_MS);
</script>
</body>
</html>
