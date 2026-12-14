# TK PGRI 1 Tajinan — Paket Konversi Blade

Paket ini adalah hasil konversi frontend statis 5 halaman (Beranda, Profil,
Data Guru, Jadwal Kegiatan, Login SIAKAD) ke Blade untuk project Laravel 13
di `C:\Users\user\Herd\tk-tajinan-app`. CSS/JS vanilla yang sama dipakai
apa adanya — tanpa Tailwind, tanpa Vite, tanpa dependency tambahan.

## Cara pasang

1. Extract isi zip ini **langsung ke root project**
   `C:\Users\user\Herd\tk-tajinan-app`, timpa file yang sama kalau ditanya.
   Isi zip sudah berada di root zip (tanpa folder pembungkus), jadi hasil
   extract langsung membentuk `routes/`, `resources/views/`, dan
   `public/assets/` di tempat yang benar.
2. **Perhatian: `routes/web.php` ikut tertimpa.** Route bawaan Laravel
   (halaman welcome) diganti 5 route portal publik paket ini. Itu memang
   disengaja untuk project baru ini; file `resources/views/welcome.blade.php`
   bawaan tidak dihapus, hanya tidak lagi dipakai.
3. Di CMD, dari folder project, bersihkan cache view:

   ```cmd
   php artisan view:clear
   ```

4. Buka di browser (Herd):

   - http://tk-tajinan-app.test/ — Beranda
   - http://tk-tajinan-app.test/profil — Profil & Visi Misi
   - http://tk-tajinan-app.test/data-guru — Data Guru (filter kategori berfungsi)
   - http://tk-tajinan-app.test/jadwal — Jadwal Kegiatan (filter hari berfungsi)
   - http://tk-tajinan-app.test/login — Login SIAKAD

## Catatan

- **Login masih dummy / belum terhubung backend.** Tab peran
  (Wali Murid / Guru / Admin) dan show/hide password berfungsi di sisi
  frontend, tapi submit belum mengautentikasi apa pun. Autentikasi dan
  panel SIAKAD (Filament) adalah tahap berikutnya.
- **Placeholder foto dipertahankan** apa adanya: semua area gambar adalah
  blok placeholder berlabel, tidak ada foto AI/stok. Ganti dengan foto asli
  sekolah saat sudah tersedia.
- Data guru, jadwal, kontak, dan legalitas masih data dummy dari prototipe
  statis — sesuaikan dengan data resmi sekolah sebelum go-live.
- Asset dimuat dari `public/assets/styles.css` dan `public/assets/app.js`
  lewat helper `asset()`. Tidak perlu `npm install` atau build step.
