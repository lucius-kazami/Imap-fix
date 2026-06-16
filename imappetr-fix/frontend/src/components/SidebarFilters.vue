<template>
  <aside class="sidebar-filters" :class="`_${theme}`">

    <div class="sidebar-header">
      <h3 class="sidebar-title"></h3>
    </div>
    <button class="history-btn" @click="getHistory">История развития</button>

    <Transition name="fade">
      <div v-if="filtersStore.finalVillages.length > 0" class="results-badge">
        <span class="results-num">{{ filtersStore.finalVillages.length }}</span>
        <span class="results-lbl">Населённых пунктов</span>
      </div>
    </Transition>

    <div class="dropdowns-list">
      <!-- Типы подключений -->
      <FilterDropdown title="Типы подключений и провайдеры">
        <TypeConnectFilters />
      </FilterDropdown>

      <!-- Другие фильтры: планы / АМС / население -->
      <FilterDropdown title="Другие фильтры">
      <button v-if="filtersStore.hasActiveFilters" class="clear-all-btn" @click="filtersStore.clearAll">Очистить</button>
        <div class="level-list">
          <div
            v-for="filter in filtersStore.mainFilters"
            :key="filter.key"
            class="level1-item"
            :class="{ '_active': filtersStore.selectedPlan === filter.key }"
          >
            <div class="level1-header" @click="filtersStore.selectPlan(filter.key)">
              <div class="level1-left">
                <span class="level1-dot" :class="{ '_on': filtersStore.selectedPlan === filter.key }"></span>
                <span class="level1-name">{{ filter.label }}</span>
                <span v-if="filtersStore.selectedPlan === filter.key" class="level-count">
                  {{ filtersStore.getVillagesForFilter(filter.key).length }}
                </span>
              </div>
              <span
                v-if="filtersStore.isPlanFilter(filter.key) || filtersStore.isAmsFilter(filter.key)"
                class="level-arrow"
                :class="{ '_open': filtersStore.selectedPlan === filter.key }"
              >▼</span>
            </div>

            <!-- ПЛАН: уровень 2 — типы подключений -->
          <Transition name="expand">
            <div v-if="filtersStore.selectedPlan === filter.key && filtersStore.isPlanFilter(filter.key)" class="level2-body">

              <div v-if="filtersStore.getConnTypesForPlan(filter.key).length === 0" class="empty-msg">
                Нет запланированных подключений
              </div>

              <div
                v-for="connType in filtersStore.getConnTypesForPlan(filter.key)"
                :key="connType"
                class="level2-item"
                :class="{ '_active': filtersStore.selectedConnType === connType }"
              >
                <div
                  class="level2-header"
                  @click="filtersStore.isSimpleConnType(connType)
                    ? filtersStore.selectSimpleConnType(connType)
                    : filtersStore.selectConnType(connType)"
                >
                  <div class="level2-left">
                    <span class="level2-dot" :class="{ '_on': filtersStore.selectedConnType === connType }"></span>
                    <span class="level2-name">{{ connType }}</span>
                    <span v-if="filtersStore.selectedConnType === connType" class="level-count">
                      {{ filtersStore.getVillagesForConnType(filter.key, connType).length }}
                    </span>
                  </div>
                  <span
                    v-if="!filtersStore.isSimpleConnType(connType)"
                    class="level-arrow _small"
                    :class="{ '_open': filtersStore.selectedConnType === connType }"
                  >▼</span>
                </div>

                <!-- уровень 3 — провайдеры (только для не-простых типов) -->
                <Transition name="expand">
                  <div
                    v-if="filtersStore.selectedConnType === connType && !filtersStore.isSimpleConnType(connType)"
                    class="level3-body"
                  >
                    <div v-if="filtersStore.getProvidersForConnType(filter.key, connType).length === 0" class="empty-msg _small">
                      Нет провайдеров
                    </div>

                    <div
                      v-if="filtersStore.getProvidersForConnType(filter.key, connType).length > 0"
                      class="level3-item _all"
                      :class="{ '_active': filtersStore.selectedProvider === '__all__' }"
                      @click="filtersStore.selectProvider('__all__')"
                    >
                      <span class="level3-dot" :class="{ '_on': filtersStore.selectedProvider === '__all__' }"></span>
                      <span>Все провайдеры</span>
                      <span class="level-count _inline">
                        {{ filtersStore.getVillagesForConnType(filter.key, connType).length }}
                      </span>
                    </div>

                    <div
                      v-for="prov in filtersStore.getProvidersForConnType(filter.key, connType)"
                      :key="prov"
                      class="level3-item"
                      :class="{ '_active': filtersStore.selectedProvider === prov }"
                      @click="filtersStore.selectProvider(prov)"
                    >
                      <span class="level3-dot" :class="{ '_on': filtersStore.selectedProvider === prov }"></span>
                      <span>{{ prov }}</span>
                      <span class="level-count _inline">
                        {{ filtersStore.getVillagesForProvider(filter.key, connType, prov).length }}
                      </span>
                    </div>
                  </div>
                </Transition>

              </div><!-- /level2-item -->

            </div>
          </Transition>

            <!-- АМС: уровень 2 — провайдеры АМС -->
            <Transition name="expand">
              <div v-if="filtersStore.selectedPlan === filter.key && filtersStore.isAmsFilter(filter.key)" class="level2-body">

                <div v-if="filtersStore.getAmsProviders().length === 0" class="empty-msg">
                  Нет данных об АМС
                </div>

                <div
                  v-if="filtersStore.getAmsProviders().length > 0"
                  class="level3-item _all"
                  :class="{ '_active': !filtersStore.selectedAmsProvider }"
                  @click="filtersStore.clearAmsProvider()"
                >
                  <span class="level3-dot" :class="{ '_on': !filtersStore.selectedAmsProvider }"></span>
                  <span>Все провайдеры</span>
                  <span class="level-count _inline">
                    {{ filtersStore.getVillagesForFilter('ams').length }}
                  </span>
                </div>

                <div
                  v-for="prov in filtersStore.getAmsProviders()"
                  :key="prov"
                  class="level3-item"
                  :class="{ '_active': filtersStore.selectedAmsProvider === prov }"
                  @click="filtersStore.selectAmsProvider(prov)"
                >
                  <span class="level3-dot" :class="{ '_on': filtersStore.selectedAmsProvider === prov }"></span>
                  <span>{{ prov }}</span>
                  <span class="level-count _inline">
                    {{ filtersStore.getVillagesForAmsProvider(prov).length }}
                  </span>
                </div>

              </div>
            </Transition>

          </div>
        </div>

        <!-- СПИСОК ДЕРЕВЕНЬ -->
        <Transition name="slide-down">
          <div v-if="filtersStore.finalVillages.length > 0" class="villages-panel">
            <div class="villages-panel-header">Населённые пункты</div>
            <div class="villages-scroll">
              <div
                v-for="village in filtersStore.finalVillages"
                :key="getKey(village)"
                class="village-row"
                :class="{ '_selected': filtersStore.selectedVillageKey === getKey(village) }"
                @click="onVillageClick(village)"
              >
                <div class="village-row-top">
                  <span class="village-row-name">{{ village.properties?.hintContent || 'Без названия' }}</span>
                  <span v-if="village.properties?.people" class="village-row-people">
                    {{ village.properties.people }} чел.
                  </span>
                </div>
                <Transition name="expand">
                  <div v-if="filtersStore.selectedVillageKey === getKey(village)" class="village-row-details">
                    <div v-if="village.properties?.typeConnect" class="vd-row">
                      <span class="vd-label">Подключения</span>
                      <span class="vd-val">{{ village.properties.typeConnect }}</span>
                    </div>
                    <div v-if="village.properties?.providers" class="vd-row">
                      <span class="vd-label">Провайдеры</span>
                      <span class="vd-val">{{ village.properties.providers }}</span>
                    </div>
                    <div v-if="getAmsDisplay(village)" class="vd-row">
                      <span class="vd-label">АМС</span>
                      <span class="vd-val">{{ getAmsDisplay(village) }}</span>
                    </div>
                    <div v-if="village.properties?.region" class="vd-row">
                      <span class="vd-label">Район</span>
                      <span class="vd-val">{{ village.properties.region }}</span>
                    </div>
                    <div v-if="getCoords(village)" class="vd-row">
                      <span class="vd-label">Координаты</span>
                      <span class="vd-val vd-coords">{{ getCoords(village) }}</span>
                    </div>
                  </div>
                </Transition>
              </div>
            </div>
          </div>
        </Transition>
      </FilterDropdown>

      <!-- Дополнительно -->
      <FilterDropdown title="Дополнительно">
        <AdditionalFilters />
      </FilterDropdown>

    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue'
