# CLAUDE PROMPT — LinkGue (Link Page Maker)

> **Cara pakai:** Upload file ini ke Claude di sesi baru dan minta: _"Buatkan website LinkGue sesuai prompt ini."_

---

## Identitas Proyek

- **Nama:** LinkGue
- **Konsep:** Web link page maker mirip Linktree — user daftar, buat halaman berisi daftar link yang bisa dikustom tampilannya, dan share via URL `/{username}`. Tidak ada fitur jualan. Simpel, keren, fungsional.
- **Nuansa desain:** Light mode, dominan putih dan biru muda soft.

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel (versi terbaru)
- **Database:** MySQL (bisa switch ke SQLite via .env)
- **Frontend:** Tailwind CSS via CDN (`cdn.tailwindcss.com`) — **PENTING: tidak bisa `@apply`, semua custom CSS harus native CSS di `<style>` tag**
- **Library tambahan:** SweetAlert2, Font Awesome (CDN), Animate.css (CDN), Google Fonts
- **Arsitektur:** Laravel MVC biasa, **tanpa Filament**
- **Mail:** PHPMailer, SMTP: `smtp.hostinger.com`, SSL, port 465

---

## Aturan Umum Build

- Kirim hanya file yang relevan/baru/berubah saja (bukan semua file Laravel)
- Buat logo SVG dan favicon untuk web ini
- Setiap halaman wajib ada HTML meta SEO (title, description, og:image)
- Form confirm/delete pakai SweetAlert2
- Logout pakai SweetAlert2 confirm
- Jika ada input textarea rich text → pakai CKEditor
- Admin login page: sediakan autofill form (bukan auto login) untuk testing
- Security: CSRF, validasi input, policy/authorization, file upload validation
- Jangan simpan password atau key sensitif di CLAUDE PROMPT ini
- Setiap form (input, checkbox, radio, button) wajib punya styling CSS yang lengkap dan konsisten
- Sidebar dan menu harus punya desain yang rapi, bukan plain/ngacak
- Readme: sertakan tutorial instalasi singkat, padat, jelas

---

## Database Schema

### Tabel `users` (extend dari default Laravel)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | |
| username | varchar(30) unique | huruf kecil, alphanumeric + underscore |
| email | varchar(191) unique | |
| password | varchar | hashed |
| role | varchar(20) | `admin` atau `user` |
| avatar | varchar nullable | filename saja |
| is_active | boolean | default true |
| email_verified_at | timestamp nullable | |
| remember_token | varchar | default Laravel |
| timestamps | | |

> Gabungkan dengan migration default Laravel (`create_users_table`, `password_reset_tokens`, `sessions`)

### Tabel `pages`
| Kolom | Tipe | Default |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | cascade delete |
| title | varchar nullable | |
| bio | text nullable | |
| is_published | boolean | true |
| bg_color_1 | varchar(20) | `#eff6ff` |
| bg_color_2 | varchar(20) | `#dbeafe` |
| accent_color | varchar(20) | `#3b82f6` |
| card_style | varchar(20) | `rounded` (pilihan: rounded, pill, square) |
| bg_image | varchar nullable | filename background image |
| show_branding | boolean | true |
| show_social_icons | boolean | true |
| total_views | bigint unsigned | 0 |
| total_clicks | bigint unsigned | 0 |
| timestamps | | |

### Tabel `links`
| Kolom | Tipe | Default |
|---|---|---|
| id | bigint PK | |
| page_id | FK pages | cascade delete |
| title | varchar(191) | |
| url | varchar(500) | |
| icon | varchar(100) nullable | Font Awesome class |
| icon_bg | varchar(20) | `#eff6ff` |
| icon_color | varchar(20) | `#3b82f6` |
| link_image | varchar nullable | gambar custom untuk card |
| hover_animation | varchar(30) | `none` (Animate.css class) |
| is_active | boolean | true |
| is_social | boolean | false (social icon vs link biasa) |
| sort_order | smallint unsigned | 0 |
| total_clicks | bigint unsigned | 0 |
| timestamps | | |

### Tabel `analytics`
| Kolom | Tipe |
|---|---|
| id | bigint PK |
| page_id | FK pages, cascade delete |
| link_id | FK links nullable, null on delete |
| type | varchar(20) — `view` atau `click` |
| ip_address | varchar(45) nullable |
| user_agent | text nullable |
| referer | varchar(500) nullable |
| created_at | timestamp (no updated_at) |

