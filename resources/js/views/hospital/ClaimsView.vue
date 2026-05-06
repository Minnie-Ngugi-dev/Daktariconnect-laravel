<template>
  <div class="animate-fade-in">
    <div class="page-header">
      <div><h2 class="page-title">SHA Claims</h2><p class="page-subtitle">Track and submit insurance claims</p></div>
    </div>

    <div class="flex gap-2 mb-6 flex-wrap">
      <button v-for="s in statuses" :key="s.value" @click="active = s.value; load()"
        :class="active === s.value ? `${s.activeBg} text-white` : 'bg-white dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-600 hover:border-slate-300'"
        class="px-4 py-2 rounded-xl text-sm font-semibold transition-all">
        {{ s.label }}
      </button>
    </div>

    <PageLoader v-if="loading" />

    <div v-else-if="!claims.length" class="empty-state">
      <div class="empty-icon">📋</div>
      <p class="text-slate-500 dark:text-slate-400 font-medium">No claims found</p>
      <p class="text-xs text-slate-400 mt-1">Claims are automatically created for SHA-covered completed appointments.</p>
    </div>

    <div v-else class="space-y-4">
      <div v-for="c in claims" :key="c.id" class="card hover:shadow-md transition-all">
        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="font-mono text-sm font-bold text-slate-700 dark:text-slate-200">{{ c.claim_ref }}</span>
              <span :class="claimBadge(c.status)">{{ c.status.replace('_',' ').toUpperCase() }}</span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-300">Patient: {{ c.appointment?.user?.name }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Dr. {{ c.appointment?.doctor?.name }}</p>
            <p v-if="c.icd10_code" class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-mono">
              ICD-10: {{ c.icd10_code }} — {{ c.icd10_description }}
            </p>
            <p v-if="c.sha_reference" class="text-xs text-teal-600 dark:text-teal-400 font-medium mt-0.5">
              SHA Ref: {{ c.sha_reference }}
            </p>
            <p v-if="c.rejection_reason" class="text-xs text-red-500 mt-1">❌ {{ c.rejection_reason }}</p>
          </div>
          <div class="text-right flex-shrink-0">
            <p class="text-2xl font-bold text-slate-800 dark:text-white">KES {{ (c.amount_claimed || 0).toLocaleString() }}</p>
            <p v-if="c.amount_paid" class="text-sm text-emerald-600 dark:text-emerald-400 font-semibold">
              Paid: KES {{ c.amount_paid.toLocaleString() }}
            </p>
          </div>
        </div>
        <div class="flex gap-2 mt-4 pt-4 border-t border-slate-50 dark:border-slate-700 flex-wrap">
          <!-- FIX: Draft claims → open edit+submit modal (must fill ICD-10 before submitting) -->
          <button v-if="c.status === 'draft'" @click="openEdit(c)"
            class="btn-primary text-xs px-4 py-2">📝 Complete & Submit</button>
          <button v-if="['submitted','under_review','approved'].includes(c.status)" @click="openDispute(c)"
            class="btn-danger text-xs px-4 py-2">⚖️ Raise Dispute</button>
        </div>
      </div>
    </div>

    <!-- FIX: Single combined modal: edit ICD-10 fields then submit in one step -->
    <ModalWrapper :show="editModal" title="Submit Claim to SHA"
      :subtitle="selectedClaim?.claim_ref" @close="editModal = false">
      <form @submit.prevent="saveAndSubmit" class="space-y-4">
        <p class="text-xs text-slate-400 dark:text-slate-500">
          Fill in the clinical details below. The claim will be submitted to SHA after you save.
        </p>
        <div>
          <label class="input-label">ICD-10 Code <span class="text-red-400">*</span></label>
          <input v-model="editForm.icd10_code" required class="input-field font-mono" placeholder="e.g. J06.9" />
        </div>
        <div>
          <label class="input-label">Diagnosis Description</label>
          <input v-model="editForm.icd10_description" class="input-field"
            placeholder="e.g. Acute upper respiratory infection" />
        </div>
        <div>
          <label class="input-label">Treatment Notes</label>
          <textarea v-model="editForm.treatment_notes" rows="2" class="input-field"
            placeholder="Brief treatment summary..."></textarea>
        </div>
        <div>
          <label class="input-label">Amount Claimed (KES) <span class="text-red-400">*</span></label>
          <input v-model.number="editForm.amount_claimed" type="number" min="1" required
            class="input-field text-lg font-semibold" />
        </div>
        <div v-if="sErr" class="alert-error">{{ sErr }}</div>
        <div class="flex gap-3 pt-1">
          <button type="button" @click="editModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="submitting" class="btn-primary flex-1">
            {{ submitting ? 'Submitting...' : '📤 Submit to SHA' }}
          </button>
        </div>
      </form>
    </ModalWrapper>

    <ModalWrapper :show="disputeModal" title="Raise Dispute"
      :subtitle="'For: ' + selectedClaim?.claim_ref" @close="disputeModal = false">
      <form @submit.prevent="raiseDispute" class="space-y-4">
        <div>
          <label class="input-label">Describe the Issue <span class="text-red-400">*</span></label>
          <textarea v-model="disputeDesc" required rows="4" class="input-field"
            placeholder="Explain clearly why you disagree with this decision..."></textarea>
        </div>
        <div class="flex gap-3">
          <button type="button" @click="disputeModal = false" class="btn-secondary flex-1">Cancel</button>
          <button type="submit" :disabled="submitting" class="btn-danger flex-1">
            {{ submitting ? 'Submitting...' : 'Submit Dispute' }}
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