import { useMapStore } from '@/stores/mapStore'
import { useFiltersStore } from '@/stores/filters'
import { useTheme } from '@/composables/useTheme'
import FilterDropdown from '@/components/FilterDropdown.vue'
import TypeConnectFilters from '@/components/TypeConnectFilters.vue'
import AdditionalFilters from '@/components/AdditionalFilters.vue'

const mapStore = useMapStore()
const filtersStore = useFiltersStore()
const { theme } = useTheme()
const isAdditionalActive = computed(() =>
  mapStore.isWebPainted || mapStore.isLinePainted || mapStore.isVillLinesPainted
)

const getKey = (v) => {
  if (v.properties?.kato) return String(v.properties.kato)
  const coords = v.geometry?.coordinates
  return coords ? `v-${coords.join('-')}` : `v-${Math.random()}`
}

const getCoords = (v) => {
  const c = v.geometry?.coordinates
  if (!c || c.length < 2) return null
  const lat = parseFloat(c[0])
  const lng = parseFloat(c[1])
  if (isNaN(lat) || isNaN(lng)) return null
  return `${lat.toFixed(5)}, ${lng.toFixed(5)}`
}

const getAmsDisplay = (village) => {
  const raw = village.properties?.ams ?? village.properties?.AMS
  if (!raw) return null
  if (Array.isArray(raw)) return raw.filter(Boolean).join('; ')
  return typeof raw === 'string' && raw.trim() ? raw.trim() : null
}

