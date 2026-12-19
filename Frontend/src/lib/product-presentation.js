import burgerImg from '@/assets/images/menu-burger.jpg'
import chickenImg from '@/assets/images/menu-chicken.jpg'
import friesImg from '@/assets/images/menu-fries.jpg'
import drinkImg from '@/assets/images/menu-drink.jpg'
import comboImg from '@/assets/images/hero-combo.jpg'

const CATEGORY_ICONS = {
  makanan: '🍔',
  minuman: '🥤',
  snack: '🍟',
  burger: '🍔',
  burgers: '🍔',
  chicken: '🍗',
  ayam: '🍗',
  sides: '🍟',
  drinks: '🥤',
  combos: '🔥',
}

const CATEGORY_IMAGES = {
  makanan: burgerImg,
  minuman: drinkImg,
  snack: friesImg,
  burger: burgerImg,
  burgers: burgerImg,
  chicken: chickenImg,
  ayam: chickenImg,
  sides: friesImg,
  drinks: drinkImg,
  combos: comboImg,
}

const FALLBACK_ICONS = ['🍽️', '🍔', '🍗', '🍟', '🥤', '🔥']

export function categoryIcon(name, index = 0) {
  const key = String(name ?? '').toLowerCase()
  return CATEGORY_ICONS[key] ?? FALLBACK_ICONS[index % FALLBACK_ICONS.length]
}

export function productImage(product) {
  if (product.image) return product.image

  const name = String(product.name ?? '').toLowerCase()

  if (name.includes('ayam') || name.includes('chicken')) return chickenImg
  if (name.includes('kentang') || name.includes('fries')) return friesImg
  if (name.includes('teh') || name.includes('cola') || name.includes('lemon') || name.includes('minum')) {
    return drinkImg
  }
  if (name.includes('combo') || name.includes('paket') || name.includes('feast')) return comboImg
  if (name.includes('burger')) return burgerImg

  const key = String(product.categoryName ?? '').toLowerCase()
  return CATEGORY_IMAGES[key] ?? burgerImg
}
