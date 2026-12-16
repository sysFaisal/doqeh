<script setup>
import { computed, ref } from 'vue'
import NavbarHeader from '@/components/NavbarHeader.vue'
import HeroSection from '@/components/HeroSection.vue'
import CategoryFilter from '@/components/CategoryFilter.vue'
import MenuGrid from '@/components/MenuGrid.vue'
import CartDrawer from '@/components/CartDrawer.vue'
import FooterSection from '@/components/FooterSection.vue'

import heroComboImg from '@/assets/images/hero-combo.jpg'
import burgerImg from '@/assets/images/menu-burger.jpg'
import chickenImg from '@/assets/images/menu-chicken.jpg'
import friesImg from '@/assets/images/menu-fries.jpg'
import drinkImg from '@/assets/images/menu-drink.jpg'

const categories = [
  { id: 'all', label: 'All', icon: '🍽️' },
  { id: 'burgers', label: 'Burgers', icon: '🍔' },
  { id: 'chicken', label: 'Fried Chicken', icon: '🍗' },
  { id: 'sides', label: 'Sides', icon: '🍟' },
  { id: 'drinks', label: 'Drinks', icon: '🥤' },
  { id: 'combos', label: 'Combos', icon: '🔥' },
]

const menuItems = [
  {
    id: 1,
    name: 'Double Smash Cheeseburger',
    category: 'burgers',
    categoryLabel: 'Burgers',
    description: 'Dua lapis daging sapi panggang, keju cheddar leleh, selada segar, dan saus spesial.',
    price: 45000,
    rating: '4.9',
    badge: 'Best Seller',
    image: burgerImg,
  },
  {
    id: 2,
    name: 'Crispy Golden Chicken Box',
    category: 'chicken',
    categoryLabel: 'Fried Chicken',
    description: 'Ayam goreng renyah berbumbu gurih dengan kulit krispi dan daging lembut juicy.',
    price: 42000,
    rating: '4.8',
    badge: 'Hot',
    image: chickenImg,
  },
  {
    id: 3,
    name: 'Loaded Chili Cheese Fries',
    category: 'sides',
    categoryLabel: 'Sides',
    description: 'Kentang goreng renyah keemasan disajikan dengan saus keju pedas gurih.',
    price: 24000,
    rating: '4.8',
    badge: null,
    image: friesImg,
  },
  {
    id: 4,
    name: 'Sparkling Iced Cola',
    category: 'drinks',
    categoryLabel: 'Drinks',
    description: 'Minuman bersoda dingin menyegarkan dengan es batu kristal dan sensasi segar.',
    price: 15000,
    rating: '4.7',
    badge: null,
    image: drinkImg,
  },
  {
    id: 5,
    name: "D'Oqeh Ultimate Feast Combo",
    category: 'combos',
    categoryLabel: 'Combos',
    description: 'Paket hemat Double Smash Burger + Kentang Goreng Reguler + Iced Cola.',
    price: 68000,
    rating: '5.0',
    badge: '25% OFF',
    image: heroComboImg,
  },
  {
    id: 6,
    name: 'Classic Cheese Smash',
    category: 'burgers',
    categoryLabel: 'Burgers',
    description: 'Patty sapi panggang juicy, keju leleh, acar renyah, dan roti brioche panggang.',
    price: 36000,
    rating: '4.8',
    badge: null,
    image: burgerImg,
  },
  {
    id: 7,
    name: 'Spicy Tenders & Drumsticks',
    category: 'chicken',
    categoryLabel: 'Fried Chicken',
    description: 'Perpaduan tenders dan paha ayam krispi dengan balutan bumbu pedas gurih.',
    price: 48000,
    rating: '4.9',
    badge: 'Popular',
    image: chickenImg,
  },
  {
    id: 8,
    name: 'Signature Golden Fries',
    category: 'sides',
    categoryLabel: 'Sides',
    description: 'Kentang pilihan potong klasik digoreng sempurna dengan taburan garam laut.',
    price: 19000,
    rating: '4.7',
    badge: null,
    image: friesImg,
  },
]

const selectedCategory = ref('all')
const cart = ref([])
const cartOpen = ref(false)
const toastMessage = ref('')
let toastTimer = null

const filteredMenu = computed(() => {
  if (selectedCategory.value === 'all') {
    return menuItems
  }
  return menuItems.filter((item) => item.category === selectedCategory.value)
})

const totalCartCount = computed(() => cart.value.reduce((sum, item) => sum + item.qty, 0))

function showToast(msg) {
  toastMessage.value = msg
  if (toastTimer) clearTimeout(toastTimer)
  toastTimer = setTimeout(() => {
    toastMessage.value = ''
  }, 2400)
}

function addToCart(item) {
  const existing = cart.value.find((entry) => entry.id === item.id)
  if (existing) {
    existing.qty += 1
  } else {
    cart.value.push({ ...item, qty: 1 })
  }
  showToast(`${item.name} ditambahkan ke keranjang`)
}

function updateQty(itemId, delta) {
  const index = cart.value.findIndex((entry) => entry.id === itemId)
  if (index === -1) return
  cart.value[index].qty += delta
  if (cart.value[index].qty <= 0) {
    cart.value.splice(index, 1)
  }
}

function handleCheckout() {
  cart.value = []
  cartOpen.value = false
  showToast('Pesanan berhasil dibuat! Dapur sedang menyiapkan makananmu.')
}

function scrollToMenu() {
  const el = document.getElementById('menu')
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <div class="page-shell">
    <NavbarHeader
      :cart-count="totalCartCount"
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
              :categories="categories"
              :selected="selectedCategory"
              @select="selectedCategory = $event"
            />
          </div>

          <MenuGrid :items="filteredMenu" @add-to-cart="addToCart" />
        </div>
      </section>
    </main>

    <FooterSection />

    <CartDrawer
      :open="cartOpen"
      :items="cart"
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
