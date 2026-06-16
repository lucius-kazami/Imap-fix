<template>
  <nav class="navbar navbar-light" >
    <img src="@/assets/logo.svg" class="logo">
    
    <div v-if="true"><!-- temporarily remove isBackendUser check -->
     
     <div v-if="!isMicroProvider">

        <Transition name="fade" mode="out-in">
          <template v-if="isVillagesLoaded">
            <div class="isVillagesLoaded">

              <div class="backend-user">
                <my-history-back-user-button class="my-history-back-user-button" @click="redirectToBackend">
                  Добрый день {{ backendUser.first_name }}
                </my-history-back-user-button>
              </div>

              <div class="container-connections" >          
                
                <div class="dropdown" :class="{ 'selected-connections-one': isAnyConnectionSelected }">
                  <button class="dropbtn">Типы подключения</button>
                  <div class="dropdown-content">
                    <ul class="list_of_filters">

                      <button class="filter_btn" @click="clearFilterConnections()"> 
                        Очистить
                      </button>

                      <li class="connections_element" v-for="item in listBoxConnections" :key="item">
                        <button class="filter_btn" @click="addFilterConnections(item)" 
                        :class="{ 'selected-connections-element': isFilterSelectedConnections(item) }">
                          {{ item }}
                          <!-- <span v-if="isFilterSelectedConnections" class="checkmark">&#10003;</span> -->
                        </button>
                      </li>
                    
                    </ul>           
                  </div>
                </div>          
                
              </div>
              
              <div class="container-providers">
                <div class="dropdown" :class="{ 'selected-connections-one': isAnyProviderSelected }">
                  <button class="dropbtn">  Провайдеры  </button>
                  <div class="dropdown-content">
                    <ul class="list_of_filters">
                      
                      <button class="filter_btn" @click="clearProviderConnections()"> 
                        Очистить
                      </button>
                      
                      <li class="connections_element" v-for="(item) in listBoxProviders" :key="item">  
                        <button class="filter_btn" @click="addFilterProviders(item)"
                        :class="{ 'selected-connections-element': isFilterSelectedProviders(item) }">
                          {{item}}
                        </button>
                      </li>
                    </ul>              
                    </div>
                  </div>
                </div>
                
                <div class="container-different-filters">           
                  <div class="dropdown" :class="{ 'selected-connections-one': isAnyDifferentFilterSelected }">
                    <button class="dropbtn">Другие Фильтры</button>
                    <div class="dropdown-content">
                      <ul class="list_of_filters">
                        
                        <button class="filter_btn" @click="clearDifferentConnections()"> 
                          Очистить
                        </button>
                        
                        <li class="connections_element" v-for="(item) in listBoxDifferentFilters" :key="item">  
                          <button class="filter_btn" @click="addDifferentFilters(item)"
                          :class="{ 'selected-connections-element': isDifferentFilterSelected(item) }">
                            {{item}}
                          </button>
                        </li>
                      </ul>              
                    </div>
                  </div>            
                </div>
                             
                <div class="container-microprovider-filters">
                  <div class="dropdown" :class="{ 'selected-connections-one': isAnyMicroproviderFilterSelected }">
                    <button class="dropbtn">Микропровайдеры</button>
                    <div class="dropdown-content">
                      <ul class="list_of_filters">
                        
                        <button class="filter_btn" @click="clearMicroFilters()"> 
                          Скрыть всех
                        </button>

                        <li class="connections_element" v-for="(item) in microprovidersNames" :key="item">  
                          <button class="filter_btn" @click="addMicroproviderFilters(item)"
                          :class="{ 'selected-connections-element': isMicroPainted(item) }">
                            {{item}}
                          </button>
                        </li>

                      </ul>              
                    </div>
                  </div>   
                </div>
               
                <div class="container-additional">           
                  <div class="dropdown" :class="{ 'selected-connections-one': $store.state.isWebPainted || $store.state.isLinePainted || $store.state.isVillLinesPainted}">
                    <button class="dropbtn">Дополнительно</button>
                    <div class="dropdown-content">
                      <ul class="list_of_filters">
                        <li class="connections_element">  
                          
                          <button class="filter_btn" @click="paintWeb()"
                          :class="{ 'selected-connections-element': $store.state.isWebPainted }">
                            {{ 'Покрытие сети' }}
                          </button>
                          
                          <button class="filter_btn" @click="paintLine()"
                          :class="{ 'selected-connections-element': $store.state.isLinePainted }">
                            {{ 'Линии оптоволокна' }}
                          </button>
            
                          <button class="filter_btn" @click="paintVillLines()"
                          :class="{ 'selected-connections-element': $store.state.isVillLinesPainted }">
                            {{ 'Линии дорог' }}
                            <!-- <span v-if="$store.state.isVillLinesPainted" class="checkmark">&#10003;</span> -->
                          </button>
            
                        </li>
                      </ul>              
                    </div>
                  </div>      
                </div>

                <my-search class="my-search"/>

                <div class="history">
                  <my-history-back-user-button class="my-history-back-user-button" @click="getHistroy()">История развития</my-history-back-user-button>
                </div>

              </div>
            </template>
            <template v-else>
              <div class="elseVillagesPainted">
                <my-nav-bar-loading class="my-navbar-loading"/>
              </div>
            </template>
        </Transition> 

      </div>               
      <div v-else>
        <div class="backend-user">
          <my-history-back-user-button class="my-history-back-user-button" @click="redirectToBackend">
            Добрый день {{ backendUser.first_name }}
          </my-history-back-user-button>
        </div>
      </div>

    </div>
    
    <div v-else class="no-backend-user">
      <my-history-back-user-button class="my-history-back-user-button" @click="redirectToBackend">
        Войти
      </my-history-back-user-button>   
    </div>
      
  </nav>
