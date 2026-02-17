<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Undangan Pernikahan') }} - Modern</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700|playfair-display:500,700" rel="stylesheet">
    <style>
        :root {
            --bg: #eaf2ff;
            --bg-deep: #d7e7ff;
            --ink: #10233f;
            --muted: #4e6482;
            --card: #ffffff;
            --line: #c7d8f0;
            --accent: #0f6ae6;
            --accent-2: #12a7a5;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: "Space Grotesk", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 0% 0%, #d9ebff 0, transparent 35%),
                radial-gradient(circle at 100% 20%, #d2fff5 0, transparent 35%),
                linear-gradient(160deg, var(--bg), var(--bg-deep));
            line-height: 1.65;
            overflow-x: hidden;
        }

        body.is-locked { overflow: hidden; height: 100vh; }

        .container { width: min(1080px, 92%); margin-inline: auto; }

        .gate {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: grid;
            place-items: center;
            padding: 1.2rem;
            background: rgba(12, 32, 66, 0.74);
            backdrop-filter: blur(9px);
            transition: opacity .45s ease, visibility .45s ease;
        }

        .gate.hidden { opacity: 0; visibility: hidden; }

        .gate-card {
            width: min(560px, 100%);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.12);
            color: #fff;
            text-align: center;
            padding: 1.5rem;
            box-shadow: 0 22px 42px rgba(0,0,0,.22);
        }

        .gate-card h2 {
            font-family: "Playfair Display", serif;
            font-size: clamp(1.9rem, 5vw, 2.8rem);
            margin-bottom: .5rem;
        }

        .pill {
            display: inline-block;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.35);
            padding: .3rem .8rem;
            font-size: .83rem;
            margin-bottom: .9rem;
        }

        .orbs::before,
        .orbs::after {
            content: "";
            position: fixed;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            filter: blur(45px);
            opacity: 0.45;
            z-index: 0;
            pointer-events: none;
            animation: float 9s ease-in-out infinite;
        }

        .orbs::before { top: -120px; left: -100px; background: #6da0ff; }
        .orbs::after { bottom: -170px; right: -110px; background: #5edec7; animation-delay: -3.5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }

        .hero {
            position: relative;
            z-index: 2;
            min-height: 90vh;
            display: grid;
            align-items: center;
            padding: 4rem 0 2.5rem;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 1.2rem;
            align-items: stretch;
        }

        .hero-main,
        .hero-info {
            border: 1px solid var(--line);
            border-radius: 20px;
            background: rgba(255,255,255,.72);
            backdrop-filter: blur(8px);
            padding: 1.3rem;
        }

        .hero-main h1 {
            font-family: "Playfair Display", serif;
            font-size: clamp(2.2rem, 6vw, 4rem);
            line-height: 1.1;
            margin: .45rem 0;
        }

        .hero-main p { color: var(--muted); }

        .guest {
            font-weight: 700;
            color: var(--ink);
        }

        .date-tag {
            margin-top: .8rem;
            color: var(--accent);
            font-weight: 700;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border-radius: 999px;
            padding: .68rem 1rem;
            font-weight: 700;
            font-size: .9rem;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            cursor: pointer;
            transition: .2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn.primary {
            background: linear-gradient(135deg, var(--accent), #1d84f8);
            border-color: transparent;
            color: #fff;
        }

        .countdown {
            margin-top: .85rem;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .time-box {
            min-width: 68px;
            text-align: center;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            padding: .45rem .3rem;
        }

        .time-box b { color: var(--accent); display: block; font-size: 1.15rem; }
        .time-box span { color: var(--muted); font-size: .76rem; }

        .hero-info h3 {
            font-size: 1.02rem;
            margin-bottom: .5rem;
        }

        .hero-info ul { list-style: none; display: grid; gap: .45rem; color: var(--muted); font-size: .92rem; }

        .nav {
            position: sticky;
            top: 0;
            z-index: 30;
            backdrop-filter: blur(9px);
            background: rgba(234, 242, 255, 0.8);
            border-block: 1px solid var(--line);
        }

        .nav-inner {
            display: flex;
            justify-content: center;
            gap: .9rem;
            flex-wrap: wrap;
            padding: .65rem 0;
        }

        .nav a {
            text-decoration: none;
            color: var(--muted);
            border: 1px solid transparent;
            border-radius: 999px;
            padding: .3rem .72rem;
            font-size: .86rem;
        }

        .nav a:hover { background: #fff; border-color: var(--line); color: var(--ink); }

        main { position: relative; z-index: 2; }
        section { padding: 2.4rem 0; }

        .title { text-align: center; margin-bottom: 1.1rem; }
        .title h2 { font-size: clamp(1.45rem, 3vw, 2.15rem); }
        .title p { color: var(--muted); }

        .grid-2 { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 1rem; }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: 0 10px 18px rgba(16,35,63,.08);
        }

        .person { text-align: center; }
        .portrait {
            width: 160px;
            height: 160px;
            border-radius: 20px;
            object-fit: cover;
            margin: 0 auto .65rem;
            border: 2px solid #fff;
            box-shadow: 0 8px 18px rgba(16,35,63,.18);
        }

        .person h3 { font-size: 1.25rem; margin-bottom: .2rem; }
        .person p { color: var(--muted); font-size: .92rem; }

        .event h3 { margin-bottom: .2rem; }
        .meta { color: var(--accent); font-weight: 700; }
        .place { color: var(--muted); margin-top: .25rem; font-size: .92rem; }

        .gallery { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: .75rem; }
        .photo {
            height: 220px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: #fff;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .photo:hover img { transform: scale(1.05); }

        .rsvp form { display: grid; gap: .65rem; }
        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: .72rem .8rem;
            font: inherit;
            color: var(--ink);
            background: #fff;
        }

        textarea { min-height: 92px; resize: vertical; }

        .closing { text-align: center; color: var(--muted); padding-bottom: 3.2rem; }

        .reveal { opacity: 0; transform: translateY(18px); transition: .55s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        .music-btn {
            position: fixed;
            right: 1rem;
            bottom: 1rem;
            z-index: 55;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: #fff;
            display: none;
            place-items: center;
            font-size: 1.2rem;
            box-shadow: 0 10px 18px rgba(16,35,63,.18);
        }

        .music-btn.show { display: grid; }

        .music-alert {
            position: fixed;
            right: 1rem;
            bottom: 4.9rem;
            z-index: 55;
            max-width: min(320px, 86vw);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 12px 20px rgba(16,35,63,.15);
            padding: 0.7rem 0.8rem;
            display: none;
        }

        .music-alert.show { display: block; }
        .music-alert p { font-size: 0.84rem; color: var(--muted); margin-bottom: 0.5rem; line-height: 1.45; }

        @media (max-width: 900px) {
            .hero-grid,
            .grid-2 { grid-template-columns: 1fr; }
            .gallery { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 560px) {
            .gallery { grid-template-columns: 1fr; }
            .portrait { width: 135px; height: 135px; }
        }
    </style>
</head>
<body class="is-locked">
    <div class="gate" id="openGate">
        <div class="gate-card">
            <span class="pill">Modern Wedding Invitation</span>
            @if ($guest !== '')
                <p class="guest">Kepada Yth: <span id="typedGuest" data-name="{{ $guest }}"></span></p>
            @endif
            <h2>{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h2>
            <p>{{ $data['event_date_label'] }}</p>
            <button id="openInvite" class="btn primary" style="margin-top:.75rem;">Buka Undangan</button>
        </div>
    </div>

    <div class="orbs"></div>

    @php
        $musicUrl = (string) ($data['music_url'] ?? '');
        $isYoutubeMusic = str_contains($musicUrl, 'youtube.com') || str_contains($musicUrl, 'youtu.be');
    @endphp
    @if ($musicUrl !== '')
        @if (!$isYoutubeMusic)
            <audio id="bgMusic" preload="auto" loop>
                <source src="{{ $musicUrl }}" type="audio/mpeg">
            </audio>
        @endif
        <div id="ytPlayerWrap" style="position:fixed; width:1px; height:1px; left:-9999px; top:-9999px;"></div>
        <button id="musicToggle" class="music-btn" aria-label="Toggle music">&#9835;</button>
        <div id="musicAlert" class="music-alert">
            <p>Jika backsound belum terdengar, YouTube mungkin dibatasi browser.</p>
            <a id="openMusicTab" class="btn" href="#" target="_blank" rel="noopener noreferrer" style="margin-top:0;">Buka Musik di Tab Baru</a>
        </div>
    @endif

    <section class="hero reveal is-visible">
        <div class="container hero-grid">
            <div class="hero-main card">
                <span class="pill" style="border-color:var(--line); color:var(--muted);">The Wedding Day</span>
                @if ($guest !== '')
                    <p class="guest">Kepada Yth: {{ $guest }}</p>
                @endif
                <h1>{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h1>
                <p>{{ $data['opening_line'] }}</p>
                <div class="date-tag">{{ $data['event_date_label'] }}</div>
                <div class="countdown" id="countdown"></div>
                <a class="btn primary" href="#acara" style="margin-top:.8rem;">Lihat Acara</a>
            </div>
            <aside class="hero-info card">
                <h3>Info Singkat</h3>
                <ul>
                    <li>Dress code: Formal / Pastel</li>
                    <li>Mohon hadir 30 menit sebelum acara dimulai</li>
                    <li>Konfirmasi hadir melalui form RSVP</li>
                </ul>
            </aside>
        </div>
    </section>

    <nav class="nav">
        <div class="container nav-inner">
            <a href="#mempelai">Mempelai</a>
            <a href="#acara">Acara</a>
            <a href="#galeri">Galeri</a>
            <a href="#rsvp">RSVP</a>
        </div>
    </nav>

    <main class="container">
        <section id="mempelai" class="reveal">
            <div class="title">
                <h2>Assalamu'alaikum Wr. Wb.</h2>
                <p>Dengan penuh syukur kami mengundang Anda untuk hadir pada momen pernikahan kami.</p>
            </div>
            <div class="grid-2">
                <article class="card person">
                    @if ($data['groom_photo'] !== '')
                        <img class="portrait" src="{{ $data['groom_photo'] }}" alt="Foto {{ $data['groom_name'] }}">
                    @endif
                    <h3>{{ $data['groom_name'] }}</h3>
                    <p>{{ $data['groom_detail'] }}</p>
                </article>
                <article class="card person">
                    @if ($data['bride_photo'] !== '')
                        <img class="portrait" src="{{ $data['bride_photo'] }}" alt="Foto {{ $data['bride_name'] }}">
                    @endif
                    <h3>{{ $data['bride_name'] }}</h3>
                    <p>{{ $data['bride_detail'] }}</p>
                </article>
            </div>
        </section>

        <section id="acara" class="reveal">
            <div class="title">
                <h2>Detail Acara</h2>
                <p>Kehadiran dan doa restu Anda merupakan kebahagiaan bagi kami.</p>
            </div>
            <div class="grid-2">
                <article class="card event">
                    <h3>Akad Nikah</h3>
                    <div class="meta">{{ $data['akad_date_time'] }}</div>
                    <div class="place">{{ $data['akad_place'] }}</div>
                    @if ($data['akad_maps'] !== '')
                        <a class="btn" href="{{ $data['akad_maps'] }}" target="_blank" rel="noopener noreferrer">Lihat Lokasi</a>
                    @endif
                </article>
                <article class="card event">
                    <h3>Resepsi</h3>
                    <div class="meta">{{ $data['resepsi_date_time'] }}</div>
                    <div class="place">{{ $data['resepsi_place'] }}</div>
                    @if ($data['resepsi_maps'] !== '')
                        <a class="btn" href="{{ $data['resepsi_maps'] }}" target="_blank" rel="noopener noreferrer">Lihat Lokasi</a>
                    @endif
                </article>
            </div>
        </section>

        <section id="galeri" class="reveal">
            <div class="title">
                <h2>Galeri Momen</h2>
                <p>Potret sederhana perjalanan kami.</p>
            </div>
            <div class="gallery">
                @forelse ($data['gallery_urls'] as $index => $url)
                    <div class="photo"><img src="{{ $url }}" alt="Galeri {{ $index + 1 }}"></div>
                @empty
                    <div class="photo">Foto 1</div>
                    <div class="photo">Foto 2</div>
                    <div class="photo">Foto 3</div>
                @endforelse
            </div>
        </section>

        <section id="rsvp" class="reveal">
            <div class="title">
                <h2>RSVP</h2>
                <p>Konfirmasi kehadiran Anda akan sangat membantu persiapan kami.</p>
            </div>
            <div class="card rsvp">
                <form>
                    <input type="text" placeholder="Nama Lengkap">
                    <select>
                        <option value="">Konfirmasi Kehadiran</option>
                        <option>Hadir</option>
                        <option>Tidak Hadir</option>
                    </select>
                    <textarea placeholder="Ucapan dan doa"></textarea>
                    <button type="button" class="btn primary">Kirim Ucapan</button>
                </form>
            </div>
        </section>

        <section class="closing reveal">
            <p>{{ $data['closing_line_1'] }}</p>
            <p>{{ $data['closing_line_2'] }}</p>
            <h3 style="margin-top:.5rem;font-family:'Playfair Display',serif;color:var(--accent);">{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h3>
        </section>
    </main>

    <script>
        (function () {
            const target = new Date('{{ $data['countdown_at'] }}').getTime();
            const root = document.getElementById('countdown');

            function render() {
                const now = new Date().getTime();
                const gap = target - now;

                if (gap <= 0) {
                    root.innerHTML = '<div class="time-box"><b>0</b><span>Hari</span></div><div class="time-box"><b>0</b><span>Jam</span></div><div class="time-box"><b>0</b><span>Menit</span></div><div class="time-box"><b>0</b><span>Detik</span></div>';
                    return;
                }

                const d = Math.floor(gap / (1000 * 60 * 60 * 24));
                const h = Math.floor((gap / (1000 * 60 * 60)) % 24);
                const m = Math.floor((gap / (1000 * 60)) % 60);
                const s = Math.floor((gap / 1000) % 60);

                root.innerHTML =
                    '<div class="time-box"><b>' + d + '</b><span>Hari</span></div>' +
                    '<div class="time-box"><b>' + h + '</b><span>Jam</span></div>' +
                    '<div class="time-box"><b>' + m + '</b><span>Menit</span></div>' +
                    '<div class="time-box"><b>' + s + '</b><span>Detik</span></div>';
            }

            render();
            setInterval(render, 1000);
        })();

        (function () {
            const nodes = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.15 });

            nodes.forEach((node) => observer.observe(node));
        })();

        (function () {
            const gate = document.getElementById('openGate');
            const openBtn = document.getElementById('openInvite');
            const music = document.getElementById('bgMusic');
            const toggle = document.getElementById('musicToggle');
            const musicAlert = document.getElementById('musicAlert');
            const openMusicTab = document.getElementById('openMusicTab');
            const musicUrl = @json($musicUrl);
            const isYoutubeMusic = @json($isYoutubeMusic);
            const ytWrap = document.getElementById('ytPlayerWrap');
            let ytIframe = null;
            let isPlaying = false;
            let fallbackTimer = null;

            function showMusicFallback() {
                if (!musicAlert || !isYoutubeMusic || musicUrl === '') {
                    return;
                }
                musicAlert.classList.add('show');
            }

            if (openMusicTab) {
                openMusicTab.href = musicUrl;
            }

            function extractYouTubeId(url) {
                if (!url) {
                    return '';
                }
                try {
                    const parsed = new URL(url);
                    const host = parsed.hostname.toLowerCase();
                    if (host.includes('youtu.be')) {
                        return parsed.pathname.replace('/', '').slice(0, 11);
                    }
                    if (host.includes('youtube.com')) {
                        const fromQuery = parsed.searchParams.get('v');
                        if (fromQuery) {
                            return fromQuery.slice(0, 11);
                        }
                        const parts = parsed.pathname.split('/').filter(Boolean);
                        if ((parts[0] === 'embed' || parts[0] === 'shorts' || parts[0] === 'live') && parts[1]) {
                            return parts[1].slice(0, 11);
                        }
                    }
                } catch (e) {
                    return '';
                }
                return '';
            }

            function buildYoutubeEmbedUrl(videoId, autoplay, muted) {
                const base = 'https://www.youtube.com/embed/' + videoId;
                const params = [
                    'autoplay=' + (autoplay ? '1' : '0'),
                    'mute=' + (muted ? '1' : '0'),
                    'controls=0',
                    'disablekb=1',
                    'fs=0',
                    'iv_load_policy=3',
                    'modestbranding=1',
                    'playsinline=1',
                    'rel=0',
                    'loop=1',
                    'playlist=' + videoId,
                    'enablejsapi=1',
                    'origin=' + encodeURIComponent(window.location.origin)
                ];
                return base + '?' + params.join('&');
            }

            function ensureYoutubeIframe(videoId, autoplay, muted) {
                if (!ytWrap || !videoId) {
                    return;
                }

                const src = buildYoutubeEmbedUrl(videoId, autoplay, muted);

                if (!ytIframe) {
                    ytIframe = document.createElement('iframe');
                    ytIframe.id = 'ytPlayerFrame';
                    ytIframe.width = '1';
                    ytIframe.height = '1';
                    ytIframe.setAttribute('frameborder', '0');
                    ytIframe.setAttribute('allow', 'autoplay; encrypted-media');
                    ytIframe.setAttribute('allowfullscreen', '1');
                    ytWrap.appendChild(ytIframe);
                }

                if (ytIframe.getAttribute('src') !== src) {
                    ytIframe.setAttribute('src', src);
                }
            }

            function postYoutubeCommand(command) {
                if (!ytIframe || !ytIframe.contentWindow) {
                    return;
                }
                ytIframe.contentWindow.postMessage(
                    JSON.stringify({ event: 'command', func: command, args: [] }),
                    '*'
                );
            }

            function playMusic() {
                if (isYoutubeMusic) {
                    const videoId = extractYouTubeId(musicUrl);
                    if (!videoId) {
                        isPlaying = false;
                        if (toggle) {
                            toggle.innerHTML = '&#9658;';
                        }
                        return;
                    }
                    ensureYoutubeIframe(videoId, true, true);
                    setTimeout(function () {
                        postYoutubeCommand('playVideo');
                        postYoutubeCommand('unMute');
                        if (ytIframe && ytIframe.contentWindow) {
                            ytIframe.contentWindow.postMessage(
                                JSON.stringify({ event: 'command', func: 'setVolume', args: [70] }),
                                '*'
                            );
                        }
                    }, 450);
                    isPlaying = true;
                    return;
                }

                if (music) {
                    music.play().then(function () {
                        isPlaying = true;
                    }).catch(function () {
                        isPlaying = false;
                    });
                    return;
                }

                isPlaying = false;
            }

            function pauseMusic() {
                if (isYoutubeMusic) {
                    const videoId = extractYouTubeId(musicUrl);
                    postYoutubeCommand('pauseVideo');
                    if (videoId) {
                        ensureYoutubeIframe(videoId, false, true);
                    }
                    isPlaying = false;
                    return;
                }

                if (music) {
                    music.pause();
                    isPlaying = false;
                }
            }

            if (!openBtn) {
                return;
            }

            openBtn.addEventListener('click', function () {
                document.body.classList.remove('is-locked');
                gate.classList.add('hidden');

                playMusic();

                if (toggle) {
                    toggle.classList.add('show');
                    toggle.innerHTML = '&#9835;';
                }

                if (isYoutubeMusic) {
                    if (fallbackTimer) {
                        clearTimeout(fallbackTimer);
                    }
                    fallbackTimer = setTimeout(showMusicFallback, 3000);
                }
            });

            if (toggle) {
                toggle.addEventListener('click', function () {
                    if (!isPlaying) {
                        playMusic();
                        toggle.innerHTML = '&#9835;';
                    } else {
                        pauseMusic();
                        toggle.innerHTML = '&#9658;';
                    }
                });
            }
        })();

        (function () {
            const el = document.getElementById('typedGuest');
            if (!el) {
                return;
            }

            const text = el.getAttribute('data-name') || '';
            let idx = 0;
            el.textContent = '';

            const timer = setInterval(function () {
                if (idx >= text.length) {
                    clearInterval(timer);
                    return;
                }
                el.textContent += text.charAt(idx);
                idx += 1;
            }, 45);
        })();
    </script>
</body>
</html>
