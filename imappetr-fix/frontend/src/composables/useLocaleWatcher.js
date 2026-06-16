import { watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { useMapStore } from '@/stores/mapStore' // Твой главный стор

export function useLocaleWatcher() {
  const { locale } = useI18n()
  const mapStore = useMapStore()

  watch(() => locale.value, () => {
    // Если у тебя в сторе есть метод очистки кэша или перезагрузки данных:
    if (typeof mapStore.clearCache === 'function') {
      mapStore.clearCache()
    }
    // Или можно просто повторно вызвать загрузку точек на новом языке:
    if (typeof mapStore.fetchPoints === 'function') {
      mapStore.fetchPoints()
    }
  })

  return {
    locale
  }
}