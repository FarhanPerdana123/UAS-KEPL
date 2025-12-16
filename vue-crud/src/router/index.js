import { createRouter, createWebHistory } from 'vue-router'
import TransactionsList from '@/pages/TransactionsList.vue'
import ProductsList from '@/pages/ProductsList.vue'
import SuppliersList from '@/pages/SuppliersList.vue'
import GudangsList from '@/pages/GudangsList.vue'
import CategoriesList from '@/pages/CategoriesList.vue'
import Login from '@/pages/auth/Login.vue'
import Register from '@/pages/auth/Register.vue'

const routes = [
  {
    path: '/',
    redirect: '/transactions'
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresGuest: true }
  },
  {
    path: '/register',
    name: 'Register',
    component: Register,
    meta: { requiresGuest: true }
  },
  {
    path: '/transactions',
    name: 'Transactions',
    component: TransactionsList,
    meta: { requiresAuth: true }
  },
  {
    path: '/products',
    name: 'Products',
    component: ProductsList,
    meta: { requiresAuth: true }
  },
  {
    path: '/suppliers',
    name: 'Suppliers',
    component: SuppliersList,
    meta: { requiresAuth: true }
  },
  {
    path: '/gudangs',
    name: 'Gudangs',
    component: GudangsList,
    meta: { requiresAuth: true }
  },
  {
    path: '/categories',
    name: 'Categories',
    component: CategoriesList,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guard
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('auth_token')
  
  if (to.meta.requiresAuth && !token) {
    next('/login')
  } else if (to.meta.requiresGuest && token) {
    next('/transactions')
  } else {
    next()
  }
})

export default router
