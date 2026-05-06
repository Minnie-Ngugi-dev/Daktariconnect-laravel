<template>
  <div class="min-h-screen flex items-center justify-center p-4 transition-colors duration-200"
    :class="theme.dark ? 'bg-slate-900' : 'bg-gradient-to-br from-teal-500 to-blue-600'">

    <button @click="theme.toggle()"
      class="fixed top-4 right-4 z-50 w-10 h-10 rounded-xl flex items-center justify-center text-lg shadow-lg transition-all"
      :class="theme.dark ? 'bg-slate-700 text-yellow-400 hover:bg-slate-600' : 'bg-white/20 text-white hover:bg-white/30'">
      {{ theme.dark ? '☀️' : '🌙' }}
    </button>

    <div class="w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex min-h-[480px] animate-slide-up"
      :class="theme.dark ? 'bg-slate-800' : 'bg-white'">

      <div class="hidden md:flex md:w-5/12 relative flex-col justify-between p-10 overflow-hidden"
        style="background: linear-gradient(135deg, #0f766e 0%, #057a55 60%, #046c4e 100%);">
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full opacity-30"
          style="background: radial-gradient(circle, #14b8a6, #0d9488);"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-25"
          style="background: radial-gradient(circle, #0f766e, #5eead4);"></div>
        <div class="relative z-10">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-white font-bold text-lg mb-8 border border-white/30">DC</div>
          <h1 class="text-3xl font-bold text-white mb-2">NEW PASSWORD</h1>
          <p class="text-teal-200 font-medium text-sm mb-4">Set your new password</p>
          <p class="text-teal-300 text-xs leading-relaxed">
            Choose a strong password with at least 8 characters, including numbers and symbols.
          </p>
        </div>
        <div class="relative z-10">
          <router-link to="/login"
            class="inline-flex items-center gap-2 text-white font-semibold text-sm bg-white/15 hover:bg-white/25 border border-white/30 px-4 py-2 rounded-xl transition-all">
            ← Back to Sign In
          </router-link>
        </div>
      </div>

      <div class="flex-1 flex flex-col justify-center px-8 py-10 md:px-12">
        <div class="max-w-sm w-full mx-auto">
          <div class="w-16 h-16 bg-teal-50 dark:bg-teal-900/30 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto">🔑</div>
          <h2 class="text-2xl font-bold mb-1 text-center"
            :class="theme.dark ? 'text-white' : 'text-slate-800'">Set New Password</h2>
          <p class="text-sm mb-8 text-center" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
            Enter your new password below
          </p>

          <div v-if="done" class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-400 text-sm px-5 py-4 rounded-2xl text-center mb-6">
            ✅ Password reset! <router-link to="/login" class="font-bold underline ml-1">Sign in now →</router-link>
          </div>

          <form v-else @submit.prevent="submit" class="space-y-4">
            <div>
              <label class="input-label">Email Address</label>
              <input v-model="form.email" type="email" required class="input-field"
                placeholder="your@email.com" />
            </div>
            <div>
              <label class="input-label">New Password</label>
              <div class="relative">
                <input v-model="form.password" :type="showPw ? 'text' : 'password'"
                  required minlength="8" class="input-field pr-16"
                  placeholder="Min 8 characters" />
                <button type="button" @click="showPw = !showPw"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-teal-600 dark:text-teal-400">
                  {{ showPw ? 'HIDE' : 'SHOW' }}
                </button>
              </div>
            </div>
            <div>
              <label class="input-label">Confirm New Password</label>
              <input v-model="form.password_confirmation" :type="showPw ? 'text' : 'password'"
                required class="input-field"
                placeholder="Repeat your new password" />
              <p v-if="form.password && form.password_confirmation && form.password !== form.password_confirmation"
                class="text-red-500 text-xs mt-1">Passwords do not match</p>
            </div>

            <!-- Strength indicator -->
            <div v-if="form.password" class="space-y-1.5">
              <div class="flex gap-1">
                <div v-for="i in 4" :key="i"
                  :class="strength >= i
                    ? i <= 1 ? 'bg-red-400' : i <= 2 ? 'bg-orange-400' : i <= 3 ? 'bg-yellow-400' : 'bg-green-500'
                    : 'bg-slate-200 dark:bg-slate-700'"
                  class="h-1.5 flex-1 rounded-full transition-all" />
              </div>
              <p class="text-xs" :class="strength <= 1 ? 'text-red-500' : strength <= 2 ? 'text-orange-500' : strength <= 3 ? 'text-yellow-600' : 'text-green-600'">
                {{ ['', 'Weak', 'Fair', 'Good', 'Strong'][strength] }} password
              </p>
            </div>

            <div v-if="error" class="alert-error">{{ error }}</div>

            <button type="submit"
              :disabled="loading || (form.password !== form.password_confirmation && !!form.password_confirmation)"
              class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-lg disabled:opacity-60 transition-all"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              {{ loading ? 'Resetting...' : 'Reset Password' }}
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import { useThemeStore } from '../../stores/theme'

const theme  = useThemeStore()
const route  = useRoute()
const done   = ref(false)
const loading = ref(false)
const error   = ref('')
const showPw  = ref(false)
const form = ref({
  token:                 route.query.token || '',
  email:                 route.query.email || '',
  password:              '',
  password_confirmation: '',
})

const strength = computed(() => {
  const p = form.value.password
  if (!p) return 0
  let s = 0
  if (p.length >= 8)              s++
  if (/[A-Z]/.test(p))           s++
  if (/[0-9]/.test(p))           s++
  if (/[^A-Za-z0-9]/.test(p))   s++
  return s
})

async function submit() {
  if (form.value.password !== form.value.password_confirmation) {
    error.value = 'Passwords do not match.'
    return
  }
  loading.value = true
  error.value   = ''
  try {
    await axios.post('/api/reset-password', form.value)
    done.value = true
  } catch (e) {
    error.value = e.response?.data?.message || 'Reset failed. The link may have expired.'
  } finally {
    loading.value = false
  }
}
</script>