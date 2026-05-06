import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import axios from 'axios'

axios.defaults.baseURL = ''
axios.defaults.withCredentials = true
axios.defaults.headers.common['Accept']           = 'application/json'
axios.defaults.headers.common['Content-Type']     = 'application/json'
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'

axios.interceptors.request.use(config => {
  const token = localStorage.getItem('dc_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

axios.interceptors.response.use(
  res => res,
  error => {
    if (error.response?.status === 401) {
      localStorage.removeItem('dc_token')
      localStorage.removeItem('dc_user')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

const app    = createApp(App)
const pinia  = createPinia()
app.use(pinia)
app.use(router)

// Boot theme BEFORE mount so no flash
import { useThemeStore } from './stores/theme'
useThemeStore()

app.mount('#app')