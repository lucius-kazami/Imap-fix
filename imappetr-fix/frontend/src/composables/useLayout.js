import { computed } from 'vue'
import { useRoute } from 'vue-router'
import Default from '@/layouts/Default.vue'
import WithoutHeader from '@/layouts/WithoutHeader.vue'
import WithoutFooter from '@/layouts/WithoutFooter.vue'
import Bare from '@/layouts/Bare.vue'

const layoutComponents = {
    default: Default,
    'DefaultLayout': Default, // Поддержка старого фронтенда
    'without-header': WithoutHeader,
    'without-footer': WithoutFooter,
    bare: Bare
}

export function useLayout() {
    const route = useRoute()

    const layoutName = computed(() => {
        // Проверяем meta.layout, если его нет — берем 'default'
        return route.meta?.layout || 'default'
    })

    const layout = computed(() => {
        return layoutComponents[layoutName.value] || layoutComponents.default
    })

    return {
        layoutName,
        layout
    }
}