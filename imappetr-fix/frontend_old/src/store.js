import {createStore} from 'vuex';
import axios from 'axios';

const API_BASE = (process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001').replace(/\/+$|^\s+|\s+$/g, '') + '/';
const apiUrl = (path) => `${API_BASE}${String(path || '').replace(/^\/+/, '')}`;

axios.defaults.baseURL = API_BASE;

export default createStore({
  state(){
    return {

      InfoAboutConnections: {},

      urlParams: null,
      token: null, // '$2y$10$RAQEzV1LOLcQKHJYqujpVeEhHElas0NldZr2vI7H0dEhdHi2MEas6', // foo micro admin

      dialogVisible: false,

      // данные пользователя
      isBackendUser: false,
      backendUserRole: null,
      backendUserId: null,
      backendUserFirstName: null,
      backendUser: {},
      //backendUserLogin: "",
      //backendUserPassword: "",

      // гео объект линий поселений
      allVillagesLine: [],
      
      // гео обьект микропровайдер
      allMicroProviderGeoInfo: [],
      allMicroProvidersNames: [],
      microProviderSelected: {},
      // isAllMicroprovidersSelected: false,

      isVillagesPainted: false,
      
      isMicroPainted: false,
      isMicroAdmin: true,
      isVillLinesPainted: false,

      
      // Соберем все данные о деревнях и регионах из api
      allVillages: [],
      allRegions: [],

      // Примененные в деревням фильтры
      appliedFiltersConnections: [],
      appliedFiltersProviders: [],
      appliedDifferentFilters: [],  
      appliedMicroproviderFilters: [],

      
      // Деревни отобранные по разным фильтрам 
      filteredConnectionsVillages: [],
      filteredProvidersVillages: [],
      filteredDifferentVillages: [],

      // Деревни отобранные по всем фильтрам
      allFilteredVillages: [],

      // Результат поискового запроса
      searchQueryResult: [],

      // Геоданные для линий и сети 
      paintLineGeoInfo: [],
      paintWebGeoInfo: [],
      // Сосотояния линий и покрытия
      isWebPainted: false,
      isLinePainted: false,

      // Всё содержимое для кнопки "История" 
      allNewHistory: [],
      // Состояние кнопки "История"
      isAllNewHistory: false, 
    }
  },

  mutations: {

//////////////////////////////////////////////////////////////

    // update filterValues(state, value){
    //   state.

    // },

    updateUrlParams(state, value){
      //state.urlParams = value;
      state.token = value;
      //console.log('store mutation '+state.token);
    },

    // обновим массивы фильтров
    updateAppliedFiltersConnections(state, value){
      state.appliedFiltersConnections = value;
    },

    updateAppliedFiltersProviders(state, value){
      state.appliedFiltersProviders = value;
    },

    updateAppliedDifferentFilters(state, value){
      state.appliedDifferentFilters = value;
    },

    updateMicroproviderFilters(state, value){
      state.appliedMicroproviderFilters = value;
    },

    updateDialogVisible(state, value){
      state.dialogVisible = value
    },



//////////////////////////////////////////////////////////////

    // восстановление исходного состояния после очистки фильтров
    restoreAllVillagesIfNoFilters(state) {
      if (Object.keys(state.filteredConnectionsVillages).length === 0 
         && Object.keys(state.filteredProvidersVillages).length === 0
         && Object.keys(state.filteredDifferentVillages).length === 0) {
        state.allFilteredVillages = state.allVillages;
      }
    },

    // обновим массивы отфильтрованных деревень, по Подключениям
    updateFilteredConnectionsVillages(state, value){
      //console.log('updated');
      const initialVillages = state.allVillages;
      //console.log('connections');
      //console.log(state.allVillages);
      let result = [];
      for (let values of Object.values(value)) {
        // alert(values);
          result.push(
            initialVillages.filter(
            village => village.properties.typeConnect.includes(values)
            ) 
          ); 
        
        
      }
      //console.log(result);
      let finResult = new Set();
      result.forEach((valueArr) => {
        valueArr.forEach((villages)=>{
          finResult.add(villages);
        })
      });
      if (finResult instanceof Set) {
        finResult = [...finResult];
      }
      state.filteredConnectionsVillages = finResult;

      this.commit("sumup"); // подведем итог фильтрации

    },

    // обновим массивы отфильтрованных деревень, по Провайдерам
    updateFilteredProvidersVillages(state, value){
      const initialVillages = state.allVillages;
      let result = [];
      //console.log('providers');
      //console.log(state.allVillages);
      for (let values of Object.values(value)) {
        // alert(values);
        result.push(
          initialVillages.filter(
          village => village.properties.providers.includes(values)
          ) 
        ); 
      }
      //console.log(result);
      let finResult = new Set();
      result.forEach((valueArr) => {
        valueArr.forEach((villages)=>{
          finResult.add(villages);
        })
      });
      if (finResult instanceof Set) {
        finResult = [...finResult];
      }
      state.filteredProvidersVillages = finResult;

      this.commit("sumup");  // подведем итог фильтрации
      
    },

    // обновим массивы отфильтрованных деревень, по "Другим фильтрам"
    updateFilteredDifferentVillages(state, value){
      const initialVillages = state.allVillages;
      //console.log(initialVillages);
      let result = [];

      for (let values of Object.values(value)) {
        if (values === "План на 2022 год") {
          result.push(...initialVillages.filter(village => village.properties.plans.length !== 0));
        } else if (values === "План на 2023 год") {
          result.push(...initialVillages.filter(village => village.properties.plans2023.length !== 0));
        } else if (values === "План на 2024 год") {
          result.push(...initialVillages.filter(village => village.properties.plans2024.length !== 0));
        } else if (values === "AMC") {
          result.push(...initialVillages.filter(village => village.properties.ams.length !== 0));
        } else if (values === "Больше 250 человек") {
          result.push(...initialVillages.filter(village => village.properties.people >= 250));
        } else if (values === "Меньше 250 человек") {
          result.push(...initialVillages.filter(village => village.properties.people < 250));
        }
      }
      
      let finResult = new Set();
      result.forEach((villages) => {
          finResult.add(villages);
      });

      if (finResult instanceof Set) {
        finResult = [...finResult];
      }

      state.filteredDifferentVillages = finResult;

      this.commit("sumup");  // подведем итог фильтрации
    },

    // подведем итог фильтрации
    sumup(state){
      let allFiltered = new Set();
      // if (state.filteredConnectionsVillages != {}){state.filteredConnectionsVillages.forEach((connections)=>{allFiltered.add(connections)});}
      // if (state.filteredProvidersVillages != {}){state.filteredProvidersVillages.forEach((providers)=>{allFiltered.add(providers)});}
      // if (state.filteredDifferentVillages != {}){state.filteredDifferentVillages.forEach((different)=>{allFiltered.add(different)});}
      
      if (Array.isArray(state.filteredConnectionsVillages) && state.filteredConnectionsVillages.length > 0) {
        state.filteredConnectionsVillages.forEach((connections) => {
          allFiltered.add(connections);
        });
      }
    
      if (Array.isArray(state.filteredProvidersVillages) && state.filteredProvidersVillages.length > 0) {
        state.filteredProvidersVillages.forEach((providers) => {
          allFiltered.add(providers);
        });
      }

      // let arrAllFiltered =
      // let newAllFiltered = [];

      if (Array.isArray(state.filteredDifferentVillages) && state.filteredDifferentVillages.length > 0) {
        
        if (state.filteredConnectionsVillages.length == 0 && state.filteredProvidersVillages.length == 0) {
          state.filteredDifferentVillages.forEach((different) => {
            allFiltered.add(different);
          })
        } else {



          if (allFiltered instanceof Set) {
            allFiltered = [...allFiltered];
          }
          // state.filteredDifferentVillages.forEach((different) => {
            
          // })
          allFiltered = allFiltered.filter(x => state.filteredDifferentVillages.includes(x))
        


        }

      } 


      if (allFiltered instanceof Set) {
        allFiltered = [...allFiltered];
      }
      state.allFilteredVillages = allFiltered;
      
    },

//////////////////////////////////////////////////////////////

    // отобразим линии, сеть, микропровайдеров, линии поселений и историю развития
    updateWebPainted(state, value) {
      state.isWebPainted = value;
    },

    updateLinePainted(state, value) {
      state.isLinePainted = value;
    },

    updateVillLinesPainted(state, value) {
      state.isVillLinesPainted = value;
    },

    updateMicroPainted(state, value) {
      state.isMicroPainted = value;
    },

    updateIsAllNewHistory(state, value) {
      state.isAllNewHistory = value;
    },


//////////////////////////////////////////////////////////////

    // Обновим поисковый запрос
    updateSearchQueryResult(state, value) {
      state.searchQueryResult = value;
    },

//////////////////////////////////////////////////////////////

  },

  actions: {

    // Получим данные из бэкенда
    async fetchAllVillagesAsync(context) {
        return await axios.get(apiUrl('api/v1/getAllVillages'))
      .then(response => {  // Axios promise is resolved
        context.state.allVillages = response.data.features;
        
        // В момент вызова этого метода внесём в массивы отфильтрованных деревень
        // все существующие деревни, чтобы потом фильтровать их. 
        context.state.allFilteredVillages = context.state.allVillages;
        context.state.isVillagesPainted = true;
        
        // context.state.filteredConnectionsVillages = context.state.allVillages;
        // context.state.filteredProvidersVillages = context.state.allVillages;
        // context.state.filteredDifferentVillages = context.state.allVillages;
        
      }).catch(error => { // Axios promise is rejected    
        console.log(error)              
      });
    },

    async fetchAllRegionsAsync(context){
      return await axios.get(apiUrl('api/v1/getAllRegions'))
      .then(response => {  // Axios promise is resolved
        context.state.allRegions = response.data.features;
        //console.log(context.state.allRegions);
      }).catch(error => { // Axios promise is rejected    
        console.log(error)              
      });
    },
    
    async fetchAllNewHistoryAsync(context){
      return await axios.get(apiUrl('api/v1/getAllNewHistory'))
      .then(response => {  // Axios promise is resolved
        context.state.allNewHistory = response.data;
        //context.state.allNewHistory.push(response.data);
        //console.log(`${context.state.allNewHistory}`);
      }).catch(error => { // Axios promise is rejected    
        console.log(error)              
      });
    },
    
    async fetchPaintLineAsync(context){
      return await axios.get(apiUrl('api/v1/getPaintLine'))
      .then(response => {  // Axios promise is resolved
        context.state.paintLineGeoInfo = response.data.features;
        //console.log(`Lines: ${context.state.paintLineGeoInfo}`);
      }).catch(error => { // Axios promise is rejected    
        console.log(error)              
      });
    },

    async fetchPaintWebAsync(context){
      return await axios.get(apiUrl('api/v1/getPaintWeb'))
      .then(response => {  // Axios promise is resolved
        context.state.paintWebGeoInfo = response.data.features;
        //console.log(context.state.paintWebGeoInfo);
      }).catch(error => {  // Axios promise is rejected    
        console.log(error)              
      });
    },

    async fetchBackendUserAsync(context) {
      await axios.get(
          apiUrl('api/v1/user'),
            {withCredentials: true}
        ).then(
            result => {
              console.log('fetchBackendUserAsync result.data:', result.data);
              console.log('backUser:', result.data.backUser);
              context.state.isBackendUser = result.data.backUserIsLoggedIn;
              context.state.backendUserRole = result.data.backUser.role_id;
              context.state.backendUserId = result.data.backUser.id;
              context.state.backendUserFirstName = result.data.backUser.first_name;
              context.state.backendUser = result.data.backUser;
              if(context.state.backendUserRole == 1 || context.state.backendUserRole == 2 || context.state.backendUserRole == 4){context.state.isMicroAdmin = false}
              if(context.state.isMicroAdmin) context.state.isVillagesPainted = true;
              
            }
          )
      },

    async fetchInfoAboutConnectionsAsync(context) {
      await axios.get(
          apiUrl('api/v1/InfoAboutConnections'),
            {withCredentials: true}
        ).then(
            result => {
              context.state.InfoAboutConnections = result.data;
              
            }
          )
      },




    async fetchMicroProviderAsync(context){
      if(context.state.backendUserRole == 1 || context.state.backendUserRole == 2 || context.state.backendUserRole == 4) {   // Не микропровайдер
        // context.state.isMicroAdmin = false;
        return await axios.get(apiUrl('api/v1/getMicroProviders/0'))  //backendUserId
          .then(response => {  // Axios promise is resolved
            context.state.allMicroProviderGeoInfo = response.data.features;
            //let ids = [];
            let microNames = new Set();
            microNames.add('Показать всех');
            // microNames.add('Скрыть всех');
            response.data.features.forEach((element) => microNames.add(element.first_name));
            // console.log(microIds);
            
            if (microNames instanceof Set) {
              microNames = [...microNames];
            }
            context.state.allMicroProvidersNames = microNames;
            }).catch(error => {  // Axios promise is rejected    
            console.log(error)              
            });
      } else return await axios.get(apiUrl(`api/v1/getMicroProviders/${context.state.backendUserId}`))  // Микропровайдер
        .then(response => {  // Axios promise is resolved
          context.state.allMicroProviderGeoInfo = response.data.features;
          context.state.isMicroPainted = true;
          context.state.appliedMicroproviderFilters = context.state.allMicroProviderGeoInfo;
          }).catch(error => {  // Axios promise is rejected    
          console.log(error)              
      });  
    },

    // async fetchMicroProviderAsync(context){
    //   //if(context.state.backendUserRole == 3) context.state.isMicroPainted = true;
    //   return await axios.get(`http://127.0.0.1:8000/api/v1/getMicroProviders/${context.state.token}`)  //backendUserId
    //     .then(response => {  // Axios promise is resolved
    //       context.state.microProviderGeoInfo = response.data.features;
    //       if(context.state.backendUserRole == 3) context.state.isMicroPainted = true;
    //       }).catch(error => {  // Axios promise is rejected    
    //       console.log(error)              
    //     });
    // },


    async fetchVillageLinesAsync(context){
      return await axios.get(apiUrl('api/v1/getAllVillagesLine'))
      .then(response => {  // Axios promise is resolved
        context.state.allVillagesLine = response.data.features;
      }).catch(error => {  // Axios promise is rejected    
        console.log(error)              
      });
    },

  }
})