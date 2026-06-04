<template>
	<div class="map-component-wrapper">
		<div ref="mapContainer" class="map-container" />

		<!-- Спиннер пока карта не загрузилась -->
    	<MyMapLoading v-if="!isMapLoaded" />

		<div class="connectionCount" :class="`_${theme}`">
			<div v-if="!isMicroProvider">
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
			<div v-else>
				<p class="webdesign">Web-Design.kz</p>
			</div>
		</div>
		<MapControls :map="mapInstance" />
		<slot />
	</div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted, computed} from 'vue'
import { useMapStore } from '@/stores/mapStore' 
import { useHeaderStore } from '@/stores/headerStore'
import { useI18n } from 'vue-i18n'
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
const { t } = useI18n()
const { theme } = useTheme()
const isMapLoaded = ref(false)

const mapContainer = ref(null)
const mapInstance = ref(null)
const mapRef = ref(null)
let map = null
// Переменная для роли пользователя (чтобы использовать внутри computed ниже)
const forceDisableMicroMode = ref(false)

// ПРАВИЛЬНОЕ ОДНОКРАТНОЕ ОБЪЯВЛЕНИЕ:
// Переменная автоматически становится true, если включен хотя бы один фильтр микропровайдеров.
// При этом учитывается роль пользователя, пришедшая из бэкенда.
const isMicroProvider = computed(() => {
	if (forceDisableMicroMode.value) return false
	
	return !!(mapStore.appliedMicroproviderFilters && mapStore.appliedMicroproviderFilters.length > 0)
})

onUnmounted(() => {
  if (map) {
    map.remove()
    map = null
  }
})

// --- КООРДИНАТЫ ---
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

  // Вспомогательная функция: меняет [lat, lng, ...alt] на [lng, lat, ...alt]
  // Оператор ...rest гарантирует, что 3D-координата (высота) не потеряется
  const reverseCoord = (coord) => {
    if (!Array.isArray(coord) || coord.length < 2) return coord
    const [lat, lng, ...rest] = coord
    return [lng, lat, ...rest]
  }

  features.forEach(feature => {
    // 1. Исправление инвертированных координат для всех типов геометрий
    if (feature.geometry && feature.geometry.coordinates) {
      const type = feature.geometry.type
      
      if (type === 'Point') {
        feature.geometry.coordinates = reverseCoord(feature.geometry.coordinates)
      } else if (type === 'LineString' || type === 'MultiPoint') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(reverseCoord)
      } else if (type === 'Polygon' || type === 'MultiLineString') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(ring => ring.map(reverseCoord))
      } else if (type === 'MultiPolygon') {
        feature.geometry.coordinates = feature.geometry.coordinates.map(polygon => 
          polygon.map(ring => ring.map(reverseCoord))
        )
      }
    }

    // 2. Перенос Leaflet-стилей (options) в GeoJSON-свойства (properties) для MapLibre
    if (feature.options) {
      if (!feature.properties) feature.properties = {}
      
      // Расширенный список стандартных опций Leaflet, которые могут пригодиться в стилях MapLibre
      const styleKeys = ['fillColor', 'strokeColor', 'color', 'weight', 'opacity', 'fillOpacity']
      
      styleKeys.forEach(key => {
        if (feature.options[key] !== undefined && feature.properties[key] === undefined) {
          feature.properties[key] = feature.options[key]
        }
      })
    }
  })

  return { type: 'FeatureCollection', features }
}

// --- СТИЛИ КАРТЫ ---
const osmStyleLight = {
  version: 8,
  sources: { 'osm': { type: 'raster', tiles: ['https://a.tile.openstreetmap.org/{z}/{x}/{y}.png'], tileSize: 256 } },
  layers: [{ id: 'osm', type: 'raster', source: 'osm', minzoom: 0, maxzoom: 19 }]
}
const osmStyleDark = {
  version: 8,
  sources: { 'osm': { type: 'raster', tiles: ['https://cartodb-basemaps-a.global.ssl.fastly.net/dark_all/{z}/{x}/{y}.png'], tileSize: 256 } },
  layers: [{ id: 'osm', type: 'raster', source: 'osm', minzoom: 0, maxzoom: 19 }]
}
const getOsmStyle = () => theme.value === 'dark' ? osmStyleDark : osmStyleLight
const satelliteStyle = {
  version: 8,
  sources: { 'satellite': { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 17 } },
  layers: [{ id: 'satellite', type: 'raster', source: 'satellite', minzoom: 0, maxzoom: 22 }]
}
const hybridStyle = {
  version: 8,
  sources: {
    'satellite': { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 17 },
    'labels': { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 19 },
    'roads': { type: 'raster', tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}'], tileSize: 256, maxzoom: 19 }
  },
  layers: [
    { id: 'satellite', type: 'raster', source: 'satellite', minzoom: 0, maxzoom: 19 },
    { id: 'roads', type: 'raster', source: 'roads', minzoom: 0, maxzoom: 19 },
    { id: 'labels', type: 'raster', source: 'labels', minzoom: 0, maxzoom: 19 }
  ]
}
const styles = { osm: getOsmStyle, satellite: satelliteStyle, hybrid: hybridStyle }

