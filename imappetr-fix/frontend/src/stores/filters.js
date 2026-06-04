import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { useMapStore } from '@/stores/mapStore'
import { useHeaderStore } from '@/stores/headerStore'

export const useFiltersStore = defineStore('filters', () => {
    const mapStore = useMapStore()
    const headerStore = useHeaderStore()

    // Списки статических опций
    const listBoxDifferentFilters = ref([
        'План на 2022 год', 
        'План на 2023 год', 
        'План на 2024 год', 
        'AMC', 
        'Меньше 250 человек', 
        'Больше 250 человек'
    ])

    // Реактивные геттеры для динамических опций
    const listBoxConnections = computed(() => headerStore.listBoxConnections || [])
    const listBoxProviders = computed(() => headerStore.listBoxProviders || [])
    const microprovidersNames = computed(() => mapStore.allMicroProvidersNames || [])

    // Флаг для кнопки "Очистить все" — проверяет реальные хранилища хедера и карты
    const hasActiveFilters = computed(() => {
        return (headerStore.appliedFiltersConnections?.length || 0) > 0 ||
               (headerStore.appliedFiltersProviders?.length || 0) > 0 ||
               (headerStore.appliedDifferentFilters?.length || 0) > 0 ||
               (headerStore.appliedMicroproviderFilters?.length || 0) > 0
    })

    // Метод полной очистки абсолютно всех фильтров в приложении
    function clearAll() {
        // Очищаем подключения в хедере и на карте
        headerStore.clearConnectionFilters()
        mapStore.updateFilteredConnectionsVillages([])

        // Очищаем провайдеры в хедере и на карте
        headerStore.clearProviderFilters()
        mapStore.updateFilteredProvidersVillages([])

        // Очищаем другие фильтры (сайдбар)
        headerStore.updateAppliedDifferentFilters([])
        mapStore.updateFilteredDifferentVillages([])

        // Скрываем микропровайдеров
        mapStore.updateFilteredMicroprovidersVillages([])
    }

    return {
        listBoxDifferentFilters,
        listBoxConnections,
        listBoxProviders,
        microprovidersNames,
        hasActiveFilters,
        clearAll
    }
})