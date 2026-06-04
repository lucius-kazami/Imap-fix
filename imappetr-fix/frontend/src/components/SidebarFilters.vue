<template>
  <aside class="sidebar-filters" :class="[{ '_open': isOpen }, `_${theme}`]">
    <div class="sidebar-body">
      <div class="filter-group">
        <div class="group-header">
          <h4 class="filter-group-title">Другие фильтры</h4>
          <button class="group-clear-btn" @click="clearDifferentConnections">Очистить</button>
        </div>

        <div class="accordion-list">
          <div
            v-for="item in filtersStore.listBoxDifferentFilters"
            :key="item"
            class="village-accordion"
            :class="{ '_selected': expandedItem === item }"
          >
            <!-- Заголовок фильтра — один клик раскрывает И активирует -->
            <div class="village-row-header" @click="handleFilterAndExpand(item)">
              <span class="village-btn-name" :class="{ '_active-text': isDifferentFilterSelected(item) }">
                {{ item }}
              </span>
              <span class="village-row-arrow" :class="{ '_rotated': expandedItem === item }">▼</span>
            </div>

            <!-- Содержимое аккордеона -->
            <Transition name="expand">
              <div v-if="expandedItem === item" class="village-detail-body">

                <div v-if="isLoading" class="villages-loading">Загрузка...</div>

                <div v-else-if="getVillagesForFilter(item).length === 0" class="villages-empty">
                  Нет населённых пунктов
                </div>

                <div v-else>
                  <div class="villages-count">
                    Найдено: {{ getVillagesForFilter(item).length }} нас. пунктов
                  </div>

                  <div
                    v-for="village in getVillagesForFilter(item)"
                    :key="getVillageKey(village)"
                    class="village-accordion"
                    :class="{ '_selected': selectedVillage === getVillageKey(village) }"
                  >
                    <div class="village-row-header" @click="selectVillage(village)">
                      <span class="village-btn-name">{{ village.properties?.hintContent || 'Без названия' }}</span>
                      <span class="village-btn-meta" v-if="village.properties?.people">
                        {{ village.properties.people }} чел.
                      </span>
                      <span class="village-row-arrow" :class="{ '_rotated': selectedVillage === getVillageKey(village) }">▼</span>
                    </div>

                    <Transition name="expand">
                      <div v-if="selectedVillage === getVillageKey(village)" class="village-detail-body _inner">

                        <div v-if="village.properties?.typeConnect" class="detail-row">
                          <span class="detail-label">Подключения</span>
                          <span class="detail-value">{{ village.properties.typeConnect }}</span>
                        </div>

                        <div v-if="village.properties?.providers" class="detail-row">
                          <span class="detail-label">Провайдеры</span>
                          <span class="detail-value">{{ village.properties.providers }}</span>
                        </div>

                        <div v-if="village.properties?.region" class="detail-row">
                          <span class="detail-label">Район</span>
                          <span class="detail-value">{{ village.properties.region }}</span>
                        </div>

                        <div v-if="village.properties?.people" class="detail-row">
                          <span class="detail-label">Население</span>
                          <span class="detail-value">{{ village.properties.people }} чел.</span>
                        </div>

                        <div v-if="getPlanForVillage(item, village)" class="detail-row">
                          <span class="detail-label">{{ item }}</span>
                          <span class="detail-value">{{ getPlanForVillage(item, village) }}</span>
                        </div>

                        <div v-if="village.properties?.comment" class="detail-row">
                          <span class="detail-label">Комментарий</span>
                          <span class="detail-value detail-comment">{{ village.properties.comment }}</span>
                        </div>

                        <div v-if="getCoords(village)" class="detail-row">
                          <span class="detail-label">Координаты</span>
                          <span class="detail-value detail-coords">{{ getCoords(village) }}</span>
                        </div>

                      </div>
                    </Transition>
                  </div>
                </div>

              </div>
            </Transition>
          </div>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, toRaw, computed } from 'vue'
import { useMapStore } from '@/stores/mapStore'
import { useHeaderStore } from '@/stores/headerStore'
import { useFiltersStore } from '@/stores/filters'
import { useTheme } from '@/composables/useTheme'

const mapStore = useMapStore()
const headerStore = useHeaderStore()
const filtersStore = useFiltersStore()
const isOpen = ref(true)
const { theme } = useTheme()

const expandedItem = ref(null)
const selectedVillage = ref(null)  // ключ выбранной деревни
const activeVillage = ref(null)    // объект выбранной деревни
const activeFilter = ref(null)     // активный фильтр для getActivePlan

const isLoading = computed(() => !mapStore.allVillages || mapStore.allVillages.length === 0)

