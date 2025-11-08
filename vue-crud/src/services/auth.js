import api from './api'

// Backend response shape: { success, message, data }
export const login = async (credentials) => {
  const res = await api.post('/login', credentials)
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}

export const register = async (userData) => {
  const res = await api.post('/register', userData)
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}

export const logout = async () => {
  const res = await api.post('/logout')
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Logged out successfully',
  }
}

export const getUser = async () => {
  const res = await api.get('/user')
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}
