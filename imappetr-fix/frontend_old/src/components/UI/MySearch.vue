<template>
  <div>
    <div class="search-box">
            <button class="btn-search" @click="focusSearchInput">
              <i class="fas fa-search"></i>
            </button>
            <input 
              type="text" 
              v-model="searchQuery"
              v-on:blur="stopSearch()"
              
              class="input-search" 
              placeholder="Поиск..."
              id="search-input"
            >
          </div>
      
          <div v-if="multiSearch" class="multi-search-container">
            <div class="multi-search">
              <li class="connections_element" v-for="(item) in this.findPool" :key="item">
                <button class="provider_filter" @click="showVillageNav(item)">
                  {{item.properties.hintContent}}
                </button>
              </li>
            </div>
          </div>
  </div>
</template>

<script>
export default{
  name: 'my-search',
  data(){
    return{
      searchQuery: '',
      multiSearch: false,
      findPool:[],
    }
  },

  watch:{
    searchQuery(newValue, oldValue) {
      if(newValue != oldValue){
        this.searchVillageAnother(); // v-on:keyup.enter="searchVillageAnother()" 
      }
      
    },
  },

  methods:{
    focusSearchInput(){
      const searchInput = document.getElementById('search-input');
      if (searchInput) {
        searchInput.focus();
      }
    },

    // поиск деревень
    searchVillageAnother(){ 
      const query = this.searchQuery.toLowerCase().trim();
      const find = this.$store.state.allFilteredVillages.filter(village =>
        village.properties.hintContent.toLowerCase().includes(query)  
        );
      if(find.length == 0){
        //console.log('Empty search');
        this.multiSearch = false;
      } else {
        
        this.multiSearch = true;
        this.findPool = find;
      }
      
    },

    showVillageNav(item){
      //console.log(item);
      this.$store.commit('updateSearchQueryResult', item);
      // очистим поиск
      this.findPool = [];
      this.multiSearch = false;
      //this.searchQuery = '';
      // this.$store.commit('updateSearchQueryResult', []);
    },

    stopSearch(){
      setTimeout(() => {
        this.findPool = [];
        this.multiSearch = false;
      }, 300);
    },
  },

}
</script>

<style scoped>
@import '~@fortawesome/fontawesome-free/css/all.css';
.search-box{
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

.input-search{
  height: 50px;
  width: 50px;
  border-style: none;
  padding: 10px;
  
  font-size: 18px;
  letter-spacing: 2px;
  outline: none;
  border-radius: 25px;
  transition: all .5s ease-in-out;
  /* background-color: #37b8ef; */
  /* #5468ff */
  background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #37b8ef 100%);
  box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,rgba(45, 35, 66, .3) 0 7px 13px -3px,rgba(58, 65, 111, .5) 0 -3px 0 inset;
  padding-right: 40px;
  color:#080808;
}

.input-search::placeholder{
  
  color:rgb(255, 255, 255);
  font-size: 18px;
  letter-spacing: 2px;
  font-weight: 100;
}

.btn-search{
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
  color:#fcfcfc ;
  background-color:transparent;
  pointer-events: painted;  
}

.btn-search:focus ~ .input-search{
  width: 300px;
  border-radius: 0px;
  background-color: transparent;
  border-bottom:1px solid rgba(27, 165, 20, 0.5);
  transition: all 500ms cubic-bezier(0, 0.110, 0.35, 2);
}

.input-search:focus{
  padding-left: 20px;
  width: 300px;
  border-radius: 25px;
  background-color: transparent;
  border-bottom:1px solid rgba(26, 136, 170, 0.5);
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
.dropdown-content .connections_element {
  text-align: center; 
}

.provider_filter {
  background-color: transparent;
  border: none;
  color: #080808;
  font-size: 18px;
  letter-spacing: 2px;
  padding: 8px 16px;
  margin-bottom: px;
  width: 250px;
  border-radius: 25px;
  cursor: pointer;
  outline: none;
  transition: background-color 0.2s ease-in-out;
  font-family: Arial, Helvetica, sans-serif;
}

.provider_filter:hover {
  /* background-color: #ffffff;
  box-shadow: 20px 10px 20px rgba(0, 0, 0, 0.2); */
  color:#929090;
}

</style>