// --- ГЕНЕРАЦИЯ ПИРОГА (Поднята выше для предотвращения ReferenceError) ---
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
  const size = 50
  const r = 22
  const cx = 25, cy = 25

  const canvas = document.createElement('canvas')
  canvas.width = size; canvas.height = size
  const ctx = canvas.getContext('2d')

  let currentAngle = -Math.PI / 2
  let hasSlices = false

  Object.entries(counts).forEach(([color, val]) => {
    if (val === 0) return
    hasSlices = true
    const sliceAngle = (val / total) * Math.PI * 2
    ctx.beginPath()
    ctx.moveTo(cx, cy)
    ctx.arc(cx, cy, r, currentAngle, currentAngle + sliceAngle)
    ctx.closePath()
    ctx.fillStyle = color
    ctx.fill()
    ctx.strokeStyle = '#333'
    ctx.lineWidth = 1
    ctx.stroke()
    currentAngle += sliceAngle
  })

  if (!hasSlices) {
    ctx.beginPath()
    ctx.arc(cx, cy, r, 0, Math.PI * 2)
    ctx.fillStyle = '#bec0c2'
    ctx.fill()
  }

  ctx.beginPath()
  ctx.arc(cx, cy, 9, 0, Math.PI * 2)
  ctx.fillStyle = '#edf7f7'
  ctx.fill()
  ctx.strokeStyle = '#333'
  ctx.lineWidth = 1
  ctx.stroke()

  ctx.fillStyle = '#000'
  ctx.font = 'bold 11px Arial'
  ctx.textAlign = 'center'
  ctx.textBaseline = 'middle'
  ctx.fillText(String(total), cx, cy)

  const imageData = ctx.getImageData(0, 0, size, size)
  try {
    if (map.hasImage(id)) map.removeImage(id)
    map.addImage(id, imageData)
  } catch(e) { console.error(e) }
}

// --- ПОПАП ---
let activePopup = null; // Хранит ссылку на текущий открытый попап

const setupPopup = (layerId, htmlTemplateFunc) => {
  map.on('click', layerId, (e) => {
    // 1. Если попап уже есть, закрываем его
    if (activePopup) {
      activePopup.remove();
      activePopup = null;
    }

    if (!e.features.length) return;
    
    // 2. Берем только первый объект, чтобы не плодить окна
    const properties = e.features[0].properties;

    // 3. Создаем новый и сохраняем его в переменную
    activePopup = new maplibregl.Popup({ maxWidth: '400px' })
      .setLngLat(e.lngLat)
      .setHTML(`<div class="custom-map-popup">${htmlTemplateFunc(properties)}</div>`)
      .addTo(map);

  });

  map.on('mouseenter', layerId, () => { map.getCanvas().style.cursor = 'pointer'; });
  map.on('mouseleave', layerId, () => { map.getCanvas().style.cursor = ''; });
}

