<template>
  <div class="overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th v-for="col in columns" :key="col.key">{{ col.label }}</th>
          <th v-if="$slots.actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading">
          <td :colspan="columns.length + ($slots.actions ? 1 : 0)" class="text-center py-10">
            <div class="flex items-center justify-center gap-2 text-slate-400">
              <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
              </svg>
              <span class="text-sm">Loading...</span>
            </div>
          </td>
        </tr>
        <tr v-else-if="!rows.length">
          <td :colspan="columns.length + ($slots.actions ? 1 : 0)" class="text-center py-12">
            <div class="empty-state">
              <div class="empty-icon">{{ emptyIcon }}</div>
              <p class="text-slate-500 font-medium">{{ emptyText }}</p>
            </div>
          </td>
        </tr>
        <tr v-else v-for="(row, i) in rows" :key="i">
          <td v-for="col in columns" :key="col.key">
            <slot :name="`cell-${col.key}`" :row="row" :value="row[col.key]">
              {{ row[col.key] }}
            </slot>
          </td>
          <td v-if="$slots.actions">
            <slot name="actions" :row="row" />
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
defineProps({
  columns:   { type: Array, default: () => [] },
  rows:      { type: Array, default: () => [] },
  loading:   Boolean,
  emptyIcon: { type: String, default: '📋' },
  emptyText: { type: String, default: 'No records found.' },
})
</script>