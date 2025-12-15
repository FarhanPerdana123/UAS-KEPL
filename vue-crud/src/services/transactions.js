import api from './api'

export const getTransactions = async (params = {}) => {
  const res = await api.get('/transactions', { params })
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || [],
  }
}

export const getTransaction = async (id) => {
  const res = await api.get(`/transactions/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message,
    data: res.data?.data || null,
  }
}

export const createTransaction = async (data) => {
  const res = await api.post('/transactions', data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Transaction created successfully',
    data: res.data?.data || null,
  }
}

export const updateTransaction = async (id, data) => {
  const res = await api.put(`/transactions/${id}`, data)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Transaction updated successfully',
    data: res.data?.data || null,
  }
}

export const deleteTransaction = async (id) => {
  const res = await api.delete(`/transactions/${id}`)
  return {
    success: res.data?.success === true,
    message: res.data?.message || 'Transaction deleted successfully',
  }
}
