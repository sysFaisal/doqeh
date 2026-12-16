<script setup>
import heroComboImg from '@/assets/images/hero-combo.jpg'

defineEmits(['order-now', 'explore-menu'])
</script>

<template>
  <section id="hero" class="hero-section">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="hero-eyebrow">🔥 Freshly Grilled &amp; Crispy Every Day</span>
        <h1 class="hero-title">
          Crispy, Juicy, <span class="highlight">Served Fresh</span> in Minutes
        </h1>
        <p class="hero-subtitle">
          Nikmati burger daging panggang berlapis keju leleh, ayam goreng super renyah, dan kentang
          hangat yang dibuat langsung saat kamu pesan.
        </p>

        <div class="hero-actions">
          <button type="button" class="btn-primary" @click="$emit('order-now')">Order Now</button>
          <button type="button" class="btn-secondary" @click="$emit('explore-menu')">
            Explore Menu
          </button>
        </div>

        <div class="hero-stats">
          <div class="stat-item">
            <strong>15 Min</strong>
            <span>Express Prep</span>
          </div>
          <div class="stat-divider" />
          <div class="stat-item">
            <strong>4.9 ★</strong>
            <span>12k+ Reviews</span>
          </div>
          <div class="stat-divider" />
          <div class="stat-item">
            <strong>100%</strong>
            <span>Fresh Halal Beef</span>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="visual-card">
          <img
            :src="heroComboImg"
            alt="Double cheeseburger, crispy fries, and iced cola combo"
            class="hero-image"
          />
          <div id="deals" class="promo-badge">
            <span class="promo-tag">HOT DEAL</span>
            <strong class="promo-val">25% OFF</strong>
            <span class="promo-sub">All Combo Meals</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.hero-section {
  padding: 3.5rem 0 2.5rem;
  overflow: hidden;
}

.hero-grid {
  display: grid;
  grid-template-columns: 1.05fr 0.95fr;
  align-items: center;
  gap: 3rem;
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.45rem 0.95rem;
  border-radius: 999px;
  background-color: var(--brand-amber-soft);
  color: #9a3412;
  font-weight: 700;
  font-size: 0.85rem;
  margin-bottom: 1.25rem;
}

.hero-title {
  font-size: clamp(2.35rem, 4.4vw, 3.65rem);
  font-weight: 800;
  letter-spacing: -0.03em;
  margin-bottom: 1.1rem;
}

.hero-title .highlight {
  color: var(--brand-crimson);
}

.hero-subtitle {
  font-size: 1.05rem;
  color: var(--brand-muted);
  max-width: 520px;
  margin-bottom: 1.85rem;
}

.hero-actions {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2.25rem;
}

.btn-primary {
  padding: 0.95rem 1.85rem;
  border-radius: 999px;
  border: none;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-weight: 700;
  font-size: 1rem;
  box-shadow: var(--shadow-lg);
  transition:
    background-color 0.2s ease,
    transform 0.2s ease;
}

.btn-primary:hover {
  background-color: var(--brand-crimson-hover);
  transform: translateY(-2px);
}

.btn-secondary {
  padding: 0.95rem 1.75rem;
  border-radius: 999px;
  border: 2px solid var(--brand-border);
  background-color: var(--brand-surface);
  color: var(--brand-ink);
  font-weight: 700;
  font-size: 1rem;
  transition:
    border-color 0.2s ease,
    color 0.2s ease,
    transform 0.2s ease;
}

.btn-secondary:hover {
  border-color: var(--brand-crimson);
  color: var(--brand-crimson);
  transform: translateY(-2px);
}

.hero-stats {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  flex-wrap: wrap;
}

.stat-item {
  display: flex;
  flex-direction: column;
}

.stat-item strong {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.2rem;
  font-weight: 800;
}

.stat-item span {
  font-size: 0.82rem;
  color: var(--brand-muted);
  font-weight: 500;
}

.stat-divider {
  width: 1px;
  height: 32px;
  background-color: var(--brand-border);
}

.hero-visual {
  position: relative;
}

.visual-card {
  position: relative;
  border-radius: 28px;
  padding: 0.75rem;
  background: linear-gradient(145deg, #ffffff, var(--brand-surface-soft));
  border: 1px solid var(--brand-border);
  box-shadow: var(--shadow-md);
}

.hero-image {
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
  border-radius: 22px;
}

.promo-badge {
  position: absolute;
  top: -16px;
  right: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0.75rem 1.15rem;
  border-radius: 18px;
  background: linear-gradient(135deg, var(--brand-crimson), #fb7185);
  color: #ffffff;
  box-shadow: 0 14px 28px rgba(225, 29, 72, 0.35);
  transform: rotate(3deg);
}

.promo-tag {
  font-size: 0.68rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  background-color: var(--brand-amber);
  color: var(--brand-ink);
  padding: 0.15rem 0.5rem;
  border-radius: 999px;
  margin-bottom: 0.25rem;
}

.promo-val {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.35rem;
  font-weight: 800;
  line-height: 1.1;
}

.promo-sub {
  font-size: 0.72rem;
  opacity: 0.92;
}

@media (max-width: 960px) {
  .hero-grid {
    grid-template-columns: 1fr;
    gap: 2.25rem;
  }

  .hero-section {
    padding: 2.25rem 0 2rem;
  }
}
</style>
