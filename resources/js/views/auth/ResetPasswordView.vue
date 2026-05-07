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

      <!-- Left panel -->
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
          <h1 class="text-3xl font-bold text-white mb-2">SET NEW PASSWORD</h1>
          <p class="text-teal-200 font-medium text-sm mb-4">You're almost there!</p>
          <p class="text-teal-300 text-xs leading-relaxed">
            Choose a strong password with at least 8 characters.<br><br>
            Include numbers, uppercase letters and symbols for best security.
          </p>
        </div>
        <div class="relative z-10">
          <router-link to="/login"
            class="inline-flex items-center gap-2 text-white font-semibold text-sm bg-white/15 hover:bg-white/25 border border-white/30 px-4 py-2 rounded-xl transition-all">
            ← Back to Sign In
          </router-link>
        </div>
      </div>

      <!-- Right panel -->
      <div class="flex-1 flex flex-col justify-center px-8 py-10 md:px-12">
        <div class="max-w-sm w-full mx-auto">
          <div class="w-16 h-16 bg-teal-50 dark:bg-teal-900/30 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto">
            🔑
          </div>
          <h2 class="text-2xl font-bold mb-1 text-center"
            :class="theme.dark ? 'text-white' : 'text-slate-800'">
            Set New Password
          </h2>
          <p class="text-sm mb-8 text-center"
            :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
            Enter your new password below
          </p>

          <!-- No token warning -->
          <div v-if="!form.token" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-xl p-4 mb-6 text-center">
            <p class="text-red-700 dark:text-red-400 font-semibold text-sm mb-2">⚠️ Invalid Reset Link</p>
            <p class="text-red-600 dark:text-red-400 text-xs mb-3">
              This link is missing a reset token. Please request a new one.
            </p>
            <router-link to="/forgot-password"
              class="inline-block bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-red-700">
              Request New Link →
            </router-link>
          </div>

          <!-- Success state -->
          <div v-else-if="done" class="text-center">
            <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center text-4xl mx-auto mb-4">
              ✅
            </div>
            <h3 class="font-bold text-slate-800 dark:text-white text-lg mb-2">Password Reset!</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
              Your password has been updated successfully.
            </p>
            <router-link to="/login"
              class="w-full block py-3 rounded-xl text-white font-bold text-sm shadow-lg text-center"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              → Sign In Now
            </router-link>
          </div>

          <!-- Reset form -->
          <form v-else @submit.prevent="submit" class="space-y-4">
            <!-- Email (pre-filled from URL, read-only) -->
            <div>
              <label class="input-label">Email Address</label>
              <input :value="form.email" type="email" readonly
                class="input-field opacity-60 cursor-not-allowed"
                :class="theme.dark ? 'bg-slate-700 text-slate-300' : 'bg-slate-50 text-slate-600'" />
              <p class="text-xs text-slate-400 mt-1">From your reset link</p>
            </div>

            <!-- New password -->
            <div>
              <label class="input-label">New Password</label>
              <div class="relative">
                <input v-model="form.password"
                  :type="showPw ? 'text' : 'password'"
                  required minlength="8"
                  class="input-field pr-16"
                  placeholder="Minimum 8 characters"
                  @input="checkStrength" />
                <button type="button" @click="showPw = !showPw"
                  class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold"
                  :class="theme.dark ? 'text-teal-400' : 'text-teal-600'">
                  {{ showPw ? 'HIDE' : 'SHOW' }}
                </button>
              </div>

              <!-- Password strength bar -->
              <div v-if="form.password" class="mt-2 space-y-1">
                <div class="flex gap-1">
                  <div v-for="i in 4" :key="i"
                    class="h-1.5 flex-1 rounded-full transition-all duration-300"
                    :class="strength >= i
                      ? i === 1 ? 'bg-red-400'
                        : i === 2 ? 'bg-orange-400'
                        : i === 3 ? 'bg-yellow-400'
                        : 'bg-green-500'
                      : (theme.dark ? 'bg-slate-600' : 'bg-slate-200')" />
                </div>
                <p class="text-xs font-medium"
                  :class="strength <= 1 ? 'text-red-500'
                    : strength === 2 ? 'text-orange-500'
                    : strength === 3 ? 'text-yellow-600'
                    : 'text-green-600'">
                  {{ ['','Weak — add numbers & symbols','Fair — add uppercase','Good — almost there!','Strong ✓'][strength] }}
                </p>
              </div>
            </div>

            <!-- Confirm password -->
            <div>
              <label class="input-label">Confirm New Password</label>
              <input v-model="form.password_confirmation"
                :type="showPw ? 'text' : 'password'"
                required
                class="input-field"
                placeholder="Repeat your new password" />
              <p v-if="form.password_confirmation && form.password !== form.password_confirmation"
                class="text-red-500 text-xs mt-1">
                ❌ Passwords do not match
              </p>
              <p v-else-if="form.password_confirmation && form.password === form.password_confirmation"
                class="text-green-500 text-xs mt-1">
                ✅ Passwords match
              </p>
            </div>

            <!-- Error -->
            <div v-if="error" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-400 text-sm px-4 py-3 rounded-xl">
              {{ error }}
              <div v-if="error.includes('expired') || error.includes('invalid')" class="mt-2">
                <router-link to="/forgot-password"
                  class="text-xs font-bold underline">
                  Request a new reset link →
                </router-link>
              </div>
            </div>

            <!-- Submit -->
            <button type="submit"
              :disabled="loading || !form.password || form.password !== form.password_confirmation"
              class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              <span v-if="loading" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Resetting...
              </span>
              <span v-else>🔑 Reset Password</span>
            </button>

            <p class="text-center text-xs"
              :class="theme.dark ? 'text-slate-500' : 'text-slate-400'">
              Remembered your password?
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
import { ref, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import { useThemeStore } from '../../stores/theme'

const theme  = useThemeStore()
const route  = useRoute()
const router = useRouter()

// FIX: Read token and email directly from the URL query params
// The email link is: /reset-password?token=XXX&email=YYY
const form = reactive({
  token:                 route.query.token  || '',
  email:                 route.query.email  || '',
  password:              '',
  password_confirmation: '',
})

const loading  = ref(false)
const error    = ref('')
const done     = ref(false)
const showPw   = ref(false)
const strength = ref(0)

function checkStrength() {
  const p = form.password
  if (!p) { strength.value = 0; return }
  let s = 0
  if (p.length >= 8)             s++
  if (/[A-Z]/.test(p))          s++
  if (/[0-9]/.test(p))          s++
  if (/[^A-Za-z0-9]/.test(p))  s++
  strength.value = s
}

async function submit() {
  if (form.password !== form.password_confirmation) {
    error.value = 'Passwords do not match.'
    return
  }
  if (!form.token) {
    error.value = 'Reset token missing. Please use the link from your email.'
    return
  }

  loading.value = true
  error.value   = ''

  try {
    // FIX: send to Laravel API (port 8000), not the Vue app
    await axios.post('http://127.0.0.1:8000/api/reset-password', {
      token:                 form.token,
      email:                 form.email,
      password:              form.password,
      password_confirmation: form.password_confirmation,
    })
    done.value = true
  } catch (e) {
    const msg = e.response?.data?.message || 'Reset failed. Please try again.'
    error.value = msg

    // Token expired — redirect after 3 seconds
    if (msg.toLowerCase().includes('expired') || msg.toLowerCase().includes('invalid')) {
      setTimeout(() => router.push('/forgot-password'), 3000)
    }
  } finally {
    loading.value = false
  }
}
</script>