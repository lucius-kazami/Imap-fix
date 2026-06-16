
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

      isMicroProvider: true,
      allMicroProviders: {},
      microProviderSelected: {},
      allMicroProviderGeoInfo: {},

      backendUserLogin: "",
      backendUserPassword: "",
      
      buttonPlanItem: [],
      buttonAmsItem: [],
      
      listBoxProviders: [],        
      listBoxConnections: [],
      microprovidersNames: [],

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
      const baseUrl = process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001';
      return `${baseUrl.replace(/\/$/, '')}/backend/backend/auth/signin`;
    }
  },

  watch: {

    '$store.state.allMicroProvidersNames': {
      handler(newValue, oldValue) {
        // ✅ ИСПРАВЛЕНО: правильное сравнение массивов
        if (JSON.stringify(newValue) !== JSON.stringify(oldValue)) {
          this.microprovidersNames = this.$store.state.allMicroProvidersNames;
        }
      }
    },

    '$store.state.InfoAboutConnections': {
      handler(newValue, oldValue) {
        // ✅ ИСПРАВЛЕНО: правильное сравнение объектов
        if (JSON.stringify(newValue) !== JSON.stringify(oldValue)) {
          this.buttonPlanItem = this.$store.state.InfoAboutConnections.Plan;
          this.listBoxProviders = this.$store.state.InfoAboutConnections.TypeProvider;
          this.listBoxConnections = this.$store.state.InfoAboutConnections.TypeCommunication;
          this.buttonAmsItem = this.$store.state.InfoAboutConnections.Ams;
        }
      }
    },

    // ✅ ИСПРАВЛЕНО: следим за allVillages (массив может быть пустым изначально)
    // и дополнительно за allFilteredVillages — какой бы из них не пришёл первым,
    // кнопки покажутся.
    '$store.state.allVillages': {
      handler(newValue) {
        if (Array.isArray(newValue) && newValue.length > 0) {
          this.isVillagesLoaded = true;
        }
      },
      immediate: true, // ✅ сработает сразу, если данные уже в сторе
      deep: false,
    },

    // ✅ ДОБАВЛЕНО: резервный watch — если allVillages не меняется,
    // но allFilteredVillages уже заполнен (например, данные пришли до монтирования)
    '$store.state.allFilteredVillages': {
      handler(newValue) {
        if (Array.isArray(newValue) && newValue.length > 0) {
          this.isVillagesLoaded = true;
        }
      },
      immediate: true,
      deep: false,
    },

    '$store.state.appliedFiltersConnections': {
      handler(newValue, oldValue) { 
        // ✅ ИСПРАВЛЕНО: правильное сравнение массивов
        if (JSON.stringify(newValue) !== JSON.stringify(oldValue)) { 
          console.log('Applied Filters Connections Changed');
          this.$store.commit('updateFilteredConnectionsVillages', newValue);
        }
    
        if (Array.isArray(newValue) && newValue.length !== 0) { 
          this.isAnyConnectionSelected = true;
        } else {     
          this.isAnyConnectionSelected = false;
        }
      },
    },

    '$store.state.appliedFiltersProviders': {
      handler(newValue) { 
        if (newValue) { 
          this.$store.commit('updateFilteredProvidersVillages', newValue);
        }
      
        if (Array.isArray(newValue) && newValue.length !== 0) {
          this.isAnyProviderSelected = true;
        } else {
          this.isAnyProviderSelected = false;
        }
      },
    },

    '$store.state.appliedDifferentFilters': {
      handler(newValue) { 
        if (newValue) { 
          this.$store.commit('updateFilteredDifferentVillages', newValue);
        }

        if (Array.isArray(newValue) && newValue.length !== 0) {
          this.isAnyDifferentFilterSelected = true;
        } else {
          this.isAnyDifferentFilterSelected = false;
        }
      },
    },

    '$store.state.appliedMicroproviderFilters': {
      handler(newValue) {
        if (Array.isArray(newValue) && newValue.length !== 0) { 
          this.isAnyMicroproviderFilterSelected = true;
        } else {     
          this.isAnyMicroproviderFilterSelected = false;
        }
      }
    },

    // ✅ ДОБАВЛЕНО: следим за isVillagesPainted из стора (если он у вас есть)
    // как ещё один способ разблокировать UI
    '$store.state.isVillagesPainted': {
      handler(newValue) {
        if (newValue) {
          this.isVillagesLoaded = true;
        }
      },
      immediate: true,
    },

  },

  methods: {

    redirectToBackend() {
      window.location.href = this.backend;
    },

    addFilterConnections(item) {
      if (this.isFilterSelectedConnections(item)) {
        this.$store.commit('updateAppliedFiltersConnections', 
          this.$store.state.appliedFiltersConnections.filter(filter => filter !== item)
        );
      } else {
        this.$store.commit('updateAppliedFiltersConnections', 
          [...this.$store.state.appliedFiltersConnections, item]
        );
      }
    },
  
    isFilterSelectedConnections(item) {
      return this.$store.state.appliedFiltersConnections.includes(item);
    },

    clearFilterConnections() {
      this.$store.commit('updateAppliedFiltersConnections', []);
    },

    clearProviderConnections() {
      this.$store.commit('updateAppliedFiltersProviders', []);
    },

    clearDifferentConnections() {
      this.$store.commit('updateAppliedDifferentFilters', []);
    },

    clearMicroFilters() {
      this.$store.commit('updateMicroproviderFilters', []);
    },

    addFilterProviders(item) {
      if (this.isFilterSelectedProviders(item)) {
        this.$store.commit('updateAppliedFiltersProviders', 
          this.$store.state.appliedFiltersProviders.filter(filter => filter !== item)
        );
      } else {
        this.$store.commit('updateAppliedFiltersProviders', 
          [...this.$store.state.appliedFiltersProviders, item]
        );
      }
    },
  
    isFilterSelectedProviders(item) {
      return this.$store.state.appliedFiltersProviders.includes(item);     
    }, 

    addDifferentFilters(item) {
      if (this.isDifferentFilterSelected(item)) {
        this.$store.commit('updateAppliedDifferentFilters', 
          this.$store.state.appliedDifferentFilters.filter(filter => filter !== item)
        );
      } else {
        this.$store.commit('updateAppliedDifferentFilters', 
          [...this.$store.state.appliedDifferentFilters, item]
        );
      }
    },
  
    isDifferentFilterSelected(item) {
      return this.$store.state.appliedDifferentFilters.includes(item);     
    }, 

    addMicroproviderFilters(item) {
      if (this.isMicroPainted(item)) {
        this.$store.commit('updateMicroproviderFilters', 
          this.$store.state.appliedMicroproviderFilters.filter(filter => filter !== item)
        );
      } else {
        this.$store.commit('updateMicroproviderFilters', 
          [...this.$store.state.appliedMicroproviderFilters, item]
        );
      }
    },
  
    isMicroPainted(item) {
      return this.$store.state.appliedMicroproviderFilters.includes(item);     
    }, 

    paintWeb() {
      this.$store.commit('updateWebPainted', !this.$store.state.isWebPainted);
    },
    
    paintLine() {
      this.$store.commit('updateLinePainted', !this.$store.state.isLinePainted);
    },

    paintVillLines() {
      this.$store.commit('updateVillLinesPainted', !this.$store.state.isVillLinesPainted);
    },

    paintMicro() {
      this.$store.commit('updateMicroPainted', !this.$store.state.isMicroPainted);
    },

    getHistroy() {
      this.$store.commit('updateIsAllNewHistory', !this.$store.state.isAllNewHistory);
    },
  
    fetchBackendUser() {
      this.$store.dispatch('fetchBackendUserAsync').then(() => {
  
        if (
          this.$store.state.backendUserRole == 1 || 
          this.$store.state.backendUserRole == 2 || 
          this.$store.state.backendUserRole == 4
        ) {
          this.isMicroProvider = false;
        }

        this.isBackendUser = this.$store.state.isBackendUser;
        this.backendUserRole = this.$store.state.backendUserRole;
        this.backendUserId = this.$store.state.backendUserId;
        this.backendUserFirstName = this.$store.state.backendUserFirstName;
        this.backendUser = this.$store.state.backendUser;
        
        // ✅ ИСПРАВЛЕНО: вызываем после того как isMicroProvider определён.
        // Если это не микропровайдер — дополнительно проверяем стор прямо сейчас,
        // не дожидаясь watch (данные могли прийти раньше)
        if (!this.isMicroProvider) {
          const villages = this.$store.state.allVillages;
          const filtered = this.$store.state.allFilteredVillages;
          if (
            (Array.isArray(villages) && villages.length > 0) ||
            (Array.isArray(filtered) && filtered.length > 0)
          ) {
            this.isVillagesLoaded = true;
          }
        }

        this.$nextTick(() => {
          const backendUserContainer = document.querySelector('.backend-user');
          if (backendUserContainer) {
            const userLength = backendUserContainer.offsetWidth;
            document.documentElement.style.setProperty('--user-length', userLength + 'px');
          }
        });

      }).catch(error => {
        console.log(error);
      }); 
    },

    fetchInfoAboutConnections() {
      this.$store.dispatch('fetchInfoAboutConnectionsAsync').then(() => {
      }).catch(error => {
        console.log(error);
      }); 
    },
    
  },

  mounted() { 
    this.fetchBackendUser();
    this.fetchInfoAboutConnections();
  },
}
