<script setup>
import { computed } from 'vue'

const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  items: {
    type: Array,
    default: () => [],
  },
  checkingOut: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['close', 'update-qty', 'checkout'])

const totalAmount = computed(() =>
  props.items.reduce((sum, item) => sum + item.price * item.qty, 0),
)

const formatPrice = (value) =>
  new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value)
</script>

<template>
  <Teleport to="body">
    <div v-if="open" class="drawer-backdrop" @click.self="$emit('close')">
      <aside class="drawer" role="dialog" aria-label="Order Cart">
        <div class="drawer-header">
          <div>
            <h3>Your Order</h3>
            <p class="drawer-sub">{{ items.length }} menu item(s) selected</p>
          </div>
          <button type="button" class="close-btn" aria-label="Close cart" @click="$emit('close')">
            ✕
          </button>
        </div>

        <div v-if="items.length === 0" class="empty-cart">
          <span class="empty-icon">🍔</span>
          <p>Keranjang masih kosong.</p>
          <span class="empty-hint">Pilih menu favoritmu dan klik tombol + untuk memesan.</span>
        </div>

        <ul v-else class="cart-list">
          <li v-for="item in items" :key="item.id" class="cart-item">
            <img :src="item.image" :alt="item.name" class="cart-thumb" />
            <div class="cart-info">
              <h4>{{ item.name }}</h4>
              <p class="cart-price">{{ formatPrice(item.price) }}</p>
            </div>
            <div class="qty-controls">
              <button
                type="button"
                class="qty-btn"
                aria-label="Decrease quantity"
                @click="$emit('update-qty', item.id, -1)"
              >
                -
              </button>
              <span class="qty-val">{{ item.qty }}</span>
              <button
                type="button"
                class="qty-btn"
                aria-label="Increase quantity"
                @click="$emit('update-qty', item.id, 1)"
              >
                +
              </button>
            </div>
          </li>
        </ul>

        <div v-if="items.length > 0" class="drawer-footer">
          <div class="total-row">
            <span>Total Pembayaran</span>
            <strong>{{ formatPrice(totalAmount) }}</strong>
          </div>
          <button
            type="button"
            class="checkout-btn"
            :disabled="checkingOut"
            @click="$emit('checkout')"
          >
            {{ checkingOut ? 'Memproses…' : 'Checkout Sekarang' }}
          </button>
        </div>
      </aside>
    </div>
  </Teleport>
</template>

<style scoped>
.drawer-backdrop {
  position: fixed;
  inset: 0;
  z-index: 60;
  background-color: rgba(31, 23, 21, 0.45);
  backdrop-filter: blur(4px);
  display: flex;
  justify-content: flex-end;
}

.drawer {
  width: 100%;
  max-width: 400px;
  height: 100%;
  background-color: var(--brand-surface);
  display: flex;
  flex-direction: column;
  padding: 1.5rem;
  box-shadow: -12px 0 35px rgba(0, 0, 0, 0.14);
}

.drawer-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding-bottom: 1rem;
  border-bottom: 1px solid var(--brand-border);
}

.drawer-header h3 {
  font-size: 1.25rem;
  font-weight: 800;
}

.drawer-sub {
  font-size: 0.85rem;
  color: var(--brand-muted);
  margin-top: 0.15rem;
}

.close-btn {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  border: 1px solid var(--brand-border);
  background: var(--brand-bg);
  font-weight: 700;
  color: var(--brand-ink);
}

.empty-cart {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  gap: 0.5rem;
  color: var(--brand-muted);
}

.empty-icon {
  font-size: 2.5rem;
}

.empty-hint {
  font-size: 0.85rem;
  max-width: 240px;
}

.cart-list {
  flex: 1;
  overflow-y: auto;
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1.25rem 0;
}

.cart-item {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding: 0.75rem;
  border-radius: 14px;
  background-color: var(--brand-bg);
  border: 1px solid var(--brand-border);
}

.cart-thumb {
  width: 56px;
  height: 56px;
  border-radius: 10px;
  object-fit: cover;
}

.cart-info {
  flex: 1;
  min-width: 0;
}

.cart-info h4 {
  font-size: 0.92rem;
  font-weight: 700;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.cart-price {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--brand-crimson);
  margin-top: 0.15rem;
}

.qty-controls {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
}

.qty-btn {
  width: 28px;
  height: 28px;
  border-radius: 8px;
  border: 1px solid var(--brand-border);
  background: var(--brand-surface);
  font-weight: 700;
}

.qty-val {
  min-width: 18px;
  text-align: center;
  font-weight: 700;
  font-size: 0.9rem;
}

.drawer-footer {
  padding-top: 1rem;
  border-top: 1px solid var(--brand-border);
  display: flex;
  flex-direction: column;
  gap: 0.85rem;
}

.total-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 0.95rem;
}

.total-row strong {
  font-size: 1.2rem;
  font-weight: 800;
  color: var(--brand-crimson);
}

.checkout-btn {
  width: 100%;
  padding: 0.9rem;
  border-radius: 12px;
  border: none;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-weight: 700;
  font-size: 0.95rem;
  transition: background-color 0.2s ease;
}

.checkout-btn:hover {
  background-color: var(--brand-crimson-hover);
}

.checkout-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
