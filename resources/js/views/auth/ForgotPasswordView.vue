<template>
  <div class="min-h-screen flex items-center justify-center p-4 transition-colors duration-200"
    :class="theme.dark ? 'bg-slate-900' : 'bg-gradient-to-br from-teal-500 to-blue-600'">

    <button @click="theme.toggle()"
      class="fixed top-4 right-4 z-50 w-10 h-10 rounded-xl flex items-center justify-center text-lg shadow-lg transition-all"
      :class="theme.dark ? 'bg-slate-700 text-yellow-400 hover:bg-slate-600' : 'bg-white/20 text-white hover:bg-white/30'">
      {{ theme.dark ? '☀️' : '🌙' }}
    </button>

    <div class="w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex min-h-[440px] animate-slide-up"
      :class="theme.dark ? 'bg-slate-800' : 'bg-white'">

      <div class="hidden md:flex md:w-5/12 relative flex-col justify-between p-10 overflow-hidden"
        style="background: linear-gradient(135deg, #0f766e 0%, #057a55 60%, #046c4e 100%);">
        <div class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full opacity-30"
          style="background: radial-gradient(circle, #14b8a6, #0d9488);"></div>
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-25"
          style="background: radial-gradient(circle, #0f766e, #5eead4);"></div>
        <div class="relative z-10">
          <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-white font-bold text-lg mb-8 border border-white/30">DC</div>
          <h1 class="text-3xl font-bold text-white mb-2">FORGOT?</h1>
          <p class="text-teal-200 font-medium text-sm mb-4">No problem at all!</p>
          <p class="text-teal-300 text-xs leading-relaxed">
            Enter your registered email address and we'll send you a secure link to reset your password.
            The link expires in 60 minutes.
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
          <div class="w-16 h-16 bg-teal-50 dark:bg-teal-900/30 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto">🔒</div>
          <h2 class="text-2xl font-bold mb-1 text-center"
            :class="theme.dark ? 'text-white' : 'text-slate-800'">Reset Password</h2>
          <p class="text-sm mb-8 text-center" :class="theme.dark ? 'text-slate-400' : 'text-slate-500'">
            We'll send a reset link to your email address
          </p>

          <!-- Success state -->
          <div v-if="sent" class="text-center">
            <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center text-4xl mx-auto mb-4">📧</div>
            <h3 class="font-bold text-slate-800 dark:text-white text-lg mb-2">Check Your Email!</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-2">
              We sent a password reset link to
            </p>
            <p class="font-bold text-teal-600 dark:text-teal-400 mb-6">{{ email }}</p>
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl p-4 text-xs text-blue-700 dark:text-blue-400 mb-6 text-left">
              <p class="font-semibold mb-1">📬 Didn't receive it?</p>
              <p>• Check your spam/junk folder<br>
                 • Make sure you entered the correct email<br>
                 • The link expires in 60 minutes</p>
            </div>
            <button @click="sent = false; email = ''"
              class="btn-secondary w-full mb-3">Try a different email</button>
            <router-link to="/login" class="text-teal-600 dark:text-teal-400 text-sm font-semibold hover:underline">
              ← Back to Sign In
            </router-link>
          </div>

          <!-- Form state -->
          <form v-else @submit.prevent="submit" class="space-y-4">
            <div>
              <label class="input-label">Email Address</label>
              <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">✉️</span>
                <input v-model="email" type="email" required placeholder="you@example.com"
                  class="input-field pl-10" />
              </div>
            </div>
            <div v-if="error" class="alert-error">{{ error }}</div>
            <button type="submit" :disabled="loading"
              class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-lg disabled:opacity-60 transition-all"
              style="background: linear-gradient(135deg, #0f766e, #057a55);">
              <span v-if="loading" class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Sending...
              </span>
              <span v-else>📧 Send Reset Link</span>
            </button>
            <p class="text-center text-xs" :class="theme.dark ? 'text-slate-500' : 'text-slate-400'">
              Remembered your password?
              <router-link to="/login" class="text-teal-600 dark:text-teal-400 hover:underline font-semibold ml-1">Sign in</router-link>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { useThemeStore } from '../../stores/theme'

const theme   = useThemeStore()
const email   = ref('')
const loading = ref(false)
const error   = ref('')
const sent    = ref(false)

async function submit() {
  loading.value = true
  error.value   = ''
  try {
    await axios.post('/api/forgot-password', { email: email.value })
    sent.value = true
  } catch (e) {
    error.value = e.response?.data?.message || 'Failed to send reset link. Try again.'
  } finally {
    loading.value = false
  }
}
</script>