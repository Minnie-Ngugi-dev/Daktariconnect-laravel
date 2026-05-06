<template>
  <div class="max-w-2xl animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">My Profile</h2><p class="page-subtitle">Update your personal details</p></div>
    </div>

    <div class="card mb-6">
      <!-- Avatar section -->
      <div class="flex items-center gap-6 pb-6 border-b border-slate-100 dark:border-slate-700 mb-6">
        <div class="relative group">
          <div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-slate-200 dark:border-slate-600 flex-shrink-0">
            <img v-if="previewUrl" :src="previewUrl" class="w-full h-full object-cover" />
            <img v-else-if="auth.user?.avatar_url" :src="auth.user.avatar_url" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full bg-teal-100 dark:bg-teal-900/30 flex items-center justify-center text-2xl font-bold text-teal-600 dark:text-teal-400">
              {{ auth.user?.name?.charAt(0)?.toUpperCase() }}
            </div>
          </div>
          <label class="absolute inset-0 cursor-pointer rounded-2xl bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
            <span class="text-white text-xs font-semibold">Change</span>
            <input type="file" accept="image/*" class="hidden" @change="handlePhoto" />
          </label>
        </div>
        <div>
          <p class="font-bold text-slate-800 dark:text-white text-lg">{{ auth.user?.name }}</p>
          <p class="text-slate-500 dark:text-slate-400 text-sm">{{ auth.user?.email }}</p>
          <span :class="auth.user?.sha_status === 'active' ? 'badge-green' : 'badge-gray'" class="mt-2 inline-block">
            SHA: {{ auth.user?.sha_status || 'Not registered' }}
          </span>
        </div>
      </div>

      <form @submit.prevent="save" class="space-y-4">
        <div>
          <label class="input-label">Full Name</label>
          <input v-model="form.name" type="text" class="input-field" />
        </div>
        <div>
          <label class="input-label">Email Address</label>
          <input :value="auth.user?.email" type="email" class="input-field opacity-60" disabled />
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Email cannot be changed</p>
        </div>
        <div>
          <label class="input-label">Phone Number</label>
          <input v-model="form.phone" type="tel" class="input-field" placeholder="0712345678" />
        </div>
        <div v-if="saved" class="alert-success">✅ Profile updated successfully!</div>
        <div v-if="error" class="alert-error">{{ error }}</div>
        <button type="submit" :disabled="saving" class="btn-primary w-full py-3">
          {{ saving ? 'Saving...' : 'Save Changes' }}
        </button>
      </form>
    </div>

    <!-- My Reviews -->
    <div class="card">
      <h3 class="font-bold text-slate-700 dark:text-slate-200 text-sm mb-4">My Hospital Reviews</h3>
      <div v-if="!reviews.length" class="text-center py-8 text-slate-400 dark:text-slate-500 text-sm">
        You haven't reviewed any hospitals yet.
      </div>
      <div v-else class="space-y-3">
        <div v-for="r in reviews" :key="r.id"
          class="p-3 rounded-xl border border-slate-100 dark:border-slate-700">
          <div class="flex justify-between items-start mb-1">
            <p class="font-semibold text-sm text-slate-700 dark:text-slate-200">{{ r.hospital?.name }}</p>
            <div class="flex gap-0.5">
              <span v-for="i in 5" :key="i" class="text-sm"
                :class="i <= r.rating ? 'text-amber-400' : 'text-slate-200 dark:text-slate-600'">★</span>
            </div>
          </div>
          <p v-if="r.comment" class="text-xs text-slate-500 dark:text-slate-400">{{ r.comment }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '../../stores/auth'

const auth      = useAuthStore()
const saving    = ref(false)
const saved     = ref(false)
const error     = ref('')
const previewUrl = ref('')
const photoFile  = ref(null)
const reviews    = ref([])

const form = ref({ name: auth.user?.name || '', phone: auth.user?.phone || '' })

function handlePhoto(e) {
  const file = e.target.files[0]; if (!file) return
  if (file.size > 2*1024*1024) { error.value = 'Image too large. Max 2MB.'; return }
  photoFile.value = file
  const reader = new FileReader()
  reader.onload = ev => previewUrl.value = ev.target.result
  reader.readAsDataURL(file)
}

async function save() {
  saving.value = true; error.value = ''
  try {
    // FIX: Use FormData + POST (not PUT) — route is POST /api/profile
    // PUT cannot carry multipart/form-data in many servers
    const fd = new FormData()
    fd.append('name',  form.value.name)
    fd.append('phone', form.value.phone)
    if (photoFile.value) fd.append('avatar', photoFile.value)

    const res = await axios.post('/api/profile', fd, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    // Update auth store and localStorage
    auth.user = res.data.user
    localStorage.setItem('dc_user', JSON.stringify(res.data.user))
    saved.value = true
    setTimeout(() => saved.value = false, 3000)
  } catch(e) {
    const errs = e.response?.data?.errors
    error.value = errs
      ? Object.values(errs).flat().join(' ')
      : (e.response?.data?.message || 'Update failed.')
  } finally {
    saving.value = false
  }
}

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/my-reviews')
    reviews.value = data
  } catch {}
})
</script>