// /*
//  * This is a sample JavaScript file used by {{ name }}
//  *
//  * You can delete this file if you want
//  */

document.addEventListener('DOMContentLoaded', function () {
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
      return;
    }
  
    const map = L.map(mapContainer).setView([48.630220356357896, 66.01711805822315], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);
  
    const coordinatesInput = document.getElementById('Coordplace-formCoordinate-input-coordinate');
  
    if (coordinatesInput.value.trim() !== '') {
      const [lat, lng] = coordinatesInput.value.split(',').map(parseFloat);
      const point = L.marker([lat, lng], { draggable: true }).addTo(map);
  
      point.on('dragend', function (e) {
        const newCoordinates = e.target.getLatLng();
        coordinatesInput.value = `${newCoordinates.lat},${newCoordinates.lng}`;
      });
    } else {
        const drawControl = new L.Control.Draw({
          draw: {
            polygon: false,
            polyline: false,
            circle: false,
            rectangle: false,
            marker: true,
            circlemarker: false,
          },
          edit: {
            featureGroup: new L.FeatureGroup(),
            remove: false,
            edit: false,
          },
        });
      
        map.addControl(drawControl);

    //     const addPointButton = L.easyButton('fa-hand-pointer-o', function () {
    //     const center = map.getCenter();
    //     const point = L.marker(center, { draggable: true }).addTo(map);
  
    //     point.on('dragend', function (e) {
    //       const newCoordinates = e.target.getLatLng();
    //       coordinatesInput.value = `${newCoordinates.lat},${newCoordinates.lng}`;
    //     });
    //   }).addTo(map);
    map.on('draw:created', function (e) {
        const layer = e.layer;
  
        if (layer instanceof L.Marker) {
            const coordinates = `${layer.getLatLng().lat},${layer.getLatLng().lng}`;
            coordinatesInput.value = coordinates;
          }
  
        map.addLayer(layer);
      });
    }
  });