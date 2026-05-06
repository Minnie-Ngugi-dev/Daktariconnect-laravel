<template>
  <div class="animate-fade-in space-y-6">

    <!-- Welcome banner -->
    <div class="bg-gradient-to-br from-teal-600 via-teal-500 to-cyan-500 rounded-2xl p-6 text-white shadow-sm">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h2 class="text-xl font-bold mb-1">Hello, {{ firstName }} 👋</h2>
          <p class="text-teal-100 text-sm mb-4">Welcome to your DaktariConnect health portal.</p>
          <div class="flex flex-wrap gap-2">
            <router-link to="/patient/book"
              class="bg-white text-teal-700 font-bold px-4 py-2 rounded-xl text-sm hover:bg-teal-50 transition-colors inline-flex items-center gap-1.5">
              📅 Book Appointment
            </router-link>
          </div>
        </div>
        <div class="text-right flex-shrink-0">
          <div :class="authStore.user?.sha_status === 'active'
              ? 'bg-white/20 border border-white/30'
              : 'bg-white/10 border border-white/20'"
            class="rounded-xl px-4 py-3 text-center">
            <p class="text-xs text-teal-100 font-medium mb-0.5">SHA Status</p>
            <p :class="authStore.user?.sha_status === 'active' ? 'text-white font-extrabold' : 'text-white/60'"
              class="text-base font-bold capitalize">
              {{ authStore.user?.sha_status || 'Inactive' }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <PageLoader v-if="loading" text="Loading your stats..." />

    <div v-else class="space-y-5">

      <!-- Stats -->
      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">📊 My Summary</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="📅" label="Total Appointments" :value="s.total_appointments"     color="blue"   />
          <StatCard icon="🗓️" label="Upcoming"           :value="s.upcoming_appointments"  color="indigo" />
          <StatCard icon="✅" label="Completed"          :value="s.completed_appointments" color="green"  />
          <StatCard icon="❌" label="Cancelled"          :value="s.cancelled_appointments" color="red"    />
        </div>
      </div>

      <div>
        <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">💳 Payments & Claims</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <StatCard icon="💰" label="Total Spent"       :value="`KES ${fmtNum(s.total_spent)}`" color="emerald" />
          <StatCard icon="🧾" label="Paid Transactions" :value="s.total_payments"               color="teal"    />
          <StatCard icon="⏳" label="Unpaid Bills"      :value="s.pending_payments"             color="yellow"  />
          <StatCard icon="📋" label="SHA Claims"        :value="s.total_claims"                 color="purple"  />
        </div>
      </div>

      <!-- SHA Banner -->
      <div :class="authStore.user?.sha_status === 'active'
          ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-700'
          : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700'"
        class="border rounded-2xl p-5">
        <div class="flex items-center gap-3">
          <div :class="authStore.user?.sha_status === 'active' ? 'bg-emerald-100 dark:bg-emerald-900/40' : 'bg-slate-100 dark:bg-slate-700'"
            class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
            🛡️
          </div>
          <div>
            <p class="font-bold text-slate-800 dark:text-white text-sm">SHA Health Coverage</p>
            <p v-if="authStore.user?.sha_status === 'active'"
              class="text-emerald-700 dark:text-emerald-400 text-xs mt-0.5">
              ✅ Active — You are covered for outpatient, inpatient, maternity & emergency services.
            </p>
            <p v-else class="text-slate-500 dark:text-slate-400 text-xs mt-0.5">
              ⚠️ Not active — Visit a Huduma Centre or contact your employer to activate SHA benefits.
            </p>
          </div>
        </div>
      </div>

      <!-- Upcoming appointments -->
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-bold text-slate-700 dark:text-slate-200 text-sm">📅 Upcoming Appointments</h3>
          <router-link to="/patient/appointments" class="text-teal-600 dark:text-teal-400 text-xs font-medium hover:underline">View all →</router-link>
        </div>
        <div v-if="loadingAppts" class="flex items-center justify-center py-8">
          <div class="w-6 h-6 border-2 border-teal-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
        <div v-else-if="!upcoming.length" class="text-center py-8">
          <div class="text-4xl mb-3">📭</div>
          <p class="text-slate-400 dark:text-slate-500 text-sm">No upcoming appointments.</p>
          <router-link to="/patient/book" class="btn-primary mt-4 text-sm px-5 py-2 inline-flex">📅 Book Now</router-link>
        </div>
        <div v-else class="space-y-3">
          <div v-for="a in upcoming" :key="a.id"
            class="flex items-start justify-between p-4 bg-teal-50 dark:bg-teal-900/10 rounded-xl border border-teal-100 dark:border-teal-800">
            <div class="flex-1 min-w-0">
              <p class="font-bold text-slate-800 dark:text-white text-sm truncate">Dr. {{ a.doctor?.name }}</p>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">🏥 {{ a.hospital?.name }}</p>
              <p class="text-xs font-semibold text-teal-600 dark:text-teal-400 mt-0.5">
                📅 {{ fmtDate(a.appointment_date) }} · ⏰ {{ a.appointment_time }}
              </p>
            </div>
            <div class="flex flex-col items-end gap-1.5 ml-3 flex-shrink-0">
              <span :class="statusColor(a.status)" class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize">
                {{ a.status.replace('_', ' ') }}
              </span>
              <router-link v-if="a.payment_status === 'unpaid' && a.amount_due > 0"
                :to="`/patient/pay/${a.id}`"
                class="text-xs bg-green-500 text-white px-2.5 py-1 rounded-full font-semibold hover:bg-green-600">
                💳 Pay
              </router-link>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, defineComponent, h } from 'vue'
