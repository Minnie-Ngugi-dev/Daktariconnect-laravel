<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-900 flex transition-colors duration-200">
    <aside class="fixed lg:static inset-y-0 left-0 z-50 w-64 flex flex-col bg-slate-900 dark:bg-slate-950 transition-colors">
      <div class="px-5 py-5 border-b border-slate-700/50">
        <router-link to="/" class="flex items-center gap-2.5">
          <div class="w-9 h-9 bg-teal-600 rounded-xl flex items-center justify-center text-white font-bold text-sm">DC</div>
          <span class="text-white font-bold text-base">DaktariConnect</span>
        </router-link>
        <div class="mt-4 flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl overflow-hidden border border-amber-500/30 flex-shrink-0">
            <img v-if="auth.user?.avatar_url" :src="auth.user.avatar_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full bg-amber-500/20 flex items-center justify-center text-amber-400 font-bold text-sm">
              {{ auth.user?.name?.charAt(0) }}
            </div>
          </div>
          <div class="overflow-hidden">
            <p class="text-white text-sm font-semibold truncate">{{ auth.user?.name }}</p>
            <span class="text-xs text-amber-400 font-semibold">👑 System Admin</span>
          </div>
        </div>
      </div>

      <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
        <p class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-3 py-2 mb-1">Overview</p>
        <SidebarLink to="/admin/dashboard"    icon="📊" label="Dashboard" />
        <p class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Platform</p>
        <SidebarLink to="/admin/hospitals"    icon="🏥" label="Hospitals" />
        <SidebarLink to="/admin/doctors"      icon="👨‍⚕️" label="Doctors" />
        <SidebarLink to="/admin/users"        icon="👥" label="Users" />
        <p class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Operations</p>
        <SidebarLink to="/admin/appointments" icon="📅" label="Appointments" />
        <SidebarLink to="/admin/claims"       icon="📋" label="SHA Claims" />
        <SidebarLink to="/admin/disputes"     icon="⚖️" label="Disputes" />
        <SidebarLink to="/admin/analytics"    icon="📈" label="Analytics" />
        <SidebarLink to="/admin/settings"     icon="⚙️" label="Settings" />
      </nav>

      <div class="px-3 py-4 border-t border-slate-700/50">
        <button @click="handleLogout" class="nav-item-inactive w-full">
          <span class="text-lg">🚪</span><span>Sign Out</span>
        </button>
      </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
      <header class="bg-white dark:bg-slate-800 border-b border-slate-100 dark:border-slate-700 px-6 py-4 flex items-center justify-between sticky top-0 z-30 transition-colors">
        <div>
          <h1 class="text-lg font-bold text-slate-800 dark:text-white">{{ pageTitle }}</h1>
          <p class="text-xs text-slate-400 dark:text-slate-500">{{ todayFull }}</p>
        </div>
        <div class="flex items-center gap-2">
          <NotificationBell />
          <ThemeToggle />
          <span class="badge-yellow text-xs hidden sm:inline-flex">System Admin</span>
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

const auth   = useAuthStore()
const router = useRouter()
const route  = useRoute()

const todayFull = computed(() =>
  new Date().toLocaleDateString('en-KE', { weekday:'long', day:'numeric', month:'long', year:'numeric' })
)

const titles = {
  'admin-dashboard':    'System Dashboard',
  'admin-hospitals':    'Manage Hospitals',
  'admin-doctors':      'Manage Doctors',
  'admin-users':        'Manage Users',
  'admin-claims':       'SHA Claims',
  'admin-disputes':     'Disputes',
  'admin-appointments': 'All Appointments',
  'admin-analytics':    'Analytics',
  'admin-settings':     'Settings & How It Works',
}
const pageTitle = computed(() => titles[route.name] || 'Admin Panel')
async function handleLogout() { await auth.logout(); router.push('/login') }
</script>