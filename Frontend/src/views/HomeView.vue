<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import NavbarHeader from '@/components/NavbarHeader.vue'
import HeroSection from '@/components/HeroSection.vue'
import CategoryFilter from '@/components/CategoryFilter.vue'
import MenuGrid from '@/components/MenuGrid.vue'
import CartDrawer from '@/components/CartDrawer.vue'
import FooterSection from '@/components/FooterSection.vue'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useCatalogStore } from '@/stores/catalog'
import { api } from '@/lib/api'

const router = useRouter()
const auth = useAuthStore()
const cart = useCartStore()
const catalog = useCatalogStore()

const selectedCategory = ref('all')
const cartOpen = ref(false)
const checkingOut = ref(false)
const toastMessage = ref('')
let toastTimer = null

const filteredMenu = computed(() => {
  if (selectedCategory.value === 'all') return catalog.menuItems
  return catalog.menuItems.filter((item) => item.category === selectedCategory.value)
})

function showToast(msg) {
  toastMessage.value = msg
  if (toastTimer) clearTimeout(toastTimer)
  toastTimer = setTimeout(() => {
    toastMessage.value = ''
  }, 2400)
}

function addToCart(item) {
  const added = cart.add(item)
  showToast(added ? `${item.name} ditambahkan ke keranjang` : `Stok ${item.name} tidak mencukupi`)
}

function updateQty(itemId, delta) {
  cart.changeQty(itemId, delta)
}

async function handleCheckout() {
  if (cart.isEmpty) return

  if (!auth.isAuthenticated) {
    cartOpen.value = false
    showToast('Masuk dulu untuk membuat pesanan')
    router.push({ name: 'login', query: { redirect: '/' } })
    return
  }

  checkingOut.value = true

  try {
    const order = await api.createOrder({ items: cart.toOrderItems() })
    cart.clear()
    cartOpen.value = false
    showToast(`Pesanan ${order.order_number} dibuat. Kode pickup: ${order.pickup_code}`)
    await catalog.fetchCatalog()
  } catch (exception) {
    showToast(exception.message ?? 'Gagal membuat pesanan')
  } finally {
    checkingOut.value = false
  }
}

function scrollToMenu() {
  const el = document.getElementById('menu')
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}

onMounted(() => {
  catalog.fetchCatalog()
})
</script>

<template>
  <div class="page-shell">
    <NavbarHeader
      :cart-count="cart.count"
      @open-cart="cartOpen = true"
      @order-now="scrollToMenu"
    />

    <main>
      <HeroSection @order-now="scrollToMenu" @explore-menu="scrollToMenu" />

      <section id="menu" class="menu-section">
        <div class="container">
          <div class="section-header">
            <div>
              <span class="section-eyebrow">Our Menu</span>
              <h2 class="section-title">Best Sellers &amp; Crowd Favorites</h2>
            </div>
            <p class="section-subtitle">
              Pilih kategori favoritmu dan pesan langsung dengan satu klik.
            </p>
          </div>

          <div class="filter-wrap">
            <CategoryFilter
              :categories="catalog.categoryOptions"
              :selected="selectedCategory"
              @select="selectedCategory = $event"
            />
          </div>

          <p v-if="catalog.loading" class="state-note">Memuat menu dari server…</p>

          <div v-else-if="catalog.error" class="state-note state-error">
            <span>{{ catalog.error }}</span>
            <button type="button" class="retry-btn" @click="catalog.fetchCatalog()">Coba lagi</button>
          </div>

          <p v-else-if="filteredMenu.length === 0" class="state-note">
            Belum ada menu di kategori ini.
          </p>

          <MenuGrid v-else :items="filteredMenu" @add-to-cart="addToCart" />
        </div>
      </section>
    </main>

    <FooterSection />

    <CartDrawer
      :open="cartOpen"
      :items="cart.items"
      :checking-out="checkingOut"
      @close="cartOpen = false"
      @update-qty="updateQty"
      @checkout="handleCheckout"
    />

    <Transition name="toast">
      <div v-if="toastMessage" class="toast-banner" role="status">
        {{ toastMessage }}
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.page-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.menu-section {
  padding: 2rem 0 1.5rem;
}

.section-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 1.5rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
}

.section-eyebrow {
  display: inline-block;
  font-size: 0.82rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--brand-crimson);
  margin-bottom: 0.35rem;
}

.section-title {
  font-size: clamp(1.65rem, 2.8vw, 2.2rem);
  font-weight: 800;
  letter-spacing: -0.02em;
}

.section-subtitle {
  color: var(--brand-muted);
  max-width: 340px;
  font-size: 0.95rem;
}

.filter-wrap {
  margin-bottom: 2rem;
}

.state-note {
  padding: 2rem 0;
  color: var(--brand-muted);
  font-weight: 600;
}

.state-error {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
  color: var(--brand-crimson);
}

.retry-btn {
  padding: 0.55rem 1.1rem;
  border-radius: 999px;
  border: 1px solid var(--brand-crimson);
  background: transparent;
  color: var(--brand-crimson);
  font-weight: 700;
}

.toast-banner {
  position: fixed;
  bottom: 24px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 70;
  padding: 0.85rem 1.35rem;
  border-radius: 999px;
  background-color: var(--brand-ink);
  color: #ffffff;
  font-weight: 600;
  font-size: 0.9rem;
  box-shadow: var(--shadow-md);
}

.toast-enter-active,
.toast-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translate(-50%, 12px);
}
</style>
