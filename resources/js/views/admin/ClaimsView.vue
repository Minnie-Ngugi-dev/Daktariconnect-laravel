<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">SHA Claims</h2><p class="page-subtitle">Review and update all hospital claims</p></div>
    </div>
    <div class="flex gap-2 mb-6 flex-wrap">
      <button v-for="s in statuses" :key="s.value" @click="active = s.value; load()"
        :class="active === s.value ? `${s.bg} text-white shadow-sm` : 'bg-white dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-600 hover:border-slate-300'"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">{{ s.label }}</button>
    </div>
    <PageLoader v-if="loading" />
    <div v-else class="space-y-3">
      <div v-for="c in claims.data" :key="c.id"
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700 p-4 hover:border-slate-200 dark:hover:border-slate-600 hover:shadow-sm transition-all">
        <div class="flex flex-col sm:flex-row sm:items-start gap-3">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <span class="font-mono text-sm font-bold text-slate-700 dark:text-slate-200">{{ c.claim_ref }}</span>
              <span :class="cBadge(c.status)">{{ c.status.replace('_',' ').toUpperCase() }}</span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">🏥 {{ c.hospital?.name }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Patient: {{ c.appointment?.user?.name }}</p>
            <p v-if="c.icd10_code" class="text-xs font-mono text-slate-400 mt-1">{{ c.icd10_code }}</p>
          </div>
          <div class="sm:text-right flex-shrink-0">
            <p class="text-xl font-bold text-slate-800 dark:text-white">KES {{ (c.amount_claimed||0).toLocaleString() }}</p>
            <p v-if="c.amount_paid" class="text-sm text-emerald-600 dark:text-emerald-400 font-semibold">Paid: KES {{ c.amount_paid.toLocaleString() }}</p>
            <div v-if="['submitted','under_review'].includes(c.status)" class="mt-2">
              <select @change="updateStatus(c.id, $event.target.value)"
                class="text-xs border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-teal-500">
                <option value="">Change status...</option>
                <option value="under_review">Under Review</option>
                <option value="approved">Approve</option>
                <option value="paid">Mark Paid</option>
                <option value="rejected">Reject</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div v-if="!claims.data?.length" class="empty-state">
        <div class="empty-icon">📋</div>
        <p class="text-slate-500 dark:text-slate-400 font-medium">No claims found</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const claims = ref({ data: [] })
const loading = ref(false)
const active = ref('')
const statuses = [
  { value: '', label: 'All', bg: 'bg-slate-700' },
  { value: 'submitted', label: 'Submitted', bg: 'bg-blue-500' },
  { value: 'under_review', label: 'In Review', bg: 'bg-amber-500' },
  { value: 'approved', label: 'Approved', bg: 'bg-teal-600' },
  { value: 'paid', label: 'Paid', bg: 'bg-emerald-500' },
  { value: 'rejected', label: 'Rejected', bg: 'bg-red-500' },
]

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/claims', {
      params: { status: active.value || undefined },
    })
    claims.value = data
  } finally {
    loading.value = false
  }
}

async function updateStatus(id, status) {
  if (!status) return
  const amount = status === 'paid' ? prompt('Enter amount paid (KES):') : null
  try {
    await axios.put(`/api/admin/claims/${id}/status`, {
      status,
      amount_paid: amount || undefined,
    })
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Failed')
  }
}

function cBadge(s) {
  return {
    draft: 'badge-gray', submitted: 'badge-blue', under_review: 'badge-yellow',
    approved: 'badge-green', paid: 'badge-green', rejected: 'badge-red',
  }[s] || 'badge-gray'
}

onMounted(() => load())
</script>