import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(null)
  const token = ref(null)

  const isLoggedIn      = computed(() => !!token.value)
  const isPatient       = computed(() => user.value?.role === 'patient')
  const isHospitalAdmin = computed(() => user.value?.role === 'hospital_admin')
  const isSystemAdmin   = computed(() => user.value?.role === 'system_admin')

  function loadFromStorage() {
    try {
      const t = localStorage.getItem('dc_token')
      const u = localStorage.getItem('dc_user')
      if (t && u) { token.value = t; user.value = JSON.parse(u) }
    } catch {
      localStorage.removeItem('dc_token')
      localStorage.removeItem('dc_user')
    }
  }

  async function login(credentials) {
    const { data } = await axios.post('/api/login', credentials)
    token.value = data.token
    user.value  = data.user
    localStorage.setItem('dc_token', data.token)
    localStorage.setItem('dc_user', JSON.stringify(data.user))
    return data
  }

  async function register(payload) {
    const { data } = await axios.post('/api/register', payload)
    token.value = data.token
    user.value  = data.user
    localStorage.setItem('dc_token', data.token)
    localStorage.setItem('dc_user', JSON.stringify(data.user))
    return data
  }

  async function logout() {
    try { await axios.post('/api/logout') } catch {}
    token.value = null
    user.value  = null
    localStorage.removeItem('dc_token')
    localStorage.removeItem('dc_user')
  }

  return { user, token, isLoggedIn, isPatient, isHospitalAdmin, isSystemAdmin, loadFromStorage, login, register, logout }
})