<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title text-center mb-4">Login</h5>
            <form @submit.prevent="handleLogin">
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
              
              <div class="d-grid">
                <button type="submit" class="btn btn-primary" :disabled="loading">
                  <span v-if="loading">Logging in...</span>
                  <span v-else>Login</span>
                </button>
              </div>
            </form>
            
            <div class="text-center mt-3">
              <p>Don't have an account? 
                <router-link to="/register" class="text-decoration-none">Register here</router-link>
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
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { login } from '@/services/auth'

export default {
  name: 'Login',
  setup() {
    const router = useRouter()
    const loading = ref(false)
    const error = ref('')
    const errors = ref({})
    
    const form = ref({
      email: '',
      password: ''
    })

    const handleLogin = async () => {
      try {
        loading.value = true
        error.value = ''
        errors.value = {}
        
        const response = await login(form.value)
        if (response.success && response.data?.token) {
          localStorage.setItem('auth_token', response.data.token)
          router.push('/transactions')
        } else {
          error.value = 'Login failed. Please try again.'
        }
      } catch (err) {
        if (err.response?.status === 422) {
          errors.value = err.response.data.errors || {}
        } else if (err.response?.status === 401) {
          error.value = 'Invalid credentials'
        } else {
          error.value = 'Login failed. Please try again.'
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
      handleLogin
    }
  }
}
</script>

