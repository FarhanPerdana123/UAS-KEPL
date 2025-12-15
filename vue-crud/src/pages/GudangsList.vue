<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Gudang Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Gudang
      </button>
    </div>

    <!-- Search -->
    <div class="row mb-3">
      <div class="col-md-6 col-lg-5">
        <div class="input-group">
          <input 
            type="text" 
            v-model="searchQuery"
            @keyup.enter="handleSearch"
            class="form-control" 
            placeholder="Search by name, address, or phone..."
          >
          <button class="btn btn-outline-secondary" @click="clearSearch" v-if="searchQuery">
            <i class="fas fa-times"></i>
          </button>
          <button class="btn btn-primary" @click="handleSearch">
            <i class="fas fa-search"></i> Search
          </button>
        </div>
      </div>
    </div>

    <!-- Gudang Table -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Gudang List</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Products Count</th>
                    <th>Created At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="7" class="text-center">Loading...</td>
                  </tr>
                  <tr v-else-if="gudangs.length === 0">
                    <td colspan="7" class="text-center">No gudangs found</td>
                  </tr>
                  <tr v-for="gudang in gudangs" :key="gudang?.id || Math.random()" v-else>
                    <td>{{ gudang?.id || '-' }}</td>
                    <td>{{ gudang?.name || '-' }}</td>
                    <td>{{ gudang?.address || '-' }}</td>
                    <td>{{ gudang?.phone || '-' }}</td>
                    <td>{{ gudang?.products ? gudang.products.length : 0 }}</td>
                    <td>{{ formatDate(gudang?.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editGudang(gudang?.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteGudang(gudang?.id)">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3" v-if="totalPages > 1">
              <div>
                <span class="text-muted">Page {{ currentPage }} of {{ totalPages }}</span>
              </div>
              <nav>
                <ul class="pagination mb-0">
                  <li class="page-item" :class="{ disabled: currentPage === 1 }">
                    <a class="page-link" href="#" @click.prevent="changePage(currentPage - 1)">Previous</a>
                  </li>
                  <li 
                    v-for="page in totalPages" 
                    :key="page" 
                    class="page-item" 
                    :class="{ active: currentPage === page }"
                  >
                    <a class="page-link" href="#" @click.prevent="changePage(page)">{{ page }}</a>
                  </li>
                  <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                    <a class="page-link" href="#" @click.prevent="changePage(currentPage + 1)">Next</a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Gudang Modal -->
    <div class="modal fade" :class="{ show: showModal }" :style="{ display: showModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ modalTitle }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <form @submit.prevent="submitForm">
            <div class="modal-body">
              <div class="mb-3">
                <label for="name" class="form-label">Name *</label>
                <input 
                  type="text" 
                  v-model="form.name"
                  class="form-control" 
                  id="name" 
                  required
                  :class="{ 'is-invalid': errors.name }"
                >
                <div v-if="errors.name" class="invalid-feedback">{{ errors.name[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="address" class="form-label">Address *</label>
                <input 
                  type="text" 
                  v-model="form.address"
                  class="form-control" 
                  id="address" 
                  required
                  :class="{ 'is-invalid': errors.address }"
                >
                <div v-if="errors.address" class="invalid-feedback">{{ errors.address[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="phone" class="form-label">Phone *</label>
                <input 
                  type="text" 
                  v-model="form.phone"
                  class="form-control" 
                  id="phone" 
                  required
                  :class="{ 'is-invalid': errors.phone }"
                >
                <div v-if="errors.phone" class="invalid-feedback">{{ errors.phone[0] }}</div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
              <button type="submit" class="btn btn-primary" :disabled="submitting">
                <span v-if="submitting">Saving...</span>
                <span v-else>Save</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    
    <!-- Modal Backdrop -->
    <div v-if="showModal" class="modal-backdrop fade show" @click="closeModal"></div>
  </div>
</template>

<script>
import { ref, onMounted, computed, inject } from 'vue'
import gudangsService from '@/services/gudangs'

export default {
  name: 'GudangsList',
  setup() {
    const showAlert = inject('showAlert')

    const gudangs = ref([])
    const allGudangs = ref([])
    const loading = ref(false)
    const showModal = ref(false)
    const submitting = ref(false)
    const editingId = ref(null)
    const errors = ref({})
    const searchQuery = ref('')
    const currentPage = ref(1)
    const totalPages = ref(1)
    const perPage = ref(5)
    const totalRecords = ref(0)
    const filters = ref({})
    const serverPaginated = ref(false)

    const form = ref({
      name: '',
      address: '',
      phone: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Gudang' : 'Add Gudang'
    })

    const applyLocalPagination = () => {
      const total = allGudangs.value.length
      totalRecords.value = total
      totalPages.value = Math.max(1, Math.ceil(total / perPage.value)) || 1
      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value
      }
      const start = (currentPage.value - 1) * perPage.value
      gudangs.value = allGudangs.value.slice(start, start + perPage.value)
    }

    const loadGudangs = async () => {
      try {
        loading.value = true
        const params = {
          page: currentPage.value,
          per_page: perPage.value
        }
        if (searchQuery.value) {
          params.search = searchQuery.value
        }
        // no product filter
        const response = await gudangsService.getAll(params)
        if (response.data.success) {
          let data = response.data.data
          serverPaginated.value = false
          allGudangs.value = []

          // Handle Laravel pagination structure
          if (data?.data && Array.isArray(data.data)) {
            serverPaginated.value = true
            gudangs.value = data.data
            totalPages.value = data.last_page || 1
            currentPage.value = data.current_page || 1
            totalRecords.value = data.total || data.data.length || 0
          } else if (Array.isArray(data)) {
            allGudangs.value = data
            applyLocalPagination()
          } else {
            gudangs.value = []
            totalRecords.value = 0
            totalPages.value = 1
            currentPage.value = 1
          }
        }
      } catch (error) {
        console.error('Error loading gudangs:', error)
        showAlert('Error loading gudangs: ' + error.message, 'danger')
        gudangs.value = []
        allGudangs.value = []
        totalRecords.value = 0
        totalPages.value = 1
        currentPage.value = 1
      } finally {
        loading.value = false
      }
    }

    const handleSearch = () => {
      currentPage.value = 1
      loadGudangs()
    }

    const clearSearch = () => {
      searchQuery.value = ''
      currentPage.value = 1
      loadGudangs()
    }

    const changePage = (page) => {
      if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page
        if (serverPaginated.value) {
          loadGudangs()
        } else {
          applyLocalPagination()
        }
      }
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        name: '',
        address: '',
        phone: ''
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editGudang = async (id) => {
      try {
        const response = await gudangsService.getById(id)
        if (response.data.success) {
          const gudang = response.data.data
          editingId.value = id
          form.value = {
            name: gudang.name,
            address: gudang.address,
            phone: gudang.phone
          }
          errors.value = {}
          showModal.value = true
          document.body.style.overflow = 'hidden'
        }
      } catch (error) {
        console.error('Error loading gudang:', error)
        showAlert('Error loading gudang: ' + error.message, 'danger')
      }
    }

    const closeModal = () => {
      showModal.value = false
      document.body.style.overflow = 'auto'
    }

    const submitForm = async () => {
      try {
        submitting.value = true
        errors.value = {}

        let response
        if (editingId.value) {
          response = await gudangsService.update(editingId.value, form.value)
        } else {
          response = await gudangsService.create(form.value)
        }

        if (response.data.success) {
          closeModal()
          await loadGudangs()
          showAlert(response.data.message || 'Saved successfully', 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          console.error('Error saving gudang:', error)
          showAlert('Error saving gudang: ' + error.message, 'danger')
        }
      } finally {
        submitting.value = false
      }
    }

    const deleteGudangHandler = async (id) => {
      if (confirm('Are you sure you want to delete this gudang?')) {
        try {
          const response = await gudangsService.delete(id)
          if (response.data.success) {
            await loadGudangs()
            showAlert(response.data.message, 'success')
          }
        } catch (error) {
          console.error('Error deleting gudang:', error)
          showAlert('Error deleting gudang: ' + error.message, 'danger')
        }
      }
    }

    const formatDate = (dateString) => {
      if (!dateString) return '-'
      return new Date(dateString).toLocaleDateString()
    }

    onMounted(async () => {
      await loadGudangs()
    })

    return {
      gudangs,
      loading,
      showModal,
      submitting,
      modalTitle,
      form,
      errors,
      searchQuery,
      currentPage,
      totalPages,
      totalRecords,
      perPage,
      openCreateModal,
      editGudang,
      closeModal,
      submitForm,
      deleteGudang: deleteGudangHandler,
      formatDate,
      handleSearch,
      clearSearch,
      changePage
    }
  }
}
</script>

<style scoped>
.modal {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1050;
  width: 100%;
  height: 100%;
  overflow-x: hidden;
  overflow-y: auto;
  outline: 0;
}
.modal.show {
  display: block !important;
}
.modal-dialog {
  position: relative;
  width: auto;
  margin: 1.75rem auto;
  max-width: 500px;
}
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1040;
  width: 100vw;
  height: 100vh;
  background-color: #000;
}
.modal-backdrop.show {
  opacity: 0.5;
}
</style>
