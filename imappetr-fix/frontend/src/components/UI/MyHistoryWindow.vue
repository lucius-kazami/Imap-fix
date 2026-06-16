<template>
  <Transition name="fade" mode="out-in">
    <div class="dialog-overlay" :class="`_${theme}`" v-if="dialogVisible" @click.stop="hideDialog">
      <div @click.stop class="dialog" :class="`_${theme}`">
        
        <div class="dialog-header">
          <h2 class="history-title">История развития</h2>
          <button class="close-btn" @click="hideDialog">✕</button>
        </div>

        <div class="dialog__scrollable">
          <ul class="dialog-list">
            <li v-for="item in uniqueHistory" :key="item.id" class="dialog-list__item">
              <p class="item-name" v-html="item.name"></p>
              <p class="item-date">{{ item.date }}</p>
              <p class="item-description" v-html="item.description"></p>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue'
import { useMapStore } from '@/stores/mapStore'
import { useTheme } from '@/composables/useTheme'

defineOptions({ name: 'my-history-window' })

const mapStore = useMapStore()
const { theme } = useTheme()

const dialogVisible = ref(false)
const allNewHistory = ref([])

// Дедупликация по id + name + date
const uniqueHistory = computed(() => {
  const seen = new Set()
  return [...allNewHistory.value].reverse().filter(item => {
    const key = `${item.id}_${item.name}_${item.date}`
    if (seen.has(key)) return false
    seen.add(key)
    return true
  })
  .sort((a, b) => new Date(b.date) - new Date(a.date))
})

const hideDialog = () => {
  dialogVisible.value = false
  mapStore.updateIsAllNewHistory(false)
}

const fetchHistory = async () => {
  try {
    await mapStore.fetchAllNewHistoryAsync()
    allNewHistory.value = mapStore.allNewHistory || []
  } catch (error) {
    console.error('Ошибка при загрузке истории:', error)
  }
}

watch(() => mapStore.isAllNewHistory, (val) => {
  if (val) dialogVisible.value = true
  else dialogVisible.value = false
})

watch(() => mapStore.allNewHistory, (val) => {
  allNewHistory.value = val || []
})

onMounted(() => { fetchHistory() })
</script>

<style scoped>
.dialog-overlay {
  z-index: 9000;
  position: fixed;
  inset: 0;
  display: flex;
  align-items: flex-start;
  justify-content: center;
  padding-top: 80px; /* отступ от шапки */
}
/* полупрозрачный фон только у оверлея темной темы */
.dialog-overlay._dark  { background: rgba(0, 0, 0, 0.55); }
.dialog-overlay._light { background: rgba(0, 0, 0, 0.35); }

.dialog {
  position: relative;
  width: 65vw;
  max-height: 80vh;
  border-radius: 14px;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0,0,0,0.25);
  transition: background 0.3s, border-color 0.3s;
}
.dialog._dark  {
  background: #1e1e28;
  border: 1px solid rgba(255,255,255,0.1);
}
.dialog._light {
  background: #ffffff;
  border: 1px solid rgba(0,0,0,0.1);
}

/* ── Шапка модалки ── */
.dialog-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 24px 14px;
  border-bottom: 1px solid;
  flex-shrink: 0;
}
.dialog._dark  .dialog-header { border-color: rgba(255,255,255,0.08); }
.dialog._light .dialog-header { border-color: rgba(0,0,0,0.08); }

.history-title {
  margin: 0;
  font-size: 20px;
  font-weight: 700;
  letter-spacing: 0.03em;
}
.dialog._dark  .history-title { color: #0fc4f1; }
.dialog._light .history-title { color: #0086d1; }

.close-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  line-height: 1;
  padding: 4px 8px;
  border-radius: 6px;
  transition: background 0.15s;
}
.dialog._dark  .close-btn { color: rgba(255,255,255,0.5); }
.dialog._dark  .close-btn:hover { background: rgba(255,255,255,0.08); color: #fff; }
.dialog._light .close-btn { color: rgba(0,0,0,0.4); }
.dialog._light .close-btn:hover { background: rgba(0,0,0,0.06); color: #000; }

/* ── Скролл ── */
.dialog__scrollable {
  overflow-y: auto;
  flex: 1 1 auto;
  padding: 16px 24px 24px;
}
.dialog._dark  .dialog__scrollable::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); }
.dialog._light .dialog__scrollable::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); }
.dialog__scrollable::-webkit-scrollbar { width: 5px; }
.dialog__scrollable::-webkit-scrollbar-track { background: transparent; }

/* ── Список ── */
.dialog-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 0;
}

.dialog-list__item {
  padding: 16px 0;
  border-bottom: 1px solid;
}
.dialog._dark  .dialog-list__item { border-color: rgba(255,255,255,0.07); }
.dialog._light .dialog-list__item { border-color: rgba(0,0,0,0.07); }
.dialog-list__item:last-child { border-bottom: none; }

.item-name {
  font-size: 15px;
  font-weight: 700;
  margin: 0 0 4px;
}
.dialog._dark  .item-name { color: #0fc4f1; }
.dialog._light .item-name { color: #0086d1; }

.item-date {
  font-size: 13px;
  margin: 0 0 8px;
}
.dialog._dark  .item-date { color: rgba(255,255,255,0.4); }
.dialog._light .item-date { color: #888; }

.item-description {
  font-size: 14px;
  font-weight: 600;
  line-height: 1.6;
  margin: 0;
}
.dialog._dark  .item-description { color: rgba(255,255,255,0.85); }
.dialog._light .item-description { color: #222; }

/* ── Анимация ── */
.fade-enter-active, .fade-leave-active { transition: opacity 0.25s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>