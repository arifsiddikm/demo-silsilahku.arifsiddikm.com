# CLAUDE PROMPT — SilsilahKu

> Salin seluruh isi file ini sebagai prompt ke Claude untuk membangun ulang website SilsilahKu dari awal.

---

Buatkan website Laravel 11 lengkap bernama **SilsilahKu** — platform pohon silsilah keluarga digital. Berikut spesifikasi lengkapnya:

---

## Stack & Konfigurasi

- **Framework:** Laravel 11, PHP 8.2+
- **Database:** MySQL (driver `mysql`), tabel: `users`, `sessions`, `password_reset_tokens`, `silsilahs`, `family_members`, `family_relations`, `testimonials`
- **Frontend:** Tailwind CSS CDN (tidak pakai build step), Font Awesome CDN, SweetAlert2 CDN
- **Font Google:** Playfair Display (heading/display) + Plus Jakarta Sans (body)
- **PDF:** `barryvdh/laravel-dompdf ^3.0`
- **Session driver:** `database`
- **SMTP:** `smtp.hostinger.com`, SSL, port 465
- **App URL:** `http://localhost:8000`

---

## Struktur Folder MVC

```
app/Http/Controllers/
├── Auth/LoginController.php
├── Auth/RegisterController.php
├── Client/LandingController.php
├── Client/SilsilahController.php
├── Client/ProfileController.php
├── Admin/DashboardController.php
└── Admin/UserController.php

app/Models/
├── User.php
├── Silsilah.php
├── FamilyMember.php
├── FamilyRelation.php
└── Testimonial.php

app/Http/Middleware/AdminMiddleware.php
app/Providers/AppServiceProvider.php
bootstrap/app.php  ← daftarkan middleware alias 'admin'
routes/web.php
```

---

## Database & Migrasi

### Tabel `users`
```
id, name, email (unique), password, phone (nullable), bio (nullable),
avatar (nullable), role (default:'user'), is_active (bool, default:true),
remember_token, timestamps
```

### Tabel `sessions`
```
id (string PK), user_id (nullable), ip_address, user_agent, payload, last_activity
```

### Tabel `password_reset_tokens`
```
email (PK), token, created_at
```

### Tabel `silsilahs`
```
id, user_id (FK), name, description (nullable), member_count (default:0), timestamps
```

### Tabel `family_members`
```
id, silsilah_id (FK), user_id (FK), name, gender (male/female),
birth_date (nullable date), death_date (nullable date),
birth_place (nullable), occupation (nullable), bio (nullable),
phone (nullable), email (nullable), address (nullable),
photo (nullable, path di storage/public),
pos_x (float, default:0), pos_y (float, default:0),
timestamps
```

### Tabel `family_relations`
```
id, silsilah_id (FK), member_from_id (FK → family_members),
member_to_id (FK → family_members),
relation_type (enum: parent, spouse, sibling),
timestamps
```

### Tabel `testimonials`
```
id, name, message, rating (int 1-5), is_active (bool), timestamps
```

---

## Routes (`routes/web.php`)

```php
// Landing
GET /  → LandingController@index

// Auth (middleware: guest)
GET/POST /login    → LoginController
GET/POST /register → RegisterController
POST /logout       → LoginController@logout (middleware: auth)

// Client (middleware: auth, prefix: /app, name: client.)
GET  /dashboard
GET/POST /profile
POST /profile/password
POST/PUT/DELETE /silsilah / {silsilah}
GET  /silsilah/{silsilah}/tree
GET  /silsilah/{silsilah}/tree-data
GET  /silsilah/{silsilah}/pdf
POST /silsilah/{silsilah}/member
POST /silsilah/{silsilah}/member/{member}/update
DELETE /silsilah/{silsilah}/member/{member}
POST /silsilah/{silsilah}/member/{member}/position
POST /silsilah/{silsilah}/relation
POST /silsilah/{silsilah}/relation/{relation}/update
DELETE /silsilah/{silsilah}/relation/{relation}

// Admin (middleware: auth + admin, prefix: /webmin, name: admin.)
GET  /dashboard
GET  /users (+ POST store, GET show, POST update, DELETE destroy, POST toggle, GET export/pdf)
GET  /accounts (+ POST store, POST {user}, DELETE {user})
```

