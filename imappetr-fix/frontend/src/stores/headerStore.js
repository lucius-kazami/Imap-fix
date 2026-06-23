import { defineStore } from 'pinia'
import axios from 'axios'

const BACK_URL = import.meta.env.VITE_APP_BACK_URL || 'http://127.0.0.1:12001'
const API_BASE = BACK_URL.replace(/\/+$|^\s+|\s+$/g, '') + '/'
const apiUrl = (path) => `${API_BASE}${String(path || '').replace(/^\/+/, '')}`

axios.defaults.baseURL = API_BASE
axios.defaults.withCredentials = true

export const useHeaderStore = defineStore('headerStore', {
  state: () => ({
    InfoAboutConnections: {},
    urlParams: null,
    token: null,
    dialogVisible: false,

    // Списки для выпадающих меню — заполняются с бэкенда
    listBoxConnections: [],
    listBoxProviders: [],

    // Данные пользователя (как в старом NavBar)
    isBackendUser: false,
    backendUserRole: null,
    backendUserId: null,
    backendUserFirstName: null,
    backendUser: {},          // ← был в старом NavBar: this.backendUser = this.$store.state.backendUser

    // Выбранные фильтры
    appliedFiltersConnections: [],
    appliedFiltersProviders: [],
    appliedDifferentFilters: [],
    appliedMicroproviderFilters: [],
  }),

  getters: {
    // Роли 1, 2, 4 — администраторы (как в старом NavBar)
    isAdminUser: (state) => [1, 2, 4].includes(Number(state.backendUserRole)),
    isMicroProviderUser: (state) =>
      !!(state.backendUserId && ![1, 2, 4].includes(Number(state.backendUserRole))),
  },

  actions: {
    updateUrlParams(value) { this.token = value },
    updateAppliedFiltersConnections(value) { this.appliedFiltersConnections = value },
    updateAppliedFiltersProviders(value) { this.appliedFiltersProviders = value },
    updateAppliedDifferentFilters(value) { this.appliedDifferentFilters = value },
    updateDialogVisible(value) { this.dialogVisible = value },

    updateMicroproviderFilters(value) {
      this.appliedMicroproviderFilters = Array.isArray(value)
        ? value.filter(v => typeof v === 'string')
        : []
    },

    toggleConnectionFilter(item) {
      const idx = this.appliedFiltersConnections.indexOf(item)
      idx > -1
        ? this.appliedFiltersConnections.splice(idx, 1)
        : this.appliedFiltersConnections.push(item)
    },
    clearConnectionFilters() { this.appliedFiltersConnections = [] },

    toggleProviderFilter(item) {
      const idx = this.appliedFiltersProviders.indexOf(item)
      idx > -1
        ? this.appliedFiltersProviders.splice(idx, 1)
        : this.appliedFiltersProviders.push(item)
    },
    clearProviderFilters() { this.appliedFiltersProviders = [] },

    // Получаем пользователя — как fetchBackendUser в старом NavBar
    async fetchBackendUserAsync() {
      try {
        const result = await axios.get(apiUrl('api/v1/user'), { withCredentials: true })
        if (result.data) {
          this.isBackendUser        = !!result.data.backUserIsLoggedIn
          this.backendUserRole      = Number(result.data.backUser?.role_id)
          this.backendUserId        = result.data.backUser?.id
          this.backendUserFirstName = result.data.backUser?.first_name
          // ← ключевое: сохраняем весь объект как в старом NavBar
          this.backendUser          = result.data.backUser || {}
          return this.isBackendUser
        }
        return false
      } catch (error) {
        console.error('Error fetching backend user:', error)
        return false
      }
    },

    // Получаем типы подключений и провайдеров — как fetchInfoAboutConnections в старом NavBar
    async fetchInfoAboutConnectionsAsync() {
      try {
        const result = await axios.get(apiUrl('api/v1/InfoAboutConnections'), { withCredentials: true })
        this.InfoAboutConnections = result.data || {}
        if (result.data?.TypeCommunication) this.listBoxConnections = result.data.TypeCommunication
        if (result.data?.TypeProvider)      this.listBoxProviders   = result.data.TypeProvider
      } catch (error) {
        console.error('Error fetching connection info:', error)
      }
    },
  },
})