# LinkGue — Link Page Maker

Platform link page maker sederhana mirip Linktree. User bisa daftar, buat halaman link personal, dan share ke siapa saja — tanpa perlu jualan, cukup tampil keren.

🌐 **Live Demo:** [demo-linkgue.arifsiddikm.com](https://demo-linkgue.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 11
- **Database:** MySQL / SQLite
- **Frontend:** Tailwind CSS CDN · SweetAlert2 · Font Awesome · Animate.css
- **Font:** Google Fonts

---

## Fitur

**Halaman Publik**
- Halaman personal `/{username}` — tampil link cards & social icons
- Tracking views & klik per link
- Halaman "Coming Soon" jika belum dipublish

**Client Dashboard**
- CRUD link (judul, URL, ikon, warna, gambar card)
- Drag & drop reorder link
- Toggle aktif/nonaktif per link
- Flag link sebagai social icon
- Kustomisasi tampilan: gradient background, accent color, card style
- Upload avatar & background image
- Live preview halaman
- Analytics views & klik
- Edit profil, ganti password, hapus akun

**Admin Panel** (`/admin`)
- Dashboard statistik (users, pages, views, klik, chart 7 hari)
- Manajemen user (edit, toggle aktif, hapus)
- Manajemen pages & links
- Announcement system
- Pengaturan: nama app, registrasi, verifikasi email, mode maintenance, konfigurasi mail

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/linkgue.git
cd linkgue

# 2. Install dependencies
composer install

# 3. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database (SQLite default atau MySQL)
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Admin

```
URL      : http://localhost:8000/admin/dashboard
Email    : admin@linkgue.com
Password : admin123456
```

---

## Konfigurasi MySQL (opsional)

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=linkgue
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang:
```bash
php artisan migrate
php artisan db:seed
```

---

### Support me on

<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
