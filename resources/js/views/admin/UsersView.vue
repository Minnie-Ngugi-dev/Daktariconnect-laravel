<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Manage Users</h2><p class="page-subtitle">{{ users.total || 0 }} registered users</p></div>
    </div>
    <div class="card mb-6 grid sm:grid-cols-3 gap-4">
      <div><label class="input-label">Search</label><input v-model="f.search" @input="load" class="input-field" placeholder="Name or email..." /></div>
      <div>
        <label class="input-label">Role</label>
        <select v-model="f.role" @change="load" class="input-field">
          <option value="">All Roles</option>
          <option value="patient">Patient</option>
          <option value="hospital_admin">Hospital Admin</option>
          <option value="system_admin">System Admin</option>
        </select>
      </div>
      <div>
        <label class="input-label">Status</label>
        <select v-model="f.status" @change="load" class="input-field">
          <option value="">All</option><option value="active">Active</option><option value="suspended">Suspended</option>
        </select>
      </div>
    </div>

    <PageLoader v-if="loading" />
    <div v-else class="card overflow-hidden p-0">
      <table class="data-table">
        <thead><tr><th>User</th><th>Role</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <tr v-if="!users.data?.length">
            <td colspan="5" class="text-center py-12 text-slate-400 dark:text-slate-500">No users found.</td>
          </tr>
          <tr v-for="u in users.data" :key="u.id">
            <td>
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center font-bold text-slate-600 dark:text-slate-300 text-sm">
                  {{ u.name.charAt(0) }}
                </div>
                <div>
                  <p class="font-semibold text-slate-800 dark:text-white text-sm">{{ u.name }}</p>
                  <p class="text-xs text-slate-400 dark:text-slate-500">{{ u.email }}</p>
                </div>
              </div>
            </td>
            <td>
              <span :class="{'badge-yellow':u.role==='system_admin','badge-blue':u.role==='hospital_admin','badge-gray':u.role==='patient'}">
                {{ u.role.replace('_',' ') }}
              </span>
            </td>
            <td class="text-slate-500 dark:text-slate-400 text-sm">{{ u.phone || '—' }}</td>
            <td><span :class="u.status === 'active' ? 'badge-green' : 'badge-red'">{{ u.status }}</span></td>
            <td>
              <div class="flex gap-1.5">
                <button v-if="u.status === 'active' && u.role !== 'system_admin'"
                  @click="toggleStatus(u.id, 'suspended')"
                  class="text-xs bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-100 border border-red-200 dark:border-red-700 px-3 py-1.5 rounded-lg font-medium transition-colors">
                  Suspend
                </button>
                <button v-if="u.status === 'suspended'"
                  @click="toggleStatus(u.id, 'active')"
                  class="text-xs bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-700 px-3 py-1.5 rounded-lg font-medium transition-colors">
                  Activate
                </button>
                <button v-if="u.role !== 'system_admin'"
                  @click="delUser(u.id)"
                  class="text-xs bg-slate-50 dark:bg-slate-700 text-slate-500 dark:text-slate-400 hover:bg-red-50 dark:hover:bg-red-900/30 hover:text-red-600 dark:hover:text-red-400 border border-slate-200 dark:border-slate-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                  Delete
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const users = ref({ data: [] })
const loading = ref(false)
const f = ref({ search: '', role: '', status: '' })

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/users', { params: f.value })
    users.value = data
  } finally {
    loading.value = false
  }
}

async function toggleStatus(id, status) {
  try {
    await axios.put(`/api/admin/users/${id}/status`, { status })
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Failed')
  }
}

async function delUser(id) {
  if (!confirm('Delete this user permanently?')) return
  await axios.delete(`/api/admin/users/${id}`)
  load()
}

onMounted(() => load())
</script>