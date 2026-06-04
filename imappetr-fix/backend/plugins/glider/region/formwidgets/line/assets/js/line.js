document.addEventListener('DOMContentLoaded', function () {
  const mapContainer = document.getElementById('map');

  if (!mapContainer) {
    return;
  }
  const map = L.map(mapContainer).setView([48.630220356357896, 66.01711805822315], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);

  const coordinatesInput = document.getElementById('Line-formLine-input-line');

  // Есть ли координаты в поле
  if (coordinatesInput.value.trim() !== '') {  // если координаты есть
    // const coordinates = JSON.parse(coordinatesInput.value);
    
    const coordinates = coordinatesInput.value.split(';').map(coord => {
      const [lat, lng] = coord.split(',').map(parseFloat);
      console.log(`Parsed lat: ${lat}, lng: ${lng}`);
      return [lat, lng];
    });
    const polyline = L.polyline(coordinates, { editable: true }).addTo(map);

    polyline.on('edit', function (e) {
      const newCoordinates = e.target.getLatLngs()
        .map(latlng => [latlng.lat, latlng.lng])
        .join('; ');
  
      coordinatesInput.value = newCoordinates;
    //   coordinatesInput.value = JSON.stringify(polyline.getLatLngs());
    });

  } else {
    // Add a drawing toolbar for creating polylines
    const drawControl = new L.Control.Draw({
      draw: {
        polyline: {
          allowIntersection: true,
        },
        polygon: false,
        circle: false,
        rectangle: false,
        marker: false,
        circlemarker: false,
      },
      edit: {
        featureGroup: new L.FeatureGroup(),
        remove: false,
        edit: false,
      },
    });

    map.addControl(drawControl);

    map.on('draw:created', function (e) {
      const layer = e.layer;

      if (layer instanceof L.Polyline) {
        const coordinates = layer.getLatLngs()
          .map(latlng => [latlng.lat, latlng.lng])
          .join('; ');

          coordinatesInput.value = coordinates;
          // coordinatesInput.value = JSON.stringify(polyline.getLatLngs());
      }

      map.addLayer(layer);
    });
  }
});



// document.addEventListener('DOMContentLoaded', function () {
//     const mapContainer = document.getElementById('map');
  
//     if (!mapContainer) {
//       return;
//     }
  
//     const map = L.map(mapContainer).setView([48.630220356357896, 66.01711805822315], 6);
//     L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);
  
//     const coordinatesInput = document.getElementById('Line-formLine-input-line');
  
//     // Check if coordinates are present in the input field
//     if (coordinatesInput.value.trim() !== '') {
//       const coordinates = JSON.parse(coordinatesInput.value);
  
//       const polyline = L.polyline(coordinates, { editable: true }).addTo(map);
  
//       polyline.on('edit', function (e) {
//         const newCoordinates = e.target.getLatLngs()
//           .map(latlng => [latlng.lat, latlng.lng]);
  
//         coordinatesInput.value = JSON.stringify(newCoordinates);
//       });
//     } else {
//       // Add a drawing toolbar for creating polylines
//       const drawControl = new L.Control.Draw({
//         draw: {
//           polyline: {
//             allowIntersection: true,
//           },
//           polygon: false,
//           circle: false,
//           rectangle: false,
//           marker: false,
//           circlemarker: false,
//         },
//         edit: {
//           featureGroup: new L.FeatureGroup(),
//           remove: false,
//           edit: false,
//         },
//       });
  
//       map.addControl(drawControl);
  
//       map.on('draw:created', function (e) {
//         const layer = e.layer;
  
//         if (layer instanceof L.Polyline) {
//           const coordinates = layer.getLatLngs()
//             .map(latlng => [latlng.lat, latlng.lng]);
  
//           coordinatesInput.value = JSON.stringify(coordinates);
//         }
  
//         map.addLayer(layer);
//       });
//     }
//   });
  