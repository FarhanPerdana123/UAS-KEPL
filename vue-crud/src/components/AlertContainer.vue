<template>
  <div id="alertContainer" v-if="alerts.length > 0">
    <div 
      v-for="alert in alerts" 
      :key="alert.id" 
      :class="`alert alert-${alert.type} alert-dismissible fade show`" 
      role="alert"
    >
      <span v-html="alert.message"></span>
      <button 
        type="button" 
        class="btn-close" 
        @click="removeAlert(alert.id)"
      ></button>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'AlertContainer',
  setup() {
    const alerts = ref([])
    let alertCounter = 0

    const showAlert = (message, type = 'success') => {
      const alert = {
        id: ++alertCounter,
        message,
        type
      }
      alerts.value.push(alert)
      
      // Auto remove after 5 seconds
      setTimeout(() => {
        removeAlert(alert.id)
      }, 5000)
    }

    const removeAlert = (id) => {
      const index = alerts.value.findIndex(alert => alert.id === id)
      if (index > -1) {
        alerts.value.splice(index, 1)
      }
    }

    return {
      alerts,
      showAlert,
      removeAlert
    }
  }
}
</script>