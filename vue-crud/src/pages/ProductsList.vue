<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Products Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Product
      </button>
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
                  <tr v-for="product in products" :key="product.id" v-else>
                    <td>{{ product.id }}</td>
                    <td>{{ product.name }}</td>
                    <td>{{ formatPrice(product.buyprice) }}</td>
                    <td>{{ formatPrice(product.sellprice) }}</td>
                    <td>{{ product.stock }}</td>
                    <td>{{ product.supplier ? product.supplier.name : 'No Supplier' }}</td>
                    <td>{{ formatDate(product.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editProduct(product.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteProduct(product.id)">
                        <i class="fas fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" :class="{ show: showModal }" :style="{ display: showModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-backdrop fade" :class="{ show: showModal }" @click="closeModal"></div>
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
                <label for="buyprice" class="form-label">Buy Price *</label>
                <input 
                  type="number" 
                  v-model="form.buyprice"
                  class="form-control" 
                  id="buyprice" 
                  required
                  min="0"
                  :class="{ 'is-invalid': errors.buyprice }"
                >
                <div v-if="errors.buyprice" class="invalid-feedback">{{ errors.buyprice[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="sellprice" class="form-label">Sell Price *</label>
                <input 
                  type="number" 
                  v-model="form.sellprice"
                  class="form-control" 
                  id="sellprice" 
                  required
                  min="0"
                  :class="{ 'is-invalid': errors.sellprice }"
                >
                <div v-if="errors.sellprice" class="invalid-feedback">{{ errors.sellprice[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="stock" class="form-label">Stock *</label>
                <input 
                  type="number" 
                  v-model="form.stock"
                  class="form-control" 
                  id="stock" 
                  required
                  min="0"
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
                  <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                    {{ supplier.name }}
                  </option>
                </select>
                <div v-if="errors.supplier_id" class="invalid-feedback">{{ errors.supplier_id[0] }}</div>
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
  </div>
</template>

<script>
import { ref, onMounted, computed, inject } from 'vue'
import { getProducts, getProduct, createProduct, updateProduct, deleteProduct } from '@/services/products'
import { getSuppliers } from '@/services/suppliers'

export default {
  name: 'ProductsList',
  setup() {
    const showAlert = inject('showAlert')

    const products = ref([])
    const suppliers = ref([])
    const loading = ref(false)
    const showModal = ref(false)
    const submitting = ref(false)
    const editingId = ref(null)
    const errors = ref({})

    const form = ref({
      name: '',
      buyprice: '',
      sellprice: '',
      stock: '',
      supplier_id: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Product' : 'Add Product'
    })

    const loadProducts = async () => {
      try {
        loading.value = true
        const response = await getProducts()
        if (response.success) {
          products.value = response.data
        }
      } catch (error) {
        console.error('Error loading products:', error)
        showAlert('Error loading products: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
    }

    const loadSuppliers = async () => {
      try {
        const response = await getSuppliers()
        if (response.success) {
          suppliers.value = response.data
        }
      } catch (error) {
        console.error('Error loading suppliers:', error)
        showAlert('Error loading suppliers: ' + error.message, 'danger')
      }
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        name: '',
        buyprice: '',
        sellprice: '',
        stock: '',
        supplier_id: ''
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editProduct = async (id) => {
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
            supplier_id: product.supplier_id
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
      await Promise.all([loadProducts(), loadSuppliers()])
    })

    return {
      products,
      suppliers,
      loading,
      showModal,
      submitting,
      modalTitle,
      form,
      errors,
      openCreateModal,
      editProduct,
      closeModal,
      submitForm,
      deleteProduct: deleteProductHandler,
      formatDate,
      formatPrice
    }
  }
}
</script>

<style scoped>
.modal {
  background: rgba(0, 0, 0, 0.5);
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
