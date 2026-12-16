<script setup>
defineProps({
  categories: {
    type: Array,
    required: true,
  },
  selected: {
    type: String,
    required: true,
  },
})

defineEmits(['select'])
</script>

<template>
  <div class="category-bar" role="tablist" aria-label="Menu categories">
    <button
      v-for="cat in categories"
      :key="cat.id"
      type="button"
      role="tab"
      :aria-selected="selected === cat.id"
      class="category-pill"
      :class="{ active: selected === cat.id }"
      @click="$emit('select', cat.id)"
    >
      <span class="pill-icon" aria-hidden="true">{{ cat.icon }}</span>
      <span>{{ cat.label }}</span>
    </button>
  </div>
</template>

<style scoped>
.category-bar {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.category-pill {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.65rem 1.15rem;
  border-radius: 999px;
  border: 1px solid var(--brand-border);
  background-color: var(--brand-surface);
  color: var(--brand-muted);
  font-weight: 600;
  font-size: 0.92rem;
  box-shadow: var(--shadow-sm);
  transition:
    background-color 0.2s ease,
    color 0.2s ease,
    border-color 0.2s ease,
    transform 0.15s ease;
}

.category-pill:hover {
  border-color: var(--brand-crimson);
  color: var(--brand-crimson);
  transform: translateY(-1px);
}

.category-pill.active {
  background-color: var(--brand-crimson);
  border-color: var(--brand-crimson);
  color: #ffffff;
  box-shadow: 0 8px 18px rgba(225, 29, 72, 0.22);
}

.pill-icon {
  font-size: 1.05rem;
  line-height: 1;
}
</style>