const claims       = ref([])
const loading      = ref(false)
const active       = ref('')
const editModal    = ref(false)
const disputeModal = ref(false)
const submitting   = ref(false)
const sErr         = ref('')
const selectedClaim = ref(null)
const disputeDesc  = ref('')

const editForm = ref({
  icd10_code: '', icd10_description: '',
  treatment_notes: '', amount_claimed: 0,
})

const statuses = [
  { value: '',              label: 'All',        activeBg: 'bg-slate-700' },
  { value: 'draft',        label: 'Draft',       activeBg: 'bg-slate-500' },
  { value: 'submitted',    label: 'Submitted',   activeBg: 'bg-blue-500' },
  { value: 'under_review', label: 'In Review',   activeBg: 'bg-amber-500' },
  { value: 'paid',         label: 'Paid',        activeBg: 'bg-emerald-500' },
  { value: 'rejected',     label: 'Rejected',    activeBg: 'bg-red-500' },
]

async function load() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/claims', {
      params: { status: active.value || undefined },
    })
    claims.value = data.data || []
  } finally {
    loading.value = false
  }
}

function openEdit(c) {
  selectedClaim.value = c
  editForm.value = {
    icd10_code:         c.icd10_code         || '',
    icd10_description:  c.icd10_description  || '',
    treatment_notes:    c.treatment_notes    || '',
    amount_claimed:     c.amount_claimed     || 0,
  }
  sErr.value = ''
  editModal.value = true
}

function openDispute(c) {
  selectedClaim.value = c
  disputeDesc.value = ''
  disputeModal.value = true
}

// FIX: Two-step: PUT to update fields, then POST to submit
async function saveAndSubmit() {
  submitting.value = true
  sErr.value = ''
  try {
    // Step 1: update claim with clinical details
    await axios.put(`/api/claims/${selectedClaim.value.id}`, editForm.value)
    // Step 2: submit to SHA
    await axios.post(`/api/claims/${selectedClaim.value.id}/submit`)
    editModal.value = false
    load()
  } catch (e) {
    sErr.value = e.response?.data?.message || 'Submission failed.'
  } finally {
    submitting.value = false
  }
}

async function raiseDispute() {
  submitting.value = true
  try {
    await axios.post(`/api/claims/${selectedClaim.value.id}/disputes`, {
      issue_description: disputeDesc.value,
    })
    disputeModal.value = false
    load()
  } catch (e) {
    alert(e.response?.data?.message || 'Failed to raise dispute.')
  } finally {
    submitting.value = false
  }
}

function claimBadge(s) {
  return {
    draft:        'badge-gray',
    submitted:    'badge-blue',
    under_review: 'badge-yellow',
    approved:     'badge-green',
    paid:         'badge-green',
    rejected:     'badge-red',
    disputed:     'badge-red',
  }[s] || 'badge-gray'
}

onMounted(() => load())
</script>