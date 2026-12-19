<template>
  <footer id="outlets" class="footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="brand-row">
          <span class="brand-badge">🔥</span>
          <span class="brand-name">D'Oqeh</span>
        </div>
        <p class="footer-desc">
          Restoran cepat saji modern dengan bahan segar setiap hari, dimasak hangat saat dipesan,
          dan siap diantar dalam hitungan menit.
        </p>
      </div>

      <div>
        <h4>Jam Operasional</h4>
        <p class="footer-text">Senin – Minggu</p>
        <p class="footer-text">09:00 – 23:00 WIB</p>
        <p class="footer-text highlight">Drive-Thru 24 Jam (Weekend)</p>
      </div>

      <div>
        <h4>Outlet Utama</h4>
        <p class="footer-text">Jl. Merdeka No. 45, Bandung</p>
        <p class="footer-text">Jl. Sudirman No. 118, Jakarta</p>
        <p class="footer-text">Telp: (022) 555-0192</p>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>© 2026 D'Oqeh Fast Food. All rights reserved.</p>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  margin-top: 4rem;
  background-color: #1f1715;
  color: #f5ebe0;
  padding: 3.5rem 0 1.5rem;
}

.footer-grid {
  display: grid;
  grid-template-columns: 1.6fr 1fr 1fr;
  gap: 2.5rem;
}

.brand-row {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  margin-bottom: 0.85rem;
}

.brand-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--brand-crimson), var(--brand-amber));
}

.brand-name {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.3rem;
  font-weight: 800;
  color: #ffffff;
}

.footer-desc {
  color: #c9bdb6;
  max-width: 360px;
  font-size: 0.92rem;
}

h4 {
  color: #ffffff;
  font-size: 1rem;
  font-weight: 700;
  margin-bottom: 0.85rem;
}

.footer-text {
  color: #c9bdb6;
  font-size: 0.9rem;
  margin-bottom: 0.35rem;
}

.footer-text.highlight {
  color: var(--brand-amber);
  font-weight: 600;
  margin-top: 0.35rem;
}

.footer-bottom {
  margin-top: 2.5rem;
  padding-top: 1.25rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 0.85rem;
  color: #9e918a;
  text-align: center;
}

@media (max-width: 768px) {
  .footer-grid {
    grid-template-columns: 1fr;
    gap: 1.75rem;
  }
}
</style>
