import { computed, ref, watch } from 'vue'
import { defineStore } from 'pinia'

const STORAGE_KEY = 'doqeh.cart'

function loadCart() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    const parsed = raw ? JSON.parse(raw) : []
    return Array.isArray(parsed) ? parsed : []
  } catch {
    return []
  }
}

export const useCartStore = defineStore('cart', () => {
  const items = ref(loadCart())

  const count = computed(() => items.value.reduce((sum, item) => sum + item.qty, 0))
  const total = computed(() => items.value.reduce((sum, item) => sum + item.price * item.qty, 0))
  const isEmpty = computed(() => items.value.length === 0)

  watch(
    items,
    (value) => {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(value))
    },
    { deep: true },
  )

  function add(product) {
    const existing = items.value.find((item) => item.id === product.id)

    if (existing) {
      if (existing.qty >= existing.stock) return false
      existing.qty += 1
      return true
    }

    if (product.stock !== undefined && product.stock <= 0) return false

    items.value.push({
      id: product.id,
      name: product.name,
      price: Number(product.price),
      image: product.image,
      stock: product.stock ?? 99,
      qty: 1,
    })

    return true
  }

  function changeQty(id, delta) {
    const index = items.value.findIndex((item) => item.id === id)
    if (index === -1) return

    const item = items.value[index]
    item.qty = Math.min(item.qty + delta, item.stock)

    if (item.qty <= 0) {
      items.value.splice(index, 1)
    }
  }

  function remove(id) {
    items.value = items.value.filter((item) => item.id !== id)
  }

  function clear() {
    items.value = []
  }

  function toOrderItems() {
    return items.value.map((item) => ({ product_id: item.id, quantity: item.qty }))
  }

  return { items, count, total, isEmpty, add, changeQty, remove, clear, toOrderItems }
})
