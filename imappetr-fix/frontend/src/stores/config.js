import { defineStore } from 'pinia'

const backendBaseUrl = import.meta.env.VITE_BACK_URL || 'http://127.0.0.1:12001'
const backendMediaUrl = import.meta.env.VITE_MEDIA_BASE_URL || `${backendBaseUrl.replace(/\/+$/, '')}/storage/app/media`
const apiBaseUrl = import.meta.env.VITE_API_BASE_URL || (import.meta.env.MODE === 'production' ? `${backendBaseUrl.replace(/\/+$/, '')}/api/v1` : '/api/v1')

export const useConfigStore = defineStore('config', {
  state: () => ({
    mediaBaseUrl: backendMediaUrl,
    apiBaseUrl
  })
})
