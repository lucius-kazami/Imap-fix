<template>
  <div>
    <nav-bar class="navb" />
    <map-leaf class="mapl" />
  </div>
</template>

<script>
import NavBar from '@/components/NavBar.vue'
import MapLeaf from '@/components/MapLeaf.vue'

export default {
  name: 'Home',
  components: {
    NavBar,
    MapLeaf
  }
}
</script>