// Уникальный ключ деревни
const getVillageKey = (village) => {
  return village.properties?.hintContent || JSON.stringify(village.geometry?.coordinates)
}

// Координаты деревни в читаемом виде
const getCoords = (village) => {
  const coords = village.geometry?.coordinates
  if (!coords || !Array.isArray(coords) || coords.length < 2) return null
  
  // После fixGeoJsonCoordinates координаты уже в формате [lng, lat]
  const first = parseFloat(coords[0])
  const second = parseFloat(coords[1])
  
  // Та же логика что и в поиске хедера
  let lat, lng
  if (first < second) {
    lng = second; lat = first
  } else {
    lng = first; lat = second
  }
  
  return `${lat.toFixed(6)}, ${lng.toFixed(6)}`
}

// Фильтрация деревень по типу фильтра
const getVillagesForFilter = (filterName) => {
  const villages = mapStore.allVillages || []
  return villages.filter(village => {
    const props = village.properties
    if (!props) return false
    if (filterName === 'План на 2022 год') return Array.isArray(props.plans) && props.plans.length > 0
    if (filterName === 'План на 2023 год') return Array.isArray(props.plans2023) && props.plans2023.length > 0
    if (filterName === 'План на 2024 год') return Array.isArray(props.plans2024) && props.plans2024.length > 0
    if (filterName === 'AMC') return Array.isArray(props.ams) && props.ams.length > 0
    if (filterName === 'Меньше 250 человек') return Number(props.people) < 250
    if (filterName === 'Больше 250 человек') return Number(props.people) >= 250
    return false
  })
}

// План активной деревни
const getPlanForVillage = (filterName, village) => {
  const props = village.properties
  if (!props) return null
  if (filterName === 'План на 2022 год' && Array.isArray(props.plans)) return props.plans.join(', ')
  if (filterName === 'План на 2023 год' && Array.isArray(props.plans2023)) return props.plans2023.join(', ')
  if (filterName === 'План на 2024 год' && Array.isArray(props.plans2024)) return props.plans2024.join(', ')
  if (filterName === 'AMC' && Array.isArray(props.ams)) return props.ams.join(', ')
  return null
}

const closeMapPopups = () => {
  document.querySelectorAll('.maplibregl-popup').forEach(p => p.remove())
}

// Клик по деревне — раскрыть инфо И полететь на карту
const selectVillage = (village) => {
  const key = getVillageKey(village)
  if (selectedVillage.value === key) {
    selectedVillage.value = null
    activeVillage.value = null
    closeMapPopups()
    return
  }
  closeMapPopups()
  selectedVillage.value = key
  activeVillage.value = village
  activeFilter.value = expandedItem.value

  // Летим на карту
  const coords = village.geometry?.coordinates
  if (!coords || coords.length < 2) return
  const first = parseFloat(coords[0])
  const second = parseFloat(coords[1])
  let lat, lng
  if (first < second) { lng = second; lat = first } else { lng = first; lat = second }

  mapStore.searchQueryResult = null
  setTimeout(() => {
    mapStore.updateSearchQueryResult({
      coordinate: `${lat},${lng}`,
      properties: {
        hintContent: village.properties?.hintContent || '',
        balloonContentBody: village.properties?.balloonContentBody || '',
        kato: village.properties?.kato || ''
      },
      geometry: village.geometry
    })
  }, 50)
}

const closeDetail = () => {
  selectedVillage.value = null
  activeVillage.value = null
  activeFilter.value = null
  closeMapPopups()
}

const isDifferentFilterSelected = (item) => {
  return (headerStore.appliedDifferentFilters || []).includes(item)
}

// Клик по заголовку фильтра — раскрыть И применить фильтр
const handleFilterAndExpand = (item) => {
  // Раскрыть/закрыть аккордеон
  if (expandedItem.value === item) {
    expandedItem.value = null
    closeDetail()
  } else {
    expandedItem.value = item
    closeDetail()
  }

  // Применить/снять фильтр на карте
  const current = headerStore.appliedDifferentFilters
    ? [...toRaw(headerStore.appliedDifferentFilters)]
    : []
  const updatedFilters = current.includes(item)
    ? current.filter(f => f !== item)
    : [...current, item]
  headerStore.updateAppliedDifferentFilters(updatedFilters)
  mapStore.updateFilteredDifferentVillages(updatedFilters)
}

const toggleExpand = (item) => {
  expandedItem.value = expandedItem.value === item ? null : item
  // закрываем детальную панель при смене аккордеона
  closeDetail()
}

const clearDifferentConnections = () => {
  headerStore.updateAppliedDifferentFilters([])
  mapStore.updateFilteredDifferentVillages([])
  expandedItem.value = null
  closeDetail()
}
</script>

