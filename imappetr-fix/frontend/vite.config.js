import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import AutoImport from 'unplugin-auto-import/vite'
import { fileURLToPath } from 'node:url'

// https://vite.dev/config/
export default defineConfig({
    plugins: [
        vue(),
        AutoImport({
            imports: [
                'vue',
                {
                    'vue-i18n': ['useI18n']
                }
            ],
            dts: 'src/auto-imports.d.ts',
            vueTemplate: true
        })
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./src', import.meta.url))
        }
    },
    server: {
        host: '0.0.0.0', // Позволяет Докеру прокидывать порт наружу
        port: 8080,      // Тот самый порт, который ждет docker-compose
        strictPort: true,
        hmr: {
            clientPort: 12002 // Корректная работа горячей перезагрузки через прокси Докера
        },
        // --- ДОБАВЛЯЕМ ЭТОТ БЛОК ДЛЯ СЛЕДЖЕНИЯ ЗА ИЗМЕНЕНИЯМИ ИЗ-ПОД WINDOWS ---
        watch: {
            usePolling: true,
            interval: 100 // проверять изменения каждые 100мс
        },
        proxy: {
            '/api': {
                target: 'http://imap-backend-service:80', // Имя контейнера бэкенда внутри сети Docker
                changeOrigin: true,
                secure: false,
                rewrite: (path) => path.replace(/^\/api/, '/api')
            }
        }
    }
})