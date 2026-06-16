import { createI18n } from 'vue-i18n'

// Прописываем все тексты прямо в коде, без импорта внешних JSON-файлов
const messages = {
  ru: {
    message: {
      // Здесь будут твои переводы для интерфейса
      welcome: "Добро пожаловать",
      login: "Войти",
      adminPanel: "Панель администратора"
    }
  },
  en: {
    message: {}
  },
  kk: {
    message: {}
  }
}

const i18n = createI18n({
  legacy: false,      // Используем Composition API (обязательно для Vue 3)
  locale: 'ru',       // Язык по умолчанию — русский
  fallbackLocale: 'ru', // Если перевода нет, откатываемся на русский
  messages
})

export default i18n