<template>
	<div class="map-component-wrapper">
		<div ref="mapContainer" class="map-container" />
		<MyMapLoading v-if="!isMapLoaded" />
		<div class="connectionCount" :class="`_${theme}`">
			<div>
				<p class="connectionCountText connectionCountGlav">Количество подключений</p>
				<ul class="connectionCountText connectionNumber">
					<li class="connectionNumberLi">0</li>
					<li class="connectionNumberLi">1</li>
					<li class="connectionNumberLi">2-3</li>
					<li class="connectionNumberLi">4-6</li>
					<li class="connectionNumberLi">7-9</li>
					<li class="connectionNumberLi">10-13</li>
				</ul>
				<img src="@/assets/color.png" class="connectionImg" alt="Легенда">
			</div>
		</div>
		<MapControls :map="mapInstance" />
		<slot />
	</div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted, computed, provide } from 'vue'
import { useMapStore } from '@/stores/mapStore'
import { useHeaderStore } from '@/stores/headerStore'
import { useTheme } from '../composables/useTheme'
import maplibregl from 'maplibre-gl'
import 'maplibre-gl/dist/maplibre-gl.css'
import MapControls from '@/components/UI/MapControls.vue'
import MyMapLoading from '@/components/UI/MyMapLoading.vue'

const props = defineProps({
  center: { type: Array, default: () => [66.766254, 49.455597] },
  zoom: { type: Number, default: 6 }
})

const emit = defineEmits(['ready', 'styleChanged'])

const mapStore = useMapStore()
const headerStore = useHeaderStore()
const { theme } = useTheme()
const isMapLoaded = ref(false)

const mapContainer = ref(null)
const mapInstance = ref(null)
provide('map', mapInstance)  // provide в setup() — правильно
let map = null

onUnmounted(() => {
  if (map) { map.remove(); map = null }
})

// ─── КООРДИНАТЫ ──────────────────────────────────────────────────────────────
const fixGeoJsonCoordinates = (rawData) => {
  if (!rawData) return { type: 'FeatureCollection', features: [] }

  let features = []
  if (Array.isArray(rawData)) {
    features = JSON.parse(JSON.stringify(rawData))
  } else if (rawData.features && Array.isArray(rawData.features)) {
    features = JSON.parse(JSON.stringify(rawData.features))
  } else {
    features = [JSON.parse(JSON.stringify(rawData))]
  }

  const swapCoord = (coord) => {
    if (!Array.isArray(coord) || coord.length < 2) return coord
    const [lat, lng, ...rest] = coord
    return [lng, lat, ...rest]
  }

  features.forEach(feature => {
    if (feature.geometry?.coordinates) {
      const type = feature.geometry.type
      if (type === 'Point') {
        feature.geometry.coordinates = swapCoord(feature.geometry.coordinates)
      } else if (type === 'LineString' || type === 'MultiPoint') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(swapCoord)
      } else if (type === 'Polygon' || type === 'MultiLineString') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(ring => ring.map(swapCoord))
      } else if (type === 'MultiPolygon') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(
          polygon => polygon.map(ring => ring.map(swapCoord))
        )
      }
    }

    // Переносим Leaflet options → GeoJSON properties для MapLibre
    if (feature.options) {
      if (!feature.properties) feature.properties = {}
      const styleKeys = ['fillColor', 'strokeColor', 'color', 'weight', 'opacity', 'fillOpacity']
      styleKeys.forEach(key => {
        if (feature.options[key] !== undefined && feature.properties[key] === undefined) {
          feature.properties[key] = feature.options[key]
        }
      })
      // ВАЖНО: preset живёт в options — всегда переносим в properties
      if (feature.options.preset) {
        feature.properties.preset = feature.options.preset
      }
    }
  })

  return { type: 'FeatureCollection', features }
}

// ─── ДЕДУПЛИКАЦИЯ ────────────────────────────────────────────────────────────
// Дедупликация ТОЛЬКО по непустому kato. Если kato пустой — точка сохраняется.
const deduplicateFeatures = (villagesData) => {
  const uniqueMap = new Map()
  let autoId = 0
  villagesData.features.forEach(f => {
    const kato = f.properties?.kato
    const key = (kato && String(kato).trim() !== '')
      ? `kato_${kato}`
      : `auto_${autoId++}`   // уникальный ключ — точка НЕ потеряется
    uniqueMap.set(key, f)
  })
  return { ...villagesData, features: Array.from(uniqueMap.values()) }
}

