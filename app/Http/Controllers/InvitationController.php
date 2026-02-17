<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class InvitationController extends Controller
{
    public function show(Request $request)
    {
        return $this->showCore($request, null);
    }

    public function showByTemplate(Request $request, string $template)
    {
        return $this->showCore($request, $template);
    }

    public function edit(string $token)
    {
        return $this->editCore($token, null);
    }

    public function editByTemplate(string $template, string $token)
    {
        return $this->editCore($token, $template);
    }

    public function update(Request $request, string $token)
    {
        return $this->updateCore($request, $token, null);
    }

    public function updateByTemplate(Request $request, string $template, string $token)
    {
        return $this->updateCore($request, $token, $template);
    }

    public function deleteMusic(Request $request, string $token)
    {
        return $this->deleteMusicCore($request, $token, null);
    }

    public function deleteMusicByTemplate(Request $request, string $template, string $token)
    {
        return $this->deleteMusicCore($request, $token, $template);
    }

    public function deletePhoto(Request $request, string $token)
    {
        return $this->deletePhotoCore($request, $token, null);
    }

    public function deletePhotoByTemplate(Request $request, string $template, string $token)
    {
        return $this->deletePhotoCore($request, $token, $template);
    }

    private function showCore(Request $request, ?string $template)
    {
        $templateKey = $this->resolveTemplateKey($template);

        return view($this->templateConfig($templateKey)['public_view'], [
            'data' => $this->loadData($templateKey),
            'guest' => trim((string) $request->query('to', '')),
            'templateKey' => $templateKey,
        ]);
    }

    private function editCore(string $token, ?string $template)
    {
        $templateKey = $this->resolveTemplateKey($template);
        $this->assertToken($token);

        return view($this->templateConfig($templateKey)['editor_view'], [
            'data' => $this->loadData($templateKey),
            'token' => $token,
            'templateKey' => $templateKey,
            'isDefaultTemplate' => $this->isDefaultTemplate($templateKey),
            'templateList' => $this->templateList(),
            'previewUrl' => $this->previewUrl($templateKey),
            'editorUpdateUrl' => $this->editorUpdateUrl($token, $templateKey),
            'musicDeleteUrl' => $this->musicDeleteUrl($token, $templateKey),
            'photoDeleteUrl' => $this->photoDeleteUrl($token, $templateKey),
            'localMusicFiles' => $this->listLocalMusicFiles(),
            'localCouplePhotos' => $this->listLocalImageFiles(public_path('foto' . DIRECTORY_SEPARATOR . 'mempelai')),
            'localGalleryPhotos' => $this->listLocalImageFiles(public_path('foto' . DIRECTORY_SEPARATOR . 'galeri')),
        ]);
    }

    private function updateCore(Request $request, string $token, ?string $template)
    {
        $templateKey = $this->resolveTemplateKey($template);
        $this->assertToken($token);

        $validated = $request->validate([
            'groom_name' => 'required|string|max:100',
            'bride_name' => 'required|string|max:100',
            'groom_photo' => 'nullable|string|max:255',
            'bride_photo' => 'nullable|string|max:255',
            'groom_photo_local_choice' => 'nullable|string|max:255',
            'bride_photo_local_choice' => 'nullable|string|max:255',
            'groom_photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bride_photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'opening_line' => 'required|string|max:255',
            'music_url' => 'nullable|string|max:255',
            'music_local_choice' => 'nullable|string|max:255',
            'music_file' => 'nullable|file|mimetypes:audio/mpeg,audio/mp3|max:30720',
            'event_date_label' => 'required|string|max:120',
            'countdown_at' => 'required|date',
            'groom_detail' => 'required|string|max:255',
            'bride_detail' => 'required|string|max:255',
            'akad_date_time' => 'required|string|max:140',
            'akad_place' => 'required|string|max:255',
            'akad_maps' => 'nullable|url|max:255',
            'resepsi_date_time' => 'required|string|max:140',
            'resepsi_place' => 'required|string|max:255',
            'resepsi_maps' => 'nullable|url|max:255',
            'gallery_urls' => 'nullable|string',
            'gallery_local_choices' => 'nullable|array',
            'gallery_local_choices.*' => 'string|max:255',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'closing_line_1' => 'required|string|max:255',
            'closing_line_2' => 'required|string|max:255',
        ]);

        $groomPhoto = trim((string) ($validated['groom_photo'] ?? ''));
        $bridePhoto = trim((string) ($validated['bride_photo'] ?? ''));

        $groomPhoto = $this->resolveSinglePhoto(
            $request,
            'groom_photo_file',
            trim((string) ($validated['groom_photo_local_choice'] ?? '')),
            $groomPhoto,
            'mempelai'
        );
        $bridePhoto = $this->resolveSinglePhoto(
            $request,
            'bride_photo_file',
            trim((string) ($validated['bride_photo_local_choice'] ?? '')),
            $bridePhoto,
            'mempelai'
        );

        if ($groomPhoto !== '' && !$this->isValidImageReference($groomPhoto)) {
            throw ValidationException::withMessages([
                'groom_photo' => 'Foto mempelai pria harus URL gambar valid atau path lokal /foto/....',
            ]);
        }
        if ($bridePhoto !== '' && !$this->isValidImageReference($bridePhoto)) {
            throw ValidationException::withMessages([
                'bride_photo' => 'Foto mempelai wanita harus URL gambar valid atau path lokal /foto/....',
            ]);
        }

        $musicUrl = trim((string) ($validated['music_url'] ?? ''));
        $localChoice = trim((string) ($validated['music_local_choice'] ?? ''));

        if ($request->hasFile('music_file')) {
            $uploaded = $request->file('music_file');
            $baseName = pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME);
            $baseName = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $baseName);
            $baseName = trim((string) $baseName, '-');
            if ($baseName === '') {
                $baseName = 'backsound';
            }

            $filename = date('YmdHis') . '-' . $baseName . '.mp3';
            $musicDir = public_path('musik');
            if (!File::isDirectory($musicDir)) {
                File::makeDirectory($musicDir, 0755, true);
            }
            $uploaded->move($musicDir, $filename);
            $musicUrl = '/musik/' . $filename;
        } elseif ($localChoice !== '') {
            $selected = basename($localChoice);
            $selectedPath = public_path('musik' . DIRECTORY_SEPARATOR . $selected);
            if (str_ends_with(strtolower($selected), '.mp3') && File::exists($selectedPath)) {
                $musicUrl = '/musik/' . $selected;
            }
        }

        if ($musicUrl !== '' && !$this->isValidMusicUrl($musicUrl)) {
            throw ValidationException::withMessages([
                'music_url' => 'Musik harus berupa URL MP3, URL YouTube valid, atau file lokal /musik/*.mp3.',
            ]);
        }

        $galleryUrls = preg_split('/\r\n|\r|\n/', (string) $validated['gallery_urls']);
        $galleryUrls = array_values(array_filter(array_map('trim', $galleryUrls)));

        $galleryLocalChoices = $validated['gallery_local_choices'] ?? [];
        if (is_array($galleryLocalChoices)) {
            foreach ($galleryLocalChoices as $fileChoice) {
                $fileName = basename((string) $fileChoice);
                if ($fileName === '') {
                    continue;
                }
                $path = public_path('foto' . DIRECTORY_SEPARATOR . 'galeri' . DIRECTORY_SEPARATOR . $fileName);
                if (File::exists($path) && $this->isImageFilename($fileName)) {
                    $galleryUrls[] = '/foto/galeri/' . $fileName;
                }
            }
        }

        if ($request->hasFile('gallery_files')) {
            foreach ((array) $request->file('gallery_files') as $uploadedImage) {
                if ($uploadedImage) {
                    $galleryUrls[] = $this->storeImageFile($uploadedImage, 'galeri');
                }
            }
        }

        $galleryUrls = array_values(array_unique($galleryUrls));
        foreach ($galleryUrls as $idx => $photoRef) {
            if (!$this->isValidImageReference($photoRef)) {
                throw ValidationException::withMessages([
                    'gallery_urls' => 'Ada foto galeri yang tidak valid pada item ke-' . ($idx + 1) . '.',
                ]);
            }
        }

        $data = [
            'groom_name' => $validated['groom_name'],
            'bride_name' => $validated['bride_name'],
            'groom_photo' => $groomPhoto,
            'bride_photo' => $bridePhoto,
            'opening_line' => $validated['opening_line'],
            'music_url' => $musicUrl,
            'event_date_label' => $validated['event_date_label'],
            'countdown_at' => date('c', strtotime($validated['countdown_at'])),
            'groom_detail' => $validated['groom_detail'],
            'bride_detail' => $validated['bride_detail'],
            'akad_date_time' => $validated['akad_date_time'],
            'akad_place' => $validated['akad_place'],
            'akad_maps' => $validated['akad_maps'] ?? '',
            'resepsi_date_time' => $validated['resepsi_date_time'],
            'resepsi_place' => $validated['resepsi_place'],
            'resepsi_maps' => $validated['resepsi_maps'] ?? '',
            'gallery_urls' => $galleryUrls,
            'closing_line_1' => $validated['closing_line_1'],
            'closing_line_2' => $validated['closing_line_2'],
        ];

        $this->saveData($templateKey, $data);

        return redirect($this->editorUrl($token, $templateKey))
            ->with('status', 'Data undangan berhasil diperbarui.');
    }

    private function deleteMusicCore(Request $request, string $token, ?string $template)
    {
        $templateKey = $this->resolveTemplateKey($template);
        $this->assertToken($token);

        $validated = $request->validate([
            'filename' => 'required|string|max:255',
        ]);

        $filename = basename((string) $validated['filename']);
        $lower = strtolower($filename);
        if (!str_ends_with($lower, '.mp3')) {
            return redirect($this->editorUrl($token, $templateKey))
                ->with('status', 'Gagal hapus: hanya file .mp3 yang diizinkan.');
        }

        $path = public_path('musik' . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }

        $data = $this->loadData($templateKey);
        if (($data['music_url'] ?? '') === '/musik/' . $filename) {
            $data['music_url'] = '';
            $this->saveData($templateKey, $data);
        }

        return redirect($this->editorUrl($token, $templateKey))
            ->with('status', 'Lagu berhasil dihapus dari folder /musik.');
    }

    private function deletePhotoCore(Request $request, string $token, ?string $template)
    {
        $templateKey = $this->resolveTemplateKey($template);
        $this->assertToken($token);

        $validated = $request->validate([
            'folder' => 'required|string|in:mempelai,galeri',
            'filename' => 'required|string|max:255',
        ]);

        $folder = (string) $validated['folder'];
        $filename = basename((string) $validated['filename']);
        if (!$this->isImageFilename($filename)) {
            return redirect($this->editorUrl($token, $templateKey))
                ->with('status', 'Gagal hapus: hanya file gambar (jpg/jpeg/png/webp) yang diizinkan.');
        }

        $path = public_path('foto' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }

        $data = $this->loadData($templateKey);
        $deletedRef = '/foto/' . $folder . '/' . $filename;

        if ($folder === 'mempelai') {
            if (($data['groom_photo'] ?? '') === $deletedRef) {
                $data['groom_photo'] = '';
            }
            if (($data['bride_photo'] ?? '') === $deletedRef) {
                $data['bride_photo'] = '';
            }
        }

        if ($folder === 'galeri') {
            $galleryUrls = is_array($data['gallery_urls'] ?? null) ? $data['gallery_urls'] : [];
            $galleryUrls = array_values(array_filter($galleryUrls, function ($item) use ($deletedRef) {
                return (string) $item !== $deletedRef;
            }));
            $data['gallery_urls'] = $galleryUrls;
        }

        $this->saveData($templateKey, $data);

        return redirect($this->editorUrl($token, $templateKey))
            ->with('status', 'Foto berhasil dihapus dari folder /foto/' . $folder . '.');
    }

    private function assertToken(string $token): void
    {
        $expected = (string) config('invitation.admin_token');

        if ($expected === '' || !hash_equals($expected, $token)) {
            abort(404);
        }
    }

    private function resolveTemplateKey(?string $template): string
    {
        $key = trim((string) ($template ?? config('invitation_templates.default', 'wedding-classic')));
        $templates = (array) config('invitation_templates.templates', []);
        if (!array_key_exists($key, $templates)) {
            abort(404);
        }

        return $key;
    }

    private function templateConfig(string $templateKey): array
    {
        $templates = (array) config('invitation_templates.templates', []);
        return (array) ($templates[$templateKey] ?? []);
    }

    private function isDefaultTemplate(string $templateKey): bool
    {
        return $templateKey === (string) config('invitation_templates.default', 'wedding-classic');
    }

    private function templateList(): array
    {
        return (array) config('invitation_templates.templates', []);
    }

    private function previewUrl(string $templateKey): string
    {
        if ($this->isDefaultTemplate($templateKey)) {
            return route('invitation.show');
        }

        return route('invitation.template.show', ['template' => $templateKey]);
    }

    private function editorUrl(string $token, string $templateKey): string
    {
        if ($this->isDefaultTemplate($templateKey)) {
            return route('invitation.editor', ['token' => $token]);
        }

        return route('invitation.template.editor', ['template' => $templateKey, 'token' => $token]);
    }

    private function editorUpdateUrl(string $token, string $templateKey): string
    {
        if ($this->isDefaultTemplate($templateKey)) {
            return route('invitation.editor.update', ['token' => $token]);
        }

        return route('invitation.template.editor.update', ['template' => $templateKey, 'token' => $token]);
    }

    private function musicDeleteUrl(string $token, string $templateKey): string
    {
        if ($this->isDefaultTemplate($templateKey)) {
            return route('invitation.editor.music.delete', ['token' => $token]);
        }

        return route('invitation.template.editor.music.delete', ['template' => $templateKey, 'token' => $token]);
    }

    private function photoDeleteUrl(string $token, string $templateKey): string
    {
        if ($this->isDefaultTemplate($templateKey)) {
            return route('invitation.editor.photo.delete', ['token' => $token]);
        }

        return route('invitation.template.editor.photo.delete', ['template' => $templateKey, 'token' => $token]);
    }

    private function storagePath(string $templateKey): string
    {
        $config = $this->templateConfig($templateKey);
        $relative = (string) ($config['data_path'] ?? ('templates/' . $templateKey . '/invitation-data.json'));
        return storage_path('app' . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative));
    }

    private function legacyStoragePath(): string
    {
        return storage_path('app/invitation-data.json');
    }

    private function loadData(string $templateKey): array
    {
        $defaults = [
            'groom_name' => 'Raka Pratama',
            'bride_name' => 'Aisyah Rahma',
            'groom_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=80',
            'bride_photo' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=900&q=80',
            'opening_line' => 'kami mengundang Bapak/Ibu/Saudara/i untuk hadir di hari bahagia kami',
            'music_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            'event_date_label' => 'Minggu, 12 Juli 2026',
            'countdown_at' => '2026-07-12T08:00:00+07:00',
            'groom_detail' => 'Putra pertama dari Bapak Surya Pratama & Ibu Dina Kartika.',
            'bride_detail' => 'Putri kedua dari Bapak Ahmad Rahman & Ibu Siti Nurhaliza.',
            'akad_date_time' => 'Minggu, 12 Juli 2026 - 08.00 WIB',
            'akad_place' => 'Masjid Al-Hikmah, Jl. Melati No. 12, Jakarta',
            'akad_maps' => '',
            'resepsi_date_time' => 'Minggu, 12 Juli 2026 - 11.00 - 14.00 WIB',
            'resepsi_place' => 'Gedung Serbaguna Melati, Jl. Anggrek No. 8, Jakarta',
            'resepsi_maps' => '',
            'gallery_urls' => [],
            'closing_line_1' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir.',
            'closing_line_2' => "Wassalamu'alaikum Wr. Wb.",
        ];

        $path = $this->storagePath($templateKey);
        $sourcePath = $path;

        if (!File::exists($sourcePath) && $this->isDefaultTemplate($templateKey) && File::exists($this->legacyStoragePath())) {
            $sourcePath = $this->legacyStoragePath();
        }

        if (!File::exists($sourcePath)) {
            return $defaults;
        }

        $decoded = json_decode((string) File::get($sourcePath), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $data = array_merge($defaults, $decoded);
        $data['gallery_urls'] = is_array($data['gallery_urls']) ? $data['gallery_urls'] : [];

        return $data;
    }

    private function saveData(string $templateKey, array $data): void
    {
        $path = $this->storagePath($templateKey);
        $dir = dirname($path);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        File::put($path, $json);

        if ($this->isDefaultTemplate($templateKey)) {
            File::put($this->legacyStoragePath(), $json);
        }
    }

    private function isValidMusicUrl(string $url): bool
    {
        $normalized = trim($url);
        $lower = strtolower($normalized);

        if (str_starts_with($lower, '/musik/') || str_starts_with($lower, 'musik/')) {
            return str_ends_with($lower, '.mp3');
        }

        if (!filter_var($normalized, FILTER_VALIDATE_URL)) {
            return false;
        }

        $host = strtolower((string) parse_url($normalized, PHP_URL_HOST));
        $path = strtolower((string) parse_url($normalized, PHP_URL_PATH));

        $isYoutubeHost = str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be');
        if ($isYoutubeHost) {
            return true;
        }

        return str_ends_with($path, '.mp3');
    }

    private function listLocalMusicFiles(): array
    {
        $dir = public_path('musik');
        if (!File::isDirectory($dir)) {
            return [];
        }

        $files = File::files($dir);
        $names = [];
        foreach ($files as $file) {
            $name = $file->getFilename();
            if (str_ends_with(strtolower($name), '.mp3')) {
                $names[] = $name;
            }
        }

        sort($names);
        return $names;
    }

    private function listLocalImageFiles(string $dir): array
    {
        if (!File::isDirectory($dir)) {
            return [];
        }

        $files = File::files($dir);
        $names = [];
        foreach ($files as $file) {
            $name = $file->getFilename();
            if ($this->isImageFilename($name)) {
                $names[] = $name;
            }
        }

        sort($names);
        return $names;
    }

    private function resolveSinglePhoto(Request $request, string $uploadField, string $localChoice, string $manualInput, string $folder): string
    {
        if ($request->hasFile($uploadField)) {
            $uploaded = $request->file($uploadField);
            if ($uploaded) {
                return $this->storeImageFile($uploaded, $folder);
            }
        }

        if ($localChoice !== '') {
            $selected = basename($localChoice);
            $selectedPath = public_path('foto' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $selected);
            if (File::exists($selectedPath) && $this->isImageFilename($selected)) {
                return '/foto/' . $folder . '/' . $selected;
            }
        }

        return $manualInput;
    }

    private function storeImageFile($uploaded, string $folder): string
    {
        $imageDir = public_path('foto' . DIRECTORY_SEPARATOR . $folder);
        if (!File::isDirectory($imageDir)) {
            File::makeDirectory($imageDir, 0755, true);
        }

        $baseName = pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $baseName);
        $baseName = trim((string) $baseName, '-');
        if ($baseName === '') {
            $baseName = 'foto';
        }

        $ext = strtolower((string) $uploaded->getClientOriginalExtension());
        if ($ext === '') {
            $ext = 'jpg';
        }

        $filename = date('YmdHis') . '-' . $baseName . '-' . substr(md5((string) microtime()), 0, 6) . '.' . $ext;
        $uploaded->move($imageDir, $filename);

        return '/foto/' . $folder . '/' . $filename;
    }

    private function isImageFilename(string $name): bool
    {
        $lower = strtolower($name);
        return str_ends_with($lower, '.jpg')
            || str_ends_with($lower, '.jpeg')
            || str_ends_with($lower, '.png')
            || str_ends_with($lower, '.webp');
    }

    private function isValidImageReference(string $ref): bool
    {
        $lower = strtolower(trim($ref));
        if ($lower === '') {
            return false;
        }

        $isLocal = str_starts_with($lower, '/foto/') || str_starts_with($lower, 'foto/');
        if ($isLocal) {
            return $this->isImageFilename($lower);
        }

        if (!filter_var($ref, FILTER_VALIDATE_URL)) {
            return false;
        }

        $path = strtolower((string) parse_url($ref, PHP_URL_PATH));
        return $this->isImageFilename($path);
    }
}
