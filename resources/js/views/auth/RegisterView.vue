<template>
  <div class="min-h-screen flex items-center justify-center p-4 py-10 transition-colors duration-200"
    :class="theme.dark ? 'bg-slate-900' : 'bg-gradient-to-br from-teal-500 to-blue-600'">

    <button @click="theme.toggle()"
      class="fixed top-4 right-4 z-50 w-10 h-10 rounded-xl flex items-center justify-center text-lg shadow-lg transition-all"
      :class="theme.dark ? 'bg-slate-700 text-yellow-400 hover:bg-slate-600' : 'bg-white/20 text-white hover:bg-white/30'">
      {{ theme.dark ? '☀️' : '🌙' }}
    </button>

    <div class="w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex min-h-[600px] animate-slide-up"
      :class="theme.dark ? 'bg-slate-800' : 'bg-white'">

      <!-- Left panel -->
      <div class="hidden md:flex md:w-5/12 relative flex-col justify-between p-10 overflow-hidden"
        style="background: linear-gradient(135deg, #0f766e 0%, #057a55 60%, #046c4e 100%);">
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full opacity-30"
          style="background: radial-gradient(circle, #14b8a6, #0d9488);"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-25"
          style="background: radial-gradient(circle, #0f766e, #5eead4);"></div>
        <div class="relative z-10">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-white font-bold text-lg mb-8 border border-white/30">DC</div>
          <h1 class="text-3xl font-bold text-white mb-2">JOIN US</h1>
          <p class="text-teal-200 font-medium text-sm mb-4">DaktariConnect Kenya</p>
          <p class="text-teal-300 text-xs leading-relaxed">
            Create your free account to access SHA hospitals, book appointments, and manage your health online.
          </p>
        </div>
        <div class="relative z-10">
          <p class="text-teal-300 text-xs mb-2">Already have an account?</p>
          <router-link to="/login"
            class="inline-flex items-center gap-2 text-white font-semibold text-sm bg-white/15 hover:bg-white/25 border border-white/30 px-4 py-2 rounded-xl transition-all">
            Sign In →
          </router-link>
        </div>
      </div>

      <!-- Right form -->
      <div class="flex-1 flex flex-col justify-center px-8 py-10 md:px-12 overflow-y-auto">
        <div class="max-w-sm w-full mx-auto">
          <h2 class="text-2xl font-bold mb-1" :class="theme.dark ? 'text-white' : 'text-slate-800'">
            Create Account
          </h2>
          <p class="text-sm mb-6" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
            Fill in the details below to get started
          </p>

          <!-- Role picker -->
          <div class="grid grid-cols-2 gap-2 mb-6">
            <button type="button" @click="form.role = 'patient'"
              class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 transition-all text-sm font-semibold"
              :class="form.role === 'patient'
                ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300'
                : theme.dark
                  ? 'border-slate-600 text-slate-400 hover:border-slate-500'
                  : 'border-slate-200 text-slate-400 hover:border-slate-300'">
              <span class="text-xl">👤</span>Patient
            </button>
            <button type="button" @click="form.role = 'hospital_admin'"
              class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 transition-all text-sm font-semibold"
              :class="form.role === 'hospital_admin'
                ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300'
                : theme.dark
                  ? 'border-slate-600 text-slate-400 hover:border-slate-500'
                  : 'border-slate-200 text-slate-400 hover:border-slate-300'">
              <span class="text-xl">🏥</span>Hospital Admin
            </button>
          </div>

          <form @submit.prevent="handleRegister" class="space-y-4">
            <!-- Name -->
            <div>
              <label class="input-label">Full Name</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">👤</span>
                <input v-model="form.name" type="text" required placeholder="Amina Hassan" class="input-field pl-10" />
              </div>
              <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name }}</p>
            </div>

            <!-- Email -->
            <div>
              <label class="input-label">Email Address</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">✉️</span>
                <input v-model="form.email" type="email" required placeholder="you@example.com" autocomplete="email" class="input-field pl-10" />
              </div>
              <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>
            </div>

            <!-- Phone -->
            <div>
              <label class="input-label">Phone Number</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">📱</span>
                <input v-model="form.phone" type="tel" placeholder="0712 345 678" class="input-field pl-10" />
              </div>
            </div>

            <!-- Hospital name -->
            <div v-if="form.role === 'hospital_admin'">
              <label class="input-label">Hospital Name</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">🏥</span>
                <input v-model="form.hospital_name" type="text" placeholder="Your Hospital Name" class="input-field pl-10" />
              </div>
            </div>

            <!-- Password -->
            <div>
              <label class="input-label">Password</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">🔒</span>
                <input v-model="form.password" :type="showPass ? 'text' : 'password'" required
                  placeholder="Min 8 characters" autocomplete="new-password" class="input-field pl-10 pr-16" />
                <button type="button" @click="showPass = !showPass"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 transition-colors">
                  {{ showPass ? 'HIDE' : 'SHOW' }}
                </button>
              </div>
              <!-- Strength bar -->
              <div class="flex gap-1 mt-2" v-if="form.password">
                <div v-for="i in 4" :key="i" class="h-1 flex-1 rounded-full transition-all"
                  :class="i <= strength ? strengthColor : 'bg-slate-200 dark:bg-slate-700'"></div>
              </div>
              <p v-if="form.password" class="text-xs mt-1" :class="strengthTextColor">{{ strengthLabel }}</p>
              <p v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password }}</p>
            </div>

            <!-- Confirm password -->
            <div>
              <label class="input-label">Confirm Password</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">🔒</span>
                <input v-model="form.password_confirmation" :type="showConfirm ? 'text' : 'password'" required
                  placeholder="Repeat password" autocomplete="new-password"
                  class="input-field pl-10 pr-16"
                  :class="form.password_confirmation && form.password !== form.password_confirmation ? 'border-red-400' : ''" />
                <button type="button" @click="showConfirm = !showConfirm"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-teal-600 dark:text-teal-400 transition-colors">
                  {{ showConfirm ? 'HIDE' : 'SHOW' }}
                </button>
              </div>
              <p v-if="form.password_confirmation && form.password !== form.password_confirmation"
                class="text-red-500 text-xs mt-1">Passwords do not match</p>
            </div>

            <!-- Photo upload -->
            <div>
              <label class="input-label">
                Profile Photo
                <span class="text-slate-300 dark:text-slate-600 font-normal normal-case">(optional)</span>
              </label>
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl overflow-hidden flex-shrink-0 border-2 flex items-center justify-center"
                  :class="theme.dark ? 'border-slate-600 bg-slate-700' : 'border-slate-200 bg-slate-100'">
                  <img v-if="previewUrl" :src="previewUrl" class="w-full h-full object-cover" alt="preview" />
                  <span v-else class="text-xl">{{ form.name?.charAt(0)?.toUpperCase() || '👤' }}</span>
                </div>
                <div class="flex-1">
                  <label class="cursor-pointer block">
                    <div class="w-full py-2.5 px-4 rounded-xl border-2 border-dashed text-xs font-medium text-center transition-all"
                      :class="theme.dark
                        ? 'border-slate-600 text-slate-400 hover:border-teal-500 hover:text-teal-400'
                        : 'border-slate-200 text-slate-400 hover:border-teal-400 hover:text-teal-600'">
                      📷 Click to upload photo
                    </div>
                    <input type="file" accept="image/*" class="hidden" @change="handlePhoto" />
                  </label>
                  <p class="text-xs mt-1" :class="theme.dark ? 'text-slate-600' : 'text-slate-400'">JPG, PNG up to 2MB</p>
                </div>
                <button v-if="previewUrl" type="button" @click="clearPhoto"
                  class="text-xs text-red-400 hover:text-red-600 font-medium">Remove</button>
              </div>
            </div>

            <div v-if="error" class="alert-error">{{ error }}</div>

            <button type="submit"
              :disabled="loading || (!!form.password_confirmation && form.password !== form.password_confirmation)"
              class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-lg disabled:opacity-60"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              <span v-if="loading" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Creating account...
              </span>
              <span v-else>Create Account</span>
            </button>

            <p class="text-center text-xs" :class="theme.dark ? 'text-slate-500' : 'text-slate-400'">
              Already have an account?
              <router-link to="/login" class="text-teal-600 dark:text-teal-400 hover:underline font-semibold ml-1">
                Sign in
              </router-link>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useThemeStore } from '../../stores/theme'