// ─── ПОДГОТОВКА ДЕРЕВЕНЬ (цвет + preset) ─────────────────────────────────────
// ВЫНЕСЕНА НА ВЕРХНИЙ УРОВЕНЬ чтобы watch мог её использовать
const prepareVillagesData = (raw) => {
  let data = fixGeoJsonCoordinates(raw)
  data = deduplicateFeatures(data)

  data.features.forEach(feature => {
    if (!feature.properties) feature.properties = {}
    const props = feature.properties

    let computedColor = '#bec0c2'

    if (props.preset) {
      // preset перенесён из options.preset — берём цвет напрямую (как API решил)
      if (props.preset === 'islands#yellowCircleDotIconWithCaption')         computedColor = '#f2cf0a'
      else if (props.preset === 'islands#lightBlueCircleDotIconWithCaption') computedColor = '#a2c8eb'
      else if (props.preset === 'islands#blueCircleDotIconWithCaption')      computedColor = '#64aae8'
      else if (props.preset === 'islands#violetCircleDotIconWithCaption')    computedColor = '#c41ac4'
      else if (props.preset === 'islands#greenCircleDotIconWithCaption')     computedColor = '#31de31'
    } else {
      // Fallback: считаем уникальные типы подключения из typeConnect
      const typeConnArr = Array.isArray(props.typeConnect)
        ? props.typeConnect
        : (typeof props.typeConnect === 'string' && props.typeConnect)
          ? props.typeConnect.split(',').filter(Boolean)
          : []
      const count = new Set(typeConnArr).size

      if (count === 0)                   { props.preset = 'islands#grayCircleDotIconWithCaption';       computedColor = '#bec0c2' }
      else if (count === 1)              { props.preset = 'islands#yellowCircleDotIconWithCaption';     computedColor = '#f2cf0a' }
      else if (count >= 2 && count <= 3) { props.preset = 'islands#lightBlueCircleDotIconWithCaption'; computedColor = '#a2c8eb' }
      else if (count >= 4 && count <= 6) { props.preset = 'islands#blueCircleDotIconWithCaption';      computedColor = '#64aae8' }
      else if (count >= 7 && count <= 9) { props.preset = 'islands#violetCircleDotIconWithCaption';    computedColor = '#c41ac4' }
      else                               { props.preset = 'islands#greenCircleDotIconWithCaption';     computedColor = '#31de31' }
    }

    feature.properties.computedColor = computedColor
  })

  return data
}

// ─── СТИЛИ КАРТЫ ─────────────────────────────────────────────────────────────
const osmStyleLight = {
  version: 8,
  sources: { osm: { type: 'raster', tiles: ['https://a.tile.openstreetmap.org/{z}/{x}/{y}.png'], tileSize: 256 } },
  layers: [{ id: 'osm', type: 'raster', source: 'osm', minzoom: 0, maxzoom: 19 }]
}
const osmStyleDark = {
  version: 8,
  sources: { osm: { type: 'raster', tiles: ['https://cartodb-basemaps-a.global.ssl.fastly.net/dark_all/{z}/{x}/{y}.png'], tileSize: 256 } },
  layers: [{ id: 'osm', type: 'raster', source: 'osm', minzoom: 0, maxzoom: 19 }]
}
const getOsmStyle = () => theme.value === 'dark' ? osmStyleDark : osmStyleLight
const satelliteStyle = {
  version: 8,
  sources: { satellite: { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 17 } },
  layers: [{ id: 'satellite', type: 'raster', source: 'satellite', minzoom: 0, maxzoom: 22 }]
}
const hybridStyle = {
  version: 8,
  sources: {
    satellite: { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 17 },
    labels: { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 19 },
    roads: { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 19 }
  },
  layers: [
    { id: 'satellite', type: 'raster', source: 'satellite', minzoom: 0, maxzoom: 19 },
    { id: 'roads', type: 'raster', source: 'roads', minzoom: 0, maxzoom: 19 },
    { id: 'labels', type: 'raster', source: 'labels', minzoom: 0, maxzoom: 19 }
  ]
}
const styles = { osm: getOsmStyle, satellite: satelliteStyle, hybrid: hybridStyle }

// ─── ГЕНЕРАЦИЯ ПАЙ-ЧАРТА ─────────────────────────────────────────────────────
const generatePieImage = (id, clusterProps) => {
  const counts = {
    '#f2cf0a': clusterProps.yellow || 0,
    '#a2c8eb': clusterProps.lightBlue || 0,
    '#64aae8': clusterProps.blue || 0,
    '#c41ac4': clusterProps.violet || 0,
    '#31de31': clusterProps.green || 0,
    '#bec0c2': clusterProps.gray || 0
  }
  const total = clusterProps.point_count || 1
  const size = 50, r = 22, cx = 25, cy = 25
  const canvas = document.createElement('canvas')
  canvas.width = size; canvas.height = size
  const ctx = canvas.getContext('2d')

  let currentAngle = -Math.PI / 2
  let hasSlices = false
  Object.entries(counts).forEach(([color, val]) => {
    if (val === 0) return
    hasSlices = true
    const sliceAngle = (val / total) * Math.PI * 2
    ctx.beginPath(); ctx.moveTo(cx, cy)
    ctx.arc(cx, cy, r, currentAngle, currentAngle + sliceAngle)
    ctx.closePath(); ctx.fillStyle = color; ctx.fill()
    ctx.strokeStyle = '#333'; ctx.lineWidth = 1; ctx.stroke()
    currentAngle += sliceAngle
  })
  if (!hasSlices) {
    ctx.beginPath(); ctx.arc(cx, cy, r, 0, Math.PI * 2)
    ctx.fillStyle = '#bec0c2'; ctx.fill()
  }
  ctx.beginPath(); ctx.arc(cx, cy, 9, 0, Math.PI * 2)
  ctx.fillStyle = '#edf7f7'; ctx.fill()
  ctx.strokeStyle = '#333'; ctx.lineWidth = 1; ctx.stroke()
  ctx.fillStyle = '#000'; ctx.font = 'bold 11px Arial'
  ctx.textAlign = 'center'; ctx.textBaseline = 'middle'
  ctx.fillText(String(total), cx, cy)

  const imageData = ctx.getImageData(0, 0, size, size)
  try {
    if (map.hasImage(id)) map.removeImage(id)
    map.addImage(id, imageData)
  } catch (e) { console.error(e) }
}