---

## Fitur & Halaman

### Landing Page (`/`)
- Navbar sticky: logo kiri, link navigasi, tombol Login/Daftar
  - Jika sudah login: ganti tombol jadi "Dashboard" atau "Admin Panel"
  - Jika user mencoba akses `/login` atau `/register` saat sudah login → redirect ke dashboard
- **Hero section:** background foto keluarga, overlay gradient biru→pink, judul besar, CTA
- **Stats bar:** total pengguna, silsilah dibuat, anggota keluarga (dari DB)
- **Cara Kerja (interaktif):** 4 langkah dengan preview card di kanan yang auto-advance tiap 3.5 detik:
  1. Daftar → mockup form register
  2. Buat Silsilah → mockup form tambah anggota
  3. Hubungkan Relasi → mockup diagram mini pohon
  4. Pantau & Export → mockup dashboard dengan angka dan tombol Export Excel
  Tiap step bisa diklik manual. Versi silsilah: step preview card menampilkan tree/member mockup
- **Features grid:** 6 kartu fitur
- **Testimoni auto-scroll:** infinite scroll kiri, pause on hover (duplikat array untuk seamless)
- **CTA section:** gradient biru→pink, tombol Daftar (atau Dashboard jika sudah login)
- **Footer:** 3 kolom (brand, navigasi, akun), copyright

### Auth
- **Login:** split layout (panel kiri gradient dengan fitur, panel kanan form)
  - Tombol autofill Admin dan User untuk testing
  - Remember me checkbox
- **Register:** split layout (panel kiri 4 langkah, panel kanan form)

### Client Dashboard (`/app/dashboard`)
- Welcome banner gradient dengan nama user
- Grid card silsilah: nama, deskripsi, jumlah anggota, tombol Edit/Hapus/Buka
- Tombol "Silsilah Baru" di topbar dan sidebar
- Modal buat silsilah + modal edit silsilah
- Auto-buka modal jika URL punya `?new=1`

### Edit Profil (`/app/profile`)
- Form edit: nama, email, telepon, bio, avatar upload
- Form ganti password: password lama, baru, konfirmasi

### Pohon Silsilah (`/app/silsilah/{id}/tree`)
- Full-screen canvas (tidak pakai sidebar), toolbar fixed di atas
- **Model: drag-drop** — node bisa di-drag, posisi disimpan via AJAX POST `/position`
- **Pan canvas:** drag di area kosong
- **Zoom:** scroll mouse + tombol +/- + persentase + tombol Fit
- **SVG edges** dengan warna & gaya berbeda:
  - Parent → Child: biru solid
  - Spouse: pink dashed
  - Sibling: hijau dotted
- **Node card:** foto/emoji, nama, pekerjaan, tanggal lahir, tombol Edit + Hapus (muncul saat hover)
- **Auto-layout** saat semua node masih di posisi 0,0:
  - BFS dari root, assign generasi, susun per baris, center ke layar
- **Klik garis** → tooltip popup dengan 2 pilihan: Edit Relasi / Hapus Relasi
- **Modal Tambah/Edit Anggota** (shared form): nama, gender, pekerjaan, tanggal lahir, tempat lahir, telepon, email, alamat, bio, foto
- **Modal Tambah/Edit Relasi:**
  - Tipe Relasi: Orang Tua → Anak / Pasangan / Saudara
  - Mode Parent: dropdown "Anak" + dropdown "Orang Tua" yang menggabungkan pasangan suami-istri jadi 1 pilihan (`💑 Budi & Sri`) → otomatis buat 2 relasi
  - Mode Spouse/Sibling: 2 dropdown anggota
  - Hint teks real-time: "Akan membuat 2 relasi: Budi → anak dan Sri → anak"
  - Validasi frontend real-time (muncul warning merah sebelum submit):
    - Pilih diri sendiri
    - Pasangan sesama gender
    - Pasangan sudah ada (soft warning, bisa ganti)
    - Duplikat relasi exact
    - Anak sudah punya 2 orang tua
