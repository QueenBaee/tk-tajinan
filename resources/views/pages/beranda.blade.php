@extends('layouts.app')

@section('title', 'Beranda — TK PGRI 1 Tajinan')
@section('description', 'Portal resmi TK PGRI 1 Tajinan — pendidikan anak usia dini berkarakter, mandiri, dan berbudaya luhur di Tajinan, Kabupaten Malang.')

@section('content')
<main>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <div class="hero-meta">
        <span class="badge">TA 2024/2025 Semester Genap</span>
        <span class="badge badge-outline">NPSN 20556781</span>
        <span class="badge badge-amber">Akreditasi B</span>
      </div>
      <h1>Pendidikan Anak Usia Dini yang Berkarakter, Mandiri, dan Berbudaya Luhur</h1>
      <p class="lead">TK PGRI 1 Tajinan mendampingi anak usia 4–6 tahun belajar sambil bermain dalam lingkungan yang aman, hangat, dan terstruktur — selaras Kurikulum Merdeka PAUD.</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke SIAKAD <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></a>
        <a class="btn btn-outline" href="{{ route('profil') }}">Pelajari Profil Sekolah</a>
      </div>
      <p class="small muted">Senin–Jumat &bull; 07.30–10.30 WIB &bull; Tajinan, Kabupaten Malang</p>
    </div>
    <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Kegiatan belajar anak di sentra balok dan literasi">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Kegiatan belajar anak di sentra balok dan literasi</span>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="stat-strip" role="list" aria-label="Statistik sekolah">
      <div class="stat-card" role="listitem"><div class="num">3</div><div class="label">Rombongan Belajar</div></div>
      <div class="stat-card" role="listitem"><div class="num">65</div><div class="label">Siswa Aktif</div></div>
      <div class="stat-card" role="listitem"><div class="num">7</div><div class="label">Guru &amp; Staff</div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow">Tentang Kami</span>
    <h2>Belajar sambil bermain, tumbuh dengan karakter</h2>
    <p class="lead">Sejak 1985, TK PGRI 1 Tajinan menjadi rumah belajar pertama bagi anak-anak Tajinan dan sekitarnya. Tiga rombongan belajar — Kelompok Bermain, Kelompok A-Dahlia, dan Kelompok B-Melati — didampingi guru kelas dan guru pendamping di setiap kelompok.</p>
    <div class="grid grid-2" style="margin-top:32px">
      <article class="card card-hover">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20.5C6 16.5 3 13.3 3 9.6 3 6.9 5 5 7.6 5c1.7 0 3.4.9 4.4 2.4C13 5.9 14.7 5 16.4 5 19 5 21 6.9 21 9.6c0 3.7-3 6.9-9 10.9z"/></svg></div>
        <h3>Pembiasaan Karakter</h3>
        <p>Doa bersama, antre, berbagi, dan merapikan mainan dibiasakan setiap hari agar anak mandiri dan peduli sesama sejak dini.</p>
      </article>
      <article class="card card-hover">
        <div class="icon-badge amber"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="10" r="1" fill="currentColor"/><circle cx="12" cy="7.5" r="1" fill="currentColor"/><circle cx="15.5" cy="10" r="1" fill="currentColor"/><path d="M12 21c4 0 9-2.5 9-9"/></svg></div>
        <h3>Kreativitas &amp; Eksplorasi</h3>
        <p>Sentra balok, seni, dan bermain peran memberi ruang anak berimajinasi, memecahkan masalah, dan percaya diri tampil.</p>
      </article>
    </div>
    <div class="grid grid-3" style="margin-top:22px">
      <a class="card card-hover" href="{{ route('profil') }}">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 3 14.7 8.6 20.8 9.4 16.4 13.7 17.5 19.8 12 16.9 6.5 19.8 7.6 13.7 3.2 9.4 9.3 8.6"/></svg></div>
        <h3>Visi &amp; Misi</h3>
        <p>Arah dan nilai yang menjadi pegangan seluruh warga sekolah.</p>
        <strong>Lihat profil <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></strong>
      </a>
      <a class="card card-hover" href="{{ route('data-guru') }}">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><circle cx="17.5" cy="9" r="2.8"/><path d="M16 15.2c2.6.2 4.7 1.9 5.4 4.8"/></svg></div>
        <h3>Data Guru</h3>
        <p>Kenali kepala sekolah, guru kelas, dan guru pendamping anak Anda.</p>
        <strong>Lihat data guru <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></strong>
      </a>
      <a class="card card-hover" href="{{ route('jadwal') }}">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="16" y1="3" x2="16" y2="7"/></svg></div>
        <h3>Jadwal Kelas</h3>
        <p>Kegiatan mingguan terstruktur dari Senin sampai Jumat.</p>
        <strong>Lihat jadwal <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></strong>
      </a>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="ppdb-banner">
      <div>
        <span class="badge badge-outline">PPDB 2025/2026</span>
        <h2>Penerimaan Peserta Didik Baru Telah Dibuka</h2>
        <p>Pendaftaran Kelompok Bermain, Kelompok A, dan Kelompok B. Kuota terbatas untuk 3 rombongan belajar. Hubungi sekolah untuk informasi syarat dan jadwal observasi anak.</p>
      </div>
      <a class="btn btn-white" href="#kontak"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-8 8H4l-1 1V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></svg> Tanya via WhatsApp</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">
    <div>
      <span class="eyebrow">Dokumentasi</span>
      <h2>Sentra Balok &amp; Literasi</h2>
      <div class="placeholder ratio-32" role="img" aria-label="Placeholder foto: Sentra Balok & Literasi Ruang Kelas TK-A">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 3:2</strong>
      <span>Dokumentasi kegiatan resmi akan diperbarui — Sentra Balok & Literasi Ruang Kelas TK-A</span>
    </div>
      <p class="small muted" style="margin-top:12px">Foto kegiatan resmi sekolah akan ditampilkan di sini setelah dokumentasi tersedia.</p>
    </div>
    <div style="display:grid;gap:22px;align-content:start">
      <article class="card">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg></div>
        <h3>Jam Sekolah</h3>
        <div class="hours-row"><span>Senin – Jumat</span><strong>07.30 – 10.30 WIB</strong></div>
        <div class="hours-row"><span>Durasi belajar</span><strong>180 menit / hari</strong></div>
        <div class="hours-row"><span>Sabtu – Minggu</span><strong>Libur</strong></div>
      </article>
      <article class="card">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><polyline points="9 12 11 14 15 10"/></svg></div>
        <h3>Portal SIAKAD</h3>
        <p>Wali murid, guru, dan admin dapat masuk ke Sistem Informasi Akademik untuk melihat data dan perkembangan anak.</p>
        <a class="btn btn-primary" href="{{ route('login') }}">Login SIAKAD <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></a>
      </article>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <span class="eyebrow">Pengumuman</span>
    <h2>Info terbaru sekolah</h2>
    <div class="grid grid-3" style="margin-top:28px">
      <article class="card announce">
        <div class="announce-date"><div class="d">10</div><div class="m">Feb 2025</div></div>
        <div><h3>PPDB 2025/2026 Dibuka</h3><p class="small">Pendaftaran peserta didik baru gelombang pertama dibuka untuk KB, Kelompok A, dan Kelompok B.</p></div>
      </article>
      <article class="card announce">
        <div class="announce-date"><div class="d">24</div><div class="m">Feb 2025</div></div>
        <div><h3>Pertemuan Wali Murid</h3><p class="small">Sosialisasi program semester genap dan persiapan kegiatan puncak tema untuk seluruh wali murid.</p></div>
      </article>
      <article class="card announce">
        <div class="announce-date"><div class="d">03</div><div class="m">Mar 2025</div></div>
        <div><h3>Kegiatan Buah &amp; Nutrisi</h3><p class="small">Anak-anak belajar mengenal buah lokal dan pola makan sehat bersama guru pendamping.</p></div>
      </article>
    </div>
    <p class="small muted" style="margin-top:16px">Tanggal dan isi pengumuman adalah data dummy untuk prototipe.</p>
  </div>
</section>

</main>
@endsection