// ─── ПОПАП ───────────────────────────────────────────────────────────────────
let activePopup = null
let sourcedataTimer = null

const setupPopup = (layerId, htmlTemplateFunc, stopProp = false) => {
  map.off('click', layerId)
  map.off('mouseenter', layerId)
  map.off('mouseleave', layerId)
  map.on('click', layerId, (e) => {
    if (stopProp) e.originalEvent.stopPropagation()
    if (activePopup) { activePopup.remove(); activePopup = null }
    if (!e.features.length) return
    const properties = e.features[0].properties
    activePopup = new maplibregl.Popup({ maxWidth: '400px' })
      .setLngLat(e.lngLat)
      .setHTML(`<div class="custom-map-popup">${htmlTemplateFunc(properties)}</div>`)
      .addTo(map)
  })
  map.on('mouseenter', layerId, () => { map.getCanvas().style.cursor = 'pointer' })
  map.on('mouseleave', layerId, () => { map.getCanvas().style.cursor = '' })
}

const villagePopupHtml = (props) => {
  const name = props.hintContent || props.name || 'Без названия'
  const rawBody = props.balloonContentBody || ''

  const prepared = rawBody
    .replace(/<h3[^>]*>(.*?)<\/h3>/gi, '\n###$1\n')
    .replace(/<\/p>\s*,?\s*<br\s*\/?>/gi, '\n')
    .replace(/<\/p>/gi, '\n')
    .replace(/<p[^>]*>/gi, '')
    .replace(/<br\s*\/?>/gi, '\n')
    .replace(/<[^>]+>/g, '')

  const lines = prepared
    .split('\n')
    .map(s => s.replace(/,\s*$/, '').replace(/^\s*,/, '').trim())
    .filter(s => s.length > 0)

  const sectionMap = { connections: [], region: '', people: '', amc: [], comment: '', plans: {} }
  let currentSection = null
  let currentPlanYear = null

  lines.forEach(line => {
    if (line.startsWith('###')) {
      const header = line.replace('###', '').trim().toLowerCase()
      if (header.includes('подключени'))                    { currentSection = 'connections'; currentPlanYear = null }
      else if (header.includes('район'))                    { currentSection = 'region';      currentPlanYear = null }
      else if (header.includes('населен'))                  { currentSection = 'people';      currentPlanYear = null }
      else if (header.includes('амс') || header.includes('amc')) { currentSection = 'amc';   currentPlanYear = null }
      else if (header.includes('комментар'))                { currentSection = 'comment';     currentPlanYear = null }
      else {
        const planMatch = header.match(/план[^:]*(\d{4})/)
        if (planMatch) {
          currentSection = 'plan'; currentPlanYear = planMatch[1]
          if (!sectionMap.plans[currentPlanYear]) sectionMap.plans[currentPlanYear] = []
        }
      }
      return
    }
    if (!currentSection || line.length === 0) return
    if (currentSection === 'connections')                       sectionMap.connections.push(line)
    else if (currentSection === 'region'  && !sectionMap.region) sectionMap.region = line
    else if (currentSection === 'people'  && !sectionMap.people) sectionMap.people = line
    else if (currentSection === 'amc')                          sectionMap.amc.push(line)
    else if (currentSection === 'comment')                      sectionMap.comment += (sectionMap.comment ? ' ' : '') + line
    else if (currentSection === 'plan' && currentPlanYear)      sectionMap.plans[currentPlanYear].push(line)
  })

  const sections = []
  if (sectionMap.connections.length > 0)
    sections.push(`<div class="popup-section"><div class="popup-section-title">Подключения:</div>${sectionMap.connections.map(c => `<div class="popup-connection-item">${c}</div>`).join('')}</div>`)
  if (sectionMap.region)
    sections.push(`<div class="popup-section"><div class="popup-section-title">Район:</div><div class="popup-section-value">${sectionMap.region}</div></div>`)
  if (sectionMap.people)
    sections.push(`<div class="popup-section"><div class="popup-section-title">Население:</div><div class="popup-section-value">${sectionMap.people}</div></div>`)
  if (sectionMap.amc.length > 0)
    sections.push(`<div class="popup-section"><div class="popup-section-title">АМС:</div>${sectionMap.amc.map(a => `<div class="popup-section-value">${a}</div>`).join('')}</div>`)
  if (sectionMap.comment)
    sections.push(`<div class="popup-section"><div class="popup-section-title">Комментарии:</div><div class="popup-section-value popup-comment">${sectionMap.comment}</div></div>`)
  Object.keys(sectionMap.plans).sort().forEach(year => {
    if (sectionMap.plans[year].length > 0)
      sections.push(`<div class="popup-section"><div class="popup-section-title">План ${year}:</div>${sectionMap.plans[year].map(p => `<div class="popup-section-value">${p}</div>`).join('')}</div>`)
  })

  const content = sections.length > 0
    ? sections.join('')
    : `<div>${prepared.replace(/###/g, '<b>').replace(/\n/g, '<br>')}</div>`

  return `<h2>${name}</h2>${content}`
}