### Tabel `announcements`
| Kolom | Tipe | Default |
|---|---|---|
| id | bigint PK | |
| title | varchar | |
| content | text | |
| type | varchar(20) | `info` (pilihan: info, warning, success, danger) |
| is_active | boolean | true |
| timestamps | | |

### Tabel `settings`
| Kolom | Tipe |
|---|---|
| key | varchar PRIMARY KEY |
| value | text nullable |
| timestamps | |

> Cache setting 1 jam via `Cache::remember`

---

## Routing & Halaman

```
GET  /                         → Landing page
GET  /login                    → Login (email atau username)
POST /login
GET  /register                 → Register
POST /register
GET  /forgot-password
POST /forgot-password
GET  /reset-password/{token}
POST /reset-password
GET  /verify-email/{id}/{hash}
POST /logout

POST /track/click/{linkId}     → Track klik (public)
POST /track/view/{username}    → Track view (public)

/admin/* (middleware: auth + admin)
  GET  /admin/dashboard
  GET  /admin/notifications
  CRUD /admin/users
  PATCH /admin/users/{user}/toggle
  GET  /admin/pages
  DELETE /admin/pages/{page}
  GET  /admin/analytics
  GET  /admin/settings
  PUT  /admin/settings
  GET  /admin/announcements
  POST /admin/announcements
  DELETE /admin/announcements/{id}

/dashboard/* (middleware: auth + client)
  GET  /dashboard
  CRUD /dashboard/links
  PATCH /dashboard/links/{link}/toggle
  POST /dashboard/links/reorder
  GET  /dashboard/appearance
  PUT  /dashboard/appearance
  GET  /dashboard/analytics
  GET/PUT /dashboard/profile
  PUT  /dashboard/profile/password
  DELETE /dashboard/profile/delete-account
  GET  /dashboard/settings

GET /{username}   → Public page (catch-all, hanya alphanumeric+underscore)
```

---

## Fitur Detail

### Auth
- Login dengan email **atau** username
- Remember me
- Guard: cek `is_active` saat login
- Jika akun nonaktif → tolak dengan pesan jelas
- Registrasi bisa dinonaktifkan dari admin settings
- Verifikasi email bisa on/off dari admin settings (kirim via PHPMailer)
- Saat register: auto-create `Page` untuk user baru
- Reset password via email (PHPMailer)
- Logout dengan SweetAlert confirm

### Client Dashboard
**Links:**
- CRUD link (judul, URL, ikon FA, warna icon bg, warna icon, gambar card, hover animation)
- Toggle aktif/nonaktif per link (tanpa reload)
- Drag & drop reorder (AJAX, update `sort_order`)
- Flag link sebagai "Social Icon" (tampil terpisah di halaman publik)
- Upload gambar per link card (`link_image`), bisa dihapus

**Appearance / Tampilan:**
- Edit judul halaman, bio
- Upload avatar (replace old file)
- Upload background image (replace/hapus old file)
- Pilih warna: `bg_color_1`, `bg_color_2`, `accent_color` (color picker)
- Pilih card style: rounded / pill / square
- Toggle: show branding, show social icons, is_published
- Live preview tampilan halaman di halaman yang sama

**Profil:**
- Edit nama, username, email
- Ganti password (validasi password lama)
- Hapus akun (ketik "HAPUS" untuk konfirmasi, hapus semua data & file)

**Analytics:**
- Total views & klik
- Chart views & klik per hari (7 atau 30 hari terakhir)

### Admin Panel
**Dashboard:**
- Statistik: total users, users hari ini, total pages, active pages, total clicks, total views
- Chart klik 7 hari terakhir
- Tabel recent users (8 terbaru)
- Tabel popular pages (top 10 by views)

**Users:**
- List dengan search (nama/email/username) dan filter status (aktif/nonaktif)
- Paginate 20 per halaman
- Edit (nama, email, role)
- Toggle aktif/nonaktif
- Hapus (tidak bisa hapus diri sendiri)
- Detail user + daftar link miliknya

**Pages:**
- List semua pages dengan info user
- Hapus page

**Analytics:**
- Data analytics global

**Announcements:**
- CRUD pengumuman dengan tipe: info / warning / success / danger
- Toggle aktif/nonaktif

**Settings:**
- `app_name`, `app_description`, `admin_email`
- Toggle: `allow_registration`, `email_verification`, `maintenance_mode`
- Konfigurasi mail: `mail_host`, `mail_port`, `mail_from`, `mail_encryption`

