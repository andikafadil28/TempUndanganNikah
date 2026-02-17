<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Undangan Pernikahan') }} - Minimal</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:500,700|lora:400,500|manrope:400,600,700" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f5f2;
            --card: #ffffff;
            --ink: #2b2723;
            --muted: #6d6359;
            --line: #e6ded5;
            --gold: #af8450;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: "Manrope", sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.65;
            overflow-x: hidden;
        }

        body.is-locked { overflow: hidden; height: 100vh; }

        .container { width: min(940px, 92%); margin-inline: auto; }

        .gate {
            position: fixed;
            inset: 0;
            z-index: 70;
            display: grid;
            place-items: center;
            background: rgba(247,245,242,.95);
            transition: opacity .45s ease, visibility .45s ease;
            padding: 1rem;
        }

        .gate.hidden { opacity: 0; visibility: hidden; }

        .gate-box {
            width: min(520px, 100%);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            text-align: center;
            padding: 1.3rem;
            box-shadow: 0 14px 24px rgba(0,0,0,.06);
        }

        .gate h2 {
            font-family: "Playfair Display", serif;
            font-size: clamp(1.8rem, 5vw, 2.8rem);
            margin-bottom: .35rem;
        }

        .label {
            display: inline-block;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: .3rem .8rem;
            color: var(--muted);
            font-size: .82rem;
            margin-bottom: .7rem;
        }

        .hero {
            min-height: 85vh;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 3.3rem 0 2.8rem;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, #faf8f5, #f4f1ec);
        }

        .hero h1 {
            font-family: "Playfair Display", serif;
            font-size: clamp(2.2rem, 7vw, 4rem);
            line-height: 1.1;
            margin: .45rem 0;
        }

        .hero p { color: var(--muted); }

        .guest { font-weight: 700; color: var(--ink); margin-bottom: .4rem; }

        .date-tag {
            margin-top: .85rem;
            color: var(--gold);
            font-weight: 700;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            padding: .66rem 1rem;
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn.primary {
            background: #23201d;
            border-color: #23201d;
            color: #fff;
        }

        .countdown {
            margin-top: .8rem;
            display: flex;
            justify-content: center;
            gap: .5rem;
            flex-wrap: wrap;
        }

        .time-box {
            min-width: 70px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            padding: .45rem .3rem;
            text-align: center;
        }

        .time-box b { display: block; color: var(--gold); font-size: 1.15rem; }
        .time-box span { font-size: .76rem; color: var(--muted); }

        .nav {
            position: sticky;
            top: 0;
            z-index: 25;
            backdrop-filter: blur(8px);
            background: rgba(247,245,242,.86);
            border-bottom: 1px solid var(--line);
        }

        .nav ul {
            width: min(940px, 92%);
            margin: 0 auto;
            list-style: none;
            display: flex;
            justify-content: center;
            gap: .9rem;
            padding: .6rem 0;
            flex-wrap: wrap;
        }

        .nav a {
            text-decoration: none;
            color: var(--muted);
            border: 1px solid transparent;
            border-radius: 999px;
            padding: .32rem .74rem;
            font-size: .86rem;
        }

        .nav a:hover { color: var(--ink); background: #fff; border-color: var(--line); }

        section { padding: 2.3rem 0; }

        .title { text-align: center; margin-bottom: 1rem; }
        .title h2 { font-family: "Lora", serif; font-size: clamp(1.4rem, 3vw, 2rem); }
        .title p { color: var(--muted); }

        .grid-2 { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 1rem; }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1rem;
        }

        .person { text-align: center; }
        .portrait {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin: 0 auto .6rem;
            border: 4px solid #fff;
            box-shadow: 0 8px 16px rgba(0,0,0,.08);
        }

        .person h3 { font-family: "Playfair Display", serif; font-size: 1.25rem; margin-bottom: .2rem; }
        .person p { color: var(--muted); font-size: .92rem; }

        .event h3 { margin-bottom: .2rem; }
        .meta { color: var(--gold); font-weight: 700; }
        .place { color: var(--muted); font-size: .92rem; margin-top: .2rem; }

        .gallery { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: .72rem; }
        .photo { height: 210px; border-radius: 12px; overflow: hidden; border: 1px solid var(--line); background: #fff; }
        .photo img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .photo:hover img { transform: scale(1.04); }

        .rsvp form { display: grid; gap: .62rem; }
        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: .72rem .8rem;
            font: inherit;
            color: var(--ink);
            background: #fff;
        }

        textarea { min-height: 94px; resize: vertical; }

        .closing { text-align: center; color: var(--muted); padding-bottom: 3rem; }

        .reveal { opacity: 0; transform: translateY(16px); transition: .55s ease; }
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
            box-shadow: 0 10px 18px rgba(0,0,0,.12);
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
            box-shadow: 0 12px 20px rgba(0,0,0,.13);
            padding: 0.7rem 0.8rem;
            display: none;
        }

        .music-alert.show { display: block; }
        .music-alert p { font-size: 0.84rem; color: var(--muted); margin-bottom: 0.5rem; line-height: 1.45; }

        @media (max-width: 860px) {
            .grid-2 { grid-template-columns: 1fr; }
            .gallery { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 560px) {
            .gallery { grid-template-columns: 1fr; }
            .portrait { width: 130px; height: 130px; }
        }
    </style>
</head>
<body class="is-locked">
    <div class="gate" id="openGate">
        <div class="gate-box">
            <span class="label">Minimal Wedding Invitation</span>
            @if ($guest !== '')
                <p class="guest">Kepada Yth: <span id="typedGuest" data-name="{{ $guest }}"></span></p>
            @endif
            <h2 style="font-family:'Playfair Display',serif; font-size:clamp(1.7rem,5vw,2.6rem); margin-bottom:.35rem;">{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h2>
            <p style="color:var(--muted);">{{ $data['event_date_label'] }}</p>
            <button id="openInvite" class="btn primary" style="margin-top:.7rem;">Buka Undangan</button>
        </div>
    </div>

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
        <div class="container">
            <span class="label">The Wedding Day</span>
            @if ($guest !== '')
                <p class="guest">Kepada Yth: {{ $guest }}</p>
            @endif
            <h1>{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h1>
            <p>{{ $data['opening_line'] }}</p>
            <div class="date-tag">{{ $data['event_date_label'] }}</div>
            <div class="countdown" id="countdown"></div>
            <a href="#acara" class="btn primary" style="margin-top:.75rem;">Lihat Detail Acara</a>
        </div>
    </section>

    <nav class="nav">
        <ul>
            <li><a href="#mempelai">Mempelai</a></li>
            <li><a href="#acara">Acara</a></li>
            <li><a href="#galeri">Galeri</a></li>
            <li><a href="#rsvp">RSVP</a></li>
        </ul>
    </nav>

    <main class="container">
        <section id="mempelai" class="reveal">
            <div class="title">
                <h2>Assalamu'alaikum Wr. Wb.</h2>
                <p>Tanpa mengurangi rasa hormat, kami bermaksud mengundang Anda dalam acara pernikahan kami.</p>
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
                <h2>Galeri</h2>
                <p>Momen yang kami abadikan sebelum hari bahagia.</p>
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
                <h2>Konfirmasi Kehadiran</h2>
                <p>Silakan isi form berikut untuk membantu persiapan kami.</p>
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
            <h3 style="margin-top:.5rem;font-family:'Playfair Display',serif;color:var(--gold);">{{ $data['groom_name'] }} &amp; {{ $data['bride_name'] }}</h3>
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
