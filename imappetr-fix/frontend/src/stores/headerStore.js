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

    // Списки для выпадающих меню
    listBoxConnections: ['ВОЛС', 'Радиорелейная', 'Спутниковая', '3G/4G'],
    listBoxProviders: ['Казахтелеком', 'Транстелеком', 'Kcell', 'Beeline'],

    // Данные пользователя
    isBackendUser: false,
    backendUserRole: null,
    backendUserId: null,
    backendUserFirstName: null,
    backendUser: {},
    isMicroAdmin: true,

    // Выбранные фильтры
    appliedFiltersConnections: [],
    appliedFiltersProviders: [],
    appliedDifferentFilters: [],
    appliedMicroproviderFilters: [],
  }),

  getters: {
    selectedConnections: (state) => state.appliedFiltersConnections,
    selectedProviders: (state) => state.appliedFiltersProviders,
    // Является ли пользователь администратором (не микропровайдером)
    isAdminUser: (state) => [1, 2, 4].includes(Number(state.backendUserRole)),
    // Является ли пользователь микропровайдером
    isMicroProviderUser: (state) => !!(state.backendUserId && ![1, 2, 4].includes(Number(state.backendUserRole))),
  },

  actions: {
    toggleConnectionFilter(item) {
      const index = this.appliedFiltersConnections.indexOf(item)
      if (index > -1) {
        this.appliedFiltersConnections.splice(index, 1)
      } else {
        this.appliedFiltersConnections.push(item)
      }
    },

    clearConnectionFilters() {
      this.appliedFiltersConnections = []
    },

    toggleProviderFilter(item) {
      const index = this.appliedFiltersProviders.indexOf(item)
      if (index > -1) {
        this.appliedFiltersProviders.splice(index, 1)
      } else {
        this.appliedFiltersProviders.push(item)
      }
    },

    clearProviderFilters() {
      this.appliedFiltersProviders = []
    },

    updateUrlParams(value) { this.token = value },
    updateAppliedFiltersConnections(value) { this.appliedFiltersConnections = value },
    updateAppliedFiltersProviders(value) { this.appliedFiltersProviders = value },
    updateAppliedDifferentFilters(value) { this.appliedDifferentFilters = value },

    // Фильтры микропровайдеров — только строки-имена
    updateMicroproviderFilters(value) {
      // Гарантируем что записываем только строки, не объекты
      if (Array.isArray(value)) {
        this.appliedMicroproviderFilters = value.filter(v => typeof v === 'string')
      } else {
        this.appliedMicroproviderFilters = []
      }
    },

    updateDialogVisible(value) { this.dialogVisible = value },

    async fetchBackendUserAsync() {
      try {
        const result = await axios.get(apiUrl('api/v1/user'), { withCredentials: true })
        if (result.data) {
          this.isBackendUser = !!result.data.backUserIsLoggedIn
          this.backendUserRole = Number(result.data.backUser?.role_id)
          this.backendUserId = result.data.backUser?.id
          this.backendUserFirstName = result.data.backUser?.first_name
          this.backendUser = result.data.backUser || {}
          this.isMicroAdmin = ![1, 2, 4].includes(this.backendUserRole)
          return this.isBackendUser === true
        }
        return false
      } catch (error) {
        console.error('Error fetching backend user:', error)
        return false
      }
    },

    async fetchInfoAboutConnectionsAsync() {
      try {
        const result = await axios.get(apiUrl('api/v1/InfoAboutConnections'), { withCredentials: true })
        this.InfoAboutConnections = result.data || {}
        if (result.data?.TypeCommunication) this.listBoxConnections = result.data.TypeCommunication
        if (result.data?.TypeProvider) this.listBoxProviders = result.data.TypeProvider
      } catch (error) {
        console.error('Error fetching connection info:', error)
      }
    },
  }
})