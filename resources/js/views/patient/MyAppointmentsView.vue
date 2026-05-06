<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div>
        <h2 class="page-title">My Appointments</h2>
        <p class="page-subtitle">All your bookings in one place</p>
      </div>
      <router-link to="/hospitals" class="btn-primary">+ Book New</router-link>
    </div>

    <div class="flex gap-2 mb-6 flex-wrap">
      <button v-for="f in filters" :key="f.value" @click="activeFilter = f.value; load()"
        :class="activeFilter === f.value ? 'bg-teal-600 text-white shadow-sm' : 'bg-white dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-600 hover:border-teal-300'"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">
        {{ f.label }}
      </button>
    </div>

    <PageLoader v-if="loading" />

    <div v-else-if="!appts.length" class="empty-state">
      <div class="empty-icon">📅</div>
      <p class="text-slate-600 dark:text-slate-300 font-semibold text-lg">No appointments found</p>
      <p class="text-slate-400 text-sm mt-1">{{ activeFilter ? 'Try a different filter' : 'Book your first appointment' }}</p>
      <router-link to="/hospitals" class="btn-primary mt-4 px-6">Find Hospitals</router-link>
    </div>

    <div v-else class="space-y-4">
      <div v-for="appt in appts" :key="appt.id"
        class="card hover:shadow-md transition-all animate-fade-in">
        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
          <div class="flex-shrink-0 w-16 h-16 bg-teal-600 rounded-2xl flex flex-col items-center justify-center text-white shadow-sm shadow-teal-200">
            <span class="text-2xl font-bold leading-none">{{ new Date(appt.appointment_date).getDate() }}</span>
            <span class="text-xs uppercase tracking-wider opacity-80">{{ new Date(appt.appointment_date).toLocaleString('en', { month: 'short' }) }}</span>
          </div>

          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <h3 class="font-bold text-slate-800 dark:text-white text-base">{{ appt.hospital?.name }}</h3>
              <span :class="statusBadge(appt.status)">{{ appt.status }}</span>
              <span :class="appt.payment_status === 'paid' ? 'badge-green' : 'badge-yellow'">
                {{ appt.payment_status === 'paid' ? '✓ Paid' : appt.payment_status }}
              </span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">👨‍⚕️ Dr. {{ appt.doctor?.name }} · {{ appt.doctor?.specialty }}</p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
              ⏰ {{ fmtTime(appt.appointment_time) }} &nbsp;·&nbsp;
              Queue: <span class="font-semibold">#{{ appt.queue_position }}</span> &nbsp;·&nbsp;
              Ref: <span class="font-mono font-semibold">{{ appt.appointment_ref }}</span>
            </p>
          </div>

          <div class="flex flex-col gap-2 sm:items-end flex-shrink-0">
            <router-link v-if="appt.payment_status === 'unpaid' && appt.amount_due > 0"
              :to="`/patient/pay/${appt.id}`"
              class="btn-primary text-xs px-4 py-2">
              💳 Pay KES {{ appt.amount_due }}
            </router-link>
            <button v-if="!['completed','cancelled'].includes(appt.status)"
              @click="cancelAppt(appt.id)"
              class="text-xs text-red-500 hover:text-red-700 font-medium transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const appts = ref([])
const loading = ref(false)
const activeFilter = ref('')
const filters = [
  { label: 'All', value: '' },
  { label: 'Upcoming', value: 'pending' },
  { label: 'Confirmed', value: 'confirmed' },
  { label: 'Completed', value: 'completed' },
  { label: 'Cancelled', value: 'cancelled' },
]

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/my-appointments', {
      params: activeFilter.value ? { status: activeFilter.value } : {}
    })
    appts.value = data.data || []
  } finally {
    loading.value = false
  }
}

async function cancelAppt(id) {
  if (!confirm('Cancel this appointment?')) return
  await axios.post(`/api/appointments/${id}/cancel`)
  load()
}

function fmtTime(t) {
  if (!t) return ''
  const [h, m] = t.split(':')
  return `${(+h % 12) || 12}:${m} ${+h >= 12 ? 'PM' : 'AM'}`
}

function statusBadge(s) {
  return {
    pending: 'badge-yellow', confirmed: 'badge-green', completed: 'badge-blue',
    cancelled: 'badge-red', checked_in: 'badge-purple',
  }[s] || 'badge-gray'
}

onMounted(() => load())
</script>