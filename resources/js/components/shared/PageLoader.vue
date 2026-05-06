<template>
  <div class="flex items-center justify-center py-20">
    <div class="flex flex-col items-center gap-3">
      <div class="relative w-12 h-12">
        <div class="absolute inset-0 rounded-full border-4 border-slate-100"></div>
        <div class="absolute inset-0 rounded-full border-4 border-teal-500 border-t-transparent animate-spin"></div>
      </div>
      <p class="text-sm text-slate-400 font-medium">{{ text }}</p>
    </div>
  </div>
</template>

<script setup>
defineProps({ text: { type: String, default: 'Loading...' } })
</script>