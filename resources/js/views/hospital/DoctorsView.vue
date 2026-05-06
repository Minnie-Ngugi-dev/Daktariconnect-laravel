<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Manage Doctors</h2><p class="page-subtitle">Your hospital's medical team</p></div>
      <button @click="openModal()" class="btn-primary">+ Add Doctor</button>
    </div>

    <PageLoader v-if="loading" />

    <div v-else-if="!doctors.length" class="empty-state">
      <div class="empty-icon">👨‍⚕️</div>
      <p class="text-slate-500 dark:text-slate-400 font-medium">No doctors added yet</p>
      <button @click="openModal()" class="btn-primary mt-4 px-6">Add First Doctor</button>
    </div>

    <div v-else class="grid md:grid-cols-2 gap-4">
      <div v-for="doc in doctors" :key="doc.id" class="card hover:shadow-md transition-all">
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-xl font-bold text-blue-600 dark:text-blue-400">
              {{ doc.name.charAt(0) }}
            </div>
            <div>
              <p class="font-bold text-slate-800 dark:text-white">{{ doc.name }}</p>
              <p class="text-teal-600 dark:text-teal-400 text-sm font-medium">{{ doc.specialty }}</p>
            </div>
          </div>
          <span :class="doc.status === 'active' ? 'badge-green' : doc.status === 'on_leave' ? 'badge-yellow' : 'badge-red'">
            {{ doc.status.replace('_',' ') }}
          </span>
        </div>
        <p v-if="doc.qualification" class="text-xs text-slate-400 dark:text-slate-500 mb-3">🎓 {{ doc.qualification }}</p>
        <div class="space-y-1.5 text-xs text-slate-500 dark:text-slate-400">
          <p>⏰ {{ doc.schedule_start?.slice(0,5) }} – {{ doc.schedule_end?.slice(0,5) }} · {{ doc.slot_duration_minutes }}min slots</p>
          <p v-if="doc.consultation_fee > 0" class="font-semibold text-slate-700 dark:text-slate-200">💰 KES {{ doc.consultation_fee }} / consultation</p>
          <div class="flex flex-wrap gap-1 mt-1.5">
            <span v-for="day in (doc.schedule_days || [])" :key="day"
              class="bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-2 py-0.5 rounded-md">{{ day.slice(0,3) }}</span>
          </div>
        </div>
        <div class="flex gap-2 mt-4 pt-4 border-t border-slate-50 dark:border-slate-700">
          <button @click="openModal(doc)" class="btn-secondary flex-1 text-xs py-2">✏️ Edit</button>
          <button @click="delDoc(doc.id)" class="btn-danger flex-1 text-xs py-2">🗑️ Remove</button>
        </div>
      </div>
    </div>

    <ModalWrapper :show="showModal" :title="editing ? 'Edit Doctor' : 'Add New Doctor'"
      :subtitle="editing ? 'Update doctor details' : 'Add a doctor to your hospital'"
      @close="showModal = false">
      <form @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <label class="input-label">Full Name *</label>
            <input v-model="form.name" required class="input-field" placeholder="Dr. Jane Doe" />
          </div>
          <div>
            <label class="input-label">Specialty *</label>
            <input v-model="form.specialty" required class="input-field" placeholder="e.g. Cardiology" />
          </div>
          <div>
            <label class="input-label">Qualification</label>
            <input v-model="form.qualification" class="input-field" placeholder="MBChB, MMed" />
          </div>
          <div>
            <label class="input-label">Phone</label>
            <input v-model="form.phone" class="input-field" placeholder="0712000001" />
          </div>
          <div>
            <label class="input-label">Email</label>
            <input v-model="form.email" type="email" class="input-field" placeholder="doctor@hospital.co.ke" />
          </div>
          <div>
            <label class="input-label">Start Time</label>
            <input v-model="form.schedule_start" type="time" class="input-field" />
          </div>
          <div>
            <label class="input-label">End Time</label>
            <input v-model="form.schedule_end" type="time" class="input-field" />
          </div>
          <div>
            <label class="input-label">Slot (minutes)</label>
            <select v-model.number="form.slot_duration_minutes" class="input-field">
              <option :value="15">15 min</option>
              <option :value="30">30 min</option>
              <option :value="45">45 min</option>
              <option :value="60">60 min</option>
            </select>
          </div>
          <div>
            <label class="input-label">Fee (KES)</label>
            <input v-model.number="form.consultation_fee" type="number" min="0" class="input-field" />
          </div>
          <div class="col-span-2">
            <label class="input-label">Available Days</label>
            <div class="flex flex-wrap gap-2 mt-1">
              <label v-for="day in days" :key="day"
                :class="form.schedule_days.includes(day)
                  ? 'bg-teal-600 text-white border-teal-600'
                  : 'bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-600 hover:border-teal-400'"
                class="flex items-center gap-1 px-3 py-1.5 rounded-lg border-2 text-xs font-semibold cursor-pointer transition-all">
                <input type="checkbox" :value="day" v-model="form.schedule_days" class="sr-only" />
                {{ day.slice(0,3) }}
              </label>
            </div>
          </div>
          <div class="col-span-2">
            <label class="input-label">Status</label>
            <select v-model="form.status" class="input-field">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="on_leave">On Leave</option>
            </select>
          </div>
        </div>
        <div v-if="formError" class="alert-error">{{ formError }}</div>
        <div class="flex gap-3 pt-2">
          <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="saving" class="btn-primary flex-1">
            {{ saving ? 'Saving...' : editing ? 'Update' : 'Add Doctor' }}
          </button>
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

