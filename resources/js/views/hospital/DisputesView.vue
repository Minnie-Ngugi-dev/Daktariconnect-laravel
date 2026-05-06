<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">My Disputes</h2><p class="page-subtitle">Disputes raised with SHA</p></div>
    </div>
    <PageLoader v-if="loading" />
    <div v-else-if="!disputes.length" class="empty-state">
      <div class="empty-icon">⚖️</div>
      <p class="text-slate-500 dark:text-slate-400 font-medium">No disputes filed yet</p>
      <p class="text-xs text-slate-400 mt-1">Rejected claims can be disputed from the Claims section</p>
    </div>
    <div v-else class="space-y-4">
      <div v-for="d in disputes" :key="d.id" class="card hover:shadow-md transition-all">
        <div class="flex justify-between items-start mb-3">
          <div>
            <span class="font-mono text-sm font-bold text-slate-700 dark:text-slate-200">{{ d.dispute_ref }}</span>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Claim: {{ d.claim?.claim_ref }}</p>
          </div>
          <span :class="d.status==='open'?'badge-red':d.status==='resolved'?'badge-green':'badge-yellow'">{{ d.status }}</span>
        </div>
        <p class="text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-700/50 rounded-xl p-3">{{ d.issue_description }}</p>
        <div v-if="d.resolution_notes" class="mt-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-700 rounded-xl p-3 text-sm text-emerald-700 dark:text-emerald-400">
          <span class="font-semibold">Resolution:</span> {{ d.resolution_notes }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const disputes = ref([])
const loading = ref(false)

onMounted(async () => {
  loading.value = true
  try {
    const { data } = await axios.get('/api/my-disputes')
    disputes.value = data.data || []
  } finally {
    loading.value = false
  }
})
</script>