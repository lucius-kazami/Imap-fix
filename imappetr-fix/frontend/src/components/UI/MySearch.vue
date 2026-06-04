<template>
  <div>
    <div class="search-box">
      <button class="btn-search" @click="focusSearchInput">
        <i class="fas fa-search"></i>
      </button>
      <input 
        type="text" 
        v-model="searchQuery"
        @blur="stopSearch"
        class="input-search" 
        placeholder="Поиск..."
        id="search-input"
      />
    </div>
    
    <div v-if="multiSearch" class="multi-search-container">
      <div class="multi-search">
        <li class="connections_element" v-for="item in findPool" :key="item.id || item.properties?.hintContent">
          <button class="provider_filter" @click="showVillageNav(item)">
            {{ item.properties?.hintContent }}
          </button>
          <button class="provider_filter" @click="showVillageNav(item)">
            {{ item.properties?.hintContent || item.properties?.name || item.name || 'Неизвестный объект' }}
          </button>
        </li>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useMapStore } from '@/stores/mapStore' // Убедись, что путь к стору правильный

// Задаем имя компоненту для обратной совместимости, если нужно
defineOptions({
  name: 'MySearch'
})

// Подключаем Pinia Стор
const mapStore = useMapStore()
const { allFilteredVillages } = storeToRefs(mapStore)

// Реактивные локальные переменные (бывший data)
const searchQuery = ref('')
const multiSearch = ref(false)
const findPool = ref([])

// Фокус на инпут при клике на иконку лупы
const focusSearchInput = () => {
  const searchInput = document.getElementById('search-input')
  if (searchInput) {
    searchInput.focus()
  }
}

// Логика поиска деревень
const searchVillageAnother = () => {
  const query = searchQuery.value.toLowerCase().trim()
  
  if (!query) {
    multiSearch.value = false
    findPool.value = []
    return
  }

  const villagesSource = mapStore.allFilteredVillages || []

  const find = villagesSource.filter(village => {
    const option1 = village.properties?.hintContent?.toLowerCase() || ''
    const option2 = village.properties?.name?.toLowerCase() || ''
    const option3 = village.name?.toLowerCase() || ''

    return option1.includes(query) || option2.includes(query) || option3.includes(query)
  })

  if (find.length === 0) {
    multiSearch.value = false
    findPool.value = []
  } else {
    multiSearch.value = true
    findPool.value = find
  }
}

// Следим за вводом пользователя (бывший watch)
watch(searchQuery, (newValue, oldValue) => {
  if (newValue !== oldValue) {
    searchVillageAnother()
  }
})

// Выбор деревни из выпадающего списка результатов
const showVillageNav = (item) => {
  if (typeof mapStore.updateSearchQueryResult === 'function') {
    mapStore.updateSearchQueryResult(item) // Коммитим/вызываем экшен в Pinia
  } else {
    console.warn('Метод updateSearchQueryResult не найден в вашим Pinia Store')
  }
  // Очищаем результаты поиска
  findPool.value = []
  multiSearch.value = false
}

// Скрытие списка при потере фокуса (с задержкой, чтобы успел пройти клик по кнопке)
const stopSearch = () => {
  setTimeout(() => {
    findPool.value = []
    multiSearch.value = false
  }, 300)
}
</script>

<style scoped>
/* Стили оставляем оригинальными, они написаны отлично */
.search-box {
  width: fit-content;
  height: fit-content;
  position: absolute;
  right: 240px;
  top: 5px;
}

.search-box:hover {
  opacity: 0.8;
  transform: translateY(-2px);
}

.input-search {
  height: 50px;
  width: 50px;
  border-style: none;
  padding: 10px;
  font-size: 18px;
  letter-spacing: 2px;
  outline: none;
  border-radius: 25px;
  transition: all .5s ease-in-out;
  background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #37b8ef 100%);
  box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(58, 65, 111, .5) 0 -3px 0 inset;
  padding-right: 40px;
  color: #080808;
}

.input-search::placeholder {
  color: rgb(255, 255, 255);
  font-size: 18px;
  letter-spacing: 2px;
  font-weight: 100;
}

.btn-search {
  width: 50px;
  height: 50px;
  border-style: none;
  font-size: 20px;
  font-weight: bold;
  outline: none;
  cursor: pointer;
  border-radius: 50%;
  position: absolute;
  right: 0px;
  color: #fcfcfc;
  background-color: transparent;
  pointer-events: painted;  
}

.input-search:focus {
  padding-left: 20px;
  width: 300px;
  border-radius: 25px;
  background-color: transparent;
  border-bottom: 1px solid rgba(26, 136, 170, 0.5);
  transition: all 500ms cubic-bezier(0, 0.110, 0.35, 2);
}

.multi-search-container {
  position: absolute;
  right: 250px;
  top: 55px; 
  background-color: rgba(255, 255, 255, 0.9); 
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
  border-radius: 10px;
  padding: 10px;
  max-height: 200px;
  width: 280px; 
  overflow-y: auto; 
}

.multi-search {
  list-style: none;
  padding: 0;
  margin: 0;
}

.provider_filter {
  background-color: transparent;
  border: none;
  color: #080808;
  font-size: 18px;
  letter-spacing: 2px;
  padding: 8px 16px;
  width: 250px;
  border-radius: 25px;
  cursor: pointer;
  outline: none;
  transition: background-color 0.2s ease-in-out;
  font-family: Arial, Helvetica, sans-serif;
}

.provider_filter:hover {
  color: #929090;
}
</style>