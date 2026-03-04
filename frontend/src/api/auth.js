import api from './client'

export const login = async (email, password) => {
  const { data } = await api.post('/auth/login', { email, password })
  if (data.token) {
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('user', JSON.stringify(data.user))
  }
  return data
}

export const logout = async () => {
  try {
    await api.post('/auth/logout')
  } finally {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
  }
}

export const getMe = async () => {
  const { data } = await api.get('/auth/me')
  return data
}
