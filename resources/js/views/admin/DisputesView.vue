<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">Disputes</h2><p class="page-subtitle">Arbitrate claim disputes</p></div>
    </div>
    <div class="flex gap-2 mb-6 flex-wrap">
      <button v-for="s in ['','open','under_review','resolved','closed']" :key="s"
        @click="active = s; load()"
        :class="active === s ? 'bg-slate-800 text-white' : 'bg-white dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-600'"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all capitalize">
        {{ s || 'All' }}
      </button>
    </div>
    <PageLoader v-if="loading" />
    <div v-else class="space-y-4">
      <div v-for="d in disputes.data" :key="d.id" class="card hover:shadow-md transition-all">
        <div class="flex items-start justify-between gap-4 mb-3">
          <div>
            <div class="flex items-center gap-2 mb-1">
              <span class="font-mono text-sm font-bold text-slate-700 dark:text-slate-200">{{ d.dispute_ref }}</span>
              <span :class="d.status==='open'?'badge-red':d.status==='resolved'?'badge-green':'badge-yellow'">{{ d.status }}</span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">Claim: {{ d.claim?.claim_ref }} · 🏥 {{ d.claim?.hospital?.name }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Raised by: {{ d.raised_by?.name }}</p>
          </div>
          <button v-if="d.status !== 'resolved'" @click="openResolve(d)"
            class="btn-primary text-xs px-4 py-2 flex-shrink-0">Resolve</button>
        </div>
        <p class="text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-700/50 rounded-xl p-3 leading-relaxed">{{ d.issue_description }}</p>
        <div v-if="d.resolution_notes" class="mt-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-700 rounded-xl p-3 text-sm text-emerald-700 dark:text-emerald-400">
          <span class="font-semibold">Resolution: </span>{{ d.resolution_notes }}
          <span class="text-xs text-emerald-500 ml-2">(by {{ d.resolved_by?.name }})</span>
        </div>
      </div>
      <div v-if="!disputes.data?.length" class="empty-state">
        <div class="empty-icon">⚖️</div>
        <p class="text-slate-500 dark:text-slate-400 font-medium">No disputes found</p>
      </div>
    </div>

    <ModalWrapper :show="resolveModal" :title="'Resolve — ' + selected?.dispute_ref" @close="resolveModal = false">
      <form @submit.prevent="resolve" class="space-y-4">
        <div>
          <label class="input-label">Outcome *</label>
          <select v-model="rForm.status" class="input-field">
            <option value="resolved">Resolved</option>
            <option value="escalated">Escalated</option>
            <option value="closed">Closed</option>
          </select>
        </div>
        <div>
          <label class="input-label">Resolution Notes *</label>
          <textarea v-model="rForm.resolution_notes" required rows="3" class="input-field"
            placeholder="Explain your decision clearly..."></textarea>
        </div>
        <div class="flex gap-3 pt-1">
          <button type="button" @click="resolveModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="saving" class="btn-primary flex-1">
            {{ saving ? 'Saving...' : 'Save Resolution' }}
          </button>
        </div>
      </form>
    </ModalWrapper>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'
import ModalWrapper from '../../components/shared/ModalWrapper.vue'

const disputes = ref({ data: [] })
const loading = ref(false)
const active = ref('')
const resolveModal = ref(false)
const saving = ref(false)
const selected = ref(null)
const rForm = ref({ status: 'resolved', resolution_notes: '' })

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/disputes', {
      params: { status: active.value || undefined },
    })
    disputes.value = data
  } finally {
    loading.value = false
  }
}

function openResolve(d) {
  selected.value = d
  rForm.value = { status: 'resolved', resolution_notes: '' }
  resolveModal.value = true
}

async function resolve() {
  saving.value = true
  try {
    await axios.put(`/api/admin/disputes/${selected.value.id}/resolve`, rForm.value)
    resolveModal.value = false
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Failed')
  } finally {
    saving.value = false
  }
}

onMounted(() => load())
</script>