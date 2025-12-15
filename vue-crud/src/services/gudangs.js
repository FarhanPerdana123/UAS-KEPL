import api from './api'

export default {
    // Get all gudangs
    getAll(params = {}) {
        return api.get('/gudangs', { params })
    },

    // Get single gudang
    getById(id) {
        return api.get(`/gudangs/${id}`)
    },

    // Create new gudang
    create(data) {
        return api.post('/gudangs', data)
    },

    // Update gudang
    update(id, data) {
        return api.put(`/gudangs/${id}`, data)
    },

    // Delete gudang
    delete(id) {
        return api.delete(`/gudangs/${id}`)
    }
}
