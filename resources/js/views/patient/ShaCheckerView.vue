<template>
  <div class="max-w-lg mx-auto space-y-5">
    <div class="page-header">
      <div>
        <h2 class="page-title">SHA Coverage Checker</h2>
        <p class="page-subtitle">Check your Social Health Authority status</p>
      </div>
    </div>

    <div class="card">
      <div class="flex items-center gap-4 mb-6">
        <div class="w-14 h-14 bg-teal-100 dark:bg-teal-900/30 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">🛡️</div>
        <div>
          <h3 class="font-bold text-slate-800 dark:text-white">SHA Status Check</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400">Verify your SHA registration and coverage</p>
        </div>
      </div>

      <div class="space-y-4">
        <div>
          <label class="input-label">National ID Number</label>
          <input v-model="nationalId" type="text" class="input-field text-lg font-semibold tracking-wider"
            placeholder="e.g. 12345678" maxlength="8" />
          <p class="text-xs text-slate-400 mt-1.5">Enter your 8-digit Kenyan National ID</p>
        </div>

        <div>
          <label class="input-label">Your Phone Number</label>
          <input v-model="phone" type="tel" class="input-field"
            placeholder="e.g. 0712 345 678" />
        </div>

        <button @click="checkSHA" :disabled="!nationalId || !phone || loading"
          class="btn-primary w-full py-3">
          <span v-if="loading" class="flex items-center justify-center gap-2">
            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
            Checking...
          </span>
          <span v-else>🔍 Check SHA Status</span>
        </button>
      </div>

      <!-- Result -->
      <div v-if="result" class="mt-6">
        <div :class="result.active
            ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-700'
            : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-700'"
          class="border rounded-2xl p-5">
          <div class="flex items-center gap-3 mb-4">
            <div :class="result.active ? 'text-4xl' : 'text-4xl'">
              {{ result.active ? '✅' : '❌' }}
            </div>
            <div>
              <p class="font-bold text-lg"
                :class="result.active ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400'">
                {{ result.active ? 'SHA Active' : 'SHA Not Active' }}
              </p>
              <p class="text-sm text-slate-500 dark:text-slate-400">ID: {{ nationalId }}</p>
            </div>
          </div>

          <div v-if="result.active" class="space-y-2 text-sm">
            <div class="flex justify-between py-1.5 border-b border-green-100 dark:border-green-800">
              <span class="text-slate-500 dark:text-slate-400">Coverage Status</span>
              <span class="font-semibold text-green-700 dark:text-green-400">Active ✓</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-green-100 dark:border-green-800">
              <span class="text-slate-500 dark:text-slate-400">Outpatient</span>
              <span class="font-semibold text-green-700 dark:text-green-400">Covered ✓</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-green-100 dark:border-green-800">
              <span class="text-slate-500 dark:text-slate-400">Inpatient</span>
              <span class="font-semibold text-green-700 dark:text-green-400">Covered ✓</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-green-100 dark:border-green-800">
              <span class="text-slate-500 dark:text-slate-400">Maternity</span>
              <span class="font-semibold text-green-700 dark:text-green-400">Covered ✓</span>
            </div>
            <div class="flex justify-between py-1.5">
              <span class="text-slate-500 dark:text-slate-400">Emergency</span>
              <span class="font-semibold text-green-700 dark:text-green-400">Covered ✓</span>
            </div>
          </div>

          <div v-else class="text-sm text-red-700 dark:text-red-400">
            <p class="mb-3">Your SHA status is not active. You can activate it by:</p>
            <ul class="space-y-1.5 ml-4 list-disc">
              <li>Visiting the nearest <strong>Huduma Centre</strong></li>
              <li>Contacting your <strong>employer's HR department</strong></li>
              <li>Calling SHA helpline: <strong>0800 720 601</strong> (toll-free)</li>
              <li>Visiting <a href="https://sha.go.ke" target="_blank" class="underline font-semibold">sha.go.ke</a></li>
            </ul>
          </div>
        </div>

        <div v-if="result.active" class="mt-4">
          <router-link to="/hospitals?sha_only=1" class="btn-primary w-full text-center block">
            🏥 Find SHA Hospitals Near You →
          </router-link>
        </div>
      </div>
    </div>

    <!-- What SHA covers -->
    <div class="card">
      <h3 class="font-bold text-slate-700 dark:text-slate-200 text-sm mb-4">🛡️ What SHA Covers</h3>
      <div class="grid grid-cols-2 gap-3">
        <div v-for="item in shaCovers" :key="item.label"
          class="flex items-center gap-2 p-3 bg-teal-50 dark:bg-teal-900/10 rounded-xl">
          <span class="text-lg">{{ item.icon }}</span>
          <div>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ item.label }}</p>
            <p class="text-xs text-slate-400">{{ item.sub }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../../stores/auth'
import axios from 'axios'

const auth       = useAuthStore()
const nationalId = ref(auth.user?.national_id || '')
const phone      = ref(auth.user?.phone || '')
const loading    = ref(false)
const result     = ref(null)

const shaCovers = [
  { icon: '🏥', label: 'Outpatient',  sub: 'Consultations & drugs' },
  { icon: '🛏️', label: 'Inpatient',   sub: 'Admission & surgery' },
  { icon: '👶', label: 'Maternity',   sub: 'Antenatal & delivery' },
  { icon: '🚑', label: 'Emergency',   sub: '24/7 emergency care' },
  { icon: '🔬', label: 'Diagnostics', sub: 'Labs & imaging' },
  { icon: '💊', label: 'Medicines',   sub: 'Essential drug list' },
]

async function checkSHA() {
  loading.value = true
  result.value  = null
  try {
    // Simulate SHA check (in production, call actual SHA API)
    await new Promise(r => setTimeout(r, 1200))

    // For demo: IDs ending in even number = active
    const lastDigit = parseInt(nationalId.value.slice(-1))
    result.value = { active: lastDigit % 2 === 0 }

    // Try to save national ID to profile
    if (nationalId.value && auth.user) {
      try {
        const fd = new FormData()
        fd.append('national_id', nationalId.value)
        const { data } = await axios.post('/api/profile', fd)
        auth.user = data.user
        localStorage.setItem('dc_user', JSON.stringify(data.user))
      } catch {}
    }
  } finally {
    loading.value = false
  }
}
</script>