<script setup>
import { computed, onMounted, ref } from 'vue'
import NavbarHeader from '@/components/NavbarHeader.vue'
import { api } from '@/lib/api'

const orders = ref([])
const loading = ref(false)
const errorMessage = ref('')
const statusFilter = ref('')
const updatingId = ref(null)
const paymentUpdatingId = ref(null)

const STATUS_OPTIONS = [
  { value: 'pending', label: 'Menunggu' },
  { value: 'confirmed', label: 'Dikonfirmasi' },
  { value: 'preparing', label: 'Disiapkan' },
  { value: 'ready', label: 'Siap Diambil' },
  { value: 'completed', label: 'Selesai' },
  { value: 'cancelled', label: 'Dibatalkan' },
]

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

const summary = computed(() => ({
  total: orders.value.length,
  active: orders.value.filter((order) =>
    ['pending', 'confirmed', 'preparing', 'ready'].includes(order.order_status),
  ).length,
  revenue: orders.value
    .filter((order) => order.order_status === 'completed')
    .reduce((sum, order) => sum + Number(order.total_price), 0),
}))

async function fetchOrders() {
  loading.value = true
  errorMessage.value = ''

  try {
    orders.value = (await api.adminOrders({ status: statusFilter.value })) ?? []
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Gagal memuat pesanan.'
  } finally {
    loading.value = false
  }
}

async function updateStatus(order, status) {
  if (status === order.order_status) return

  updatingId.value = order.id

  try {
    await api.updateOrderStatus(order.id, status)
    await fetchOrders()
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Gagal memperbarui status.'
  } finally {
    updatingId.value = null
  }
}

async function markPaid(order) {
  paymentUpdatingId.value = order.id

  try {
    await api.updatePaymentStatus(order.id, 'paid')
    await fetchOrders()
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Gagal memperbarui pembayaran.'
  } finally {
    paymentUpdatingId.value = null
  }
}

onMounted(fetchOrders)
</script>

<template>
  <div class="admin-shell">
    <NavbarHeader variant="simple" />

    <main class="container admin-main">
      <div class="page-head">
        <div>
          <span class="eyebrow">Admin</span>
          <h1>Dashboard Pesanan</h1>
        </div>
        <div class="filter-group">
          <label class="filter-label" for="status-filter">Filter status</label>
          <select id="status-filter" v-model="statusFilter" class="filter-select" @change="fetchOrders">
            <option value="">Semua</option>
            <option v-for="option in STATUS_OPTIONS" :key="option.value" :value="option.value">
              {{ option.label }}
            </option>
          </select>
        </div>
      </div>

      <div class="stats-row">
        <div class="stat-card">
          <span class="stat-label">Total pesanan</span>
          <strong class="stat-value">{{ summary.total }}</strong>
        </div>
        <div class="stat-card">
          <span class="stat-label">Sedang berjalan</span>
          <strong class="stat-value">{{ summary.active }}</strong>
        </div>
        <div class="stat-card">
          <span class="stat-label">Pendapatan selesai</span>
          <strong class="stat-value">{{ formatPrice(summary.revenue) }}</strong>
        </div>
      </div>

      <p v-if="errorMessage" class="state-note state-error">{{ errorMessage }}</p>
      <p v-if="loading" class="state-note">Memuat pesanan…</p>

      <div v-else class="table-wrap">
        <table class="orders-table">
          <thead>
            <tr>
              <th>Order</th>
              <th>Pelanggan</th>
              <th>Item</th>
              <th>Total</th>
              <th>Status</th>
              <th>Pembayaran</th>
              <th>Waktu</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="order in orders" :key="order.id">
              <td>
                <strong>{{ order.order_number }}</strong>
                <span class="pickup">{{ order.pickup_code }}</span>
              </td>
              <td>{{ order.user?.name ?? '-' }}</td>
              <td>
                <div class="items-cell">
                  <span v-for="item in order.order_items" :key="item.id" class="item-chip">
                    {{ item.product?.name ?? 'Produk' }} × {{ item.quantity }}
                  </span>
                </div>
              </td>
              <td>{{ formatPrice(order.total_price) }}</td>
              <td>
                <select
                  class="status-select"
                  :value="order.order_status"
                  :disabled="updatingId === order.id"
                  @change="updateStatus(order, $event.target.value)"
                >
                  <option v-for="option in STATUS_OPTIONS" :key="option.value" :value="option.value">
                    {{ option.label }}
                  </option>
                </select>
              </td>
              <td>
                <template v-if="order.payment">
                  <span class="payment-tag" :class="`payment-${order.payment.payment_status}`">
                    {{ order.payment.payment_status }}
                  </span>
                  <button
                    v-if="order.payment.payment_status !== 'paid'"
                    type="button"
                    class="paid-btn"
                    :disabled="paymentUpdatingId === order.id"
                    @click="markPaid(order)"
                  >
                    Tandai lunas
                  </button>
                </template>
                <span v-else class="muted">-</span>
              </td>
              <td class="time-cell">{{ formatDate(order.ordered_at) }}</td>
            </tr>
            <tr v-if="orders.length === 0">
              <td colspan="7" class="muted empty-cell">Tidak ada pesanan.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</template>

