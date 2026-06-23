<template>
  <div class="map-controls" :class="`_${theme}`">
    <button class="map-ctrl-btn" @click="zoomIn" title="Увеличить">
      <span class="ctrl-icon">+</span>
    </button>
    <div class="map-ctrl-divider" />
    <button class="map-ctrl-btn" @click="zoomOut" title="Уменьшить">
      <span class="ctrl-icon">−</span>
    </button>
  </div>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme'
import { inject } from 'vue'

const props = defineProps({
  map: {
    type: Object,
    default: null
  }
})

const { theme } = useTheme()

const zoomIn = () => {
  // Используем props.map
  if (props.map && typeof props.map.zoomIn === 'function') {
    props.map.zoomIn({ duration: 300 })
  }
}

const zoomOut = () => {
  if (props.map && typeof props.map.zoomOut === 'function') {
    props.map.zoomOut({ duration: 300 })
  }
}
</script>

<style scoped lang="scss">
.map-controls {
  position: absolute;
  top: 20px;
  right: 20px;
  z-index: 100;
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 36px;
  height: fit-content;
  border-radius: 10px;
  overflow: hidden;
  transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;

  &._dark {
    background: #1e1e24;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);

    .map-ctrl-btn {
      color: #ffffff;
      &:hover { background: rgba(255, 255, 255, 0.08); }
      &:active { background: rgba(255, 255, 255, 0.15); }
    }
    .map-ctrl-divider { background: rgba(255, 255, 255, 0.08); }
  }

  &._light {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.08);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);

    .map-ctrl-btn {
      color: #333333;
      &:hover { background: rgba(0, 0, 0, 0.05); }
      &:active { background: rgba(0, 0, 0, 0.1); }
    }
    .map-ctrl-divider { background: rgba(0, 0, 0, 0.08); }
  }
}

.map-ctrl-btn {
  width: 36px;
  height: 36px;
  background: transparent;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.15s ease;
  padding: 0;
  font-family: Arial, sans-serif;
}

.ctrl-icon {
  font-size: 22px;
  font-weight: 300;
  line-height: 1;
  user-select: none;
  display: flex;
  align-items: center;
  justify-content: center;
}

.map-ctrl-divider {
  width: 100%;
  height: 1px;
}
</style>