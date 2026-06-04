<template>
  <div id="map" class="l__map">            
    <div class="connectionCount">
      <div v-if="!isMicroProvider">
        <p class="connectionCountText connectionCountGlav">Количество подключений</p>
          <ul class="connectionCountText connectionNumber">
            <li class="connectionNumberLi">0</li>
            <li class="connectionNumberLi">1</li>
            <li class="connectionNumberLi">2-3</li>
            <li class="connectionNumberLi">4-6</li>
            <li class="connectionNumberLi">7-9</li>
            <li class="connectionNumberLi">10-13</li>
          </ul>
        <img src="@/assets/color.png" class="connectionImg">
      </div>
      <div v-else>
        <p class="webdesign">Web-Design.kz</p>
        
      </div>
    </div>
    
    <div v-if="!$store.state.isVillagesPainted">
      <my-map-loading class="my-map-loading"/>
    </div>

    <my-history-window class="my-history-window"/>
    
  </div>     
</template>

<script>
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
//import axios from 'axios';
import 'leaflet.markercluster/dist/leaflet.markercluster';
import 'leaflet.markercluster/dist/MarkerCluster.Default.css';
import * as d3 from "d3";
import {toRaw} from "vue";
import MyHistoryWindow from "@/components/UI/MyHistoryWindow.vue"
import MyMapLoading from "@/components/UI/MyMapLoading.vue"

