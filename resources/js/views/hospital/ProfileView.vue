<template>
  <div class="max-w-2xl animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Hospital Profile</h2><p class="page-subtitle">Update your hospital information</p></div>
    </div>
    <div v-if="hospital" class="card space-y-5">
      <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2"><label class="input-label">Hospital Name</label><input v-model="form.name" class="input-field" /></div>
        <div><label class="input-label">Address</label><input v-model="form.address" class="input-field" /></div>
        <div><label class="input-label">County</label><input v-model="form.county" class="input-field" /></div>
        <div><label class="input-label">Phone</label><input v-model="form.phone" class="input-field" /></div>
        <div><label class="input-label">Email</label><input v-model="form.email" type="email" class="input-field" /></div>
        <div><label class="input-label">Specialty</label><input v-model="form.specialty" class="input-field" /></div>
        <div class="flex items-center gap-3 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl">
          <div>
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">SHA Status</p>
            <span :class="hospital.sha_status === 'active' ? 'badge-green' : 'badge-red'" class="mt-1.5 inline-block">
              {{ hospital.sha_status }}
            </span>
          </div>
        </div>
        <div class="col-span-2"><label class="input-label">Description</label><textarea v-model="form.description" rows="3" class="input-field"></textarea></div>
      </div>
      <div v-if="saved" class="alert-success">✅ Profile updated successfully!</div>
      <div v-if="error" class="alert-error">{{ error }}</div>
      <button @click="saveProfile" :disabled="saving" class="btn-primary w-full py-3">
        {{ saving ? 'Saving...' : 'Save Changes' }}
      </button>
    </div>
    <PageLoader v-else />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const hospital = ref(null)
const saving = ref(false)
const saved = ref(false)
const error = ref('')
const form = ref({ name: '', address: '', county: '', phone: '', email: '', specialty: '', description: '' })

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/dashboard/hospital')
    hospital.value = data.hospital
    if (data.hospital) {
      Object.assign(form.value, {
        name: data.hospital.name,
        address: data.hospital.address,
        county: data.hospital.county,
        phone: data.hospital.phone || '',
        email: data.hospital.email || '',
        specialty: data.hospital.specialty || '',
        description: data.hospital.description || '',
      })
    }
  } catch (e) {
    console.error('Failed to load hospital profile:', e)
  }
})

async function saveProfile() {
  saving.value = true
  error.value = ''
  try {
    await axios.put(`/api/hospitals/${hospital.value.id}`, form.value)
    saved.value = true
    setTimeout(() => saved.value = false, 3000)
  } catch (e) {
    error.value = e.response?.data?.message || 'Update failed'
  } finally {
    saving.value = false
  }
}
</script>