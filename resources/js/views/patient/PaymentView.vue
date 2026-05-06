<template>
  <div class="max-w-xl mx-auto space-y-4">

    <!-- Header -->
    <div class="page-header">
      <div>
        <h2 class="page-title">M-Pesa Payment</h2>
        <p class="page-subtitle">Pay securely via Safaricom M-Pesa</p>
      </div>
    </div>

    <!-- Loading appointment -->
    <PageLoader v-if="loadingAppt" text="Loading appointment..." />

    <div v-else-if="appointment">

      <!-- Appointment summary card -->
      <div class="card">
        <h3 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Appointment Summary</h3>
        <div class="space-y-2.5">
          <SummaryRow label="Reference"  :value="appointment.appointment_ref" mono teal />
          <SummaryRow label="Hospital"   :value="appointment.hospital?.name" />
          <SummaryRow label="Doctor"     :value="'Dr. ' + appointment.doctor?.name" />
          <SummaryRow label="Specialty"  :value="appointment.doctor?.specialty" />
          <SummaryRow label="Date"       :value="fmtDate(appointment.appointment_date)" />
          <SummaryRow label="Time"       :value="fmtTime(appointment.appointment_time)" />
          <div class="pt-3 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <span class="text-sm text-slate-500 dark:text-slate-400 font-medium">Amount Due</span>
            <span class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">
              KES {{ Number(appointment.amount_due).toLocaleString() }}
            </span>
          </div>
        </div>
      </div>

      <!-- Already paid -->
      <div v-if="appointment.payment_status === 'paid'" class="card text-center py-8">
        <div class="text-5xl mb-3">✅</div>
        <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mb-1">Already Paid!</p>
        <p class="text-sm text-slate-400 mb-5">This appointment has been paid.</p>
        <button @click="showReceipt = true" class="btn-primary px-6 mb-3">📄 View Receipt</button>
        <router-link to="/patient/appointments" class="btn-secondary block mt-2">My Appointments</router-link>
      </div>

      <!-- Payment input phase -->
      <div v-else-if="phase === 'input'" class="card">
        <h3 class="font-bold text-slate-800 dark:text-white mb-5">Enter Payment Details</h3>

        <div class="mb-4">
          <label class="input-label">Safaricom Phone Number <span class="text-red-400">*</span></label>
          <input v-model="phone" type="tel"
            class="input-field text-lg font-semibold tracking-wider"
            placeholder="e.g. 0712 345 678 or 254712345678" />
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1.5">
            The M-Pesa STK push prompt will appear on this phone
          </p>
        </div>

        <div class="mb-5">
          <label class="input-label">Amount (KES)</label>
          <input v-model.number="amount" type="number" min="1"
            class="input-field text-lg font-semibold" />
        </div>

        <div v-if="error" class="alert-error mb-4">{{ error }}</div>

        <!-- Dev mode button -->
        <div v-if="isDevMode" class="mb-4 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl">
          <p class="text-xs font-semibold text-amber-700 dark:text-amber-400 mb-2">⚡ Dev Mode — Simulate payment without real M-Pesa</p>
          <button @click="devPay" :disabled="loading" class="w-full py-2 text-sm font-bold bg-amber-500 text-white rounded-lg hover:bg-amber-600 disabled:opacity-50">
            {{ loading ? 'Simulating...' : '🔧 Simulate Successful Payment' }}
          </button>
        </div>

        <button @click="initPay" :disabled="loading || !phone || !amount"
          class="btn-primary w-full py-3.5 text-base font-bold">
          <span v-if="loading" class="flex items-center justify-center gap-2">
            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
            Sending STK Push...
          </span>
          <span v-else>📱 Pay KES {{ Number(amount).toLocaleString() }} via M-Pesa</span>
        </button>

        <p class="text-xs text-center text-slate-400 dark:text-slate-500 mt-3">
          A payment prompt will appear on your Safaricom phone. Enter your M-Pesa PIN to confirm.
        </p>
      </div>

      <!-- Waiting for PIN -->
      <div v-else-if="phase === 'waiting'" class="card text-center py-10">
        <div class="relative w-24 h-24 mx-auto mb-6">
          <div class="absolute inset-0 bg-green-400 rounded-full animate-ping opacity-50"></div>
          <div class="relative w-24 h-24 bg-gradient-to-br from-green-500 to-teal-500 rounded-full flex items-center justify-center text-4xl shadow-lg">
            📱
          </div>
        </div>
        <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Check Your Phone!</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">M-Pesa prompt sent to</p>
        <p class="font-bold text-lg text-slate-800 dark:text-white mb-2">{{ phone }}</p>
        <p class="text-sm text-slate-400 mb-6">Enter your M-Pesa PIN to confirm payment of <strong>KES {{ Number(amount).toLocaleString() }}</strong></p>

        <div class="flex items-center justify-center gap-2 text-teal-600 dark:text-teal-400 text-sm mb-6">
          <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
          </svg>
          Verifying payment...
        </div>

        <div class="flex gap-3 justify-center flex-wrap">
          <button @click="checkPay" class="btn-secondary text-sm px-5">↻ Check Status</button>
          <button @click="phase = 'input'; error = ''" class="btn-ghost text-sm px-4 text-slate-400">Cancel</button>
        </div>

        <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl p-3 text-xs text-blue-600 dark:text-blue-400">
          Didn't get the prompt? Check your phone is on and has M-Pesa active, then try again.
        </div>
      </div>

      <!-- Success -->
      <div v-else-if="phase === 'success'" class="card text-center py-10">
        <div class="w-24 h-24 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full flex items-center justify-center text-5xl mx-auto mb-6 shadow-lg">
          🎉
        </div>
        <h3 class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400 mb-2">Payment Successful!</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">M-Pesa Receipt</p>
        <p class="font-mono text-2xl font-black text-slate-800 dark:text-white mb-1">{{ receiptNumber }}</p>
        <p class="text-sm text-slate-400 mb-6">KES {{ Number(amount).toLocaleString() }} paid · {{ fmtDate(new Date().toISOString().split('T')[0]) }}</p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
          <button @click="showReceipt = true" class="btn-primary px-6">📄 View & Download Receipt</button>
          <router-link to="/patient/appointments" class="btn-secondary px-6">My Appointments</router-link>
        </div>

        <p class="text-xs text-slate-400 mt-4">A confirmation email & SMS has been sent to you.</p>
      </div>

      <!-- Failed -->
      <div v-else-if="phase === 'failed'" class="card text-center py-8">
        <div class="text-5xl mb-3">❌</div>
        <h3 class="text-lg font-bold text-red-600 dark:text-red-400 mb-2">Payment Failed</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">{{ error || 'Payment was cancelled or failed. Please try again.' }}</p>
        <button @click="phase = 'input'; error = ''" class="btn-primary px-6">Try Again</button>
      </div>

    </div>

    <!-- Receipt Modal -->
    <Teleport to="body">
      <div v-if="showReceipt"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
        @click.self="showReceipt = false">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">

          <!-- Receipt header -->
          <div class="bg-gradient-to-br from-emerald-600 to-teal-600 p-6 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">🏥</div>
            <h2 class="text-xl font-extrabold text-white">DaktariConnect</h2>
            <p class="text-white/70 text-xs mt-0.5">Payment Receipt</p>
          </div>

          <!-- Receipt body -->
          <div class="p-6 space-y-3" id="receipt-content">
            <div class="text-center mb-4">
              <div class="text-3xl font-black text-emerald-600 dark:text-emerald-400">
                KES {{ Number(receiptData.amount || appointment?.amount_due || 0).toLocaleString() }}
              </div>
              <p class="text-xs text-slate-400 mt-1">Payment Confirmed</p>
            </div>

            <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-4 space-y-2.5 text-sm">
              <ReceiptRow label="Receipt No."  :value="receiptData.receipt || receiptNumber" mono />
              <ReceiptRow label="Reference"    :value="appointment?.appointment_ref" mono />
              <ReceiptRow label="Patient"      :value="appointment?.user?.name || authStore.user?.name" />
              <ReceiptRow label="Doctor"       :value="'Dr. ' + appointment?.doctor?.name" />
              <ReceiptRow label="Hospital"     :value="appointment?.hospital?.name" />
              <ReceiptRow label="Date"         :value="fmtDate(appointment?.appointment_date)" />
              <ReceiptRow label="Time"         :value="fmtTime(appointment?.appointment_time)" />
              <ReceiptRow label="Paid At"      :value="fmtDateTime(receiptData.paid_at)" />
              <ReceiptRow label="Method"       value="M-Pesa STK Push" />
            </div>

            <div class="text-center text-xs text-slate-400 dark:text-slate-500 pt-2">
              This is an official payment receipt from DaktariConnect.<br>
              For support: support@daktariconnect.co.ke
            </div>
          </div>

          <!-- Actions -->
          <div class="px-6 pb-6 flex flex-col gap-2">
            <button @click="downloadPdf" :disabled="generatingPdf"
              class="btn-primary w-full py-3 flex items-center justify-center gap-2">
              <span v-if="generatingPdf" class="flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Generating PDF...
              </span>
              <span v-else>⬇️ Download PDF Receipt</span>
            </button>
            <button @click="showReceipt = false" class="btn-secondary w-full py-2.5">Close</button>
          </div>

        </div>
      </div>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, defineComponent, h } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import axios from 'axios'
