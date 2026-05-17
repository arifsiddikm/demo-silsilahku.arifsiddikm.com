# SilsilahKu — Platform Silsilah Keluarga Digital

Website untuk membuat, menyimpan, dan berbagi pohon silsilah keluarga secara digital dengan diagram interaktif.

🌐 **Live Demo:** [demo-silsilahku.arifsiddikm.com](https://demo-silsilahku.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.2+ + Laravel 11
- **Database:** MySQL / SQLite
- **Frontend:** Tailwind CSS CDN · SweetAlert2 · Font Awesome
- **PDF Export:** barryvdh/laravel-dompdf
- **Font:** Playfair Display + Plus Jakarta Sans (Google Fonts)

---

## Fitur

**Frontend Publik**
- Landing page dengan hero, cara kerja interaktif, fitur, testimoni auto-scroll, CTA
- Navbar adaptif — tampilkan tombol Dashboard jika sudah login

**Akun Pengguna** (`/app`)
- Register & login dengan redirect otomatis jika sudah login
- Dashboard silsilah — buat, edit, hapus grup silsilah
- Edit profil — nama, email, telepon, bio, avatar upload, ganti password

**Pohon Silsilah** (`/app/silsilah/{id}/tree`)
- Diagram drag-drop interaktif dengan SVG connector
- Node per anggota: foto, nama, pekerjaan, tanggal lahir
- Tambah / edit / hapus anggota via modal
- Tambah relasi: Orang Tua → Anak, Pasangan, Saudara
- Dropdown pasangan digabung (suami+istri jadi 1 pilihan → 2 relasi sekaligus)
- Edit relasi langsung dari klik garis (tooltip popup)
- Hapus relasi dengan konfirmasi nama kedua anggota
- Validasi duplikat real-time di frontend & backend
- Auto-layout generasi saat posisi node belum tersimpan
- Zoom in/out + pan canvas + fit to screen
- Export PDF landscape (ringkasan + tabel anggota + tabel relasi)

**Admin Panel** (`/webmin`)
- Dashboard statistik (total user, silsilah, anggota, user aktif)
- CRUD pengguna — tambah, edit, hapus, toggle aktif, export PDF laporan
- CRUD akun admin

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/silsilahku.git
cd silsilahku

# 2. Install dependencies
composer install

# 3. Konfigurasi environment
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database
# Buat database MySQL bernama 'silsilahku', lalu:
php artisan migrate
php artisan db:seed

# 5. Storage link (untuk upload foto)
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Default (setelah seeding)

| Role  | Email                    | Password  |
|-------|--------------------------|-----------|
| Admin | admin@silsilahku.com     | admin123  |
| User  | demo@silsilahku.com      | demo123   |
| User  | siti@silsilahku.com      | user123   |

> 💡 Di halaman login tersedia tombol **Auto-fill Admin** dan **Auto-fill User** untuk testing cepat.

---

## URL

| Halaman          | URL                        |
|------------------|----------------------------|
| Landing Page     | `/`                        |
| Login            | `/login`                   |
| Register         | `/register`                |
| Dashboard User   | `/app/dashboard`           |
| Pohon Silsilah   | `/app/silsilah/{id}/tree`  |
| Edit Profil      | `/app/profile`             |
| Admin Panel      | `/webmin/dashboard`        |

---

## Konfigurasi MySQL

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=silsilahku
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## Konfigurasi SMTP (opsional)

Edit `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_password
```

---

### Support me on
<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