- **Legend** (kiri bawah): keterangan warna garis
- **Toolbar:** Dashboard ← | nama silsilah | Tambah Anggota | Tambah Relasi | PDF | Fit

### Backend validasi relasi (`SilsilahController@storeRelation`):
- Cek duplikat exact (bidirectional) → return `{success:false, duplicate:true, message}`
- Cek different partner → return `{success:false, conflict:true, message, existing_ids}`
- Jika `force_replace:true` → hapus relasi lama, buat baru
- Parent: max 2 orang tua per anak, cek tiap parent baru
- Response sukses: `{success:true, relations:[{id, member_from_id, member_to_id, relation_type}]}`

### Edit Relasi (`updateRelation`):
- Hapus relasi lama, panggil ulang `storeRelation` logic dengan data baru

### Export PDF (`/app/silsilah/{id}/pdf`)
- Format A4 landscape, font DejaVu Sans
- Header dengan nama silsilah + tanggal cetak
- **Summary bar:** 7 angka (total anggota, L, P, total relasi, parent, spouse, sibling)
- **Tabel anggota:** #, nama+bio singkat, JK badge, tanggal lahir, tempat lahir, pekerjaan, telepon, email, tanggal wafat
- **Tabel relasi:** #, tipe badge berwarna, Anggota A (nama+gender+pekerjaan), Anggota B, Keterangan kalimat
- Footer: nama silsilah, jumlah anggota, jumlah relasi, tanggal cetak

### Admin Dashboard (`/webmin/dashboard`)
- 4 stat card: total user, total silsilah, total anggota, user aktif
- Tabel pengguna terbaru (6 data)
- Tabel silsilah terbaru (6 data)

### Admin Users (`/webmin/users`)
- Tabel paginasi dengan search nama/email
- Tombol: Detail, Edit (modal), Hapus (confirm), Toggle aktif (AJAX)
- Modal tambah user + modal edit user
- Export PDF laporan landscape

### Admin Accounts (`/webmin/accounts`)
- CRUD akun admin via modal
- Tidak bisa hapus akun sendiri

---

## Layout & Design System

### Warna utama
- Primary: `#2563eb` (biru) → `#1d4ed8`
- Accent: `#ec4899` (pink) → `#db2777`
- Gradient: `linear-gradient(135deg, #2563eb, #ec4899)`
- Background: `#f1f5f9`

### Layout (`layouts/app.blade.php`)
- `.app-layout { display:flex }` + `.sidebar { position:fixed; width:260px }` + `.main-content { margin-left:260px }`
- Sidebar gradient biru→pink dengan user info di bawah
- Topbar sticky white
- CSS classes: `.btn`, `.btn-primary`, `.btn-pink`, `.btn-success`, `.btn-danger`, `.btn-outline`, `.btn-sm`
- `.card`, `.card-header`, `.card-body`, `.card-title`
- `.form-input`, `.form-select`, `.form-textarea`, `.form-label`, `.form-hint`, `.form-file`, `.form-error`
- `.badge`, `.badge-blue`, `.badge-pink`, `.badge-green`, `.badge-red`, `.badge-gray`
- `.modal-backdrop` (opacity transition + scale), `.modal`, `.modal-header`, `.modal-body`, `.modal-footer`
- `.alert-success`, `.alert-error`
- Flash messages via SweetAlert2 toast (top-end)

