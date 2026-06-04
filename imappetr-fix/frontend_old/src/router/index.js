import { createRouter, createWebHistory } from 'vue-router'
import Home from '../views/Home.vue'

const routes = [
  {
    path: '/',
    redirect: '/ru'
  },
  {
    path: '/:lang(ru|en|kk)',
    name: 'Home',
    component: Home,
    meta: { layout: 'DefaultLayout' }
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: (to) => {
      const lang = to.params.lang || 'ru'
      return `/${lang}`
    }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to, from, next) => {
  const lang = to.params.lang || 'ru'
  to.params.lang = lang

  const html = document.documentElement
  html.classList.remove(...Array.from(html.classList).filter(c => c.startsWith('view-')))
  const viewName = to.name ? to.name.toString().toLowerCase() : to.path.replace(/[^a-z0-9]+/gi, '-')
  html.classList.add(`view-${viewName}`)

  next()
})

export default router
