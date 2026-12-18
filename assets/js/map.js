// Pusat peta fokus di Kabupaten Sumba Timur
var map = L.map('map').setView([-9.75, 120.25], 10);

// 1. Basemap
var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri'
});

// 2. Layer GeoServer WMS
var wmsBatas = L.Geoserver.wms("http://localhost:8080/geoserver/sumba_timur/wms", {
    layers: "sumba_timur:batas_kecamatan",
    transparent: true,
    format: "image/png",
    opacity: 0.65,
    zIndex: 400
}).addTo(map);

var wmsJalan = L.Geoserver.wms("http://localhost:8080/geoserver/sumba_timur/wms", {
    layers: "sumba_timur:jalan",
    transparent: true,
    format: "image/png",
    zIndex: 500
}).addTo(map);

// 3. Layer Marker Cluster & Pencarian dari MySQL
var markersCluster = L.markerClusterGroup();
var searchLayer = L.layerGroup();

fetch('api/get_wisata.php')
    .then(response => response.json())
    .then(data => {
        var geojsonLayer = L.geoJSON(data, {
            onEachFeature: function (feature, layer) {
                var p = feature.properties;
                var harga = p.harga_tiket > 0 ? 'Rp ' + p.harga_tiket.toLocaleString('id-ID') : 'Gratis';

                // Popup (muncul saat marker DIKLIK)
                var popupContent = `
                    <div style="width: 220px;">
                        <img src="assets/img/${p.gambar}" class="popup-img" onerror="this.src='https://via.placeholder.com/220x130?text=Sumba+Timur'">
                        <span class="badge badge-kategori mb-1">${p.kategori}</span>
                        <h6 class="fw-bold mb-1">${p.nama_wisata}</h6>
                        <p class="small text-muted mb-1">📍 Kec. ${p.kecamatan}</p>
                        <p class="small mb-1">${p.deskripsi}</p>
                        <p class="small fw-semibold mb-0">Tiket: ${harga}</p>
                    </div>
                `;
                layer.bindPopup(popupContent);

                // Tooltip (muncul saat kursor DIARAHKAN / hover ke marker)
                layer.bindTooltip(
                    `<strong>${p.nama_wisata}</strong><br><small>${p.kategori} • Kec. ${p.kecamatan}</small>`,
                    {
                        direction: 'top',
                        offset: [0, -25]
                    }
                );
            }
        });

        markersCluster.addLayer(geojsonLayer);
        searchLayer.addLayer(geojsonLayer);
        map.addLayer(markersCluster);

        // Plugin Leaflet Search
        var searchControl = new L.Control.Search({
            layer: searchLayer,
            propertyName: 'nama_wisata',
            marker: false,
            moveToLocation: function(latlng, title, map) {
                map.setView(latlng, 13);
            }
        });
        map.addControl(searchControl);
    })
    .catch(err => console.error('Gagal memuat data wisata:', err));

// 4. Layer Control
var baseMaps = {
    "OpenStreetMap": osm,
    "Esri Satellite": esriSat
};

var overlayMaps = {
    "Destinasi Wisata (MySQL)": markersCluster,
    "Batas Kecamatan (WMS)": wmsBatas,
    "Jaringan Jalan (WMS)": wmsJalan
};

L.control.layers(baseMaps, overlayMaps, { collapsed: false }).addTo(map);