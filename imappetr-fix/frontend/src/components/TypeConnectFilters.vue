<template>
  <div class="filter-content">
    <ul class="list_of_filters">
      <button class="filter_btn clear-btn" @click="clearAll">Очистить</button>

      <!-- Типы подключений -->
      <li
        v-for="connType in connectionTypes"
        :key="connType.key"
        class="connections_element"
      >
        <button
          class="filter_btn"
          :class="{ 'selected-connections-element': isTypeSelected(connType.key) }"
          @click="toggleType(connType.key)"
        >
          {{ connType.label }}
        </button>

        <!-- Провайдеры этого типа — показываем если тип выбран -->
        <Transition name="expand">
          <ul v-if="isTypeSelected(connType.key) && connType.providers.length > 0" class="providers-list">
            <li
              v-for="prov in connType.providers"
              :key="prov.label"
              class="provider-item"
            >
              <button
                class="filter_btn provider-btn"
                :class="{ 'selected-connections-element': isProviderSelected(prov.label) }"
                @click.stop="toggleProvider(prov.label)"
              >
                {{ prov.label }}
              </button>
            </li>
          </ul>
        </Transition>
      </li>

      <!-- Нет подключений — всегда внизу -->
      <li class="connections_element">
        <button
          class="filter_btn"
          :class="{ 'selected-connections-element': isTypeSelected('no_connection') }"
          @click="toggleType('no_connection')"
        >
          Нет подключений
        </button>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useMapStore } from '@/stores/mapStore'

const mapStore = useMapStore()

const connectionTypes = [
  {
    key: '4G',
    label: '4G',
    typeKeyword: '4G',
    providers: [
      { label: 'Beeline',     keyword: '4G Beeline' },
      { label: 'Kcell',       keyword: '4G Kcell' },
      { label: 'Tele2/Altel', keyword: '4G Tele2/Altel' },
    ],
  },
  {
    key: '3G',
    label: '3G',
    typeKeyword: '3G',
    providers: [
      { label: 'Beeline',     keyword: '3G Beeline' },
      { label: 'Kcell',       keyword: '3G Kcell' },
      { label: 'Tele2/Altel', keyword: '3G Tele2/Altel' },
    ],
  },
  {
    key: '2G',
    label: '2G',
    typeKeyword: '2G',
    providers: [
      { label: 'Beeline',     keyword: '2G Beeline' },
      { label: 'Kcell',       keyword: '2G Kcell' },
      { label: 'Tele2/Altel', keyword: '2G Tele2/Altel' },
    ],
  },
  {
    key: 'VOLS_ADSL',
    label: 'ВОЛС/ADSL',
    typeKeyword: 'ВОЛС/ADSL',
    providers: [
      { label: 'ВОЛС ТТК',                      keyword: 'ВОЛС ТТК' },
      { label: 'ВОЛС КТ',                       keyword: 'ВОЛС КТ' },
      { label: 'ВОЛС',                           keyword: 'ВОЛС' },
      { label: 'ADSL (кабельное соединение, медь)', keyword: 'ADSL (кабельное соединение, медь)' },
    ],
  },
  {
    key: 'RADIO_SAT',
    label: 'Радио/Спутник',
    typeKeyword: 'Радио/Спутник',
    providers: [
      { label: 'Радиосвязь CDMA/EVDO', keyword: 'Радиосвязь CDMA/EVDO' },
      { label: 'Спутник',              keyword: 'Спутник' },
    ],
  },
]

const selectedTypes     = ref([])
const selectedProviders = ref([])

const isTypeSelected     = (key) => selectedTypes.value.includes(key)
const isProviderSelected = (prov) => selectedProviders.value.includes(prov)

const toggleType = (key) => {
  const idx = selectedTypes.value.indexOf(key)
  if (idx === -1) {
    selectedTypes.value.push(key)
  } else {
    selectedTypes.value.splice(idx, 1)
    const type = connectionTypes.find(t => t.key === key)
    if (type) {
      const provLabels = type.providers.map(p => p.label)
      selectedProviders.value = selectedProviders.value.filter(p => !provLabels.includes(p))
    }
  }
  applyFilters()
}

