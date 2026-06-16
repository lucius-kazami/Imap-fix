import { defineStore } from 'pinia'
import axios from 'axios'
import { markRaw } from 'vue'

const BACK_URL = import.meta.env.VITE_APP_BACK_URL || 'http://127.0.0.1:12001'
const API_BASE = BACK_URL.replace(/\/+$|^\s+|\s+$/g, '') + '/'
const apiUrl = (path) => `${API_BASE}${String(path || '').replace(/^\/+/, '')}`

axios.defaults.baseURL = API_BASE
axios.defaults.withCredentials = true

export const useMapStore = defineStore('mapStore', {
  state: () => ({
    map: null,
    currentStyle: 'osm',
    // ← ИСПРАВЛЕНО: null вместо [] — вотчер в MapView проверяет Array.isArray()
    // и при [] сразу выходит, поиск не срабатывает
    searchQueryResult: null,

    // Флаги видимости слоёв
    isVillagesPainted: false,
    isMicroPainted: false,
    isVillLinesPainted: false,
    isWebPainted: false,
    isLinePainted: false,

    // Геоданные
    allVillages: [],
    allRegions: [],
    allVillagesLine: [],
    allMicroProviderGeoInfo: [],
    allMicroProviderGeoInfoRaw: [],
    microProviderSelected: {},
    allMicroProvidersNames: [],
    paintLineGeoInfo: [],
    paintWebGeoInfo: [],

    // Результаты фильтрации
    filteredConnectionsVillages: [],
    filteredProvidersVillages: [],
    filteredDifferentVillages: [],
    allFilteredVillages: [],

    // История
    allNewHistory: [],
    isAllNewHistory: false,
  }),

  actions: {
    // Фильтрация микропровайдеров
    updateFilteredMicroprovidersVillages(selectedFilters) {
      const allMicro = this.allMicroProviderGeoInfoRaw || []
      if (!selectedFilters || selectedFilters.length === 0) {
        this.allMicroProviderGeoInfo = markRaw([])
        this.isMicroPainted = false
        return
      }
      this.isMicroPainted = true
      if (selectedFilters.includes('Показать всех')) {
        this.allMicroProviderGeoInfo = markRaw([...allMicro])
        return
      }
      const result = []
      selectedFilters.forEach((name) => {
        allMicro.filter((micro) => micro.first_name === name).forEach(m => result.push(m))
      })
      this.allMicroProviderGeoInfo = markRaw(result)
    },

    // Фильтр по типу подключения (хедер — Типы подключения)
    updateFilteredConnectionsVillages(selectedFilters) {
      if (!selectedFilters || selectedFilters.length === 0) {
        this.filteredConnectionsVillages = markRaw([])
        this.sumup()
        return
      }
      const finResult = new Set()
      this.allVillages.forEach(village => {
        const typeConnect = village.properties?.typeConnect || ''
        if (selectedFilters.some(filter => typeConnect.includes(filter))) finResult.add(village)
      })
      this.filteredConnectionsVillages = markRaw([...finResult])
      this.sumup()
    },

    // Фильтр по провайдерам (хедер — Провайдеры)
    updateFilteredProvidersVillages(selectedFilters) {
      if (!selectedFilters || selectedFilters.length === 0) {
        this.filteredProvidersVillages = markRaw([])
        this.sumup()
        return
      }
      const finResult = new Set()
      this.allVillages.forEach(village => {
        const providers = village.properties?.providers || ''
        if (selectedFilters.some(filter => providers.includes(filter))) finResult.add(village)
      })
      this.filteredProvidersVillages = markRaw([...finResult])
      this.sumup()
    },

    // Фильтр "Другие фильтры" (хедер — планы/AMC/население)
    // Логика как в старом store: updateFilteredDifferentVillages
    updateFilteredDifferentVillages(selectedFilters) {
      if (!selectedFilters || selectedFilters.length === 0) {
        this.filteredDifferentVillages = markRaw([])
        this.sumup()
        return
      }
      const finResult = new Set()
      selectedFilters.forEach((value) => {
        this.allVillages.forEach(village => {
          const props = village.properties
          if (!props) return
          if (value === 'План на 2022 год' && Array.isArray(props.plans) && props.plans.length > 0)
            finResult.add(village)
          else if (value === 'План на 2023 год' && Array.isArray(props.plans2023) && props.plans2023.length > 0)
            finResult.add(village)
          else if (value === 'План на 2024 год' && Array.isArray(props.plans2024) && props.plans2024.length > 0)
            finResult.add(village)
          else if ((value === 'AMC' || value === 'АМС') && Array.isArray(props.ams) && props.ams.length > 0)
            finResult.add(village)
          else if (value === 'Больше 250 человек' && props.people >= 250)
            finResult.add(village)
          else if (value === 'Меньше 250 человек' && props.people < 250)
            finResult.add(village)
        })
      })
      this.filteredDifferentVillages = markRaw([...finResult])
      this.sumup()
    },

    // Объединение всех активных фильтров — как sumup() в старом store
    sumup() {
      if (
        this.filteredConnectionsVillages.length === 0 &&
        this.filteredProvidersVillages.length === 0 &&
        this.filteredDifferentVillages.length === 0
      ) {
        this.allFilteredVillages = this.allVillages
        return
      }
      let allFiltered = new Set()
      if (this.filteredConnectionsVillages.length > 0)
        this.filteredConnectionsVillages.forEach(v => allFiltered.add(v))
      if (this.filteredProvidersVillages.length > 0)
        this.filteredProvidersVillages.forEach(v => allFiltered.add(v))
      if (this.filteredDifferentVillages.length > 0) {
        if (this.filteredConnectionsVillages.length === 0 && this.filteredProvidersVillages.length === 0) {
          this.filteredDifferentVillages.forEach(v => allFiltered.add(v))
        } else {
          let arr = [...allFiltered].filter(x => this.filteredDifferentVillages.includes(x))
          allFiltered = new Set(arr)
        }
      }
      this.allFilteredVillages = markRaw([...allFiltered])
    },

    // Прямая установка отфильтрованных деревень (используется в filtersStore)
    setFilteredVillages(villages) {
      this.allFilteredVillages = markRaw([...villages])
    },

    updateWebPainted(value)        { this.isWebPainted = value },
    updateLinePainted(value)       { this.isLinePainted = value },
    updateVillLinesPainted(value)  { this.isVillLinesPainted = value },
    updateMicroPainted(value)      { this.isMicroPainted = value },
    updateIsAllNewHistory(value)   { this.isAllNewHistory = value },

    updateSearchQueryResult(value) {
      this.searchQueryResult = value
    },

    async fetchAllVillagesAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getAllVillages'))
        const rawData = response.data.features || []
        const cloned = JSON.parse(JSON.stringify(rawData))
        this.allVillages = markRaw(cloned)
        this.allFilteredVillages = this.allVillages
        this.isVillagesPainted = true
      } catch (error) {
        console.error('Error fetching villages:', error)
      }
    },

    async fetchAllRegionsAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getAllRegions'))
        const rawData = response.data.features || []
        this.allRegions = markRaw(JSON.parse(JSON.stringify(rawData)))
      } catch (error) {
        console.error('Error fetching regions:', error)
      }
    },

    async fetchAllNewHistoryAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getAllNewHistory'))
        this.allNewHistory = response.data || []
      } catch (error) {
        console.error('Error fetching history:', error)
      }
    },

    async fetchPaintLineAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getPaintLine'))
        const rawData = response.data.features || []
        this.paintLineGeoInfo = markRaw(JSON.parse(JSON.stringify(rawData)))
      } catch (error) {
        console.error('Error fetching paint lines:', error)
      }
    },

    async fetchPaintWebAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getPaintWeb'))
        const rawData = response.data.features || []
        this.paintWebGeoInfo = markRaw(JSON.parse(JSON.stringify(rawData)))
      } catch (error) {
        console.error('Error fetching paint web:', error)
      }
    },

    async fetchMicroProviderAsync(userRole, userId) {
      try {
        if ([1, 2, 4].includes(Number(userRole))) {
          const response = await axios.get(apiUrl('api/v1/getMicroProviders/0'))
          const features = response.data?.features || []
          this.allMicroProviderGeoInfo    = markRaw(JSON.parse(JSON.stringify(features)))
          this.allMicroProviderGeoInfoRaw = markRaw(JSON.parse(JSON.stringify(features)))
          const microNames = new Set(['Показать всех'])
          features.forEach(el => { if (el.first_name) microNames.add(el.first_name) })
          this.allMicroProvidersNames = [...microNames]
        } else if (userId) {
          const response = await axios.get(apiUrl(`api/v1/getMicroProviders/${userId}`))
          const features = response.data?.features || []
          this.allMicroProviderGeoInfo    = markRaw(JSON.parse(JSON.stringify(features)))
          this.allMicroProviderGeoInfoRaw = markRaw(JSON.parse(JSON.stringify(features)))
          this.isMicroPainted = true
          return features.map(f => f.first_name).filter(Boolean)
        }
        return []
      } catch (error) {
        console.error('Error fetching micro providers:', error)
        return []
      }
    },

    async fetchVillageLinesAsync() {
      try {
        const response = await axios.get(apiUrl('api/v1/getAllVillagesLine'))
        const rawData = response.data.features || []
        this.allVillagesLine = markRaw(JSON.parse(JSON.stringify(rawData)))
      } catch (error) {
        console.error('Error fetching village lines:', error)
      }
    },
  },
})