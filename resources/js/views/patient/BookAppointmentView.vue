<template>
  <div class="max-w-2xl mx-auto">
    <div v-if="hospital" class="card mb-6">
      <div class="flex items-start gap-4">
        <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center text-2xl">🏥</div>
        <div>
          <h2 class="font-bold text-slate-800 dark:text-white text-lg">{{ hospital.name }}</h2>
          <p class="text-sm text-slate-500 dark:text-slate-400">📍 {{ hospital.county }} · SHA:
            <span :class="hospital.sha_status === 'active' ? 'text-emerald-600 font-semibold' : 'text-red-500 font-semibold'">
              {{ hospital.sha_status }}
            </span>
          </p>
        </div>
      </div>
    </div>

    <!-- Step progress -->
    <div class="flex items-center gap-2 mb-8">
      <div v-for="(s, i) in ['Doctor', 'Date & Time', 'Confirm']" :key="i" class="flex items-center gap-2 flex-1">
        <div class="flex items-center gap-2 flex-1">
          <div :class="step >= i
              ? 'bg-teal-600 text-white shadow-sm shadow-teal-200'
              : 'bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500'"
            class="w-8 h-8 rounded-xl flex items-center justify-center text-sm font-bold transition-all">
            {{ step > i ? '✓' : i + 1 }}
          </div>
          <span :class="step >= i ? 'text-teal-700 dark:text-teal-400 font-semibold' : 'text-slate-400 dark:text-slate-500'"
            class="text-sm hidden sm:block transition-colors">{{ s }}</span>
        </div>
        <div v-if="i < 2" :class="step > i ? 'bg-teal-400' : 'bg-slate-200 dark:bg-slate-700'"
          class="h-0.5 flex-1 rounded transition-colors hidden sm:block"></div>
      </div>
    </div>

    <!-- Step 1: Doctor -->
    <div v-if="step === 0" class="animate-slide-up">
      <div class="card">
        <h3 class="font-bold text-slate-800 dark:text-white mb-5">Choose a Doctor</h3>
        <div v-if="loadingDoctors" class="flex items-center justify-center py-12">
          <div class="relative w-10 h-10">
            <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
            <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
          </div>
        </div>
        <div v-else-if="!doctors.length" class="text-center py-8">
          <div class="text-4xl mb-3">👨‍⚕️</div>
          <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">No doctors available at this hospital.</p>
          <p class="text-slate-400 text-xs mt-1">Please try another hospital or check back later.</p>
          <router-link to="/hospitals" class="btn-secondary mt-4 text-sm px-5">← Find Another Hospital</router-link>
        </div>
        <div v-else class="space-y-3">
          <div v-for="doc in doctors" :key="doc.id"
            @click="selectDoctor(doc)"
            :class="form.doctor_id === doc.id ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/20 ring-1 ring-teal-500' : 'border-slate-200 dark:border-slate-600 hover:border-teal-300'"
            class="p-4 rounded-xl border-2 cursor-pointer transition-all">
            <div class="flex justify-between items-start">
              <div>
                <p class="font-semibold text-slate-800 dark:text-white">{{ doc.name }}</p>
                <p class="text-teal-600 dark:text-teal-400 text-sm font-medium">{{ doc.specialty }}</p>
                <p v-if="doc.qualification" class="text-slate-400 text-xs mt-0.5">{{ doc.qualification }}</p>
              </div>
              <div class="text-right flex-shrink-0 ml-4">
                <p v-if="doc.consultation_fee > 0" class="font-bold text-slate-700 dark:text-slate-200 text-sm">
                  KES {{ doc.consultation_fee }}
                </p>
                <p v-else class="text-xs text-emerald-600 font-semibold">Free</p>
                <p class="text-xs text-slate-400">{{ doc.slot_duration_minutes }}min slots</p>
              </div>
            </div>
            <div class="mt-2 flex flex-wrap gap-1">
              <span v-for="day in (doc.schedule_days || [])" :key="day"
                class="text-xs bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-2 py-0.5 rounded-md">
                {{ day.slice(0,3) }}
              </span>
            </div>
          </div>
        </div>
        <button :disabled="!form.doctor_id" @click="step = 1" class="btn-primary w-full mt-5">
          Next: Choose Date →
        </button>
      </div>
    </div>

    <!-- Step 2: Date & Time -->
    <div v-if="step === 1" class="animate-slide-up">
      <div class="card">
        <h3 class="font-bold text-slate-800 dark:text-white mb-5">Pick Date & Time</h3>

        <!-- Doctor summary -->
        <div class="flex items-center gap-3 p-3 bg-teal-50 dark:bg-teal-900/20 rounded-xl mb-5">
          <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/40 rounded-xl flex items-center justify-center text-base font-bold text-teal-700 dark:text-teal-300 flex-shrink-0">
            {{ selectedDoctor?.name?.charAt(0) }}
          </div>
          <div>
            <p class="text-sm font-semibold text-slate-800 dark:text-white">Dr. {{ selectedDoctor?.name }}</p>
            <p class="text-xs text-teal-600 dark:text-teal-400">{{ selectedDoctor?.specialty }}</p>
          </div>
        </div>

        <div class="mb-5">
          <label class="input-label">Appointment Date</label>
          <input v-model="form.appointment_date" type="date" :min="today" @change="fetchSlots" class="input-field" />
        </div>
        <div v-if="form.appointment_date">
          <label class="input-label mb-3 block">Available Time Slots</label>
          <div v-if="loadingSlots" class="flex items-center justify-center py-8">
            <div class="relative w-8 h-8">
              <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
              <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
            </div>
          </div>
          <div v-else-if="!slots.length" class="text-center py-6 text-slate-400 text-sm">
            <div class="text-3xl mb-2">📅</div>
            No available slots on this date. Try another day.
          </div>
          <div v-else class="grid grid-cols-4 gap-2">
            <button v-for="slot in slots" :key="slot.time"
              :disabled="!slot.available"
              @click="form.appointment_time = slot.time"
              :class="form.appointment_time === slot.time
                ? 'bg-teal-600 text-white border-teal-600 shadow-sm'
                : slot.available
                  ? 'bg-white dark:bg-slate-700 border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:border-teal-400'
                  : 'bg-slate-50 dark:bg-slate-800 border-slate-100 dark:border-slate-700 text-slate-300 cursor-not-allowed line-through'"
              class="py-2 px-2 rounded-xl text-xs font-semibold border-2 transition-all">
              {{ slot.label || slot.time }}
            </button>
          </div>
        </div>
        <div class="flex gap-3 mt-5">
          <button @click="step = 0" class="btn-secondary flex-1">← Back</button>
          <button :disabled="!form.appointment_time" @click="step = 2" class="btn-primary flex-1">Next: Confirm →</button>
        </div>
      </div>
    </div>

    <!-- Step 3: Confirm -->
    <div v-if="step === 2" class="animate-slide-up">
      <div class="card">
        <h3 class="font-bold text-slate-800 dark:text-white mb-5">Confirm Booking</h3>
        <div class="bg-teal-50 dark:bg-teal-900/20 border border-teal-200 dark:border-teal-700 rounded-2xl p-5 mb-5 space-y-2.5">
          <div class="flex justify-between text-sm">
            <span class="text-slate-500 dark:text-slate-400">Hospital</span>
            <span class="font-semibold text-slate-800 dark:text-white">{{ hospital?.name }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-slate-500 dark:text-slate-400">Doctor</span>
            <span class="font-semibold text-slate-800 dark:text-white">Dr. {{ selectedDoctor?.name }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-slate-500 dark:text-slate-400">Specialty</span>
            <span class="text-slate-700 dark:text-slate-300">{{ selectedDoctor?.specialty }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-slate-500 dark:text-slate-400">Date</span>
            <span class="font-semibold text-slate-800 dark:text-white">{{ fmtDate(form.appointment_date) }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-slate-500 dark:text-slate-400">Time</span>
            <span class="font-semibold text-slate-800 dark:text-white">{{ form.appointment_time }}</span>
          </div>
          <div v-if="selectedDoctor?.consultation_fee > 0"
            class="flex justify-between text-sm pt-2.5 border-t border-teal-200 dark:border-teal-700">
            <span class="text-slate-500 dark:text-slate-400 font-medium">Fee Due</span>
            <span class="font-bold text-teal-700 dark:text-teal-400 text-base">KES {{ selectedDoctor.consultation_fee }}</span>
          </div>
        </div>
        <div class="mb-5">
          <label class="input-label">Reason for Visit <span class="text-slate-400 normal-case font-normal">(optional)</span></label>
          <textarea v-model="form.reason" rows="3" class="input-field"
            placeholder="Describe your symptoms or reason for the visit..."></textarea>
        </div>
        <div v-if="error" class="alert-error mb-4">{{ error }}</div>
        <div class="flex gap-3">
          <button @click="step = 1" class="btn-secondary flex-1">← Back</button>
          <button @click="bookAppointment" :disabled="loading" class="btn-primary flex-1">
            {{ loading ? 'Booking...' : '✅ Confirm Booking' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Step 4: Success -->
    <div v-if="step === 3" class="animate-slide-up">
      <div class="card text-center py-10">
        <div class="w-20 h-20 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center text-4xl mx-auto mb-5">🎉</div>
        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Appointment Booked!</h3>
        <p class="text-slate-500 dark:text-slate-400 mb-1">Your reference number</p>
        <p class="font-mono text-2xl font-bold text-teal-600 dark:text-teal-400 mb-2">{{ bookedRef }}</p>
        <p class="text-sm text-slate-400 mb-8">A confirmation email has been sent to you.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
          <router-link v-if="bookedId && selectedDoctor?.consultation_fee > 0"
            :to="`/patient/pay/${bookedId}`" class="btn-primary px-8 py-2.5">
            💳 Pay via M-Pesa
          </router-link>
          <router-link to="/patient/appointments" class="btn-secondary px-8 py-2.5">
            View My Appointments
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const step = ref(0)
// FIX: min date is tomorrow, not today (some hospitals don't accept same-day)
const today = new Date(Date.now() + 86400000).toISOString().split('T')[0]
const hospital = ref(null)
const doctors = ref([])
const slots = ref([])
const selectedDoctor = ref(null)
const loadingDoctors = ref(false)
const loadingSlots = ref(false)
const loading = ref(false)
const error = ref('')
const bookedRef = ref('')
const bookedId = ref(null)
const form = ref({
  hospital_id: route.params.hospitalId,
  doctor_id: route.query.doctor ? +route.query.doctor : null,
  appointment_date: '',
  appointment_time: '',
  reason: '',
})

onMounted(async () => {
  loadingDoctors.value = true
  try {
    const [h, d] = await Promise.all([
      // FIX: Both had missing /api/ prefix
      axios.get(`/api/hospitals/${form.value.hospital_id}`),
      axios.get(`/api/hospitals/${form.value.hospital_id}/doctors`),
    ])
    hospital.value = h.data
    // FIX: Response is plain array — not paginated so .data does NOT exist
    const rawDoctors = Array.isArray(d.data) ? d.data : (d.data.data || [])
    doctors.value = rawDoctors.filter(x => x.status === 'active')
    if (form.value.doctor_id) {
      const pre = doctors.value.find(x => x.id === form.value.doctor_id)
      if (pre) selectDoctor(pre)
    }
  } catch (e) {
    console.error('Load error:', e)
  } finally {
    loadingDoctors.value = false
  }
})

function selectDoctor(doc) {
  form.value.doctor_id = doc.id
  selectedDoctor.value = doc
}

async function fetchSlots() {
  if (!form.value.appointment_date || !form.value.doctor_id) return
  loadingSlots.value = true
  form.value.appointment_time = ''
  try {
    const { data } = await axios.get(`/api/doctors/${form.value.doctor_id}/slots`, {
      params: { date: form.value.appointment_date },
    })
    slots.value = data.slots || []
  } catch (e) {
    console.error('Slots error:', e)
    slots.value = []
  } finally {
    loadingSlots.value = false
  }
}

async function bookAppointment() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await axios.post('/api/appointments', form.value)
    bookedRef.value = data.appointment.appointment_ref
    bookedId.value  = data.appointment.id
    step.value = 3
  } catch (e) {
    error.value = e.response?.data?.message || 'Booking failed. Please try again.'
    // Show field errors if present
    if (e.response?.data?.errors) {
      const errs = e.response.data.errors
      error.value = Object.values(errs).flat().join(' ')
    }
  } finally {
    loading.value = false
  }
}

function fmtDate(d) {
  if (!d) return ''
  return new Date(d + 'T00:00').toLocaleDateString('en-KE', {
    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
  })
}
</script>