// ─── ОТРИСОВКА ВСЕХ СЛОЁВ ────────────────────────────────────────────────────
const renderAllBackendLayers = () => {
  if (!map || !map.setStyle) return

  // 0. Регионы
  const regionsData = fixGeoJsonCoordinates(mapStore.allRegions)
  if (regionsData.features.length > 0) {
    if (!map.getSource('regions-source')) {
      map.addSource('regions-source', { type: 'geojson', data: regionsData })
      map.addLayer({
        id: 'regions-layer', type: 'fill', source: 'regions-source',
        layout: { visibility: 'visible' },
        paint: { 'fill-color': '#00ABC2', 'fill-opacity': 0.15, 'fill-outline-color': '#00ABC2' }
      })
      setupPopup('regions-layer', (props) =>
        `<p style="font-size:16px;"><b>${props.hintContent || ''}</b><br>КАТО: ${props.kato || ''}</p>`
      )
    } else {
      map.getSource('regions-source').setData(regionsData)
    }
  }

  // 1. Покрытие сети — ПЕРВЫМ, чтобы всё остальное было поверх
  const webData = fixGeoJsonCoordinates(mapStore.paintWebGeoInfo)
  if (webData.features.length > 0) {
    if (!map.getSource('web-source')) {
      map.addSource('web-source', { type: 'geojson', data: webData })
      map.addLayer({
        id: 'web-layer', type: 'fill', source: 'web-source',
        layout: { visibility: mapStore.isWebPainted ? 'visible' : 'none' },
        paint: {
          'fill-color': ['coalesce', ['get', 'fillColor'], '#37b8ef'],
          'fill-opacity': 0.3,
          'fill-outline-color': '#0086d1'
        }
      })
      setupPopup('web-layer', (props) => {
        const body = (props.balloonContentBody || '')
          .replace(/<p class='menuText'>/g, '')
          .replace(/<\/p>\s*,/g, '<br>')
        return `<h3>${props.hintContent || 'Зона покрытия'}</h3><div>${body}</div>`
      })
    } else {
      map.getSource('web-source').setData(webData)
    }
  }

  // 2. Линии связи (ВОЛС)
  const linesData = fixGeoJsonCoordinates(mapStore.paintLineGeoInfo)
  if (linesData?.features?.length > 0) {
    linesData.features.forEach(feature => {
      const name = feature.properties?.hintContent || ''
      let detectedColor = '#0000FF'
      if (name.trim().toLowerCase().startsWith('к')) detectedColor = '#FF0000'
      else if (name.trim().toLowerCase().startsWith('г')) detectedColor = '#0000FF'
      if (!feature.properties) feature.properties = {}
      feature.properties.computedColor = detectedColor
    })
    if (!map.getSource('lines-source')) {
      map.addSource('lines-source', { type: 'geojson', data: linesData })
      map.addLayer({
        id: 'lines-layer', type: 'line', source: 'lines-source',
        layout: { visibility: mapStore.isLinePainted ? 'visible' : 'none' },
        paint: { 'line-color': ['coalesce', ['get', 'computedColor'], '#0086d1'], 'line-width': 4, 'line-opacity': 0.85 }
      })
      setupPopup('lines-layer', (props) => {
        const body = (props.balloonContentBody || '').replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, '<br>')
        return `<h3>${props.hintContent || ''}</h3><div>${body}</div>`
      }, true)
    } else {
      map.getSource('lines-source').setData(linesData)
    }
  }

  // 3. Деревни + кластеры с пай-чартами
  const rawVillages = mapStore.allFilteredVillages?.length > 0
    ? mapStore.allFilteredVillages
    : mapStore.allVillages
  const villagesData = prepareVillagesData(rawVillages)  // ← используем верхнеуровневую функцию
  const initialVillVisibility = mapStore.isVillagesPainted !== false ? 'visible' : 'none'

  if (!map.getSource('villages-source')) {
    map.addSource('villages-source', {
      type: 'geojson',
      data: villagesData,
      cluster: true,
      clusterMaxZoom: 14,
      clusterRadius: 60,
      clusterProperties: {
        yellow:    ['+', ['case', ['==', ['get', 'preset'], 'islands#yellowCircleDotIconWithCaption'], 1, 0]],
        lightBlue: ['+', ['case', ['==', ['get', 'preset'], 'islands#lightBlueCircleDotIconWithCaption'], 1, 0]],
        blue:      ['+', ['case', ['==', ['get', 'preset'], 'islands#blueCircleDotIconWithCaption'], 1, 0]],
        violet:    ['+', ['case', ['==', ['get', 'preset'], 'islands#violetCircleDotIconWithCaption'], 1, 0]],
        green:     ['+', ['case', ['==', ['get', 'preset'], 'islands#greenCircleDotIconWithCaption'], 1, 0]],
        gray:      ['+', ['case', ['!', ['in', ['get', 'preset'], ['literal', [
          'islands#yellowCircleDotIconWithCaption',
          'islands#lightBlueCircleDotIconWithCaption',
          'islands#blueCircleDotIconWithCaption',
          'islands#violetCircleDotIconWithCaption',
          'islands#greenCircleDotIconWithCaption'
        ]]]], 1, 0]]
      }
    })

    // Одиночные точки
    map.addLayer({
      id: 'unclustered-villages', type: 'circle', source: 'villages-source',
      filter: ['!', ['has', 'point_count']],
      layout: { visibility: initialVillVisibility },
      paint: {
        'circle-color': ['coalesce', ['get', 'computedColor'], '#bec0c2'],
        'circle-radius': 7,
        'circle-stroke-width': 1.5,
        'circle-stroke-color': '#ffffff'
      }
    })

    // Подписи одиночных точек
    map.addLayer({
      id: 'unclustered-villages-labels', type: 'symbol', source: 'villages-source',
      filter: ['!', ['has', 'point_count']],
      layout: {
        visibility: initialVillVisibility,
        'text-field': ['coalesce', ['get', 'hintContent'], ['get', 'name'], ''],
        'text-font': ['Noto Sans Regular', 'Arial HTML5', 'sans-serif'],
        'text-size': 12,
        'text-offset': [1.2, 0],
        'text-anchor': 'left',
        'text-allow-overlap': false,
        'text-max-width': 12,
        'text-padding': 4,
      },
      paint: {
        'text-color': theme.value === 'dark' ? '#ffffff' : '#1e293b',
        'text-halo-color': theme.value === 'dark' ? 'rgba(30, 30, 36, 0.95)' : 'rgba(255, 255, 255, 0.95)',
        'text-halo-width': 100,
        'text-halo-blur': 0,
      }
    })

    // Кэш нарисованных кластеров: clusterId → сигнатура данных
    const clusterCache = new Map()

    const getClusterSignature = (counts) =>
      `${counts.yellow}-${counts.lightBlue}-${counts.blue}-${counts.violet}-${counts.green}-${counts.gray}-${counts.point_count}`

    const updateClusterIcons = () => {
      if (!map.getSource('villages-source')) return

      const clusterFeatures = map.querySourceFeatures('villages-source', {
        filter: ['has', 'point_count']
      })

      let hasUpdates = false

      clusterFeatures.forEach(feature => {
        const clusterId = feature.properties.cluster_id
        const id = `cluster-pie-${clusterId}`
        const props = feature.properties

        const counts = {
          yellow:      props.yellow      || 0,
          lightBlue:   props.lightBlue   || 0,
          blue:        props.blue        || 0,
          violet:      props.violet      || 0,
          green:       props.green       || 0,
          gray:        props.gray        || 0,
          point_count: props.point_count || 1,
        }

        const total = counts.yellow + counts.lightBlue + counts.blue +
                      counts.violet + counts.green + counts.gray
        if (total === 0) return

        const signature = getClusterSignature(counts)

        // Пропускаем если иконка уже актуальна
        if (clusterCache.get(clusterId) === signature && map.hasImage(id)) return

        generatePieImage(id, counts)
        clusterCache.set(clusterId, signature)
        hasUpdates = true
      })

      if (hasUpdates) map.triggerRepaint()
    }

    // Ленивая генерация пай-чартов для кластеров
  map.on('styleimagemissing', (e) => {
    const id = e.id
    if (!id.startsWith('cluster-pie-')) return
    const clusterId = parseInt(id.replace('cluster-pie-', ''))
    const source = map.getSource('villages-source')
    if (!source) return

    // Сначала пробуем синхронно из уже загруженных тайлов
    const clusterFeatures = map.querySourceFeatures('villages-source', {
      filter: ['==', ['get', 'cluster_id'], clusterId]
    })

    if (clusterFeatures.length > 0) {
      const props = clusterFeatures[0].properties
      const counts = {
        yellow:      props.yellow      || 0,
        lightBlue:   props.lightBlue   || 0,
        blue:        props.blue        || 0,
        violet:      props.violet      || 0,
        green:       props.green       || 0,
        gray:        props.gray        || 0,
        point_count: props.point_count || 1,
      }
      const total = counts.yellow + counts.lightBlue + counts.blue +
                    counts.violet + counts.green + counts.gray
      if (total > 0) {
        generatePieImage(id, counts)
        clusterCache.set(clusterId, getClusterSignature(counts))
        return
      }
    }

    // Заглушка пока данные не готовы
    generatePieImage(id, { point_count: 1, gray: 1 })

    // Асинхронно получаем реальные данные
    source.getClusterLeaves(clusterId, Infinity, 0, (err, leaves) => {
      if (err || !leaves?.length) return
      const counts = { yellow: 0, lightBlue: 0, blue: 0, violet: 0, green: 0, gray: 0 }
      leaves.forEach(leaf => {
        const p = leaf.properties?.preset || ''
        if (p === 'islands#yellowCircleDotIconWithCaption')         counts.yellow++
        else if (p === 'islands#lightBlueCircleDotIconWithCaption') counts.lightBlue++
        else if (p === 'islands#blueCircleDotIconWithCaption')      counts.blue++
        else if (p === 'islands#violetCircleDotIconWithCaption')    counts.violet++
        else if (p === 'islands#greenCircleDotIconWithCaption')     counts.green++
        else                                                         counts.gray++
      })
      counts.point_count = leaves.length
      if (map.hasImage(id)) map.removeImage(id)
      generatePieImage(id, counts)
      clusterCache.set(clusterId, getClusterSignature(counts))
      map.triggerRepaint()
    })
  })

  // moveend и zoomend — только после завершения, с кэшем не лагает
  map.on('moveend', updateClusterIcons)
  map.on('zoomend', updateClusterIcons)

  // sourcedata — один раз после загрузки данных
  map.on('sourcedata', (e) => {
    if (e.sourceId !== 'villages-source' || !e.isSourceLoaded) return
    if (sourcedataTimer) clearTimeout(sourcedataTimer)
    sourcedataTimer = setTimeout(updateClusterIcons, 100)
  })

    // Кластерные иконки (пай-чарты)
    map.addLayer({
      id: 'village-clusters', type: 'symbol', source: 'villages-source',
      filter: ['has', 'point_count'],
      layout: {
        visibility: initialVillVisibility,
        'icon-image': ['concat', 'cluster-pie-', ['get', 'cluster_id']],
        'icon-allow-overlap': true,
        'icon-size': 1.0
      }
    })

    // Клик по кластеру — раскрываем
    map.on('click', 'village-clusters', async (e) => {
      const features = map.queryRenderedFeatures(e.point, { layers: ['village-clusters'] })
      if (!features.length) return
      const clusterId = features[0].properties.cluster_id
      const source = map.getSource('villages-source')
      if (source) {
        const zoom = await source.getClusterExpansionZoom(clusterId)
        map.flyTo({ center: features[0].geometry.coordinates, zoom: zoom + 0.5 })
      }
    })

    setupPopup('unclustered-villages', villagePopupHtml, true)
    setupPopup('unclustered-villages-labels', villagePopupHtml, true)

  } else {
    map.getSource('villages-source').setData(villagesData)
  }

  // 4. Линии дорог
  const roadLinesData = fixGeoJsonCoordinates(mapStore.allVillagesLine)
  if (roadLinesData?.features?.length > 0) {
    if (!map.getSource('road-lines-source')) {
      map.addSource('road-lines-source', { type: 'geojson', data: roadLinesData })
      map.addLayer({
        id: 'road-lines-layer', type: 'line', source: 'road-lines-source',
        layout: { visibility: mapStore.isVillLinesPainted ? 'visible' : 'none' },
        paint: { 'line-color': '#0ce442', 'line-width': 2.5 }
      })
      setupPopup('road-lines-layer', (props) => {
        const name = props.hintContent || props.name || 'Линия дороги'
        const cleanLines = (props.balloonContentBody || '')
          .replace(/<\/p>/gi, '\n')
          .replace(/<p[^>]*>/gi, '')
          .replace(/<br\s*\/?>/gi, '\n')
          .replace(/<[^>]+>/g, '')
          .split('\n')
          .map(s => s.replace(/^,\s*/, '').replace(/,\s*$/, '').trim())
          .filter(s => s.length > 0 && s !== ',')

        const rows = cleanLines.map(line => {
          // Строки вида "Ключ: Значение" — ключ жирным чёрным, значение обычным
          const match = line.match(/^([^:：]+)[：:]\s*(.+)$/)
          if (match) {
            return `
              <div class="popup-road-row">
                <span class="popup-road-label">${match[1].trim()}:</span>
                <span class="popup-road-val">${match[2].trim()}</span>
              </div>`
          }
          return `<div class="popup-road-row popup-road-val">${line}</div>`
        }).join('')

        return `<h2>${name}</h2><div class="popup-section">${rows}</div>`
      })
    } else {
      map.getSource('road-lines-source').setData(roadLinesData)
    }
  }
}