export default{
name: 'MapLeaf',
components:{MyHistoryWindow, MyMapLoading},
data() {
  return { 

    mapl: null,              // объект карты
    markersCluster: null,    // слой для кластеров с маркерами 
    
    // слои:
    webL: null,              // слой линий 
    webW: null,              // слой сети
    webR: null,              // слой регионов
    
    webM: null,              // слой микропровайдера
    webV: null,              // слой линий поселений
  
    // инфо о пользователе
    isBackendUser: false,        // есть ли пользователь
    backendUserRol: null,        // роль
    backendUserId: null,         // ID пользователя
    backendUserFirstName: null,  // имя пользователя
    backendUser: {},             // Обьект пользователя
    isMicroProvider: true,       // Является ли пользователь микропровайдером.

    color: '',

    urlParams: {},
    token: {},

    backendUserToken: {},
    userFromToken:{},

    //mapBaseLayer: true,
    //googleSatLayer: null,
  
    }
  },

watch: {

  isMicroProvider(newValue, oldValue){
    if (newValue != oldValue) {
      this.DispatchVillagesRegionsHistory();
    }
  },

  '$store.state.searchQueryResult': {
    //immediate: true, // Вызов сразу после монтирования компонента
    handler(newValue, oldValue) {
      if (newValue != oldValue) {
        this.showVillage(newValue);
      }
    },
  },

  '$store.state.allFilteredVillages': {
    //immediate: true, // Вызов сразу после монтирования компонента
    handler(newValue, oldValue) {
      this.$store.commit('restoreAllVillagesIfNoFilters');
      if (newValue != oldValue) {

        if(!this.isMicroProvider){

          if (toRaw(this.markersCluster) != null){
            
            // если слой имеет что-то в себе очистим его,
            // потом начнем выводить на него деревни
            //this.markersCluster.clearLayers();
            toRaw(this.mapl).closePopup(); 
            toRaw(this.markersCluster).removeFrom(toRaw(this.mapl)); // Удалим слой с кластером с карты
            this.markersCluster = null; // вернем переменную кластера в исходное состояние
            this.paintVillagesDinamic(newValue);
          } else {this.paintVillagesDinamic(newValue);}
        
        }
        
      }

    },
    //deep: true
  },

  '$store.state.appliedMicroproviderFilters': {
    //immediate: true, // Вызов сразу после монтирования компонента
    handler(newValue, oldValue) {
      if (newValue != oldValue) {
        
        // console.log(`oldValue: ${oldValue}`);
        // console.log(`newValue: ${newValue}`);
        
        if (newValue.length != 0){   // if (toRaw(this.webM) != null){
          
          if (toRaw(this.webM) === null){
            // console.log(this.webM);
            
            if (newValue.includes('Показать всех')){
              this.paintMicroProvider(this.$store.state.allMicroProviderGeoInfo);
            } else if(newValue.includes('Скрыть всех')){
              // this.$store.commit('updateMicroproviderFilters', [])
            } else {
              this.paintMicroProvider(newValue);
            }
            
          } else {

            // console.log(this.webM);
            
            if (newValue.includes('Скрыть всех')){
              
              // toRaw(this.mapl).closePopup(); // Закроем попап оставшийся на карте, чтобы избежать неприятностей:)
              // this.webM.clearLayers(); // Очистим web layer 
              // toRaw(this.mapl).removeLayer(this.webM); // Удалим layer group с карты
              // this.webM = null; // вернем переменную состояния в исходное состояние
              
              this.$store.commit('updateMicroproviderFilters', [])
              
            
            } else if(newValue.includes('Показать всех')){
              
              toRaw(this.mapl).closePopup(); // Закроем попап оставшийся на карте, чтобы избежать неприятностей:)
              this.webM.clearLayers(); // Очистим web layer 
              toRaw(this.mapl).removeLayer(this.webM); // Удалим layer group с карты
              this.webM = null; // вернем переменную состояния в исходное состояние
              
              this.paintMicroProvider(this.$store.state.allMicroProviderGeoInfo);
            
            } else {
              toRaw(this.mapl).closePopup(); // Закроем попап оставшийся на карте, чтобы избежать неприятностей:)
              this.webM.clearLayers(); // Очистим web layer 
              toRaw(this.mapl).removeLayer(this.webM); // Удалим layer group с карты
              this.webM = null; // вернем переменную состояния в исходное состояние
              
              this.paintMicroProvider(newValue);
            }

            // this.paintMicroProvider(newValue);
          }
          
        } else {
          if (oldValue.includes('Скрыть всех')){
            this.$store.commit('updateMicroproviderFilters', []);
          } else {
            if (this.webM != null){
              toRaw(this.mapl).closePopup(); // Закроем попап оставшийся на карте, чтобы избежать неприятностей:)
              this.webM.clearLayers(); // Очистим web layer 
              toRaw(this.mapl).removeLayer(this.webM); // Удалим layer group с карты
              this.webM = null; // вернем переменную состояния в исходное состояние
              }              
          }

          // this.paintMicroProvider(newValue);
        } 
      
      }
    },
  },

  '$store.state.isWebPainted': {
    //immediate: true, // Вызов сразу после монтирования компонента
    handler(newValue, oldValue) {
      if (newValue != oldValue) {
        this.paintWeb(toRaw(this.mapl)); 
      }
    },
    //deep: true
  },

  '$store.state.isLinePainted': {
    //immediate: true, // Вызов сразу после монтирования компонента
    handler(newValue, oldValue) {
      if (newValue != oldValue) {
        this.paintLine(toRaw(this.mapl)); 
      }
    },
  },

  '$store.state.isVillLinesPainted': {
    //immediate: true, // Вызов сразу после монтирования компонента paintAllVillagesLine
    handler(newValue, oldValue) {
      if (newValue != oldValue) {
        this.paintAllVillagesLine(toRaw(this.mapl)); 
      }
    },
  },

  '$store.state.dialogVisible': {
    handler(newValue) {
      if (newValue) {
        // наблюдаем за 'dialogVisible' чтобы отключить зумирование карты,
        // когда открыто информационное окно
          toRaw(this.mapl).scrollWheelZoom.disable();
          toRaw(this.mapl).dragging.disable();
        } else {
          toRaw(this.mapl).scrollWheelZoom.enable();
          toRaw(this.mapl).dragging.enable();
      }
    },
  },

},

methods: {

  paintAllVillagesLine(mapl){
    if (this.$store.state.isVillLinesPainted){
      const geoJSONLayer = L.geoJSON(this.$store.state.allVillagesLine, {
        // style: {
        //     color: 'green',
        //     //weight: 3, // Adjust the weight (thickness) of the polyline as needed
        //   },
        coordsToLatLng: function (coords) {   // поменяем latlng
        //                    latitude , longitude, altitude
        //return new L.LatLng(coords[1], coords[0], coords[2]);
        return new L.LatLng(coords[0], coords[1], coords[2]);
        },
        onEachFeature: function (feature, layer) {
          const hintContent = `<h2 style='font-size: 22px;'>${feature.properties.hintContent}</h2>`;
          const balloonContentBody = feature.properties.balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
          const popupContent = hintContent + balloonContentBody //+ balloonContentFooter;
          //const providersLen = feature.properties.providers.length;
          
          let colorConnect = '';
          const providersArr = feature.properties.providers;
          let colorsPool = new Set();
          const colorsPoolArr = [];
          
          providersArr.forEach((element) => {
            if(element == '2G Kcell' || 
            element == '2G Beeline' || 
            element == '2G Tele2/Altel'){
              colorsPool.add('red')
              //colorConnect = 'red'
            }
            else if(element == '3G Kcell' || 
            element == '3G Beeline' || 
            element == '3G Tele2/Altel'){
              colorsPool.add('blue')
              //colorConnect = 'blue'
            }  
            else if(element == '4G Kcell' || 
            element == '4G Beeline' || 
            element == '4G Tele2/Altel'){
              colorsPool.add('green')
              //colorConnect = 'green'
            } 
            else colorsPool.add('black') 
          });

          for (let value of colorsPool) colorsPoolArr.push(value);
          colorsPoolArr.sort();
          // console.log(feature.properties.hintContent);
          // console.log(colorsPool);
          // console.log(colorsPoolArr);
          if (colorsPoolArr.includes('green')){colorConnect = 'green'}
          else {
            if(colorsPoolArr.includes('blue')){colorConnect = 'blue'}
            else {
              if (colorsPoolArr.includes('red')){colorConnect = 'red'}
              else {colorConnect = 'black'}
            }
          }

          //привяжем попап с информацией о деревне
          layer.bindPopup(popupContent, { 
            minWidth: 350, 
            maxHeight: 500, 
            autoPan: false, 
            keepInView: true 
          });
  
          layer.setStyle({
            
            color: colorConnect,
            //color: feature.options.strokeColor,
            
            //opacity:  feature.options.opacity, 
            //strokeWidth: 6,
            //weight: 3 //feature.options.weight,
          });
  
          // привяжем подсказку с названием деревни, перманентно
          //layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true});
        },
      })
      // .bindPopup(function (layer) {
      //   return (layer.feature.properties.hintContent);
      // })
      
      this.webV = L.layerGroup();
      toRaw(geoJSONLayer).addTo(this.webV); // Добавим GeoJSON layer в layer group
      this.webV.addTo(toRaw(mapl)); // Добавим layer group на 
    } else {
        toRaw(this.mapl).closePopup();
        this.webV.clearLayers(); // Очистим web layer 
        toRaw(mapl).removeLayer(this.webV); // Удалим layer group с карты
        this.webV = null; // вернем переменную состояния в исходное состояние
    }  

  },

  paintMicroProvider(newValue){
    const isMicro = this.$store.state.isMicroAdmin;
    const allMicro = Array.isArray(toRaw(this.$store.state.allMicroProviderGeoInfo)) ? toRaw(this.$store.state.allMicroProviderGeoInfo) : [];
    const selectedNames = Array.isArray(toRaw(newValue)) ? toRaw(newValue) : [];
    let microproviderToPaint = [];

    if (isMicro) {
      microproviderToPaint = allMicro;
    } else {
      if (selectedNames.length === 0 || selectedNames.includes('Показать всех')) {
        microproviderToPaint = allMicro;
      } else if (selectedNames.includes('Скрыть всех')) {
        microproviderToPaint = [];
      } else {
        selectedNames.forEach((name) => {
          const microsWithName = allMicro.filter((micro) => micro.first_name === name);
          microproviderToPaint.push(...microsWithName);
        });
      }
    }

    const geoJSONLayer = L.geoJSON(microproviderToPaint, {  // L.geoJSON(this.$store.state.allMicroProviderGeoInfo, {
      // style: {
      //     color: 'green',
      //     weight: 3, // Adjust the weight (thickness) of the polyline as needed
      //   },
      coordsToLatLng: function (coords) {   // поменяем latlng
      //                    latitude , longitude, altitude
      //return new L.LatLng(coords[1], coords[0], coords[2]);
      return new L.LatLng(coords[0], coords[1], coords[2]);
      },
      onEachFeature: function (feature, layer) {
        const hintContent = `<h2 style='font-size: 22px;'>${feature.properties.hintContent}</h2>`;
        const balloonContentBody = feature.properties.balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
        const popupContent = hintContent + balloonContentBody //+ balloonContentFooter;
        // const colorFromfeature = feature.options.fillColor;
        // const color = '';
        // const id = feature.id;
        // console.log(this.isMicroProvider);
        

        if (isMicro) {
            this.color = feature.options.fillColor;
            // console.log(this.color);
        } else {
            const id = feature.id; // Assuming feature.id holds the id value
        
            // Get the last digit of the id
            const lastDigit = id.toString().slice(-1);
        
            // Define a mapping of last digits to colors
            const colorMap = {
                '0': '#FF0000', // Red
                '1': '#FFA500', // Orange
                '2': '#FFFF00', // Yellow
                '3': '#008000', // Green
                '4': '#0000FF', // Blue
                '5': '#4B0082', // Indigo
                '6': '#8A2BE2', // Violet
                '7': '#800080', // Purple
                '8': '#FF69B4', // Pink
                '9': '#000000'  // Black
            };

            // Get the color based on the last digit from the mapping
            this.color = colorMap[lastDigit] || '#ffffff'; // Default to white if last digit not found in mapping
            // console.log(this.color);
          }

        // привяжем попап с информацией о деревне
        layer.bindPopup(popupContent, { 
          minWidth: 350, 
          maxHeight: 500, 
          autoPan: false, 
          keepInView: true 
        });

        layer.setStyle({
          color: this.color, //feature.options.fillColor,
          weight: 3 //feature.options.weight,
        });

        // привяжем подсказку с названием деревни, перманентно
        //layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true});
      },
    })
    // .bindPopup(function (layer) {
    //   return (layer.feature.properties.hintContent);
    // })
    
    this.webM = L.layerGroup();
    toRaw(geoJSONLayer).addTo(this.webM); // Добавим GeoJSON layer в layer group
    this.webM.addTo(toRaw(this.mapl)); // Добавим layer group на карту
    // } else {
    //     toRaw(this.mapl).closePopup(); // Закроем попап оставшийся на карте, чтобы избежать неприятностей:)
    //     this.webM.clearLayers(); // Очистим web layer 
    //     toRaw(this.mapl).removeLayer(this.webM); // Удалим layer group с карты
    //     this.webM = null; // вернем переменную состояния в исходное состояние
    // }
    
    if (isMicro) {
      let microLen = 0;
      allMicro.forEach(()=>{microLen += 1});
      (toRaw(this.mapl)).flyTo(allMicro[microLen - 1].geometry.coordinates[0][0],  13);
    }
    
  },

  // показать найденную поиском деревню среди отфильтрованных
  showVillage(value) {
    // console.log(value.properties.balloonContentBody);
    if (value != null) {
      const map = toRaw(this.mapl);
  
      map.flyTo(value.geometry.coordinates, 14, {
        duration: 2  
      });
  
      var popup = L.popup()
      .setLatLng(value.geometry.coordinates)
      .setContent(value.properties.balloonContentBody);
      // .openOn(map);
      popup.options.minWidth = 350;
      popup.options.maxHeight = 400;
      // popup.options.autoPan = true;
      // popup.options.keepInView = false;
  
      map.openPopup(popup)
      
      this.$store.commit('updateSearchQueryResult', null);
    }
  },

  paintRegions(mapl){
    this.$store.dispatch('fetchAllRegionsAsync').then(() => {
      //this.RegionsToShow = this.$store.state.allRegions; 
      const geoJSONLayer = L.geoJSON(this.$store.state.allRegions, {
        coordsToLatLng: function (coords) {   // поменяем latlng
        //                    latitude , longitude, altitude
        //return new L.LatLng(coords[1], coords[0], coords[2]);
        return new L.LatLng(coords[0], coords[1], coords[2]);
        
        },
        onEachFeature: function (feature, layer) {
        const hintContent = `<h2 style='font-size: 22px;'>${feature.properties.hintContent}</h2>`;
        // const balloonContentBody = feature.properties.description.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
        const kato = `<p style='font-size: 18px;'> КАТО: ${feature.properties.kato}</p>`;
        const popupContent = hintContent + kato //+ balloonContentBody //+ balloonContentFooter;
        
        // привяжем попап с информацией о деревне
        layer.bindPopup(popupContent, { 
          minWidth: 150, 
          maxHeight: 200, 
          autoPan: false, 
          keepInView: true 
        });

        layer.setStyle({
            color: "#00ABC2",
            opacity: 0.3,
            weight: 3 //feature.options.weight,
          });

        // привяжем подсказку с названием деревни, перманентно
        //layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true});
      },
        

      })
      // .bindPopup(function (layer) {
      //   return (layer.feature.properties.hintContent);
      // })
      
      this.webR = L.layerGroup();
      toRaw(geoJSONLayer).addTo(this.webR); // Добавим GeoJSON layer в layer group
      this.webR.addTo(toRaw(mapl)); // Добавим layer group на карту   
    
    }).catch(error => {
      console.log(error);
    }); 

  },

  shuffle(array) {
    for (let i = array.length - 1; i > 0; i--) {
      let j = Math.floor(Math.random() * (i + 1));
      let temp = array[i];
      array[i] = array[j];
      array[j] = temp;
    }
    return array;
  },

  paintWeb(mapl) {
    if (this.$store.state.isWebPainted){
      // this.$store.dispatch('fetchPaintWebAsync').then(() => {
        const initialWebGeoArray = this.$store.state.paintWebGeoInfo;
        // const array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

        // function shuffle(array) {
        //   for (let i = array.length - 1; i > 0; i--) {
        //     let j = Math.floor(Math.random() * (i + 1));
        //     let temp = array[i];
        //     array[i] = array[j];
        //     array[j] = temp;
        //   }
        //   return array;
        // }

        const result = this.shuffle(initialWebGeoArray);

        // console.log(JSON.stringify(result));

        const geoJSONLayer = toRaw(L.geoJSON(result, {  // this.$store.state.paintWebGeoInfo
          // style: {
          // color: 'green',
          // weight: 3, // Adjust the weight (thickness) of the polyline as needed
          // },
          coordsToLatLng: function (coords) {
            return new L.LatLng(coords[0], coords[1], coords[2]);
          },
          onEachFeature: async (feature, layer) => {
          const hintContent = `<h2 style='font-size: 22px;'>${feature.properties.hintContent}</h2>`;
          // let balloonContentBody = `<p style='font-size: 18px;'>${feature.properties.balloonContentBody}</p>`;
          
          // balloonContentBody = balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
          
          const balloonContentBody = feature.properties.balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
          const popupContent = hintContent + balloonContentBody //+ balloonContentFooter;
          
          // привяжем попап с информацией о деревне
          await layer.bindPopup(popupContent, { 
            minWidth: 250, 
            maxHeight: 300, 
            autoPan: false, 
            keepInView: true 
          });
  
          layer.setStyle({
            color: feature.options.fillColor,
            weight: 3 //feature.options.weight,
          });
  
          // привяжем подсказку с названием деревни, перманентно
          //layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true});
          },

        }));
  
        this.webW = toRaw(L.layerGroup());
        toRaw(geoJSONLayer).addTo(toRaw(this.webW)); // Добавим GeoJSON layer в layer group
        this.webW.addTo(toRaw(mapl)); // Добавим layer group на карту
      // }).catch(error => {
      //   console.log(error);
      // });
    } else {
        toRaw(this.mapl).closePopup();
        toRaw(mapl).removeLayer(this.webW); // Удалим layer group с карты
        this.webW = null; // вернем переменную состояния в исходное состояние
        
        // setTimeout(() => {
        //   //this.webW.clearLayers(); // Очистим web layer 
        //   toRaw(mapl).removeLayer(this.webW); // Удалим layer group с карты
        //   this.webW = null; // вернем переменную состояния в исходное состояние
        // }, 200);
        
    }
  },

  // convertStringToCoordinates(inputString) {
  //     const coordinatePairs = inputString.split(';').map(pair => pair.trim());
    
  //     const coordinates = coordinatePairs.map(pair => {
  //       const [lat, lng] = pair.split(',').map(parseFloat);
  //       return [lat, lng];
  //     });
    
  //     return coordinates;
  //   },

  paintLine(mapl){
    if(this.$store.state.isLinePainted){
      // this.$store.dispatch('fetchPaintLineAsync').then(() => {
      // const allCoords = this.$store.state.paintLineGeoInfo;
      // const allProcessedCoords = [];
      // allCoords.forEach((coord)=>{
      //   allProcessedCoords.push(this.convertStringToCoordinates(coord))
      // })
      
      const geoJSONLayer = L.geoJSON(this.$store.state.paintLineGeoInfo, {
      //   style: {
      //   color: 'blue',
      //   weight: 3, // Adjust the weight (thickness) of the polyline as needed
      // },
        coordsToLatLng: function (coords) {
          return new L.LatLng(coords[0], coords[1], coords[2]);
        },
        onEachFeature: function (feature, layer) {
          const hintContent = `<h3 style='font-size: 22px;'>${feature.properties.hintContent}</h3>`;
          const balloonContentBody = feature.properties.balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
          const popupContent = hintContent + balloonContentBody //+ balloonContentFooter;
          
          // привяжем попап с информацией о деревне
          layer.bindPopup(popupContent, { 
            minWidth: 250, 
            maxHeight: 300, 
            autoPan: true, 
            keepInView: false 
          });
    
          layer.setStyle({
            color: feature.options.strokeColor,
            weight: 3 //feature.options.weight,
          });   
          // привяжем подсказку с названием деревни, перманентно
          //layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true});
        },    
      });
  
      this.webL = L.layerGroup();
      geoJSONLayer.addTo(this.webL); // Добавим GeoJSON layer в layer group
      this.webL.addTo(toRaw(mapl)); // Добавим layer group на карту
      // }).catch(error => {
      //   console.log(error);
      // });
    } else {
        toRaw(this.mapl).closePopup();
        this.webL.clearLayers(); 
        toRaw(mapl).removeLayer(this.webL); 
        this.webL = null; 
    }
  },


  // рисование кластеров //////
  /////////////////////////////
  serializeXmlNode(xmlNode) {
        if (typeof window.XMLSerializer != "undefined") {
            return (new window.XMLSerializer()).serializeToString(xmlNode);
        } else if (typeof xmlNode.xml != "undefined") {
            return xmlNode.xml;
        }
        return "";
    },

  // создаём svg разметку для пай чарта
  bakeThePie(options) {
    // требуются data и valueFunc
    if (!options.data || !options.valueFunc) {
        return '';
    }
    const data = options.data
    const number = options.number
    const width = 100
    const height = 100
    const margin = 20

    // радиус кружка
    const radius = Math.min(width, height) / 2 - margin    
    
    // цвета сегментов по порядку
    const color = d3.scaleOrdinal()
      .domain(Object.keys(data))
      .range(["#f2cf0a", "#a2c8eb", "#64aae8", "#c41ac4", "#31de31", "#bec0c2"])
    
    // вычисляем пропорции групп деревень на пайчарте по количеству подключений на пайчарте:
    const pie = d3.pie()
      .value(function(d) {return d.value; })
    //var data_ready = pie(d3.entries(data))
    const data_ready = pie(Object.entries(data).map(([key, value]) => ({ key, value })));   //var data_ready = pie(Object.entries(data).map(([key, value]) => ({ key, value })));

    // создаем svg элемент
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('width', width);
    svg.setAttribute('height', height);


    // создаем пайчарт: каждая часть пайчарта создается при помощи функции arc.
    const vis = d3.select(svg)
      .append('g')
      .attr('transform', `translate(${width / 2},${height / 2})`)
      
      vis.selectAll('whatever')
      .data(data_ready)
      .enter()
      .append('path')
      .attr('d', d3.arc()
        .innerRadius(12)         // This is the size of the donut hole
        .outerRadius(radius)

      )
      .attr('fill', function(d){ return(color(d.data.key)) })
      .attr("stroke", "black")
      .style("stroke-width", "2px")
      .style("opacity", 0.7)

    vis.append('text')
      //.attr('class', pieLabelClass)
      .attr('text-anchor', 'middle')
      //.attr('dominant-baseline', 'central')
      /*IE doesn't seem to support dominant-baseline, but setting dy to .3em does the trick*/
      .attr('dy','.3em')
      .text(number);  

    return this.serializeXmlNode(svg);
    },

    defineClusterIcon(cluster) {
      const markers = cluster.getAllChildMarkers();
      const n = markers.length;
    
      const colorCounts = {
        "#f2cf0a": 0,   // Yellow
        "#a2c8eb": 0,   // Light Blue
        "#64aae8": 0,   // Blue
        "#c41ac4": 0,   // Violet
        "#31de31": 0,   // Green
        "#bec0c2": 0,   // Gray
      };
                       
      markers.forEach(marker => {
        //const color = marker.options.icon.options.markerColor;
        const color = marker.defaultOptions.fillColor;
        if (color in colorCounts) {
          colorCounts[color]++;
        }
      });
    
      const icon = L.divIcon({
        html: this.bakeThePie({
          data: colorCounts,  // Object.entries(colorCounts),
          valueFunc: entry => entry[1],
          number: n,
          strokeWidth: 1,
          outerRadius: 14,
          innerRadius: 8,
          pieClass: 'cluster-pie',
          pieLabel: markers.length,
          pieLabelClass: 'marker-cluster-pie-label',
          pathClassFunc: entry => 'category-' + entry[0],
        }),
        className: 'marker-cluster',
        iconSize: [30, 30],
      });
    
      return icon;
    },

  // сгенерируем слой с маркерами и кластерами деревень
  paintVillagesDinamic(value){
    // кластеризация населенных пунктов.      
    
    // опции
    const MarkerOptions = {
      radius: 15,
      //fillRule: "nonzero",
      //fillColor: "#ff7800",
      color: "#000",
      weight: 1,
      opacity: 1,
      fillOpacity: 0.8
    };

    // покрасим маркеры
    const getColorFromPreset = function(preset) {
      // Возьмем цвет для маркеров из свойства preset
      if (preset === "islands#yellowCircleDotIconWithCaption") {
        return "#f2cf0a"; // Yellow
      } else if (preset === "islands#lightBlueCircleDotIconWithCaption") {
        return "#a2c8eb"; // Light Blue
      } else if (preset === "islands#blueCircleDotIconWithCaption") {
        return "#64aae8"; // Blue
      } else if (preset === "islands#violetCircleDotIconWithCaption") {
        return "#c41ac4"; // Violet
      } else if (preset === "islands#greenCircleDotIconWithCaption") {
        return "#31de31"; // Green
      } else {
        return "#bec0c2"; // Gray
      }
    };

    // в объекте markersCluster создадим группу маркеров-кластеров
    this.markersCluster = L.markerClusterGroup({
      // опции для маркера кластера
      showCoverageOnHover: false,
      spiderfyOnMaxZoom: false,                         
      removeOutsideVisibleBounds: true,
      //animate: true,

      // передадим функцию для кастомизации метки кластера
      iconCreateFunction: this.defineClusterIcon   
    });
    
    //console.log(value);

    // выведем маркеры деревней в кластерах на карту
    const villageMarkers = L.geoJSON(value, {
      coordsToLatLng: function (coords) {   // поменяем latlng местами
        return new L.LatLng(coords[0], coords[1], coords[2]);
      },
      onEachFeature: function (feature, layer) {
        const hintContent = `<h2 style='font-size: 22px;'>${feature.properties.hintContent}</h2>`;
        const balloonContentBody = feature.properties.balloonContentBody.replace(/<p class='menuText'>/g, '').replace(/<\/p>\s*,/g, ',');
        
        const popupContent = hintContent + balloonContentBody 
        
        // привяжем попап с информацией о деревне
        layer.bindPopup(popupContent, { 
          minWidth: 350,//150, 
          maxHeight: 500, //200, 
          autoPan: true, 
          keepInView: false 
        });

        // привяжем подсказку с названием деревни, перманентно
        layer.bindTooltip(feature.properties.balloonContentHeader, {permanent: true, interactive: true,}).on('click', function() {
          // console.log("Click!");
          layer.openPopup();
        });
      
      },
      pointToLayer: function (feature, latlng) {
        if (feature.properties.cluster) {
          return null; // усли маркер находится в кластере, он не отображается на карте.
        } else {
          //return L.circleMarker(latlng, MarkerOptions);
          const preset = feature.options.preset;
          
          // Создадим маркер
          const customMarker = L.circleMarker(latlng, {
            ...MarkerOptions,
            fillColor: getColorFromPreset(preset), // создадим функцию для получения цвета из свойства preset
          });  
        return customMarker;
        }
      }
    })

    // villageMarkers.addTo(this.markersCluster);
    // (toRaw(this.mapl)).addLayer(toRaw(this.markersCluster));  
    toRaw(villageMarkers).addTo(toRaw(this.markersCluster));
    (toRaw(this.mapl)).addLayer(toRaw(this.markersCluster)); 

  },

  // создадим базовый экземпляр карты
  createMapInstance(){       
    const zoomScaleNum = 6;
    const startPoint = [49.455597, 66.766254];
    // const isMicro = this.$store.state.isMicroAdmin;
    // if (isMicro) {
    //   startPoint = 
    // }
    
    this.mapl = L.map('map', {
      smoothWheelZoom: true,  // enable smooth zoom 
      smoothSensitivity: 1,   // zoom speed. default is 1
      smoothZoom: true,
      smoothZoomDelay: 1000, // Default to 1000
      zoomAnimation: true,
      preferCanvas: true,
      renderer: L.svg(), 
      maxZoom: 18, 
      minZoom: 6}).setView(startPoint, zoomScaleNum);
      // minZoom: 7}).setView([49.742200129060954, 51.09378473437499], 7);  
    
      // создадим слой плиток
    const mapBaseLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
       })
    toRaw(this.mapl).addLayer(mapBaseLayer); // добавили базовый слой плиток на карту
    toRaw(this.mapl).doubleClickZoom.disable();
    
    // возвращаем карту
    //return mapl;       
  },
  
  initializeMap(){
  
    this.$store.dispatch('fetchBackendUserAsync').then(() => {
  
      this.isBackendUser = this.$store.state.isBackendUser;
      this.backendUserRole = this.$store.state.backendUserRole;
      this.backendUserId = this.$store.state.backendUserId;
      this.backendUserFirstName = this.$store.state.backendUserFirstName;
      this.backendUser = this.$store.state.backendUser;

      if(this.backendUserRole == 1 || this.backendUserRole == 2 || this.backendUserRole == 4){
        this.isMicroProvider = false;
      }

      if(this.isMicroProvider){
        this.$store.dispatch('fetchMicroProviderAsync');
      }

      this.DispatchVillagesRegionsHistory();
    }).catch(error => {
      console.log(error);
      this.DispatchVillagesRegionsHistory();
    }); 
  
    this.createMapInstance();

  },

  async DispatchVillagesRegionsHistory() {
    try {
      await Promise.all([
        this.$store.dispatch('fetchAllVillagesAsync'),
        // this.fetchHistory(),
        this.paintRegions(toRaw(this.mapl)),
        this.$store.dispatch('fetchVillageLinesAsync'),
        this.$store.dispatch('fetchMicroProviderAsync'),
        this.$store.dispatch('fetchPaintLineAsync'),
        this.$store.dispatch('fetchPaintWebAsync')
      ]);
    } catch (error) {
      console.error(error);
    }
  }
  
},

