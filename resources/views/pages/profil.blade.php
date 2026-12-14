@extends('layouts.app')

@section('title', 'Profil & Visi Misi — TK PGRI 1 Tajinan')
@section('description', 'Profil, visi, misi, identitas resmi, dan fasilitas TK PGRI 1 Tajinan, NPSN 20556781, Akreditasi B.')

@section('content')
<main>

<section class="hero">
  <div class="container">
    <div class="hero-meta">
      <span class="badge"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><polyline points="9 12 11 14 15 10"/></svg> Terverifikasi Dapodik PAUD</span>
      <span class="badge badge-outline">NPSN 20556781</span>
    </div>
    <h1>Profil &amp; Visi Misi</h1>
    <p class="lead">Identitas resmi TK PGRI 1 Tajinan — satuan pendidikan anak usia dini di bawah YPLP PGRI Kabupaten Malang, terakreditasi B dan terdata pada Dapodik PAUD.</p>
    <div class="grid grid-4" style="margin-top:36px">
      <div class="stat-card fact-card"><div class="num">1985</div><div class="label">Tahun Berdiri</div></div>
      <div class="stat-card fact-card"><div class="num">B</div><div class="label">Akreditasi</div></div>
      <div class="stat-card fact-card"><div class="num">A &amp; B</div><div class="label">Kelompok Kelas</div></div>
      <div class="stat-card fact-card"><div class="num">YPLP PGRI</div><div class="label">Kabupaten Malang</div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid-2">
    <div>
      <span class="eyebrow">Identitas Sekolah</span>
      <h2>Data resmi satuan pendidikan</h2>
      <div class="table-wrap">
        <table class="identity-table">
          <caption class="muted small">Sumber: data dummy prototipe, sesuaikan dengan Dapodik</caption>
          <tbody>
            <tr><th scope="row">Nama Sekolah</th><td>TK PGRI 1 Tajinan</td></tr>
            <tr><th scope="row">NPSN</th><td>20556781</td></tr>
            <tr><th scope="row">Akreditasi</th><td>B</td></tr>
            <tr><th scope="row">Yayasan</th><td>YPLP PGRI Kabupaten Malang</td></tr>
            <tr><th scope="row">Tahun Berdiri</th><td>1985</td></tr>
            <tr><th scope="row">Alamat</th><td>Jl. Raya Tajinan No. 45, Tajinan, Kabupaten Malang, Jawa Timur</td></tr>
            <tr><th scope="row">Telepon / WhatsApp</th><td>08xx-xxxx-xxxx (dummy)</td></tr>
            <tr><th scope="row">Email</th><td>info@@tkpgri1tajinan.sch.id (dummy)</td></tr>
            <tr><th scope="row">Jam Layanan</th><td>Senin–Jumat, 07.30–10.30 WIB</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div>
      <span class="eyebrow">Sejarah</span>
      <h2>Berdiri sejak 1985</h2>
      <div class="placeholder ratio-32" role="img" aria-label="Placeholder foto: Arsip foto gedung sekolah tempo dulu">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 3:2</strong>
      <span>Foto Belum Tersedia — Arsip foto gedung sekolah tempo dulu</span>
    </div>
      <p style="margin-top:18px">TK PGRI 1 Tajinan berdiri pada tahun 1985 untuk menjawab kebutuhan pendidikan anak usia dini masyarakat Tajinan. Selama hampir empat dekade, sekolah ini mendampingi ribuan anak memasuki jenjang sekolah dasar dengan bekal karakter, kemandirian, dan kecintaan belajar.</p>
      <p>Saat ini sekolah melayani 65 siswa dalam 3 rombongan belajar — Kelompok Bermain, Kelompok A-Dahlia, dan Kelompok B-Melati — dengan 7 guru dan staff.</p>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="vision-panel">
      <span class="eyebrow" style="color:#f5c66b">Visi Sekolah</span>
      <h2>Terwujudnya anak usia dini yang berkarakter, mandiri, cerdas, dan berbudaya luhur</h2>
      <p>Visi ini menjadi arah seluruh program pembelajaran dan pembiasaan di TK PGRI 1 Tajinan, selaras dengan profil pelajar Pancasila pada Kurikulum Merdeka PAUD.</p>
      <div class="chip-row" style="margin-top:22px">
        <span class="badge">Berkarakter</span><span class="badge">Mandiri</span>
        <span class="badge">Cerdas</span><span class="badge">Berbudaya Luhur</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow">Misi Sekolah</span>
    <h2>Empat pilar misi kami</h2>
    <div class="misi-list" style="margin-top:32px">
      <article class="card misi-item"><div class="misi-num">1</div><div><h3>Pembelajaran Bermakna</h3><p>Menyelenggarakan pembelajaran tematik yang menyenangkan dan sesuai tahap perkembangan anak usia 4–6 tahun.</p></div></article>
      <article class="card misi-item"><div class="misi-num">2</div><div><h3>Pembiasaan Karakter</h3><p>Membiasakan nilai religius, disiplin, tanggung jawab, dan kepedulian melalui kegiatan harian yang konsisten.</p></div></article>
      <article class="card misi-item"><div class="misi-num">3</div><div><h3>Kemitraan Orang Tua</h3><p>Melibatkan wali murid sebagai mitra utama dalam memantau dan mendukung perkembangan anak di rumah dan sekolah.</p></div></article>
      <article class="card misi-item"><div class="misi-num">4</div><div><h3>Lingkungan Aman &amp; Sehat</h3><p>Menyediakan sarana bermain dan belajar yang aman, bersih, dan ramah anak dengan standar layanan yang terjaga.</p></div></article>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <span class="eyebrow">Fasilitas</span>
    <h2>Sarana pendukung belajar anak</h2>
    <div class="grid grid-3" style="margin-top:30px">
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Ruang kelas Kelompok A dan B dengan sentra belajar">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Ruang kelas Kelompok A dan B dengan sentra belajar</span>
    </div>
        <h3 style="margin-top:18px">Ruang Kelas</h3>
        <p class="small">Ruang kelas Kelompok A dan B dengan sentra belajar.</p>
      </article>
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Playground luar ruang yang aman untuk motorik kasar">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Playground luar ruang yang aman untuk motorik kasar</span>
    </div>
        <h3 style="margin-top:18px">Area Bermain</h3>
        <p class="small">Playground luar ruang yang aman untuk motorik kasar.</p>
      </article>
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Sudut literasi dengan buku cerita bergambar">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Sudut literasi dengan buku cerita bergambar</span>
    </div>
        <h3 style="margin-top:18px">Pojok Baca</h3>
        <p class="small">Sudut literasi dengan buku cerita bergambar.</p>
      </article>
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Toilet anak dan area cuci tangan">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Toilet anak dan area cuci tangan</span>
    </div>
        <h3 style="margin-top:18px">Sanitasi</h3>
        <p class="small">Toilet anak dan area cuci tangan.</p>
      </article>
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Ruang Usaha Kesehatan Sekolah">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Ruang Usaha Kesehatan Sekolah</span>
    </div>
        <h3 style="margin-top:18px">UKS</h3>
        <p class="small">Ruang Usaha Kesehatan Sekolah.</p>
      </article>
      <article class="card card-hover">
        <div class="placeholder ratio-43" role="img" aria-label="Placeholder foto: Ruang guru dan administrasi sekolah">
      <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg><strong>Placeholder Foto &bull; 4:3</strong>
      <span>Foto Belum Tersedia — Ruang guru dan administrasi sekolah</span>
    </div>
        <h3 style="margin-top:18px">Ruang Guru</h3>
        <p class="small">Ruang guru dan administrasi sekolah.</p>
      </article>
    </div>
    <div class="consult-banner" style="margin-top:36px">
      <div>
        <h3 style="margin-bottom:.3em">Ingin melihat langsung?</h3>
        <p>Kunjungi sekolah pada jam layanan atau hubungi kami untuk jadwal observasi dan konsultasi PPDB.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn-primary" href="{{ route('data-guru') }}">Data Guru</a>
        <a class="btn btn-outline" href="{{ route('jadwal') }}">Jadwal Kegiatan</a>
      </div>
    </div>
  </div>
</section>

</main>
@endsection