// ─── ВОТЧЕРЫ ─────────────────────────────────────────────────────────────────
watch(() => mapStore.searchQueryResult, (newResult) => {
  if (!map || !newResult || typeof newResult !== 'object' || Array.isArray(newResult)) return
  let coordSource = newResult.coordinate || newResult.properties?.coordinate || newResult.geometry?.coordinates
  if (!coordSource) return
  let lat, lng
  if (typeof coordSource === 'string') {
    const parts = coordSource.split(',')
    lat = parseFloat(parts[0]); lng = parseFloat(parts[1])
  } else if (Array.isArray(coordSource)) {
    lat = parseFloat(coordSource[0]); lng = parseFloat(coordSource[1])
  }
  if (isNaN(lat) || isNaN(lng)) return

  document.querySelectorAll('.maplibregl-popup').forEach(p => p.remove())
  const properties = newResult.properties || {}
  let htmlContent = villagePopupHtml({ ...properties, _lat: lat, _lng: lng })
  htmlContent += `<div class="popup-section"><div class="popup-section-title">Координаты:</div><div class="popup-section-value" style="font-family:monospace;font-size:12px;">${lat.toFixed(6)}, ${lng.toFixed(6)}</div></div>`
  if (properties.kato) {
    htmlContent += `<div class="popup-section"><div class="popup-section-title">Код КАТО:</div><div class="popup-section-value">${properties.kato}</div></div>`
  }
  setTimeout(() => {
    map.flyTo({ center: [lng, lat], zoom: 12, essential: true })
    new maplibregl.Popup({ maxWidth: '400px', closeOnClick: false })
      .setLngLat([lng, lat])
      .setHTML(`<div class="custom-map-popup">${htmlContent}</div>`)
      .addTo(map)
  }, 300)
}, { deep: true })

