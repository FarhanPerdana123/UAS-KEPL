import api from './api'

export default {
    // Get all categories
    getAll(params = {}) {
        return api.get('/categories', { params })
    },

    // Get single category
    getById(id) {
        return api.get(`/categories/${id}`)
    },

    // Create new category
    create(data) {
        return api.post('/categories', data)
    },

    // Update category
    update(id, data) {
        return api.put(`/categories/${id}`, data)
    },

    // Delete category
    delete(id) {
        return api.delete(`/categories/${id}`)
    }
}