const onVillageClick = (village) => {
  const key = getKey(village)
  if (filtersStore.selectedVillageKey === key) {
    filtersStore.selectedVillageKey = null
    document.querySelectorAll('.maplibregl-popup').forEach(p => p.remove())
    return
  }
  filtersStore.selectedVillageKey = key
  document.querySelectorAll('.maplibregl-popup').forEach(p => p.remove())

  const c = village.geometry?.coordinates
  if (!c || c.length < 2) return
  const lat = parseFloat(c[0]); const lng = parseFloat(c[1])
  if (isNaN(lat) || isNaN(lng)) return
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

const getHistory = () => {
  mapStore.updateIsAllNewHistory(!mapStore.isAllNewHistory)
}
</script>

<style lang="scss" scoped>
.sidebar-filters {
  position: absolute;
  top: 0; left: 0;
  width: 300px; bottom: 0;
  z-index: 999;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
  transition: background 0.3s ease;
  &::-webkit-scrollbar { width: 4px; }
  &._dark {
    background: #1a1a22;
    border-right: 1px solid rgba(255,255,255,0.06);
    &::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); }
  }
  &._light {
    background: #f7f8fa;
    border-right: 1px solid rgba(0,0,0,0.08);
    &::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); }
  }
}

.sidebar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 16px 12px;
  flex-shrink: 0;
}
.sidebar-title {
  margin: 0;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  ._dark & { color: rgba(255,255,255,0.35); }
  ._light & { color: rgba(0,0,0,0.38); }
}
.clear-all-btn {
  background: none; border: none; cursor: pointer;
  font-size: 12px; font-weight: 500;
  padding: 4px 8px; border-radius: 4px; transition: all 0.15s;
  ._dark & { color: #ff6b7a; &:hover { background: rgba(255,107,122,0.1); } }
  ._light & { color: #dc3545; &:hover { background: rgba(220,53,69,0.08); } }
}

.history-btn {
  display: flex; align-items: center; justify-content: center; gap: 8px;
  margin: 0 12px 12px; padding: 10px 14px;
  font-size: 13px; font-weight: 600; border: none; border-radius: 8px;
  cursor: pointer; transition: all 0.2s ease;
  ._dark & {
    background: linear-gradient(135deg, #0fc4f1 0%, #0a9dc2 100%);
    color: #ffffff; box-shadow: 0 2px 8px rgba(15,196,241,0.2);
    &:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(15,196,241,0.3); }
    &:active { transform: translateY(0); }
  }
  ._light & {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: #ffffff; box-shadow: 0 2px 8px rgba(0,123,255,0.2);
    &:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,123,255,0.3); }
    &:active { transform: translateY(0); }
  }
}
.history-icon { flex-shrink: 0; }

