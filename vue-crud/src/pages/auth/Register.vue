<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title text-center mb-4">Register</h5>
            <form @submit.prevent="handleRegister">
              <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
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
                <label for="email" class="form-label">Email</label>
                <input 
                  type="email" 
                  v-model="form.email"
                  class="form-control" 
                  id="email" 
                  required
                  :class="{ 'is-invalid': errors.email }"
                >
                <div v-if="errors.email" class="invalid-feedback">{{ errors.email[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                  type="password" 
                  v-model="form.password"
                  class="form-control" 
                  id="password" 
                  required
                  :class="{ 'is-invalid': errors.password }"
                >
                <div v-if="errors.password" class="invalid-feedback">{{ errors.password[0] }}</div>
              </div>
              
              <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input 
                  type="password" 
                  v-model="form.password_confirmation"
                  class="form-control" 
                  id="password_confirmation" 
                  required
                  :class="{ 'is-invalid': errors.password_confirmation }"
                >
                <div v-if="errors.password_confirmation" class="invalid-feedback">{{ errors.password_confirmation[0] }}</div>
              </div>
              
              <div class="d-grid">
                <button type="submit" class="btn btn-primary" :disabled="loading">
                  <span v-if="loading">Creating Account...</span>
                  <span v-else>Register</span>
                </button>
              </div>
            </form>
            
            <div class="text-center mt-3">
              <p>Already have an account? 
                <router-link to="/login" class="text-decoration-none">Login here</router-link>
              </p>
            </div>
            
            <div v-if="error" class="alert alert-danger mt-3">
              {{ error }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, inject } from 'vue'
import { useRouter } from 'vue-router'
import { register } from '@/services/auth'

export default {
  name: 'Register',
  setup() {
    const showAlert = inject('showAlert')
    const router = useRouter()
    const loading = ref(false)
    const error = ref('')
    const errors = ref({})
    
    const form = ref({
      name: '',
      email: '',
      password: '',
      password_confirmation: ''
    })

    const handleRegister = async () => {
      try {
        loading.value = true
        error.value = ''
        errors.value = {}
        
        const response = await register(form.value)
        if (response.success) {
          // attempt auto-login after register
          const { login } = await import('@/services/auth')
          const loginRes = await login({ email: form.value.email, password: form.value.password })
          if (loginRes.success && loginRes.data?.token) {
            localStorage.setItem('auth_token', loginRes.data.token)
            showAlert('Account created successfully! Welcome to the application.', 'success')
            router.push('/transactions')
          } else {
            showAlert('Account created. Please login.', 'success')
            router.push('/login')
          }
        }
      } catch (err) {
        if (err.response?.status === 422) {
          errors.value = err.response.data.errors || {}
        } else {
          error.value = 'Registration failed. Please try again.'
        }
      } finally {
        loading.value = false
      }
    }

    return {
      form,
      loading,
      error,
      errors,
      handleRegister
    }
  }
}
</script>