### Halaman Publik `/{username}`
- Tampil avatar user + judul + bio
- Social icons (is_social=true) tampil row ikon kecil
- Link cards (is_social=false) tampil sebagai card dengan ikon, judul, dan gambar (jika ada)
- Klik card → track click via AJAX, baru redirect ke URL
- Load halaman → track view via AJAX
- Halaman "Coming Soon" jika belum dipublish atau akun nonaktif

### Middleware
- `AdminMiddleware` — cek role admin, abort 403 jika bukan
- `ClientMiddleware` — redirect ke login jika belum auth, redirect ke admin jika admin
- `MaintenanceMiddleware` — cek setting maintenance_mode, bypass untuk admin & auth routes

---

## Seeder

Buat seeder `DatabaseSeeder` dengan data:
- 1 admin: `admin@linkgue.com` / `admin123456`
- 6 demo user dengan tema berbeda (developer, influencer, desainer, musisi, dll)
- Masing-masing user punya: page terpublish, 3-4 social icons, 4 regular links
- Generate analytics dummy 30 hari terakhir (random views & clicks)
- Default settings sesuai konfigurasi di atas

---

## Layout Blade

3 layout utama:
1. `layouts/app.blade.php` — untuk halaman auth (login, register, dll)
2. `layouts/client.blade.php` — untuk client dashboard (sidebar + topbar)
3. `layouts/admin.blade.php` — untuk admin panel (sidebar + topbar)

Semua layout wajib:
- Meta SEO (title, description, og)
- Tailwind CSS CDN
- Font Awesome CDN
- SweetAlert2 CDN
- Google Fonts
- Flash message (success/error)

---

## Catatan Penting

1. **Tailwind via CDN** — tidak bisa `@apply`. Custom CSS pakai native CSS di `<style>` tag
2. **Form styling** — semua input, select, textarea, checkbox, radio, button wajib punya class/style yang konsisten dan rapi. Jangan sampai ada yang plain/unstyled
3. **Sidebar** — harus ada desain yang proper (warna, hover state, active state, icon)
4. **SweetAlert** — dipakai untuk: logout, hapus link, hapus user, hapus akun, toggle status
5. **File upload** — validasi mime type (jpg/jpeg/png/webp), max size (avatar: 2MB, bg: 5MB, link image: 2MB), hapus file lama saat diganti/dihapus
6. **Security** — CSRF di semua form, policy LinkPolicy (user hanya bisa edit link miliknya), validasi backend semua input
7. **Error pages** — halaman maintenance (503) yang branded
8. **Public page** — route catch-all harus di paling bawah `web.php`
9. **Mail** — gunakan PHPMailer langsung, bukan Laravel Mail

---

## Referensi Struktur File Penting

```
app/
  Http/
    Controllers/
      Auth/AuthController.php
      Auth/ForgotPasswordController.php
      Auth/VerifyEmailController.php
      Admin/DashboardController.php
      Admin/UserController.php
      Admin/PageController.php
      Admin/AnalyticsController.php
      Admin/AnnouncementController.php
      Admin/SettingController.php
      Client/DashboardController.php
      Client/LinkController.php
      Client/AppearanceController.php
      Client/ProfileController.php
      Client/AnalyticsController.php
    Middleware/
      AdminMiddleware.php
      ClientMiddleware.php
      MaintenanceMiddleware.php
  Models/
    User.php
    Page.php
    Link.php
    Analytics.php
    Announcement.php
    Setting.php
  Policies/
    LinkPolicy.php

resources/views/
  layouts/app.blade.php
  layouts/client.blade.php
  layouts/admin.blade.php
  auth/login.blade.php
  auth/register.blade.php
  auth/forgot-password.blade.php
  auth/reset-password.blade.php
  auth/verify-email.blade.php
  client/dashboard/index.blade.php
  client/pages/index.blade.php         ← manajemen links
  client/appearance/index.blade.php
  client/analytics/index.blade.php
  client/profile/index.blade.php
  client/settings/index.blade.php
  admin/dashboard.blade.php
  admin/users/index.blade.php
  admin/users/show.blade.php
  admin/users/edit.blade.php
  admin/pages/index.blade.php
  admin/analytics/index.blade.php
  admin/announcements/index.blade.php
  admin/settings/index.blade.php
  admin/notifications.blade.php
  public/page.blade.php
  public/coming-soon.blade.php
  errors/maintenance.blade.php
  emails/reset-password.blade.php
  welcome.blade.php

routes/web.php
database/migrations/...
database/seeders/DatabaseSeeder.php
public/images/logo.svg
public/images/favicon.svg
```
