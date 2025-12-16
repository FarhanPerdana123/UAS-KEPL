<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Suppliers Management</h2>
      <button class="btn btn-primary" @click="openCreateModal">
        <i class="fas fa-plus"></i> Add Supplier
      </button>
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
          </div>
        </div>
      </div>
    </div>

    <!-- Supplier Modal -->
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
                <label for="productAvailable" class="form-label">Product Available *</label>
                <input 
                  type="text" 
                  v-model="form.productAvailable"
                  class="form-control" 
                  id="productAvailable" 
                  required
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
    const loading = ref(false)
    const showModal = ref(false)
    const submitting = ref(false)
    const editingId = ref(null)
    const errors = ref({})

    const form = ref({
      name: '',
      productAvailable: '',
      telephoneNumber: ''
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Supplier' : 'Add Supplier'
    })

    const loadSuppliers = async () => {
      try {
        loading.value = true
        const response = await getSuppliers()
        if (response.success) {
          suppliers.value = response.data
        }
      } catch (error) {
        console.error('Error loading suppliers:', error)
        showAlert('Error loading suppliers: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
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
      openCreateModal,
      editSupplier,
      closeModal,
      submitForm,
      deleteSupplier: deleteSupplierHandler,
      formatDate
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
