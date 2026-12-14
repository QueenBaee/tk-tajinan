<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
<meta name="description" content="@yield('description')">
<link rel="stylesheet" href="{{ asset('assets/styles.css') }}">
</head>
<body @if($showBottomNav ?? true) class="has-bottom-nav" @endif>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="TK PGRI 1 Tajinan — Beranda">
      <span class="brand-mark" aria-hidden="true">TK<br>PGRI 1</span>
      <span class="brand-text"><strong>TK PGRI 1 TAJINAN</strong><span>Sistem Informasi &amp; Akademik Sekolah</span></span>
    </a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-label="Buka menu navigasi"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg></button>
    <nav class="main-nav" data-main-nav aria-label="Navigasi utama">
      <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a><a href="{{ route('profil') }}" @class(['active' => request()->routeIs('profil')]) @if(request()->routeIs('profil')) aria-current="page" @endif>Profil &amp; Visi Misi</a><a href="{{ route('data-guru') }}" @class(['active' => request()->routeIs('data-guru')]) @if(request()->routeIs('data-guru')) aria-current="page" @endif>Data Guru</a><a href="{{ route('jadwal') }}" @class(['active' => request()->routeIs('jadwal')]) @if(request()->routeIs('jadwal')) aria-current="page" @endif>Jadwal Kegiatan</a>
      <a class="nav-login" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Login SIAKAD</a>
    </nav>
    <a class="btn btn-primary header-cta" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current=\"page\" @endif><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Login SIAKAD</a>
  </div>
</header>
@yield('content')
<footer class="site-footer" id="kontak">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand"><span class="brand-mark" aria-hidden="true">TK<br>PGRI 1</span>TK PGRI 1 TAJINAN</div>
        <p>Pendidikan Anak Usia Dini yang berkarakter, mandiri, dan berbudaya luhur, di bawah naungan YPLP PGRI Kabupaten Malang.</p>
        <ul>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.8"/></svg> Jl. Raya Tajinan No. 45, Tajinan, Kabupaten Malang, Jawa Timur</li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg> 08xx-xxxx-xxxx (dummy)</li>
          <li><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg> info@@tkpgri1tajinan.sch.id (dummy)</li>
        </ul>
      </div>
      <nav aria-label="Tautan cepat">
        <h3>Tautan Cepat</h3>
        <ul>
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li><a href="{{ route('profil') }}">Profil &amp; Visi Misi</a></li>
          <li><a href="{{ route('data-guru') }}">Data Guru</a></li>
          <li><a href="{{ route('jadwal') }}">Jadwal Kegiatan</a></li>
          <li><a href="{{ route('login') }}">Login SIAKAD</a></li>
        </ul>
      </nav>
      <div>
        <h3>Legalitas</h3>
        <ul>
          <li>NPSN: 20556781</li>
          <li>Akreditasi: B</li>
          <li>Yayasan: YPLP PGRI Kabupaten Malang</li>
          <li>Berdiri sejak 1985</li>
          <li>Kurikulum Merdeka PAUD</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; 2025 TK PGRI 1 Tajinan. Seluruh hak cipta dilindungi.</span>
      <span>TA 2024/2025 Semester Genap</span>
    </div>
  </div>
</footer>
@if($showBottomNav ?? true)
<nav class="bottom-nav" aria-label="Navigasi bawah"><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 9.5V21h14V9.5"/></svg><span>Beranda</span></a><a href="{{ route('profil') }}" @class(['active' => request()->routeIs('profil')]) @if(request()->routeIs('profil')) aria-current="page" @endif><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/></svg><span>Profil</span></a><a href="{{ route('jadwal') }}" @class(['active' => request()->routeIs('jadwal')]) @if(request()->routeIs('jadwal')) aria-current="page" @endif><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="16" y1="3" x2="16" y2="7"/></svg><span>Kegiatan</span></a><a href="#kontak"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg><span>Kontak</span></a></nav>
@endif
<script src="{{ asset('assets/app.js') }}" defer></script>
</body>
</html>