const toggleProvider = (prov) => {
  const idx = selectedProviders.value.indexOf(prov)
  if (idx === -1) selectedProviders.value.push(prov)
  else selectedProviders.value.splice(idx, 1)
  applyFilters()
}

const clearAll = () => {
  selectedTypes.value = []
  selectedProviders.value = []
  mapStore.allFilteredVillages = mapStore.allVillages
}

// typeConnect и providers — массивы строк
const getArrayField = (raw) => {
  if (Array.isArray(raw)) return raw.filter(v => v != null && String(v).trim() !== '')
  if (typeof raw === 'string' && raw.trim()) return [raw.trim()]
  return []
}

const applyFilters = () => {
  const all = mapStore.allVillages || []

  if (selectedTypes.value.length === 0) {
    mapStore.allFilteredVillages = all
    return
  }

  const result = all.filter(village => {
    const tcArr = getArrayField(village.properties?.typeConnect)
    const prArr = getArrayField(village.properties?.providers)

    return selectedTypes.value.some(typeKey => {

      // "Нет подключений" — строка в typeConnect
      if (typeKey === 'no_connection') {
        return tcArr.includes('Нет подключений')
      }

      const connType = connectionTypes.find(t => t.key === typeKey)
      if (!connType) return false

      // Точное совпадение в typeConnect
      if (!tcArr.includes(connType.typeKeyword)) return false

      // Если провайдер не выбран — все деревни с этим типом
      const groupProvLabels = connType.providers.map(p => p.label)
      const activeProvLabels = selectedProviders.value.filter(p => groupProvLabels.includes(p))
      if (activeProvLabels.length === 0) return true

      // Точное совпадение в providers
      return activeProvLabels.some(provLabel => {
        const provDef = connType.providers.find(p => p.label === provLabel)
        if (!provDef) return false
        return prArr.includes(provDef.keyword)
      })
    })
  })

  mapStore.allFilteredVillages = result
}
</script>

<style lang="scss" scoped>
.filter-content { width: 100%; }

.list_of_filters {
  list-style: none;
  padding: 0; margin: 0;
  display: flex; flex-direction: column; gap: 3px;
}

.connections_element { display: block; }

.providers-list {
  list-style: none;
  padding: 0 0 4px 16px;
  margin: 2px 0 0;
  display: flex; flex-direction: column; gap: 2px;
}

.filter_btn {
  width: 100%;
  text-align: left;
  border: 1px solid transparent;
  background: transparent;
  padding: 11px 12px;
  cursor: pointer;
  font-size: 13px; font-weight: 500;
  border-radius: 8px;
  transition: all 0.18s;
  display: flex; align-items: center; gap: 9px;

  &::before {
    content: '';
    width: 8px; height: 8px;
    border-radius: 50%; flex-shrink: 0;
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
      &::before { background: #0fc4f1; box-shadow: 0 0 6px rgba(15,196,241,0.5); }
    }
    .sidebar-filters._light & {
      border-color: rgba(0,123,255,0.25);
      background: #fdfdff;
      &::before { background: #007bff; box-shadow: 0 0 6px rgba(0,123,255,0.4); }
    }
  }
}

.provider-btn {
  font-size: 12px;
  padding: 8px 10px;

  &::before { width: 6px; height: 6px; }

  .sidebar-filters._dark & {
    background: rgba(0,0,0,0.15);
    border-color: rgba(255,255,255,0.04);
  }
  .sidebar-filters._light & {
    background: rgba(0,0,0,0.02);
    border-color: rgba(0,0,0,0.05);
  }
}

.clear-btn {
  font-size: 12px; font-weight: 500;
  border-radius: 4px; padding: 4px 8px; margin-bottom: 4px;
  background: none !important; border: none !important;
  &::before { display: none; }
  .sidebar-filters._dark & { color: #ff6b7a; &:hover { background: rgba(255,107,122,0.1) !important; } }
  .sidebar-filters._light & { color: #dc3545; &:hover { background: rgba(220,53,69,0.08) !important; } }
}

.expand-enter-active, .expand-leave-active { transition: opacity 0.18s, transform 0.18s; }
.expand-enter-from, .expand-leave-to { opacity: 0; transform: translateY(-4px); }
</style>