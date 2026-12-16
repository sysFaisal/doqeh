<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'

defineProps({
  cartCount: {
    type: Number,
    default: 0,
  },
})

defineEmits(['open-cart', 'order-now'])

const mobileMenuOpen = ref(false)
</script>

<template>
  <header class="navbar-wrapper">
    <div class="container navbar">
      <RouterLink to="/" class="brand" aria-label="D'Oqeh Home">
        <span class="brand-badge" aria-hidden="true">🔥</span>
        <span class="brand-name">D'Oqeh</span>
      </RouterLink>

      <nav class="nav-links" :class="{ open: mobileMenuOpen }" aria-label="Main navigation">
        <a href="#hero" class="nav-link active" @click="mobileMenuOpen = false">Home</a>
        <a href="#menu" class="nav-link" @click="mobileMenuOpen = false">Menu</a>
        <a href="#deals" class="nav-link" @click="mobileMenuOpen = false">Deals</a>
        <a href="#outlets" class="nav-link" @click="mobileMenuOpen = false">Outlets</a>
        <RouterLink to="/about" class="nav-link" @click="mobileMenuOpen = false">About</RouterLink>
      </nav>

      <div class="nav-actions">
        <button
          type="button"
          class="cart-btn"
          aria-label="Open shopping cart"
          @click="$emit('open-cart')"
        >
          <svg
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
          </svg>
          <span v-if="cartCount > 0" class="cart-badge">{{ cartCount }}</span>
        </button>

        <button type="button" class="cta-btn" @click="$emit('order-now')">Order Now</button>

        <button
          type="button"
          class="mobile-toggle"
          aria-label="Toggle menu"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <span />
          <span />
          <span />
        </button>
      </div>
    </div>
  </header>
</template>

<style scoped>
.navbar-wrapper {
  position: sticky;
  top: 0;
  z-index: 40;
  background-color: rgba(255, 251, 245, 0.92);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--brand-border);
}

.navbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 76px;
  gap: 1.5rem;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 800;
  font-size: 1.4rem;
  letter-spacing: -0.02em;
}

.brand-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--brand-crimson), var(--brand-amber));
  font-size: 1.15rem;
  box-shadow: 0 6px 16px rgba(225, 29, 72, 0.25);
}

.nav-links {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.nav-link {
  font-weight: 600;
  font-size: 0.95rem;
  color: var(--brand-muted);
  transition: color 0.2s ease;
  position: relative;
}

.nav-link:hover,
.nav-link.active {
  color: var(--brand-crimson);
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 0.85rem;
}

.cart-btn {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 12px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  color: var(--brand-ink);
  transition:
    border-color 0.2s ease,
    transform 0.2s ease;
}

.cart-btn:hover {
  border-color: var(--brand-crimson);
  transform: translateY(-1px);
}

.cart-badge {
  position: absolute;
  top: -6px;
  right: -6px;
  min-width: 20px;
  height: 20px;
  padding: 0 5px;
  border-radius: 999px;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-size: 0.72rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 2px solid var(--brand-bg);
}

.cta-btn {
  padding: 0.7rem 1.35rem;
  border-radius: 999px;
  border: none;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-weight: 700;
  font-size: 0.92rem;
  box-shadow: 0 8px 20px rgba(225, 29, 72, 0.24);
  transition:
    background-color 0.2s ease,
    transform 0.2s ease;
}

.cta-btn:hover {
  background-color: var(--brand-crimson-hover);
  transform: translateY(-1px);
}

.mobile-toggle {
  display: none;
  flex-direction: column;
  justify-content: center;
  gap: 5px;
  width: 40px;
  height: 40px;
  border: 1px solid var(--brand-border);
  border-radius: 10px;
  background: var(--brand-surface);
  padding: 0 9px;
}

.mobile-toggle span {
  display: block;
  height: 2px;
  width: 100%;
  background-color: var(--brand-ink);
  border-radius: 2px;
}

@media (max-width: 860px) {
  .mobile-toggle {
    display: inline-flex;
  }

  .nav-links {
    display: none;
    position: absolute;
    top: 76px;
    left: 0;
    right: 0;
    flex-direction: column;
    gap: 1rem;
    padding: 1.25rem 1.5rem 1.5rem;
    background-color: var(--brand-bg);
    border-bottom: 1px solid var(--brand-border);
    box-shadow: var(--shadow-md);
  }

  .nav-links.open {
    display: flex;
  }

  .cta-btn {
    display: none;
  }
}
</style>
