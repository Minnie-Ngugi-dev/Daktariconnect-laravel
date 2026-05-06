<template>
  <div class="animate-fade-in space-y-6">
    <div class="page-header">
      <div>
        <h2 class="page-title">Platform Dashboard</h2>
        <p class="page-subtitle">Real-time overview of DaktariConnect</p>
      </div>
      <div class="flex gap-2">
        <button @click="load" class="btn-secondary text-sm px-4 py-2">↻ Refresh</button>
      </div>
    </div>

    <PageLoader v-if="loading" text="Loading dashboard..." />

    <div v-else class="space-y-6">

      <!-- Users row -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">👥 Users</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="👥" label="Total Users"     :value="s.total_users"           color="blue"   />
          <StatCard icon="🧑‍⚕️" label="Patients"       :value="s.total_patients"        color="indigo" />
          <StatCard icon="🏥" label="Hospital Admins" :value="s.total_hospital_admins"  color="purple" />
          <StatCard icon="🟢" label="Active SHA"      :value="s.sha_hospitals"          color="green"  />
        </div>
      </div>

      <!-- Hospitals & Doctors -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">🏥 Hospitals & Doctors</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="🏥" label="Total Hospitals"   :value="s.total_hospitals"    color="teal"   />
          <StatCard icon="✅" label="Active Hospitals"  :value="s.active_hospitals"   color="green"  />
          <StatCard icon="⏳" label="Pending Hospitals" :value="s.pending_hospitals"  color="yellow" />
          <StatCard icon="👨‍⚕️" label="Total Doctors"    :value="s.total_doctors"       color="blue"   />
        </div>
      </div>

      <!-- Appointments -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">📅 Appointments</h3>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
          <StatCard icon="📅" label="Total"      :value="s.total_appointments"     color="blue"   />
          <StatCard icon="🗓️" label="Today"      :value="s.today_appointments"     color="indigo" />
          <StatCard icon="⏳" label="Pending"    :value="s.pending_appointments"   color="yellow" />
          <StatCard icon="✅" label="Completed"  :value="s.completed_appointments" color="green"  />
          <StatCard icon="❌" label="Cancelled"  :value="s.cancelled_appointments" color="red"    />
        </div>
      </div>

      <!-- Claims -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">📋 SHA Claims</h3>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
          <StatCard icon="📋" label="Total"       :value="s.total_claims"      color="blue"   />
          <StatCard icon="📝" label="Draft"       :value="s.draft_claims"      color="slate"  />
          <StatCard icon="📤" label="Submitted"   :value="s.submitted_claims"  color="indigo" />
          <StatCard icon="✅" label="Approved"    :value="s.approved_claims"   color="green"  />
          <StatCard icon="💰" label="Paid"        :value="s.paid_claims"       color="emerald"/>
          <StatCard icon="❌" label="Rejected"    :value="s.rejected_claims"   color="red"    />
        </div>
      </div>

      <!-- Revenue & Disputes -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">💰 Revenue & Disputes</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="💰" label="Total Revenue"      :value="`KES ${fmtNum(s.total_revenue)}`"   color="emerald" />
          <StatCard icon="📆" label="Monthly Revenue"    :value="`KES ${fmtNum(s.monthly_revenue)}`" color="teal"    />
          <StatCard icon="🧾" label="Paid Transactions"  :value="s.total_transactions"               color="green"   />
          <StatCard icon="⚖️" label="Open Disputes"      :value="s.open_disputes"                    color="orange"  />
        </div>
      </div>

      <!-- Reviews -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">⭐ Reviews</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
          <StatCard icon="⭐" label="Total Reviews" :value="s.total_reviews" color="amber" />
          <StatCard icon="📊" label="Avg Rating"    :value="`${s.avg_rating || 0}/5`" color="yellow" />
          <StatCard icon="👥" label="SHA Patients"  :value="s.total_patients" color="blue" />
        </div>
      </div>

      <!-- Quick actions -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <router-link v-for="a in actions" :key="a.to" :to="a.to"
          :class="a.color"
          class="text-white rounded-2xl p-5 flex items-center gap-3 hover:opacity-90 transition-opacity font-semibold shadow-sm">
          <span class="text-2xl">{{ a.icon }}</span>
          <div>
            <p class="text-sm font-bold">{{ a.label }}</p>
            <p class="text-xs opacity-70 mt-0.5">{{ a.sub }}</p>
          </div>
          <span class="ml-auto text-white/60 text-lg">→</span>
        </router-link>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, defineComponent, h } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const s       = ref({})
const loading = ref(true)

// Inline StatCard component
const StatCard = defineComponent({
  props: ['icon','label','value','color'],
  setup(props) {
    const colors = {
      blue:   'bg-blue-50   dark:bg-blue-900/20   text-blue-700   dark:text-blue-300',
      indigo: 'bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 dark:text-indigo-300',
      purple: 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300',
      teal:   'bg-teal-50   dark:bg-teal-900/20   text-teal-700   dark:text-teal-300',
      green:  'bg-green-50  dark:bg-green-900/20  text-green-700  dark:text-green-300',
      emerald:'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300',
      yellow: 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-300',
      amber:  'bg-amber-50  dark:bg-amber-900/20  text-amber-700  dark:text-amber-300',
      red:    'bg-red-50    dark:bg-red-900/20    text-red-700    dark:text-red-300',
      orange: 'bg-orange-50 dark:bg-orange-900/20 text-orange-700 dark:text-orange-300',
      slate:  'bg-slate-50  dark:bg-slate-700/40  text-slate-700  dark:text-slate-300',
    }
    return () => h('div', { class: `${colors[props.color] || colors.blue} rounded-2xl p-4 text-center` }, [
      h('div', { class: 'text-2xl mb-1' }, props.icon),
      h('div', { class: 'text-2xl font-extrabold' }, String(props.value ?? '—')),
      h('div', { class: 'text-xs mt-0.5 opacity-75 font-medium' }, props.label),
    ])
  },
})

const actions = [
  { to: '/admin/hospitals',    icon: '🏥', label: 'Hospitals',    sub: 'Manage & verify',  color: 'bg-teal-600' },
  { to: '/admin/doctors',      icon: '👨‍⚕️', label: 'Doctors',     sub: 'All medical staff', color: 'bg-blue-600' },
  { to: '/admin/users',        icon: '👥', label: 'Users',        sub: 'Patients & admins', color: 'bg-indigo-600' },
  { to: '/admin/claims',       icon: '📋', label: 'SHA Claims',   sub: 'Review & process',  color: 'bg-purple-600' },
]

function fmtNum(n) {
  if (!n) return '0'
  return Number(n).toLocaleString('en-KE')
}

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/dashboard/admin')
    s.value = data
  } catch (e) {
    console.error('Admin dashboard error:', e.response?.data || e.message)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>