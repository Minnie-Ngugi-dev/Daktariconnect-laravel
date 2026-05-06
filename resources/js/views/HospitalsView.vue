<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-slate-800 dark:text-white">Find SHA Hospitals</h1>
      <p class="text-slate-500 dark:text-slate-400 mt-1">Search Kenya's SHA-accredited healthcare network</p>
    </div>

    <div class="card mb-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="input-label">Search</label>
          <input v-model="f.search" @input="debouncedFetch" class="input-field" placeholder="Hospital name..." />
        </div>
        <div>
          <label class="input-label">County</label>
          <select v-model="f.county" @change="fetchHospitals()" class="input-field">
            <option value="">All Counties</option>
            <option v-for="c in counties" :key="c">{{ c }}</option>
          </select>
        </div>
        <div>
          <label class="input-label">Specialty</label>
          <select v-model="f.specialty" @change="fetchHospitals()" class="input-field">
            <option value="">All Specialties</option>
            <option v-for="s in specialties" :key="s">{{ s }}</option>
          </select>
        </div>
        <div class="flex items-end">
          <label class="flex items-center gap-3 cursor-pointer w-full py-2.5 px-4 rounded-xl border-2 transition-colors"
            :class="f.sha_only ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/20' : 'border-slate-200 dark:border-slate-600 hover:border-teal-300'">
            <div class="relative flex-shrink-0">
              <input v-model="f.sha_only" @change="fetchHospitals()" type="checkbox" class="sr-only" />
              <div class="w-9 h-5 rounded-full transition-colors" :class="f.sha_only ? 'bg-teal-600' : 'bg-slate-200 dark:bg-slate-600'">
                <div class="w-4 h-4 bg-white rounded-full shadow mt-0.5 transition-transform"
                  :class="f.sha_only ? 'translate-x-4' : 'translate-x-0.5'"></div>
              </div>
            </div>
            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">SHA Active Only</span>
          </label>
        </div>
      </div>
    </div>

    <div class="flex items-center justify-between mb-4">
      <p class="text-sm text-slate-500 dark:text-slate-400">
        <span class="font-semibold text-slate-700 dark:text-white">{{ hospitals.total || 0 }}</span> hospitals found
      </p>
      <div v-if="f.search || f.county || f.specialty || f.sha_only" class="flex gap-2">
        <button @click="clearFilters" class="text-xs text-teal-600 dark:text-teal-400 hover:underline font-medium">Clear filters</button>
      </div>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="relative w-12 h-12">
        <div class="absolute inset-0 rounded-full border-4 border-slate-100 dark:border-slate-700"></div>
        <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
      </div>
    </div>

    <div v-else>
      <div v-if="!hospitals.data?.length" class="empty-state">
        <div class="empty-icon">🏥</div>
        <p class="text-slate-600 dark:text-slate-300 font-medium text-lg">No hospitals found</p>
        <p class="text-slate-400 text-sm mt-1">Try adjusting your filters</p>
        <button @click="clearFilters" class="btn-secondary mt-4 px-5">Clear Filters</button>
      </div>

      <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div v-for="h in hospitals.data" :key="h.id"
          class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden hover:shadow-md hover:border-slate-200 dark:hover:border-slate-600 transition-all">
          <div class="relative h-40 bg-slate-100 dark:bg-slate-700 overflow-hidden cursor-pointer"
            @click="$router.push(`/hospitals/${h.id}`)">
            <img v-if="h.cover_image" :src="h.cover_image" :alt="h.name"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
              @error="(e) => e.target.style.display='none'" />
            <div v-else class="w-full h-full flex items-center justify-center text-5xl">🏥</div>
            <div class="absolute top-3 left-3">
              <span :class="h.sha_status === 'active' ? 'badge-green' : 'badge-red'">
                {{ h.sha_status === 'active' ? '✓ SHA Active' : '✕ SHA ' + h.sha_status }}
              </span>
            </div>
            <div class="absolute top-3 right-3">
              <span class="badge-gray">Level {{ h.level }}</span>
            </div>
          </div>
          <div class="p-4">
            <h3 class="font-bold text-slate-800 dark:text-white text-base mb-1 truncate cursor-pointer hover:text-teal-700 dark:hover:text-teal-400 transition-colors"
              @click="$router.push(`/hospitals/${h.id}`)">{{ h.name }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mb-1">
              <span>📍</span>{{ h.county }}{{ h.sub_county ? ', ' + h.sub_county : '' }}
            </p>
            <p class="text-sm text-teal-600 dark:text-teal-400 font-medium mb-3">{{ h.specialty || 'General' }}</p>
            <div class="flex items-center justify-between text-sm pt-3 border-t border-slate-50 dark:border-slate-700">
              <div class="flex items-center gap-1">
                <span class="text-amber-400">★</span>
                <span class="font-semibold text-slate-600 dark:text-slate-300">{{ h.rating || '0.0' }}</span>
                <span class="text-xs text-slate-400">({{ h.total_ratings || 0 }})</span>
              </div>
              <span class="capitalize text-xs badge-gray">{{ h.type }}</span>
            </div>
            <!-- FIX: Route to /patient/book/:id which is the actual booking page -->
            <router-link
              :to="authStore.isLoggedIn ? `/patient/book/${h.id}` : `/login?redirect=/patient/book/${h.id}`"
              class="btn-primary w-full mt-4 text-sm py-2.5 text-center block">
              📅 Book Appointment →
            </router-link>
          </div>
        </div>
      </div>

      <div v-if="hospitals.last_page > 1" class="flex justify-center mt-10 gap-2 flex-wrap">
        <button v-for="p in hospitals.last_page" :key="p"
          @click="fetchHospitals(p)"
          :class="p === hospitals.current_page ? 'bg-teal-600 text-white shadow-sm' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 hover:border-teal-400'"
          class="w-9 h-9 rounded-xl text-sm font-semibold transition-all">
          {{ p }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import axios from 'axios'

const authStore = useAuthStore()
const hospitals = ref({ data: [], total: 0 })
const loading   = ref(false)
const f = ref({ search: '', county: '', specialty: '', sha_only: false })

const counties = [
  'Baringo','Bomet','Bungoma','Busia','Elgeyo-Marakwet','Embu','Garissa','Homa Bay',
  'Isiolo','Kajiado','Kakamega','Kericho','Kiambu','Kilifi','Kirinyaga','Kisii',
  'Kisumu','Kitui','Kwale','Laikipia','Lamu','Machakos','Makueni','Mandera',
  'Marsabit','Meru','Migori','Mombasa',"Murang'a",'Nairobi','Nakuru','Nandi',
  'Narok','Nyamira','Nyandarua','Nyeri','Samburu','Siaya','Taita-Taveta','Tana River',
  'Tharaka-Nithi','Trans Nzoia','Turkana','Uasin Gishu','Vihiga','Wajir','West Pokot',
]

const specialties = [
  'General','Maternity','Cardiology','Oncology','Orthopaedics','Neurology',
  'Paediatrics','Eye','Dental','Gynaecology','Tropical Medicine',
  "Women's Health",'Tertiary Care','Multi-Specialty','Teaching',
]

let debounceTimer = null
function debouncedFetch() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => fetchHospitals(), 400)
}

function clearFilters() {
  f.value = { search: '', county: '', specialty: '', sha_only: false }
  fetchHospitals()
}

async function fetchHospitals(page = 1) {
  loading.value = true
  try {
    const { data } = await axios.get('/api/hospitals', {
      params: { ...f.value, sha_only: f.value.sha_only ? 1 : 0, page },
    })
    hospitals.value = data
  } catch (e) {
    console.error('Failed to load hospitals:', e)
  } finally {
    loading.value = false
  }
}

onMounted(() => fetchHospitals())
</script>