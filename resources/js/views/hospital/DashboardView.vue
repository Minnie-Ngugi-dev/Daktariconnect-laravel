<template>
  <div class="animate-fade-in space-y-6">
    <div class="page-header">
      <div>
        <h2 class="page-title">Hospital Dashboard</h2>
        <p v-if="s.hospital" class="page-subtitle">{{ s.hospital.name }}</p>
      </div>
      <div class="flex items-center gap-2">
        <span v-if="s.hospital" :class="s.hospital.sha_status === 'active'
            ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400'
            : 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400'"
          class="text-xs font-bold px-3 py-1.5 rounded-full">
          SHA: {{ s.hospital?.sha_status }}
        </span>
        <button @click="load" class="btn-secondary text-sm px-4 py-2">↻ Refresh</button>
      </div>
    </div>

    <PageLoader v-if="loading" text="Loading dashboard..." />

    <div v-else class="space-y-6">

      <!-- Appointments row -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">📅 Appointments</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
          <StatCard icon="📅" label="Total"     :value="s.total_appointments"     color="blue"   />
          <StatCard icon="🗓️" label="Today"     :value="s.today_appointments"     color="indigo" />
          <StatCard icon="⏳" label="Pending"   :value="s.pending_appointments"   color="yellow" />
          <StatCard icon="✅" label="Confirmed" :value="s.confirmed_appointments" color="teal"   />
          <StatCard icon="🏁" label="Completed" :value="s.completed_appointments" color="green"  />
          <StatCard icon="❌" label="Cancelled" :value="s.cancelled_appointments" color="red"    />
        </div>
      </div>

      <!-- Doctors & Revenue -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">👨‍⚕️ Doctors & Revenue</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="👨‍⚕️" label="Total Doctors"   :value="s.total_doctors"                          color="purple" />
          <StatCard icon="🟢" label="Active Doctors"   :value="s.active_doctors"                         color="green"  />
          <StatCard icon="💰" label="Total Revenue"    :value="`KES ${fmtNum(s.total_revenue)}`"          color="emerald"/>
          <StatCard icon="📆" label="This Month"       :value="`KES ${fmtNum(s.monthly_revenue)}`"        color="teal"   />
        </div>
      </div>

      <!-- Claims -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">📋 SHA Claims</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
          <StatCard icon="📋" label="Total"      :value="s.total_claims"      color="blue"   />
          <StatCard icon="📝" label="Draft"      :value="s.draft_claims"      color="slate"  />
          <StatCard icon="📤" label="Submitted"  :value="s.submitted_claims"  color="indigo" />
          <StatCard icon="✅" label="Approved"   :value="s.approved_claims"   color="green"  />
          <StatCard icon="💰" label="Paid"       :value="s.paid_claims"       color="emerald"/>
          <StatCard icon="❌" label="Rejected"   :value="s.rejected_claims"   color="red"    />
        </div>
      </div>

      <!-- Reviews & Disputes -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">⭐ Reviews & Disputes</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="⭐" label="Total Reviews"       :value="s.total_reviews"  color="amber"  />
          <StatCard icon="📊" label="Avg Rating"          :value="`${s.avg_rating || 0}/5`" color="yellow"/>
          <StatCard icon="⚖️" label="Open Disputes"       :value="s.open_disputes"  color="orange" />
          <StatCard icon="🧾" label="Paid Transactions"   :value="s.total_transactions" color="teal" />
        </div>
      </div>

      <!-- Quick links -->
      <div class="grid sm:grid-cols-3 gap-4">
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
      slate:  'bg-slate-100 dark:bg-slate-700/40  text-slate-700  dark:text-slate-300',
    }
    return () => h('div', { class: `${colors[props.color] || colors.blue} rounded-2xl p-4 text-center` }, [
      h('div', { class: 'text-2xl mb-1' }, props.icon),
      h('div', { class: 'text-2xl font-extrabold' }, String(props.value ?? '—')),
      h('div', { class: 'text-xs mt-0.5 opacity-75 font-medium' }, props.label),
    ])
  },
})

const actions = [
  { to: '/hospital/appointments', icon: '📅', label: 'Appointments', sub: 'Manage queue', color: 'bg-teal-600' },
  { to: '/hospital/doctors',      icon: '👨‍⚕️', label: 'Doctors',      sub: 'Your team',   color: 'bg-blue-600' },
  { to: '/hospital/claims',       icon: '📋', label: 'SHA Claims',   sub: 'Submit & track', color: 'bg-purple-600' },
]

function fmtNum(n) {
  if (!n) return '0'
  return Number(n).toLocaleString('en-KE')
}

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/dashboard/hospital')
    s.value = data
  } catch (e) {
    console.error('Hospital dashboard error:', e.response?.data || e.message)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>