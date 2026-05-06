<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-900 flex transition-colors duration-200">
    <aside class="fixed lg:static inset-y-0 left-0 z-50 w-64 flex flex-col"
      style="background: linear-gradient(180deg, #1e3a5f 0%, #0f2040 100%);">
      <div class="px-5 py-5 border-b border-white/10">
        <router-link to="/" class="flex items-center gap-2.5">
          <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center text-white font-bold text-sm">DC</div>
          <span class="text-white font-bold text-base">DaktariConnect</span>
        </router-link>
        <div class="mt-4 p-3 bg-white/10 rounded-xl">
          <p class="text-white font-semibold text-sm truncate">{{ hospitalName }}</p>
          <div class="flex items-center gap-1.5 mt-1">
            <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
            <span class="text-xs text-blue-200">Hospital Admin</span>
          </div>
        </div>
      </div>
      <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        <p class="text-blue-300/60 text-xs font-semibold uppercase tracking-widest px-3 py-2 mb-1">Management</p>
        <SidebarLink to="/hospital/dashboard"    icon="📊" label="Dashboard" />
        <SidebarLink to="/hospital/appointments" icon="📅" label="Appointments" />
        <SidebarLink to="/hospital/doctors"      icon="👨‍⚕️" label="Doctors" />
        <p class="text-blue-300/60 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-2">SHA</p>
        <SidebarLink to="/hospital/claims"       icon="📋" label="Claims" />
        <SidebarLink to="/hospital/disputes"     icon="⚖️" label="Disputes" />
        <p class="text-blue-300/60 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Settings</p>
        <SidebarLink to="/hospital/profile"      icon="⚙️" label="Hospital Profile" />
      </nav>
      <div class="px-3 py-4 border-t border-white/10">
        <button @click="handleLogout" class="nav-item-inactive w-full">
          <span class="text-lg">🚪</span><span>Sign Out</span>
        </button>
      </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
      <header class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 px-6 py-4 flex items-center justify-between sticky top-0 z-30 transition-colors">
        <h1 class="text-lg font-bold text-slate-800 dark:text-white">{{ pageTitle }}</h1>
        <div class="flex items-center gap-2">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:flex items-center gap-1.5">
            <span class="w-2 h-2 bg-emerald-400 rounded-full"></span> SHA Connected
          </span>
          <NotificationBell />
          <ThemeToggle />
        </div>
      </header>
      <main class="flex-1 p-6 overflow-auto"><router-view /></main>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import SidebarLink from '../components/shared/SidebarLink.vue'
import ThemeToggle from '../components/shared/ThemeToggle.vue'
import NotificationBell from '../components/shared/NotificationBell.vue'

const auth = useAuthStore(); const router = useRouter(); const route = useRoute()
const hospitalName = computed(() => auth.user?.hospital?.name || auth.user?.name || 'Hospital')
const titles = {
  'hospital-dashboard':'Dashboard', 'hospital-appointments':'Appointments',
  'hospital-doctors':'Doctors', 'hospital-claims':'SHA Claims',
  'hospital-disputes':'Disputes', 'hospital-profile':'Hospital Profile',
}
const pageTitle = computed(() => titles[route.name] || 'Hospital Portal')
async function handleLogout() { await auth.logout(); router.push('/login') }
</script>