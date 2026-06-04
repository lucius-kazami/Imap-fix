# Vtourgis — фронтенд демонстрация для туристических маршрутов

Фронтенд-проект на Vue 3 + Vite, демонстрирующий работу с API проекта «Единая цифровая геоинформационная система туристических объектов и маршрутов Казахстана».

Проект служит тестовой витриной: отображение маршрутов и туристических объектов, мультиязычность, карты и простая интеграция с внешним API.

**Коротко:** этот репозиторий — SPA на Vue 3 (Vite), использует `pinia`, `vue-router`, `vue-i18n`, Leaflet/Mapbox и может обращаться к удалённому API (в продакшне — https://tourgis.sites-01.web-design.kz/api).

**Основные файлы**
- **package.json**: [package.json](package.json)
- Конфигурация dev proxy: [vite.config.js](vite.config.js)
- Настройка API base: [src/stores/config.js](src/stores/config.js)
- Главный компонент: [src/App.vue](src/App.vue)

## Что здесь используется
- Vue 3 + Vite
- Pinia — управление состоянием
- Vue Router — маршрутизация
- Vue I18n — мультиязычность (ru / kk / en)
- Leaflet, Mapbox-GL / MapLibre — карты
- Swiper, GLightbox — слайдеры и световые окна
- Sass для стилей

## Быстрый старт (локальная разработка)

Требования:
- Node.js 18+ (рекомендуется актуальная LTS)

Установка и запуск в режиме разработки:

```bash
npm install
npm run dev
```

Скрипты доступны в [package.json](package.json):
- `dev` — запускает Vite dev-сервер
- `build` — сборка для продакшна
- `preview` — просмотр собранного приложения

Во время разработки запросы к API проксируются через `/api` (см. [vite.config.js](vite.config.js)), поэтому в `src/stores/config.js` для `import.meta.env.DEV` используется локальный префикс `/api`.

## Настройка API

По умолчанию продакшн-адрес API задан в [src/stores/config.js](src/stores/config.js):

- dev: `apiBaseUrl = '/api'` (локальный прокси)
- prod: `apiBaseUrl = 'https://tourgis.sites-01.web-design.kz/api'`

Если хотите использовать собственный бэкенд, можно переопределить переменные окружения или изменить `useConfigStore`.

Пример вызова в сторе `places`: `fetch(`${configStore.apiBaseUrl}/${lang}/places`)` (см. [src/stores/places.js](src/stores/places.js)).

## Структура проекта (важное)

- `src/` — исходники приложения
	- `components/` — Vue-компоненты
	- `stores/` — Pinia-сторы (API-запросы и state)
	- `router/` — маршруты
	- `assets/styles/` — SCSS