import PageLoader from '../../components/shared/PageLoader.vue'

const route       = useRoute()
const authStore   = useAuthStore()
const appointment = ref(null)
const phone       = ref('')
const amount      = ref(0)
const loading     = ref(false)
const loadingAppt = ref(true)
const phase       = ref('input') // input | waiting | success | failed
const error       = ref('')
const receiptNumber = ref('')
const receiptData = ref({})
const showReceipt = ref(false)
const generatingPdf = ref(false)
const isDevMode   = ref(import.meta.env.DEV || import.meta.env.VITE_DEV_MODE === 'true')

let pollInterval = null

// Inline helper components
const SummaryRow = defineComponent({
  props: ['label','value','mono','teal'],
  setup(p) {
    return () => h('div', { class: 'flex justify-between items-center text-sm py-1.5 border-b border-slate-50 dark:border-slate-700/50 last:border-0' }, [
      h('span', { class: 'text-slate-400 dark:text-slate-500 flex-shrink-0' }, p.label),
      h('span', {
        class: [
          'font-semibold text-right ml-4',
          p.mono ? 'font-mono' : '',
          p.teal ? 'text-teal-600 dark:text-teal-400' : 'text-slate-700 dark:text-slate-200',
        ].filter(Boolean).join(' ')
      }, p.value || '—'),
    ])
  },
})

