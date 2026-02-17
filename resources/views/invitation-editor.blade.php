<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editor Undangan</title>
    <style>
        :root {
            --bg: #f7f9fc;
            --card: #ffffff;
            --ink: #1d2939;
            --muted: #667085;
            --line: #d0d5dd;
            --brand: #175cd3;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            padding: 2rem 0 4rem;
        }

        .container {
            width: min(920px, 92%);
            margin-inline: auto;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        h1 {
            margin-bottom: 0.5rem;
            font-size: 1.45rem;
        }

        p {
            color: var(--muted);
            margin-bottom: 1rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.8rem;
        }

        label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 700;
            font-size: 0.9rem;
        }

        input, textarea, select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 0.65rem 0.75rem;
            font: inherit;
        }

        textarea { min-height: 110px; resize: vertical; }

        .span-2 { grid-column: span 2; }

        .actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-top: 0.8rem;
        }

        .btn {
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 0.55rem 0.95rem;
            font-size: 0.9rem;
            text-decoration: none;
            background: #fff;
            color: var(--ink);
            cursor: pointer;
        }

        .btn.primary {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            font-weight: 700;
        }

        .ok {
            background: #ecfdf3;
            color: #027a48;
            border: 1px solid #abefc6;
            border-radius: 8px;
            padding: 0.7rem 0.8rem;
            margin-bottom: 0.8rem;
        }

        .errors {
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
            border-radius: 8px;
            padding: 0.7rem 0.8rem;
            margin-bottom: 0.8rem;
        }

        .errors ul { margin-left: 1rem; }

        @media (max-width: 760px) {
            .grid { grid-template-columns: 1fr; }
            .span-2 { grid-column: span 1; }
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="card">
            <h1>Form Isi Data Undangan</h1>
            <p>Semua perubahan di form ini akan langsung tampil di halaman undangan utama.</p>
            <p>
                Link undangan: <a href="{{ route('invitation.show') }}" target="_blank">{{ route('invitation.show') }}</a><br>
                Contoh nama tamu: <a href="{{ route('invitation.show', ['to' => 'Bapak+Andi']) }}" target="_blank">{{ route('invitation.show', ['to' => 'Bapak+Andi']) }}</a>
            </p>
        </div>

        @if (session('status'))
            <div class="ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('invitation.editor.update', ['token' => $token]) }}" class="card" enctype="multipart/form-data">
            @csrf
            <div class="grid">
                <div>
                    <label>Nama Mempelai Pria</label>
                    <input type="text" name="groom_name" value="{{ old('groom_name', $data['groom_name']) }}" required>
                </div>
                <div>
                    <label>Nama Mempelai Wanita</label>
                    <input type="text" name="bride_name" value="{{ old('bride_name', $data['bride_name']) }}" required>
                </div>
                <div>
                    <label>Foto Mempelai Pria (URL atau /foto/...)</label>
                    <input type="text" name="groom_photo" value="{{ old('groom_photo', $data['groom_photo']) }}" placeholder="https://.../groom.jpg atau /foto/mempelai/namafile.jpg">
                </div>
                <div>
                    <label>Foto Mempelai Wanita (URL atau /foto/...)</label>
                    <input type="text" name="bride_photo" value="{{ old('bride_photo', $data['bride_photo']) }}" placeholder="https://.../bride.jpg atau /foto/mempelai/namafile.jpg">
                </div>
                <div>
                    <label>Pilih Foto Lokal Pria (/foto/mempelai)</label>
                    <select name="groom_photo_local_choice">
                        <option value="">Tidak pilih</option>
                        @foreach ($localCouplePhotos as $file)
                            <option value="{{ $file }}" {{ old('groom_photo_local_choice') === $file ? 'selected' : '' }}>{{ $file }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Pilih Foto Lokal Wanita (/foto/mempelai)</label>
                    <select name="bride_photo_local_choice">
                        <option value="">Tidak pilih</option>
                        @foreach ($localCouplePhotos as $file)
                            <option value="{{ $file }}" {{ old('bride_photo_local_choice') === $file ? 'selected' : '' }}>{{ $file }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Upload Foto Pria Baru</label>
                    <input type="file" name="groom_photo_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>
                <div>
                    <label>Upload Foto Wanita Baru</label>
                    <input type="file" name="bride_photo_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>
                <div class="span-2">
                    <label>Kelola Foto Folder /foto/mempelai</label>
                    @if (count($localCouplePhotos) === 0)
                        <p style="font-size:0.88rem;color:#667085;">Belum ada foto di folder <code>public/foto/mempelai</code>.</p>
                    @else
                        <div style="display:grid;gap:0.45rem;">
                            @foreach ($localCouplePhotos as $file)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.6rem;border:1px solid #d0d5dd;border-radius:8px;padding:0.45rem 0.6rem;background:#fff;">
                                    <span style="font-size:0.88rem;word-break:break-all;">{{ $file }}</span>
                                    <form method="POST" action="{{ route('invitation.editor.photo.delete', ['token' => $token]) }}" onsubmit="return confirm('Hapus foto ini dari folder /foto/mempelai?');" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="folder" value="mempelai">
                                        <input type="hidden" name="filename" value="{{ $file }}">
                                        <button type="submit" class="btn" style="margin-top:0;padding:0.38rem 0.7rem;">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="span-2">
                    <label>Kalimat Pembuka</label>
                    <input type="text" name="opening_line" value="{{ old('opening_line', $data['opening_line']) }}" required>
                </div>
                <div class="span-2">
                    <label>URL Backsound (mp3 atau YouTube)</label>
                    <input id="musicUrlInput" type="text" name="music_url" value="{{ old('music_url', $data['music_url']) }}" placeholder="https://.../music.mp3, https://youtu.be/..., atau /musik/lagu.mp3">
                    <p style="margin-top:0.35rem;font-size:0.82rem;color:#667085;">
                        Format valid: URL MP3 langsung, URL YouTube (youtube.com / youtu.be), atau file lokal seperti <code>/musik/lagu.mp3</code>.
                    </p>
                </div>
                <div class="span-2">
                    <label>Pilih Lagu dari Folder /musik</label>
                    <select id="musicLocalChoice" name="music_local_choice">
                        <option value="">Tidak pilih (pakai URL di atas)</option>
                        @foreach ($localMusicFiles as $file)
                            <option value="{{ $file }}" {{ old('music_local_choice') === $file ? 'selected' : '' }}>{{ $file }}</option>
                        @endforeach
                    </select>
                    <p style="margin-top:0.35rem;font-size:0.82rem;color:#667085;">
                        Jika dipilih, URL musik akan otomatis jadi <code>/musik/nama-file.mp3</code>.
                    </p>
                </div>
                <div class="span-2">
                    <label>Kelola Lagu di Folder /musik</label>
                    @if (count($localMusicFiles) === 0)
                        <p style="font-size:0.88rem;color:#667085;">Belum ada file MP3 di folder <code>public/musik</code>.</p>
                    @else
                        <div style="display:grid;gap:0.45rem;">
                            @foreach ($localMusicFiles as $file)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.6rem;border:1px solid #d0d5dd;border-radius:8px;padding:0.45rem 0.6rem;background:#fff;">
                                    <span style="font-size:0.88rem;word-break:break-all;">{{ $file }}</span>
                                    <div style="display:flex;gap:0.4rem;align-items:center;">
                                        <button
                                            type="button"
                                            class="btn preview-btn"
                                            data-preview-url="{{ '/musik/' . $file }}"
                                            style="margin-top:0;padding:0.38rem 0.7rem;"
                                        >
                                            Preview 10s
                                        </button>
                                        <form method="POST" action="{{ route('invitation.editor.music.delete', ['token' => $token]) }}" onsubmit="return confirm('Hapus lagu ini dari folder /musik?');" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="filename" value="{{ $file }}">
                                            <button type="submit" class="btn" style="margin-top:0;padding:0.38rem 0.7rem;">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="span-2">
                    <label>Upload Lagu MP3 Baru</label>
                    <input type="file" name="music_file" accept=".mp3,audio/mpeg">
                    <p style="margin-top:0.35rem;font-size:0.82rem;color:#667085;">
                        Upload file MP3 di sini akan disimpan ke folder <code>public/musik</code> dan otomatis jadi backsound aktif.
                    </p>
                </div>
                <div class="span-2">
                    <label>Preset Lagu Nikahan</label>
                    <select id="musicPreset">
                        <option value="">Pilih preset (opsional)</option>
                        <option value="__no_music__">Tanpa musik</option>
                        <option value="/musik/lagu-nikahan.mp3">File Lokal (/musik/lagu-nikahan.mp3)</option>
                        <option value="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3">Romantic Soft Piano</option>
                        <option value="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3">Acoustic Love Vibe</option>
                        <option value="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3">Calm Instrumental</option>
                    </select>
                </div>
                <div>
                    <label>Label Tanggal Acara (contoh: Minggu, 12 Juli 2026)</label>
                    <input type="text" name="event_date_label" value="{{ old('event_date_label', $data['event_date_label']) }}" required>
                </div>
                <div>
                    <label>Waktu Countdown</label>
                    <input type="datetime-local" name="countdown_at" value="{{ old('countdown_at', date('Y-m-d\TH:i', strtotime($data['countdown_at']))) }}" required>
                </div>
                <div>
                    <label>Detail Mempelai Pria</label>
                    <input type="text" name="groom_detail" value="{{ old('groom_detail', $data['groom_detail']) }}" required>
                </div>
                <div>
                    <label>Detail Mempelai Wanita</label>
                    <input type="text" name="bride_detail" value="{{ old('bride_detail', $data['bride_detail']) }}" required>
                </div>
                <div>
                    <label>Akad: Tanggal dan Jam</label>
                    <input type="text" name="akad_date_time" value="{{ old('akad_date_time', $data['akad_date_time']) }}" required>
                </div>
                <div>
                    <label>Resepsi: Tanggal dan Jam</label>
                    <input type="text" name="resepsi_date_time" value="{{ old('resepsi_date_time', $data['resepsi_date_time']) }}" required>
                </div>
                <div>
                    <label>Lokasi Akad</label>
                    <input type="text" name="akad_place" value="{{ old('akad_place', $data['akad_place']) }}" required>
                </div>
                <div>
                    <label>Lokasi Resepsi</label>
                    <input type="text" name="resepsi_place" value="{{ old('resepsi_place', $data['resepsi_place']) }}" required>
                </div>
                <div>
                    <label>Link Maps Akad</label>
                    <input type="url" name="akad_maps" value="{{ old('akad_maps', $data['akad_maps']) }}" placeholder="https://maps.app.goo.gl/...">
                </div>
                <div>
                    <label>Link Maps Resepsi</label>
                    <input type="url" name="resepsi_maps" value="{{ old('resepsi_maps', $data['resepsi_maps']) }}" placeholder="https://maps.app.goo.gl/...">
                </div>
                <div class="span-2">
                    <label>URL Foto Galeri (satu URL per baris)</label>
                    <textarea name="gallery_urls" placeholder="https://.../foto1.jpg&#10;https://.../foto2.jpg">{{ old('gallery_urls', implode("\n", $data['gallery_urls'])) }}</textarea>
                </div>
                <div class="span-2">
                    <label>Pilih Foto Lokal Galeri (/foto/galeri)</label>
                    <select name="gallery_local_choices[]" multiple size="6">
                        @php
                            $defaultLocalGallery = [];
                            foreach (($data['gallery_urls'] ?? []) as $url) {
                                $u = (string) $url;
                                if (str_starts_with($u, '/foto/galeri/')) {
                                    $defaultLocalGallery[] = basename($u);
                                }
                            }
                            $selectedGalleryLocal = old('gallery_local_choices', $defaultLocalGallery);
                            $selectedGalleryLocal = is_array($selectedGalleryLocal) ? $selectedGalleryLocal : [];
                        @endphp
                        @foreach ($localGalleryPhotos as $file)
                            <option value="{{ $file }}" {{ in_array($file, $selectedGalleryLocal, true) ? 'selected' : '' }}>{{ $file }}</option>
                        @endforeach
                    </select>
                    <p style="margin-top:0.35rem;font-size:0.82rem;color:#667085;">
                        Tips: tahan Ctrl (atau Cmd di Mac) untuk pilih beberapa foto sekaligus.
                    </p>
                </div>
                <div class="span-2">
                    <label>Upload Foto Galeri Baru (multi-file)</label>
                    <input type="file" name="gallery_files[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>
                <div class="span-2">
                    <label>Kelola Foto Folder /foto/galeri</label>
                    @if (count($localGalleryPhotos) === 0)
                        <p style="font-size:0.88rem;color:#667085;">Belum ada foto di folder <code>public/foto/galeri</code>.</p>
                    @else
                        <div style="display:grid;gap:0.45rem;">
                            @foreach ($localGalleryPhotos as $file)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.6rem;border:1px solid #d0d5dd;border-radius:8px;padding:0.45rem 0.6rem;background:#fff;">
                                    <span style="font-size:0.88rem;word-break:break-all;">{{ $file }}</span>
                                    <form method="POST" action="{{ route('invitation.editor.photo.delete', ['token' => $token]) }}" onsubmit="return confirm('Hapus foto ini dari folder /foto/galeri?');" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="folder" value="galeri">
                                        <input type="hidden" name="filename" value="{{ $file }}">
                                        <button type="submit" class="btn" style="margin-top:0;padding:0.38rem 0.7rem;">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="span-2">
                    <label>Kalimat Penutup 1</label>
                    <input type="text" name="closing_line_1" value="{{ old('closing_line_1', $data['closing_line_1']) }}" required>
                </div>
                <div class="span-2">
                    <label>Kalimat Penutup 2</label>
                    <input type="text" name="closing_line_2" value="{{ old('closing_line_2', $data['closing_line_2']) }}" required>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn primary">Simpan Perubahan</button>
                <a class="btn" href="{{ route('invitation.show') }}" target="_blank">Preview Undangan</a>
            </div>
        </form>
    </main>
    <script>
        (function () {
            const preset = document.getElementById('musicPreset');
            const input = document.getElementById('musicUrlInput');
            const localSelect = document.getElementById('musicLocalChoice');
            if (!preset || !input) {
                return;
            }

            const current = (input.value || '').trim();
            const options = Array.from(preset.options).map((opt) => opt.value);
            if (current === '') {
                preset.value = '__no_music__';
            } else if (options.includes(current)) {
                preset.value = current;
            }

            preset.addEventListener('change', function () {
                if (preset.value === '__no_music__') {
                    input.value = '';
                } else if (preset.value !== '') {
                    input.value = preset.value;
                }
            });

            if (localSelect) {
                const current = (input.value || '').trim();
                if (current.startsWith('/musik/')) {
                    const currentFile = current.replace('/musik/', '');
                    const options = Array.from(localSelect.options).map((opt) => opt.value);
                    if (options.includes(currentFile)) {
                        localSelect.value = currentFile;
                    }
                }

                localSelect.addEventListener('change', function () {
                    if (localSelect.value !== '') {
                        input.value = '/musik/' + localSelect.value;
                    }
                });
            }
        })();

        (function () {
            const buttons = document.querySelectorAll('.preview-btn');
            if (!buttons.length) {
                return;
            }

            const player = new Audio();
            let stopTimer = null;
            let activeButton = null;

            function resetButton(button) {
                if (!button) {
                    return;
                }
                button.textContent = 'Preview 10s';
            }

            buttons.forEach((button) => {
                button.addEventListener('click', function () {
                    const url = button.getAttribute('data-preview-url');
                    if (!url) {
                        return;
                    }

                    if (stopTimer) {
                        clearTimeout(stopTimer);
                        stopTimer = null;
                    }

                    if (activeButton && activeButton !== button) {
                        resetButton(activeButton);
                    }

                    if (activeButton === button && !player.paused) {
                        player.pause();
                        player.currentTime = 0;
                        resetButton(button);
                        activeButton = null;
                        return;
                    }

                    player.src = url;
                    player.currentTime = 0;
                    player.play().then(function () {
                        button.textContent = 'Stop';
                        activeButton = button;

                        stopTimer = setTimeout(function () {
                            player.pause();
                            player.currentTime = 0;
                            resetButton(button);
                            activeButton = null;
                            stopTimer = null;
                        }, 10000);
                    }).catch(function () {
                        resetButton(button);
                        activeButton = null;
                    });
                });
            });
        })();
    </script>
</body>
</html>
