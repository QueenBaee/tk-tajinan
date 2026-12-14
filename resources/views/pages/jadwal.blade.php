@extends('layouts.app')

@section('title', 'Jadwal Kegiatan — TK PGRI 1 Tajinan')
@section('description', 'Jadwal kegiatan mingguan TK PGRI 1 Tajinan, Senin–Jumat pukul 07.30–10.30 WIB.')

@section('content')
<main>

<section class="hero">
  <div class="container">
    <div class="hero-meta">
      <span class="badge">TA 2024/2025 Semester Genap</span>
      <span class="badge badge-outline">Kurikulum Merdeka PAUD</span>
    </div>
    <h1>Jadwal Kegiatan</h1>
    <p class="lead">Jadwal mingguan terstruktur TK PGRI 1 Tajinan. Setiap hari dirancang seimbang antara pembelajaran tematik, pembiasaan karakter, bermain, dan istirahat.</p>
    <div class="hero-cta">
      <button class="btn btn-primary" type="button" data-dummy-download><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12"/><polyline points="6 11 12 17 18 11"/><path d="M4 21h16"/></svg> Unduh Jadwal Kegiatan PDF Resmi</button>
    </div>
    <p class="login-notice" data-download-note hidden tabindex="-1">Unduhan PDF belum terhubung — berkas resmi akan tersedia setelah backend SIAKAD aktif. (Prototipe frontend)</p>
    <div class="grid grid-4" style="margin-top:36px">
      <div class="stat-card fact-card"><div class="num">Sen–Jum</div><div class="label">Hari Belajar</div></div>
      <div class="stat-card fact-card"><div class="num">07.30–10.30</div><div class="label">WIB, Jam Sekolah</div></div>
      <div class="stat-card fact-card"><div class="num">180</div><div class="label">Menit / Hari</div></div>
      <div class="stat-card fact-card"><div class="num">3</div><div class="label">Rombongan Belajar</div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow">Jadwal Mingguan Terstruktur</span>
    <h2>Kegiatan Senin sampai Jumat</h2>
    <p class="lead">Gunakan filter hari untuk melihat kegiatan pada hari tertentu. Kelompok: KB (Kelompok Bermain), A-Dahlia, dan B-Melati.</p>
    <div class="chip-row" data-filter-group data-filter-target="[data-filter-item]" role="group" aria-label="Filter hari jadwal" style="margin:26px 0">
      <button class="chip active" type="button" data-filter="semua" aria-pressed="true">Semua Hari</button>
      <button class="chip" type="button" data-filter="senin" aria-pressed="false">Senin</button>
      <button class="chip" type="button" data-filter="selasa" aria-pressed="false">Selasa</button>
      <button class="chip" type="button" data-filter="rabu" aria-pressed="false">Rabu</button>
      <button class="chip" type="button" data-filter="kamis" aria-pressed="false">Kamis</button>
      <button class="chip" type="button" data-filter="jumat" aria-pressed="false">Jumat</button>
    </div>
    <div class="table-wrap" tabindex="0" aria-label="Tabel jadwal kegiatan mingguan, dapat digeser horizontal">
      <table>
        <caption>Jadwal kegiatan mingguan TK PGRI 1 Tajinan</caption>
        <thead><tr><th scope="col">Hari</th><th scope="col">Waktu (WIB)</th><th scope="col">Kelompok</th><th scope="col">Kegiatan</th><th scope="col">Tujuan Karakter</th></tr></thead>
        <tbody>
          <tr data-filter-item data-category="senin">
            <td class="day-tag">Senin</td><td>07.30–08.00</td><td>Semua Rombel</td>
            <td>Upacara bendera &amp; doa pagi</td><td>Nasionalisme, disiplin</td>
          </tr>
          <tr data-filter-item data-category="senin">
            <td class="day-tag">Senin</td><td>08.00–09.15</td><td>KB / A / B</td>
            <td>Pembelajaran tematik di sentra</td><td>Kognitif, bahasa</td>
          </tr>
          <tr data-filter-item data-category="senin">
            <td class="day-tag">Senin</td><td>09.15–09.45</td><td>Semua Rombel</td>
            <td>Istirahat &amp; makan bekal sehat</td><td>Kemandirian, kesehatan</td>
          </tr>
          <tr data-filter-item data-category="senin">
            <td class="day-tag">Senin</td><td>09.45–10.30</td><td>KB / A / B</td>
            <td>Circle time &amp; refleksi hari</td><td>Sosial-emosional</td>
          </tr>
          <tr data-filter-item data-category="selasa">
            <td class="day-tag">Selasa</td><td>07.30–08.00</td><td>Semua Rombel</td>
            <td>Pembiasaan karakter &amp; doa pagi</td><td>Religius, tanggung jawab</td>
          </tr>
          <tr data-filter-item data-category="selasa">
            <td class="day-tag">Selasa</td><td>08.00–09.15</td><td>KB / A / B</td>
            <td>Bermain kognitif &amp; sentra balok</td><td>Logika, pemecahan masalah</td>
          </tr>
          <tr data-filter-item data-category="selasa">
            <td class="day-tag">Selasa</td><td>09.15–09.45</td><td>Semua Rombel</td>
            <td>Buah &amp; nutrisi bersama</td><td>Pola hidup sehat</td>
          </tr>
          <tr data-filter-item data-category="selasa">
            <td class="day-tag">Selasa</td><td>09.45–10.30</td><td>A-Dahlia / B-Melati</td>
            <td>Seni &amp; kreativitas</td><td>Motorik halus, ekspresi</td>
          </tr>
          <tr data-filter-item data-category="rabu">
            <td class="day-tag">Rabu</td><td>07.30–08.15</td><td>A-Dahlia / B-Melati</td>
            <td>Sholat Dhuha &amp; hafalan doa harian</td><td>Religius</td>
          </tr>
          <tr data-filter-item data-category="rabu">
            <td class="day-tag">Rabu</td><td>08.15–09.15</td><td>KB / A / B</td>
            <td>Pembelajaran tematik &amp; literasi</td><td>Bahasa, pra-membaca</td>
          </tr>
          <tr data-filter-item data-category="rabu">
            <td class="day-tag">Rabu</td><td>09.15–09.45</td><td>Semua Rombel</td>
            <td>Istirahat &amp; bermain bebas</td><td>Sosial, kemandirian</td>
          </tr>
          <tr data-filter-item data-category="rabu">
            <td class="day-tag">Rabu</td><td>09.45–10.30</td><td>Semua Rombel</td>
            <td>Motorik kasar di area bermain</td><td>Fisik-motorik</td>
          </tr>
          <tr data-filter-item data-category="kamis">
            <td class="day-tag">Kamis</td><td>07.30–08.00</td><td>Semua Rombel</td>
            <td>Pembiasaan karakter &amp; doa pagi</td><td>Disiplin, peduli</td>
          </tr>
          <tr data-filter-item data-category="kamis">
            <td class="day-tag">Kamis</td><td>08.00–09.15</td><td>KB / A / B</td>
            <td>Pembelajaran tematik di sentra</td><td>Kognitif, sains sederhana</td>
          </tr>
          <tr data-filter-item data-category="kamis">
            <td class="day-tag">Kamis</td><td>09.15–09.45</td><td>Semua Rombel</td>
            <td>Istirahat &amp; makan bekal sehat</td><td>Kesehatan, kemandirian</td>
          </tr>
          <tr data-filter-item data-category="kamis">
            <td class="day-tag">Kamis</td><td>09.45–10.30</td><td>KB / A / B</td>
            <td>Circle time, cerita &amp; lagu</td><td>Bahasa, percaya diri</td>
          </tr>
          <tr data-filter-item data-category="jumat">
            <td class="day-tag">Jumat</td><td>07.30–08.15</td><td>Semua Rombel</td>
            <td>Jumat bersih &amp; senam pagi</td><td>Kebersihan, fisik-motorik</td>
          </tr>
          <tr data-filter-item data-category="jumat">
            <td class="day-tag">Jumat</td><td>08.15–09.00</td><td>A-Dahlia / B-Melati</td>
            <td>Sholat Dhuha &amp; kegiatan keagamaan</td><td>Religius</td>
          </tr>
          <tr data-filter-item data-category="jumat">
            <td class="day-tag">Jumat</td><td>09.00–09.45</td><td>Semua Rombel</td>
            <td>Jumat berbagi &amp; buah nutrisi</td><td>Kepedulian, berbagi</td>
          </tr>
          <tr data-filter-item data-category="jumat">
            <td class="day-tag">Jumat</td><td>09.45–10.30</td><td>KB / A / B</td>
            <td>Bermain peran &amp; penutup pekan</td><td>Sosial-emosional</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="empty-note card" data-filter-empty hidden style="margin-top:18px">Tidak ada kegiatan pada hari ini.</p>

    <div class="grid grid-2" style="margin-top:30px">
      <article class="card">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5"/><circle cx="17.5" cy="9" r="2.8"/><path d="M16 15.2c2.6.2 4.7 1.9 5.4 4.8"/></svg></div>
        <h3>Penjemputan Anak</h3>
        <p>Anak dijemput pukul 10.30 WIB oleh orang tua atau wali yang terdaftar. Mohon informasikan ke guru kelas apabila penjemput berganti.</p>
      </article>
      <article class="card">
        <div class="icon-badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><polyline points="9 12 11 14 15 10"/></svg></div>
        <h3>Dokumen Resmi</h3>
        <p>Jadwal ini merupakan ringkasan publik. Rincian RPPM dan RPPH per rombongan belajar dikelola guru melalui SIAKAD dan diverifikasi kepala sekolah.</p>
      </article>
    </div>
  </div>
</section>

</main>
@endsection
