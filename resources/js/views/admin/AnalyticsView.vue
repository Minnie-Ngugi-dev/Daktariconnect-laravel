<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Analytics</h2><p class="page-subtitle">Platform performance overview</p></div>
      <span class="badge-blue">Live Data</span>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
      <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-5 text-white shadow-lg shadow-blue-200 dark:shadow-blue-900/30 relative overflow-hidden">
        <div class="absolute -top-4 -right-4 w-20 h-20 bg-white/10 rounded-full"></div>
        <p class="text-blue-100 text-xs font-medium uppercase tracking-wider mb-1">Monthly Revenue</p>
        <p class="text-3xl font-bold">KES {{ ((stats.monthly_revenue || 0)/1000).toFixed(1) }}k</p>
        <p class="text-blue-200 text-xs mt-1">This month</p>
      </div>
      <div class="card">
        <p class="text-xs text-slate-400 dark:text-slate-500 mb-1 uppercase tracking-wider font-medium">SHA Hospitals</p>
        <p class="text-3xl font-bold text-slate-800 dark:text-white">{{ stats.sha_hospitals ?? 0 }}</p>
        <p class="text-xs text-green-500 font-medium mt-1">Active SHA members</p>
      </div>
      <div class="card">
        <p class="text-xs text-slate-400 dark:text-slate-500 mb-1 uppercase tracking-wider font-medium">Today Bookings</p>
        <p class="text-3xl font-bold text-slate-800 dark:text-white">{{ stats.today_appointments ?? 0 }}</p>
        <p class="text-xs text-blue-500 font-medium mt-1">Appointments today</p>
      </div>
      <div class="card">
        <p class="text-xs text-slate-400 dark:text-slate-500 mb-1 uppercase tracking-wider font-medium">Total Revenue</p>
        <p class="text-3xl font-bold text-slate-800 dark:text-white">KES {{ ((stats.total_revenue || 0)/1000).toFixed(0) }}k</p>
        <p class="text-xs text-emerald-500 font-medium mt-1">All time</p>
      </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-6">
      <!-- Monthly revenue chart -->
      <div class="card">
        <h3 class="font-bold text-slate-700 dark:text-slate-200 mb-5 text-sm">Monthly Revenue & Appointments</h3>
        <div v-if="!analytics" class="flex items-center justify-center h-40">
          <div class="relative w-8 h-8">
            <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
            <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
          </div>
        </div>
        <div v-else class="space-y-3">
          <div v-for="(m, i) in analytics.monthly" :key="i" class="flex items-center gap-3">
            <span class="text-xs text-slate-400 dark:text-slate-500 w-8 flex-shrink-0">{{ m.month }}</span>
            <div class="flex-1 flex items-center gap-2">
              <div class="flex-1 h-2 rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
                <div class="h-full bg-blue-500 rounded-full transition-all duration-700"
                  :style="`width: ${maxRevenue > 0 ? (m.revenue/maxRevenue*100) : 0}%`"></div>
              </div>
              <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 w-20 text-right">
                KES {{ (m.revenue/1000).toFixed(1) }}k
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Top hospitals -->
      <div class="card">
        <h3 class="font-bold text-slate-700 dark:text-slate-200 mb-5 text-sm">Top Hospitals by Appointments</h3>
        <div v-if="!analytics" class="flex items-center justify-center h-40">
          <div class="relative w-8 h-8">
            <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
            <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
          </div>
        </div>
        <div v-else class="space-y-3">
          <div v-for="(h, i) in analytics.top_hospitals" :key="h.id"
            class="flex items-center gap-3 p-3 rounded-xl transition-colors"
            :class="theme.dark ? 'hover:bg-slate-700' : 'hover:bg-slate-50'">
            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
              :class="['bg-amber-100 text-amber-700','bg-blue-100 text-blue-700','bg-green-100 text-green-700','bg-purple-100 text-purple-700','bg-teal-100 text-teal-700'][i] || 'bg-slate-100 text-slate-600'">
              {{ i + 1 }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ h.name }}</p>
              <p class="text-xs text-slate-400 dark:text-slate-500">{{ h.county }}</p>
            </div>
            <div class="text-right flex-shrink-0">
              <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ h.appointments_count }}</p>
              <p class="text-xs text-slate-400 dark:text-slate-500">appts</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- County distribution -->
    <div class="card">
      <h3 class="font-bold text-slate-700 dark:text-slate-200 mb-5 text-sm">Hospitals by County</h3>
      <div v-if="analytics" class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div v-for="c in analytics.by_county" :key="c.county"
          class="p-4 rounded-xl text-center border transition-colors"
          :class="theme.dark ? 'bg-slate-700/50 border-slate-700' : 'bg-slate-50 border-slate-100'">
          <p class="text-2xl font-bold text-teal-600 dark:text-teal-400">{{ c.total }}</p>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-1">{{ c.county }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { useThemeStore } from '../../stores/theme'

const theme     = useThemeStore()
const stats     = ref({})
const analytics = ref(null)

const maxRevenue = computed(() =>
  Math.max(...(analytics.value?.monthly?.map(m => m.revenue) || [1]))
)

onMounted(async () => {
  const [sRes, aRes] = await Promise.all([
    axios.get('/api/dashboard/admin'),
    axios.get('/api/admin/analytics'),
  ])
  stats.value     = sRes.data
  analytics.value = aRes.data
})
</script>