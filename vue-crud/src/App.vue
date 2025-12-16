<template>
  <div id="app">
    <div class="container-fluid" v-if="!isAuthPage">
      <div class="row">
        <!-- Sidebar -->
        <Sidebar />
        
        <!-- Main Content -->
        <div class="col-md-10 main-content">
          <!-- Alerts -->
          <AlertContainer ref="alertContainer" />
          
          <!-- Router View -->
          <router-view />
        </div>
      </div>
    </div>
    
    <!-- Auth Pages (Login/Register) - Full Width -->
    <div v-else>
      <!-- Alerts for auth pages -->
      <AlertContainer ref="alertContainer" />
      <router-view />
    </div>
  </div>
</template>

<script>
import { ref, provide, computed } from 'vue'
import { useRoute } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import AlertContainer from '@/components/AlertContainer.vue'

export default {
  name: 'App',
  components: {
    Sidebar,
    AlertContainer
  },
  setup() {
    const route = useRoute()
    const alertContainer = ref(null)
    
    // Check if current route is auth page
    const isAuthPage = computed(() => {
      return route.name === 'Login' || route.name === 'Register'
    })
    
    // Provide global alert function
    const showAlert = (message, type = 'success') => {
      if (alertContainer.value) {
        alertContainer.value.showAlert(message, type)
      }
    }
    
    provide('showAlert', showAlert)

    return {
      alertContainer,
      showAlert,
      isAuthPage
    }
  }
}
</script>

<style>
.main-content {
  padding: 20px;
}
.table-actions {
  white-space: nowrap;
}
.loading {
  display: none;
}
</style>
