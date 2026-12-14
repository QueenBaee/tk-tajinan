@extends('layouts.app', ['showBottomNav' => false])

@section('title', 'Login SIAKAD — TK PGRI 1 Tajinan')
@section('description', 'Login Sistem Informasi Akademik TK PGRI 1 Tajinan untuk wali murid, guru, dan admin.')

@section('content')
<main>

<section class="login-shell">
  <div style="width:100%;max-width:460px">
    <a class="back-link" href="{{ route('home') }}"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="11 18 5 12 11 6"/></svg> Kembali ke Beranda</a>
    <div class="login-card">
      <div class="login-logo">
        <span class="brand-mark" aria-hidden="true">TK<br>PGRI 1</span>
        <div>
          <span class="badge">SIAKAD Portal Resmi</span>
          <h1 style="font-size:1.6rem;margin-top:12px">TK PGRI 1 Tajinan</h1>
          <p class="small" style="margin:0">Masuk sesuai peran Anda untuk mengakses data akademik.</p>
        </div>
      </div>

      <div class="role-tabs" role="tablist" aria-label="Pilih peran login">
        <button class="role-tab" type="button" role="tab" aria-selected="false" data-role-tab="wali">Wali Murid</button>
        <button class="role-tab" type="button" role="tab" aria-selected="false" data-role-tab="guru">Guru</button>
        <button class="role-tab active" type="button" role="tab" aria-selected="true" data-role-tab="admin">Admin</button>
      </div>

      <form data-login-form novalidate>
        <div class="field">
          <label for="username" data-username-label>ID Petugas / Username Admin</label>
          <div class="input-wrap">
            <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c.9-3.8 4-6 8-6s7.1 2.2 8 6"/></svg>
            <input id="username" name="username" type="text" autocomplete="username" placeholder="Masukkan ID petugas" data-username-input required>
          </div>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <div class="input-wrap">
            <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" data-password-input required>
            <button class="pw-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi" aria-pressed="false"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
        </div>
        <div class="form-row">
          <label class="checkbox"><input type="checkbox" name="remember" checked> Ingat saya</label>
          <a href="#kontak">Lupa kata sandi?</a>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Masuk ke Sistem SIAKAD <svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg></button>
        <p class="login-notice" data-login-notice hidden tabindex="-1"><strong>Backend belum terhubung.</strong> Ini prototipe frontend — autentikasi Laravel (role Wali Murid / Guru / Admin) akan dihubungkan pada tahap backend.</p>
      </form>

      <p class="small center" style="margin-top:22px">Butuh bantuan akses? Hubungi admin sekolah via WhatsApp <strong>08xx-xxxx-xxxx</strong> (dummy).</p>
      <div class="trust-row">
        <span class="badge badge-outline"><svg class="" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><polyline points="9 12 11 14 15 10"/></svg> Koneksi Aman (SSL)</span>
        <span class="badge badge-outline">NPSN 20556781</span>
        <span class="badge badge-outline">Akreditasi B</span>
      </div>
    </div>
    <p class="small muted center" style="margin-top:22px">&copy; 2025 TK PGRI 1 Tajinan &bull; Jl. Raya Tajinan No. 45, Kabupaten Malang</p>
  </div>
</section>

</main>
@endsection
