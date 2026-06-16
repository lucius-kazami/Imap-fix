<template>
  <div class="filter-content">
    <ul class="list_of_filters">
      <button class="filter_btn clear-btn" @click="clearProviders">Очистить</button>
      <li v-for="item in providerNames" :key="item" class="connections_element">
        <button
          class="filter_btn"
          :class="{ 'selected-connections-element': selectedProviders.includes(item) }"
          @click="toggleProv(item)"
        >
          {{ item }}
        </button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { useMapStore } from '@/stores/mapStore'
import { useFiltersStore } from '@/stores/combinedFiltersStore'

const mapStore = useMapStore()
const filtersStore = useFiltersStore()
const { selectedProviders, toggleProvider, clearProviders: clearProvs } = filtersStore

// Чистые имена без префиксов 2G/3G/4G
const providerNames = [
  'Beeline',
  'Kcell',
  'Tele2/Altel',
  'ВОЛС ТТК',
  'ВОЛС КТ',
  'ВОЛС',
  'Радиосвязь CDMA/EVDO',
  'Спутник',
]

const toggleProv = (item) => {
  toggleProvider(item)
  applyFilters()
}

const clearProviders = () => {
  clearProvs()
  applyFilters()
}

const applyFilters = () => filtersStore.applyFilters(mapStore)
</script>

<style lang="scss" scoped>
.filter-content { width: 100%; }

.list_of_filters {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.connections_element { display: block; }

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

  &::before {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
    transition: all 0.15s;
  }

  .sidebar-filters._dark & {
    color: #e5e5e7;
    background: rgba(255,255,255,0.04);
    border-color: rgba(255,255,255,0.06);
    &::before { background: rgba(255,255,255,0.2); }
    &:hover { background: rgba(255,255,255,0.06); }
  }
  .sidebar-filters._light & {
    color: #333;
    background: #fff;
    border-color: rgba(0,0,0,0.07);
    &::before { background: rgba(0,0,0,0.15); }
    &:hover { background: rgba(0,0,0,0.02); }
  }

  &.selected-connections-element {
    .sidebar-filters._dark & {
      border-color: rgba(15,196,241,0.3);
      background: rgba(255,255,255,0.06);
      color: #e5e5e7;
      &::before { background: #0fc4f1; box-shadow: 0 0 6px rgba(15,196,241,0.5); }
    }
    .sidebar-filters._light & {
      border-color: rgba(0,123,255,0.25);
      background: #fdfdff;
      color: #333;
      &::before { background: #007bff; box-shadow: 0 0 6px rgba(0,123,255,0.4); }
    }
  }
}

.clear-btn {
  font-size: 12px;
  font-weight: 500;
  border-radius: 4px;
  padding: 4px 8px;
  margin-bottom: 4px;
  background: none !important;
  border: none !important;

  &::before { display: none; }

  .sidebar-filters._dark & {
    color: #ff6b7a;
    &:hover { background: rgba(255,107,122,0.1) !important; }
  }
  .sidebar-filters._light & {
    color: #dc3545;
    &:hover { background: rgba(220,53,69,0.08) !important; }
  }
}
</style>