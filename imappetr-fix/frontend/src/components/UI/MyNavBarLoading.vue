<template>
  <div class="loading-overlay">
    <div id="load">
      <div>А</div>
      <div>К</div>
      <div>З</div>
      <div>У</div>
      <div>Р</div>
      <div>Г</div>
      <div>А</div>
      <div>З</div>
    </div>
  </div>
</template>

<script setup>
defineOptions({
  name: 'MyNavBarLoading'
})
</script>

<style scoped>
.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.75);
  z-index: 99999;
  display: flex;
  align-items: center;
  justify-content: center;
}

#load {
  position: relative;
  width: 600px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
}

#load div {
  position: absolute;
  width: 20px;
  height: 36px;
  opacity: 0;
  font-family: Arial, Helvetica, sans-serif;
  animation: move 2s linear infinite;
  transform: rotate(180deg);
  color: #35C4F0;
  font-size: 20px;
  font-weight: bold;
}

#load div:nth-child(1) { animation-delay: 0s; }
#load div:nth-child(2) { animation-delay: 0.2s; }
#load div:nth-child(3) { animation-delay: 0.4s; }
#load div:nth-child(4) { animation-delay: 0.6s; }
#load div:nth-child(5) { animation-delay: 0.8s; }
#load div:nth-child(6) { animation-delay: 1s; }
#load div:nth-child(7) { animation-delay: 1.2s; }
#load div:nth-child(8) { animation-delay: 1.4s; }

@keyframes move {
  0% {
    left: 0;
    opacity: 0;
  }
  35% {
    left: 41%;
    transform: rotate(0deg);
    opacity: 1;
  }
  65% {
    left: 59%;
    transform: rotate(0deg);
    opacity: 1;
  }
  100% {
    left: 100%;
    transform: rotate(-180deg);
    opacity: 0;
  }
}
</style>