</template>

<script>
import MySearch from "@/components/UI/MySearch.vue"
import MyNavBarLoading from "@/components/UI/MyNavBarLoading.vue"
import MyHistoryBackUserButton from "@/components/UI/MyHistoryBackUserButton.vue"

export default {
  name: 'NavBar',
  components: {
    MySearch,
    MyNavBarLoading,
    MyHistoryBackUserButton,
  },
  data() {
    return {

      isVillagesLoaded: false,

      checked: false,
      loading: false,
    
      isBackendUser: false,
      backendUserRole: null,
      backendUserId: null,
      backendUserFirstName: null,
      backendUser: {},

      isAnyConnectionSelected: false,
      isAnyProviderSelected: false,
      isAnyDifferentFilterSelected: false,
      isAnyMicroproviderFilterSelected: false,
      isAnyAdditionalSelected: false,

      isMicroProvider: true,  // является ли бэкенд пользователь микропровайдером
      // по умолчанию да
      allMicroProviders: {},
      microProviderSelected: {},
      allMicroProviderGeoInfo: {},

      backendUserLogin: "",
      backendUserPassword: "",
      
      buttonPlanItem: [],

      buttonAmsItem: [],
      //showAll: "Показать/Скрыть подключения",
      
      // Другие Фильтры  
      listBoxDifferentFilters: ([
        "План на 2022 год",
        "План на 2023 год", 
        "План на 2024 год",    
        "AMC",
        "Меньше 250 человек",
        "Больше 250 человек",
      ]),
    }
  },

  computed: {
    backend() {
      const base = (process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001').replace(/\/+$/, '') + '/';
      return `${base}backend/backend/auth/signin`;
    },

    listBoxProviders() {
      console.log('computed listBoxProviders:', this.$store.state.InfoAboutConnections.TypeProvider);
      return this.$store.state.InfoAboutConnections.TypeProvider || [];
    },

    listBoxConnections() {
      console.log('computed listBoxConnections:', this.$store.state.InfoAboutConnections.TypeCommunication);
      return this.$store.state.InfoAboutConnections.TypeCommunication || [];
    },

    microprovidersNames() {
      console.log('computed microprovidersNames:', this.$store.state.allMicroProvidersNames);
      return this.$store.state.allMicroProvidersNames || [];
    }
  },


  watch:{

    '$store.state.allVillages': {
      handler(newValue, oldValue) { 
        console.log('allVillages changed:', newValue);
        if (newValue != oldValue) { 
          this.isVillagesLoaded = true; 
        }
      },
    },

    // будем наблюдать за изменением фильтров и по ним изменять
    // отфильтрованные деревни, вызывая мутации в store
    '$store.state.appliedFiltersConnections': {
      handler(newValue, oldValue) { 
        if (newValue != oldValue) { 
          //console.log('commited')
          console.log('Applied Filters Connections Changed');
          this.$store.commit('updateFilteredConnectionsVillages', newValue);
        }
    
        if(Array.isArray(newValue) && newValue.length != 0) { 
          this.isAnyConnectionSelected = true;
        }else{     
          this.isAnyConnectionSelected = false;
        }
      },
    },

    '$store.state.appliedFiltersProviders': {
      handler(newValue) { 
        if (newValue) { 
          this.$store.commit('updateFilteredProvidersVillages', newValue)
        }
      
        if(Array.isArray(newValue) && newValue.length != 0) {
          this.isAnyProviderSelected = true;
        }else{
          this.isAnyProviderSelected = false;
        }
      
      },
    },

    '$store.state.appliedDifferentFilters': {
      handler(newValue) { 
        if (newValue) { 
          this.$store.commit('updateFilteredDifferentVillages', newValue)
        }

        if(Array.isArray(newValue) && newValue.length != 0) {
          this.isAnyDifferentFilterSelected = true;
        }else{
          this.isAnyDifferentFilterSelected = false;
        }
      },
    },

    '$store.state.appliedMicroproviderFilters': {
      handler(newValue) {
        if(Array.isArray(newValue) && newValue.length != 0) { 
          this.isAnyMicroproviderFilterSelected = true;
        }else{     
          this.isAnyMicroproviderFilterSelected = false;
        }
      }
    },

  },

  methods: {

    redirectToBackend() {
      // Trigger a click event on the login link
      // this.$refs.loginLink.click();
      window.location.href = this.backend;
    },

    // поместим отмеченные фильтры в массив фильтров подключений в store
    addFilterConnections(item) {
      //console.log(this.$store.state.mapl)
      if (this.isFilterSelectedConnections(item)) {
        this.$store.commit('updateAppliedFiltersConnections', 
          this.$store.state.appliedFiltersConnections.filter(filter => filter !== item)
        );
      } else {
        this.$store.commit('updateAppliedFiltersConnections', 
          [...this.$store.state.appliedFiltersConnections, item] // Развернем массив, добавим item
        );
      }
    },
  
    isFilterSelectedConnections(item) {
      return this.$store.state.appliedFiltersConnections.includes(item);
    },

    clearFilterConnections(){
      this.$store.commit('updateAppliedFiltersConnections', [])
    },

    clearProviderConnections(){
      this.$store.commit('updateAppliedFiltersProviders', [])
    },

    clearDifferentConnections(){
      this.$store.commit('updateAppliedDifferentFilters', [])
    },

    clearMicroFilters(){
      this.$store.commit('updateMicroproviderFilters', [])
    },

    // поместим отмеченные фильтры в массив фильтров провайдеров в store 
    addFilterProviders(item) {
      if (this.isFilterSelectedProviders(item)) {
        // Если фильтр в массиве уже присутствует, отфильтруем его.
        this.$store.commit('updateAppliedFiltersProviders', 
          this.$store.state.appliedFiltersProviders.filter(filter => filter !== item)
          );
      } else {
        // Если фильтра в массиве нет добавим его туда
        this.$store.commit('updateAppliedFiltersProviders', 
        [...this.$store.state.appliedFiltersProviders, item] // Развернем массив, добавим item
          );
      }
    },
  
    isFilterSelectedProviders(item) {
      return this.$store.state.appliedFiltersProviders.includes(item);     
    }, 

    // добавим дополнительные фильтры
    addDifferentFilters(item) {
      if (this.isDifferentFilterSelected(item)) {
        // Если фильтра в массиве уже присутствует, удалим его.
        this.$store.commit('updateAppliedDifferentFilters', 
          this.$store.state.appliedDifferentFilters.filter(filter => filter !== item)
          );
      } else {
        // Если фильтра в массиве нет добавим его туда
        this.$store.commit('updateAppliedDifferentFilters', 
        [...this.$store.state.appliedDifferentFilters, item] // Развернем массив, добавим item
          );
      }
    },
  
    isDifferentFilterSelected(item) {
      return this.$store.state.appliedDifferentFilters.includes(item);     
      }, 

    // добавим фильтры микропровайдеров
    addMicroproviderFilters(item) {
      if (this.isMicroPainted(item)) {
        // Если фильтр в массиве уже присутствует, удалим его.
        this.$store.commit('updateMicroproviderFilters', 
          this.$store.state.appliedMicroproviderFilters.filter(filter => filter !== item)
          );
      } else {
        // Если фильтра в массиве нет добавим его туда
        this.$store.commit('updateMicroproviderFilters', 
        [...this.$store.state.appliedMicroproviderFilters, item] // Развернем массив, добавим item
          );
      }
    },
  
    isMicroPainted(item) {
      return this.$store.state.appliedMicroproviderFilters.includes(item);     
      }, 

    // Сеть
    paintWeb() {
      this.$store.commit('updateWebPainted', !this.$store.state.isWebPainted);
    },
    
    // Линии
    paintLine() {
      this.$store.commit('updateLinePainted', !this.$store.state.isLinePainted);
    },

    paintVillLines(){
      this.$store.commit('updateVillLinesPainted', !this.$store.state.isVillLinesPainted);
    },

    paintMicro(){
      this.$store.commit('updateMicroPainted', !this.$store.state.isMicroPainted);
    },

    // Выведем "Уведомления"
    getHistroy(){
      //this.dialogVisible = true;  // Поменяем видимость диалога
      this.$store.commit('updateIsAllNewHistory', !this.$store.state.isAllNewHistory);
      //console.log(`${this.allNewHistory}`);
    },
  
    fetchBackendUser(){
      console.log('fetchBackendUser called');
      this.$store.dispatch('fetchBackendUserAsync').then(() => {
        console.log('fetchBackendUserAsync resolved, isBackendUser:', this.$store.state.isBackendUser, 'role:', this.$store.state.backendUserRole);
  
        if(this.$store.state.backendUserRole == 1 || this.$store.state.backendUserRole == 2 || this.$store.state.backendUserRole == 4){this.isMicroProvider = false}
        this.isBackendUser = this.$store.state.isBackendUser;
        this.backendUserRole = this.$store.state.backendUserRole;
        this.backendUserId = this.$store.state.backendUserId;
        this.backendUserFirstName = this.$store.state.backendUserFirstName;
        this.backendUser = this.$store.state.backendUser;
        
      
        const backendUserContainer = document.querySelector('.backend-user');
        const userLength = backendUserContainer.offsetWidth;
        document.documentElement.style.setProperty('--user-length', userLength + 'px');

      }).catch(error => {
        console.log('fetchBackendUserAsync error:', error);
      }); 
    },

    fetchInfoAboutConnections(){
      console.log('fetchInfoAboutConnections called');
      this.$store.dispatch('fetchInfoAboutConnectionsAsync').then(() => {
        console.log('fetchInfoAboutConnectionsAsync resolved, InfoAboutConnections:', this.$store.state.InfoAboutConnections);
      }).catch(error => {
        console.log('fetchInfoAboutConnectionsAsync error:', error);
      }); 
    },
    
  },

mounted(){ 
    console.log('NavBar mounted, isBackendUser:', this.$store.state.isBackendUser, 'backendUserRole:', this.$store.state.backendUserRole);
    console.log('isVillagesLoaded:', this.isVillagesLoaded);
    this.fetchBackendUser();  // Получим бэкенд пользователя.
    this.fetchInfoAboutConnections();
    // this.fetchHistory();  // Получим все новости
  },
}
</script>

<style scoped>

/* NAVBAR */
.navbar {
  /* display: flex;
  justify-content: space-evenly; */
  background-color: #f8f8f8;
  height: 60px;
  padding: 10px;
  z-index: 9000;
}

/* display: flex; 
width: 150px; 
position: center;  */

/* .navbar {
  background-color: #333131;
  height: 60px;
  padding: 10px;
  z-index: 9000;
} */

.navbar a {
  color: #7cbfe6;
  text-decoration: none;
  padding: 10px;
  margin: 0 5px;
}

.navbar a.active {
  color: #fff;
  background-color: #69b8e9;
}

.navbar a:hover {
  background-color: #ddd;
}

@media screen and (max-width: 768px) {
  .navbar a {
    display: block;
    margin: 5px 0;
  }
}


/* LOGO */
.logo {
  position: absolute;
  z-index: 8888;
  width: 74px;
  height: 27px;
  margin-left: 0px;
  margin-top: 8px;
}


/* BACKEND USER */
.backend-user {
  position: absolute;
  top: 4px;
  left: 110px;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 85%;
}

.no-backend-user {
  position: absolute;
  top: 4px;
  left: 110px;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 85%;
}


/* FILTERS */
.container-connections {
  position: absolute;
  top: 2px;
  left: 400px;
  padding: 5px;
  border-radius: 5px;
  background-color: transparent;
  color: #333;
}
/* background-color: #37b8ef; */

.container-providers {
  position: absolute;
  top: 2px;
  left: 592px; 
  padding: 5px;
  border-radius: 5px;
  background-color: transparent;
  color: #333;
}

.container-different-filters {
  position: absolute;
  top: 2px;
  left: 732px; 
  padding: 5px;
  border-radius: 5px;
  background-color: transparent;
  color: #333;
}

.container-microprovider-filters{
  position: absolute;
  top: 2px;
  left: 902px; 
  padding: 5px;
  border-radius: 5px;
  background-color: transparent;
  color: #333;
}

.container-additional {
  position: absolute;
  top: 2px;
  left: 1092px; 
  padding: 5px; 
  border-radius: 5px;
  background-color: transparent;
  color: #333; 
}

.dropdown {
  position: relative;
  display: inline-block;
  width: auto;
}

.dropdown .dropbtn {
  background-color: #f8f8f8;
  color: #333;
  
  height: 45px;
  line-height: 1;
  padding: 10px;
  font-size: 18px;
  /* font-family:Helvetica, Arial, sans-serif; */
  /* font-family: Arial, Helvetica, sans-serif; */
  display: inline-flex;
  /* font-family: "JetBrains Mono",monospace; */
  font-family: inherit;
  border: 5px solid #37b8ef;
  border-radius: 10px;
  
  text-align: center;
  text-decoration: none;

  box-shadow: 10px 10px 8px rgba(0, 0, 0, 0.2);
  
  border: none;
  cursor: pointer; 
  width: auto;

  transition: box-shadow .15s,transform .15s;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  will-change: box-shadow,transform;
}

.dropdown .dropbtn:hover {
  opacity: 0.8;
  /* box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #a3a8aa 0 -3px 0 inset; */
  transform: translateY(-2px);
}

.selected-connections-one .dropbtn {
  /* transition: all .5s ease-in; */
  
  
  color: rgb(146, 146, 146);
  /* transition: 1000ms; */
  transition: all .5s ease-in-out;

  /* text-decoration: underline; */
  /* text-underline-offset: 8px;
  text-decoration-thickness: 2px; */
  /* text-decoration-color: rgb(135, 177, 233); */
}


.dropdown-content {
  display: none;
  position: relative;
  background-color: #c4e5f5;
  min-width: 150px;
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
  z-index: 900000; 
  width: 250px;
  max-height: 300px; 
  overflow-y: auto;
}

.dropdown-content .list_of_filters {
  list-style: none;
  padding: 0;
  margin: 0;
  max-height: 290px;
  display: flex; 
  flex-direction: column; 
  align-items: center; 
}

.dropdown-content .connections_element {
  text-align: center; 
}

.dropdown-content a {
  color: #333;
  padding: 12px 16px;
  text-decoration: none;
  display: flex; 
  width: 350px;
  align-items: center; 
}

.dropdown:hover .dropdown-content {
  display: flex;
  width: 170px;
  align-items: center; 
}

.filter_btn {
  background-color: transparent;
  border: none;
  color: #080808;
  font-size: 18px;
  letter-spacing: 2px;
  padding: 8px 16px;
  margin-bottom: px;
  width: 170px;
  border-radius: 2px;
  cursor: pointer;
  outline: none;
  transition: background-color 0.2s ease-in-out;
  /* font-family: Arial, Helvetica, sans-serif; */
  font-family: inherit;
  /* display: inline-flex; */
  /* font-family: "JetBrains Mono",monospace; */
}

.filter_btn:hover {
  background-color: #9e9c9b;
}

.selected-connections-element {
  background-color: #c4c2c1; 
  color: #fff;
  /* color: #080808;  */
}

/* HISTORY */
.history{
  position: absolute;
  top: 4px;
  left: 1695px;
}


/* TRANSITION */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.7s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
} 


</style>