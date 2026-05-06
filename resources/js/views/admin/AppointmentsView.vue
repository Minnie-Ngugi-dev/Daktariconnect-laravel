<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">All Appointments</h2><p class="page-subtitle">Platform-wide appointment records</p></div>
    </div>
    <div class="card mb-6 grid sm:grid-cols-3 gap-4">
      <div><label class="input-label">Date</label><input v-model="f.date" type="date" @change="load" class="input-field" /></div>
      <div>
        <label class="input-label">Status</label>
        <select v-model="f.status" @change="load" class="input-field">
          <option value="">All Statuses</option>
          <option v-for="s in ['pending','confirmed','completed','cancelled','checked_in']" :key="s" :value="s" class="capitalize">{{ s }}</option>
        </select>
      </div>
      <div><label class="input-label">Hospital ID</label><input v-model.number="f.hospital_id" type="number" @input="load" class="input-field" placeholder="Filter by hospital ID" /></div>
    </div>
    <PageLoader v-if="loading" />
    <div v-else class="card overflow-hidden p-0">
      <table class="data-table">
        <thead>
          <tr>
            <th>Reference</th><th>Patient</th><th>Hospital</th><th>Doctor</th><th>Date & Time</th><th>Status</th><th>Payment</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="!appts.data?.length">
            <td colspan="7" class="text-center py-12 text-slate-400 dark:text-slate-500">No appointments found.</td>
          </tr>
          <tr v-for="a in appts.data" :key="a.id">
            <td><span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-200">{{ a.appointment_ref }}</span></td>
            <td class="text-sm text-slate-700 dark:text-slate-300">{{ a.user?.name }}</td>
            <td class="text-sm text-slate-600 dark:text-slate-400">{{ a.hospital?.name }}</td>
            <td class="text-sm text-slate-600 dark:text-slate-400">Dr. {{ a.doctor?.name }}</td>
            <td class="text-xs text-slate-500 dark:text-slate-400">{{ a.appointment_date }}<br>{{ a.appointment_time?.slice(0,5) }}</td>
            <td><span :class="sBadge(a.status)">{{ a.status }}</span></td>
            <td><span :class="a.payment_status === 'paid' ? 'badge-green' : 'badge-yellow'">{{ a.payment_status }}</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const appts = ref({ data: [] })
const loading = ref(false)
const f = ref({ date: '', status: '', hospital_id: '' })

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/appointments', { params: f.value })
    appts.value = data
  } finally {
    loading.value = false
  }
}

function sBadge(s) {
  return {
    pending: 'badge-yellow', confirmed: 'badge-green', completed: 'badge-blue',
    cancelled: 'badge-red', checked_in: 'badge-purple',
  }[s] || 'badge-gray'
}

onMounted(() => load())
</script>