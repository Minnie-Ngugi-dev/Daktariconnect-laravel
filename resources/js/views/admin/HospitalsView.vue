<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Manage Hospitals</h2><p class="page-subtitle">{{ hospitals.total || 0 }} hospitals registered</p></div>
      <button @click="openModal()" class="btn-primary">+ Add Hospital</button>
    </div>

    <div class="card mb-6 grid sm:grid-cols-3 gap-4">
      <div><label class="input-label">Search</label><input v-model="f.search" @input="load" class="input-field" placeholder="Hospital name..." /></div>
      <div>
        <label class="input-label">SHA Status</label>
        <select v-model="f.sha_status" @change="load" class="input-field">
          <option value="">All SHA Statuses</option>
          <option value="active">Active</option><option value="suspended">Suspended</option>
          <option value="pending">Pending</option><option value="revoked">Revoked</option>
        </select>
      </div>
      <div>
        <label class="input-label">Status</label>
        <select v-model="f.status" @change="load" class="input-field">
          <option value="">All</option><option value="active">Active</option>
          <option value="suspended">Suspended</option><option value="pending">Pending</option>
        </select>
      </div>
    </div>

    <PageLoader v-if="loading" />

    <div v-else class="space-y-3">
      <div v-for="h in hospitals.data" :key="h.id"
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-4 hover:border-slate-200 dark:hover:border-slate-600 hover:shadow-sm transition-all">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/30 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">🏥</div>
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <h3 class="font-bold text-slate-800 dark:text-white text-base">{{ h.name }}</h3>
              <span :class="h.sha_status === 'active' ? 'badge-green' : 'badge-red'">SHA: {{ h.sha_status }}</span>
              <span :class="h.status === 'active' ? 'badge-green' : 'badge-yellow'" class="text-xs">{{ h.status }}</span>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">📍 {{ h.county }} · {{ h.type }} · Level {{ h.level }}</p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Admin: {{ h.user?.name }} · {{ h.user?.email }}</p>
          </div>
          <div class="flex gap-2 flex-shrink-0">
            <button @click="openSha(h)" class="text-xs px-3 py-1.5 rounded-lg border border-teal-200 text-teal-600 hover:bg-teal-50 dark:border-teal-700 dark:text-teal-400 dark:hover:bg-teal-900/30 font-medium transition-colors">SHA</button>
            <button @click="openModal(h)" class="text-xs px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-colors">Edit</button>
            <button @click="del(h.id)" class="text-xs px-3 py-1.5 rounded-lg border border-red-200 dark:border-red-700 text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 font-medium transition-colors">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <ModalWrapper :show="showModal" :title="editing ? 'Edit Hospital' : 'Add New Hospital'" @close="showModal = false">
      <form @submit.prevent="save" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2"><label class="input-label">Hospital Name *</label><input v-model="form.name" required class="input-field" /></div>
          <div><label class="input-label">County *</label><input v-model="form.county" required class="input-field" /></div>
          <div><label class="input-label">Address *</label><input v-model="form.address" required class="input-field" /></div>
          <div>
            <label class="input-label">Type *</label>
            <select v-model="form.type" required class="input-field">
              <option value="public">Public</option><option value="private">Private</option>
              <option value="mission">Mission</option><option value="ngo">NGO</option>
            </select>
          </div>
          <div>
            <label class="input-label">Level *</label>
            <select v-model="form.level" required class="input-field">
              <option v-for="l in ['1','2','3','4','5','6']" :key="l" :value="l">Level {{ l }}</option>
            </select>
          </div>
          <div>
            <label class="input-label">SHA Status *</label>
            <select v-model="form.sha_status" required class="input-field">
              <option value="active">Active</option><option value="pending">Pending</option>
              <option value="suspended">Suspended</option><option value="revoked">Revoked</option>
            </select>
          </div>
          <div><label class="input-label">SHA Code</label><input v-model="form.sha_code" class="input-field" placeholder="SHA-XXX-001" /></div>
          <div><label class="input-label">Phone</label><input v-model="form.phone" class="input-field" /></div>
          <div><label class="input-label">Email</label><input v-model="form.email" type="email" class="input-field" /></div>
          <div class="col-span-2"><label class="input-label">Specialty</label><input v-model="form.specialty" class="input-field" /></div>
        </div>
        <template v-if="!editing">
          <div class="border-t dark:border-slate-700 pt-4">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">Hospital Admin Account</p>
            <div class="grid grid-cols-2 gap-4">
              <div class="col-span-2"><label class="input-label">Admin Name *</label><input v-model="form.admin_name" required class="input-field" /></div>
              <div><label class="input-label">Admin Email *</label><input v-model="form.admin_email" type="email" required class="input-field" /></div>
              <div><label class="input-label">Admin Password *</label><input v-model="form.admin_password" type="password" required class="input-field" /></div>
            </div>
          </div>
        </template>
        <div v-if="formErr" class="alert-error">{{ formErr }}</div>
        <div class="flex gap-3 pt-1">
          <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="saving" class="btn-primary flex-1">{{ saving ? 'Saving...' : editing ? 'Update' : 'Create Hospital' }}</button>
        </div>
      </form>
    </ModalWrapper>

    <!-- SHA Modal -->
    <ModalWrapper :show="shaModal" :title="'Update SHA — ' + shaTarget?.name" @close="shaModal = false">
      <div class="space-y-4">
        <div>
          <label class="input-label">SHA Status</label>
          <select v-model="shaForm.sha_status" class="input-field">
            <option value="active">Active</option><option value="suspended">Suspended</option>
            <option value="revoked">Revoked</option><option value="pending">Pending</option>
          </select>
        </div>
        <div><label class="input-label">SHA Code</label><input v-model="shaForm.sha_code" class="input-field" /></div>
        <div class="flex gap-3">
          <button @click="shaModal = false" class="btn-secondary flex-1">Cancel</button>
          <button @click="updateSha" :disabled="saving" class="btn-primary flex-1">{{ saving ? 'Updating...' : 'Update SHA Status' }}</button>
        </div>
      </div>
    </ModalWrapper>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'