.results-badge {
  margin: 0 12px 10px; padding: 8px 14px; border-radius: 8px;
  display: flex; align-items: baseline; gap: 6px;
  ._dark & { background: rgba(15,196,241,0.1); border: 1px solid rgba(15,196,241,0.2); }
  ._light & { background: rgba(0,123,255,0.06); border: 1px solid rgba(0,123,255,0.15); }
}
.results-num {
  font-size: 20px; font-weight: 700;
  ._dark & { color: #0fc4f1; } ._light & { color: #007bff; }
}
.results-lbl {
  font-size: 12px;
  ._dark & { color: rgba(255,255,255,0.45); } ._light & { color: rgba(0,0,0,0.45); }
}

.dropdowns-list {
  padding: 0 8px;
  flex-shrink: 0;
}

.level-list {
  display: flex; flex-direction: column; gap: 3px;
}
.level1-item {
  border-radius: 8px; overflow: hidden; transition: all 0.18s;
  ._dark & {
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);
    &._active { border-color: rgba(15,196,241,0.3); background: rgba(255,255,255,0.06); }
  }
  ._light & {
    background: #fff; border: 1px solid rgba(0,0,0,0.07);
    &._active { border-color: rgba(0,123,255,0.25); background: #fdfdff; }
  }
}
.level1-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 11px 12px; cursor: pointer; user-select: none; transition: background 0.12s;
  ._dark & { &:hover { background: rgba(255,255,255,0.03); } }
  ._light & { &:hover { background: rgba(0,0,0,0.02); } }
}
.level1-left { display: flex; align-items: center; gap: 9px; }
.level1-dot {
  width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; transition: all 0.15s;
  ._dark & { background: rgba(255,255,255,0.2); }
  ._light & { background: rgba(0,0,0,0.15); }
  &._on {
    ._dark & { background: #0fc4f1; box-shadow: 0 0 6px rgba(15,196,241,0.5); }
    ._light & { background: #007bff; box-shadow: 0 0 6px rgba(0,123,255,0.4); }
  }
}
.level1-name {
  font-size: 13px; font-weight: 500;
  ._dark & { color: #e5e5e7; } ._light & { color: #333; }
}
.level-count {
  font-size: 10px; font-weight: 600; padding: 1px 6px; border-radius: 10px;
  ._dark & { background: rgba(15,196,241,0.15); color: #0fc4f1; }
  ._light & { background: rgba(0,123,255,0.1); color: #007bff; }
  &._inline { margin-left: auto; }
}
.level-arrow {
  font-size: 9px; opacity: 0.35; transition: transform 0.2s, opacity 0.2s; flex-shrink: 0;
  &._open { transform: rotate(180deg); opacity: 0.8; }
  &._small { font-size: 8px; }
}

.level2-body {
  padding: 4px 8px 8px; display: flex; flex-direction: column; gap: 3px;
}
.level2-item {
  border-radius: 6px; overflow: hidden;
  ._dark & {
    background: rgba(0,0,0,0.15); border: 1px solid rgba(255,255,255,0.04);
    &._active { border-color: rgba(15,196,241,0.2); }
  }
  ._light & {
    background: rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.05);
    &._active { border-color: rgba(0,123,255,0.15); }
  }
}
.level2-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 8px 10px; cursor: pointer; transition: background 0.12s;
  ._dark & { &:hover { background: rgba(255,255,255,0.04); } }
  ._light & { &:hover { background: rgba(0,0,0,0.03); } }
}
.level2-left { display: flex; align-items: center; gap: 8px; }
.level2-dot {
  width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0;
  ._dark & { background: rgba(255,255,255,0.15); }
  ._light & { background: rgba(0,0,0,0.12); }
  &._on { ._dark & { background: #0fc4f1; } ._light & { background: #007bff; } }
}
.level2-name {
  font-size: 12.5px;
  ._dark & { color: rgba(255,255,255,0.75); } ._light & { color: #444; }
}

.level3-body {
  padding: 3px 8px 8px 22px;
  display: flex; flex-direction: column; gap: 2px;
}
.level3-item {
  display: flex; align-items: center; gap: 8px;
  padding: 6px 8px; border-radius: 5px; cursor: pointer;
  font-size: 12px; transition: background 0.12s; border: 1px solid transparent;
  ._dark & {
    color: rgba(255,255,255,0.6);
    &:hover { background: rgba(255,255,255,0.05); }
    &._active { background: rgba(15,196,241,0.1); border-color: rgba(15,196,241,0.2); color: #0fc4f1; font-weight: 500; }
    &._all { color: rgba(255,255,255,0.45); font-style: italic; }
  }
  ._light & {
    color: #555;
    &:hover { background: rgba(0,0,0,0.03); }
    &._active { background: rgba(0,123,255,0.07); border-color: rgba(0,123,255,0.15); color: #007bff; font-weight: 500; }
    &._all { color: rgba(0,0,0,0.4); font-style: italic; }
  }
}
.level3-dot {
  width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0;
  ._dark & { background: rgba(255,255,255,0.12); }
  ._light & { background: rgba(0,0,0,0.1); }
  &._on { ._dark & { background: #0fc4f1; } ._light & { background: #007bff; } }
}
.empty-msg {
  padding: 8px 10px; font-size: 12px; font-style: italic;
  ._dark & { color: rgba(255,255,255,0.25); } ._light & { color: rgba(0,0,0,0.3); }
  &._small { padding: 4px 8px; font-size: 11px; }
}

.villages-panel {
  margin: 10px 8px 16px; border-radius: 8px; overflow: hidden; flex-shrink: 0;
  ._dark & { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); }
  ._light & { background: #fff; border: 1px solid rgba(0,0,0,0.07); }
}
.villages-panel-header {
  padding: 9px 12px 7px; font-size: 10px; font-weight: 700;
  text-transform: uppercase; letter-spacing: 0.07em; border-bottom: 1px solid;
  ._dark & { color: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.06); }
  ._light & { color: rgba(0,0,0,0.3); border-color: rgba(0,0,0,0.06); }
}
.villages-scroll { max-height: 360px; overflow-y: auto; }

.village-row {
  padding: 9px 12px; cursor: pointer; border-bottom: 1px solid; transition: background 0.12s;
  ._dark & {
    border-color: rgba(255,255,255,0.04);
    &:hover { background: rgba(255,255,255,0.04); }
    &._selected { background: rgba(15,196,241,0.08); }
    &:last-child { border-bottom: none; }
  }
  ._light & {
    border-color: rgba(0,0,0,0.04);
    &:hover { background: rgba(0,0,0,0.02); }
    &._selected { background: rgba(0,123,255,0.05); }
    &:last-child { border-bottom: none; }
  }
}
.village-row-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
.village-row-name {
  font-size: 13px; font-weight: 500;
  ._dark & { color: #e5e5e7; } ._light & { color: #333; }
}
.village-row-people {
  font-size: 11px; white-space: nowrap;
  ._dark & { color: rgba(255,255,255,0.3); } ._light & { color: rgba(0,0,0,0.35); }
}
.village-row-details { margin-top: 8px; display: flex; flex-direction: column; gap: 5px; }
.vd-row { display: flex; flex-direction: column; gap: 1px; }
.vd-label {
  font-size: 10px; text-transform: uppercase; letter-spacing: 0.04em;
  ._dark & { color: rgba(255,255,255,0.28); } ._light & { color: rgba(0,0,0,0.32); }
}
.vd-val {
  font-size: 12px; line-height: 1.4;
  ._dark & { color: rgba(255,255,255,0.7); } ._light & { color: #444; }
}
.vd-coords {
  font-family: monospace; font-size: 11px;
  ._dark & { color: #0fc4f1; } ._light & { color: #007bff; }
}

.expand-enter-active, .expand-leave-active { transition: opacity 0.18s, transform 0.18s; }
.expand-enter-from, .expand-leave-to { opacity: 0; transform: translateY(-5px); }
.slide-down-enter-active, .slide-down-leave-active { transition: opacity 0.22s, transform 0.22s; }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-8px); }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>