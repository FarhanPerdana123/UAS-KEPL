import api from './api'

export const getProducts = async (params = {}) => {
  const res = await api.get('/products', { params })
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || [],
  }
}

export const getProduct = async (id) => {
  const res = await api.get(`/products/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}

export const createProduct = async (data) => {
  const res = await api.post('/products', data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Product created successfully',
    data: res.data?.data || null,
  }
}

export const updateProduct = async (id, data) => {
  const res = await api.put(`/products/${id}`, data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Product updated successfully',
    data: res.data?.data || null,
  }
}

export const deleteProduct = async (id) => {
  const res = await api.delete(`/products/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Product deleted successfully',
  }
}
