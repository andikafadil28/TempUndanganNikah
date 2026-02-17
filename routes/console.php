<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('docs:refresh-links', function () {
    $templates = (array) config('invitation_templates.templates', []);
    $defaultTemplate = (string) config('invitation_templates.default', 'wedding-classic');
    $token = (string) config('invitation.admin_token', '');
    $token = $token !== '' ? $token : '{token-admin}';
    $base = 'http://127.0.0.1:8000';

    $docsDir = base_path('dokumentasi');
    if (!File::isDirectory($docsDir)) {
        File::makeDirectory($docsDir, 0755, true);
    }

    $linkSections = [];
    $linkSections[] = '# Daftar Link Akses Undangan';
    $linkSections[] = '';
    $linkSections[] = 'Update: ' . now()->format('Y-m-d');
    $linkSections[] = 'Token admin: `' . $token . '`';
    $linkSections[] = '';

    foreach ($templates as $key => $meta) {
        $name = (string) ($meta['name'] ?? $key);
        if ($key === $defaultTemplate) {
            $public = $base;
            $admin = $base . '/admin/undangan/' . $token;
            $guest = $base . '/?to=Bapak%20Andi';
        } else {
            $public = $base . '/template/' . $key;
            $admin = $base . '/template/' . $key . '/admin/undangan/' . $token;
            $guest = $public . '?to=Bapak%20Andi';
        }

        $linkSections[] = '## ' . $name . ' (`' . $key . '`)';
        $linkSections[] = '- Publik: `' . $public . '`';
        $linkSections[] = '- Publik + nama tamu: `' . $guest . '`';
        $linkSections[] = '- Admin: `' . $admin . '`';
        $linkSections[] = '';
    }

    File::put(base_path('dokumentasi/DAFTAR_LINK.md'), implode(PHP_EOL, $linkSections));

    $appDoc = [];
    $appDoc[] = '# Dokumentasi Aplikasi Undangan';
    $appDoc[] = '';
    $appDoc[] = 'Update: ' . now()->format('Y-m-d');
    $appDoc[] = '';
    $appDoc[] = '## Tujuan';
    $appDoc[] = '- Menyimpan link publik/admin semua template';
    $appDoc[] = '- Menyimpan lokasi file penting agar cepat edit';
    $appDoc[] = '';
    $appDoc[] = '## Token Admin';
    $appDoc[] = '- `' . $token . '`';
    $appDoc[] = '- Sumber: `.env` -> `INVITATION_ADMIN_TOKEN`';
    $appDoc[] = '';
    $appDoc[] = '## Daftar Template';
    foreach ($templates as $key => $meta) {
        $name = (string) ($meta['name'] ?? $key);
        $appDoc[] = '- `' . $key . '` (' . $name . ')';
        $appDoc[] = '  - Public view: `' . (string) ($meta['public_view'] ?? '-') . '`';
        $appDoc[] = '  - Editor view: `' . (string) ($meta['editor_view'] ?? '-') . '`';
        $appDoc[] = '  - Data: `storage/app/' . (string) ($meta['data_path'] ?? '-') . '`';
    }
    $appDoc[] = '';
    $appDoc[] = '## Link Cepat';
    $appDoc[] = '- Lihat file: `dokumentasi/DAFTAR_LINK.md`';
    $appDoc[] = '';
    $appDoc[] = '## File Penting';
    $appDoc[] = '- Registry template: `config/invitation_templates.php`';
    $appDoc[] = '- Route: `routes/web.php`';
    $appDoc[] = '- Controller: `app/Http/Controllers/InvitationController.php`';
    $appDoc[] = '- Media musik: `public/musik`';
    $appDoc[] = '- Media foto mempelai: `public/foto/mempelai`';
    $appDoc[] = '- Media foto galeri: `public/foto/galeri`';
    $appDoc[] = '';
    $appDoc[] = '## Catatan';
    $appDoc[] = '- Jalankan `php artisan docs:refresh-links` setiap ada penambahan template atau perubahan token/link.';

    File::put(base_path('dokumentasi/dokumentasi_aplikasi.md'), implode(PHP_EOL, $appDoc));

    $cheat = [];
    $cheat[] = '# Cheatsheet Link Undangan';
    $cheat[] = '';
    $cheat[] = 'Update: ' . now()->format('Y-m-d');
    $cheat[] = '- Token admin: `' . $token . '`';
    $cheat[] = '';
    foreach ($templates as $key => $meta) {
        $name = (string) ($meta['name'] ?? $key);
        if ($key === $defaultTemplate) {
            $public = $base;
            $admin = $base . '/admin/undangan/' . $token;
        } else {
            $public = $base . '/template/' . $key;
            $admin = $base . '/template/' . $key . '/admin/undangan/' . $token;
        }
        $cheat[] = '- ' . $name . ':';
        $cheat[] = '  - Publik: `' . $public . '`';
        $cheat[] = '  - Admin: `' . $admin . '`';
    }
    $cheat[] = '';
    $cheat[] = 'Perintah update dokumen: `php artisan docs:refresh-links`';

    File::put(base_path('dokumentasi/CHEATSHEET_LINK.md'), implode(PHP_EOL, $cheat));

    $this->info('Dokumentasi link berhasil diperbarui.');
})->purpose('Perbarui file dokumentasi link akses template undangan.');
