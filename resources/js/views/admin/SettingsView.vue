<template>
  <div class="animate-fade-in max-w-4xl space-y-6">
    <div class="page-header">
      <div>
        <h2 class="page-title">Platform Settings</h2>
        <p class="page-subtitle">System configuration and information</p>
      </div>
    </div>

    <!-- How it works -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-5">🗺️ How DaktariConnect Works</h3>
      <div class="grid md:grid-cols-3 gap-4">
        <div v-for="step in howItWorks" :key="step.step"
          class="p-4 rounded-xl border border-slate-100 dark:border-slate-700 text-center">
          <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl font-black mx-auto mb-3"
            :class="step.bg">
            {{ step.step }}
          </div>
          <p class="text-2xl mb-2">{{ step.icon }}</p>
          <p class="font-bold text-slate-800 dark:text-white text-sm mb-1">{{ step.title }}</p>
          <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ step.desc }}</p>
        </div>
      </div>
    </div>

    <!-- M-Pesa Setup -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-2">💳 M-Pesa Integration</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">Daraja API configuration status</p>
      <div class="space-y-3">
        <ConfigRow icon="🔑" label="Consumer Key"    :value="mpesa.key"      />
        <ConfigRow icon="🔐" label="Consumer Secret" :value="mpesa.secret"   />
        <ConfigRow icon="📞" label="Shortcode"       :value="mpesa.shortcode"/>
        <ConfigRow icon="🔗" label="Callback URL"    :value="mpesa.callback" />
        <ConfigRow icon="🌍" label="Environment"     :value="mpesa.env"      :badge="mpesa.env === 'production' ? 'green' : 'yellow'" />
      </div>
      <div class="mt-5 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-800 text-sm">
        <p class="font-semibold text-blue-800 dark:text-blue-300 mb-2">📋 M-Pesa Setup Steps:</p>
        <ol class="list-decimal ml-4 text-blue-700 dark:text-blue-400 space-y-1 text-xs">
          <li>Go to <strong>developer.safaricom.co.ke</strong> and create an app</li>
          <li>Get your <strong>Consumer Key</strong> and <strong>Consumer Secret</strong></li>
          <li>Use shortcode <strong>174379</strong> for sandbox testing</li>
          <li>For callbacks, use <strong>ngrok</strong> to expose your local server: <code class="font-mono bg-blue-100 dark:bg-blue-900 px-1 rounded">ngrok http 8000</code></li>
          <li>Set <code class="font-mono bg-blue-100 dark:bg-blue-900 px-1 rounded">MPESA_CALLBACK_URL</code> in your <code>.env</code> to the ngrok URL + <code>/api/mpesa/callback</code></li>
          <li>Run <code class="font-mono bg-blue-100 dark:bg-blue-900 px-1 rounded">php artisan config:clear</code> after editing .env</li>
        </ol>
      </div>
    </div>

    <!-- Email Setup -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-2">📧 Email Configuration</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">Mail driver and settings</p>
      <div class="space-y-3">
        <ConfigRow icon="📮" label="Mail Driver" :value="mail.driver" :badge="mail.driver === 'log' ? 'blue' : 'green'" />
        <ConfigRow icon="🌐" label="Mail Host"   :value="mail.host"   />
        <ConfigRow icon="📤" label="From Address":value="mail.from"   />
      </div>
      <div class="mt-5 p-4 bg-amber-50 dark:bg-amber-900/20 rounded-xl border border-amber-100 dark:border-amber-800 text-sm">
        <p class="font-semibold text-amber-800 dark:text-amber-300 mb-1">💡 Local Development:</p>
        <p class="text-xs text-amber-700 dark:text-amber-400">
          Set <code class="font-mono bg-amber-100 dark:bg-amber-900 px-1 rounded">MAIL_MAILER=log</code> in .env to see emails in
          <code class="font-mono bg-amber-100 dark:bg-amber-900 px-1 rounded">storage/logs/laravel.log</code> instead of sending real emails.
          For production, use <strong>Mailtrap</strong>, <strong>SendGrid</strong>, or <strong>Mailgun</strong>.
        </p>
      </div>
    </div>

    <!-- SMS Setup -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-2">📱 SMS (Africa's Talking)</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">SMS gateway for appointment and payment alerts</p>
      <div class="space-y-3">
        <ConfigRow icon="👤" label="Username"  :value="sms.username" />
        <ConfigRow icon="🏷️" label="Sender ID" :value="sms.sender"   />
        <ConfigRow icon="🔑" label="API Key"   :value="sms.hasKey ? '✅ Set' : '❌ Not set'" :badge="sms.hasKey ? 'green' : 'red'" />
      </div>
      <div class="mt-5 p-4 bg-green-50 dark:bg-green-900/20 rounded-xl border border-green-100 dark:border-green-800 text-sm">
        <p class="font-semibold text-green-800 dark:text-green-300 mb-1">📋 SMS Setup:</p>
        <ol class="list-decimal ml-4 text-xs text-green-700 dark:text-green-400 space-y-1">
          <li>Register at <strong>africastalking.com</strong></li>
          <li>Create a sandbox app (free for testing)</li>
          <li>Copy your API key and set <code class="font-mono bg-green-100 dark:bg-green-900 px-1 rounded">AT_API_KEY</code> in .env</li>
          <li>Use simulator at <strong>simulator.africastalking.com</strong> to receive test SMS</li>
          <li>For production, top up credit and change username to your account username</li>
        </ol>
      </div>
    </div>

    <!-- System Info -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-4">⚙️ System Information</h3>
      <div class="grid md:grid-cols-2 gap-3">
        <ConfigRow icon="🐘" label="PHP Version"     :value="sys.php"      />
        <ConfigRow icon="🌱" label="Laravel Version" :value="sys.laravel"  />
        <ConfigRow icon="🗄️" label="Database"        :value="sys.db"       />
        <ConfigRow icon="🌍" label="Environment"     :value="sys.env"      :badge="sys.env === 'production' ? 'green' : 'yellow'" />
        <ConfigRow icon="🔗" label="App URL"         :value="sys.url"      />
        <ConfigRow icon="📋" label="Queue Driver"    :value="sys.queue"    />
      </div>
    </div>

    <!-- Quick commands -->
    <div class="card">
      <h3 class="font-bold text-slate-800 dark:text-white mb-4">⚡ Common Artisan Commands</h3>
      <div class="space-y-2">
        <CodeCmd cmd="php artisan migrate:fresh --seed"  desc="Full reset + seed demo data" color="red" />
        <CodeCmd cmd="php artisan db:seed"               desc="Seed without wiping (add data)" color="blue" />
        <CodeCmd cmd="php artisan config:clear"          desc="Clear config cache (after .env changes)" color="yellow" />
        <CodeCmd cmd="php artisan cache:clear"           desc="Clear application cache" color="yellow" />
        <CodeCmd cmd="php artisan route:clear"           desc="Clear route cache" color="yellow" />
        <CodeCmd cmd="php artisan storage:link"          desc="Create storage symlink for file uploads" color="green" />
        <CodeCmd cmd="php artisan serve"                 desc="Start development server on :8000" color="teal" />
        <CodeCmd cmd="ngrok http 8000"                   desc="Expose local server for M-Pesa callbacks" color="purple" />
        <CodeCmd cmd="tail -f storage/logs/laravel.log"  desc="Watch real-time logs" color="slate" />
      </div>
    </div>

  </div>
