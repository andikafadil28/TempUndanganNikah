# Dokumentasi Aplikasi Undangan (Indonesia)

Tanggal update: 2026-02-17

## Ringkasan
Project ini sudah dirapikan untuk mendukung banyak template undangan dalam satu codebase Laravel.
Dokumentasi link cepat selalu diperbarui di file `dokumentasi/DAFTAR_LINK.md`.

## Struktur Baru (Siap Multi-Template)
- `config/invitation_templates.php`
  - Registry semua template (nama, view publik, view editor, path data).
- `resources/views/templates/{template-key}/public.blade.php`
  - Tampilan undangan publik untuk template tertentu.
- `resources/views/templates/{template-key}/editor.blade.php`
  - Form editor/admin untuk template tertentu.
- `storage/app/templates/{template-key}/invitation-data.json`
  - Data konten per-template (terpisah per template).

## Template Aktif Saat Ini
- Key: `wedding-classic`
- Public view: `resources/views/templates/wedding-classic/public.blade.php`
- Editor view: `resources/views/templates/wedding-classic/editor.blade.php`
- Data: `storage/app/templates/wedding-classic/invitation-data.json`

- Key: `wedding-modern`
- Public view: `resources/views/templates/wedding-modern/public.blade.php`
- Editor view: `resources/views/templates/wedding-modern/editor.blade.php`
- Data: `storage/app/templates/wedding-modern/invitation-data.json`

- Key: `wedding-minimal`
- Public view: `resources/views/templates/wedding-minimal/public.blade.php`
- Editor view: `resources/views/templates/wedding-minimal/editor.blade.php`
- Data: `storage/app/templates/wedding-minimal/invitation-data.json`

## Route
### Route lama (tetap jalan, untuk template default)
- `GET /`
- `GET /admin/undangan/{token}`
- `POST /admin/undangan/{token}`

### Route baru (template-specific)
- `GET /template/{template}`
- `GET /template/{template}/admin/undangan/{token}`
- `POST /template/{template}/admin/undangan/{token}`
- `POST /template/{template}/admin/undangan/{token}/musik/hapus`
- `POST /template/{template}/admin/undangan/{token}/foto/hapus`

## Link Akses
Lihat file: `dokumentasi/DAFTAR_LINK.md`

## Cara Menambah Template Baru
1. Duplikat folder template:
   - `resources/views/templates/wedding-classic` -> `resources/views/templates/nama-template-baru`
2. Tambahkan entry di `config/invitation_templates.php`:
   - key template
   - `public_view`
   - `editor_view`
   - `data_path`
3. Buat data awal JSON di:
   - `storage/app/templates/nama-template-baru/invitation-data.json`
4. Akses template baru:
   - `http://127.0.0.1:8000/template/nama-template-baru`
   - `http://127.0.0.1:8000/template/nama-template-baru/admin/undangan/{token}`

## Catatan Media Lokal
- Musik lokal: `public/musik/*.mp3`
- Foto mempelai: `public/foto/mempelai/*.{jpg,jpeg,png,webp}`
- Foto galeri: `public/foto/galeri/*.{jpg,jpeg,png,webp}`

## Catatan Token Admin
- Token diset di `.env`:
  - `INVITATION_ADMIN_TOKEN=undangan-rahasia-2026`
