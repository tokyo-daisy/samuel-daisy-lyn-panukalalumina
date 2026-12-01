
// One place for all calls to your PHP API.

const TOKEN_KEY = 'panukala_token'

// Save token after login
export function setToken(token) {
  localStorage.setItem(TOKEN_KEY, token)
}

// Remove token during logout
export function clearToken() {
  localStorage.removeItem(TOKEN_KEY)
}

// Send request to PHP API
async function request(path, options = {}) {
  const token = localStorage.getItem(TOKEN_KEY)

  const headers = {
    'Content-Type': 'application/json',
    ...(token ? { Authorization: `Bearer ${token}` } : {}),
    ...options.headers,
  }

  const res = await fetch(`/api/${path}`, {
    ...options,
    headers,
  })

  const data = await res.json().catch(() => ({}))

  if (!res.ok) {
    throw new Error(data.error || `Request failed (${res.status})`)
  }

  return data
}

// API functions
export const api = {
  get: (path) => request(path),

  post: (path, body) =>
    request(path, {
      method: 'POST',
      body: JSON.stringify(body),
    }),

  put: (path, body) =>
    request(path, {
      method: 'PUT',
      body: JSON.stringify(body),
    }),

  del: (path) =>
    request(path, {
      method: 'DELETE',
    }),
}