const ReceiptRow = defineComponent({
  props: ['label','value','mono'],
  setup(p) {
    return () => h('div', { class: 'flex justify-between items-center gap-2' }, [
      h('span', { class: 'text-slate-500 dark:text-slate-400 flex-shrink-0 text-xs' }, p.label),
      h('span', {
        class: ['font-semibold text-right', p.mono ? 'font-mono text-xs' : '', 'text-slate-800 dark:text-slate-200'].join(' ')
      }, p.value || '—'),
    ])
  },
})

onMounted(async () => {
  try {
    const { data } = await axios.get(`/api/appointments/${route.params.appointmentId}`)
    appointment.value = data
    // Pre-fill phone from auth user
    phone.value  = authStore.user?.phone || data.user?.phone || ''
    amount.value = data.amount_due || 0

    // If already paid, load receipt data
    if (data.payment_status === 'paid' && data.payment) {
      receiptData.value = {
        receipt: data.payment.mpesa_receipt_number,
        amount:  data.payment.amount,
        paid_at: data.payment.paid_at,
      }
      receiptNumber.value = data.payment.mpesa_receipt_number || ''
    }
  } catch (e) {
    console.error('Load appointment error:', e)
  } finally {
    loadingAppt.value = false
  }
})

async function initPay() {
  if (!phone.value || !amount.value) return
  loading.value = true
  error.value   = ''

  try {
    await axios.post('/api/mpesa/stk-push', {
      appointment_id: appointment.value.id,
      phone:          phone.value,
      amount:         amount.value,
    })

    phase.value = 'waiting'

    // Poll every 5 seconds for up to 2 minutes
    pollInterval = setInterval(checkPay, 5000)
    setTimeout(() => {
      if (phase.value === 'waiting') {
        clearInterval(pollInterval)
        phase.value = 'failed'
        error.value = 'Payment timed out. Please try again or check your M-Pesa messages.'
      }
    }, 120_000)

  } catch (e) {
    const msg = e.response?.data?.message || 'Payment initiation failed. Please try again.'
    error.value = msg
    console.error('STK Push error:', e.response?.data)
  } finally {
    loading.value = false
  }
}

async function checkPay() {
  try {
    const { data } = await axios.get(`/api/mpesa/status/${appointment.value.id}`)

    if (data.status === 'completed') {
      clearInterval(pollInterval)
      receiptNumber.value = data.receipt || ''
      receiptData.value   = data
      amount.value        = data.amount || amount.value
      phase.value         = 'success'
      // Reload appointment to get full data
      const r = await axios.get(`/api/appointments/${appointment.value.id}`)
      appointment.value = r.data
    } else if (data.status === 'failed') {
      clearInterval(pollInterval)
      phase.value = 'failed'
      error.value = 'Payment failed or was cancelled.'
    }
  } catch {}
}

// Dev mode: simulate payment without real M-Pesa
async function devPay() {
  loading.value = true
  error.value   = ''
  try {
    const { data } = await axios.post('/api/mpesa/dev-complete', {
      appointment_id: appointment.value.id,
    })
    receiptNumber.value = data.receipt
    receiptData.value   = { receipt: data.receipt, amount: data.amount, paid_at: new Date().toISOString() }
    amount.value        = data.amount
    phase.value         = 'success'
    if (data.appointment) appointment.value = data.appointment
  } catch (e) {
    error.value = e.response?.data?.message || 'Dev payment simulation failed.'
  } finally {
    loading.value = false
  }
}

