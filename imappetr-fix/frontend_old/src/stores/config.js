import { defineStore } from 'pinia'

export const useConfigStore = defineStore('config', {
  state: () => ({
    apiBaseUrl: process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001',
    mediaBaseUrl: ''
  })
})