import ModalWrapper from '../../components/shared/ModalWrapper.vue'

const hospitals = ref({ data: [] })
const loading = ref(false)
const showModal = ref(false)
const shaModal = ref(false)
const editing = ref(null)
const saving = ref(false)
const formErr = ref('')
const shaTarget = ref(null)
const shaForm = ref({ sha_status: 'active', sha_code: '' })
const f = ref({ search: '', sha_status: '', status: '' })
const defaultForm = () => ({
  name: '', county: '', address: '', type: 'private', level: '3',
  sha_status: 'pending', sha_code: '', phone: '', email: '', specialty: 'General',
  admin_name: '', admin_email: '', admin_password: '',
})
const form = ref(defaultForm())

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/hospitals', { params: f.value })
    hospitals.value = data
  } finally {
    loading.value = false
  }
}

function openModal(h = null) {
  editing.value = h?.id || null
  formErr.value = ''
  form.value = h ? {
    name: h.name, county: h.county, address: h.address, type: h.type, level: h.level,
    sha_status: h.sha_status, sha_code: h.sha_code || '', phone: h.phone || '',
    email: h.email || '', specialty: h.specialty || '',
  } : defaultForm()
  showModal.value = true
}

function openSha(h) {
  shaTarget.value = h
  shaForm.value = { sha_status: h.sha_status, sha_code: h.sha_code || '' }
  shaModal.value = true
}

async function save() {
  saving.value = true
  formErr.value = ''
  try {
    if (editing.value) await axios.put(`/api/admin/hospitals/${editing.value}`, form.value)
    else await axios.post('/api/admin/hospitals', form.value)
    showModal.value = false
    load()
  } catch (e) {
    const errs = e.response?.data?.errors
    formErr.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message || 'Failed.')
  } finally {
    saving.value = false
  }
}

async function updateSha() {
  saving.value = true
  try {
    await axios.put(`/api/admin/hospitals/${shaTarget.value.id}/sha`, shaForm.value)
    shaModal.value = false
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Update failed')
  } finally {
    saving.value = false
  }
}

async function del(id) {
  if (!confirm('Delete this hospital permanently?')) return
  await axios.delete(`/api/admin/hospitals/${id}`)
  load()
}

onMounted(() => load())
</script>