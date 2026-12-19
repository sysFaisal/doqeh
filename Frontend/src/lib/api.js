const BASE_URL = import.meta.env.VITE_API_BASE_URL ?? '/api/v1'
const TOKEN_KEY = 'doqeh.token'

export class ApiError extends Error {
  constructor(message, status, payload) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.payload = payload
  }
}

export function getToken() {
  return localStorage.getItem(TOKEN_KEY)
}

export function setToken(token) {
  if (token) {
    localStorage.setItem(TOKEN_KEY, token)
  } else {
    localStorage.removeItem(TOKEN_KEY)
  }
}

async function request(path, { method = 'GET', body, auth = true } = {}) {
  const headers = { Accept: 'application/json' }
  const options = { method, headers }

  if (body !== undefined) {
    headers['Content-Type'] = 'application/json'
    options.body = JSON.stringify(body)
  }

  const token = getToken()
  if (auth && token) {
    headers.Authorization = `Bearer ${token}`
  }

  let response
  try {
    response = await fetch(`${BASE_URL}${path}`, options)
  } catch {
    throw new ApiError('Tidak dapat terhubung ke server. Pastikan backend berjalan.', 0, null)
  }

  let payload = null
  const text = await response.text()
  if (text) {
    try {
      payload = JSON.parse(text)
    } catch {
      payload = null
    }
  }

  if (!response.ok) {
    const message = payload?.message ?? `Permintaan gagal (${response.status})`
    throw new ApiError(message, response.status, payload)
  }

  return payload?.data ?? payload
}

export const api = {
  login: (credentials) => request('/login', { method: 'POST', body: credentials, auth: false }),
  register: (payload) => request('/register', { method: 'POST', body: payload, auth: false }),
  logout: () => request('/logout', { method: 'POST' }),
  me: () => request('/user'),

  categories: () => request('/categories', { auth: false }),
  products: (params = {}) => {
    const query = new URLSearchParams()
    if (params.categoryId) query.set('category_id', params.categoryId)
    if (params.available) query.set('available', '1')
    const suffix = query.size ? `?${query}` : ''
    return request(`/products${suffix}`, { auth: false })
  },

  orders: () => request('/orders'),
  createOrder: (payload) => request('/orders', { method: 'POST', body: payload }),
  cancelOrder: (id) => request(`/orders/${id}/cancel`, { method: 'PATCH' }),

  adminOrders: (params = {}) => {
    const query = new URLSearchParams()
    if (params.status) query.set('order_status', params.status)
    const suffix = query.size ? `?${query}` : ''
    return request(`/admin/orders${suffix}`)
  },
  updateOrderStatus: (id, status) =>
    request(`/admin/orders/${id}/status`, { method: 'PATCH', body: { order_status: status } }),
  updatePaymentStatus: (id, status) =>
    request(`/admin/orders/${id}/payment-status`, {
      method: 'PATCH',
      body: { payment_status: status },
    }),
}
