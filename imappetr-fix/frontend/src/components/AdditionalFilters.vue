<template>
  <div class="additional-filters-wrapper">
    <button
      class="filter_btn"
      :class="{ '_active': mapStore.isWebPainted }"
      @click="mapStore.updateWebPainted(!mapStore.isWebPainted)"
    >
      <span class="item-dot" :class="{ '_on': mapStore.isWebPainted }"></span>
      Покрытие сети
    </button>

    <button
      class="filter_btn"
      :class="{ '_active': mapStore.isLinePainted }"
      @click="mapStore.updateLinePainted(!mapStore.isLinePainted)"
    >
      <span class="item-dot" :class="{ '_on': mapStore.isLinePainted }"></span>
      Линии оптоволокна
    </button>

    <button
      class="filter_btn"
      :class="{ '_active': mapStore.isVillLinesPainted }"
      @click="mapStore.updateVillLinesPainted(!mapStore.isVillLinesPainted)"
    >
      <span class="item-dot" :class="{ '_on': mapStore.isVillLinesPainted }"></span>
      Линии дорог
    </button>
  </div>
</template>

<script setup>
import { useMapStore } from '@/stores/mapStore'

const mapStore = useMapStore()
</script>

<style lang="scss" scoped>
.additional-filters-wrapper {
  display: flex;
  flex-direction: column;
  gap: 3px;
  padding: 0;
}

.filter_btn {
  width: 100%;
  text-align: left;
  border: 1px solid transparent;
  background: transparent;
  padding: 11px 12px;
  cursor: pointer;
  font-size: 13px;
  font-weight: 500;
  border-radius: 8px;
  transition: all 0.18s;
  display: flex;
  align-items: center;
  gap: 9px;

  .sidebar-filters._dark & {
    color: #e5e5e7;
    background: rgba(255,255,255,0.04);
    border-color: rgba(255,255,255,0.06);
    &:hover { background: rgba(255,255,255,0.06); }
    &._active {
      border-color: rgba(15,196,241,0.3);
      background: rgba(255,255,255,0.06);
    }
  }
  .sidebar-filters._light & {
    color: #333;
    background: #fff;
    border-color: rgba(0,0,0,0.07);
    &:hover { background: rgba(0,0,0,0.02); }
    &._active {
      border-color: rgba(0,123,255,0.25);
      background: #fdfdff;
    }
  }
}

.item-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
  transition: all 0.15s;

  .sidebar-filters._dark & { background: rgba(255,255,255,0.2); }
  .sidebar-filters._light & { background: rgba(0,0,0,0.15); }

  &._on {
    .sidebar-filters._dark & { background: #0fc4f1; box-shadow: 0 0 6px rgba(15,196,241,0.5); }
    .sidebar-filters._light & { background: #007bff; box-shadow: 0 0 6px rgba(0,123,255,0.4); }
  }
}
</style>