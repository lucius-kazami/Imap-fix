// /*
//  * This is a sample JavaScript file used by {{ name }}
//  *
//  * You can delete this file if you want
//  */
// ymaps.ready(init);

// function init() {
//     myMap = new ymaps.Map("map", {
//         center: [48.630220356357896, 66.01711805822315],
//         zoom: 6,
//         controls: ['zoomControl', 'typeSelector']

//     });

//     if (document.getElementById('Coordspm-formCoordinates-input-coordinates').value!='') {
//         //console.log(document.getElementById('Coordinates-formCoordinates-input-coordinates').value);

//         var coord = document.getElementById('Coordspm-formCoordinates-input-coordinates').value;
//         if (coord.indexOf(";") == -1) {
//             var arr_coord = coord.split(',');
//             myGeoObject = new ymaps.GeoObject({
//                 // Описание геометрии.
//                 geometry: {
//                     type: "Point",
//                     coordinates: arr_coord
//                 },
//                 // Свойства.
//                 // properties: {
//                 //     // Контент метки.
//                 //     iconContent: '',
//                 //     hintContent: 'Ну давай уже тащи'
//                 // }
//             }, {
//                 // Опции.
//                 // Иконка метки будет растягиваться под размер ее содержимого.
//                 preset: 'islands#blackStretchyIcon',
//                 // Метку можно перемещать.
//                 draggable: true
//             });
//             myGeoObject.events.add('geometrychange', function (e) {
//                 document.getElementById('Coordspm-formCoordinates-input-coordinates').value = myGeoObject.geometry._coordinates;
//                 //console.log(myGeoObject.geometry._coordinates);

//             });
//             myMap.geoObjects.add(myGeoObject);

//             // var myPolygon = new ymaps.GeoObject({

//         }
//     else
//     {

//         var arr_coord = coord.split(';', coord.split(';').length-1);
//         var fin_arr = [arr_coord.map(function (coord_in) {
//             return coord_in.split(',');
//         })];
//         console.log(fin_arr);
//         var myPolygon = new ymaps.GeoObject({
//             geometry: {
//                 type: "Polygon",
//                 coordinates: fin_arr


//             }
//         });

//         myMap.geoObjects.add(myPolygon);
//         myPolygon.editor.startEditing();
//     }
// }
//     else {

//         var myButton =
//             new ymaps.control.Button({
//                 data: {
//                     content: '<b>Точка</b>',
//                 },
//                 options: {
//                     // Зададим опции для кнопки.
//                     selectOnClick: false,


//                 }
//             });
//         var myButton2 =
//             new ymaps.control.Button({
//                 data: {
//                     content: '<b>Область</b>',
//                 },
//                 options: {
//                     // Зададим опции для кнопки.
//                     selectOnClick: false,


//                 }
//             });


//         myButton.events
//             .add(
//                 'press',
//                 function () {
//                     myButton.state._data.enabled = false;
//                     myButton2.state._data.enabled = false;
//                     myGeoObject = new ymaps.GeoObject({
//                         // Описание геометрии.
//                         geometry: {
//                             type: "Point",
//                             coordinates: myMap.getCenter()
//                         },
//                         // Свойства.
//                         // properties: {
//                         //     // Контент метки.
//                         //     iconContent: '',
//                         //     hintContent: 'Ну давай уже тащи'
//                         // }
//                     }, {
//                         // Опции.
//                         // Иконка метки будет растягиваться под размер ее содержимого.
//                         preset: 'islands#blackStretchyIcon',
//                         // Метку можно перемещать.
//                         draggable: true
//                     });
//                     document.getElementById('Coordspm-formCoordinates-input-coordinates').value=myGeoObject.geometry._coordinates;
//                     myGeoObject.events.add('geometrychange', function (e) {
//                         document.getElementById('Coordspm-formCoordinates-input-coordinates').value=myGeoObject.geometry._coordinates;

//                         //console.log(myGeoObject.geometry._coordinates);

//                     });

//                     myMap.geoObjects.add(myGeoObject);
//                 }

//             )

//         myButton2.events
//             .add(
//                 'press',
//                 function () {
//                     myButton2.state._data.enabled = false;
//                     myButton.state._data.enabled = false;
//                     var myPolygon = new ymaps.Polygon([], {}, {
//                         // Курсор в режиме добавления новых вершин.
//                         editorDrawingCursor: "crosshair",
//                         // Максимально допустимое количество вершин.

//                         // Цвет заливки.
//                         //fillColor: '#00FF00',
//                         // Цвет обводки.
//                         strokeColor: '#0000FF',
//                         // Ширина обводки.
//                         strokeWidth: 3
//                     });
//                     // Добавляем многоугольник на карту.
//                     myMap.geoObjects.add(myPolygon);

//                     // В режиме добавления новых вершин меняем цвет обводки многоугольника.
//                     var stateMonitor = new ymaps.Monitor(myPolygon.editor.state);
//                     stateMonitor.add("drawing", function (newValue) {
//                         myPolygon.options.set("strokeColor", newValue ? '#FF0000' : '#0000FF');
//                     });

//                     // Включаем режим редактирования с возможностью добавления новых вершин.
//                     myPolygon.editor.startDrawing();
//                     myPolygon.events.add('geometrychange', function (e) {

//                         //console.log(myPolygon.geometry._coordPath._coordinates[0]);
//                         document.getElementById('Coordspm-formCoordinates-input-coordinates').value = '';
//                         myPolygon.geometry._coordPath._coordinates[0].forEach(function (entry) {
//                             document.getElementById('Coordspm-formCoordinates-input-coordinates').value = document.getElementById('Coordspm-formCoordinates-input-coordinates').value + entry + '; ';

//                         });
//                         //$('#coordinates').val();
//                         //console.log(e.originalEvent.target.geometry._coordPath._coordinates[0]);
//                     });
//                 }
//             )


//         myMap.controls.add(myButton, {
//             float: "left"
//         });
//         myMap.controls.add(myButton2);
//     }

// }
