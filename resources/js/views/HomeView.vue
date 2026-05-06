<template>
  <div>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-br from-teal-600 via-teal-500 to-blue-600 text-white">
      <div class="absolute inset-0 pointer-events-none"
        style="background: radial-gradient(circle at 15% 60%, rgba(255,255,255,0.12) 0%, transparent 50%),
               radial-gradient(circle at 85% 20%, rgba(255,255,255,0.08) 0%, transparent 40%);">
      </div>
      <div class="relative max-w-6xl mx-auto px-4 py-24 lg:py-32">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 bg-white/15 border border-white/25 text-white text-xs font-semibold px-4 py-2 rounded-full mb-6">
            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
            SHA-Accredited Hospital Network · Kenya 🇰🇪
          </div>
          <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
            Healthcare Access<br>
            <span class="text-white/90">for Every Kenyan</span>
          </h1>
          <p class="text-lg text-white/80 mb-8 max-w-xl leading-relaxed">
            Find SHA-accredited hospitals, book appointments online, and pay securely via M-Pesa — all in under 2 minutes.
          </p>
          <div class="flex flex-col sm:flex-row gap-3">
            <!-- FIX: Goes to /hospitals not /patient/book -->
            <router-link to="/hospitals"
              class="inline-flex items-center justify-center gap-2 bg-white text-teal-700 hover:bg-teal-50
              font-bold px-7 py-3.5 rounded-xl transition-all shadow-lg text-base">
              📅 Book Appointment
            </router-link>
            <router-link to="/hospitals"
              class="inline-flex items-center justify-center gap-2 bg-white/15 hover:bg-white/25 border border-white/30
              text-white font-semibold px-7 py-3.5 rounded-xl transition-all text-base">
              🔍 Find Hospitals
            </router-link>
            <router-link to="/register"
              class="inline-flex items-center justify-center gap-2 border border-white/30 hover:bg-white/15
              text-white font-semibold px-7 py-3.5 rounded-xl transition-all text-base">
              Create Free Account
            </router-link>
          </div>
        </div>
      </div>

      <!-- Stats strip -->
      <div class="relative border-t border-white/15 bg-white/10 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 py-6 grid grid-cols-2 md:grid-cols-4 gap-6">
          <div v-for="s in stats" :key="s.label" class="text-center">
            <p class="text-2xl md:text-3xl font-bold text-white">{{ s.value }}</p>
            <p class="text-xs text-white/70 mt-1">{{ s.label }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Appointment Reminder Banner (for logged-in patients) -->
    <div v-if="authStore.isLoggedIn && authStore.isPatient && nextAppt"
      class="bg-amber-50 dark:bg-amber-900/20 border-b border-amber-200 dark:border-amber-700">
      <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
          <span class="text-xl">⏰</span>
          <div>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
              Upcoming: Dr. {{ nextAppt.doctor?.name }} at {{ nextAppt.hospital?.name }}
            </p>
            <p class="text-xs text-amber-600 dark:text-amber-400">
              {{ fmtDate(nextAppt.appointment_date) }} · {{ fmtTime(nextAppt.appointment_time) }} · Ref: {{ nextAppt.appointment_ref }}
            </p>
          </div>
        </div>
        <div class="flex gap-2">
          <router-link :to="`/patient/queue/${nextAppt.id}`"
            class="text-xs bg-amber-500 text-white px-3 py-1.5 rounded-lg font-semibold hover:bg-amber-600">
            Track Queue
          </router-link>
          <router-link to="/patient/appointments"
            class="text-xs border border-amber-300 text-amber-700 dark:text-amber-400 px-3 py-1.5 rounded-lg font-semibold hover:bg-amber-100">
            View All
          </router-link>
        </div>
      </div>
    </div>

    <!-- Health Tips Carousel -->
    <section class="py-8 bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 transition-colors">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-bold text-slate-800 dark:text-white text-sm">💡 Health Tips</h3>
          <div class="flex gap-2">
            <button @click="prevTip" class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">←</button>
            <button @click="nextTip" class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">→</button>
          </div>
        </div>
        <div class="overflow-hidden">
          <div class="flex transition-transform duration-500 ease-in-out"
            :style="`transform: translateX(-${tipIndex * 100}%)`">
            <div v-for="tip in tips" :key="tip.title"
              class="flex-shrink-0 w-full flex items-center gap-4 p-4 bg-teal-50 dark:bg-teal-900/20 rounded-2xl">
              <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
                :class="tip.bg">{{ tip.icon }}</div>
              <div>
                <p class="font-semibold text-slate-800 dark:text-white text-sm">{{ tip.title }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">{{ tip.desc }}</p>
              </div>
            </div>
          </div>
        </div>
        <div class="flex justify-center gap-1.5 mt-3">
          <div v-for="(_, i) in tips" :key="i"
            :class="tipIndex === i ? 'bg-teal-500 w-4' : 'bg-slate-200 dark:bg-slate-700 w-1.5'"
            class="h-1.5 rounded-full transition-all cursor-pointer"
            @click="tipIndex = i" />
        </div>
      </div>
    </section>

    <!-- SHA Check CTA -->
    <section v-if="!authStore.isLoggedIn" class="py-10 bg-slate-50 dark:bg-slate-800 transition-colors">
      <div class="max-w-4xl mx-auto px-4">
        <div class="bg-gradient-to-r from-teal-600 to-blue-600 rounded-3xl p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6">
          <div>
            <h3 class="text-xl font-bold mb-2">🛡️ Check Your SHA Status</h3>
            <p class="text-teal-100 text-sm">26 million+ Kenyans are registered. Are you covered?</p>
          </div>
          <router-link to="/register"
            class="bg-white text-teal-700 font-bold px-6 py-3 rounded-xl hover:bg-teal-50 transition-colors flex-shrink-0 text-sm">
            Check My Coverage →
          </router-link>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section class="py-20 bg-white dark:bg-slate-900 transition-colors">
      <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-14">
          <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-3">How It Works</h2>
          <p class="text-slate-500 dark:text-slate-400 max-w-lg mx-auto">From search to consultation in 4 simple steps</p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
          <div v-for="step in steps" :key="step.num" class="text-center group">
            <div class="w-16 h-16 rounded-2xl bg-teal-50 dark:bg-teal-900/30 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/50 flex items-center justify-center text-3xl mx-auto mb-3 transition-colors">
              {{ step.icon }}
            </div>
            <div class="w-7 h-7 rounded-full bg-teal-600 text-white text-xs font-bold flex items-center justify-center mx-auto mb-3">
              {{ step.num }}
            </div>
            <h3 class="font-bold text-slate-800 dark:text-white mb-2 text-sm">{{ step.title }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">{{ step.desc }}</p>
          </div>
        </div>
        <!-- FIX: CTA goes to /hospitals -->
        <div class="text-center mt-12">
          <router-link to="/hospitals"
            class="inline-flex items-center gap-2 bg-teal-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-teal-700 transition-colors text-base shadow-lg shadow-teal-200 dark:shadow-teal-900/30">
            📅 Book an Appointment Now →
          </router-link>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="py-20 bg-slate-50 dark:bg-slate-800/50 transition-colors">
      <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-14">
          <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-3">Everything You Need</h2>
          <p class="text-slate-500 dark:text-slate-400">Built for Kenya's SHA healthcare ecosystem</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <div v-for="feat in features" :key="feat.title"
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-6 hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-4" :class="feat.bg">
              {{ feat.icon }}
            </div>
            <h3 class="font-bold text-slate-800 dark:text-white mb-2">{{ feat.title }}</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">{{ feat.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-teal-600 text-white">
      <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to access better healthcare?</h2>
        <p class="text-teal-100 mb-8 text-lg">Join thousands of Kenyans already using DaktariConnect.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
          <router-link to="/register"
            class="inline-flex items-center justify-center bg-white text-teal-700 hover:bg-teal-50 font-bold px-8 py-3.5 rounded-xl transition-all">
            Create Free Account
          </router-link>
          <!-- FIX: Goes to /hospitals -->
          <router-link to="/hospitals"
            class="inline-flex items-center justify-center border border-white/30 hover:bg-white/15 text-white font-semibold px-8 py-3.5 rounded-xl transition-all">
            Browse Hospitals →
          </router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import axios from 'axios'

const authStore = useAuthStore()
const nextAppt  = ref(null)
const tipIndex  = ref(0)

// Load next appointment for logged-in patients
onMounted(async () => {
  if (authStore.isPatient) {
    try {
      const { data } = await axios.get('/api/my-appointments', { params: { limit: 1 } })
      const upcoming = (data.data || []).find(a => ['pending','confirmed','checked_in'].includes(a.status))
      nextAppt.value = upcoming || null
    } catch {}
  }

  // Auto-advance tips
  setInterval(() => {
    tipIndex.value = (tipIndex.value + 1) % tips.length
  }, 5000)
})

function nextTip() { tipIndex.value = (tipIndex.value + 1) % tips.length }
function prevTip() { tipIndex.value = (tipIndex.value - 1 + tips.length) % tips.length }

function fmtDate(d) {
  if (!d) return ''
  return new Date(d + 'T00:00').toLocaleDateString('en-KE', { weekday:'short', day:'numeric', month:'short' })
}
function fmtTime(t) {
  if (!t) return ''
  const [h, m] = t.split(':')
  return `${(+h % 12) || 12}:${m} ${+h >= 12 ? 'PM' : 'AM'}`
}

const tips = [
  { icon: '💧', bg: 'bg-blue-100 dark:bg-blue-900/30',   title: 'Stay Hydrated', desc: 'Drink at least 8 glasses of water daily to maintain optimal body function and energy levels.' },
  { icon: '🏃', bg: 'bg-green-100 dark:bg-green-900/30', title: 'Exercise Regularly', desc: '30 minutes of moderate activity 5 days a week significantly reduces risk of chronic disease.' },
  { icon: '🥗', bg: 'bg-teal-100 dark:bg-teal-900/30',   title: 'Eat a Balanced Diet', desc: 'Include fruits, vegetables, whole grains, and lean proteins in every meal for better health.' },
  { icon: '😴', bg: 'bg-purple-100 dark:bg-purple-900/30',title: 'Get Enough Sleep', desc: 'Adults need 7-9 hours of quality sleep per night to support immune function and mental health.' },
  { icon: '🩺', bg: 'bg-red-100 dark:bg-red-900/30',     title: 'Regular Checkups', desc: 'Don\'t wait until you\'re sick. Annual health screenings catch conditions early when they\'re most treatable.' },
  { icon: '🧴', bg: 'bg-amber-100 dark:bg-amber-900/30', title: 'Wash Your Hands', desc: 'Regular handwashing prevents up to 80% of infectious diseases. Wash for at least 20 seconds.' },
]

const stats = [
  { value: '26M+',  label: 'SHA Registered Kenyans' },
  { value: '9,365', label: 'SHA-Accredited Hospitals' },
  { value: '47',    label: 'Counties Covered' },
  { value: '< 2m',  label: 'Time to Book' },
]

const steps = [
  { num:1, icon:'🔍', title:'Find Hospital',  desc:'Search SHA-active hospitals near you by location or specialty' },
  { num:2, icon:'📅', title:'Book Online',    desc:'Select a doctor, pick your date and available time slot' },
  { num:3, icon:'📱', title:'Pay via M-Pesa', desc:'Secure STK Push payment — just enter your Safaricom PIN' },
  { num:4, icon:'✅', title:'Visit Doctor',   desc:'Track your queue live and get notified when it\'s your turn' },
]

const features = [
  { icon:'🏥', bg:'bg-teal-50 dark:bg-teal-900/30',    title:'SHA Hospital Network',   desc:'Real-time SHA accreditation status. Never travel to a suspended facility again.' },
  { icon:'💳', bg:'bg-green-50 dark:bg-green-900/30',  title:'M-Pesa STK Push',        desc:'Pay directly from Safaricom. Confirmed instantly. No bank account needed.' },
  { icon:'📋', bg:'bg-blue-50 dark:bg-blue-900/30',    title:'SHA Claims Engine',       desc:'Guided ICD-10 claim creation, full status tracking, and dispute filing.' },
  { icon:'⚡', bg:'bg-amber-50 dark:bg-amber-900/30',  title:'Live Queue Tracking',     desc:'Real-time queue position. Get notified the moment your number is called.' },
  { icon:'📧', bg:'bg-purple-50 dark:bg-purple-900/30',title:'SMS & Email Alerts',      desc:'Automatic confirmations for bookings, payments, claim updates via M-Pesa & email.' },
  { icon:'🛡️', bg:'bg-red-50 dark:bg-red-900/30',      title:'SHA Coverage Checker',    desc:'Instantly verify your SHA status and see what services you\'re covered for.' },
]
</script>