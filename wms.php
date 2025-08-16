<!-- Placeholder content for wms.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Display Map Layers</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    /* Style for the legend */
    #legend {
      padding: 10px;
      background: white;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
      border-radius: 5px;
      margin: 10px;
    }
  </style>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
  <!-- Create a div to hold the map -->
  <div id="map" style="height: 500px;"></div>

  <!-- Create checkboxes to toggle layers -->
  <div>
    <label>
      <input type="checkbox" id="toggleFarmland"> Show Farmland
    </label>
  </div>
  <div>
    <label>
      <input type="checkbox" id="toggleLandDegradation"> Show Land Degradation
    </label>
  </div>
  <div>
    <label>
      <input type="checkbox" id="toggleEvapotranspiration"> Show Evapotranspiration
    </label>
    <div style="margin-left: 20px;">
      <label>
        <input type="checkbox" id="toggleEvapotranspirationCauvery"> Cauvery Basin
      </label>
    </div>
  </div>
  <div>
    <label>
      <input type="checkbox" id="toggleCropWaterProductivity"> Show Crop Water Productivity
    </label>
    <div style="margin-left: 20px;">
      <label>
        <input type="checkbox" id="toggleCropWaterProductivityCauvery"> Cauvery Basin
      </label>
    </div>
  </div>
  <div>
    <label>
      <input type="checkbox" id="toggleBasemap" checked> Show Basemap
    </label>
  </div>

  <!-- Create a legend container -->
  <div id="legend"></div>

  <script>
    var map = L.map('map').setView([12.971598, 79.158325], 8);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var farmlandLayer;
    var landDegradationLayer;
    var evapotranspirationLayer;
    var cropWaterProductivityLayer;
    var basemapLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    function addFarmlandLayer() {
      fetch('http://localhost/customization/MAP4/export.geojson')
        .then(response => response.json())
        .then(data => {
          farmlandLayer = L.geoJSON(data, {
            onEachFeature: function (feature, layer) {
              if (feature.properties && feature.properties.name) {
                layer.bindPopup(feature.properties.name);
              }
            }
          }).addTo(map);
        })
        .catch(error => console.error('Error loading or parsing Farmland GeoJSON:', error));
    }

    function addLandDegradationLayer() {
      var ldLayer = L.tileLayer.wms('https://bhuvan-vec2.nrsc.gov.in/bhuvan/wms', {
        layers: 'ld:TN_LD50K_1516',
        format: 'image/png',
        transparent: true,
        attribution: '© Bhuvan NRSC'
      });

      landDegradationLayer = L.layerGroup([ldLayer]).addTo(map);
      
      // Add legend for the Land Degradation layer
      var legend = document.getElementById('legend');
      legend.innerHTML = '<img src="legend.png" alt="Legend for Land Degradation">';
    }

    function addEvapotranspirationLayer(basin) {
      evapotranspirationLayer = L.tileLayer.wms('https://io.apps.fao.org/geoserver/wms/WATER/IND_TN_AET_S/v2', {
        layers: 'AET:YEAR:YEAR',
        format: 'image/png',
        transparent: true,
        attribution: '© FAO'
      });

      // You might need to adjust the bounds for your specific case
      if (basin === 'Cauvery') {
        evapotranspirationLayer.addTo(map);
      }
    }

    function addCropWaterProductivityLayer(basin) {
      cropWaterProductivityLayer = L.tileLayer.wms('https://io.apps.fao.org/geoserver/wms/WATER/IND_TN_CWP_S/v2', {
        layers: 'CWP:YEAR:YEAR',
        format: 'image/png',
        transparent: true,
        attribution: '© FAO'
      });

      // You might need to adjust the bounds for your specific case
      if (basin === 'Cauvery') {
        cropWaterProductivityLayer.addTo(map);
      }
    }

    function toggleLayers() {
      if (document.getElementById('toggleFarmland').checked) {
        addFarmlandLayer();
      } else {
        if (farmlandLayer && map.hasLayer(farmlandLayer)) {
          map.removeLayer(farmlandLayer);
        }
      }

      if (document.getElementById('toggleLandDegradation').checked) {
        addLandDegradationLayer();
      } else {
        if (landDegradationLayer && map.hasLayer(landDegradationLayer)) {
          map.removeLayer(landDegradationLayer);
        }
      }

      if (document.getElementById('toggleEvapotranspiration').checked) {
        addEvapotranspirationLayer('Cauvery');
      } else {
        if (evapotranspirationLayer && map.hasLayer(evapotranspirationLayer)) {
          map.removeLayer(evapotranspirationLayer);
        }
      }

      if (document.getElementById('toggleCropWaterProductivity').checked) {
        addCropWaterProductivityLayer('Cauvery');
      } else {
        if (cropWaterProductivityLayer && map.hasLayer(cropWaterProductivityLayer)) {
          map.removeLayer(cropWaterProductivityLayer);
        }
      }
    }

    // Attach change event listeners to the checkboxes
    document.getElementById('toggleFarmland').addEventListener('change', toggleLayers);
    document.getElementById('toggleLandDegradation').addEventListener('change', toggleLayers);
    document.getElementById('toggleEvapotranspiration').addEventListener('change', toggleLayers);
    document.getElementById('toggleCropWaterProductivity').addEventListener('change', toggleLayers);
  </script>
</body>
</html>
