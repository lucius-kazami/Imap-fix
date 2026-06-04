<script setup>
import { onMounted, onUnmounted } from 'vue'
import { useLayout } from './composables/useLayout'
import { useImgToSvg } from './composables/useImgToSvg'

const { layout } = useLayout()
useImgToSvg()

// Управление классом _scrolled на теге html при прокрутке
const handleScroll = () => {
	const html = document.documentElement
	if (window.scrollY > 0) {
		html.classList.add('_scrolled')
	} else {
		html.classList.remove('_scrolled')
	}
}

onMounted(() => {
	window.addEventListener('scroll', handleScroll)
	handleScroll()
})

onUnmounted(() => {
	window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
	<component :is="layout">
		<router-view />
	</component>
</template>