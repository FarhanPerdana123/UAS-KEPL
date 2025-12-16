<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Category Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Category
      </button>
    </div>

    <!-- Search & Filter -->
    <div class="row mb-3 g-2">
      <div class="col-md-6 col-lg-5">
        <div class="input-group">
          <input 
            type="text" 
            v-model="searchQuery"
            @keyup.enter="handleSearch"
            class="form-control" 
            placeholder="Search by name or description..."
          >
          <button class="btn btn-outline-secondary" @click="clearSearch" v-if="searchQuery || filters.category_name">
            <i class="fas fa-times"></i>
          </button>
          <button class="btn btn-primary" @click="handleSearch">
            <i class="fas fa-search"></i> Search
          </button>
        </div>
      </div>
      <div class="col-md-4 col-lg-3">
        <select class="form-select" v-model="filters.category_name" @change="handleSearch">
          <option value="">Filter by Category</option>
          <option v-for="option in categoryFilterOptions" :key="option" :value="option">
            {{ option }}
          </option>
        </select>
      </div>
    </div>

    <!-- Category Table -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Category List</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Product</th>
                    <th>Created At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="6" class="text-center">Loading...</td>
                  </tr>
                  <tr v-else-if="categories.length === 0">
                    <td colspan="6" class="text-center">No categories found</td>
                  </tr>
                  <tr v-for="category in categories" :key="category.id" v-else>
                    <td>{{ category.id }}</td>
                    <td>{{ category.name }}</td>
                    <td>{{ category.description }}</td>
                    <td>{{ category.product ? category.product.name : 'No Product' }}</td>
                    <td>{{ formatDate(category.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editCategory(category.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteCategory(category.id)">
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

    <!-- Category Modal -->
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
                <label for="description" class="form-label">Description *</label>
                <input 
                  type="text" 
                  v-model="form.description"
                  class="form-control" 
                  id="description" 
                  required
                  :class="{ 'is-invalid': errors.description }"
                >
                <div v-if="errors.description" class="invalid-feedback">{{ errors.description[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="product_id" class="form-label">Product *</label>
                <select 
                  v-model="form.product_id"
                  class="form-control" 
                  id="product_id" 
                  required
                  :class="{ 'is-invalid': errors.product_id }"
                >
                  <option value="">Select Product...</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }}
                  </option>
                </select>
                <div v-if="errors.product_id" class="invalid-feedback">{{ errors.product_id[0] }}</div>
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
import categoriesService from '@/services/categories'
import { getProducts } from '@/services/products'

export default {
  name: 'CategoriesList',
  setup() {
    const showAlert = inject('showAlert')

    const categories = ref([])
    const allCategories = ref([])
    const products = ref([])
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
    const filters = ref({
      category_name: ''
    })
    const categoryFilterOptions = ref([])
    const serverPaginated = ref(false)

    const form = ref({
      name: '',
      description: '',
      product_id: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Category' : 'Add Category'
    })

    const applyLocalPagination = () => {
      const source = allCategories.value
      totalRecords.value = source.length
      totalPages.value = Math.max(1, Math.ceil(source.length / perPage.value)) || 1
      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value
      }
      const start = (currentPage.value - 1) * perPage.value
      categories.value = source.slice(start, start + perPage.value)
      buildCategoryFilterOptions(source)
    }

    const loadCategories = async () => {
      try {
        loading.value = true
        const params = {
          page: currentPage.value,
          per_page: perPage.value
        }
        if (searchQuery.value || filters.value.category_name) {
          const parts = []
          if (searchQuery.value) parts.push(searchQuery.value)
          if (filters.value.category_name) parts.push(filters.value.category_name)
          params.search = parts.join(' ')
        }
        const response = await categoriesService.getAll(params)
        if (response.data.success) {
          const data = response.data.data
          serverPaginated.value = false
          allCategories.value = []
          // Handle Laravel pagination structure
          if (data.data && Array.isArray(data.data)) {
            categories.value = data.data
            serverPaginated.value = true
            totalPages.value = data.last_page || 1
            currentPage.value = data.current_page || 1
            totalRecords.value = data.total || 0
            buildCategoryFilterOptions(data.data)
          } else if (Array.isArray(data)) {
            allCategories.value = data
            applyLocalPagination()
          } else {
            categories.value = []
            allCategories.value = []
            totalRecords.value = 0
            categoryFilterOptions.value = []
          }
        }
      } catch (error) {
        console.error('Error loading categories:', error)
        showAlert('Error loading categories: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
    }

    const loadProducts = async () => {
      try {
        const response = await getProducts({ per_page: 100 })
        if (response.success) {
          // Handle pagination structure from products API
          const data = response.data
          if (data.data && Array.isArray(data.data)) {
            products.value = data.data
          } else if (Array.isArray(data)) {
            products.value = data
          } else {
            products.value = []
          }
        }
      } catch (error) {
        console.error('Error loading products:', error)
        showAlert('Error loading products: ' + error.message, 'danger')
      }
    }

    const buildCategoryFilterOptions = (list) => {
      const set = new Set()
      list.forEach(item => {
        if (item?.name) {
          set.add(item.name)
        }
      })
      categoryFilterOptions.value = Array.from(set)
    }

    const handleSearch = () => {
      currentPage.value = 1
      loadCategories()
    }

    const clearSearch = () => {
      searchQuery.value = ''
      filters.value.category_name = ''
      currentPage.value = 1
      loadCategories()
    }

    const changePage = (page) => {
      if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page
        if (serverPaginated.value) {
          loadCategories()
        } else {
          applyLocalPagination()
        }
      }
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        name: '',
        description: '',
        product_id: ''
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editCategory = async (id) => {
      try {
        const response = await categoriesService.getById(id)
        if (response.data.success) {
          const category = response.data.data
          editingId.value = id
          form.value = {
            name: category.name,
            description: category.description,
            product_id: category.product_id
          }
          errors.value = {}
          showModal.value = true
          document.body.style.overflow = 'hidden'
        }
      } catch (error) {
        console.error('Error loading category:', error)
        showAlert('Error loading category: ' + error.message, 'danger')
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
          response = await categoriesService.update(editingId.value, form.value)
        } else {
          response = await categoriesService.create(form.value)
        }

        if (response.data.success) {
          closeModal()
          await loadCategories()
          showAlert(response.data.message || 'Saved successfully', 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          console.error('Error saving category:', error)
          showAlert('Error saving category: ' + error.message, 'danger')
        }
      } finally {
        submitting.value = false
      }
    }

    const deleteCategoryHandler = async (id) => {
      if (confirm('Are you sure you want to delete this category?')) {
        try {
          const response = await categoriesService.delete(id)
          if (response.data.success) {
            await loadCategories()
            showAlert(response.data.message, 'success')
          }
        } catch (error) {
          console.error('Error deleting category:', error)
          showAlert('Error deleting category: ' + error.message, 'danger')
        }
      }
    }

    const formatDate = (dateString) => {
      if (!dateString) return '-'
      return new Date(dateString).toLocaleDateString()
    }

    onMounted(async () => {
      await Promise.all([loadCategories(), loadProducts()])
    })

    return {
      categories,
      products,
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
      filters,
      categoryFilterOptions,
      openCreateModal,
      editCategory,
      closeModal,
      submitForm,
      deleteCategory: deleteCategoryHandler,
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
