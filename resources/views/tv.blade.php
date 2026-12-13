<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<title>Layar Informasi Masjid Nurul Ikhwan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@400;700&display=swap">
<style>
    :root { --accent: #F4A62A; }
    * { box-sizing: border-box; }
    html, body {
        margin: 0; padding: 0; width: 100%; height: 100%;
        background: #2F5220; overflow: hidden;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        color: #F4F0E3;
    }
    .screen {
        width: 100vw; height: 100vh;
        box-sizing: border-box;
        position: relative;
        overflow: hidden;
        background: linear-gradient(160deg, #2F5220 0%, #3F6B29 55%, #2F5220 100%);
        display: flex;
        flex-direction: column;
    }
    .motif {
        position: absolute; top: -140px; right: -140px; opacity: 0.08;
    }
    .header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1.2vh 4vw 1vh 4vw; position: relative; z-index: 1;
    }
    .brand { flex: 1; display: flex; align-items: center; gap: 14px; }
    .next-azan {
        flex: 0 0 auto; display: flex; align-items: baseline; gap: 12px;
        background: rgba(244,240,227,0.06); border-radius: 999px; padding: 10px 28px;
    }
    .next-azan .label {
        font-size: 13px; font-weight: 600; color: rgba(244,240,227,0.75);
        text-transform: uppercase; letter-spacing: 1.5px; white-space: nowrap;
    }
    .next-azan .countdown {
        font-size: 24px; font-weight: 800; font-variant-numeric: tabular-nums;
        color: var(--accent); white-space: nowrap;
    }
    .brand-badge {
        height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .brand-badge img { height: 100%; width: auto; display: block; background: #FAF9F5; padding: 5px 7px; border-radius: 10px; }
    .bismillah { font-family: 'Amiri', serif; font-size: 14px; color: var(--accent); margin-bottom: 1px; }
    .brand h1 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 0.5px; line-height: 1.15; }
    .brand .sub { font-size: 12px; font-weight: 500; color: rgba(244,240,227,0.7); letter-spacing: 0.5px; }
    .clock { flex: 1; text-align: right; }
    .clock .time-row { display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
    .clock .time { font-size: 40px; font-weight: 800; font-variant-numeric: tabular-nums; line-height: 1; }

    /* Indikator koneksi: hijau berdenyut pelan = online, merah berkedip cepat = offline */
    .net-status { display: inline-flex; align-items: center; gap: 6px; font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .net-status .net-dot { width: 12px; height: 12px; border-radius: 999px; }
    .net-status.online { color: #6FE08A; }
    .net-status.online .net-dot { background: #2ECC71; box-shadow: 0 0 8px #2ECC71; animation: net-pulse 2s ease-in-out infinite; }
    .net-status.offline { color: #FF7A7A; }
    .net-status.offline .net-dot { background: #E74C3C; box-shadow: 0 0 10px #E74C3C; animation: net-blink 0.8s steps(1, end) infinite; }
    @keyframes net-pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.35; } }
    @keyframes net-blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.1; } }
    .clock .hijri { font-size: 26px; font-weight: 700; color: var(--accent); margin-top: 6px; line-height: 1.2; }
    .clock .date { font-size: 22px; font-weight: 500; color: rgba(244,240,227,0.85); margin-top: 2px; line-height: 1.2; }

    .divider { position: relative; z-index: 1; border-top: 1px solid rgba(244,240,227,0.25); margin: 0 4vw; }

    .middle {
        flex-grow: 1; display: flex; flex-direction: column;
        padding: 20px 4vw 0 4vw; position: relative; z-index: 1; min-height: 0;
    }

    .slideshow { flex-grow: 1; min-height: 0; width: 100%; position: relative; border-radius: 20px; overflow: hidden; background: #223D17; }
    .slide {
        position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center;
        justify-content: center; gap: 16px; opacity: 0; transition: opacity 1s ease;
    }
    .slide.active { opacity: 1; }
    .slide .caption { font-size: 24px; font-weight: 700; letter-spacing: 0.3px; color: #F4F0E3; text-align: center; padding: 0 32px; }
    .dots { position: absolute; bottom: 18px; left: 0; right: 0; display: flex; justify-content: center; gap: 8px; z-index: 2; }
    .dot { width: 8px; height: 8px; border-radius: 999px; background: rgba(244,240,227,0.3); transition: background 0.3s; }
    .dot.active { background: var(--accent); }

    .prayer-bar {
        position: relative; z-index: 1; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr));
        background: rgba(12,22,8,0.88); border-top: 1px solid rgba(244,240,227,0.12);
    }
    .prayer-item { padding: 10px 8px; text-align: center; background: transparent; transition: background 0.3s; }
    .prayer-item.active { background: #1E5AA8; box-shadow: inset 0 3px 0 #5B9BEA; }
    .prayer-item .label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: rgba(244,240,227,0.6); }
    .prayer-item.active .label { color: rgba(255,255,255,0.85); }
    .prayer-item .time { font-size: 22px; font-weight: 800; font-variant-numeric: tabular-nums; color: #F4F0E3; margin-top: 3px; }
    .prayer-item.active .time { color: #FFFFFF; }

    /* Popup jeda sholat sunnah qobliyah: muncul otomatis setelah azan */
    .qobliyah-overlay {
        display: none;
        position: absolute; inset: 0; z-index: 50;
        background: rgba(16,28,10,0.88);
        align-items: center; justify-content: center;
    }
    .qobliyah-overlay.visible { display: flex; }
    .qobliyah-card {
        background: linear-gradient(160deg, #3F6B29, #2F5220);
        border: 1px solid rgba(244,240,227,0.2); border-radius: 28px;
        padding: 56px 72px; display: flex; flex-direction: column; align-items: center; gap: 18px;
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    }
    .qobliyah-card .label {
        font-size: 17px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: var(--accent);
    }
    .qobliyah-card .sub { font-size: 24px; font-weight: 600; color: rgba(244,240,227,0.9); text-align: center; }
    .qobliyah-card .countdown { font-size: 96px; font-weight: 800; font-variant-numeric: tabular-nums; color: #F4F0E3; line-height: 1; }
    .qobliyah-card .note { font-size: 16px; color: rgba(244,240,227,0.6); }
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
                <img src="{{ asset('images/logo-mark.png') }}" alt="Logo Masjid Nurul Ikhwan">
            </div>
            <div>
                <div class="bismillah">بسم الله الرحمن الرحيم</div>
                <h1>MASJID NURUL IKHWAN 018</h1>
                <div class="sub">Dewan Kemakmuran Masjid &middot; Grand Puri Laras</div>
            </div>
        </div>
        <div class="next-azan">
            <span class="label" id="next-azan-label">Menuju Azan</span>
            <span class="countdown" id="next-azan-countdown">--:--:--</span>
        </div>
        <div class="clock">
            <div class="time-row">
                <span class="net-status online" id="net-status" title="Status koneksi"><span class="net-dot"></span><span id="net-status-text">Online</span></span>
                <div class="time" id="clock-time">--:--:--</div>
            </div>
            <div class="hijri" id="clock-hijri"></div>
            <div class="date" id="clock-date">-</div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="middle">
        <div class="slideshow" id="slideshow">
            <div class="dots" id="dots"></div>
        </div>
    </div>

    <div class="prayer-bar" id="prayer-bar"></div>

    <div class="qobliyah-overlay" id="qobliyah-overlay">
        <div class="qobliyah-card">
            <svg width="56" height="56" viewBox="0 0 56 56" fill="none" role="img" aria-label="Lonceng pengingat">
                <path d="M28 6c-9 0-15 7-15 16v8l-5 8h40l-5-8v-8c0-9-6-16-15-16Z" stroke="var(--accent)" stroke-width="2.6" stroke-linejoin="round"></path>
                <path d="M22 44a6 6 0 0 0 12 0" stroke="var(--accent)" stroke-width="2.6" stroke-linecap="round"></path>
            </svg>
            <div class="label" id="qobliyah-label">Waktu Sholat</div>
            <div class="sub">Jeda untuk sholat sunnah qobliyah</div>
            <div class="countdown" id="qobliyah-countdown">--:--</div>
            <div class="note">Iqamah dikumandangkan setelah hitungan selesai</div>
        </div>
    </div>
</div>

<script>
// ------- Data jadwal sholat: dari database (controller TvController) kalau ada,
// fallback ke nilai statis supaya halaman tetap tampil sebelum admin mengisi data. -------
const DB_PRAYERS = @json($prayers ?? null);

function parseHM(str) {
    const [h, m] = str.split(':').map(Number);
    return { h, m };
}

// `let` (bukan `const`) karena data ini disinkron ulang berkala lewat fetch,
// tanpa reload halaman - lihat refreshData() di bagian bawah.
let PRAYER_DEFS = DB_PRAYERS
    ? DB_PRAYERS.map((p) => ({ label: p.label, ...parseHM(p.time) }))
    : [
        { label: 'Imsak', h: 3, m: 58 },
        { label: 'Subuh', h: 4, m: 8 },
        { label: 'Suruk', h: 5, m: 23 },
        { label: 'Dzuhur', h: 11, m: 40 },
        { label: 'Ashar', h: 14, m: 55 },
        { label: 'Maghrib', h: 17, m: 49 },
        { label: 'Isya', h: 19, m: 1 },
    ];

const DB_SLIDES = @json($slides ?? null);

// Kalau belum ada foto di Galeri Kegiatan (admin), pakai foto-foto masjid.
const FALLBACK_SLIDES = [
    { caption: 'Masjid Nurul Ikhwan 018 Grand Puri Laras', image: '{{ asset('images/masjid/masjid-1.jpg') }}' },
    { caption: 'Masjid Nurul Ikhwan 018 Grand Puri Laras', image: '{{ asset('images/masjid/masjid-3.jpg') }}' },
    { caption: 'Masjid Nurul Ikhwan 018 Grand Puri Laras', image: '{{ asset('images/masjid/masjid-4.jpg') }}' },
    { caption: 'Masjid Nurul Ikhwan 018 Grand Puri Laras', image: '{{ asset('images/masjid/masjid-5.jpg') }}' },
];

let SLIDES = (DB_SLIDES && DB_SLIDES.length) ? DB_SLIDES : FALLBACK_SLIDES;

const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HIJRI_MONTHS = ['Muharram', 'Safar', "Rabi'ul Awal", "Rabi'ul Akhir", 'Jumadil Awal', 'Jumadil Akhir', 'Rajab', "Sya'ban", 'Ramadhan', 'Syawal', "Dzulqa'dah", 'Dzulhijjah'];

// Tanggal Hijriyah (kalender Umm al-Qura) dari Intl bawaan browser.
// Kalau browser TV tidak mendukung kalender islam, baris ini dikosongkan saja.
let hijriFormatter = null;
try {
    hijriFormatter = new Intl.DateTimeFormat('en-u-ca-islamic-umalqura-nu-latn', { day: 'numeric', month: 'numeric', year: 'numeric' });
    if (hijriFormatter.resolvedOptions().calendar.indexOf('islamic') !== 0) hijriFormatter = null;
} catch (e) { hijriFormatter = null; }

function hijriDate(d) {
    if (!hijriFormatter) return '';
    const parts = {};
    hijriFormatter.formatToParts(d).forEach((p) => { parts[p.type] = p.value; });
    const month = HIJRI_MONTHS[parseInt(parts.month, 10) - 1];
    if (!month) return '';
    return `${parseInt(parts.day, 10)} ${month} ${parseInt(parts.year, 10)} H`;
}

function pad(n) { return String(n).padStart(2, '0'); }

// Render slideshow + dots. Dibungkus fungsi supaya bisa dipanggil ulang saat
// refreshData() dapat data baru, tanpa reload halaman.
const slideshowEl = document.getElementById('slideshow');
const dotsEl = document.getElementById('dots');
let slideEls = [];
let dotEls = [];
let slideIndex = 0;

function showSlide(i) {
    slideEls.forEach((el, idx) => el.classList.toggle('active', idx === i));
    dotEls.forEach((el, idx) => el.classList.toggle('active', idx === i));
}

function renderSlideshow() {
    slideshowEl.querySelectorAll('.slide, .dot').forEach((el) => el.remove());

    SLIDES.forEach((s) => {
        const div = document.createElement('div');
        div.className = 'slide';

        if (s.image) {
            // Foto asli dari Galeri Kegiatan - full image
            div.style.backgroundColor = '#223D17';
            div.style.backgroundImage = `url('${s.image}')`;
            div.style.backgroundSize = 'contain';
            div.style.backgroundPosition = 'center';
            div.style.backgroundRepeat = 'no-repeat';
            // Poster/foto sudah lengkap dengan info di dalamnya - tidak perlu caption tambahan.
        } else {
            // Placeholder bergradasi (belum ada foto di admin)
            div.style.background = s.bg;
            div.innerHTML = `
                <svg width="80" height="80" viewBox="0 0 64 64" fill="none" aria-hidden="true">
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

    slideEls = slideshowEl.querySelectorAll('.slide');
    dotEls = dotsEl.querySelectorAll('.dot');
    slideIndex = 0;
    showSlide(0);
}
renderSlideshow();

setInterval(() => {
    if (!SLIDES.length) return;
    slideIndex = (slideIndex + 1) % SLIDES.length;
    showSlide(slideIndex);
}, 10000);

// Render prayer bar. Dibungkus fungsi dengan alasan sama seperti slideshow.
const prayerBarEl = document.getElementById('prayer-bar');
let prayerItemEls = [];

function renderPrayerBar() {
    prayerBarEl.innerHTML = '';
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
    prayerItemEls = prayerBarEl.querySelectorAll('.prayer-item');
}
renderPrayerBar();

// ------- Jeda sholat sunnah qobliyah: muncul otomatis setelah azan selama durasi
// yang diatur per waktu sholat di admin (Layar TV > Hitung Mundur Qobliyah),
// lalu berbunyi alarm dan popup tertutup sendiri. Imsak & Suruk tidak memicu popup. -------
const QOBLIYAH_LABELS = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
let QOBLIYAH_DEFS = PRAYER_DEFS.filter((p) => QOBLIYAH_LABELS.includes(p.label));
const QOBLIYAH_DEFAULT_SEC = 12.8 * 60; // dipakai kalau server belum mengirim pengaturan
// Durasi (detik) per waktu sholat dari server, mis. { Subuh: 768, ... }. 0 = popup dimatikan.
let QOBLIYAH_SEC = @json($qobliyah ?? (object) []);

function qobliyahWindowSec(label) {
    const v = QOBLIYAH_SEC ? QOBLIYAH_SEC[label] : undefined;
    return (typeof v === 'number' && v >= 0) ? v : QOBLIYAH_DEFAULT_SEC;
}

const qobliyahOverlayEl = document.getElementById('qobliyah-overlay');
const qobliyahLabelEl = document.getElementById('qobliyah-label');
const qobliyahCountdownEl = document.getElementById('qobliyah-countdown');
let qobliyahAzanMs = null; // azan yang popup-nya sedang tampil
let qobliyahAlarmedForMs = null; // azan yang alarm-nya sudah dibunyikan (cegah bunyi berulang)

function findActiveQobliyah(now) {
    const isJumat = now.getDay() === 5; // 5 = Jumat
    for (const p of QOBLIYAH_DEFS) {
        // Jumat: slot waktu "Dzuhur" dipakai untuk sholat Jumat (azan -> khutbah, bukan jeda
        // sholat sunnah qobliyah), jadi popup tidak ditampilkan untuk slot ini di hari Jumat.
        if (isJumat && p.label === 'Dzuhur') continue;
        const windowSec = qobliyahWindowSec(p.label);
        if (windowSec <= 0) continue;
        const azan = new Date(now.getFullYear(), now.getMonth(), now.getDate(), p.h, p.m, 0);
        const elapsedSec = (now.getTime() - azan.getTime()) / 1000;
        if (elapsedSec >= 0 && elapsedSec < windowSec) {
            return { label: p.label, azanMs: azan.getTime(), windowSec };
        }
    }
    return null;
}

function playAlarm() {
    try {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        const ctx = new Ctx();
        const beep = (time, freq) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.value = freq;
            gain.gain.setValueAtTime(0.0001, time);
            gain.gain.exponentialRampToValueAtTime(0.5, time + 0.03);
            gain.gain.exponentialRampToValueAtTime(0.0001, time + 0.38);
            osc.connect(gain).connect(ctx.destination);
            osc.start(time);
            osc.stop(time + 0.42);
        };
        const start = ctx.currentTime + 0.05;
        for (let i = 0; i < 5; i++) {
            beep(start + i * 0.5, i % 2 === 0 ? 880 : 660);
        }
    } catch (e) {
        // audio tidak tersedia di lingkungan ini (mis. autoplay diblokir browser)
    }
}

function tickQobliyah(now) {
    const active = findActiveQobliyah(now);

    if (active) {
        qobliyahAzanMs = active.azanMs;
        qobliyahLabelEl.textContent = 'Waktu Sholat ' + active.label;

        const secLeft = Math.max(0, Math.round(active.windowSec - (now.getTime() - active.azanMs) / 1000));
        qobliyahCountdownEl.textContent = `${pad(Math.floor(secLeft / 60))}:${pad(secLeft % 60)}`;

        qobliyahOverlayEl.classList.add('visible');
    } else if (qobliyahOverlayEl.classList.contains('visible')) {
        // jendela 15 menit baru saja berakhir: bunyikan alarm sekali, lalu tutup popup
        if (qobliyahAlarmedForMs !== qobliyahAzanMs) {
            playAlarm();
            qobliyahAlarmedForMs = qobliyahAzanMs;
        }
        qobliyahOverlayEl.classList.remove('visible');
    }
}

// Hitung mundur menuju azan berikutnya (dari seluruh 7 waktu: Imsak..Isya),
// ditampilkan sejajar dengan jam di header.
const nextAzanLabelEl = document.getElementById('next-azan-label');
const nextAzanCountdownEl = document.getElementById('next-azan-countdown');

function tickNextAzan(now, todayTimes) {
    let next = todayTimes.find((p) => p.date.getTime() > now.getTime());
    let nextLabel;
    let nextDate;
    if (next) {
        nextLabel = next.label;
        nextDate = next.date;
    } else {
        const first = PRAYER_DEFS[0];
        nextDate = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, first.h, first.m, 0);
        nextLabel = first.label;
    }

    const diffSec = Math.max(0, Math.floor((nextDate.getTime() - now.getTime()) / 1000));
    const hh = Math.floor(diffSec / 3600);
    const mm = Math.floor((diffSec % 3600) / 60);
    const ss = diffSec % 60;

    // Suruk bukan azan (waktu syuruk/matahari terbit), jadi label-nya beda dari yang lain.
    nextAzanLabelEl.textContent = nextLabel === 'Suruk' ? 'Menuju Waktu Suruk' : ('Menuju Azan ' + nextLabel);
    nextAzanCountdownEl.textContent = `${pad(hh)}:${pad(mm)}:${pad(ss)}`;
}

// Tick every second: clock, date, active prayer highlight, popup qobliyah
function tick() {
    const now = new Date();

    document.getElementById('clock-time').textContent =
        `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    document.getElementById('clock-date').textContent =
        `${DAYS[now.getDay()]}, ${now.getDate()} ${MONTHS[now.getMonth()]} ${now.getFullYear()}`;
    document.getElementById('clock-hijri').textContent = hijriDate(now);

    const todayTimes = PRAYER_DEFS.map((p) => ({
        ...p,
        date: new Date(now.getFullYear(), now.getMonth(), now.getDate(), p.h, p.m, 0),
    }));

    let activeIdx = -1;
    todayTimes.forEach((p, i) => { if (p.date.getTime() <= now.getTime()) activeIdx = i; });
    if (activeIdx === -1) activeIdx = todayTimes.length - 1;

    prayerItemEls.forEach((el, i) => el.classList.toggle('active', i === activeIdx));

    tickNextAzan(now, todayTimes);
    tickQobliyah(now);
}
tick();
setInterval(tick, 1000);

// ------- Sinkron data berkala TANPA reload halaman penuh, supaya tahan jaringan
// masjid yang tidak stabil. Reload penuh butuh request HTTP baru untuk memuat
// ulang seluruh halaman - kalau internet mati persis saat itu, browser akan
// menimpa seluruh layar dengan halaman error "no internet" bawaan browser.
// Fetch kecil ini jauh lebih aman: kalau gagal (offline), errornya ditangkap
// dan dibiarkan - data lama yang sudah tampil tetap jalan terus, jam &
// popup qobliyah tetap hidup karena murni dihitung dari jam perangkat. -------
const REFRESH_URL = '{{ route('tv-nuris.data') }}';
// Versi kode halaman saat dimuat. Kalau server melapor versi lain (habis deploy),
// halaman memuat ulang dirinya sendiri - hanya setelah fetch berhasil, jadi server
// pasti sedang bisa dijangkau dan tidak berisiko jatuh ke halaman "no internet".
const PAGE_VERSION = @json($version ?? null);
const REFRESH_INTERVAL_MS = 60 * 1000; // 1 menit

// Indikator koneksi di samping jam: hijau = server bisa dihubungi, merah = offline.
// "Online" berarti fetch terakhir ke server berhasil, bukan sekadar WiFi tersambung.
const netStatusEl = document.getElementById('net-status');
const netStatusTextEl = document.getElementById('net-status-text');
function setNetStatus(online) {
    netStatusEl.classList.toggle('online', online);
    netStatusEl.classList.toggle('offline', !online);
    netStatusTextEl.textContent = online ? 'Online' : 'Offline';
}
setNetStatus(navigator.onLine);

async function refreshData() {
    // Sengaja TIDAK dicek navigator.onLine dulu: di sebagian browser TV nilainya
    // salah (selalu false), sehingga sinkron tidak pernah jalan dan jadwal baru
    // tidak pernah masuk. Langsung coba fetch saja; kalau gagal ditangkap di bawah.
    try {
        // Parameter _ = anti-cache untuk browser TV lama yang mengabaikan cache:'no-store'.
        const sep = REFRESH_URL.indexOf('?') === -1 ? '?' : '&';
        const res = await fetch(REFRESH_URL + sep + '_=' + Date.now(), { cache: 'no-store' });
        if (!res.ok) { setNetStatus(false); return; }
        const data = await res.json();
        setNetStatus(true);

        if (PAGE_VERSION && data.version && data.version !== PAGE_VERSION) {
            window.location.reload();
            return;
        }

        if (data.prayers && data.prayers.length) {
            const newDefs = data.prayers.map((p) => ({ label: p.label, ...parseHM(p.time) }));
            if (JSON.stringify(newDefs) !== JSON.stringify(PRAYER_DEFS)) {
                PRAYER_DEFS = newDefs;
                QOBLIYAH_DEFS = PRAYER_DEFS.filter((p) => QOBLIYAH_LABELS.includes(p.label));
                renderPrayerBar();
                tick(); // langsung tampilkan highlight & hitung mundur yang baru
            }
        }

        if (data.qobliyah && typeof data.qobliyah === 'object') {
            QOBLIYAH_SEC = data.qobliyah;
        }

        // Render ulang slideshow hanya kalau isinya berubah, supaya tidak
        // balik ke slide pertama tiap menit.
        if (data.slides && data.slides.length && JSON.stringify(data.slides) !== JSON.stringify(SLIDES)) {
            SLIDES = data.slides;
            renderSlideshow();
        }
    } catch (e) {
        // Jaringan putus / fetch gagal: biarkan, data terakhir yang berhasil
        // diambil tetap dipakai. Tidak ada yang blank.
        setNetStatus(false);
    }
}

setInterval(refreshData, REFRESH_INTERVAL_MS);
// Sinkron sekali sesaat setelah halaman tampil (jangan tunggu 1 menit penuh).
setTimeout(refreshData, 5000);
// Browser TV yang sempat "tidur"/layar mati: sinkron lagi begitu tampil kembali.
document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshData(); });
// Begitu koneksi kembali, langsung sinkron tanpa nunggu interval berikutnya
// (indikator baru hijau setelah server benar-benar menjawab).
window.addEventListener('online', refreshData);
// Begitu perangkat kehilangan jaringan, indikator langsung merah.
window.addEventListener('offline', () => setNetStatus(false));
</script>
</body>
</html>
