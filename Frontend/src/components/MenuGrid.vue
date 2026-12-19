<script setup>
defineProps({
  items: {
    type: Array,
    required: true,
  },
})

defineEmits(['add-to-cart'])

const formatPrice = (value) =>
  new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value)
</script>

<template>
  <div class="menu-grid">
    <article v-for="item in items" :key="item.id" class="menu-card">
      <div class="card-media">
        <img :src="item.image" :alt="item.name" class="card-image" />
        <span v-if="item.badge" class="card-badge">{{ item.badge }}</span>
      </div>

      <div class="card-body">
        <div class="card-meta">
          <span class="card-category">{{ item.categoryLabel }}</span>
          <span class="card-rating">★ {{ item.rating }}</span>
        </div>
        <h3 class="card-title">{{ item.name }}</h3>
        <p class="card-desc">{{ item.description }}</p>

        <div class="card-footer">
          <span class="card-price">{{ formatPrice(item.price) }}</span>
          <button
            type="button"
            class="add-btn"
            :aria-label="`Add ${item.name} to cart`"
            @click="$emit('add-to-cart', item)"
          >
            +
          </button>
        </div>
      </div>
    </article>
  </div>
</template>

<style scoped>
.menu-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1.5rem;
}

.menu-card {
  display: flex;
  flex-direction: column;
  background-color: var(--brand-surface);
  border: 1px solid var(--brand-border);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  transition:
    transform 0.2s ease,
    box-shadow 0.2s ease;
}

.menu-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
}

.card-media {
  position: relative;
  background-color: var(--brand-bg);
  padding: 0.75rem 0.75rem 0;
}

.card-image {
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
  border-radius: 14px;
}

.card-badge {
  position: absolute;
  top: 1.25rem;
  left: 1.25rem;
  padding: 0.25rem 0.65rem;
  border-radius: 999px;
  background-color: var(--brand-amber);
  color: var(--brand-ink);
  font-size: 0.72rem;
  font-weight: 800;
}

.card-body {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 1rem 1.15rem 1.2rem;
}

.card-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 0.78rem;
  font-weight: 600;
  margin-bottom: 0.4rem;
}

.card-category {
  color: var(--brand-crimson);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.card-rating {
  color: #d97706;
}

.card-title {
  font-size: 1.05rem;
  font-weight: 800;
  margin-bottom: 0.4rem;
}

.card-desc {
  font-size: 0.86rem;
  color: var(--brand-muted);
  margin-bottom: 1.15rem;
  flex: 1;
}

.card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}

.card-price {
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-size: 1.08rem;
  font-weight: 800;
  color: var(--brand-ink);
}

.add-btn {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  border: none;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-size: 1.35rem;
  font-weight: 700;
  line-height: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition:
    background-color 0.2s ease,
    transform 0.15s ease;
}

.add-btn:hover {
  background-color: var(--brand-crimson-hover);
  transform: scale(1.06);
}

@media (max-width: 1100px) {
  .menu-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 600px) {
  .menu-grid {
    grid-template-columns: 1fr;
  }
}
</style>
