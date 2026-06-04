<template>
  <Transition name="fade" mode="out-in">

    <div class="dialog-overlay" v-if="dialogVisible" @click.stop="hideDialog">
      
      <div @click.stop class="dialog">
        <div class="header_container">
          <h2 class="history-title">История развития:</h2>
  
        </div>
           
        <div class="close" @click="hideDialog"></div>
          <div class="dialog__scrollable">
            <div class="dialog__content">
         
          
            <ul id="array-rendering" class="dialog-list">
               
              <li v-for="item in allNewHistory.slice().reverse()" :key="item.id" class="dialog-list__item">
                
                <p class="item-name" v-html="item.name"></p>
                <br class="item-separator">
                <p class="item-date" v-html="item.date"></p>
                <br class="item-separator">
                <p class="item-description" v-html="item.description"></p>
              
              </li>
            </ul>
          </div>
        </div>
      </div>
    
    </div>

  </Transition>  
</template>

<script>
export default{
  
  name: 'my-history-window',
  
  data() {
    return {
      dialogVisible: false,    // видно ли диалоговое окно "Уведомление"
      allNewHistory: [],       // массив для новостей в диалогом окне "Уведомление"
    }
  },

  watch:{
    '$store.state.isAllNewHistory': {
      handler(newValue, oldValue) {
        if (newValue != oldValue) {
          this.showHistory(); 
        }
      },
    },
  },

  methods:{
    // скрыть информационное окно
    hideDialog() {
        this.dialogVisible = false;
        this.$store.commit('updateDialogVisible', false);
      },
  
    // Изменим видимость дилогового окна
    showHistory(){
        this.dialogVisible = true;
        this.$store.commit('updateDialogVisible', true);
      },
    
    // Получили уведомления из api сразу при монтировании компонента.
    fetchHistory(){
      this.$store.dispatch('fetchAllNewHistoryAsync').then(() => {
        this.allNewHistory = this.$store.state.allNewHistory;
      }).catch(error => {
        console.log(error);
      }); 
    },
  },

  mounted(){
    this.fetchHistory();
  },

}
</script>

<style scoped>

/* @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap");
:root {
	--vs-primary: 29 92 255;
} */

.dialog-overlay {
  z-index: 9000;
  top: 0;
  bottom: 0;
  right: 0;
  left: 0;
  background: rgba(0, 0, 0, 0.5);
  position: fixed;
  display: flex;
  align-items: center;
  justify-content: center;
}

.dialog {
  top: 0;
  bottom: 0;
  right: 0;
  left: 0;
  background: rgb(255, 255, 255);
  font-family: Arial, Helvetica, sans-serif;
  /* font-family: Poppins, sans-serif; */
  /* font-family: "Outfit", sans-serif; */
  border-radius: 12px;
  position: absolute;
  top:110px;
  left:250px;
  max-height: 85vh;
  width: 65vw;
  padding: 20px;
  overflow: hidden;
}

.header_container{
  margin-top: 1px;
  margin-left: 28px;
  height: 40px;
}

.history-title{
  color: black;
  font-family: inherit;
  font-size: 22px;
}

.dialog__scrollable {
  scroll-padding: 30px 0 0 0;
  max-height: 100%;

  overflow-y: auto;
}

.dialog__content {
  z-index: 9000;
  margin: auto;
  background: white;
  border-radius: 0px;
  max-height: 75vh;
  width: 60vw; 
  padding: 0px;
  overflow: auto; 
}

.dialog-list {
  list-style: none;
  padding: 0;
}

.dialog-list__item {
  margin-bottom: 20px;
}

.item-name {
  font-size: 18px;
  color: #37b8ef;
  font-weight: bold;
  margin-bottom: 5px;
}

.item-date {
  font-size: 18px;
  color: #888;
  margin-bottom: 5px;
}

.item-description {
  font-size: 18px !important;
  color: black;
  font-weight: bold;
  margin-bottom: 5px;
}

.close {
  cursor: pointer;
  position: absolute;
  right: 8px;
  top: 8px;
  width: 32px;
  height: 32px;
  opacity: 0.3;
}

.close:hover {
  opacity: 1;
}

.close:before, .close:after {
  position: absolute;
  left: 15px;
  content: ' ';
  height: 33px;
  width: 2px;
  background-color: #333;
}

.close:before {
  transform: rotate(45deg);
}

.close:after {
  transform: rotate(-45deg);
}

</style>