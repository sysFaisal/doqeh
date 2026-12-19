import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { api, getToken, setToken } from '@/lib/api'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const token = ref(getToken())
  const loading = ref(false)
  const initialized = ref(false)

  const isAuthenticated = computed(() => Boolean(token.value && user.value))
  const isAdmin = computed(() => user.value?.role === 'admin')

  async function login(credentials) {
    loading.value = true
    try {
      const data = await api.login(credentials)
      setToken(data.token)
      token.value = data.token
      user.value = data.user
      initialized.value = true
      return data.user
    } finally {
      loading.value = false
    }
  }

  async function register(payload) {
    loading.value = true
    try {
      const data = await api.register(payload)
      setToken(data.token)
      token.value = data.token
      user.value = data.user
      initialized.value = true
      return data.user
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      if (token.value) {
        await api.logout()
      }
    } catch {
      // Token mungkin sudah kedaluwarsa; tetap bersihkan state lokal.
    } finally {
      setToken(null)
      token.value = null
      user.value = null
      initialized.value = true
    }
  }

  async function bootstrap() {
    if (initialized.value) return

    if (!token.value) {
      initialized.value = true
      return
    }

    try {
      user.value = await api.me()
    } catch {
      setToken(null)
      token.value = null
      user.value = null
    } finally {
      initialized.value = true
    }
  }

  return { user, token, loading, initialized, isAuthenticated, isAdmin, login, register, logout, bootstrap }
})
