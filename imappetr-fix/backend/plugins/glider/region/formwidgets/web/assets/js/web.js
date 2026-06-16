document.addEventListener('DOMContentLoaded', function () {
  const mapContainer = document.getElementById('map');
  console.log('mapContainer');
  if (!mapContainer) {
    return;
  }

  const map = L.map(mapContainer).setView([48.630220356357896, 66.01711805822315], 6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);

  const coordinatesInput = document.getElementById('Web-formWeb-input-web');
  console.log(coordinatesInput);

  if (coordinatesInput.value.trim() !== '') {
    const coordinates = coordinatesInput.value.split(';').map(coord => {
      const [lat, lng] = coord.split(',').map(parseFloat);
      console.log(`Parsed lat: ${lat}, lng: ${lng}`);
      return [lat, lng];
    });

    const polygon = L.polygon(coordinates, { editable: true }).addTo(map);

    polygon.on('edit', function (e) {
      const newCoordinates = e.target.getLatLngs()[0]
        .map(latlng => `${latlng.lat},${latlng.lng}`)
        .join('; ');

      coordinatesInput.value = newCoordinates;
    });
  } else {

    const drawControl = new L.Control.Draw({
      draw: {
        polygon: {
          allowIntersection: false,
          showArea: true,
        },
        polyline: false,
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

      if (layer instanceof L.Polygon) {
        const coordinates = layer.getLatLngs()[0]
          .map(latlng => `${latlng.lat},${latlng.lng}`)
          .join('; ');

        coordinatesInput.value = coordinates;
      }

      map.addLayer(layer);
    });
  }
});
