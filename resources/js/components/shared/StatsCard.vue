<template>
  <div class="stat-card animate-fade-in">
    <div class="flex items-start justify-between">
      <div :class="`w-10 h-10 rounded-xl flex items-center justify-center text-xl ${iconBg}`">
        {{ icon }}
      </div>
      <span v-if="trend !== undefined"
        :class="trend >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-500 bg-red-50'"
        class="text-xs font-semibold px-2 py-1 rounded-lg">
        {{ trend >= 0 ? '↑' : '↓' }} {{ Math.abs(trend) }}%
      </span>
    </div>
    <div class="mt-3">
      <p class="text-2xl font-bold text-slate-800 leading-none">{{ value }}</p>
      <p class="text-xs text-slate-400 font-medium mt-1">{{ label }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({
  icon:   String,
  iconBg: { type: String, default: 'bg-teal-50' },
  value:  [String, Number],
  label:  String,
  trend:  Number,
})
</script>