const getMicroProviderColor = (firstName) => {
	const name = (firstName || '').toLowerCase()
	if (name.includes('наби') || name.includes('nabi')) {
		return { fill: '#1a6b2e', stroke: '#0d4a1f' }
	}
	if (name.includes('оралтранс') || name.includes('oraltrans') || name.includes('управляющая')) {
		return { fill: '#ff6600', stroke: '#cc4400' }
	}
	return null
}

	const villagePopupHtml = (props) => {
		const name = props.hintContent || props.name || 'Без названия'
		const rawBody = props.balloonContentBody || ''

		// Заменяем h3 на специальный разделитель перед разбивкой
		const prepared = rawBody
			.replace(/<h3[^>]*>(.*?)<\/h3>/gi, '\n###$1\n')  // h3 → ###Заголовок
			.replace(/<\/p>\s*,?\s*<br\s*\/?>/gi, '\n')       // </p>, <br> → перенос
			.replace(/<\/p>/gi, '\n')
			.replace(/<p[^>]*>/gi, '')
			.replace(/<br\s*\/?>/gi, '\n')
			.replace(/<[^>]+>/g, '')

		const lines = prepared
			.split('\n')
			.map(s => s.replace(/,\s*$/, '').replace(/^\s*,/, '').trim())
			.filter(s => s.length > 0)

		const sectionMap = {
			connections: [],
			region: '',
			people: '',
			amc: [],
			comment: '',
			plans: {}
		}

		let currentSection = null
		let currentPlanYear = null

		lines.forEach(line => {
			// Строки начинающиеся с ### это заголовки секций (бывшие h3)
			if (line.startsWith('###')) {
			const header = line.replace('###', '').trim().toLowerCase()
			
			if (header.includes('подключени')) {
				currentSection = 'connections'
				currentPlanYear = null
			} else if (header.includes('район')) {
				currentSection = 'region'
				currentPlanYear = null
			} else if (header.includes('населен')) {
				currentSection = 'people'
				currentPlanYear = null
			} else if (header.includes('амс') || header.includes('amc')) {
				currentSection = 'amc'
				currentPlanYear = null
			} else if (header.includes('комментар')) {
				currentSection = 'comment'
				currentPlanYear = null
			} else {
				// Планы: "План 2022:", "План на 2022 год:" и т.д.
				const planMatch = header.match(/план[^:]*(\d{4})/)
				if (planMatch) {
				currentSection = 'plan'
				currentPlanYear = planMatch[1]
				if (!sectionMap.plans[currentPlanYear]) sectionMap.plans[currentPlanYear] = []
				}
			}
			return
			}

			// Обычная строка — добавляем в текущую секцию
			if (!currentSection || line.length === 0) return

			if (currentSection === 'connections') sectionMap.connections.push(line)
			else if (currentSection === 'region') { if (!sectionMap.region) sectionMap.region = line }
			else if (currentSection === 'people') { if (!sectionMap.people) sectionMap.people = line }
			else if (currentSection === 'amc') sectionMap.amc.push(line)
			else if (currentSection === 'comment') sectionMap.comment += (sectionMap.comment ? ' ' : '') + line
			else if (currentSection === 'plan' && currentPlanYear) sectionMap.plans[currentPlanYear].push(line)
		})

		const sections = []

		if (sectionMap.connections.length > 0) {
			sections.push(`
			<div class="popup-section">
				<div class="popup-section-title">Подключения:</div>
				${sectionMap.connections.map(c => `<div class="popup-connection-item">${c}</div>`).join('')}
			</div>
			`)
		}

		if (sectionMap.region) {
			sections.push(`
			<div class="popup-section">
				<div class="popup-section-title">Район:</div>
				<div class="popup-section-value">${sectionMap.region}</div>
			</div>
			`)
		}

		if (sectionMap.people) {
			sections.push(`
			<div class="popup-section">
				<div class="popup-section-title">Население:</div>
				<div class="popup-section-value">${sectionMap.people}</div>
			</div>
			`)
		}

		if (sectionMap.amc.length > 0) {
			sections.push(`
			<div class="popup-section">
				<div class="popup-section-title">АМС:</div>
				${sectionMap.amc.map(a => `<div class="popup-section-value">${a}</div>`).join('')}
			</div>
			`)
		}

		if (sectionMap.comment) {
			sections.push(`
			<div class="popup-section">
				<div class="popup-section-title">Комментарии:</div>
				<div class="popup-section-value popup-comment">${sectionMap.comment}</div>
			</div>
			`)
		}

		Object.keys(sectionMap.plans).sort().forEach(year => {
			const planItems = sectionMap.plans[year]
			if (planItems.length > 0) {
			sections.push(`
				<div class="popup-section">
				<div class="popup-section-title">План ${year}:</div>
				${planItems.map(p => `<div class="popup-section-value">${p}</div>`).join('')}
				</div>
			`)
			}
		})

		const content = sections.length > 0
			? sections.join('')
			: `<div>${prepared.replace(/###/g, '<b>').replace(/\n/g, '<br>')}</div>`

		return `<h2>${name}</h2>${content}`
	}

