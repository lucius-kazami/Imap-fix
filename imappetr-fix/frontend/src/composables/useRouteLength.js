import { useI18n } from 'vue-i18n'

export function useRouteLength() {

    // Считает расстояние по массиву точек [[lon, lat], [lon, lat], ...]
    function calculateLineLength(coordinates) {
        if (!Array.isArray(coordinates) || coordinates.length < 2) return 0
        
        let totalDistance = 0
        for (let i = 1; i < coordinates.length; i++) {
            const prev = coordinates[i - 1]
            const curr = coordinates[i]
            totalDistance += haversineDistance(prev[0], prev[1], curr[0], curr[1])
        }
        return totalDistance
    }

    function haversineDistance(lon1, lat1, lon2, lat2) {
        const R = 6371 // Радиус Земли в км
        const dLat = (lat2 - lat1) * Math.PI / 180
        const dLon = (lon2 - lon1) * Math.PI / 180
        
        const a = 
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2)
        
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))
        return R * c
    }

    function formatDistance(kilometers) {
        if (kilometers < 1) {
            return `${Math.round(kilometers * 1000)} м`
        } else {
            return `${kilometers.toFixed(2)} км`
        }
    }

    return {
        calculateLineLength,
        formatDistance
    }
}