const doctors   = ref([])
const loading   = ref(false)
const showModal = ref(false)
const saving    = ref(false)
const editing   = ref(null)
const formError = ref('')
const hospitalId = ref(null) // FIX: store hospital id once fetched

const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']
const defaultForm = () => ({
  name: '', specialty: '', qualification: '', phone: '', email: '',
  schedule_start: '08:00', schedule_end: '17:00',
  slot_duration_minutes: 30, consultation_fee: 0,
  schedule_days: ['Monday','Tuesday','Wednesday','Thursday','Friday'],
  status: 'active',
})
const form = ref(defaultForm())

async function load() {
  loading.value = true
  try {
    // FIX: Use /api/ prefix — was missing, causing requests to hit web route
    const dash = await axios.get('/api/dashboard/hospital')
    if (dash.data.hospital) {
      hospitalId.value = dash.data.hospital.id
      // FIX: Use /api/ prefix
      const { data } = await axios.get(`/api/hospitals/${hospitalId.value}/doctors`)
      // FIX: Response is a plain array from DoctorController::index
      doctors.value = Array.isArray(data) ? data : (data.data || [])
    }
  } catch (e) {
    console.error('Load doctors error:', e)
  } finally {
    loading.value = false
  }
}

function openModal(doc = null) {
  editing.value = doc?.id || null
  formError.value = ''
  form.value = doc ? {
    name: doc.name, specialty: doc.specialty,
    qualification: doc.qualification || '',
    phone: doc.phone || '', email: doc.email || '',
    schedule_start: doc.schedule_start?.slice(0,5) || '08:00',
    schedule_end:   doc.schedule_end?.slice(0,5)   || '17:00',
    slot_duration_minutes: doc.slot_duration_minutes || 30,
    consultation_fee: doc.consultation_fee || 0,
    schedule_days: doc.schedule_days || [],
    status: doc.status,
  } : defaultForm()
  showModal.value = true
}

async function save() {
  saving.value = true
  formError.value = ''
  try {
    if (editing.value) {
      // FIX: /api/ prefix
      await axios.put(`/api/doctors/${editing.value}`, form.value)
    } else {
      // FIX: hospital_id comes from stored ref, not from a separate dashboard call every time
      await axios.post('/api/doctors', { ...form.value, hospital_id: hospitalId.value })
    }
    showModal.value = false
    load()
  } catch (e) {
    const errs = e.response?.data?.errors
    formError.value = errs
      ? Object.values(errs).flat().join(' ')
      : (e.response?.data?.message || 'Save failed.')
  } finally {
    saving.value = false
  }
}

async function delDoc(id) {
  if (!confirm('Remove this doctor?')) return
  try {
    // FIX: /api/ prefix
    await axios.delete(`/api/doctors/${id}`)
    doctors.value = doctors.value.filter(d => d.id !== id)
  } catch (e) {
    alert(e.response?.data?.message || 'Delete failed.')
  }
}

onMounted(() => load())
</script>