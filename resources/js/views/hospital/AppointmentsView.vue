<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div>
        <h2 class="page-title">Appointments</h2>
        <p class="page-subtitle">{{ selectedDate }}</p>
      </div>
      <input v-model="selectedDate" type="date" @change="load" class="input-field w-auto" />
    </div>

    <div class="flex gap-2 mb-6 flex-wrap">
      <button v-for="s in statusFilters" :key="s.value" @click="activeStatus = s.value; load()"
        :class="activeStatus === s.value ? 'bg-teal-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-600 hover:border-slate-300'"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">
        {{ s.label }}
      </button>
    </div>

    <PageLoader v-if="loading" />

    <div v-else-if="!appts.length" class="empty-state">
      <div class="empty-icon">📅</div>
      <p class="text-slate-500 dark:text-slate-400 font-medium">No appointments for this date</p>
    </div>

    <div v-else class="space-y-3">
      <div v-for="appt in appts" :key="appt.id"
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-4 hover:border-slate-200 dark:hover:border-slate-600 hover:shadow-sm transition-all">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 bg-teal-600 rounded-xl flex items-center justify-center text-white font-bold text-base flex-shrink-0">
            #{{ appt.queue_position }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="font-semibold text-slate-800 dark:text-white">{{ appt.user?.name }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Dr. {{ appt.doctor?.name }} · {{ fmtTime(appt.appointment_time) }}</p>
            <p v-if="appt.reason" class="text-xs text-slate-400 dark:text-slate-500 mt-0.5 truncate">{{ appt.reason }}</p>
          </div>
          <div class="flex flex-col gap-1.5 items-end flex-shrink-0">
            <span :class="statusBadge(appt.status)">{{ appt.status }}</span>
            <span :class="appt.payment_status === 'paid' ? 'badge-green' : 'badge-yellow'" class="text-xs">
              {{ appt.payment_status }}
            </span>
          </div>
          <div class="flex gap-1.5 flex-shrink-0">
            <button v-if="appt.status === 'pending'" @click="act(appt.id,'confirm')"
              class="text-xs bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg font-medium transition-colors">Confirm</button>
            <button v-if="appt.status === 'confirmed'" @click="act(appt.id,'checkin')"
              class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg font-medium transition-colors">Check In</button>
            <button v-if="['confirmed','checked_in'].includes(appt.status)" @click="act(appt.id,'complete')"
              class="text-xs bg-teal-600 hover:bg-teal-700 text-white px-3 py-1.5 rounded-lg font-medium transition-colors">Complete</button>
            <button v-if="!['completed','cancelled'].includes(appt.status)" @click="act(appt.id,'cancel')"
              class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg font-medium transition-colors">Cancel</button>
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
const activeStatus = ref('')
const selectedDate = ref(new Date().toISOString().split('T')[0])
const statusFilters = [
  { label: 'All Today', value: '' },
  { label: 'Pending', value: 'pending' },
  { label: 'Confirmed', value: 'confirmed' },
  { label: 'Checked In', value: 'checked_in' },
  { label: 'Completed', value: 'completed' },
]

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/hospital/appointments', {
      params: { date: selectedDate.value, status: activeStatus.value || undefined },
    })
    appts.value = data.data || []
  } finally {
    loading.value = false
  }
}

async function act(id, action) {
  try {
    await axios.post(`/api/appointments/${id}/${action}`)
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Action failed')
  }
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