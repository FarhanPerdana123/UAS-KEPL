<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Products Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Product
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
            placeholder="Search by name or supplier..."
          >
          <button class="btn btn-outline-secondary" @click="clearSearch" v-if="searchQuery || filters.supplier_id || filters.product_name">
            <i class="fas fa-times"></i>
          </button>
          <button class="btn btn-primary" @click="handleSearch">
            <i class="fas fa-search"></i> Search
          </button>
        </div>
      </div>
      <div class="col-md-3">
        <select class="form-select" v-model="filters.supplier_id" @change="handleSearch">
          <option value="">Filter by Supplier</option>
          <option v-for="supplier in supplierOptions" :key="supplier.id" :value="supplier.id">
            {{ supplier.name }}
          </option>
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select" v-model="filters.product_name" @change="handleProductNameFilter">
          <option value="">Filter by Product Name</option>
          <option v-for="name in productNameOptions" :key="name" :value="name">
            {{ name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Products Table -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Products List</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Buy Price</th>
                    <th>Sell Price</th>
                    <th>Stock</th>
                    <th>Supplier</th>
                    <th>Created At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="8" class="text-center">Loading...</td>
                  </tr>
                  <tr v-else-if="products.length === 0">
                    <td colspan="8" class="text-center">No products found</td>
                  </tr>
                  <tr v-for="(product, idx) in products" :key="product?.id ?? product?.name ?? idx" v-else>
                    <td>{{ product?.id ?? '-' }}</td>
                    <td>{{ product?.name ?? '-' }}</td>
                    <td>{{ formatPrice(product?.buyprice) }}</td>
                    <td>{{ formatPrice(product?.sellprice) }}</td>
                    <td>{{ product?.stock ?? 0 }}</td>
                    <td>{{ product?.supplier ? product.supplier.name : 'No Supplier' }}</td>
                    <td>{{ formatDate(product?.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editProduct(product?.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteProduct(product?.id)">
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

    <!-- Product Modal -->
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
                <label for="buyprice" class="form-label">Buy Price *</label>
                <input 
                  type="number" 
                  v-model.number="form.buyprice"
                  class="form-control" 
                  id="buyprice" 
                  required
                  min="0"
                  step="1"
                  :class="{ 'is-invalid': errors.buyprice }"
                >
                <div v-if="errors.buyprice" class="invalid-feedback">{{ errors.buyprice[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="sellprice" class="form-label">Sell Price *</label>
                <input 
                  type="number" 
                  v-model.number="form.sellprice"
                  class="form-control" 
                  id="sellprice" 
                  required
                  min="0"
                  step="1"
                  :class="{ 'is-invalid': errors.sellprice }"
                >
                <div v-if="errors.sellprice" class="invalid-feedback">{{ errors.sellprice[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="stock" class="form-label">Stock *</label>
                <input 
                  type="number" 
                  v-model.number="form.stock"
                  class="form-control" 
                  id="stock" 
                  required
                  min="0"
                  step="1"
                  :class="{ 'is-invalid': errors.stock }"
                >
                <div v-if="errors.stock" class="invalid-feedback">{{ errors.stock[0] }}</div>
              </div>

              <div class="mb-3">
                <label for="supplier_id" class="form-label">Supplier *</label>
                <select 
                  v-model="form.supplier_id"
                  class="form-control" 
                  id="supplier_id" 
                  required
                  :class="{ 'is-invalid': errors.supplier_id }"
                >
                  <option value="">Select Supplier...</option>
                  <option v-for="supplier in supplierOptions" :key="supplier.id" :value="supplier.id">
                    {{ supplier.name }}
                  </option>
                </select>
                <div v-if="errors.supplier_id" class="invalid-feedback">{{ errors.supplier_id[0] }}</div>
              </div>

              <div class="mb-3">
                <label for="gudang_id" class="form-label">Gudang *</label>
                <select 
                  v-model="form.gudang_id"
                  class="form-control" 
                  id="gudang_id" 
                  required
                  :class="{ 'is-invalid': errors.gudang_id }"
                >
                  <option value="">Select Gudang...</option>
                  <option v-for="gudang in gudangOptions" :key="gudang.id" :value="gudang.id">
                    {{ gudang.name }}
                  </option>
                </select>
                <div v-if="errors.gudang_id" class="invalid-feedback">{{ errors.gudang_id[0] }}</div>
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
import { getProducts, getProduct, createProduct, updateProduct, deleteProduct } from '@/services/products'
import { getSuppliers } from '@/services/suppliers'
import gudangsService from '@/services/gudangs'

export default {
  name: 'ProductsList',
  setup() {
    const showAlert = inject('showAlert')

    const products = ref([])
    const allProducts = ref([])
    const suppliers = ref([])
    const gudangs = ref([])
    const productNameOptions = ref([])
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
      supplier_id: '',
      product_name: ''
    })
    const serverPaginated = ref(false)

    const form = ref({
      name: '',
      buyprice: '',
      sellprice: '',
      stock: '',
      supplier_id: '',
      gudang_id: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Product' : 'Add Product'
    })

    const supplierOptions = computed(() => {
      const list = Array.isArray(suppliers.value) ? suppliers.value : []
      return list.filter(
        supplier => supplier && supplier.id !== null && supplier.id !== undefined
      )
    })

    const gudangOptions = computed(() => {
      const list = Array.isArray(gudangs.value) ? gudangs.value : []
      return list.filter(gudang => gudang && gudang.id !== null && gudang.id !== undefined)
    })

    const applyLocalPagination = () => {
      const source = allProducts.value
      totalRecords.value = source.length
      totalPages.value = Math.max(1, Math.ceil(source.length / perPage.value)) || 1
      if (currentPage.value > totalPages.value) {
        currentPage.value = totalPages.value
      }
      const start = (currentPage.value - 1) * perPage.value
      products.value = source.slice(start, start + perPage.value)
      buildProductNameOptions(source)
    }

    const loadProducts = async () => {
      try {
        loading.value = true
        const params = {
          page: currentPage.value,
          per_page: perPage.value
        }
        const searchParts = []
        if (searchQuery.value) {
          searchParts.push(searchQuery.value)
        }
        if (filters.value.product_name) {
          searchParts.push(filters.value.product_name)
        }
        if (searchParts.length) {
          params.search = searchParts.join(' ')
        }
        if (filters.value.supplier_id) {
          params.supplier_id = filters.value.supplier_id
        }

        const response = await getProducts(params)
        if (response.success) {
          const payload = response.data
          let dataArray = []
          serverPaginated.value = false
          allProducts.value = []

          if (payload && Array.isArray(payload.data)) {
            dataArray = payload.data
            if (typeof payload.last_page !== 'undefined') {
              serverPaginated.value = true
              totalPages.value = payload.last_page || 1
              currentPage.value = payload.current_page || 1
              totalRecords.value = payload.total ?? dataArray.length ?? 0
            }
          } else if (Array.isArray(payload)) {
            dataArray = payload
          }

          dataArray = (dataArray || []).filter(item => item && (item.id != null || item.name))

          if (serverPaginated.value) {
            products.value = dataArray
            buildProductNameOptions(dataArray)
          } else {
            allProducts.value = dataArray
            applyLocalPagination()
          }

          if (!dataArray.length) {
            productNameOptions.value = []
            totalPages.value = 1
            totalRecords.value = 0
          }
        } else {
          products.value = []
          allProducts.value = []
          productNameOptions.value = []
          totalPages.value = 1
          currentPage.value = 1
          totalRecords.value = 0
          serverPaginated.value = false
        }
      } catch (error) {
        console.error('Error loading products:', error)
        showAlert('Error loading products: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
    }

    const handleSearch = () => {
      currentPage.value = 1
      loadProducts()
    }

    const clearSearch = () => {
      searchQuery.value = ''
      filters.value.product_name = ''
      filters.value.supplier_id = ''
      currentPage.value = 1
      loadProducts()
    }

    const changePage = (page) => {
      if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page
        if (serverPaginated.value) {
          loadProducts()
        } else {
          applyLocalPagination()
        }
      }
    }

    const loadSuppliers = async () => {
      try {
        const response = await getSuppliers({ per_page: 100 })
        if (response.success) {
          const data = response.data
          if (data?.data && Array.isArray(data.data)) {
            suppliers.value = data.data
          } else if (Array.isArray(data)) {
            suppliers.value = data
          } else {
            suppliers.value = []
          }
        } else {
          suppliers.value = []
        }
      } catch (error) {
        console.error('Error loading suppliers:', error)
        showAlert('Error loading suppliers: ' + error.message, 'danger')
      }
    }

    const loadGudangs = async () => {
      try {
        const response = await gudangsService.getAll({ per_page: 100 })
        if (response.data?.success) {
          const data = response.data.data
          if (data?.data && Array.isArray(data.data)) {
            gudangs.value = data.data
          } else if (Array.isArray(data)) {
            gudangs.value = data
          } else {
            gudangs.value = []
          }
        }
      } catch (error) {
        console.error('Error loading gudangs:', error)
        showAlert('Error loading gudangs: ' + error.message, 'danger')
      }
    }

    const buildProductNameOptions = (list) => {
      const set = new Set()
      list.forEach(item => {
        if (item?.name) {
          set.add(item.name)
        }
      })
      productNameOptions.value = Array.from(set)
    }

    const handleProductNameFilter = () => {
      // when selecting from dropdown, apply as search
      currentPage.value = 1
      loadProducts()
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        name: '',
        buyprice: '',
        sellprice: '',
        stock: '',
        supplier_id: '',
        gudang_id: ''
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editProduct = async (id) => {
      if (id === null || id === undefined) {
        return
      }
      try {
        const response = await getProduct(id)
        if (response.success) {
          const product = response.data
          editingId.value = id
          form.value = {
            name: product.name,
            buyprice: product.buyprice,
            sellprice: product.sellprice,
            stock: product.stock,
            supplier_id: product.supplier_id,
            gudang_id: product.gudang_id
          }
          errors.value = {}
          showModal.value = true
          document.body.style.overflow = 'hidden'
        }
      } catch (error) {
        console.error('Error loading product:', error)
        showAlert('Error loading product: ' + error.message, 'danger')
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

        if (form.value.sellprice && form.value.buyprice && Number(form.value.sellprice) <= Number(form.value.buyprice)) {
          errors.value.sellprice = ['Sell price must be greater than buy price']
          submitting.value = false
          return
        }

        let response
        if (editingId.value) {
          response = await updateProduct(editingId.value, form.value)
        } else {
          response = await createProduct(form.value)
        }

        if (response.success) {
          closeModal()
          await loadProducts()
          showAlert(response.message || 'Saved successfully', 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          console.error('Error saving product:', error)
          showAlert('Error saving product: ' + error.message, 'danger')
        }
      } finally {
        submitting.value = false
      }
    }

    const deleteProductHandler = async (id) => {
      if (id === null || id === undefined) {
        return
      }
      if (confirm('Are you sure you want to delete this product?')) {
        try {
          const response = await deleteProduct(id)
          if (response.success) {
            await loadProducts()
            showAlert(response.message, 'success')
          }
        } catch (error) {
          console.error('Error deleting product:', error)
          showAlert('Error deleting product: ' + error.message, 'danger')
        }
      }
    }

    const formatDate = (dateString) => {
      if (!dateString) return '-'
      return new Date(dateString).toLocaleDateString()
    }

    const formatPrice = (price) => {
      if (!price && price !== 0) return '-'
      return 'Rp ' + parseInt(price).toLocaleString()
    }

    onMounted(async () => {
      await Promise.all([loadProducts(), loadSuppliers(), loadGudangs()])
    })

    return {
      products,
      suppliers,
      supplierOptions,
      gudangs,
      gudangOptions,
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
      productNameOptions,
      openCreateModal,
      editProduct,
      closeModal,
      submitForm,
      deleteProduct: deleteProductHandler,
      formatDate,
      formatPrice,
      handleSearch,
      clearSearch,
      changePage,
      handleProductNameFilter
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