const auth    = useAuthStore()
const theme   = useThemeStore()
const router  = useRouter()
const loading = ref(false)
const error   = ref('')
const errors  = ref({})
const showPass    = ref(false)
const showConfirm = ref(false)
const previewUrl  = ref('')
const photoFile   = ref(null)

const form = ref({
  name: '', email: '', phone: '', role: 'patient',
  password: '', password_confirmation: '', hospital_name: '',
})

const strength = computed(() => {
  const p = form.value.password
  if (!p) return 0
  let s = 0
  if (p.length >= 8)         s++
  if (/[A-Z]/.test(p))       s++
  if (/[0-9]/.test(p))       s++
  if (/[^A-Za-z0-9]/.test(p))s++
  return s
})
const strengthColor = computed(() =>
  ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-500'][strength.value - 1] || 'bg-red-400'
)
const strengthTextColor = computed(() =>
  ['text-red-500','text-orange-500','text-yellow-500','text-green-600'][strength.value - 1] || 'text-red-500'
)
const strengthLabel = computed(() =>
  ['Weak','Fair','Good','Strong'][strength.value - 1] || 'Too short'
)

function handlePhoto(e) {
  const file = e.target.files[0]; if (!file) return
  if (file.size > 2*1024*1024) { error.value = 'Image too large. Max 2MB.'; return }
  photoFile.value = file
  const reader = new FileReader()
  reader.onload = ev => previewUrl.value = ev.target.result
  reader.readAsDataURL(file)
}

function clearPhoto() { previewUrl.value = ''; photoFile.value = null }

async function handleRegister() {
  loading.value = true; error.value = ''; errors.value = {}
  if (form.value.password !== form.value.password_confirmation) {
    error.value = 'Passwords do not match.'; loading.value = false; return
  }
  try {
    await auth.register(form.value)
    if (auth.isHospitalAdmin) return router.push('/hospital/dashboard')
    router.push('/patient/dashboard')
  } catch (e) {
    const errs = e.response?.data?.errors
    if (errs) {
      errors.value = Object.fromEntries(Object.entries(errs).map(([k,v]) => [k, Array.isArray(v) ? v[0] : v]))
      error.value = 'Please fix the errors above.'
    } else {
      error.value = e.response?.data?.message || 'Registration failed.'
    }
  } finally { loading.value = false }
}
</script>