// Download PDF receipt using browser print
async function downloadPdf() {
  generatingPdf.value = true
  try {
    // Build a printable HTML receipt
    const appt    = appointment.value
    const receipt = receiptNumber.value || receiptData.value?.receipt || 'N/A'
    const amt     = receiptData.value?.amount || appt?.amount_due || 0
    const paidAt  = receiptData.value?.paid_at ? fmtDateTime(receiptData.value.paid_at) : new Date().toLocaleString('en-KE')

    const html = `<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receipt ${appt?.appointment_ref}</title>
  <style>
    @page { size: A4; margin: 20mm; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; color: #1e293b; }
    .header { text-align: center; padding: 24px 0 16px; border-bottom: 3px solid #059669; margin-bottom: 24px; }
    .logo { font-size: 28px; font-weight: 900; color: #059669; }
    .sub { font-size: 13px; color: #64748b; margin-top: 4px; }
    .title { text-align: center; font-size: 20px; font-weight: 800; color: #1e293b; margin-bottom: 24px; }
    .amount-box { text-align: center; background: #f0fdf4; border: 2px solid #86efac; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
    .amount-box .amt { font-size: 40px; font-weight: 900; color: #15803d; }
    .amount-box .rcpt { font-family: monospace; font-size: 18px; font-weight: 800; color: #0d9488; margin-top: 8px; }
    .amount-box .lbl { font-size: 12px; color: #64748b; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    th { background: #f1f5f9; text-align: left; padding: 10px 14px; font-size: 12px; text-transform: uppercase; color: #64748b; letter-spacing: .05em; }
    td { padding: 10px 14px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    td:first-child { color: #64748b; width: 40%; }
    td:last-child { font-weight: 600; color: #1e293b; }
    .footer { text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 16px; }
    .stamp { display: inline-block; border: 3px solid #059669; color: #059669; padding: 8px 20px; font-size: 18px; font-weight: 900; border-radius: 8px; transform: rotate(-5deg); margin: 16px auto; letter-spacing: .1em; }
  </style>
</head>
<body>
  <div class="header">
    <div class="logo">🏥 DaktariConnect</div>
    <div class="sub">Healthcare Access for Every Kenyan 🇰🇪</div>
  </div>
  <div class="title">OFFICIAL PAYMENT RECEIPT</div>
  <div class="amount-box">
    <div class="lbl">Amount Paid</div>
    <div class="amt">KES ${Number(amt).toLocaleString('en-KE', { minimumFractionDigits: 2 })}</div>
    <div class="lbl" style="margin-top:10px">M-Pesa Receipt Number</div>
    <div class="rcpt">${receipt}</div>
  </div>
  <table>
    <tr><th colspan="2">Appointment Details</th></tr>
    <tr><td>Reference No.</td><td>${appt?.appointment_ref}</td></tr>
    <tr><td>Patient Name</td><td>${appt?.user?.name || authStore.user?.name || 'N/A'}</td></tr>
    <tr><td>Doctor</td><td>Dr. ${appt?.doctor?.name}</td></tr>
    <tr><td>Specialty</td><td>${appt?.doctor?.specialty}</td></tr>
    <tr><td>Hospital</td><td>${appt?.hospital?.name}</td></tr>
    <tr><td>Date</td><td>${fmtDate(appt?.appointment_date)}</td></tr>
    <tr><td>Time</td><td>${fmtTime(appt?.appointment_time)}</td></tr>
    <tr><td>Payment Method</td><td>M-Pesa (STK Push)</td></tr>
    <tr><td>Payment Date</td><td>${paidAt}</td></tr>
    <tr><td>SHA Covered</td><td>${appt?.sha_covered === 'yes' ? '✅ Yes' : '❌ No'}</td></tr>
  </table>
  <div style="text-align:center">
    <div class="stamp">PAID ✓</div>
  </div>
  <div class="footer">
    This is an official receipt generated by DaktariConnect.<br>
    For support: support@daktariconnect.co.ke | Tel: +254 700 000 000<br>
    © ${new Date().getFullYear()} DaktariConnect · Nairobi, Kenya
  </div>
</body>
</html>`

    // Open in new tab and trigger print/save as PDF
    const win = window.open('', '_blank')
    win.document.write(html)
    win.document.close()
    win.onload = () => {
      win.focus()
      win.print()
    }
  } catch (e) {
    console.error('PDF error:', e)
  } finally {
    generatingPdf.value = false
  }
}

function fmtDate(d) {
  if (!d) return '—'
  return new Date(d + 'T00:00').toLocaleDateString('en-KE', {
    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
  })
}

function fmtTime(t) {
  if (!t) return '—'
  const [h, m] = t.split(':')
  return `${(+h % 12) || 12}:${m} ${+h >= 12 ? 'PM' : 'AM'}`
}

function fmtDateTime(dt) {
  if (!dt) return '—'
  return new Date(dt).toLocaleString('en-KE', {
    day: 'numeric', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
  })
}

onUnmounted(() => clearInterval(pollInterval))
</script>