<style scoped>
.admin-shell {
  min-height: 100vh;
  background-color: var(--brand-bg);
}

.admin-main {
  padding-top: 2.5rem;
  padding-bottom: 3.5rem;
}

.page-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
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

.filter-group {
  display: flex;
  align-items: center;
  gap: 0.6rem;
}

.filter-label {
  font-size: 0.82rem;
  font-weight: 700;
  color: var(--brand-muted);
}

.filter-select,
.status-select {
  padding: 0.5rem 0.7rem;
  border-radius: 10px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  font: inherit;
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--brand-ink);
}

.stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.stat-card {
  padding: 1rem 1.15rem;
  border-radius: 16px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  gap: 0.2rem;
}

.stat-label {
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: var(--brand-muted);
}

.stat-value {
  font-size: 1.4rem;
  font-weight: 800;
}

.state-note {
  color: var(--brand-muted);
  font-weight: 600;
}

.state-error {
  color: var(--brand-crimson);
  margin-bottom: 0.75rem;
}

.table-wrap {
  overflow-x: auto;
  border: 1px solid var(--brand-border);
  border-radius: 16px;
  background-color: var(--brand-surface);
  box-shadow: var(--shadow-sm);
}

.orders-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  min-width: 900px;
  font-size: 0.87rem;
}

.orders-table th {
  text-align: left;
  padding: 0.85rem 1rem;
  font-size: 0.74rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--brand-muted);
  background-color: var(--brand-surface-soft);
  border-bottom: 2px solid var(--brand-border);
}

.orders-table thead th:first-child {
  border-top-left-radius: 15px;
}

.orders-table thead th:last-child {
  border-top-right-radius: 15px;
}

.orders-table td {
  padding: 0.9rem 1rem;
  vertical-align: top;
}

.orders-table tbody tr:nth-child(even) td {
  background-color: rgba(255, 243, 230, 0.5);
}

.orders-table tbody tr:hover td {
  background-color: rgba(255, 243, 230, 0.9);
}

.pickup {
  display: block;
  font-size: 0.76rem;
  color: var(--brand-muted);
  letter-spacing: 0.03em;
}

.items-cell {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.item-chip {
  font-size: 0.8rem;
  color: var(--brand-muted);
}

.payment-tag {
  display: inline-block;
  padding: 0.2rem 0.55rem;
  border-radius: 999px;
  font-size: 0.68rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  background-color: var(--brand-amber-soft);
  color: #92400e;
}

.payment-paid {
  background-color: #dcfce7;
  color: #166534;
}

.payment-failed {
  background-color: #fee2e2;
  color: #991b1b;
}

.paid-btn {
  margin-top: 0.35rem;
  padding: 0.3rem 0.6rem;
  border-radius: 999px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  font-size: 0.74rem;
  font-weight: 700;
  color: var(--brand-ink);
}

.paid-btn:hover {
  border-color: var(--brand-crimson);
  color: var(--brand-crimson);
}

.paid-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.time-cell {
  white-space: nowrap;
  color: var(--brand-muted);
  font-size: 0.8rem;
}

.muted {
  color: var(--brand-muted);
}

.empty-cell {
  text-align: center;
  padding: 2rem 1rem !important;
}
</style>