mounted(){
  this.initializeMap(); 
},
created(){
  //this.backendUserToken = this.$cookies.get('backend_user_token');

  this.urlParams = new URLSearchParams(window.location.search);
  //this.$store.commit('updateUrlParams', this.urlParams.get('id'));
  this.$store.commit('updateUrlParams', this.urlParams.get('token'));
  //console.log("map "+this.urlParams.has('token')); // true
  //console.log("map "+this.urlParams.get('token'));
},

</script>

<style scoped>

/* Target elements with role="tooltip" */




/* MAP */
.l__map{
  position:absolute;
  top: 75px;
  bottom: 0;
  left: 0;
  right: 0;
}

/* INFO  */
.connectionCount {
  z-index: 9000;
  position: absolute;
  width: 390px;
  height: 78px;
  right: 0px;
  bottom: 0px;
  background: #ffffff;
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  /* z-index: 1; */
}

.connectionCountText {
  z-index: 9000;
  /* font-family: "Roboto"; */
  font-family: Arial, Helvetica, sans-serif;
  font-style: normal;
  font-weight: 600;
  font-size: 14px;
  line-height: 17px;
  color: #0086d1;
}

.connectionCountGlav {
  z-index: 9000;
  margin-left: 105px;
  line-height: 35px;
}

.connectionNumber {
  z-index: 9000;
  display: flex;
  flex-direction: row;
  margin-left: 10px;
}

.connectionNumberLi {
  z-index: 9000;
  margin-left: 41.1px;
}

.connectionImg {
  z-index: 9000;
  margin-left: 15px;
  margin-top: 16px;
}

.webdesign {
  position: relative;
  z-index: 9000;
  top: 20px;
  margin-left: 85px;
  margin-top: 40px;
  /* line-height: 35px; */
  /* font-family: "Roboto"; */
  font-family: Arial, Helvetica, sans-serif;
  font-style: normal;
  font-weight: 600;
  font-size: 30px;
  /* line-height: 17px; */
  color: #0086d1;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.9s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
} 

</style>