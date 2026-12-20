// Menunggu seluruh DOM siap sebelum memasang interaksi
document.addEventListener('DOMContentLoaded', () => {

  // ---------- 1. Menu mobile (buka/tutup) ----------
  const toggle = document.getElementById('nav-toggle');   // tombol hamburger
  const panel = document.getElementById('nav-panel');     // panel menu mobile
  if (toggle && panel) {
    toggle.addEventListener('click', () => {
      const open = panel.classList.toggle('hidden') === false; // true jika sekarang terbuka
      toggle.setAttribute('aria-expanded', String(open));      // info untuk screen reader
    });
  }

  // ---------- 2. Filter kategori di halaman menu ----------
  const chips = document.querySelectorAll('[data-filter]');     // semua tombol filter
  const items = document.querySelectorAll('[data-category]');   // semua kartu menu
  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      const target = chip.dataset.filter;                       // contoh: "kopi" atau "semua"
      chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip))); // tandai tombol aktif
      items.forEach((item) => {
        const show = target === 'semua' || item.dataset.category === target;
        item.classList.toggle('hidden', !show);                 // sembunyikan yang tidak cocok
      });
    });
  });

  // ---------- 3. Form kontak (hanya tampilan, tanpa back-end) ----------
  const form = document.getElementById('contact-form');
  const notice = document.getElementById('contact-notice');
  if (form && notice) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();                                       // cegah reload halaman
      notice.classList.remove('hidden');                        // tampilkan pesan konfirmasi
      form.reset();                                             // kosongkan isian
    });
  }
});

// ---------- 4. Preloader: hilang setelah halaman selesai dimuat ----------
window.addEventListener('load', () => {
  const pre = document.getElementById('preloader');
  if (!pre) return;
  // Jeda minimal 900ms agar animasi cangkir sempat terlihat
  setTimeout(() => {
    pre.classList.add('opacity-0', 'pointer-events-none');      // fade out
    setTimeout(() => pre.remove(), 500);                        // lepas dari DOM setelah transisi
  }, 900);
});
