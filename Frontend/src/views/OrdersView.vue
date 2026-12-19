<script setup>
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import NavbarHeader from '@/components/NavbarHeader.vue'
import FooterSection from '@/components/FooterSection.vue'
import { api } from '@/lib/api'

const orders = ref([])
const loading = ref(false)
const errorMessage = ref('')
const cancellingId = ref(null)

const STATUS_LABELS = {
  pending: 'Menunggu',
  confirmed: 'Dikonfirmasi',
  preparing: 'Disiapkan',
  ready: 'Siap Diambil',
  completed: 'Selesai',
  cancelled: 'Dibatalkan',
}

const formatPrice = (value) =>
  new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(Number(value))

const formatDate = (value) =>
  value
    ? new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value))
    : '-'

function canCancel(order) {
  return !['completed', 'cancelled'].includes(order.order_status)
}

async function fetchOrders() {
  loading.value = true
  errorMessage.value = ''

  try {
    orders.value = (await api.orders()) ?? []
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Gagal memuat pesanan.'
  } finally {
    loading.value = false
  }
}

async function cancelOrder(order) {
  cancellingId.value = order.id

  try {
    await api.cancelOrder(order.id)
    await fetchOrders()
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Gagal membatalkan pesanan.'
  } finally {
    cancellingId.value = null
  }
}

onMounted(fetchOrders)
</script>

<template>
  <div class="orders-shell">
    <NavbarHeader variant="simple" />

    <main class="container orders-main">
      <div class="page-head">
        <div>
          <span class="eyebrow">Riwayat</span>
          <h1>Pesanan Saya</h1>
        </div>
        <RouterLink to="/" class="back-link">Kembali ke menu</RouterLink>
      </div>

      <p v-if="loading" class="state-note">Memuat pesanan…</p>
      <p v-else-if="errorMessage" class="state-note state-error">{{ errorMessage }}</p>

      <div v-else-if="orders.length === 0" class="empty-state">
        <p>Belum ada pesanan.</p>
        <RouterLink to="/" class="back-link">Mulai pesan sekarang</RouterLink>
      </div>

      <ul v-else class="order-list">
        <li v-for="order in orders" :key="order.id" class="order-card">
          <div class="order-top">
            <div>
              <strong class="order-number">{{ order.order_number }}</strong>
              <p class="order-date">{{ formatDate(order.ordered_at) }}</p>
            </div>
            <span class="status-badge" :class="`status-${order.order_status}`">
              {{ STATUS_LABELS[order.order_status] ?? order.order_status }}
            </span>
          </div>

          <div class="order-meta">
            <span class="pickup-code">Kode pickup: <strong>{{ order.pickup_code }}</strong></span>
            <span class="order-total">{{ formatPrice(order.total_price) }}</span>
          </div>

          <ul class="item-list">
            <li v-for="item in order.order_items" :key="item.id">
              <span>{{ item.product?.name ?? 'Produk' }} × {{ item.quantity }}</span>
              <span>{{ formatPrice(item.subtotal) }}</span>
            </li>
          </ul>

          <div v-if="order.payment" class="payment-row">
            <span>Pembayaran: {{ order.payment.payment_method }}</span>
            <span class="payment-status" :class="`payment-${order.payment.payment_status}`">
              {{ order.payment.payment_status }}
            </span>
          </div>

          <button
            v-if="canCancel(order)"
            type="button"
            class="cancel-btn"
            :disabled="cancellingId === order.id"
            @click="cancelOrder(order)"
          >
            {{ cancellingId === order.id ? 'Membatalkan…' : 'Batalkan pesanan' }}
          </button>
        </li>
      </ul>
    </main>

    <FooterSection />
  </div>
</template>

<style scoped>
.orders-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.orders-main {
  flex: 1;
  padding-top: 2.5rem;
  padding-bottom: 3rem;
}

.page-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.75rem;
}

.eyebrow {
  display: inline-block;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--brand-crimson);
  margin-bottom: 0.3rem;
}

h1 {
  font-size: clamp(1.6rem, 2.6vw, 2.1rem);
  font-weight: 800;
}

.back-link {
  font-weight: 700;
  color: var(--brand-crimson);
  font-size: 0.9rem;
}

.state-note {
  color: var(--brand-muted);
  font-weight: 600;
}

.state-error {
  color: var(--brand-crimson);
}

.empty-state {
  padding: 3rem 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.75rem;
  color: var(--brand-muted);
}

.order-list {
  list-style: none;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 1.25rem;
}

.order-card {
  padding: 1.25rem;
  border-radius: 18px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: 0.85rem;
}

.order-top {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 0.75rem;
}

.order-number {
  font-size: 1rem;
  font-weight: 800;
}

.order-date {
  font-size: 0.8rem;
  color: var(--brand-muted);
}

.status-badge {
  padding: 0.25rem 0.65rem;
  border-radius: 999px;
  font-size: 0.74rem;
  font-weight: 800;
  white-space: nowrap;
  background-color: var(--brand-amber-soft);
  color: #92400e;
}

.status-ready,
.status-completed {
  background-color: #dcfce7;
  color: #166534;
}

.status-cancelled {
  background-color: #fee2e2;
  color: #991b1b;
}

.status-preparing,
.status-confirmed {
  background-color: #dbeafe;
  color: #1e40af;
}

.order-meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  font-size: 0.88rem;
  padding: 0.6rem 0.8rem;
  border-radius: 12px;
  background-color: var(--brand-surface-soft);
}

.pickup-code strong {
  letter-spacing: 0.03em;
}

.order-total {
  font-weight: 800;
}

.item-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  font-size: 0.87rem;
  color: var(--brand-muted);
}

.item-list li {
  display: flex;
  justify-content: space-between;
  gap: 0.75rem;
}

.payment-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 0.83rem;
  color: var(--brand-muted);
  text-transform: capitalize;
}

.payment-status {
  font-weight: 800;
  text-transform: uppercase;
  font-size: 0.7rem;
  letter-spacing: 0.05em;
}

.payment-paid {
  color: #166534;
}

.payment-pending {
  color: #92400e;
}

.payment-failed {
  color: #991b1b;
}

.cancel-btn {
  align-self: flex-start;
  padding: 0.5rem 0.9rem;
  border-radius: 999px;
  border: 1px solid #fecaca;
  background-color: #fef2f2;
  color: #b91c1c;
  font-weight: 700;
  font-size: 0.82rem;
}

.cancel-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
