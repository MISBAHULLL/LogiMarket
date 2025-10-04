## Boilerplate Login & Sign Up (Laravel + React in Vite)

Ini adalah boilerplate fullstack sederhana untuk alur otentikasi:
- Email OTP verification (kode 6 digit) untuk aktivasi akun
- Login password + Social Login (Google via Socialite)
- Redirect dashboard berdasarkan role (admin/vendor/user) atau fallback ADMIN_EMAIL saat kolom role belum ada

Struktur sudah dirapikan menjadi satu aplikasi Laravel di `fullstack-app/`.
React diintegrasikan melalui Vite di `resources/js` dan di-mount ke Blade view `resources/views/app.blade.php` (akses via `/app`).

### Cara Menjalankan (Lokal)

1) Siapkan environment
- Duplikasi `.env.example` ke `.env` dan sesuaikan DB/MAIL/GOOGLE_CLIENT_ID dsb.
- Generate key: `php artisan key:generate`

2) Install dependencies
- PHP: `composer install`
- Node: `npm install`

3) Jalankan development server
- Assets (Vite): `npm run dev`
- Laravel: `php artisan serve --port=3090`

4) Akses
- Web auth: `http://127.0.0.1:3090/login`
- React app: `http://127.0.0.1:3090/app`

### Fitur yang Ada
- Registrasi: kirim OTP ke email, verifikasi di halaman `/email/verify-code`
- Login: password atau Google OAuth (account picker)
- Dashboard: redirect sesuai role atau fallback ADMIN_EMAIL saat kolom role tidak tersedia
- Vendor/Admin pages dengan middleware role (toleran jika kolom role belum ada)

### Struktur Direktori Singkat
- `app/` Controllers, Models, Middleware, Mail, Providers
- `resources/` Blade views, CSS, JS (React entry di `resources/js/main.tsx`)
- `routes/web.php` Route web, termasuk `/app/{any?}` untuk SPA React
- `routes/api.php` API endpoints (auth, OTP)
- `docs/` Setup & dokumentasi (AUTH_SETUP, EMAIL_SETUP, dsb.)

### Catatan Migrasi Role
Aplikasi toleran saat kolom `users.role` belum ada. Jika Anda ingin standarisasi:
- Tambah kolom role (gunakan migrasi yang tersedia) atau
- Hapus referensi role dan pakai fallback `ADMIN_EMAIL` sepenuhnya

### Build Production
- `npm run build` (menghasilkan assets ke `public/build`)
- Deploy web root ke `public/`

### Lisensi
MIT
