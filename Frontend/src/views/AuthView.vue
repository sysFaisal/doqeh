<script setup>
import { computed, reactive, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import NavbarHeader from '@/components/NavbarHeader.vue'
import { useAuthStore } from '@/stores/auth'

const props = defineProps({
  mode: {
    type: String,
    default: 'login',
  },
})

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const errorMessage = ref('')
const isRegister = computed(() => props.mode === 'register')

const heading = computed(() =>
  isRegister.value ? 'Buat akun D\'Oqeh' : 'Masuk ke akunmu',
)

const subheading = computed(() =>
  isRegister.value
    ? 'Simpan alamat, lacak pesanan, dan kumpulkan poin.'
    : 'Lihat riwayat pesanan dan checkout lebih cepat.',
)

const submitLabel = computed(() =>
  auth.loading ? 'Memproses…' : isRegister.value ? 'Daftar' : 'Masuk',
)

function switchPath() {
  return isRegister.value ? '/login' : '/register'
}

async function submit() {
  errorMessage.value = ''

  try {
    let user

    if (isRegister.value) {
      user = await auth.register({
        name: form.name,
        email: form.email,
        password: form.password,
        password_confirmation: form.password_confirmation,
      })
    } else {
      user = await auth.login({ email: form.email, password: form.password })
    }

    if (user.role === 'admin') {
      router.push('/admin/orders')
      return
    }

    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : ''
    router.push(redirect.startsWith('/') ? redirect : '/orders')
  } catch (exception) {
    errorMessage.value = exception.message ?? 'Terjadi kesalahan. Coba lagi.'
  }
}

async function loginAs(email) {
  form.email = email
  form.password = 'password'
  await submit()
}
</script>

<template>
  <div class="auth-shell">
    <NavbarHeader variant="simple" />

    <main class="auth-main">
      <section class="auth-card">
        <span class="auth-eyebrow">D'Oqeh Account</span>
        <h1>{{ heading }}</h1>
        <p class="auth-sub">{{ subheading }}</p>

        <form class="auth-form" @submit.prevent="submit">
          <label v-if="isRegister" class="field">
            <span>Nama</span>
            <input v-model.trim="form.name" type="text" autocomplete="name" required maxlength="100" />
          </label>

          <label class="field">
            <span>Email</span>
            <input v-model.trim="form.email" type="email" autocomplete="email" required />
          </label>

          <label class="field">
            <span>Password</span>
            <input
              v-model="form.password"
              type="password"
              :autocomplete="isRegister ? 'new-password' : 'current-password'"
              required
              minlength="8"
            />
          </label>

          <label v-if="isRegister" class="field">
            <span>Ulangi Password</span>
            <input
              v-model="form.password_confirmation"
              type="password"
              autocomplete="new-password"
              required
              minlength="8"
            />
          </label>

          <p v-if="errorMessage" class="form-error" role="alert">{{ errorMessage }}</p>

          <button type="submit" class="submit-btn" :disabled="auth.loading">
            {{ submitLabel }}
          </button>
        </form>

        <p class="switch-note">
          <template v-if="isRegister">
            Sudah punya akun?
            <RouterLink :to="switchPath()" class="switch-link">Masuk</RouterLink>
          </template>
          <template v-else>
            Belum punya akun?
            <RouterLink :to="switchPath()" class="switch-link">Daftar</RouterLink>
          </template>
        </p>

        <div v-if="!isRegister" class="demo-box">
          <p class="demo-title">Akun demo</p>
          <button type="button" class="demo-btn" @click="loginAs('customer@restoran.test')">
            Masuk sebagai customer
          </button>
          <button type="button" class="demo-btn" @click="loginAs('admin@restoran.test')">
            Masuk sebagai admin
          </button>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
.auth-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: var(--brand-bg);
}

.auth-main {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 3rem 1.5rem;
}

.auth-card {
  width: 100%;
  max-width: 440px;
  padding: 2.25rem;
  border-radius: 22px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  box-shadow: var(--shadow-md);
}

.auth-eyebrow {
  display: inline-block;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--brand-crimson);
  margin-bottom: 0.4rem;
}

h1 {
  font-size: 1.7rem;
  font-weight: 800;
}

.auth-sub {
  color: var(--brand-muted);
  font-size: 0.92rem;
  margin-top: 0.35rem;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 0.9rem;
  margin-top: 1.6rem;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  font-size: 0.86rem;
  font-weight: 700;
  color: var(--brand-ink);
}

.field input {
  padding: 0.75rem 0.95rem;
  border-radius: 12px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-bg);
  font: inherit;
  font-weight: 500;
  color: var(--brand-ink);
  transition: border-color 0.2s ease;
}

.field input:focus {
  outline: none;
  border-color: var(--brand-crimson);
}

.form-error {
  padding: 0.65rem 0.85rem;
  border-radius: 10px;
  background-color: #fef2f2;
  border: 1px solid #fecaca;
  color: #b91c1c;
  font-size: 0.85rem;
  font-weight: 600;
}

.submit-btn {
  padding: 0.85rem;
  border-radius: 12px;
  border: none;
  background-color: var(--brand-crimson);
  color: #ffffff;
  font-weight: 700;
  font-size: 0.95rem;
  transition: background-color 0.2s ease;
}

.submit-btn:hover {
  background-color: var(--brand-crimson-hover);
}

.submit-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.switch-note {
  margin-top: 1.2rem;
  font-size: 0.88rem;
  color: var(--brand-muted);
  text-align: center;
}

.switch-link {
  color: var(--brand-crimson);
  font-weight: 700;
}

.demo-box {
  margin-top: 1.5rem;
  padding-top: 1.1rem;
  border-top: 1px dashed var(--brand-border);
  display: flex;
  flex-wrap: wrap;
  gap: 0.55rem;
}

.demo-title {
  width: 100%;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--brand-muted);
}

.demo-btn {
  padding: 0.5rem 0.85rem;
  border-radius: 999px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface-soft);
  font-weight: 600;
  font-size: 0.82rem;
  color: var(--brand-ink);
}

.demo-btn:hover {
  border-color: var(--brand-crimson);
  color: var(--brand-crimson);
}
</style>
