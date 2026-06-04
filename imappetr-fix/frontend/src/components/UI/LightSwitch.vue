<template>
	<div class="light-switch" @click="toggle">
		<i v-if="theme === 'light'" class="icon icon-moon"></i>
		<i v-if="theme === 'dark'" class="icon icon-sun"></i>
	</div>
</template>

<script setup>
	import { useTheme } from '@/composables/useTheme'

	const { theme, toggleTheme } = useTheme()

	const toggle = () => {
		toggleTheme()
	}
</script>