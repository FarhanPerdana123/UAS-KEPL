<template>
  <div class="col-md-2 sidebar">
    <div>
      <h5 class="text-center mb-4">
        <i class="fas fa-box"></i> Menu
      </h5>
      <nav class="nav flex-column" v-if="!isAuthRoute">
        <router-link 
          class="nav-link" 
          :class="{ 'active': $route.name === 'Products' }" 
          to="/products"
        >
          <i class="fas fa-cube"></i> Products
        </router-link>
        <router-link 
          class="nav-link" 
          :class="{ 'active': $route.name === 'Suppliers' }" 
          to="/suppliers"
        >
          <i class="fas fa-truck"></i> Suppliers
        </router-link>
        <router-link 
          class="nav-link" 
          :class="{ 'active': $route.name === 'Gudangs' }" 
          to="/gudangs"
        >
          <i class="fas fa-warehouse"></i> Gudangs
        </router-link>
        <router-link 
          class="nav-link" 
          :class="{ 'active': $route.name === 'Categories' }" 
          to="/categories"
        >
          <i class="fas fa-tags"></i> Categories
        </router-link>
        <router-link 
          class="nav-link" 
          :class="{ 'active': $route.name === 'Transactions' }" 
          to="/transactions"
        >
          <i class="fas fa-receipt"></i> Transactions
        </router-link>
      </nav>
      <div class="text-center" v-else>
        <p class="text-muted"><i class="fas fa-lock"></i> Authentication</p>
      </div>
    </div>
    
    <!-- Logout Button at Bottom -->
    <div class="sidebar-bottom" v-if="!isAuthRoute">
      <a class="nav-link logout-btn" href="#" @click.prevent="logout">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</template>

<script>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { logout as apiLogout } from '@/services/auth'

export default {
  name: 'Sidebar',
  setup() {
    const route = useRoute()
    const router = useRouter()
    
    const isAuthRoute = computed(() => {
      return route.name === 'Login' || route.name === 'Register'
    })
    
    const logout = async () => {
      if (confirm('Are you sure you want to logout?')) {
        try {
          await apiLogout()
        } catch (error) {
          console.error('Logout error:', error)
        } finally {
          localStorage.removeItem('auth_token')
          router.push('/login')
        }
      }
    }

    return {
      isAuthRoute,
      logout
    }
  }
}
</script>

<style scoped>
.sidebar {
  height: 100vh;
  background-color: #f8f9fa;
  padding-top: 20px;
  position: relative;
  display: flex;
  flex-direction: column;
}

.sidebar-bottom {
  margin-top: auto;
  padding: 20px 0;
}

.nav-link.logout-btn {
  background-color: #dc3545;
  color: white !important;
  border-radius: 5px;
  margin: 0 15px;
  text-align: center;
  text-decoration: none;
}

.nav-link.logout-btn:hover {
  background-color: #c82333;
  color: white !important;
}

.nav-link {
  color: #495057;
  padding: 10px 15px;
  text-decoration: none;
  border-radius: 5px;
  margin: 2px 10px;
  transition: all 0.3s ease;
}

.nav-link:hover {
  background-color: #e9ecef;
  color: #495057;
}

.nav-link.active {
  background-color: #007bff;
  color: white !important;
}

.nav-link.active:hover {
  background-color: #0056b3;
  color: white !important;
}
</style>
