import maplibregl from 'maplibre-gl'

export function createEmojiMarkerElement(emoji = '📍') {
    const el = document.createElement('div')
    el.textContent = emoji
    el.style.width = '32px'
    el.style.height = '32px'
    el.style.display = 'flex'
    el.style.alignItems = 'center'
    el.style.justifyContent = 'center'
    el.style.background = '#ffffff'
    el.style.border = '2px solid rgba(17,24,39,0.15)'
    el.style.borderRadius = '9999px'
    el.style.boxShadow = '0 2px 8px rgba(0,0,0,0.18)'
    el.style.userSelect = 'none'
    el.style.fontSize = '18px'
    el.style.lineHeight = '1'
    el.style.cursor = 'pointer'
    el.className = 'place-marker'
    return el
}

export function addPlaceMarkersToMap(map, places, onMarkerClick = null) {
    const markers = []

    if (!map || !places || !Array.isArray(places)) {
        return markers
    }

    places.forEach(place => {
        // Поддерживаем форматы координат cords.lat/lon или массив [lon, lat]
        const lat = place.cords?.lat ?? place.latitude
        const lon = place.cords?.lon ?? place.longitude

        if (lat == null || lon == null) return

        // Используем кастомный эмодзи из объекта инфраструктуры, либо дефолтный pin
        const emoji = place.emoji || '📍' 
        const element = createEmojiMarkerElement(emoji)

        const marker = new maplibregl.Marker({ element, anchor: 'center' })
            .setLngLat([parseFloat(lon), parseFloat(lat)])
            .addTo(map)

        if (onMarkerClick) {
            element.addEventListener('click', () => {
                onMarkerClick(place)
            })
        }

        markers.push(marker)
    })

    return markers
}

export function clearMarkers(markers) {
    if (!Array.isArray(markers)) return
    markers.forEach(marker => {
        try { marker.remove() } catch (e) { console.error(e) }
    })
    markers.length = 0
}

export function updatePlaceMarkers(map, existingMarkers, places, onMarkerClick = null) {
    clearMarkers(existingMarkers)
    return addPlaceMarkersToMap(map, places, onMarkerClick)
}