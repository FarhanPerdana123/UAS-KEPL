<template>
  <div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Transactions Management</h2>
      <button class="btn btn-primary" @click="openCreateModal()">
        <i class="fas fa-plus"></i> Add Transaction
      </button>
    </div>

    <!-- Transactions Table -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="mb-0">Transactions List</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Transaction Date</th>
                    <th>Price</th>
                    <th>Amount</th>
                    <th>Sold</th>
                    <th>Remaining</th>
                    <th>Created At</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="loading">
                    <td colspan="9" class="text-center">Loading...</td>
                  </tr>
                  <tr v-else-if="transactions.length === 0">
                    <td colspan="9" class="text-center">No transactions found</td>
                  </tr>
                  <tr v-for="transaction in transactions" :key="transaction.id" v-else>
                    <td>{{ transaction.id }}</td>
                    <td>{{ transaction.product ? transaction.product.name : 'No Product' }}</td>
                    <td>{{ formatDate(transaction.transactionDate) }}</td>
                    <td>{{ formatPrice(transaction.price) }}</td>
                    <td>{{ transaction.amount || 0 }}</td>
                    <td>{{ transaction.sold || 0 }}</td>
                    <td>{{ calculateRemaining(transaction) }}</td>
                    <td>{{ formatDate(transaction.created_at) }}</td>
                    <td class="table-actions">
                      <button class="btn btn-sm btn-warning me-2" @click="editTransaction(transaction.id)">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-sm btn-danger" @click="deleteTransaction(transaction.id)">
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

    <!-- Transaction Modal -->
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
              
              <div class="mb-3">
                <label for="transactionDate" class="form-label">Transaction Date *</label>
                <input 
                  type="date" 
                  v-model="form.transactionDate"
                  class="form-control" 
                  id="transactionDate" 
                  required
                  :class="{ 'is-invalid': errors.transactionDate }"
                >
                <div v-if="errors.transactionDate" class="invalid-feedback">{{ errors.transactionDate[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input 
                  type="number" 
                  v-model="form.price"
                  class="form-control" 
                  id="price" 
                  min="0"
                  :class="{ 'is-invalid': errors.price }"
                >
                <div v-if="errors.price" class="invalid-feedback">{{ errors.price[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input 
                  type="number" 
                  v-model="form.amount"
                  class="form-control" 
                  id="amount" 
                  min="0"
                  :class="{ 'is-invalid': errors.amount }"
                >
                <div v-if="errors.amount" class="invalid-feedback">{{ errors.amount[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="sold" class="form-label">Sold</label>
                <input 
                  type="number" 
                  v-model="form.sold"
                  class="form-control" 
                  id="sold" 
                  min="0"
                  :class="{ 'is-invalid': errors.sold }"
                >
                <div v-if="errors.sold" class="invalid-feedback">{{ errors.sold[0] }}</div>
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
import { getTransactions, getTransaction, createTransaction, updateTransaction, deleteTransaction } from '@/services/transactions'
import { getProducts } from '@/services/products'

export default {
  name: 'TransactionsList',
  setup() {
    const showAlert = inject('showAlert')

    const transactions = ref([])
    const products = ref([])
    const loading = ref(false)
    const showModal = ref(false)
    const submitting = ref(false)
    const editingId = ref(null)
    const errors = ref({})

    const form = ref({
      product_id: '',
      transactionDate: '',
      price: null,
      amount: null,
      sold: null
    })

    const modalTitle = computed(() => {
      return editingId.value ? 'Edit Transaction' : 'Add Transaction'
    })

    const loadTransactions = async () => {
      try {
        loading.value = true
        const response = await getTransactions()
        if (response.success) {
          transactions.value = response.data
        }
      } catch (error) {
        console.error('Error loading transactions:', error)
        showAlert('Error loading transactions: ' + error.message, 'danger')
      } finally {
        loading.value = false
      }
    }

    const loadProducts = async () => {
      try {
        const response = await getProducts()
        if (response.success) {
          products.value = response.data
        }
      } catch (error) {
        console.error('Error loading products:', error)
      }
    }

    const openCreateModal = () => {
      editingId.value = null
      form.value = {
        product_id: '',
        transactionDate: '',
        price: null,
        amount: null,
        sold: null
      }
      errors.value = {}
      showModal.value = true
      document.body.style.overflow = 'hidden'
    }

    const editTransaction = async (id) => {
      try {
        const response = await getTransaction(id)
        if (response.success) {
          const transaction = response.data
          editingId.value = id
          form.value = {
            product_id: transaction.product_id,
            transactionDate: transaction.transactionDate,
            price: transaction.price || null,
            amount: transaction.amount || null,
            sold: transaction.sold || null
          }
          errors.value = {}
          showModal.value = true
          document.body.style.overflow = 'hidden'
        }
      } catch (error) {
        console.error('Error loading transaction:', error)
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

        const formData = {
          product_id: form.value.product_id,
          transactionDate: form.value.transactionDate,
          price: form.value.price || null,
          amount: form.value.amount || null,
          sold: form.value.sold || null
        }

        let response
        if (editingId.value) {
          response = await updateTransaction(editingId.value, formData)
        } else {
          response = await createTransaction(formData)
        }

        if (response.success) {
          closeModal()
          await loadTransactions()
          showAlert(response.message || 'Saved successfully', 'success')
        }
      } catch (error) {
        if (error.response?.status === 422) {
          errors.value = error.response.data.errors || {}
        } else {
          console.error('Error saving transaction:', error)
          showAlert('Error saving transaction: ' + error.message, 'danger')
        }
      } finally {
        submitting.value = false
      }
    }

    const deleteTransactionHandler = async (id) => {
      if (confirm('Are you sure you want to delete this transaction?')) {
        try {
          const response = await deleteTransaction(id)
          if (response.success) {
            await loadTransactions()
            showAlert(response.message, 'success')
          }
        } catch (error) {
          console.error('Error deleting transaction:', error)
          showAlert('Error deleting transaction: ' + error.message, 'danger')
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

    const calculateRemaining = (transaction) => {
      return (transaction.amount || 0) - (transaction.sold || 0)
    }

    onMounted(async () => {
      await Promise.all([loadTransactions(), loadProducts()])
    })

    return {
      transactions,
      products,
      loading,
      showModal,
      submitting,
      modalTitle,
      form,
      errors,
      openCreateModal,
      editTransaction,
      closeModal,
      submitForm,
      deleteTransaction: deleteTransactionHandler,
      formatDate,
      formatPrice,
      calculateRemaining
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