### Sidebar Client
- Menu: Dashboard, Silsilah Baru (button yang trigger modal/redirect), Edit Profil, Beranda
- User avatar (initial), nama, role, tombol logout

### Sidebar Admin
- Menu: Dashboard, Data Pengguna, Akun Admin
- User avatar, nama, "Administrator", tombol logout

---

## Seeder (`DatabaseSeeder.php`)

Buat data dummy berikut:
- 1 admin: `admin@silsilahku.com` / `admin123`
- 2 user demo: `demo@silsilahku.com` / `demo123` dan `siti@silsilahku.com` / `user123`

**Silsilah 1 — Keluarga Besar Santoso** (milik Budi, 9 anggota):
- Generasi 0: H. Santoso (L, 1945, Solo, PNS, pos_x:320, pos_y:60) + Hj. Mujiati (P, 1948, pos_x:510, pos_y:60)
- Generasi 1: Budi Santoso (L, 1972, Pengusaha, pos_x:130, pos_y:240) + Sri Wahyuni (P, 1975, Guru, pos_x:320, pos_y:240) + Eko Santoso (L, 1978, Dokter, pos_x:510, pos_y:240) + Rina Lestari (P, 1980, Apoteker, pos_x:700, pos_y:240)
- Generasi 2: Fajar (L, 2000, pos_x:80, pos_y:430) + Dewi (P, 2003, pos_x:270, pos_y:430) + Reza (L, 1999, Software Engineer, pos_x:460, pos_y:430)
- Relasi: kakek-nenek spouse, kakek→ayah parent, kakek→paman parent, nenek→ayah parent, nenek→paman parent, ayah-ibu spouse, paman-bibi spouse, ayah→fajar parent, ayah→dewi parent, ibu→fajar parent, ibu→dewi parent, paman→reza parent, bibi→reza parent, ayah-paman sibling

**Silsilah 2 — Keluarga Wahyuni** (milik Budi, 4 anggota, posisi tersebar di pos_x 220-510)

**Silsilah 3 — Keluarga Rahayu** (milik Siti, 5 anggota, pasangan + 3 anak, posisi tersebar)

**7 Testimoni** dengan rating 4-5 tentang fitur drag-drop, foto anggota, PDF, dll.

---

## Assets

- `public/images/logo.svg` — SVG pohon dengan gradasi biru→hijau dan hati merah di tengah
- `public/images/favicon.svg` — versi kecil dari logo

---

## Catatan Penting

1. Semua form AJAX menggunakan `fetch()` native + `FormData` atau JSON
2. Modal: `.modal-backdrop.open { opacity:1; pointer-events:all }` + klik backdrop = tutup + ESC = tutup
3. Konfirmasi hapus pakai SweetAlert2 `Swal.fire()` dengan `showCancelButton:true`
4. Flash success/error: `session('success')` dan `session('error')` → SweetAlert2 toast
5. Upload foto: `store('photos', 'public')` → accessor `photo_url` di model
6. `php artisan storage:link` wajib dijalankan
7. Seeder bisa dijalankan ulang setelah `php artisan migrate:fresh`
8. `pos_x` dan `pos_y` wajib ada di response JSON `getTreeData` untuk drag-drop berfungsi
9. `storeMember` memberi posisi default stagger: `pos_x = 60 + (count%5)*180`, `pos_y = 60 + floor(count/5)*210`

---

Hasilkan semua file dalam struktur folder Laravel lengkap beserta:
- Semua migration, model, controller, middleware, policy
- Semua Blade view (landing, auth, client, admin, layouts)
- `routes/web.php`, `bootstrap/app.php`, `AppServiceProvider.php`
- `DatabaseSeeder.php` dengan data dummy lengkap
- `composer.json` dengan dependency `barryvdh/laravel-dompdf`
- `README.md` dengan panduan instalasi

Kirim dalam satu file ZIP dengan struktur folder Laravel standar.
