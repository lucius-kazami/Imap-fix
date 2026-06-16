<template>
  <div class="dropdown-wrapper" :class="`_${theme}`">
    <div class="dropdown-header" @click="isOpen = !isOpen">
      <span class="dropdown-title">{{ title }}</span>
      <span class="dropdown-arrow" :class="{ '_open': isOpen }">▼</span>
    </div>
    <Transition name="expand">
      <div v-if="isOpen" class="dropdown-content">
        <slot />
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useTheme } from '@/composables/useTheme'
const { theme } = useTheme()
defineProps(['title'])
const isOpen = ref(false)
</script>

<style scoped>
.dropdown-wrapper { border: 1px solid rgba(128,128,128,0.1); border-radius: 8px; margin-bottom: 8px; overflow: hidden; }
.dropdown-header { padding: 12px; display: flex; justify-content: space-between; cursor: pointer; font-size: 13px; font-weight: 600; }
.dropdown-arrow { font-size: 9px; transition: transform 0.2s; opacity: 0.5; }
.dropdown-arrow._open { transform: rotate(180deg); }
.dropdown-content { padding: 8px; }
</style>