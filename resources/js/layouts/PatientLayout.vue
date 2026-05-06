<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-900 flex transition-colors duration-200">
    <aside
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
      class="fixed lg:static inset-y-0 left-0 z-50 w-64 flex flex-col transition-transform duration-300"
      style="background: linear-gradient(180deg, #0f766e 0%, #065f46 100%);">

      <div class="px-5 py-5 border-b border-white/10">
        <router-link to="/" class="flex items-center gap-2.5">
          <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center text-white font-bold text-sm">DC</div>
          <span class="text-white font-bold text-base">DaktariConnect</span>
        </router-link>
        <div class="mt-4 flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl overflow-hidden border-2 border-white/30 flex-shrink-0">
            <img v-if="auth.user?.avatar_url" :src="auth.user.avatar_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full bg-white/20 flex items-center justify-center text-white font-semibold text-sm">
              {{ auth.user?.name?.charAt(0)?.toUpperCase() }}
            </div>
          </div>
          <div class="overflow-hidden">
            <p class="text-white text-sm font-semibold truncate">{{ auth.user?.name }}</p>
            <span :class="auth.user?.sha_status === 'active' ? 'text-emerald-300' : 'text-teal-300'"
              class="text-xs font-medium">
              {{ auth.user?.sha_status === 'active' ? '🛡️ SHA Active' : '👤 Patient' }}
            </span>
          </div>
        </div>
      </div>

      <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        <p class="text-teal-300/70 text-xs font-semibold uppercase tracking-widest px-3 py-2 mb-1">Menu</p>
        <SidebarLink to="/patient/dashboard"    icon="📊" label="Dashboard" />
        <!-- FIX: Goes to /hospitals not /patient/book -->
        <SidebarLink to="/hospitals"            icon="🔍" label="Find & Book" />
        <SidebarLink to="/patient/appointments" icon="📅" label="My Appointments" />
        <SidebarLink to="/patient/sha-check"    icon="🛡️" label="SHA Checker" />
        <SidebarLink to="/patient/profile"      icon="👤" label="My Profile" />
      </nav>

      <div class="px-3 py-4 border-t border-white/10">
        <button @click="handleLogout" class="nav-item-inactive w-full">
          <span class="text-lg">🚪</span><span>Sign Out</span>
        </button>
      </div>
    </aside>

    <div v-if="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-40 lg:hidden" />

    <div class="flex-1 min-w-0 flex flex-col">
      <header class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 px-6 py-4 flex items-center justify-between sticky top-0 z-30 transition-colors">
        <div class="flex items-center gap-3">
          <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden btn-ghost p-2">☰</button>
          <h1 class="text-lg font-bold text-slate-800 dark:text-white">{{ pageTitle }}</h1>
        </div>
        <div class="flex items-center gap-2">
          <NotificationBell />
          <ThemeToggle />
          <!-- FIX: Goes to /hospitals -->
          <router-link to="/hospitals" class="btn-primary text-xs px-3 py-2 hidden sm:inline-flex">📅 Book</router-link>
        </div>
      </header>
      <main class="flex-1 p-6 overflow-auto"><router-view /></main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import SidebarLink from '../components/shared/SidebarLink.vue'
import ThemeToggle from '../components/shared/ThemeToggle.vue'
import NotificationBell from '../components/shared/NotificationBell.vue'

const auth = useAuthStore(); const router = useRouter(); const route = useRoute()
const sidebarOpen = ref(false)
const titles = {
  'patient-dashboard': 'Dashboard',
  'my-appointments':   'My Appointments',
  'book-appointment':  'Book Appointment',
  'book-select':       'Find Hospitals',
  'payment':           'M-Pesa Payment',
  'patient-profile':   'My Profile',
  'queue-tracker':     'Live Queue',
  'sha-checker':       'SHA Checker',
}
const pageTitle = computed(() => titles[route.name] || 'Patient Portal')
async function handleLogout() { await auth.logout(); router.push('/login') }
</script>