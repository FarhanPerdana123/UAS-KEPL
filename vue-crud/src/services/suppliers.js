import api from './api'

export const getSuppliers = async (params = {}) => {
  const res = await api.get('/suppliers', { params })
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || [],
  }
}

export const getSupplier = async (id) => {
  const res = await api.get(`/suppliers/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}

export const createSupplier = async (data) => {
  const res = await api.post('/suppliers', data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Supplier created successfully',
    data: res.data?.data || null,
  }
}

export const updateSupplier = async (id, data) => {
  const res = await api.put(`/suppliers/${id}`, data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Supplier updated successfully',
    data: res.data?.data || null,
  }
}

export const deleteSupplier = async (id) => {
  const res = await api.delete(`/suppliers/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Supplier deleted successfully',
  }
}
