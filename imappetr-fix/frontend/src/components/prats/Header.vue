<template>
  <header class="main-gis-header" :class="`_${theme}`">
    <div class="header-block-wrapper">
      
      <div class="header-left-block">
        <div class="brand">
          <router-link to="/" class="brand-link">
            <img class="brand-logo" src="/images/brand/favicon.ico" alt="Logo" />
          </router-link>
        </div>
        
        <div class="admin-greeting">
          <MyHistoryBackUserButton v-if="isAdmin" @click="redirectToBackend">
            Добрый день, {{ adminName }}!
          </MyHistoryBackUserButton>
          <MyHistoryBackUserButton v-else @click="redirectToBackend">
            Войти
          </MyHistoryBackUserButton>
        </div>
      </div>

      <div class="header-center-block">

      <!-- Пока деревни грузятся — показываем анимацию -->
      <MyNavBarLoading v-if="!isVillagesLoaded" />
        <!-- Микропровайдеры -->
        <!--
        <div class="dropdown" :class="{ 'selected-connections-one': headerStore.appliedMicroproviderFilters.length > 0 }">
          <button class="dropbtn">Микропровайдеры</button>
          <div class="dropdown-content">
            <ul class="list_of_filters">
              <button class="filter_btn" @click="clearMicroFilters()">Скрыть всех</button>
              <li class="connections_element" v-for="item in mapStore.allMicroProvidersNames" :key="item">
                <button 
                  class="filter_btn" 
                  :class="{ 'selected-connections-element': isMicroPainted(item) }"
                  @click="addMicroproviderFilters(item)"
                >
                  {{ item }}
                </button>
              </li>
            </ul>
          </div>
        </div>
        -->
      </div>

      <div class="header-right-block">
        <div class="MySearch-container">
          <MySearch v-model="searchQuery" placeholder="Поиск..." @search="onSearch" />
        </div>

        <div class="header-map-style-select">
          <UiSelect
            v-model="mapStore.currentStyle"
            :options="styleOptions"
            :placeholder="'Стиль карты'"
          />
        </div>

        <div class="theme-switcher">
          <LightSwitch />
        </div>
      </div>

    </div>
  </header>
  <MyHistoryWindow />
</template>

