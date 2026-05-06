<template>
  <div class="max-w-lg mx-auto space-y-5">
    <div class="page-header">
      <div>
        <h2 class="page-title">Live Queue</h2>
        <p class="page-subtitle">Your real-time position at the hospital</p>
      </div>
      <button @click="load" class="btn-secondary text-sm px-4 py-2">↻ Refresh</button>
    </div>

    <PageLoader v-if="loading" text="Checking your queue..." />

    <div v-else-if="appt" class="space-y-4">

      <!-- Hospital + Doctor card -->
      <div class="card">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">🏥</div>
          <div>
            <p class="font-bold text-slate-800 dark:text-white">{{ appt.hospital?.name }}</p>
            <p class="text-sm text-teal-600 dark:text-teal-400">Dr. {{ appt.doctor?.name }} · {{ appt.doctor?.specialty }}</p>
            <p class="text-xs text-slate-400 mt-0.5">📅 {{ fmtDate(appt.appointment_date) }} · ⏰ {{ fmtTime(appt.appointment_time) }}</p>
          </div>
        </div>
      </div>

      <!-- Queue position -->
      <div class="card text-center py-8"
        :class="appt.status === 'checked_in' ? 'border-2 border-purple-300 dark:border-purple-700' : ''">
        <div v-if="appt.status === 'checked_in'">
          <p class="text-sm font-semibold text-purple-600 dark:text-purple-400 mb-3">✅ Checked In</p>
          <div class="relative w-32 h-32 mx-auto mb-4">
            <!-- Animated ring -->
            <svg class="w-32 h-32 -rotate-90 absolute inset-0" viewBox="0 0 120 120">
              <circle cx="60" cy="60" r="52" fill="none" stroke="currentColor"
                class="text-slate-100 dark:text-slate-700" stroke-width="10" />
              <circle cx="60" cy="60" r="52" fill="none" stroke="currentColor"
                class="text-purple-500" stroke-width="10"
                stroke-dasharray="326" :stroke-dashoffset="326 * (1 - queueProgress)"
                style="transition: stroke-dashoffset 1s ease" />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
              <span class="text-5xl font-black text-slate-800 dark:text-white">#{{ appt.queue_position }}</span>
              <span class="text-xs text-slate-400">in queue</span>
            </div>
          </div>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            <template v-if="appt.queue_position === 1">
              🎉 <strong class="text-green-600 dark:text-green-400">You're next!</strong> Please proceed to the consultation room.
            </template>
            <template v-else>
              Approximately <strong class="text-slate-700 dark:text-slate-200">{{ appt.queue_position - 1 }}</strong> patient(s) ahead of you
            </template>
          </p>
          <p class="text-xs text-slate-400 mt-2">
            Est. wait: ~{{ estimatedWait }} min
          </p>
        </div>

        <div v-else-if="appt.status === 'confirmed'">
          <div class="text-5xl mb-4">📋</div>
          <p class="font-bold text-slate-800 dark:text-white text-lg mb-1">Appointment Confirmed</p>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            Arrive at the hospital and check in at the reception desk.
            Your queue number will be assigned upon check-in.
          </p>
        </div>

        <div v-else-if="appt.status === 'completed'">
          <div class="text-5xl mb-4">✅</div>
          <p class="font-bold text-green-700 dark:text-green-400 text-lg mb-1">Visit Completed</p>
          <p class="text-sm text-slate-400">Your appointment has been marked complete.</p>
          <router-link to="/patient/appointments" class="btn-primary mt-4 px-6 inline-flex">Back to Appointments</router-link>
        </div>

        <div v-else>
          <div class="text-5xl mb-4">⏳</div>
          <p class="font-bold text-slate-800 dark:text-white mb-1 capitalize">{{ appt.status.replace('_',' ') }}</p>
          <p class="text-sm text-slate-400">Waiting for hospital confirmation.</p>
        </div>
      </div>

      <!-- Status timeline -->
      <div class="card">
        <h3 class="font-bold text-slate-700 dark:text-slate-200 text-sm mb-4">Appointment Status</h3>
        <div class="space-y-3">
          <TimelineStep icon="📅" label="Booked"     :done="true"    :active="appt.status === 'pending'" />
          <TimelineStep icon="✅" label="Confirmed"  :done="['confirmed','checked_in','completed'].includes(appt.status)" :active="appt.status === 'confirmed'" />
          <TimelineStep icon="🏥" label="Checked In" :done="['checked_in','completed'].includes(appt.status)" :active="appt.status === 'checked_in'" />
          <TimelineStep icon="🩺" label="Completed"  :done="appt.status === 'completed'" :active="false" />
        </div>
      </div>

      <!-- Auto refresh notice -->
      <div class="text-center text-xs text-slate-400 dark:text-slate-500">
        <div class="flex items-center justify-center gap-1.5 mb-1">
          <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
          Auto-refreshing every 30 seconds
        </div>
        Last updated: {{ lastUpdated }}
      </div>
    </div>

    <div v-else class="card text-center py-10">
      <div class="text-4xl mb-3">❌</div>
      <p class="text-slate-500 dark:text-slate-400">Appointment not found.</p>
      <router-link to="/patient/appointments" class="btn-secondary mt-4 px-5">Back</router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, defineComponent, h } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const route   = useRoute()
const appt    = ref(null)
const loading = ref(true)
const lastUpdated = ref('')
let refreshInterval = null

const queueProgress = computed(() => {
  if (!appt.value?.queue_position) return 0
  const pos = appt.value.queue_position
  if (pos <= 1) return 1
  return Math.max(0, 1 - (pos - 1) / 10)
})

const estimatedWait = computed(() => {
  if (!appt.value?.queue_position) return 0
  return Math.max(0, (appt.value.queue_position - 1) * 20)
})

// Inline timeline step component
const TimelineStep = defineComponent({
  props: ['icon','label','done','active'],
  setup(p) {
    return () => h('div', { class: 'flex items-center gap-3' }, [
      h('div', {
        class: [
          'w-8 h-8 rounded-full flex items-center justify-center text-sm flex-shrink-0 transition-all',
          p.done  ? 'bg-teal-500 text-white' :
          p.active ? 'bg-blue-100 dark:bg-blue-900/40 ring-2 ring-blue-400' :
                     'bg-slate-100 dark:bg-slate-700',
        ].join(' ')
      }, p.done ? '✓' : p.icon),
      h('span', {
        class: [
          'text-sm font-medium transition-colors',
          p.done ? 'text-teal-700 dark:text-teal-400' :
          p.active ? 'text-blue-700 dark:text-blue-400 font-bold' :
                     'text-slate-400 dark:text-slate-500',
        ].join(' ')
      }, p.label),
    ])
  },
})

async function load() {
  try {
    const { data } = await axios.get(`/api/appointments/${route.params.id}`)
    appt.value = data
    lastUpdated.value = new Date().toLocaleTimeString('en-KE')
  } catch (e) {
    console.error('Queue load error:', e)
  } finally {
    loading.value = false
  }
}

function fmtDate(d) {
  if (!d) return ''
  return new Date(d + 'T00:00').toLocaleDateString('en-KE', { weekday:'short', day:'numeric', month:'short' })
}

function fmtTime(t) {
  if (!t) return ''
  const [h, m] = t.split(':')
  return `${(+h % 12) || 12}:${m} ${+h >= 12 ? 'PM' : 'AM'}`
}

onMounted(() => {
  load()
  refreshInterval = setInterval(load, 30_000)
})

onUnmounted(() => clearInterval(refreshInterval))
</script>