watch(
  () => [headerStore.appliedFiltersConnections, headerStore.appliedFiltersProviders, headerStore.appliedDifferentFilters],
  ([newConn, newProv, newDiff]) => {
    mapStore.updateFilteredConnectionsVillages(newConn)
    mapStore.updateFilteredProvidersVillages(newProv)
    mapStore.updateFilteredDifferentVillages(newDiff)
  },
  { deep: true, immediate: true }
)

watch(() => mapStore.allFilteredVillages, (newVal) => {
  if (!map || !map.getSource('villages-source')) return
  const raw = (newVal?.length > 0) ? newVal : mapStore.allVillages
  map.getSource('villages-source').setData(prepareVillagesData(raw))
}, { deep: true })

watch(() => mapStore.allVillagesLine, (newLines) => {
  if (!map || !newLines?.length || !map.getSource('road-lines-source')) return
  map.getSource('road-lines-source').setData(fixGeoJsonCoordinates(newLines))
}, { deep: true })

watch(() => mapStore.isWebPainted,      (v) => { if (map?.getLayer('web-layer'))        map.setLayoutProperty('web-layer',        'visibility', v ? 'visible' : 'none') })
watch(() => mapStore.isLinePainted,     (v) => { if (map?.getLayer('lines-layer'))      map.setLayoutProperty('lines-layer',      'visibility', v ? 'visible' : 'none') })
watch(() => mapStore.isVillLinesPainted,(v) => { if (map?.getLayer('road-lines-layer')) map.setLayoutProperty('road-lines-layer', 'visibility', v ? 'visible' : 'none') })
watch(() => mapStore.isVillagesPainted, (v) => {
  if (!map) return
  const vis = v ? 'visible' : 'none'
  if (map.getLayer('unclustered-villages'))        map.setLayoutProperty('unclustered-villages',        'visibility', vis)
  if (map.getLayer('unclustered-villages-labels')) map.setLayoutProperty('unclustered-villages-labels', 'visibility', vis)
  if (map.getLayer('village-clusters'))            map.setLayoutProperty('village-clusters',            'visibility', vis)
})