// --- ОТРИСОВКА ВСЕХ СЛОЕВ ---
const renderAllBackendLayers = () => {
  if (!map || !map.setStyle) return

  // 1. Регионы
  const regionsData = fixGeoJsonCoordinates(mapStore.allRegions)
  if (regionsData.features.length > 0) {
    if (!map.getSource('regions-source')) {
      map.addSource('regions-source', { type: 'geojson', data: regionsData })
      map.addLayer({
        id: 'regions-layer', type: 'fill', source: 'regions-source',
        layout: { 'visibility': 'visible' },
        paint: { 'fill-color': '#00ABC2', 'fill-opacity': 0.15, 'fill-outline-color': '#00ABC2' }
      })
      setupPopup('regions-layer', (props) => `<p style="font-size:16px;"><b>${props.hintContent || ''}</b><br>КАТО: ${props.kato || ''}</p>`)
    } else {
      map.getSource('regions-source').setData(regionsData)
    }
  }

  // 2. Линии связи (ВОЛС)
  const linesData = fixGeoJsonCoordinates(mapStore.paintLineGeoInfo)
  if (linesData?.features) {
    linesData.features.forEach(feature => {
      const name = feature.properties?.hintContent || '';
      let detectedColor = '#0000FF';
      if (name.trim().toLowerCase().startsWith('к')) {
        detectedColor = '#FF0000';
      } else if (name.trim().toLowerCase().startsWith('г')) {
        detectedColor = '#0000FF';
      }
      if (!feature.properties) feature.properties = {}
      feature.properties.computedColor = detectedColor;
    });
  }

  if (linesData.features.length > 0) {
    if (!map.getSource('lines-source')) {
      map.addSource('lines-source', { type: 'geojson', data: linesData })
      map.addLayer({
        id: 'lines-layer', type: 'line', source: 'lines-source',
        layout: { 'visibility': mapStore.isLinePainted ? 'visible' : 'none' },
        paint: { 
          'line-color': ['coalesce', ['get', 'computedColor'], '#0086d1'], 
          'line-width': 4,
          'line-opacity': 0.85 
        }
      })
      setupPopup('lines-layer', (props) => {
        const body = (props.balloonContentBody || '').replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, '<br>')
        return `<h3>${props.hintContent || ''}</h3><div>${body}</div>`
      })
    } else {
      map.getSource('lines-source').setData(linesData)
    }
  }

  // 3. Деревни и ПАЙ-ЧАРТЫ
  const rawVillages = mapStore.allFilteredVillages?.length > 0 ? mapStore.allFilteredVillages : mapStore.allVillages
  const villagesData = fixGeoJsonCoordinates(rawVillages)

  villagesData.features.forEach(feature => {
    if (!feature.properties) feature.properties = {}
    const count = Number(feature.properties.connection_count || feature.properties.connections || feature.properties.count || 0)
    let preset = 'islands#grayCircleDotIconWithCaption'
    let computedColor = '#bec0c2' // Дефолтный серый для 0 подключений

    if (count === 1) { preset = 'islands#yellowCircleDotIconWithCaption'; computedColor = '#f2cf0a' }
    else if (count >= 2 && count <= 3) { preset = 'islands#lightBlueCircleDotIconWithCaption'; computedColor = '#a2c8eb' }
    else if (count >= 4 && count <= 6) { preset = 'islands#blueCircleDotIconWithCaption'; computedColor = '#64aae8' }
    else if (count >= 7 && count <= 9) { preset = 'islands#violetCircleDotIconWithCaption'; computedColor = '#c41ac4' }
    else if (count >= 10) { preset = 'islands#greenCircleDotIconWithCaption'; computedColor = '#31de31' }

    feature.properties.preset = preset
    feature.properties.computedColor = computedColor
  })
  const initialVillVisibility = mapStore.isVillagesPainted !== false ? 'visible' : 'none'

  if (!map.getSource('villages-source')) {
    map.addSource('villages-source', {
      type: 'geojson',
      data: villagesData.features.length > 0 ? villagesData : { type: 'FeatureCollection', features: [] },
      cluster: true, 
      clusterMaxZoom: 14, 
      clusterRadius: 60,
      clusterProperties: {
        'yellow':    ['+', ['case', ['==', ['get', 'preset'], 'islands#yellowCircleDotIconWithCaption'], 1, 0]],
        'lightBlue': ['+', ['case', ['==', ['get', 'preset'], 'islands#lightBlueCircleDotIconWithCaption'], 1, 0]],
        'blue':      ['+', ['case', ['==', ['get', 'preset'], 'islands#blueCircleDotIconWithCaption'], 1, 0]],
        'violet':    ['+', ['case', ['==', ['get', 'preset'], 'islands#violetCircleDotIconWithCaption'], 1, 0]],
        'green':     ['+', ['case', ['==', ['get', 'preset'], 'islands#greenCircleDotIconWithCaption'], 1, 0]],
        'gray':      ['+', ['case', ['!', ['in', ['get', 'preset'], ['literal', ['islands#yellowCircleDotIconWithCaption', 'islands#lightBlueCircleDotIconWithCaption', 'islands#blueCircleDotIconWithCaption', 'islands#violetCircleDotIconWithCaption', 'islands#greenCircleDotIconWithCaption']]]], 1, 0]]
      }
    })
    // Одиночные маркеры деревень (привязка к вычисленному цвету подключений)
    map.addLayer({
      id: 'unclustered-villages', type: 'circle', source: 'villages-source',
      filter: ['!', ['has', 'point_count']],
      layout: { 'visibility': initialVillVisibility },
      paint: {
        'circle-color': ['coalesce', ['get', 'computedColor'], '#999999'],
        'circle-radius': 7,
        'circle-stroke-width': 1.5,
        'circle-stroke-color': '#ffffff'
      }
    })

    map.addLayer({
		id: 'unclustered-villages-labels',
		type: 'symbol',
		source: 'villages-source',
		filter: ['!', ['has', 'point_count']],
		layout: {
			'visibility': initialVillVisibility,
			'text-field': ['coalesce', ['get', 'hintContent'], ['get', 'name'], ''],
        'text-font': ['Noto Sans Regular', 'Arial HTML5', 'sans-serif'],
        'text-size': 12,
        // Смещение текста: [вправо, вниз] относительно точки (смещаем чуть вправо и вверх, чтобы не перекрывать кружок)
        'text-offset': [0.8, -0.6], 
        'text-anchor': 'left',
        // Предотвращает исчезновение текста при наложении на другие важные иконки, если нужно
        'text-allow-overlap': false, 
        'text-max-width': 10
      },
      paint: {
        // Цвет текста (черный или белый в зависимости от подложки, сделаем универсальный темный)
        'text-color': theme.value === 'dark' ? '#ffffff' : '#1e293b',
        // Белая или темная обводка вокруг букв, чтобы текст легко читался на любом типе карты (OSM/Спутник)
        'text-halo-color': theme.value === 'dark' ? '#000000' : '#ffffff',
        'text-halo-width': 1.5
      }
    })

    // Ленивая генерация изображений пирогов
    map.on('styleimagemissing', (e) => {
      const id = e.id
      if (!id.startsWith('cluster-pie-')) return
      const clusterId = parseInt(id.replace('cluster-pie-', ''))
      const source = map.getSource('villages-source')
      if (!source) return

      generatePieImage(id, { point_count: 1, gray: 1 })

      source.getClusterLeaves(clusterId, Infinity, 0, (err, leaves) => {
        if (err || !leaves?.length) return

        const counts = { yellow: 0, lightBlue: 0, blue: 0, violet: 0, green: 0, gray: 0 }
        let total = leaves.length

        leaves.forEach(leaf => {
          const p = leaf.properties?.preset || ''
          if (p === 'islands#yellowCircleDotIconWithCaption') counts.yellow++
          else if (p === 'islands#lightBlueCircleDotIconWithCaption') counts.lightBlue++
          else if (p === 'islands#blueCircleDotIconWithCaption') counts.blue++
          else if (p === 'islands#violetCircleDotIconWithCaption') counts.violet++
          else if (p === 'islands#greenCircleDotIconWithCaption') counts.green++
          else counts.gray++
        })

        if (map.hasImage(id)) map.removeImage(id)
        generatePieImage(id, {
			yellow: counts.yellow,
			lightBlue: counts.lightBlue,
			blue: counts.blue,
			violet: counts.violet,
			green: counts.green,
			gray: counts.gray,
			point_count: total
		})
        map.triggerRepaint()
      })
    });

    map.addLayer({
      id: 'village-clusters', type: 'symbol', source: 'villages-source',
      filter: ['has', 'point_count'],
      layout: {
        'visibility': initialVillVisibility,
        'icon-image': ['concat', 'cluster-pie-', ['get', 'cluster_id']],
        'icon-allow-overlap': true,
        'icon-size': 1.0
      }
    })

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
	setupPopup('unclustered-villages', villagePopupHtml)
	setupPopup('unclustered-villages-labels', villagePopupHtml) 
  } else {
    map.getSource('villages-source').setData(villagesData || { type: 'FeatureCollection', features: [] })
  }

  // 4. Покрытие сети
  const webData = fixGeoJsonCoordinates(mapStore.paintWebGeoInfo)
  if (webData.features.length > 0) {
    if (!map.getSource('web-source')) {
      map.addSource('web-source', { type: 'geojson', data: webData })
      map.addLayer({
        id: 'web-layer', type: 'fill', source: 'web-source',
        layout: { 'visibility': mapStore.isWebPainted ? 'visible' : 'none' },
        paint: { 'fill-color': ['coalesce', ['get', 'fillColor'], '#37b8ef'], 'fill-opacity': 0.4, 'fill-outline-color': '#0086d1' }
      })
      setupPopup('web-layer', (props) => {
        const body = (props.balloonContentBody || '').replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, '<br>')
        return `<h3>${props.hintContent || 'Зона покрытия'}</h3><div>${body}</div>`
      })
    } else {
      map.getSource('web-source').setData(webData)
    }
  }

  // 5. Линии дорог
  const roadLinesData = fixGeoJsonCoordinates(mapStore.allVillagesLine)
  if (roadLinesData?.features?.length > 0) {
    if (!map.getSource('road-lines-source')) {
      map.addSource('road-lines-source', { type: 'geojson', data: roadLinesData })
      map.addLayer({
        id: 'road-lines-layer', type: 'line', source: 'road-lines-source',
        layout: { 'visibility': mapStore.isVillLinesPainted ? 'visible' : 'none' },
        paint: { 'line-color': '#0ce442', 'line-width': 2.5 }
      })

	setupPopup('road-lines-layer', (props) => {
		const name = props.hintContent || props.name || 'Линия дороги'
		const rawBody = props.balloonContentBody || ''

		// Убираем запятые, теги и лишние пробелы
		const cleanBody = rawBody
			.replace(/<\/p>/gi, '\n')
			.replace(/<p[^>]*>/gi, '')
			.replace(/<[^>]+>/g, '')
			.split('\n')
			.map(s => s.replace(/^,\s*/, '').replace(/,\s*$/, '').trim())
			.filter(s => s.length > 0 && s !== ',')
			.join('\n')

		const sections = []

		// Подключения
		const connectMatch = cleanBody.replace(/<br>/g, '\n').match(/Подключения:([\s\S]*?)(?=Район:|Население:|Комментарии:|$)/i)
		if (connectMatch) {
			const connections = connectMatch[1]
			.split('\n')
			.map(s => s.replace(/<[^>]+>/g, '').trim())
			.filter(s => s.length > 0)
			if (connections.length > 0) {
			sections.push(`
				<div class="popup-section">
				<div class="popup-section-title">Подключения:</div>
				${connections.map(c => `<div class="popup-connection-item">${c}</div>`).join('')}
				</div>
			`)
			}
		}

		// Район
		const regionMatch = cleanBody.replace(/<br>/g, '\n').match(/Район:([\s\S]*?)(?=Население:|Комментарии:|$)/i)
		if (regionMatch) {
			const region = regionMatch[1].replace(/<[^>]+>/g, '').trim()
			if (region) {
			sections.push(`
				<div class="popup-section">
				<div class="popup-section-title">Район:</div>
				<div class="popup-section-value">${region}</div>
				</div>
			`)
			}
		}

		const content = sections.length > 0
			? sections.join('')
			: `<div>${cleanBody}</div>`

		return `<h2>${name}</h2>${content}`
		})

    } else {
      map.getSource('road-lines-source').setData(roadLinesData)
    }
  }

	// 6. Микропровайдеры (Исправлено формирование GeoJSON)
	const rawMicroFeaturesList = mapStore.allMicroProviderGeoInfo || []
		const rawMicroCollection = {
		type: 'FeatureCollection',
		features: rawMicroFeaturesList.map(f => {
			const customColor = getMicroProviderColor(f.first_name)
			return {
			type: 'Feature',
			id: f.id,
			geometry: f.geometry,
			properties: {
				id: f.id,
				first_name: f.first_name,
				fillColor: customColor ? customColor.fill : (f.options?.fillColor || '#00c329'),
				strokeColor: customColor ? customColor.stroke : (f.options?.strokeColor || '#000000'),
				balloonContentBody: f.balloonContentBody || f.first_name || '',
				hintContent: f.hintContent || f.first_name || ''
			}
			}
		})
	}
	const microData = fixGeoJsonCoordinates(rawMicroCollection)
		if (!map.getSource('micro-source')) {
			map.addSource('micro-source', { type: 'geojson', data: microData });

			map.addLayer({
			id: 'micro-layer', type: 'fill', source: 'micro-source',
			layout: { 'visibility': mapStore.isMicroPainted ? 'visible' : 'none' },
			paint: { 'fill-color': ['get', 'fillColor'], 'fill-opacity': 0.5 }
			});

			map.addLayer({
			id: 'micro-layer-outline', type: 'line', source: 'micro-source',
			layout: { 'visibility': mapStore.isMicroPainted ? 'visible' : 'none' },
			paint: { 'line-color': ['get', 'strokeColor'], 'line-width': 2 }
			});

			setupPopup('micro-layer', (props) => {
			const body = (props.balloonContentBody || '').replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, '<br>')
			return `<h2>${props.hintContent || props.first_name || ''}</h2><div>${body}</div>`
			});
		} else {
			map.getSource('micro-source').setData(microData);
		}
		mapInstance.value = map 
		emit('ready', map)
	}