<style lang="scss" scoped>
// ---- КНОПКИ ДЕРЕВЕНЬ ----
.village-btn {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 12px;
  margin-bottom: 6px;
  border-radius: 7px;
  border: 1px solid transparent;
  cursor: pointer;
  text-align: left;
  transition: all 0.15s ease;
  background: transparent;

  .sidebar-filters._dark & {
    background: rgba(255,255,255,0.04);
    border-color: rgba(255,255,255,0.07);
    color: #e5e5e7;
    &:hover { background: rgba(255,255,255,0.09); border-color: rgba(15,196,241,0.3); }
    &._selected { background: rgba(15,196,241,0.15); border-color: #0fc4f1; color: #0fc4f1; }
  }

  .sidebar-filters._light & {
    background: #f5f5f7;
    border-color: rgba(0,0,0,0.07);
    color: #333;
    &:hover { background: #eaf4ff; border-color: rgba(0,123,255,0.3); }
    &._selected { background: rgba(0,123,255,0.1); border-color: #007bff; color: #007bff; }
  }
}

.village-btn-name {
  flex: 1;
  font-size: 13px;
  font-weight: 500;
}

.village-btn-meta {
  font-size: 11px;
  opacity: 0.6;
  white-space: nowrap;
}

.village-btn-arrow {
  font-size: 13px;
  opacity: 0.4;
  transition: opacity 0.15s, transform 0.15s;
  .village-btn:hover & { opacity: 1; transform: translateX(2px); }
}

// ---- ДЕТАЛЬНАЯ ПАНЕЛЬ ----
.village-detail-panel {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  border-radius: 12px 12px 0 0;
  padding: 16px;
  z-index: 10;
  max-height: 60%;
  overflow-y: auto;

  &._dark {
    background: #1e1e24;
    border-top: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 -4px 20px rgba(0,0,0,0.4);
  }
  &._light {
    background: #ffffff;
    border-top: 1px solid rgba(0,0,0,0.1);
    box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
  }
}

.detail-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
}

.detail-title {
  margin: 0;
  font-size: 15px;
  font-weight: 600;
  line-height: 1.3;
  flex: 1;
  padding-right: 10px;

  ._dark & { color: #0fc4f1; }
  ._light & { color: #007bff; }
}

.detail-close {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 16px;
  padding: 2px 6px;
  border-radius: 4px;
  line-height: 1;
  ._dark & { color: #aaa; &:hover { color: #fff; background: rgba(255,255,255,0.1); } }
  ._light & { color: #999; &:hover { color: #333; background: rgba(0,0,0,0.06); } }
}

.village-detail-body._inner {
  .sidebar-filters._dark & { background: rgba(0,0,0,0.15); }
  .sidebar-filters._light & { background: rgba(0,0,0,0.03); }
}

._active-text {
  ._dark & { color: #0fc4f1 !important; }
  ._light & { color: #007bff !important; }
}

.detail-body {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.detail-row {
  display: flex;
  flex-direction: column;
  gap: 2px;
  padding-bottom: 8px;
  border-bottom: 1px solid rgba(128,128,128,0.1);
  &:last-child { border-bottom: none; padding-bottom: 0; }
}

.detail-label {
  font-size: 11px;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  ._dark & { color: #888; }
  ._light & { color: #999; }
}

.detail-value {
  font-size: 13px;
  line-height: 1.5;
  ._dark & { color: #e5e5e7; }
  ._light & { color: #333; }
}

.detail-comment { font-style: italic; }

.detail-coords {
  font-family: monospace;
  font-size: 12px;
  ._dark & { color: #0fc4f1; }
  ._light & { color: #007bff; }
}

// ---- АНИМАЦИЯ ПАНЕЛИ ----
.slide-up-enter-active,
.slide-up-leave-active { transition: transform 0.25s ease, opacity 0.25s ease; }
.slide-up-enter-from,
.slide-up-leave-to { transform: translateY(100%); opacity: 0; }

// ---- СЧЁТЧИК И ПУСТЫЕ СОСТОЯНИЯ ----
.villages-count {
  font-size: 12px;
  margin-bottom: 10px;
  padding-bottom: 6px;
  border-bottom: 1px solid rgba(128,128,128,0.12);
  ._dark & { color: #666; }
  ._light & { color: #aaa; }
}

.villages-loading,
.villages-empty {
  font-size: 13px;
  padding: 8px 0;
  text-align: center;
  ._dark & { color: #666; }
  ._light & { color: #aaa; }
}

// ---- ВСЕ СТАРЫЕ СТИЛИ ----
.sidebar-filters {
  position: absolute;
  top: 0; left: 0;
  width: 350px; bottom: 0;
  z-index: 999;
  display: flex;
  flex-direction: column;
  padding: 20px;
  overflow-y: auto;
  transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
  &._closed { transform: translateX(-390px); }
}

.sidebar-filters._dark {
  background: #1e1e24; color: #ffffff;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 4px 25px rgba(0,0,0,0.4);
  .filter-group-title { color: #aaa; }
  .filter-chip {
    background: #2a2a32; color: #ffffff;
    border: 1px solid rgba(255,255,255,0.1);
    &:hover { background: #3a3a45; }
    &._active { background: #007bff !important; border-color: #007bff !important; color: #fff !important; font-weight: 600; }
  }
  .accordion-item {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.05);
    &._expanded { border-color: rgba(15,196,241,0.3); background: rgba(255,255,255,0.05); }
  }
  .accordion-content { background: #222229; border-top: 1px solid rgba(255,255,255,0.05); }
  .arrow-icon { color: #666; &:hover { color: #fff; } }
}

.sidebar-filters._light {
  background: #ffffff; color: #333333;
  border: 1px solid rgba(0,0,0,0.1);
  box-shadow: 0 4px 25px rgba(0,0,0,0.1);
  .filter-group-title { color: #666; }
  .filter-chip {
    background: #f5f5f7; color: #333333;
    border: 1px solid rgba(0,0,0,0.1);
    &:hover { background: #e8e8ec; }
    &._active { background: #007bff !important; border-color: #007bff !important; color: #fff !important; font-weight: 600; }
  }
  .accordion-item {
    background: rgba(0,0,0,0.02);
    border: 1px solid rgba(0,0,0,0.07);
    &._expanded { border-color: rgba(0,123,255,0.3); background: rgba(0,123,255,0.03); }
  }
  .accordion-content { background: #f9f9fb; border-top: 1px solid rgba(0,0,0,0.06); }
  .arrow-icon { color: #aaa; &:hover { color: #333; } }
}

.filter-group { margin-bottom: 20px; }
.group-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.filter-group-title { font-size: 14px; margin: 0; font-weight: 500; }
.group-clear-btn { background: none; border: none; color: #ff5a5a; cursor: pointer; font-size: 12px; padding: 0; &:hover { text-decoration: underline; } }
.accordion-list { display: flex; flex-direction: column; gap: 10px; }
.accordion-item { border-radius: 8px; overflow: hidden; transition: all 0.2s ease; &._expanded .arrow-icon { transform: rotate(180deg); color: #0fc4f1; } }
.accordion-trigger-wrapper { display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; gap: 8px; }
.filter-chip { flex: 1; text-align: left; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 13.5px; transition: all 0.2s ease; }
.arrow-icon { padding: 8px; font-size: 10px; cursor: pointer; transition: transform 0.2s ease, color 0.2s ease; user-select: none; }
.accordion-content { padding: 12px 14px 16px; }

// ---- АККОРДЕОН ДЕРЕВНИ ----
.village-accordion {
  margin-bottom: 6px;
  border-radius: 7px;
  overflow: hidden;
  border: 1px solid transparent;
  transition: border-color 0.15s ease;

  .sidebar-filters._dark & {
    background: rgba(255,255,255,0.04);
    border-color: rgba(255,255,255,0.07);
    &._selected { border-color: #0fc4f1; background: rgba(15,196,241,0.07); }
  }
  .sidebar-filters._light & {
    background: #f5f5f7;
    border-color: rgba(0,0,0,0.07);
    &._selected { border-color: #007bff; background: rgba(0,123,255,0.05); }
  }
}

.village-row-header {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 12px;
  cursor: pointer;
  transition: background 0.15s ease;

  .sidebar-filters._dark & {
    color: #e5e5e7;
    &:hover { background: rgba(255,255,255,0.05); }
    .village-accordion._selected & { color: #0fc4f1; }
  }
  .sidebar-filters._light & {
    color: #333;
    &:hover { background: rgba(0,0,0,0.04); }
    .village-accordion._selected & { color: #007bff; }
  }
}

.village-row-arrow {
  font-size: 9px;
  opacity: 0.4;
  transition: transform 0.2s ease, opacity 0.2s;
  flex-shrink: 0;

  &._rotated {
    transform: rotate(180deg);
    opacity: 1;
    color: #0fc4f1;
  }
}

.village-detail-body {
  padding: 10px 12px 14px;
  display: flex;
  flex-direction: column;
  gap: 8px;

  .sidebar-filters._dark & { border-top: 1px solid rgba(255,255,255,0.06); }
  .sidebar-filters._light & { border-top: 1px solid rgba(0,0,0,0.06); }
}

// ---- АНИМАЦИЯ РАСКРЫТИЯ ----
.expand-enter-active,
.expand-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.expand-enter-from,
.expand-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>