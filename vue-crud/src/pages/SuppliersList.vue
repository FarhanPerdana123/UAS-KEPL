<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Suppliers Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Supplier
      </button>
    </div>

    <!-- Search & Filter -->
    <div class="row mb-3 g-2">
      <div class="col-md-4">
        <div class="input-group">
          <input 
            type="text" 
            v-model="searchQuery"
            @keyup.enter="handleSearch"
            class="form-control" 
            placeholder="Search by name or product available..."
          >
          <button class="btn btn-outline-secondary" @click="clearSearch" v-if="searchQuery || productFilter">
            <i class="fas fa-times"></i>
          </button>
          <button class="btn btn-primary" @click="handleSearch">
            <i class="fas fa-search"></i> Search
          </button>
        </div>
      </div>
      <div class="col-md-3">
        <select class="form-select" v-model="productFilter" @change="handleSearch">
          <option value="">Filter by Product Available</option>
          <option v-for="option in productFilterOptions" :key="option" :value="option">
            {{ option }}
          </option>
        </select>
      </div>
    </div>

    <!-- Suppliers Table -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Suppliers List</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Product Available</th>
                    <th>Phone Number</th>
                    <th>Created At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="6" class="text-center">Loading...</td>
                  </tr>
                  <tr v-else-if="suppliers.length === 0">
                    <td colspan="6" class="text-center">No suppliers found</td>
                  </tr>
                  <tr v-for="supplier in suppliers" :key="supplier.id" v-else>
                    <td>{{ supplier.id }}</td>
                    <td>{{ supplier.name }}</td>
                    <td>{{ supplier.productAvailable }}</td>
                    <td>{{ supplier.telephoneNumber }}</td>
                    <td>{{ formatDate(supplier.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editSupplier(supplier.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteSupplier(supplier.id)">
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

    <!-- Supplier Modal -->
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
                  maxlength="255"
                  :class="{ 'is-invalid': errors.name }"
                >
                <div v-if="errors.name" class="invalid-feedback">{{ errors.name[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="productAvailable" class="form-label">Product Available *</label>
                <input 
                  type="text" 
                  v-model="form.productAvailable"
                  class="form-control" 
                  id="productAvailable" 
                  required
                  maxlength="255"
                  :class="{ 'is-invalid': errors.productAvailable }"
                >
                <div v-if="errors.productAvailable" class="invalid-feedback">{{ errors.productAvailable[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="telephoneNumber" class="form-label">Telephone Number *</label>
                <input 
                  type="text" 
                  v-model="form.telephoneNumber"
                  class="form-control" 
                  id="telephoneNumber" 
                  required
                  minlength="10"
                  maxlength="20"
                  pattern="^[0-9\\-\\+\\(\\)\\s]+$"
                  :class="{ 'is-invalid': errors.telephoneNumber }"
                >
                <div v-if="errors.telephoneNumber" class="invalid-feedback">{{ errors.telephoneNumber[0] }}</div>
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
import { getSuppliers, getSupplier, createSupplier, updateSupplier, deleteSupplier } from '@/services/suppliers'

export default {
  name: 'SuppliersList',
  setup() {
    const showAlert = inject('showAlert')

    const suppliers = ref([])
    const allSuppliers = ref([])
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
    const productFilter = ref('')
    const productFilterOptions = ref([])
    const serverPaginated = ref(false)

    const form = ref({
      name: '',
      productAvailable: '',
      telephoneNumber: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Supplier' : 'Add Supplier'
    })

    const applyLocalPagination = () => {
      const source = allSuppliers.value
      totalRecords.value = source.length
      totalPages.value = Math.max(1, Math.ceil(source.length / perPage.value)) || 1
      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value
      }
      const start = (currentPage.value - 1) * perPage.value
      suppliers.value = source.slice(start, start + perPage.value)
      buildProductFilterOptions(source)
    }

    const loadSuppliers = async () => {
      try {
        loading.value = true
        const params = {
          page: currentPage.value,
          per_page: perPage.value
        }
        const searchParts = []
        if (searchQuery.value) searchParts.push(searchQuery.value)
        if (productFilter.value) searchParts.push(productFilter.value)
        if (searchParts.length) {
          params.search = searchParts.join(' ')
        }

        const response = await getSuppliers(params)
        if (response.success) {
          const data = response.data
          serverPaginated.value = false
          allSuppliers.value = []
          if (data.data && Array.isArray(data.data)) {
            suppliers.value = data.data
            serverPaginated.value = true
            totalPages.value = data.last_page || 1
            currentPage.value = data.current_page || 1
            totalRecords.value = data.total || data.data.length || 0
            buildProductFilterOptions(data.data)
          } else if (Array.isArray(data)) {
            allSuppliers.value = data
            applyLocalPagination()
          } else {
            suppliers.value = []
            allSuppliers.value = []
            totalRecords.value = 0
            totalPages.value = 1
            currentPage.value = 1
            productFilterOptions.value = []
          }
        }
      } catch (error) {
        console.error('Error loading suppliers:', error)
        showAlert('Error loading suppliers: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
    }

    const handleSearch = () => {
      currentPage.value = 1
      loadSuppliers()
    }

    const clearSearch = () => {
      searchQuery.value = ''
      productFilter.value = ''
      currentPage.value = 1
      loadSuppliers()
    }

    const changePage = (page) => {
      if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page
        if (serverPaginated.value) {
          loadSuppliers()
        } else {
          applyLocalPagination()
        }
      }
    }

    const buildProductFilterOptions = (list) => {
      const set = new Set()
      list.forEach(item => {
        if (item?.productAvailable) {
          set.add(item.productAvailable)
        }
      })
      productFilterOptions.value = Array.from(set)
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        name: '',
        productAvailable: '',
        telephoneNumber: ''
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editSupplier = async (id) => {
      try {
        const response = await getSupplier(id)
        if (response.success) {
          const supplier = response.data
          editingId.value = id
          form.value = {
            name: supplier.name,
            productAvailable: supplier.productAvailable,
            telephoneNumber: supplier.telephoneNumber
          }
          errors.value = {}
          showModal.value = true
          document.body.style.overflow = 'hidden'
        }
      } catch (error) {
        console.error('Error loading supplier:', error)
        showAlert('Error loading supplier: ' + error.message, 'danger')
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
          response = await updateSupplier(editingId.value, form.value)
        } else {
          response = await createSupplier(form.value)
        }

        if (response.success) {
          closeModal()
          await loadSuppliers()
          showAlert(response.message || 'Saved successfully', 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          console.error('Error saving supplier:', error)
          showAlert('Error saving supplier: ' + error.message, 'danger')
        }
      } finally {
        submitting.value = false
      }
    }

    const deleteSupplierHandler = async (id) => {
      if (confirm('Are you sure you want to delete this supplier?')) {
        try {
          const response = await deleteSupplier(id)
          if (response.success) {
            await loadSuppliers()
            showAlert(response.message, 'success')
          }
        } catch (error) {
          console.error('Error deleting supplier:', error)
          showAlert('Error deleting supplier: ' + error.message, 'danger')
        }
      }
    }

    const formatDate = (dateString) => {
      if (!dateString) return '-'
      return new Date(dateString).toLocaleDateString()
    }

    onMounted(async () => {
      await loadSuppliers()
    })

    return {
      suppliers,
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
      productFilter,
      productFilterOptions,
      openCreateModal,
      editSupplier,
      closeModal,
      submitForm,
      deleteSupplier: deleteSupplierHandler,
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