const cleanupAndRerender = () => {
  const layersToClean = ['regions-layer', 'lines-layer', 'unclustered-villages',
    'unclustered-villages-labels', 'village-clusters', 'web-layer', 'road-lines-layer']
  const sourcesToClean = ['regions-source', 'lines-source', 'villages-source', 'web-source', 'road-lines-source']
  layersToClean.forEach(l => { if (map.getLayer(l)) map.removeLayer(l) })
  sourcesToClean.forEach(s => { if (map.getSource(s)) map.removeSource(s) })
  renderAllBackendLayers()
  emit('styleChanged')
}

watch(() => mapStore.currentStyle, (newStyleKey) => {
  if (!map) return
  const newStyle = typeof styles[newStyleKey] === 'function' ? styles[newStyleKey]() : styles[newStyleKey]
  map.setStyle(newStyle)
  map.once('idle', cleanupAndRerender)
})

watch(() => theme.value, () => {
  if (!map || mapStore.currentStyle !== 'osm') return
  map.setStyle(getOsmStyle())
  map.once('idle', cleanupAndRerender)
})

// ─── MOUNTED ─────────────────────────────────────────────────────────────────
onMounted(async () => {
  const styleKey = mapStore.currentStyle || 'osm'
  const initialStyle = typeof styles[styleKey] === 'function' ? styles[styleKey]() : styles[styleKey]

  map = new maplibregl.Map({
    container: mapContainer.value,
    style: initialStyle,
    center: props.center,
    zoom: props.zoom,
  })

  mapInstance.value = map

  map.on('load', () => {
    isMapLoaded.value = true
    renderAllBackendLayers()

    if (typeof mapStore.fetchAllVillagesAsync === 'function')  mapStore.fetchAllVillagesAsync()
    if (typeof mapStore.fetchAllRegionsAsync === 'function')   mapStore.fetchAllRegionsAsync()
    if (typeof mapStore.fetchPaintLineAsync === 'function')    mapStore.fetchPaintLineAsync()
    if (typeof mapStore.fetchPaintWebAsync === 'function')     mapStore.fetchPaintWebAsync()
    if (typeof mapStore.fetchVillageLinesAsync === 'function') mapStore.fetchVillageLinesAsync()

    watch(() => mapStore.allVillages,      (v) => { if (v?.length) renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.allRegions,       (v) => { if (v?.length) renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.paintLineGeoInfo, (v) => { if (v?.length) renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.paintWebGeoInfo,  (v) => { if (v?.length) renderAllBackendLayers() }, { deep: true })
  })
})

defineExpose({ map, mapInstance })
</script>

<style scoped lang="scss">
.map-component-wrapper {
  position: relative; width: 100%; height: 100%; z-index: 1;
}
.map-container {
  width: 100%; height: 100%; background-color: #111111;
}
.connectionCount {
  z-index: 90; position: absolute; width: 390px; height: 78px;
  right: 20px; bottom: 20px; border-radius: 10px;
  transition: background-color 0.3s ease, border-color 0.3s ease;
  &._dark {
    background: #1e1e24; box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.08);
    .connectionCountText { color: #ffffff; }
    .connectionCountGlav { color: #0fc4f1; }
    .connectionImg { opacity: 0.9; }
  }
  &._light {
    background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border: 1px solid rgba(0,0,0,0.08);
    .connectionCountText { color: #1e1e24; }
    .connectionCountGlav { color: #0086d1; }
    .connectionImg { opacity: 1; }
  }
}
.connectionCountText { font-family: Arial, sans-serif; font-weight: 600; font-size: 14px; }
.connectionCountGlav { margin-left: 105px; line-height: 35px; margin-top: 0; margin-bottom: 0; }
.connectionNumber { display: flex; flex-direction: row; margin-left: 10px; list-style: none; padding: 0; margin-top: 0; margin-bottom: 0; }
.connectionNumberLi { margin-left: 41px; }
.connectionImg { margin-left: 15px; margin-top: 5px; }

:deep(.custom-map-popup) {
  font-family: Arial, sans-serif; color: #333333; padding: 5px;
  font-size: 14px; line-height: 1.5; max-height: 250px; overflow-y: auto; overflow-x: hidden;
  h2, h3 { margin-top: 0; margin-bottom: 8px; color: #0086d1; font-size: 16px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
  &::-webkit-scrollbar { width: 5px; }
  &::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
  &::-webkit-scrollbar-thumb { background: #0086d1; border-radius: 4px; }
  .popup-section { margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0;
    &:last-child { border-bottom: none; margin-bottom: 0; } }
  .popup-section-title { font-weight: bold; font-size: 13px; color: #333; margin-bottom: 3px; }
  .popup-connection-item { font-size: 13px; color: #0086d1; line-height: 1.6; }
  .popup-section-value { font-size: 13px; color: #0086d1; line-height: 1.5; }
  .popup-comment { color: #555; font-style: italic; }

  .popup-road-row {
    display: flex;
    flex-direction: column;
    margin-bottom: 5px;
    line-height: 1.5;
  }
  .popup-road-label {
    font-weight: 700;
    font-size: 13px;
    color: #222;
  }
  .popup-road-val {
    font-size: 13px;
    color: #333;
  }
}
:deep(.maplibregl-popup-content) {
  border-radius: 8px; box-shadow: 0px 4px 15px rgba(0,0,0,0.15); padding: 12px 16px; width: 320px;
}
</style>