</template>

<script setup>
import { defineComponent, h } from 'vue'

const ConfigRow = defineComponent({
  props: ['icon','label','value','badge'],
  setup(p) {
    const badgeClass = {
      green:  'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
      red:    'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
      yellow: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
      blue:   'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
    }
    return () => h('div', { class: 'flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/40 rounded-xl' }, [
      h('div', { class: 'flex items-center gap-3' }, [
        h('span', { class: 'text-lg' }, p.icon),
        h('span', { class: 'text-sm text-slate-600 dark:text-slate-400 font-medium' }, p.label),
      ]),
      p.badge
        ? h('span', { class: `text-xs font-bold px-2.5 py-1 rounded-full ${badgeClass[p.badge] || badgeClass.blue}` }, p.value)
        : h('span', { class: 'text-sm font-semibold text-slate-800 dark:text-slate-200 font-mono text-right max-w-xs truncate' }, p.value || '—'),
    ])
  },
})

const CodeCmd = defineComponent({
  props: ['cmd','desc','color'],
  setup(p) {
    const bg = {
      red:    'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800',
      blue:   'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800',
      yellow: 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800',
      green:  'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800',
      teal:   'bg-teal-50 dark:bg-teal-900/20 border-teal-200 dark:border-teal-800',
      purple: 'bg-purple-50 dark:bg-purple-900/20 border-purple-200 dark:border-purple-800',
      slate:  'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700',
    }
    return () => h('div', { class: `p-3 rounded-xl border ${bg[p.color] || bg.slate} flex items-center justify-between gap-4` }, [
      h('code', { class: 'text-xs font-mono font-bold text-slate-800 dark:text-slate-200 flex-1' }, p.cmd),
      h('span', { class: 'text-xs text-slate-400 flex-shrink-0 hidden sm:block' }, p.desc),
    ])
  },
})

const howItWorks = [
  { step: '1', icon: '🏥', title: 'Find a Hospital', desc: 'Browse SHA-accredited hospitals by county, specialty, or search. View doctors, ratings, and availability.', bg: 'bg-blue-100 text-blue-700' },
  { step: '2', icon: '📅', title: 'Book Appointment', desc: 'Choose a doctor, pick an available date and time slot, describe your reason for visit, then confirm.', bg: 'bg-teal-100 text-teal-700' },
  { step: '3', icon: '💳', title: 'Pay via M-Pesa', desc: 'Receive an STK push on your Safaricom phone. Enter your PIN to pay. SHA patients pay nothing.', bg: 'bg-green-100 text-green-700' },
  { step: '4', icon: '✅', title: 'Get Confirmed', desc: 'Receive email, SMS, and in-app confirmation instantly. Download your PDF receipt.', bg: 'bg-emerald-100 text-emerald-700' },
  { step: '5', icon: '🏃', title: 'Visit Doctor', desc: 'Arrive 15 minutes early, check in at reception with your reference number. See the doctor.', bg: 'bg-purple-100 text-purple-700' },
  { step: '6', icon: '📋', title: 'SHA Claims', desc: 'For SHA patients, claims are auto-generated after visits and submitted to SHA for reimbursement.', bg: 'bg-orange-100 text-orange-700' },
]

// These would come from /api/settings in a real setup
const mpesa = {
  key:       import.meta.env.VITE_MPESA_KEY_HINT || 'AkzuJBCr...IPsz (set in .env)',
  secret:    '•••••••••••••••• (set in .env)',
  shortcode: '174379',
  callback:  import.meta.env.VITE_CALLBACK_HINT || 'Set MPESA_CALLBACK_URL in .env',
  env:       'sandbox',
}

const mail = {
  driver: 'log',
  host:   'smtp.mailtrap.io',
  from:   'noreply@daktariconnect.co.ke',
}

const sms = {
  username: 'sandbox',
  sender:   'DaktariConnect',
  hasKey:   false,
}

const sys = {
  php:     '8.2+',
  laravel: '11.x',
  db:      'MySQL 8.0',
  env:     'local',
  url:     'http://127.0.0.1:8000',
  queue:   'sync',
}
</script>