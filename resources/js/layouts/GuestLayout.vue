<template>
  <div class="min-h-screen bg-white dark:bg-slate-900 transition-colors duration-200">
    <!-- White navbar — light in light mode, dark in dark mode -->
    <nav class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 sticky top-0 z-40 transition-colors">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <router-link to="/" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 bg-teal-600 rounded-xl flex items-center justify-center text-white text-sm font-bold shadow-sm">
              DC
            </div>
            <span class="text-lg font-bold text-slate-800 dark:text-white">DaktariConnect</span>
          </router-link>

          <div class="hidden md:flex items-center gap-1">
            <router-link to="/hospitals"
              class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300
              hover:text-teal-600 dark:hover:text-teal-400
              hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded-lg transition-all">
              Find Hospitals
            </router-link>
          </div>

          <div class="flex items-center gap-2">
            <ThemeToggle />
            <template v-if="!auth.isLoggedIn">
              <router-link to="/login" class="btn-ghost">Sign In</router-link>
              <router-link to="/register" class="btn-primary text-sm px-4 py-2">Get Started</router-link>
            </template>
            <template v-else>
              <router-link :to="dashboardLink" class="btn-primary text-sm px-4 py-2">Dashboard</router-link>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <main><router-view /></main>

    <footer class="bg-slate-900 dark:bg-slate-950 text-slate-400 mt-20 py-12 transition-colors">
      <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="flex items-center justify-center gap-2.5 mb-3">
          <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center text-white text-sm font-bold">DC</div>
          <span class="text-white font-bold text-lg">DaktariConnect</span>
        </div>
        <p class="text-sm">Kenya's SHA Healthcare Access & Booking Platform</p>
        <p class="text-xs mt-3 text-slate-600">© {{ new Date().getFullYear() }} DaktariConnect · Built in Nairobi, Kenya 🇰🇪</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import ThemeToggle from '../components/shared/ThemeToggle.vue'

const auth = useAuthStore()
const dashboardLink = computed(() => {
  if (auth.isSystemAdmin)   return '/admin/dashboard'
  if (auth.isHospitalAdmin) return '/hospital/dashboard'
  return '/patient/dashboard'
})
</script>