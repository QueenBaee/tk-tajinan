// TK PGRI 1 Tajinan — public portal prototype interactions.
// Vanilla JS, no dependencies. In Laravel these become Alpine.js components
// or stay as a small Vite entry; behaviour contracts (data-*) stay the same.
(function () {
  'use strict';

  /* Mobile menu */
  var toggle = document.querySelector('[data-menu-toggle]');
  var nav = document.querySelector('[data-main-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* Generic chip filtering: [data-filter-group] buttons filter
     [data-filter-item] elements by their data-category / data-day value. */
  document.querySelectorAll('[data-filter-group]').forEach(function (group) {
    var targetSel = group.getAttribute('data-filter-target');
    var items = Array.prototype.slice.call(document.querySelectorAll(targetSel));
    var emptyNote = document.querySelector('[data-filter-empty]');
    group.querySelectorAll('[data-filter]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        group.querySelectorAll('[data-filter]').forEach(function (b) {
          b.classList.toggle('active', b === btn);
          b.setAttribute('aria-pressed', String(b === btn));
        });
        var value = btn.getAttribute('data-filter');
        var visible = 0;
        items.forEach(function (item) {
          var cats = (item.getAttribute('data-category') || '').split(/\s+/);
          var show = value === 'semua' || cats.indexOf(value) !== -1;
          item.hidden = !show;
          if (show) visible++;
        });
        if (emptyNote) emptyNote.hidden = visible !== 0;
      });
    });
  });

  /* Login role tabs */
  var roleTabs = document.querySelectorAll('[data-role-tab]');
  var usernameLabel = document.querySelector('[data-username-label]');
  var usernameInput = document.querySelector('[data-username-input]');
  var roleConfig = {
    wali:  { label: 'Nomor WhatsApp / NIS Anak', placeholder: 'Contoh: 08xx-xxxx-xxxx' },
    guru:  { label: 'Username Guru',             placeholder: 'Masukkan username guru' },
    admin: { label: 'ID Petugas / Username Admin', placeholder: 'Masukkan ID petugas' }
  };
  roleTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      roleTabs.forEach(function (t) {
        t.classList.toggle('active', t === tab);
        t.setAttribute('aria-selected', String(t === tab));
      });
      var cfg = roleConfig[tab.getAttribute('data-role-tab')];
      if (cfg && usernameLabel && usernameInput) {
        usernameLabel.textContent = cfg.label;
        usernameInput.placeholder = cfg.placeholder;
        usernameInput.focus();
      }
    });
  });

  /* Show / hide password */
  var pwToggle = document.querySelector('[data-password-toggle]');
  var pwInput = document.querySelector('[data-password-input]');
  if (pwToggle && pwInput) {
    pwToggle.addEventListener('click', function () {
      var show = pwInput.type === 'password';
      pwInput.type = show ? 'text' : 'password';
      pwToggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      pwToggle.setAttribute('aria-pressed', String(show));
    });
  }

  /* Dummy login submit — backend (Laravel auth) not connected yet */
  var loginForm = document.querySelector('[data-login-form]');
  var loginNotice = document.querySelector('[data-login-notice]');
  if (loginForm && loginNotice) {
    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();
      loginNotice.hidden = false;
      loginNotice.focus();
    });
  }

  /* Dummy download buttons (jadwal PDF etc.) */
  document.querySelectorAll('[data-dummy-download]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var note = document.querySelector('[data-download-note]');
      if (note) { note.hidden = false; note.focus(); }
    });
  });
})();
