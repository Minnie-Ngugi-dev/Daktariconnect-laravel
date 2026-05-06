<template>
  <div>
    <div v-if="hospital" class="max-w-5xl mx-auto px-4 py-10">
      <div class="relative h-56 md:h-72 rounded-2xl overflow-hidden bg-slate-100 mb-6 shadow-sm">
        <img v-if="hospital.cover_image" :src="hospital.cover_image" :alt="hospital.name"
          class="w-full h-full object-cover" @error="(e) => e.target.style.display='none'" />
        <div v-else class="w-full h-full flex items-center justify-center text-7xl bg-gradient-to-br from-teal-50 to-slate-100">🏥</div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-6">
          <div class="flex items-end justify-between">
            <div>
              <h1 class="text-xl md:text-2xl font-bold text-white leading-tight">{{ hospital.name }}</h1>
              <p class="text-white/80 text-sm">📍 {{ hospital.address }}, {{ hospital.county }}</p>
            </div>
            <div class="text-right">
              <p class="text-2xl font-bold text-amber-400">★ {{ hospital.rating || '0.0' }}</p>
              <p class="text-white/60 text-xs">{{ hospital.total_ratings || 0 }} ratings</p>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-6">
        <div class="flex flex-wrap items-center gap-2 mb-3">
          <span :class="hospital.sha_status === 'active' ? 'badge-green' : 'badge-red'">
            {{ hospital.sha_status === 'active' ? '✓ SHA Active' : '✕ SHA ' + hospital.sha_status }}
          </span>
          <span class="badge-gray capitalize">{{ hospital.type }}</span>
          <span class="badge-gray">Level {{ hospital.level }}</span>
          <span v-if="hospital.sha_code" class="badge-blue font-mono">{{ hospital.sha_code }}</span>
        </div>
        <p class="text-teal-600 font-medium text-sm mb-2">🏥 {{ hospital.specialty }}</p>
        <p v-if="hospital.description" class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">{{ hospital.description }}</p>
        <div class="flex flex-wrap gap-2 mt-4">
          <span v-for="s in (hospital.services || [])" :key="s"
            class="text-xs bg-teal-50 text-teal-700 border border-teal-200 px-3 py-1 rounded-full font-medium">{{ s }}</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4 pt-4 border-t border-slate-50 dark:border-slate-700 text-sm">
          <div v-if="hospital.phone"><span class="text-slate-400">📞 </span><span class="text-slate-700 dark:text-slate-300">{{ hospital.phone }}</span></div>
          <div v-if="hospital.email"><span class="text-slate-400">✉️ </span><span class="text-slate-700 dark:text-slate-300">{{ hospital.email }}</span></div>
          <div v-if="hospital.county"><span class="text-slate-400">🗺 </span><span class="text-slate-700 dark:text-slate-300">{{ hospital.county }}</span></div>
        </div>
      </div>

      <h2 class="text-xl font-bold text-slate-800 dark:text-white mb-4">Available Doctors</h2>

      <div v-if="loadingDoctors" class="flex items-center justify-center py-12">
        <div class="relative w-10 h-10">
          <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
          <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
        </div>
      </div>

      <div v-else-if="!doctors.length" class="card text-center py-10">
        <div class="text-5xl mb-3">👨‍⚕️</div>
        <p class="text-slate-400 dark:text-slate-500">No doctors listed at this hospital yet.</p>
      </div>

      <div v-else class="grid md:grid-cols-2 gap-4">
        <div v-for="doc in doctors" :key="doc.id" class="card hover:shadow-md transition-shadow">
          <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-xl font-bold text-blue-600 dark:text-blue-400 flex-shrink-0">
                {{ doc.name.charAt(0) }}
              </div>
              <div>
                <p class="font-bold text-slate-800 dark:text-white">{{ doc.name }}</p>
                <p class="text-teal-600 dark:text-teal-400 text-sm font-medium">{{ doc.specialty }}</p>
                <p v-if="doc.qualification" class="text-slate-400 text-xs mt-0.5">{{ doc.qualification }}</p>
              </div>
            </div>
            <span :class="doc.status === 'active' ? 'badge-green' : 'badge-yellow'">{{ doc.status }}</span>
          </div>
          <div class="text-xs text-slate-500 dark:text-slate-400 space-y-1 mb-4">
            <p>⏰ {{ doc.schedule_start?.slice(0,5) }} – {{ doc.schedule_end?.slice(0,5) }} · {{ doc.slot_duration_minutes }}min slots</p>
            <div v-if="doc.schedule_days?.length" class="flex flex-wrap gap-1 mt-1">
              <span v-for="day in doc.schedule_days" :key="day"
                class="bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 px-2 py-0.5 rounded-md">{{ day.slice(0,3) }}</span>
            </div>
            <p v-if="doc.consultation_fee > 0" class="font-semibold text-slate-700 dark:text-slate-200">💰 KES {{ doc.consultation_fee }}</p>
          </div>
          <router-link v-if="authStore.isPatient"
            :to="`/patient/book/${hospital.id}?doctor=${doc.id}`"
            class="btn-primary w-full text-sm py-2.5 text-center block">
            Book with Dr. {{ doc.name.split(' ').pop() }} →
          </router-link>
          <router-link v-else-if="!authStore.isLoggedIn" to="/register"
            class="btn-secondary w-full text-sm py-2.5 text-center block">Register to Book</router-link>
          <div v-else class="text-center text-xs text-slate-400 py-2">Login as a patient to book</div>
        </div>
      </div>
    </div>

    <div v-else-if="loadError" class="max-w-xl mx-auto px-4 py-20 text-center">
      <div class="text-5xl mb-4">😔</div>
      <p class="text-slate-600 dark:text-slate-300 font-semibold">Hospital not found.</p>
      <router-link to="/hospitals" class="btn-primary mt-4 inline-flex">← Back to Hospitals</router-link>
    </div>

    <PageLoader v-else text="Loading hospital..." />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import axios from 'axios'
import PageLoader from '../components/shared/PageLoader.vue'

const route        = useRoute()
const authStore    = useAuthStore()
const hospital     = ref(null)
// FIX: Fetch doctors separately from the dedicated endpoint (not embedded in hospital)
const doctors      = ref([])
const loadingDoctors = ref(false)
const loadError    = ref(false)

onMounted(async () => {
  try {
    // FIX: Added /api/ prefix — was '/hospitals/${id}' which hits web route and returns HTML
    const { data } = await axios.get(`/api/hospitals/${route.params.id}`)
    hospital.value  = data

    // Load doctors separately
    loadingDoctors.value = true
    const dRes = await axios.get(`/api/hospitals/${route.params.id}/doctors`)
    // FIX: Response is plain array, not paginated — handle both
    doctors.value = Array.isArray(dRes.data) ? dRes.data : (dRes.data.data || [])
  } catch (e) {
    console.error('Hospital load error:', e)
    loadError.value = true
  } finally {
    loadingDoctors.value = false
  }
})
</script>