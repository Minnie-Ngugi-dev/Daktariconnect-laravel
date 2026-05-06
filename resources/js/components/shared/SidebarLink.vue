<template>
  <router-link :to="to" v-slot="{ isActive, navigate }" custom>
    <button @click="navigate"
      :class="isActive ? 'nav-item-active' : 'nav-item-inactive'"
      class="nav-item w-full">
      <span class="text-lg leading-none flex-shrink-0">{{ icon }}</span>
      <span>{{ label }}</span>
      <span v-if="badge !== undefined"
        class="ml-auto text-xs bg-white/20 text-white px-2 py-0.5 rounded-full font-semibold">
        {{ badge }}
      </span>
    </button>
  </router-link>
</template>

<script setup>
defineProps({
  to:    { type: String, required: true },
  icon:  { type: String, required: true },
  label: { type: String, required: true },
  badge: { type: [String, Number], default: undefined },
})
</script>