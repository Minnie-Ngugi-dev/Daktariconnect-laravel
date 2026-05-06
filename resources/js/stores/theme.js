import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useThemeStore = defineStore('theme', () => {
  const dark = ref(localStorage.getItem('dc_theme') === 'dark')

  // Apply on store creation
  document.documentElement.classList.toggle('dark', dark.value)

  function toggle() {
    dark.value = !dark.value
    localStorage.setItem('dc_theme', dark.value ? 'dark' : 'light')
    document.documentElement.classList.toggle('dark', dark.value)
  }

  function set(val) {
    dark.value = val
    localStorage.setItem('dc_theme', val ? 'dark' : 'light')
    document.documentElement.classList.toggle('dark', val)
  }

  return { dark, toggle, set }
})