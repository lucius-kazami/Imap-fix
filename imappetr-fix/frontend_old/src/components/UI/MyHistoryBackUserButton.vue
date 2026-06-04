<template>
  <button class="my-responsive-button" role="button">
    <slot></slot>
  </button>
</template>
    
<script>
  export default{
    name: 'my-history-back-user-button',
    data() {
      return {

      }
    },
    watch:{
      
    },
    methods:{
      
    },
    mounted(){
      
    },
  }
</script>
    
<style scoped>
.my-responsive-button {
  /* position: absolute;
  top: 5px;
  right: 10px; */
  align-items: center;
  appearance: none;
  background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #37b8ef 100%);
  border: 0;
  border-radius: 25px;
  box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,rgba(45, 35, 66, .3) 0 7px 13px -3px,rgba(58, 65, 111, .5) 0 -3px 0 inset;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-flex;
  font-family: "JetBrains Mono",monospace;
  height: 50px;
  justify-content: center;
  line-height: 1;
  list-style: none;
  overflow: hidden;
  padding-left: 16px;
  padding-right: 16px;
  /* position: relative; */
  text-align: left;
  text-decoration: none;
  transition: box-shadow .15s,transform .15s;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  will-change: box-shadow,transform;
  font-size: 18px;
}

.my-responsive-button:focus {
  box-shadow: #2481a8 0 0 0 1.5px inset, rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #2481a8 0 -3px 0 inset;
}

.my-responsive-button:hover {
  box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #2481a8 0 -3px 0 inset;
  transform: translateY(-2px);
  opacity: 0.8;
}

.my-responsive-button:active {
  box-shadow: #2481a8 0 3px 7px inset;
  transform: translateY(2px);
}

</style>