import axios from 'axios'
import { useAuthStore } from '../../stores/auth'
import PageLoader from '../../components/shared/PageLoader.vue'

const authStore  = useAuthStore()
const s          = ref({})
const upcoming   = ref([])
const loading    = ref(true)
const loadingAppts = ref(true)

const firstName = computed(() =>
  authStore.user?.name?.split(' ')[0] || 'there'
)

const StatCard = defineComponent({
  props: ['icon','label','value','color'],
  setup(props) {
    const colors = {
      blue:   'bg-blue-50   dark:bg-blue-900/20   text-blue-700   dark:text-blue-300',
      indigo: 'bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 dark:text-indigo-300',
      green:  'bg-green-50  dark:bg-green-900/20  text-green-700  dark:text-green-300',
      emerald:'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300',
      teal:   'bg-teal-50   dark:bg-teal-900/20   text-teal-700   dark:text-teal-300',
      yellow: 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-300',
      red:    'bg-red-50    dark:bg-red-900/20    text-red-700    dark:text-red-300',
      purple: 'bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300',
    }
    return () => h('div', { class: `${colors[props.color] || colors.blue} rounded-2xl p-4 text-center` }, [
      h('div', { class: 'text-2xl mb-1' }, props.icon),
      h('div', { class: 'text-2xl font-extrabold' }, String(props.value ?? '—')),
      h('div', { class: 'text-xs mt-0.5 opacity-75 font-medium' }, props.label),
    ])
  },
})

function statusColor(s) {
  return {
    pending:    'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
    confirmed:  'bg-green-100  text-green-700  dark:bg-green-900/30  dark:text-green-400',
    checked_in: 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
    completed:  'bg-blue-100   text-blue-700   dark:bg-blue-900/30   dark:text-blue-400',
    cancelled:  'bg-red-100    text-red-600    dark:bg-red-900/30    dark:text-red-400',
  }[s] || 'bg-slate-100 text-slate-600'
}

function fmtDate(d) {
  if (!d) return ''
  return new Date(d + 'T00:00').toLocaleDateString('en-KE', { weekday:'short', day:'numeric', month:'short' })
}

function fmtNum(n) {
  return Number(n || 0).toLocaleString('en-KE')
}

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/dashboard/patient')
    s.value = data
  } catch (e) {
    console.error('Patient dashboard error:', e.response?.data || e.message)
  } finally {
    loading.value = false
  }
}

async function loadAppts() {
  loadingAppts.value = true
  try {
    const { data } = await axios.get('/api/my-appointments', { params: { limit: 5 } })
    upcoming.value = (data.data || []).filter(a => ['pending','confirmed','checked_in'].includes(a.status))
  } catch (e) {
    console.error('Appointments error:', e)
  } finally {
    loadingAppts.value = false
  }
}

onMounted(() => { load(); loadAppts() })
</script>