<script setup>
import { useRouter } from 'vue-router'
import { computed, ref, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { useHeaderStore } from '@/stores/headerStore'
import { useMapStore } from '@/stores/mapStore' 
import MySearch from "@/components/UI/MySearch.vue"
import LightSwitch from "@/components/UI/LightSwitch.vue" 
import MyHistoryWindow from "@/components/UI/MyHistoryWindow.vue"
import { useTheme } from '@/composables/useTheme'
import MyHistoryBackUserButton from "@/components/UI/MyHistoryBackUserButton.vue"
import MyNavBarLoading from "@/components/UI/MyNavBarLoading.vue"

const router = useRouter()
const { locale } = useI18n()
const headerStore = useHeaderStore()
const mapStore = useMapStore() 

const themeState = useTheme()
const theme = themeState.theme

const isVillagesLoaded = computed(() => {
  return mapStore.allVillages && mapStore.allVillages.length > 0
})

// --- Данные пользователя и админки ---
const backUrl = import.meta.env.VITE_BACK_URL || 'http://127.0.0.1:12001'
const backendAdminUrl = `${backUrl.replace(/\/+$/, '')}/backend/backend/auth/signin`

const redirectToBackend = () => {
  window.location.href = backendAdminUrl
}

// Теперь данные авторизации запрашиваются из headerStore
const isAdmin = computed(() => {
  const role = Number(headerStore.backendUserRole)
  return headerStore.isBackendUser || [1, 2, 4].includes(role)
})

const adminName = computed(() => {
  return headerStore.backendUser?.first_name || headerStore.backendUserFirstName || 'Администратор'
})

// --- Инициализация данных при монтировании ---
onMounted(async () => {
  try {
    // 1. Получаем пользователя — его роль нужна для следующих шагов
    //    (как fetchBackendUser в старом NavBar)
    await headerStore.fetchBackendUserAsync()

    // 2. Загружаем опции фильтров с бэкенда (типы подключений, провайдеры)
    //    В старом фронте это делал NavBar.fetchInfoAboutConnections()
    await headerStore.fetchInfoAboutConnectionsAsync()

    // 3. Загружаем микропровайдеров — передаём роль и id пользователя
    //    В старом фронте MapLeaf.DispatchVillagesRegionsHistory вызывал fetchMicroProviderAsync
    //    Администраторы (роль 1/2/4) видят всех, остальные — только своих
    const names = await mapStore.fetchMicroProviderAsync(
      headerStore.backendUserRole,
      headerStore.backendUserId
    )
    // Если вернулись имена (обычный микропровайдер) — сохраняем в стор
    if (names && names.length > 0) {
      headerStore.updateMicroproviderFilters(names)
    }

    // 4. Загружаем историю развития для кнопки в SidebarFilters
    await mapStore.fetchAllNewHistoryAsync()

  } catch (err) {
    console.error('Ошибка при инициализации данных хедера:', err)
  }
})

// --- Поиск и Стили карты ---
const styleOptions = [
  { value: 'osm', label: 'Карта' },
  { value: 'satellite', label: 'Спутник' },
  { value: 'hybrid', label: 'Гибрид' },
]

// СТАЛО:
const searchQuery = ref('')
const onSearch = (value) => {
  const term = String(value || searchQuery.value || '').trim()
  if (!term) return

  const villagesSource =
    mapStore.allFilteredVillages?.length > 0
      ? mapStore.allFilteredVillages
      : mapStore.allVillages || []

  const found = villagesSource.find(village => {
    const name = village.properties?.hintContent?.toLowerCase() || ''
    const name2 = village.properties?.name?.toLowerCase() || ''
    return name.includes(term.toLowerCase()) || name2.includes(term.toLowerCase())
  })

  if (found) {
    mapStore.updateSearchQueryResult(found)
  }

  searchQuery.value = ''
}

// --- Активные состояния подсветки кнопок хедера ---
/*const isMicroPainted = (item) => headerStore.appliedMicroproviderFilters.includes(item)*/

/*// --- Управление фильтрами: МИКРОПРОВАЙДЕРЫ ---
const addMicroproviderFilters = (item) => {
  const current = headerStore.appliedMicroproviderFilters || []
  const next = isMicroPainted(item) ? current.filter(f => f !== item) : [...current, item]
  
  // Передаем новый стейт массивов в карту
  mapStore.updateFilteredMicroprovidersVillages(next)
}

const clearMicroFilters = () => {
  mapStore.updateFilteredMicroprovidersVillages([])
}

// --- Слои карты и история ---
const getHistory = () => {
  mapStore.updateIsAllNewHistory(!mapStore.isAllNewHistory)
}
*/
</script>

<style lang="scss" scoped>
.main-gis-header {
  width: 100%;
  position: relative;
  z-index: 1000;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

.header-block-wrapper {
  display: flex;
  align-items: center; 
  justify-content: space-between;
  width: 100%;
  padding: 0 20px;
  height: 70px;
}

.header-left-block {
  display: flex;
  align-items: center;
  gap: 15px;
  flex: 0 0 auto;
}

.brand-logo {
  height: 40px;
  width: auto;
  display: block;
}

.header-center-block {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1 1 auto;
  justify-content: center;
}

.header-right-block {
  display: flex;
  align-items: center;
  gap: 15px;
  flex: 0 0 auto;
}

.MySearch-container {
  width: 240px;
  display: flex;
  align-items: center;
  margin-right: 10px; /* Если нужно сделать отступ от правого блока */
}

.theme-switcher {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 45px;
  height: 45px;
}

.dropdown {
  position: relative;

  .dropbtn {
    height: 42px;
    padding: 0 16px;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    border-radius: 8px;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
  }

  &:hover .dropdown-content {
    display: flex;
    flex-direction: column;
  }
}

.dropdown-content {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 200px;
  max-height: 300px;
  overflow-y: auto;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  z-index: 99999;
  border-radius: 8px;
  padding-top: 5px;
}

.list_of_filters {
  list-style: none;
  padding: 0;
  margin: 0;
}

.filter_btn {
  background-color: transparent;
  border: none;
  font-size: 13px;
  padding: 10px 16px;
  width: 100%;
  text-align: left;
  cursor: pointer;
}

.clear-btn {
  font-weight: bold;
}

.selected-connections-element {
  background-color: #007bff;
  color: #ffffff;
}

/*.history-btn {
  background-color: #0fc4f1;
  color: #ffffff;
  border: none;
  height: 42px;
  padding: 0 16px;
  font-size: 14px;
  font-weight: 500;
  border-radius: 8px;
  cursor: pointer;
  white-space: nowrap;
  transition: opacity 0.2s;
  &:hover { opacity: 0.9; }
}*/

/*ТЁМНАЯ ТЕМА */
.main-gis-header._dark {
  background-color: #1e1e24;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);

  .dropdown .dropbtn {
    background-color: #2a2a32;
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.15);
  }

  .dropdown-content {
    background-color: #2a2a32;
    border: 1px solid rgba(255, 255, 255, 0.15);

    .filter_btn {
      color: #ffffff;
      &:hover { background-color: #3a3a45; }
    }

    .clear-btn {
      color: #ff6b7a;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
  }

  .selected-connections-one .dropbtn {
    color: #007bff;
    border: 1px solid #007bff;
    background-color: rgba(0, 123, 255, 0.15);
  }

  /* ИСПРАВЛЕНО: Глубокая очистка внешних рамок UiSelect в темной теме */
  :deep(.theme-map-select) {
    // 1. Убираем белый фон и обводку с самого главного внешнего контейнера плагина
    &, &.ui-select, &.ui-dropdown, &.el-select, &.v-select {
      background-color: transparent !important;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
      padding: 0 !important;
    }

    // 2. Красим внутреннее тело селектора в темный цвет
    .ui-select-body, 
    .ui-dropdown, 
    .ui-select-label,
    .ui-select-options, 
    .ui-dropdown-menu,
    .el-input__wrapper, // на случай если это Element UI
    .p-dropdown // на случай если это PrimeVue
    {
      background-color: #2a2a32 !important;
      border: 1px solid rgba(255, 255, 255, 0.15) !important;
      box-shadow: none !important;
    }

    // 3. Красим текст и стрелочки
    .ui-select-text, 
    .ui-select-arrow, 
    .ui-select-arrow i,
    .ui-select-option-text, 
    .ui-dropdown-item,
    .el-input__inner,
    .p-dropdown-label
    {
      color: #ffffff !important;
    }
  }
}

/*СВЕТЛАЯ ТЕМА */
.main-gis-header._light {
  background-color: #ffffff;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);

  .dropdown .dropbtn {
    background-color: #ffffff;
    color: #333333;
    border: 1px solid #e0e0e0;
  }

  .dropdown-content {
    background-color: #ffffff;
    border: 1px solid #eef0f2;

    .filter_btn {
      color: #333333;
      &:hover { background-color: #f5f7fa; }
    }

    .clear-btn {
      color: #dc3545;
      border-bottom: 1px solid #eee;
    }
  }

  .selected-connections-one .dropbtn {
    color: #007bff;
    border: 1px solid #007bff;
    background-color: rgba(0, 123, 255, 0.08);
  }

  /* ИСПРАВЛЕНО: Безопасный сброс для светлой темы */
  :deep(.theme-map-select) {
    &, &.ui-select, &.ui-dropdown, &.el-select, &.v-select {
      background-color: transparent !important;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
    }

    .ui-select-body, .ui-dropdown, .ui-select-label,
    .ui-select-options, .ui-dropdown-menu,
    .el-input__wrapper, .p-dropdown {
      background-color: #ffffff !important;
      border: 1px solid #e0e0e0 !important;
    }
    
    .ui-select-text, .ui-select-arrow, .ui-select-arrow i,
    .ui-select-option-text, .ui-dropdown-item,
    .el-input__inner, .p-dropdown-label {
      color: #333333 !important;
    }
  }
}
</style>