// --- ВОТЧЕРЫ ---
watch(() => mapStore.searchQueryResult, (newResult) => {
  if (!map || !newResult || Array.isArray(newResult) || Object.keys(newResult).length === 0) return

  let coordSource = newResult.coordinate || newResult.properties?.coordinate || newResult.geometry?.coordinates
  if (!coordSource) return
  let lat, lng
  if (typeof coordSource === 'string') {
    const parts = coordSource.split(',')
    lat = parseFloat(parts[0]); lng = parseFloat(parts[1])
  } else if (Array.isArray(coordSource)) {
    const first = parseFloat(coordSource[0]); const second = parseFloat(coordSource[1])
    if (first < second) { lng = second; lat = first } else { lng = first; lat = second }
  }
  if (isNaN(lat) || isNaN(lng)) return

  document.querySelectorAll('.maplibre-gl-popup').forEach(p => p.remove())

  // БЫЛО: свой htmlContent с "Местонахождение/Описание"
  // СТАЛО: используем ту же villagePopupHtml что и при клике на точку
  const properties = newResult.properties || {}

  // Добавляем координаты в properties чтобы они отобразились
  const propsWithCoords = {
    ...properties,
    _lat: lat,
    _lng: lng
  }

  // Используем единую функцию попапа
  let htmlContent = villagePopupHtml(propsWithCoords)

  // Добавляем координаты снизу если их нет в balloonContentBody
  htmlContent += `
    <div class="popup-section">
      <div class="popup-section-title">Координаты:</div>
      <div class="popup-section-value detail-coords" style="font-family: monospace; font-size: 12px;">
        ${lat.toFixed(6)}, ${lng.toFixed(6)}
      </div>
    </div>
  `

  // Добавляем КАТО если есть
  if (properties.kato) {
    htmlContent += `
      <div class="popup-section">
        <div class="popup-section-title">Код КАТО:</div>
        <div class="popup-section-value">${properties.kato}</div>
      </div>
    `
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
  () => [mapStore.appliedFiltersConnections, mapStore.appliedFiltersProviders, mapStore.appliedDifferentFilters],
  ([newConn, newProv, newDiff]) => {
    mapStore.updateFilteredConnectionsVillages(newConn)
    mapStore.updateFilteredProvidersVillages(newProv)
    mapStore.updateFilteredDifferentVillages(newDiff)
  },
  { deep: true, immediate: true }
)

watch(() => mapStore.allFilteredVillages, (newVal) => {
  if (!map || !map.getSource('villages-source')) return
  map.getSource('villages-source').setData(fixGeoJsonCoordinates(newVal) || { type: 'FeatureCollection', features: [] })
}, { deep: true })

watch(() => mapStore.allVillagesLine, (newLines) => {
  if (!map || !newLines?.length || !map.getSource('road-lines-source')) return
  map.getSource('road-lines-source').setData(fixGeoJsonCoordinates(newLines))
}, { deep: true })

watch(() => mapStore.isWebPainted, (newValue) => {
  if (!map || !map.getLayer('web-layer')) return
  map.setLayoutProperty('web-layer', 'visibility', newValue ? 'visible' : 'none')
})
watch(() => mapStore.isLinePainted, (newValue) => {
  if (!map || !map.getLayer('lines-layer')) return
  map.setLayoutProperty('lines-layer', 'visibility', newValue ? 'visible' : 'none')
})
watch(() => mapStore.isVillagesPainted, (newValue) => {
  if (!map) return
  const visibility = newValue ? 'visible' : 'none'
  if (map.getLayer('unclustered-villages')) map.setLayoutProperty('unclustered-villages', 'visibility', visibility)
  if (map.getLayer('unclustered-villages-labels')) map.setLayoutProperty('unclustered-villages-labels', 'visibility', visibility)
  if (map.getLayer('village-clusters')) map.setLayoutProperty('village-clusters', 'visibility', visibility)
})
watch(() => mapStore.isVillLinesPainted, (newValue) => {
  if (!map || !map.getLayer('road-lines-layer')) return
  map.setLayoutProperty('road-lines-layer', 'visibility', newValue ? 'visible' : 'none')
})
watch(() => mapStore.isMicroPainted, (newValue) => {
  if (!map) return
  if (map.getLayer('micro-layer')) map.setLayoutProperty('micro-layer', 'visibility', newValue ? 'visible' : 'none')
  if (map.getLayer('micro-layer-outline')) map.setLayoutProperty('micro-layer-outline', 'visibility', newValue ? 'visible' : 'none')
})

watch(() => mapStore.allMicroProviderGeoInfo, (newVal) => {
  if (!map || !map.getSource('micro-source')) return
  const rawCollection = {
    type: 'FeatureCollection',
    features: (newVal || []).map(f => {
      const customColor = getMicroProviderColor(f.first_name)
      return {
        type: 'Feature',
        id: f.id,
        geometry: f.geometry,
        properties: {
          id: f.id,
          first_name: f.first_name,
          fillColor: customColor ? customColor.fill : (f.options?.fillColor || '#00c329'),
          strokeColor: customColor ? customColor.stroke : (f.options?.strokeColor || '#000000'),
          balloonContentBody: f.balloonContentBody || '',
          hintContent: f.hintContent || ''
        }
      }
    })
  }
  map.getSource('micro-source').setData(fixGeoJsonCoordinates(rawCollection))
}, { deep: true })

watch(() => mapStore.currentStyle, (newStyleKey) => {
  if (!map) return
  const newStyle = typeof styles[newStyleKey] === 'function' ? styles[newStyleKey]() : styles[newStyleKey]
  map.setStyle(newStyle)
  map.once('idle', () => {
    const layersToClean = [
      'regions-layer', 'lines-layer', 'unclustered-villages', 
      'unclustered-villages-labels', 'village-clusters', 
      'web-layer', 'road-lines-layer', 'micro-layer', 'micro-layer-outline'
    ]
    const sourcesToClean = ['regions-source', 'lines-source', 'villages-source', 'web-source', 'road-lines-source', 'micro-source']
    layersToClean.forEach(l => { if (map.getLayer(l)) map.removeLayer(l) })
    sourcesToClean.forEach(s => { if (map.getSource(s)) map.removeSource(s) })
    renderAllBackendLayers()
    emit('styleChanged')
  })
})

watch(() => theme.value, () => {
  if (!map || mapStore.currentStyle !== 'osm') return
  map.setStyle(getOsmStyle())
  map.once('idle', () => {
    renderAllBackendLayers()
    emit('styleChanged')
  })
})

// --- MOUNTED (Исправлен Race Condition) ---
onMounted(async () => {
  try {
    if (typeof mapStore.fetchBackendUserAsync === 'function') {
    	await headerStore.fetchBackendUserAsync()
		if ([1, 2, 4].includes(headerStore.backendUserRole)) {
			forceDisableMicroMode.value = true
		}
    }
  } catch (e) {
    console.error('User fetch failed', e)
  }

  // Инициализация карты
  const styleKey = mapStore.currentStyle || 'osm'
  const initialStyle = typeof styles[styleKey] === 'function' ? styles[styleKey]() : styles[styleKey]

  map = new maplibregl.Map({
    container: mapContainer.value,
    style: initialStyle,
    center: props.center,
    zoom: props.zoom,
  })

  // Запуск рендеринга слоев ТОЛЬКО после полной загрузки стиля карты
  map.on('load', () => {
	isMapLoaded.value = true
    renderAllBackendLayers()

    // Теперь безопасно подгружаем асинхронные данные
    if (typeof mapStore.fetchAllVillagesAsync === 'function') mapStore.fetchAllVillagesAsync()
    if (typeof mapStore.fetchAllRegionsAsync === 'function') mapStore.fetchAllRegionsAsync()
    if (typeof mapStore.fetchPaintLineAsync === 'function') mapStore.fetchPaintLineAsync()
    if (typeof mapStore.fetchPaintWebAsync === 'function') mapStore.fetchPaintWebAsync()
    if (typeof mapStore.fetchVillageLinesAsync === 'function') mapStore.fetchVillageLinesAsync()

    // Вотчеры на изменения данных в сторе вызовут перерисовку автоматически
    watch(() => mapStore.allVillages, () => { renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.allRegions, () => { renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.paintLineGeoInfo, () => { renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.paintWebGeoInfo, () => { renderAllBackendLayers() }, { deep: true })
    watch(() => mapStore.allMicroProviderGeoInfo, () => { renderAllBackendLayers() }, { deep: true })
  })
})

defineExpose({ map, mapInstance })
</script>

<style scoped lang="scss">
.map-component-wrapper {
	position: relative;
	width: 100%;
	height: 100%;
	z-index: 1;
}

.map-container {
	width: 100%;
	height: 100%;
	background-color: #111111; 
}

/* Сделали легенду ТЕМНОГО цвета */
.connectionCount {
	z-index: 90;
	position: absolute;
	width: 390px;
	height: 78px;
	right: 20px;
	bottom: 20px;
	border-radius: 10px;
	transition: background-color 0.3s ease, border-color 0.3s ease;
 
	/* ТЁМНАЯ ТЕМА */
	&._dark {
		background: #1e1e24;
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
		border: 1px solid rgba(255, 255, 255, 0.08);
 
		.connectionCountText { color: #ffffff; }
		.connectionCountGlav { color: #0fc4f1; }
		.connectionImg { opacity: 0.9; }
		.webdesign { color: #0fc4f1; }
	}
 
	/* СВЕТЛАЯ ТЕМА */
	&._light {
		background: #ffffff;
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
		border: 1px solid rgba(0, 0, 0, 0.08);
 
		.connectionCountText { color: #1e1e24; }
		.connectionCountGlav { color: #0086d1; }
		.connectionImg { opacity: 1; }
		.webdesign { color: #0086d1; }
	}
}
 
.connectionCountText {
	font-family: Arial, sans-serif;
	font-weight: 600;
	font-size: 14px;
}
.connectionCountGlav {
	margin-left: 105px;
	line-height: 35px;
	margin-top: 0;
	margin-bottom: 0;
}
.connectionNumber {
	display: flex;
	flex-direction: row;
	margin-left: 10px;
	list-style: none;
	padding: 0;
	margin-top: 0;
	margin-bottom: 0;
}
.connectionNumberLi { margin-left: 41px; }
.connectionImg { margin-left: 15px; margin-top: 5px; }
.webdesign {
	font-family: Arial, sans-serif;
	font-weight: 600;
	font-size: 30px;
	text-align: center;
	line-height: 78px;
	margin: 0;
}

/* Стили для кастомного попапа инфо-окна */
:deep(.custom-map-popup) {
	font-family: Arial, sans-serif;
	color: #333333;
	padding: 5px;
	font-size: 14px;
	line-height: 1.5;
	max-height: 250px; 
	overflow-y: auto; 
	overflow-x: hidden; 

	h2, h3 {
		margin-top: 0;
		margin-bottom: 8px;
		color: #0086d1;
		font-size: 16px;
		border-bottom: 1px solid #ddd;
		padding-bottom: 5px;
	}

	table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 5px;
	}

	td {
		padding: 4px 6px;
		vertical-align: top;
		border-bottom: 1px solid #f0f0f0;
	}

	tr:nth-child(even) {
		background-color: #f9f9f9;
	}

	&::-webkit-scrollbar {
		width: 5px;
	}
	&::-webkit-scrollbar-track {
		background: #f1f1f1;
		border-radius: 4px;
	}
	&::-webkit-scrollbar-thumb {
		background: #0086d1;
		border-radius: 4px;
	}
	&::-webkit-scrollbar-thumb:hover {
		background: #005f96;
	}

	h2 {
    margin-top: 0;
    margin-bottom: 10px;
    color: #0086d1;
    font-size: 16px;
    font-weight: bold;
    border-bottom: 1px solid #ddd;
    padding-bottom: 6px;
  }

  .popup-section {
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f0f0f0;

    &:last-child {
      border-bottom: none;
      margin-bottom: 0;
    }
  }

  .popup-section-title {
    font-weight: bold;
    font-size: 13px;
    color: #333;
    margin-bottom: 3px;
  }

  .popup-connection-item {
    font-size: 13px;
    color: #0086d1;
    line-height: 1.6;
  }

  .popup-section-value {
    font-size: 13px;
    color: #0086d1;
    line-height: 1.5;
  }

  .popup-comment {
    color: #555;
    font-style: italic;
  }
}

:deep(.maplibre-gl-popup-content) {
	border-radius: 8px;
	box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.15);
	padding: 12px 16px;
	width: 320px; 
}

/* Увеличиваем область клика для кнопки закрытия */
.maplibregl-popup-close-button {
    padding: 5px 10px;
    font-size: 16px;
    cursor: pointer;
}
</style>