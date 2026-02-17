<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Undangan Pernikahan') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:500,700|nunito:400,600,700" rel="stylesheet">
    <style>
        :root {
            --bg: #fff8f3;
            --paper: #fffdfb;
            --ink: #362723;
            --soft: #7f6a62;
            --line: #f0ddd2;
            --accent: #b85c4e;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: "Nunito", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 0% 0%, #ffe9df 0, transparent 30%),
                radial-gradient(circle at 100% 10%, #ffe6d8 0, transparent 28%),
                var(--bg);
            line-height: 1.7;
            overflow-x: hidden;
        }

        body.is-locked {
            overflow: hidden;
            height: 100vh;
        }

        .container { width: min(980px, 92%); margin-inline: auto; }

        .gate {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 1.5rem;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 230, 215, 0.9) 0, transparent 35%),
                radial-gradient(circle at 90% 10%, rgba(255, 220, 200, 0.8) 0, transparent 35%),
                rgba(255, 248, 243, 0.96);
            transition: opacity 0.55s ease, visibility 0.55s ease;
        }

        .gate.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .gate-box {
            width: min(520px, 100%);
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.4rem;
            box-shadow: 0 18px 32px rgba(184, 92, 78, 0.12);
        }

        .gate h2 {
            font-family: "Playfair Display", serif;
            font-size: clamp(1.7rem, 5vw, 2.6rem);
            margin-bottom: 0.4rem;
        }

        .gate p { color: var(--soft); }

        .blossom {
            position: fixed;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(184, 92, 78, 0.18);
            z-index: 1;
            pointer-events: none;
            animation: drift 9s linear infinite;
        }

        .blossom.b2 { left: 18%; animation-delay: -3s; }
        .blossom.b3 { left: 38%; animation-delay: -6s; }
        .blossom.b4 { left: 72%; animation-delay: -1s; }
        .blossom.b5 { left: 88%; animation-delay: -5s; }

        @keyframes drift {
            0% { top: -30px; transform: translateX(0) rotate(0deg); opacity: 0; }
            15% { opacity: 1; }
            50% { transform: translateX(26px) rotate(150deg); }
            100% { top: 105vh; transform: translateX(-14px) rotate(320deg); opacity: 0; }
        }

        .cover {
            position: relative;
            z-index: 2;
            min-height: 95vh;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 4rem 0 3rem;
            background: linear-gradient(165deg, rgba(255,255,255,0.7), rgba(255,246,239,0.8));
            border-bottom: 1px solid var(--line);
        }

        .badge {
            display: inline-block;
            border: 1px solid var(--line);
            background: rgba(255,255,255,0.9);
            color: var(--soft);
            border-radius: 999px;
            padding: 0.35rem 0.9rem;
            font-size: 0.88rem;
            margin-bottom: 1.1rem;
        }

        h1, h2, h3, .script {
            font-family: "Playfair Display", serif;
            letter-spacing: 0.3px;
        }

        .cover h1 { font-size: clamp(2rem, 6vw, 4.2rem); line-height: 1.15; margin-bottom: 0.5rem; }
        .cover p { color: var(--soft); }
        .date { margin-top: 1.1rem; font-weight: 700; color: var(--accent); }

        .guest {
            margin-bottom: 0.65rem;
            font-weight: 700;
            color: var(--ink);
        }

        .nav {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(10px);
            background: rgba(255, 248, 243, 0.82);
            border-bottom: 1px solid var(--line);
        }

        .nav-wrap {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 0.8rem 0;
        }

        .nav a {
            text-decoration: none;
            color: var(--soft);
            font-size: 0.92rem;
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            transition: 0.2s;
        }

        .nav a:hover { border-color: var(--line); color: var(--ink); background: #fff; }

        section { position: relative; z-index: 2; padding: 3rem 0; }

        .title { text-align: center; margin-bottom: 1.4rem; }
        .title h2 { font-size: clamp(1.5rem, 3vw, 2.3rem); }
        .title p { color: var(--soft); }

        .card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1.2rem;
            box-shadow: 0 14px 25px rgba(184, 92, 78, 0.08);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 32px rgba(184, 92, 78, 0.14);
        }

        .couple {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .person { text-align: center; }

        .portrait {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 10px 20px rgba(184, 92, 78, 0.18);
            margin: 0 auto 0.75rem;
        }

        .person h3 { font-size: 1.45rem; color: var(--accent); margin-bottom: 0.4rem; }
        .person p { color: var(--soft); font-size: 0.96rem; }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .event-card h3 { margin-bottom: 0.3rem; font-size: 1.2rem; }
        .event-card .meta { color: var(--accent); font-weight: 700; }
        .event-card .place { color: var(--soft); font-size: 0.95rem; margin-top: 0.3rem; }

        .btn {
            display: inline-block;
            text-decoration: none;
            border-radius: 999px;
            padding: 0.65rem 1rem;
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 0.8rem;
            border: 1px solid var(--line);
            color: var(--ink);
            background: #fff;
            transition: transform 0.2s ease;
            cursor: pointer;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn.primary {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .btn.primary:hover { background: #a54e42; }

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
            box-shadow: 0 10px 18px rgba(184, 92, 78, 0.18);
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
            box-shadow: 0 12px 20px rgba(184, 92, 78, 0.15);
            padding: 0.7rem 0.8rem;
            display: none;
        }

        .music-alert.show { display: block; }

        .music-alert p {
            font-size: 0.84rem;
            color: var(--soft);
            margin-bottom: 0.5rem;
            line-height: 1.45;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.8rem;
        }

        .photo {
            height: 220px;
            border-radius: 14px;
            border: 1px solid var(--line);
            display: grid;
            place-items: center;
            color: #9a7568;
            font-weight: 700;
            overflow: hidden;
            background: #fff;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .photo:hover img { transform: scale(1.05); }

        .rsvp form { display: grid; gap: 0.7rem; }

        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 0.75rem 0.85rem;
            font: inherit;
            background: #fff;
            color: var(--ink);
        }

        textarea { min-height: 96px; resize: vertical; }

        .closing {
            text-align: center;
            color: var(--soft);
            padding-bottom: 4rem;
        }

        .countdown {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .time-box {
            min-width: 68px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0.55rem 0.35rem;
            animation: pulse 2.2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        .time-box b { display: block; color: var(--accent); font-size: 1.2rem; line-height: 1.2; }
        .time-box span { font-size: 0.78rem; color: var(--soft); }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 860px) {
            .couple, .event-grid { grid-template-columns: 1fr; }
            .gallery { grid-template-columns: 1fr 1fr; }
            .portrait { width: 145px; height: 145px; }
        }

        @media (max-width: 560px) {
            .gallery { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="is-locked">
    <div class="gate" id="openGate">
        <div class="gate-box">
            <span class="badge">Undangan Pernikahan</span>
            @if ($guest !== '')
                <p class="guest">Kepada Yth: <span id="typedGuest" data-name="{{ $guest }}"></span></p>
            @endif
            <h2>{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h2>
            <p>{{ $data['event_date_label'] }}</p>
            <button id="openInvite" class="btn primary">Buka Undangan</button>
        </div>
    </div>

    <div class="blossom"></div>
    <div class="blossom b2"></div>
    <div class="blossom b3"></div>
    <div class="blossom b4"></div>
    <div class="blossom b5"></div>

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

    <section class="cover reveal is-visible">
        <div class="container">
            <span class="badge">The Wedding Invitation</span>
            @if ($guest !== '')
                <p class="guest">Kepada Yth: {{ $guest }}</p>
            @endif
            <p>Dengan memohon rahmat dan ridho Allah SWT</p>
            <h1>{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h1>
            <p>{{ $data['opening_line'] }}</p>
            <div class="date">{{ $data['event_date_label'] }}</div>
            <div class="countdown" id="countdown"></div>
            <a href="#acara" class="btn primary">Lihat Detail Acara</a>
        </div>
    </section>

    <nav class="nav">
        <div class="container nav-wrap">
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
                <p>Tanpa mengurangi rasa hormat, kami bermaksud mengundang Anda dalam acara pernikahan kami.</p>
            </div>
            <div class="couple">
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
            <div class="event-grid">
                <article class="card event-card">
                    <h3>Akad Nikah</h3>
                    <div class="meta">{{ $data['akad_date_time'] }}</div>
                    <div class="place">{{ $data['akad_place'] }}</div>
                    @if ($data['akad_maps'] !== '')
                        <a class="btn" href="{{ $data['akad_maps'] }}" target="_blank" rel="noopener noreferrer">Lihat Lokasi</a>
                    @endif
                </article>
                <article class="card event-card">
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
                <h2>Galeri Prewedding</h2>
                <p>Beberapa momen sederhana yang bermakna bagi kami.</p>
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

        <section id="rsvp" class="rsvp reveal">
            <div class="title">
                <h2>Konfirmasi Kehadiran</h2>
                <p>Silakan isi form berikut untuk membantu persiapan kami.</p>
            </div>
            <div class="card">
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
            <h3 class="script" style="margin-top:0.6rem; color: var(--accent);">{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h3>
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
