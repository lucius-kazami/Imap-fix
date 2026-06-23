import { onMounted } from 'vue'

/**
 * Composable для замены img элементов с классом 'img-svg' на SVG
 * Загружает SVG файл и заменяет img элемент содержимым SVG
 */
export function useImgToSvg() {
  // Функция для замены img на SVG
  function replaceImgWithSvg(imgElement) {
    const imgUrl = imgElement.src

    fetch(imgUrl)
      .then(response => {
        if (!response.ok) throw new Error(`Failed to fetch ${imgUrl}`)
        return response.text()
      })
      .then(svgText => {
        const svgElement = new DOMParser()
          .parseFromString(svgText, 'image/svg+xml')
          .querySelector('svg')

        if (svgElement) {
          // Копируем классы с img на svg
          svgElement.classList.add(...imgElement.classList)
          // Копируем атрибуты данных если есть
          Array.from(imgElement.attributes).forEach(attr => {
            if (attr.name.startsWith('data-')) {
              svgElement.setAttribute(attr.name, attr.value)
            }
          })
          // Удаляем width и height если есть
          svgElement.removeAttribute('width')
          svgElement.removeAttribute('height')
          // Заменяем img на svg
          imgElement.parentNode.replaceChild(svgElement, imgElement)
        }
      })
      .catch(error => console.error('Error loading SVG:', error))
  }

  // Инициализация наблюдателя
  function initialize() {
    // Обработка всех существующих img с классом img-svg
    document.querySelectorAll('img.img-svg').forEach(img => replaceImgWithSvg(img))

    // Настройка MutationObserver для отслеживания новых img с классом img-svg
    const observer = new MutationObserver(mutations => {
      mutations.forEach(mutation => {
        mutation.addedNodes.forEach(node => {
          if (node.nodeType === Node.ELEMENT_NODE) {
            if (node.matches('img.img-svg')) {
              replaceImgWithSvg(node)
            } else {
              node.querySelectorAll('img.img-svg').forEach(img => replaceImgWithSvg(img))
            }
          }
        })
      })
    })

    // Настройка наблюдателя на изменения в теле документа
    observer.observe(document.body, { childList: true, subtree: true })

    return observer
  }

  // Инициализируем при монтировании компонента
  let observer = null
  onMounted(() => {
    observer = initialize()
  })

  // Возвращаем функции для ручного управления если нужно
  return {
    replaceImgWithSvg,
    observer
  }
}
