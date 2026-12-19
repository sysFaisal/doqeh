import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { api } from '@/lib/api'
import { categoryIcon, productImage } from '@/lib/product-presentation'

export const useCatalogStore = defineStore('catalog', () => {
  const categories = ref([])
  const products = ref([])
  const loading = ref(false)
  const error = ref('')

  const categoryOptions = computed(() => [
    { id: 'all', label: 'All', icon: '🍽️' },
    ...categories.value.map((category, index) => ({
      id: category.id,
      label: category.name,
      icon: categoryIcon(category.name, index),
    })),
  ])

  const menuItems = computed(() =>
    products.value.map((product) => ({
      ...product,
      price: Number(product.price),
      category: product.category_id,
      categoryLabel: product.categoryName ?? 'Menu',
      image: productImage(product),
      rating: product.rating ?? '4.8',
      badge: product.badge ?? null,
    })),
  )

  function decorate(product, categoryById) {
    return {
      ...product,
      categoryName: categoryById.get(product.category_id)?.name ?? 'Menu',
      rating: product.rating ?? '4.8',
      badge: null,
    }
  }

  async function fetchCatalog() {
    loading.value = true
    error.value = ''

    try {
      const [categoryList, productList] = await Promise.all([
        api.categories(),
        api.products({ available: true }),
      ])

      categories.value = categoryList ?? []
      const categoryById = new Map(categories.value.map((category) => [category.id, category]))
      products.value = (productList ?? []).map((product) => decorate(product, categoryById))
    } catch (exception) {
      error.value = exception.message ?? 'Gagal memuat menu.'
    } finally {
      loading.value = false
    }
  }

  return { categories, products, loading, error, categoryOptions, menuItems, fetchCatalog }
})
