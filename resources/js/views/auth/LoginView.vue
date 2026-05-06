<template>
  <div class="min-h-screen flex items-center justify-center p-4 transition-colors duration-200"
    :class="theme.dark ? 'bg-slate-900' : 'bg-gradient-to-br from-teal-500 to-blue-600'">

    <!-- Single theme toggle — uses global store -->
    <button @click="theme.toggle()"
      class="fixed top-4 right-4 z-50 w-10 h-10 rounded-xl flex items-center justify-center text-lg shadow-lg transition-all"
      :class="theme.dark ? 'bg-slate-700 text-yellow-400 hover:bg-slate-600' : 'bg-white/20 text-white hover:bg-white/30'">
      {{ theme.dark ? '☀️' : '🌙' }}
    </button>

    <div class="w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex min-h-[520px] animate-slide-up"
      :class="theme.dark ? 'bg-slate-800' : 'bg-white'">

      <!-- Left decorative panel -->
      <div class="hidden md:flex md:w-5/12 relative flex-col justify-between p-10 overflow-hidden"
        style="background: linear-gradient(135deg, #0f766e 0%, #057a55 60%, #046c4e 100%);">
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full opacity-30"
          style="background: radial-gradient(circle, #14b8a6, #0d9488);"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-25"
          style="background: radial-gradient(circle, #0f766e, #5eead4);"></div>

        <div class="relative z-10">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-white font-bold text-lg mb-8 border border-white/30">
            DC
          </div>
          <h1 class="text-3xl font-bold text-white mb-2">WELCOME</h1>
          <p class="text-teal-200 font-medium text-sm mb-4">DaktariConnect Kenya</p>
          <p class="text-teal-300 text-xs leading-relaxed">
            Kenya's SHA-accredited healthcare booking platform. Find hospitals, book appointments, pay via M-Pesa.
          </p>
        </div>

        <div class="relative z-10">
          <p class="text-teal-300 text-xs mb-2">Don't have an account?</p>
          <router-link to="/register"
            class="inline-flex items-center gap-2 text-white font-semibold text-sm bg-white/15 hover:bg-white/25 border border-white/30 px-4 py-2 rounded-xl transition-all">
            Create Account →
          </router-link>
        </div>
      </div>

      <!-- Right form panel -->
      <div class="flex-1 flex flex-col justify-center px-8 py-10 md:px-12">
        <div class="max-w-sm w-full mx-auto">
          <h2 class="text-2xl font-bold mb-1" :class="theme.dark ? 'text-white' : 'text-slate-800'">Sign in</h2>
          <p class="text-sm mb-8" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
            Enter your credentials to access your portal
          </p>

          <form @submit.prevent="handleLogin" class="space-y-5">
            <div>
              <label class="input-label">Email Address</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">👤</span>
                <input v-model="form.email" type="email" required autocomplete="email"
                  placeholder="you@example.com"
                  class="input-field pl-10" />
              </div>
            </div>

            <div>
              <div class="flex justify-between items-center mb-1.5">
                <label class="input-label mb-0">Password</label>
                <router-link to="/forgot-password" class="text-xs text-teal-600 dark:text-teal-400 hover:underline font-medium">
                  Forgot password?
                </router-link>
              </div>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">🔒</span>
                <input v-model="form.password" :type="showPass ? 'text' : 'password'" required
                  placeholder="••••••••"
                  autocomplete="current-password"
                  class="input-field pl-10 pr-16" />
                <button type="button" @click="showPass = !showPass"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold transition-colors text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300">
                  {{ showPass ? 'HIDE' : 'SHOW' }}
                </button>
              </div>
            </div>

            <div v-if="error" class="alert-error text-sm">{{ error }}</div>

            <button type="submit" :disabled="loading"
              class="w-full py-3 rounded-xl text-white font-bold text-sm transition-all shadow-lg disabled:opacity-60"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              <span v-if="loading" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Signing in...
              </span>
              <span v-else>Sign in</span>
            </button>

            <!-- Divider -->
            <div class="flex items-center gap-3">
              <div class="flex-1 h-px" :class="theme.dark ? 'bg-slate-700' : 'bg-slate-200'"></div>
              <span class="text-xs" :class="theme.dark ? 'text-slate-500' : 'text-slate-400'">Quick Demo</span>
              <div class="flex-1 h-px" :class="theme.dark ? 'bg-slate-700' : 'bg-slate-200'"></div>
            </div>

            <!-- Demo buttons -->
            <div class="space-y-2">
              <button type="button" @click="fill('admin@daktariconnect.co.ke','Admin@1234')"
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border text-xs font-medium transition-all"
                :class="theme.dark ? 'border-slate-600 text-slate-300 hover:bg-slate-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                <span>👑</span>
                <span class="flex-1 text-left font-semibold">System Admin</span>
                <span class="opacity-60">admin@daktariconnect.co.ke</span>
              </button>
              <button type="button" @click="fill('admin@knh.co.ke','Admin@1234')"
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border text-xs font-medium transition-all"
                :class="theme.dark ? 'border-slate-600 text-slate-300 hover:bg-slate-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                <span>🏥</span>
                <span class="flex-1 text-left font-semibold">Hospital Admin</span>
                <span class="opacity-60">admin@knh.co.ke</span>
              </button>
              <button type="button" @click="fill('amina.hassan@gmail.com','Admin@1234')"
                class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl border text-xs font-medium transition-all"
                :class="theme.dark ? 'border-slate-600 text-slate-300 hover:bg-slate-700' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                <span>👤</span>
                <span class="flex-1 text-left font-semibold">Patient</span>
                <span class="opacity-60">amina.hassan@gmail.com</span>
              </button>
            </div>

            <p class="text-center text-xs" :class="theme.dark ? 'text-slate-500' : 'text-slate-400'">
              Don't have an account?
              <router-link to="/register" class="text-teal-600 dark:text-teal-400 hover:underline font-semibold ml-1">
                Sign up
              </router-link>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useThemeStore } from '../../stores/theme'

const auth    = useAuthStore()
const theme   = useThemeStore()
const router  = useRouter()
const route   = useRoute()
const loading = ref(false)
const error   = ref('')
const showPass = ref(false)
const form    = ref({ email: '', password: '' })

function fill(email, password) {
  form.value.email    = email
  form.value.password = password
  error.value = ''
}

async function handleLogin() {
  loading.value = true
  error.value   = ''
  try {
    await auth.login(form.value)
    const redirect = route.query.redirect
    if (redirect) return router.push(redirect)
    if (auth.isSystemAdmin)   return router.push('/admin/dashboard')
    if (auth.isHospitalAdmin) return router.push('/hospital/dashboard')
    router.push('/patient/dashboard')
  } catch (e) {
    error.value = e.response?.data?.message || 'Invalid credentials. Please try again.'
  } finally {
    loading.value = false
  }
}
</script>