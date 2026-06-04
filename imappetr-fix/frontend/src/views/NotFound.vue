<template>
	<section class="not-found">
		<div class="container">
			<div class="not-found-content">
				<div class="not-found-code">404</div>
				<h1 class="not-found-title">{{ $t('notFound.title') || 'Страница не найдена' }}</h1>
				<p class="not-found-description">{{ $t('notFound.description') || 'К сожалению, страница, которую вы ищете, не существует.' }}</p>
				<router-link :to="{ name: 'Home', params: { lang: currentLang } }" class="btn btn-primary btn-v btn-h">
					{{ $t('notFound.backHome') || 'Вернуться на главную' }}
				</router-link>
			</div>
		</div>
	</section>
</template>

<script setup>
import { useRoute } from 'vue-router'
import { computed } from 'vue'

const route = useRoute()
const currentLang = computed(() => route.params.lang || 'ru')
</script>

<style scoped lang="scss">
.not-found {
	min-height: 70vh;
	display: flex;
	align-items: center;
	justify-content: center;
	background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
	color: white;
	text-align: center;
	padding: 40px 20px;

	.container {
		max-width: 600px;
	}
}

.not-found-content {
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 20px;
}

.not-found-code {
	font-size: 120px;
	font-weight: 900;
	line-height: 1;
	opacity: 0.8;
	margin-bottom: 20px;
}

.not-found-title {
	font-size: 42px;
	font-weight: 700;
	margin: 0;
	margin-bottom: 20px;
}

.not-found-description {
	font-size: 18px;
	margin: 0;
	margin-bottom: 30px;
	opacity: 0.9;
}

.btn {
	margin-top: 10px;
}
</style>
