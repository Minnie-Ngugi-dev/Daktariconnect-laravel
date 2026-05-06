<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Manage Doctors</h2><p class="page-subtitle">All doctors across the platform</p></div>
      <button @click="openModal()" class="btn-primary">+ Add Doctor</button>
    </div>

    <div class="card mb-6 grid sm:grid-cols-3 gap-4">
      <div><label class="input-label">Search</label><input v-model="f.search" @input="load" class="input-field" placeholder="Doctor name..." /></div>
      <div><label class="input-label">Specialty</label><input v-model="f.specialty" @input="load" class="input-field" placeholder="e.g. Cardiology" /></div>
      <div>
        <label class="input-label">Status</label>
        <select v-model="f.status" @change="load" class="input-field">
          <option value="">All</option><option value="active">Active</option>
          <option value="inactive">Inactive</option><option value="on_leave">On Leave</option>
        </select>
      </div>
    </div>

    <PageLoader v-if="loading" />
    <div v-else class="card overflow-hidden p-0">
      <table class="data-table">
        <thead><tr><th>Doctor</th><th>Hospital</th><th>Schedule</th><th>Fee</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <tr v-if="!doctors.data?.length">
            <td colspan="6" class="text-center py-12 text-slate-400 dark:text-slate-500">No doctors found.</td>
          </tr>
          <tr v-for="doc in doctors.data" :key="doc.id">
            <td>
              <p class="font-semibold text-slate-800 dark:text-white text-sm">{{ doc.name }}</p>
              <p class="text-xs text-teal-600 dark:text-teal-400 font-medium">{{ doc.specialty }}</p>
              <p class="text-xs text-slate-400">{{ doc.qualification }}</p>
            </td>
            <td class="text-sm text-slate-600 dark:text-slate-400">{{ doc.hospital?.name || '—' }}</td>
            <td class="text-xs text-slate-500 dark:text-slate-400">
              {{ doc.schedule_start?.slice(0,5) }}–{{ doc.schedule_end?.slice(0,5) }}<br>{{ doc.slot_duration_minutes }}min slots
            </td>
            <td class="text-sm font-semibold text-slate-700 dark:text-slate-200">
              {{ doc.consultation_fee > 0 ? 'KES ' + doc.consultation_fee : 'Free' }}
            </td>
            <td><span :class="doc.status === 'active' ? 'badge-green' : doc.status === 'on_leave' ? 'badge-yellow' : 'badge-red'">{{ doc.status }}</span></td>
            <td>
              <div class="flex gap-1.5">
                <button @click="openModal(doc)" class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 border border-blue-200 dark:border-blue-700 px-3 py-1.5 rounded-lg font-medium transition-colors">Edit</button>
                <button @click="del(doc.id)" class="text-xs bg-red-50 dark:bg-red-900/30 text-red-500 dark:text-red-400 hover:bg-red-100 border border-red-200 dark:border-red-700 px-3 py-1.5 rounded-lg font-medium transition-colors">Delete</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <ModalWrapper :show="showModal" :title="editing ? 'Edit Doctor' : 'Add Doctor'" @close="showModal = false">
      <form @submit.prevent="save" class="space-y-4">
        <div v-if="!editing">
          <label class="input-label">Hospital ID *</label>
          <input v-model.number="form.hospital_id" type="number" required class="input-field" placeholder="Enter hospital ID" />
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2"><label class="input-label">Full Name *</label><input v-model="form.name" required class="input-field" /></div>
          <div><label class="input-label">Specialty *</label><input v-model="form.specialty" required class="input-field" /></div>
          <div><label class="input-label">Qualification</label><input v-model="form.qualification" class="input-field" /></div>
          <div><label class="input-label">Start Time</label><input v-model="form.schedule_start" type="time" class="input-field" /></div>
          <div><label class="input-label">End Time</label><input v-model="form.schedule_end" type="time" class="input-field" /></div>
          <div><label class="input-label">Slot (mins)</label>
            <select v-model.number="form.slot_duration_minutes" class="input-field">
              <option :value="15">15</option><option :value="30">30</option>
              <option :value="45">45</option><option :value="60">60</option>
            </select>
          </div>
          <div><label class="input-label">Fee (KES)</label><input v-model.number="form.consultation_fee" type="number" class="input-field" /></div>
          <div class="col-span-2">
            <label class="input-label">Available Days</label>
            <div class="flex flex-wrap gap-2 mt-1">
              <label v-for="day in ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']" :key="day"
                :class="form.schedule_days.includes(day) ? 'bg-teal-600 text-white border-teal-600' : 'bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-600'"
                class="px-3 py-1.5 rounded-lg border-2 text-xs font-semibold cursor-pointer transition-all">
                <input type="checkbox" :value="day" v-model="form.schedule_days" class="sr-only" />{{ day.slice(0,3) }}
              </label>
            </div>
          </div>
          <div class="col-span-2">
            <label class="input-label">Status</label>
            <select v-model="form.status" class="input-field">
              <option value="active">Active</option><option value="inactive">Inactive</option><option value="on_leave">On Leave</option>
            </select>
          </div>
        </div>
        <div v-if="formErr" class="alert-error">{{ formErr }}</div>
        <div class="flex gap-3 pt-1">
          <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="saving" class="btn-primary flex-1">{{ saving ? 'Saving...' : editing ? 'Update' : 'Add Doctor' }}</button>
        </div>
      </form>
    </ModalWrapper>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'
import ModalWrapper from '../../components/shared/ModalWrapper.vue'

const doctors = ref({ data: [] })
const loading = ref(false)
const showModal = ref(false)
const editing = ref(null)
const saving = ref(false)
const formErr = ref('')
const f = ref({ search: '', specialty: '', status: '' })
const defaultForm = () => ({
  hospital_id: '', name: '', specialty: '', qualification: '',
  schedule_start: '08:00', schedule_end: '17:00',
  slot_duration_minutes: 30, consultation_fee: 0,
  schedule_days: ['Monday','Tuesday','Wednesday','Thursday','Friday'],
  status: 'active',
})
const form = ref(defaultForm())

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/doctors', { params: f.value })
    doctors.value = data
  } finally {
    loading.value = false
  }
}

function openModal(doc = null) {
  editing.value = doc?.id || null
  formErr.value = ''
  form.value = doc ? {
    name: doc.name, specialty: doc.specialty, qualification: doc.qualification || '',
    schedule_start: doc.schedule_start?.slice(0,5) || '08:00',
    schedule_end: doc.schedule_end?.slice(0,5) || '17:00',
    slot_duration_minutes: doc.slot_duration_minutes || 30,
    consultation_fee: doc.consultation_fee || 0,
    schedule_days: doc.schedule_days || [],
    status: doc.status,
  } : defaultForm()
  showModal.value = true
}

async function save() {
  saving.value = true
  formErr.value = ''
  try {
    if (editing.value) await axios.put(`/api/admin/doctors/${editing.value}`, form.value)
    else await axios.post('/api/admin/doctors', form.value)
    showModal.value = false
    load()
  } catch (e) {
    const errs = e.response?.data?.errors
    formErr.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message || 'Failed.')
  } finally {
    saving.value = false
  }
}

async function del(id) {
  if (!confirm('Delete this doctor?')) return
  await axios.delete(`/api/admin/doctors/${id}`)
  load()
}

onMounted(() => load())
</script>