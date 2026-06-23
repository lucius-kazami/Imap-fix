import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import i18n from './i18n'

// Стили проекта
import './assets/styles/styles.scss'
// Подключаем стили Leaflet-карты, чтобы она не ломалась визуально
import 'leaflet/dist/leaflet.css' 
// Подключаем шрифты и иконки FontAwesome для кнопок интерфейса
import '@fortawesome/fontawesome-free/css/all.css'

// Глобальные компоненты и директивы из старого проекта
import uiComponents from '@/components/UI/index'
import directives from '@/directives' // Восстанавливаем авто-регистрацию директив

const app = createApp(App)
const pinia = createPinia()

// Регистрация глобальных UI компонентов (кнопки, инпуты и т.д.)
uiComponents.forEach(uiComponent => {
  app.component(uiComponent.name, uiComponent)
})

// Регистрация кастомных директив (анимации, фокусы, если они были в старом фронте)
if (Array.isArray(directives)) {
  directives.forEach(directive => {
    app.directive(directive.name, directive)
  })
}

app.use(pinia)
app.use(i18n)
app.use(router)

app.mount('#app')