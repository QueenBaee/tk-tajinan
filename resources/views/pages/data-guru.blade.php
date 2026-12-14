@extends('layouts.app')

@section('title', 'Data Guru — TK PGRI 1 Tajinan')
@section('description', 'Data guru dan staff TK PGRI 1 Tajinan — kepala sekolah, guru kelas, guru pendamping, dan administrasi.')

@section('content')
<main>

<section class="hero">
  <div class="container">
    <div class="hero-meta">
      <span class="badge">7 Staff Aktif</span>
      <span class="badge badge-outline">TA 2024/2025 Semester Genap</span>
    </div>
    <h1>Data Guru &amp; Staff</h1>
    <p class="lead">Kepala sekolah, guru kelas, guru pendamping, dan staff administrasi yang mendampingi 65 siswa TK PGRI 1 Tajinan setiap hari.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="chip-row" data-filter-group data-filter-target="[data-filter-item]" role="group" aria-label="Filter kategori guru" style="margin-bottom:30px">
      <button class="chip active" type="button" data-filter="semua" aria-pressed="true">Semua Staff (7)</button>
      <button class="chip" type="button" data-filter="kepala-sekolah" aria-pressed="false">Kepala Sekolah (1)</button>
      <button class="chip" type="button" data-filter="guru-kelas" aria-pressed="false">Guru Kelas (3)</button>
      <button class="chip" type="button" data-filter="pendamping-admin" aria-pressed="false">Pendamping &amp; Administrasi (3)</button>
    </div>

    <article class="card principal-card" data-filter-item data-category="kepala-sekolah" style="margin-bottom:22px">
      <div style="text-align:center">
        <span class="avatar lg c1" aria-hidden="true">NM</span>
        <p class="small muted" style="margin-top:12px">Foto belum tersedia</p>
      </div>
      <div>
        <span class="badge badge-amber">Kepala Sekolah</span>
        <h2 style="margin-top:12px">Nur Milatul Islamiyah, S.Pd.AUD.</h2>
        <p>Memimpin penyelenggaraan pendidikan dan layanan TK PGRI 1 Tajinan, memastikan setiap anak belajar dalam lingkungan yang aman, hangat, dan bermakna.</p>
        <blockquote>&ldquo;Setiap anak adalah bintang dengan cahayanya sendiri. Tugas kami memastikan cahaya itu tumbuh dengan karakter dan kegembiraan.&rdquo;</blockquote>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>Kualifikasi: S1 Pendidikan Anak Usia Dini (S.Pd.AUD.)</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Jam konsultasi wali murid: Senin–Jumat, 10.30–11.30 WIB</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-8 8H4l-1 1V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></svg><span>WhatsApp sekolah: 08xx-xxxx-xxxx (dummy)</span></li>
        </ul>
      </div>
    </article>

    <div class="grid grid-3">
      <article class="card card-hover teacher-card" data-filter-item data-category="guru-kelas">
        <div class="teacher-head">
          <span class="avatar c2" aria-hidden="true">RP</span>
          <div><h3>Ratna Prameswari, S.Pd.</h3><span class="teacher-role">Guru Kelas — Kelompok A-Dahlia</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>S1 Pendidikan Anak Usia Dini</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Wali kelas Kelompok A, penyusun RPPM/RPPH tematik.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
      <article class="card card-hover teacher-card" data-filter-item data-category="pendamping-admin">
        <div class="teacher-head">
          <span class="avatar c3" aria-hidden="true">FH</span>
          <div><h3>Fitri Handayani</h3><span class="teacher-role">Guru Pendamping — Kelompok A-Dahlia</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>D3 Pendidikan Anak Usia Dini</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Mendampingi kegiatan sentra dan pembiasaan harian Kelompok A.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
      <article class="card card-hover teacher-card" data-filter-item data-category="guru-kelas">
        <div class="teacher-head">
          <span class="avatar c4" aria-hidden="true">MK</span>
          <div><h3>Maya Kusuma, S.Pd.</h3><span class="teacher-role">Guru Kelas — Kelompok B-Melati</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>S1 Pendidikan Anak Usia Dini</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Wali kelas Kelompok B, persiapan transisi ke sekolah dasar.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
      <article class="card card-hover teacher-card" data-filter-item data-category="pendamping-admin">
        <div class="teacher-head">
          <span class="avatar c5" aria-hidden="true">AR</span>
          <div><h3>Ani Rahmawati</h3><span class="teacher-role">Guru Pendamping — Kelompok B-Melati</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>S1 Psikologi</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Mendampingi asesmen perkembangan dan kegiatan bermain Kelompok B.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
      <article class="card card-hover teacher-card" data-filter-item data-category="guru-kelas">
        <div class="teacher-head">
          <span class="avatar c6" aria-hidden="true">DP</span>
          <div><h3>Dimas Prasetyo, S.Sn.</h3><span class="teacher-role">Guru Seni &amp; Kreativitas</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>S1 Seni Rupa</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Mengampu kegiatan seni, musik, dan gerak untuk seluruh rombel.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
      <article class="card card-hover teacher-card" data-filter-item data-category="pendamping-admin">
        <div class="teacher-head">
          <span class="avatar c7" aria-hidden="true">RF</span>
          <div><h3>Rizky Firmansyah</h3><span class="teacher-role">Administrasi &amp; Operator SIAKAD</span></div>
        </div>
        <ul class="meta-list">
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="6"/><polyline points="8.5 14 7 22 12 19 17 22 15.5 14"/></svg><span>S1 Sistem Informasi</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Mengelola data Dapodik, SIAKAD, dan layanan administrasi wali murid.</span></li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg><span>Konsultasi: Senin–Jumat, 10.30–11.30 WIB</span></li>
        </ul>
        <span class="badge badge-outline" style="align-self:flex-start;margin-top:12px">Nama dummy prototipe</span>
      </article>
    </div>
    <p class="empty-note card" data-filter-empty hidden>Tidak ada staff pada kategori ini.</p>

    <div class="consult-banner" style="margin-top:36px">
      <div>
        <h3 style="margin-bottom:.3em">Konsultasi perkembangan anak</h3>
        <p>Wali murid dapat berkonsultasi dengan guru kelas setelah jam belajar. Buat janji melalui WhatsApp sekolah agar guru dapat menyiapkan catatan perkembangan anak.</p>
      </div>
      <a class="btn btn-primary" href="#kontak"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-8 8H4l-1 1V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></svg> Hubungi Sekolah</a>
    </div>
  </div>
</section>

</main>
@endsection
