<template>
	<div class="map-page-wrapper">
		<SidebarFilters />

		<div class="map-main-layer">
			<MapComponent
				ref="mapComponent"
				:center="[52.5, 48.0]"
				:zoom="4.8"
				@ready="onMapReady"
			/>
		</div>

		<div class="map-interface-overlay">
			</div>
	</div>
</template>

<script setup>
	import { computed, onMounted, ref } from 'vue'
	import { useRoute } from 'vue-router'
	import { useMapStore } from '@/stores/mapStore' 
	import MapComponent from '@/components/MapComponent.vue' 
	// Импортируем добавленный компонент боковой панели
	import SidebarFilters from '@/components/SidebarFilters.vue'

	const route = useRoute()
	const mapStore = useMapStore()

	// Подвязываем реактивные данные из Pinia стора
	const totalVillages = computed(() => mapStore.allVillages?.length || 0)
	const totalRegions = computed(() => mapStore.allRegions?.length || 0)
	
	// Безопасный подсчет микропровайдеров
	const totalMicroProviders = computed(() => {
		if (!mapStore.allMicroProvidersNames?.length) return 0
		return mapStore.allMicroProvidersNames.length - 1
	})

	// Синхронизация чекбоксов со стором через computed get/set
	const showPaintWeb = computed({
		get: () => mapStore.isWebPainted,
		set: (val) => mapStore.isWebPainted = val
	})
	const showPaintLines = computed({
		get: () => mapStore.isLinePainted,
		set: (val) => mapStore.isLinePainted = val
	})
	const showVillages = computed({
		get: () => mapStore.isVillagesPainted,
		set: (val) => mapStore.isVillagesPainted = val
	})
	const showMicroProviders = computed({
		get: () => mapStore.isMicroPainted,
		set: (val) => mapStore.isMicroPainted = val
	})

	const mapComponent = ref(null)

	function fitBounds() {
		if (mapComponent.value?.map) {
			mapComponent.value.map.flyTo({ center: [52.5, 48.0], zoom: 4.8 })
		}
	}

	function onMapReady() {
	}

	// Запрашиваем всю необходимую информацию из October CMS при монтировании страницы
	onMounted(async () => {
		try {
			await Promise.all([
				mapStore.fetchAllVillagesAsync(),
				mapStore.fetchAllRegionsAsync(),
				mapStore.fetchPaintLineAsync(),
				mapStore.fetchPaintWebAsync(),
				mapStore.fetchAllNewHistoryAsync(),
				mapStore.fetchMicroProviderAsync()
			])
		} catch (err) {
			console.error('Ошибка при первоначальной загрузке геоданных:', err)
		}
	})
</script>

<style scoped lang="scss">
// Оболочка страницы
.map-page-wrapper {
	position: relative;
	width: 100%;
	height: calc(100vh - 70px); 
	overflow: hidden;
	font-family: system-ui, -apple-system, sans-serif;
}

// Слой №1: Карта растягивается на 100% заднего плана
.map-main-layer {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 1; /* Базовый слой */
}

/* Гарантируем, что если внутри MapComponent есть абсолютные элементы, 
   они будут отображаться ПОВЕРХ самой подложки карты MapLibre */
:deep(.map-style-controls),
:deep(.connectionCount) {
	z-index: 999 !important; /* Выталкиваем кнопки выбора спутника и Web-Design на самый верх */
}

// Слой №2: Прозрачный контейнер интерфейса поверх карты
.map-interface-overlay {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	z-index: 10; 
	pointer-events: none; /* Пропускаем клики сквозь пустые зоны overlay */
	padding: 20px;
	display: flex;
	flex-direction: column;
	justify-content: space-between;
}

// Верхняя горизонтальная плашка со счетами
.stats-top-bar {
	pointer-events: auto; /* Возвращаем кликабельность кнопкам на плашке */
	display: flex;
	align-items: center;
	gap: 15px;
	background: rgba(20, 20, 20, 0.85); 
	padding: 10px 20px;
	border-radius: 30px;
	box-shadow: 0 4px 25px rgba(0, 0, 0, 0.4); 
	align-self: center;
	backdrop-filter: blur(10px); 
	border: 1px solid rgba(255, 255, 255, 0.1); 
}

.stat-badge {
	font-size: 0.9rem;
	.badge-label {
		color: #aaa; 
		margin-right: 5px;
	}
	.badge-value {
		font-weight: 700;
		color: #ffc107; 
	}
}

.btn-reset-map {
	background: #212529;
	color: #fff;
	border: 1px solid rgba(255, 255, 255, 0.2);
	padding: 6px 14px;
	border-radius: 20px;
	cursor: pointer;
	font-weight: 600;
	font-size: 0.85rem;
	transition: all 0.2s;
	&:hover {
		background: #343a40;
		border-color: rgba(255, 255, 255, 0.4);
	}
}

// Правый сайдбар с панелями фильтров (Тёмная тема)
.panel-card {
	background: rgba(28, 28, 30, 0.9); 
	padding: 16px;
	border-radius: 14px;
	box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
	backdrop-filter: blur(10px);
	border: 1px solid rgba(255, 255, 255, 0.08);
	color: #ffffff; 

	h3 {
		margin: 0 0 10px 0;
		font-size: 0.95rem;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		color: #e5e5e7; 
		border-bottom: 1px solid rgba(255, 255, 255, 0.1);
		padding-bottom: 6px;
	}

	.checkbox-group {
		display: flex;
		flex-direction: column;
		gap: 8px;
		font-size: 0.9rem;
		label {
			display: flex;
			align-items: center;
			gap: 8px;
			cursor: pointer;
			color: #e5e5e7;
			
			&:hover {
				color: #fff; 
			}
		}
		
		input[type="checkbox"] {
			accent-color: #007bff; 
		}
	}
}
</style>