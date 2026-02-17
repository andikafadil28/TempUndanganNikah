# Dokumentasi Aplikasi Undangan

Update: 2026-02-17

## Tujuan
- Menyimpan link publik/admin semua template
- Menyimpan lokasi file penting agar cepat edit

## Token Admin
- `undangan-rahasia-2026`
- Sumber: `.env` -> `INVITATION_ADMIN_TOKEN`

## Daftar Template
- `wedding-classic` (Wedding Classic)
  - Public view: `templates.wedding-classic.public`
  - Editor view: `templates.wedding-classic.editor`
  - Data: `storage/app/templates/wedding-classic/invitation-data.json`
- `wedding-modern` (Wedding Modern)
  - Public view: `templates.wedding-modern.public`
  - Editor view: `templates.wedding-modern.editor`
  - Data: `storage/app/templates/wedding-modern/invitation-data.json`
- `wedding-minimal` (Wedding Minimal)
  - Public view: `templates.wedding-minimal.public`
  - Editor view: `templates.wedding-minimal.editor`
  - Data: `storage/app/templates/wedding-minimal/invitation-data.json`

## Link Cepat
- Lihat file: `dokumentasi/DAFTAR_LINK.md`

## File Penting
- Registry template: `config/invitation_templates.php`
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/InvitationController.php`
- Media musik: `public/musik`
- Media foto mempelai: `public/foto/mempelai`
- Media foto galeri: `public/foto/galeri`

## Catatan
- Jalankan `php artisan docs:refresh-links` setiap ada penambahan template atau perubahan token/link.