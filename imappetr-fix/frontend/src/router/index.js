import { createRouter, createWebHistory } from 'vue-router'
import Home from '../views/Home.vue'
import NotFound from '../views/NotFound.vue'

const routes = [
    //Главная страница с картой
    {
        path: '/',
        name: 'Home',
        component: Home,
        meta: { layout: 'default' }
    },
    //Страница 404
    {
        path: '/404',
        name: 'NotFound',
        component: NotFound,
        meta: { layout: 'default' }
    },
    //Перехват любых других битых URL (редирект на главную страницу)
    {
        path: '/:pathMatch(.*)*',
        redirect: '/'
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

router.beforeEach((to, from, next) => {
    // Управление классами тега <html> для стилей
    const html = document.documentElement
    const viewName = to.name ? to.name.toString().toLowerCase() : to.path.replace(/[^a-z0-9]+/gi, '-')
    html.classList.remove(...Array.from(html.classList).filter(c => c.startsWith('view-')))
    html.classList.add(`view-${viewName}`)

    next()
})

export default router