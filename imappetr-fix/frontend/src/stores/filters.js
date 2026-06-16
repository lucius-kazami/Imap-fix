import { defineStore } from 'pinia'
import { ref, computed, watch } from 'vue'
import { useMapStore } from '@/stores/mapStore'

export const useFiltersStore = defineStore('filters', () => {
  const mapStore = useMapStore()

  // ——— Конфигурация планов ———
  const planFields = {
    'plan2022': 'plans',
    'plan2023': 'plans2023',
    'plan2024': 'plans2024',
  }

  // Типы подключений — без Wi-Fi
  const fixedConnTypes = ['2G', '3G', '4G', 'ВОЛС', 'ADSL(кабельнле соеденение, медь)', 'Радиосвязь CDMA/EVDO', 'Спутник']
  const simpleConnTypes = ['ADSL(кабельнле соеденение, медь)', 'Радиосвязь CDMA/EVDO', 'Спутник']

  // Провайдеры для каждого типа подключения
  const providersByConnType = {
    '2G':     ['2G Beeline', '2G Kcell', '2G Tele2/Altel'],
    '3G':     ['3G Beeline', '3G Kcell', '3G Tele2/Altel'],
    '4G':     ['4G Beeline', '4G Kcell', '4G Tele2/Altel'],
    'ВОЛС':   ['ВОЛС ТТК', 'ВОЛС', 'ВОЛС КТ'],
    'ADSL(кабельнле соеденение, медь)':   ['ADSL(кабельнле соеденение, медь)'],
    'Радиосвязь CDMA/EVDO':  ['Радиосвязь CDMA/EVDO'],
    'Спутник':['Спутник'],
  }

  const mainFilters = [
    { key: 'plan2022', label: 'План на 2022 год', type: 'plan' },
    { key: 'plan2023', label: 'План на 2023 год', type: 'plan' },
    { key: 'plan2024', label: 'План на 2024 год', type: 'plan' },
    { key: 'pop_lt250', label: 'Меньше 250 человек', type: 'population' },
    { key: 'pop_gt250', label: 'Больше 250 человек', type: 'population' },
    { key: 'ams',       label: 'АМС',               type: 'ams' },
  ]

  // ——— Состояние выбора ———
  const selectedPlan        = ref(null)
  const selectedConnType    = ref(null)
  const selectedProvider    = ref(null)
  const selectedVillageKey  = ref(null)
  const selectedAmsProvider = ref(null)

  const hasActiveFilters = computed(() => !!selectedPlan.value)

  // ——— Хелперы: тип фильтра ———
  const isSimpleFilter = (key) => ['pop_lt250', 'pop_gt250'].includes(key)
  const isAmsFilter    = (key) => key === 'ams'
  const isPlanFilter   = (key) => key?.startsWith('plan')

  // ——— Определение типа подключения из строки плана ———
  // Проверяем по конкретным значениям из providersByConnType
  const getConnTypeFromPlanItem = (str) => {
    if (!str || typeof str !== 'string') return null
    const s = str.trim()

    // Проверяем провайдеров каждого типа
    for (const [connType, providers] of Object.entries(providersByConnType)) {
      if (providers.some(p => s.toLowerCase().includes(p.toLowerCase()))) {
        return connType
      }
    }

    // Фоллбэк — ищем тип в начале строки
    for (const connType of fixedConnTypes) {
      if (s.toLowerCase().includes(connType.toLowerCase())) {
        return connType
      }
    }

    return null
  }

  // ——— Имена операторов (без типа подключения) для поиска независимо от порядка слов ———
  // Реальные строки в данных: "KCell 4G запланировано", "Beeline 4G выполнено" —
  // провайдер стоит ПЕРЕД типом, поэтому нельзя искать "4G Kcell" целиком.
  const operatorAliases = {
    'Beeline':     ['beeline'],
    'Kcell':       ['kcell', 'kсell'],
    'Tele2/Altel': ['tele2/altel', 'tele2', 'altel', 'теле2', 'алтел'],
    'ТТК':         ['ттк', 'ttk'],
    'КТ':          ['кт казахтелеком', ' кт', 'казахтелеком'],
  }

  // ——— Определение провайдера из строки плана ———
  const getProviderFromPlanItem = (str, connType) => {
    if (!str || !connType) return null
    const s = str.trim().toLowerCase()
    const providers = providersByConnType[connType] || []

    // 1. Точное совпадение целиком (на случай если формат "Тип Провайдер")
    for (const p of providers) {
      if (s.includes(p.toLowerCase())) return p
    }

    // 2. Ищем имя оператора отдельно (формат "Провайдер Тип ...")
    for (const p of providers) {
      // вытаскиваем хвост строки провайдера после типа подключения, например
      // "4G Beeline" -> "Beeline", "ВОЛС ТТК" -> "ТТК"
      const operatorPart = p.replace(connType, '').trim()
      const aliases = operatorAliases[operatorPart] || [operatorPart.toLowerCase()]
      if (aliases.some(alias => alias && s.includes(alias))) return p
    }

    return null
  }

  // ——— Парсинг строки плана ———
  const parsePlanItem = (str) => {
    if (!str || typeof str !== 'string') return null
    const connType = getConnTypeFromPlanItem(str)
    const provider = connType ? getProviderFromPlanItem(str, connType) : null
    return { connType, provider }
  }

  // ——— Парсинг строки АМС ———
  const parseAmsItem = (str) => {
    if (!str || typeof str !== 'string') return null
    const match = str.trim().match(/^([^,]+)/)
    return match ? { provider: match[1].trim() } : null
  }

  const getVillagePlans = (village, planKey) => {
    const field = planFields[planKey]
    if (!field) return []
    const plans = village.properties?.[field]
    return Array.isArray(plans) ? plans : []
  }

  const getPeople = (village) => {
    const p = village.properties?.people
    return p !== undefined && p !== null ? Number(p) : null
  }

  const getVillageAms = (village) => {
    const raw = village.properties?.ams ?? village.properties?.AMS
    if (!raw) return []
    if (Array.isArray(raw)) return raw.filter(Boolean)
    if (typeof raw === 'string' && raw.trim()) return [raw.trim()]
    return []
  }

  // ——— Уровень 1: деревни для каждого фильтра ———
  const getVillagesForFilter = (key) => {
    const all = mapStore.allVillages || []
    if (isPlanFilter(key)) {
      return all.filter(v => getVillagePlans(v, key).length > 0)
    }
    if (key === 'pop_lt250') {
      return all.filter(v => { const p = getPeople(v); return p !== null && p < 250 })
    }
    if (key === 'pop_gt250') {
      return all.filter(v => { const p = getPeople(v); return p !== null && p >= 250 })
    }
    if (key === 'ams') {
      return all.filter(v => getVillageAms(v).length > 0)
    }
    return []
  }

  const getVillagesForPlan = getVillagesForFilter

  // ——— АМС: уникальные провайдеры ———
  const getAmsProviders = () => {
    const set = new Set()
    getVillagesForFilter('ams').forEach(v => {
      getVillageAms(v).forEach(item => {
        const parsed = parseAmsItem(item)
        if (parsed?.provider) set.add(parsed.provider)
      })
    })
    return [...set].sort()
  }

  const getVillagesForAmsProvider = (provider) => {
    return getVillagesForFilter('ams').filter(v =>
      getVillageAms(v).some(item => parseAmsItem(item)?.provider === provider)
    )
  }

  // ——— Планы: уровень 2 — типы подключений ———
  const getConnTypesForPlan = (planKey) => {
    // Возвращаем только фиксированные типы (без Wi-Fi)
    // Плюс добавляем любые дополнительные из данных если вдруг есть
    const set = new Set(fixedConnTypes)
    getVillagesForFilter(planKey).forEach(v => {
      getVillagePlans(v, planKey).forEach(item => {
        const parsed = parsePlanItem(item)
        if (parsed?.connType) set.add(parsed.connType)
      })
    })
    // Сортируем в порядке fixedConnTypes, остальные в конец
    return [...set].sort((a, b) => {
      const ai = fixedConnTypes.indexOf(a)
      const bi = fixedConnTypes.indexOf(b)
      if (ai === -1 && bi === -1) return a.localeCompare(b)
      if (ai === -1) return 1
      if (bi === -1) return -1
      return ai - bi
    })
  }

  // ——— Планы: уровень 2 — деревни по типу ———
  const getVillagesForConnType = (planKey, connType) => {
    return getVillagesForFilter(planKey).filter(v =>
      getVillagePlans(v, planKey).some(item => parsePlanItem(item)?.connType === connType)
    )
  }

  // ——— Планы: уровень 3 — провайдеры по типу ———
  const getProvidersForConnType = (planKey, connType) => {
    // Берём только провайдеров для этого типа из нашего маппинга
    const fixed = providersByConnType[connType] || []
    const set = new Set(fixed)

    // Добавляем дополнительных из данных если вдруг есть
    getVillagesForConnType(planKey, connType).forEach(v => {
      getVillagePlans(v, planKey).forEach(item => {
        const parsed = parsePlanItem(item)
        if (parsed?.connType === connType && parsed.provider) set.add(parsed.provider)
      })
    })

    // Сортируем: сначала фиксированные, потом остальные
    return [...set].sort((a, b) => {
      const ai = fixed.indexOf(a)
      const bi = fixed.indexOf(b)
      if (ai === -1 && bi === -1) return a.localeCompare(b)
      if (ai === -1) return 1
      if (bi === -1) return -1
      return ai - bi
    })
  }

  // ——— Планы: уровень 3 — деревни по провайдеру ———
  const getVillagesForProvider = (planKey, connType, provider) => {
    if (provider === '__all__') return getVillagesForConnType(planKey, connType)
    return getVillagesForConnType(planKey, connType).filter(v =>
      getVillagePlans(v, planKey).some(item => {
        const parsed = parsePlanItem(item)
        return parsed?.connType === connType && parsed?.provider === provider
      })
    )
  }

  // ——— Итоговые деревни для карты ———
  const finalVillages = computed(() => {
    if (!selectedPlan.value) return []
    const key = selectedPlan.value

    if (isSimpleFilter(key)) return getVillagesForFilter(key)

    if (isAmsFilter(key)) {
      if (!selectedAmsProvider.value) return getVillagesForFilter('ams')
      return getVillagesForAmsProvider(selectedAmsProvider.value)
    }

    // Планы: 3 уровня
    if (!selectedConnType.value) return getVillagesForFilter(key)
    if (!selectedProvider.value || selectedProvider.value === '__all__')
      return getVillagesForConnType(key, selectedConnType.value)
    return getVillagesForProvider(key, selectedConnType.value, selectedProvider.value)
  })

  watch(finalVillages, (newVal) => {
    if (newVal.length > 0) {
      mapStore.setFilteredVillages(newVal)
    } else if (!hasActiveFilters.value) {
      mapStore.setFilteredVillages(mapStore.allVillages)
    }
  })

  // ——— Методы выбора ———
  const _clearPopups = () =>
    document.querySelectorAll('.maplibregl-popup').forEach(p => p.remove())

  const selectPlan = (planKey) => {
    if (selectedPlan.value === planKey) { clearAll(); return }
    selectedPlan.value        = planKey
    selectedConnType.value    = null
    selectedProvider.value    = null
    selectedAmsProvider.value = null
    selectedVillageKey.value  = null
    mapStore.setFilteredVillages(getVillagesForFilter(planKey))
    _clearPopups()
  }

  const selectConnType = (connType) => {
    if (selectedConnType.value === connType) {
      selectedConnType.value = null
      selectedProvider.value = null
      selectedVillageKey.value = null
      mapStore.setFilteredVillages(getVillagesForFilter(selectedPlan.value))
      return
    }
    selectedConnType.value = connType
    selectedProvider.value = null
    selectedVillageKey.value = null
    mapStore.setFilteredVillages(getVillagesForConnType(selectedPlan.value, connType))
    _clearPopups()
  }

const isSimpleConnType = (connType) => simpleConnTypes.includes(connType)

const selectSimpleConnType = (connType) => {
  const provider = (providersByConnType[connType] || [])[0]

  if (selectedConnType.value === connType) {
    // повторный клик — снять выбор
    selectedConnType.value = null
    selectedProvider.value = null
    selectedVillageKey.value = null
    mapStore.setFilteredVillages(getVillagesForFilter(selectedPlan.value))
    return
  }

  selectedConnType.value = connType
  selectedProvider.value = provider || '__all__'
  selectedVillageKey.value = null
  mapStore.setFilteredVillages(getVillagesForConnType(selectedPlan.value, connType))
  _clearPopups()
}

  const selectProvider = (provider) => {
    if (selectedProvider.value === provider) {
      selectedProvider.value = null
      selectedVillageKey.value = null
      mapStore.setFilteredVillages(
        getVillagesForConnType(selectedPlan.value, selectedConnType.value)
      )
      return
    }
    selectedProvider.value = provider
    selectedVillageKey.value = null
    mapStore.setFilteredVillages(
      getVillagesForProvider(selectedPlan.value, selectedConnType.value, provider)
    )
    _clearPopups()
  }

  const selectAmsProvider = (provider) => {
    if (selectedAmsProvider.value === provider) {
      selectedAmsProvider.value = null
      selectedVillageKey.value  = null
      mapStore.setFilteredVillages(getVillagesForFilter('ams'))
      return
    }
    selectedAmsProvider.value = provider
    selectedVillageKey.value  = null
    mapStore.setFilteredVillages(getVillagesForAmsProvider(provider))
    _clearPopups()
  }

  const clearAmsProvider = () => {
    selectedAmsProvider.value = null
    selectedVillageKey.value  = null
    mapStore.setFilteredVillages(getVillagesForFilter('ams'))
    _clearPopups()
  }

  const clearAll = () => {
    selectedPlan.value        = null
    selectedConnType.value    = null
    selectedProvider.value    = null
    selectedAmsProvider.value = null
    selectedVillageKey.value  = null
    mapStore.setFilteredVillages(mapStore.allVillages)
    _clearPopups()
  }

  return {
    mainFilters,
    fixedConnTypes,
    providersByConnType,
    // Состояние
    selectedPlan,
    selectedConnType,
    selectedProvider,
    selectedAmsProvider,
    selectedVillageKey,
    // Геттеры
    hasActiveFilters,
    finalVillages,
    // Хелперы типов
    isPlanFilter,
    isSimpleFilter,
    isAmsFilter,
    isSimpleConnType,
    // Функции выборки
    getVillagesForPlan,
    getVillagesForFilter,
    getConnTypesForPlan,
    getVillagesForConnType,
    getProvidersForConnType,
    getVillagesForProvider,
    getAmsProviders,
    getVillagesForAmsProvider,
    // Действия
    selectPlan,
    selectConnType,
    selectProvider,
    selectAmsProvider,
    clearAmsProvider,
    clearAll,
    selectSimpleConnType,
  }
})