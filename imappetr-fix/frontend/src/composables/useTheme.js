import { ref, onMounted } from 'vue'

const THEME_STORAGE_KEY = 'selectedTheme'

// Глобальный синглтон для темы
let globalTheme = null

const getSystemTheme = () => {
	if (typeof window === 'undefined') return 'light'
	return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
}

const getInitialTheme = () => {
	const savedTheme = localStorage.getItem(THEME_STORAGE_KEY)
	if (savedTheme) return savedTheme
	return getSystemTheme()
}

const initializeTheme = () => {
	if (globalTheme !== null) return

	globalTheme = ref('light')
	const initialTheme = getInitialTheme()
	globalTheme.value = initialTheme
	document.documentElement.setAttribute('data-theme', initialTheme)

	// Слушаем изменения темы ОС
	const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)')
	const handleChange = (e) => {
		if (!localStorage.getItem(THEME_STORAGE_KEY)) {
			const newTheme = e.matches ? 'dark' : 'light'
			globalTheme.value = newTheme
			document.documentElement.setAttribute('data-theme', newTheme)
		}
	}
	darkModeQuery.addEventListener('change', handleChange)
}

const setTheme = (newTheme) => {
	if (globalTheme === null) initializeTheme()
	globalTheme.value = newTheme
	localStorage.setItem(THEME_STORAGE_KEY, newTheme)
	document.documentElement.setAttribute('data-theme', newTheme)
}

const toggleTheme = () => {
	if (globalTheme === null) initializeTheme()
	const newTheme = globalTheme.value === 'light' ? 'dark' : 'light'
	setTheme(newTheme)
}

export const useTheme = () => {
	if (typeof window !== 'undefined' && globalTheme === null) {
		initializeTheme()
	}

	return {
		theme: globalTheme || ref('light'),
		setTheme,
		toggleTheme,
	}
}
