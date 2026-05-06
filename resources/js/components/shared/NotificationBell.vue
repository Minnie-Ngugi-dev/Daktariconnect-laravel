<template>
  <div class="relative" ref="containerRef">
    <button @click="toggle"
      class="relative w-9 h-9 flex items-center justify-center rounded-xl transition-all duration-200"
      :class="theme.dark
        ? 'bg-slate-700 hover:bg-slate-600 text-slate-300'
        : 'bg-slate-100 hover:bg-slate-200 text-slate-500'">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
      </svg>
      <span v-if="unread > 0"
        class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center leading-none">
        {{ unread > 9 ? '9+' : unread }}
      </span>
    </button>

    <!-- Dropdown -->
    <Transition name="dropdown">
      <div v-if="open"
        class="absolute right-0 top-11 w-80 rounded-2xl shadow-xl border z-50 overflow-hidden"
        :class="theme.dark
          ? 'bg-slate-800 border-slate-700'
          : 'bg-white border-slate-100'">

        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b"
          :class="theme.dark ? 'border-slate-700' : 'border-slate-100'">
          <h3 class="text-sm font-bold" :class="theme.dark ? 'text-white' : 'text-slate-800'">
            Notifications
          </h3>
          <button v-if="unread > 0" @click="markAll"
            class="text-xs text-teal-600 dark:text-teal-400 hover:underline font-medium">
            Mark all read
          </button>
        </div>

        <!-- Loading -->
        <div v-if="fetching" class="flex items-center justify-center py-8">
          <div class="w-6 h-6 border-2 border-teal-500 border-t-transparent rounded-full animate-spin"></div>
        </div>

        <!-- Empty -->
        <div v-else-if="!notifications.length" class="flex flex-col items-center justify-center py-10">
          <div class="text-3xl mb-2">🔔</div>
          <p class="text-sm" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">No notifications yet</p>
        </div>

        <!-- List -->
        <ul v-else class="max-h-72 overflow-y-auto divide-y"
          :class="theme.dark ? 'divide-slate-700/50' : 'divide-slate-50'">
          <li v-for="n in notifications" :key="n.id"
            @click="markOne(n)"
            class="flex items-start gap-3 px-4 py-3 cursor-pointer transition-colors"
            :class="[
              n.read_at ? (theme.dark ? 'opacity-60' : 'opacity-70') : '',
              theme.dark ? 'hover:bg-slate-700/50' : 'hover:bg-slate-50',
            ]">
            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-sm flex-shrink-0 mt-0.5"
              :class="typeIcon(n.type).bg">
              {{ typeIcon(n.type).icon }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs font-semibold truncate"
                :class="theme.dark ? 'text-white' : 'text-slate-800'">{{ n.title }}</p>
              <p class="text-xs mt-0.5 line-clamp-2"
                :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">{{ n.message }}</p>
            </div>
            <div v-if="!n.read_at" class="w-2 h-2 bg-teal-500 rounded-full flex-shrink-0 mt-2"></div>
          </li>
        </ul>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useThemeStore } from '../../stores/theme'
import axios from 'axios'

const theme         = useThemeStore()
const open          = ref(false)
const notifications = ref([])
const unread        = ref(0)
const fetching      = ref(false)
const containerRef  = ref(null)

async function fetchNotifications() {
  fetching.value = true
  try {
    const { data } = await axios.get('/api/notifications')
    notifications.value = data.notifications || []
    unread.value        = data.unread || 0
  } catch {
    // silently fail — user may not be logged in yet
  } finally {
    fetching.value = false
  }
}

async function markOne(n) {
  if (!n.read_at) {
    try {
      await axios.put(`/api/notifications/${n.id}/read`)
      n.read_at = new Date().toISOString()
      unread.value = Math.max(0, unread.value - 1)
    } catch {}
  }
}

async function markAll() {
  try {
    await axios.put('/api/notifications/read-all')
    notifications.value.forEach(n => { n.read_at = n.read_at || new Date().toISOString() })
    unread.value = 0
  } catch {}
}

function toggle() {
  open.value = !open.value
  if (open.value) fetchNotifications()
}

function typeIcon(type) {
  return {
    success: { icon: '✅', bg: 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600' },
    error:   { icon: '❌', bg: 'bg-red-100    dark:bg-red-900/30    text-red-500'    },
    warning: { icon: '⚠️', bg: 'bg-amber-100  dark:bg-amber-900/30  text-amber-600'  },
    info:    { icon: 'ℹ️', bg: 'bg-blue-100   dark:bg-blue-900/30   text-blue-600'   },
  }[type] || { icon: '🔔', bg: 'bg-slate-100 dark:bg-slate-700 text-slate-500' }
}

// Close when clicking outside
function handleClickOutside(e) {
  if (containerRef.value && !containerRef.value.contains(e.target)) {
    open.value = false
  }
}

onMounted(() => {
  fetchNotifications()
  document.addEventListener('click', handleClickOutside)
})
onUnmounted(() => document.removeEventListener('click', handleClickOutside))
</script>

<style scoped>
.dropdown-enter-active, .dropdown-leave-active { transition: all 0.15s ease; }
.dropdown-enter-from, .dropdown-leave-to       { opacity: 0; transform: translateY(-6px) scale(0.97); }
</style>