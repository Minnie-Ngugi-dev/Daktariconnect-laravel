<template>
  <Teleport to="body">
    <div v-if="show" class="modal-backdrop animate-fade-in" @click.self="$emit('close')">
      <div class="modal-box animate-slide-up">
        <div class="modal-header">
          <div>
            <h3 class="text-lg font-bold text-slate-800">{{ title }}</h3>
            <p v-if="subtitle" class="text-sm text-slate-500 mt-0.5">{{ subtitle }}</p>
          </div>
          <button @click="$emit('close')"
            class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
            ✕
          </button>
        </div>
        <div class="p-6">
          <slot />
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
defineProps({ show: Boolean, title: String, subtitle: String })
defineEmits(['close'])
</script>