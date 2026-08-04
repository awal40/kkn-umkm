/**
 * Map Picker — Leaflet.js + OpenStreetMap & Satelit Esri
 * UMKM Desa Bantarsari, Kec. Rancabungur, Kab. Bogor
 * 
 * Untuk admin: geocoding search, layer satelit, drag/klik marker untuk set lokasi UMKM.
 * Untuk publik: peta lokasi toko dengan layer switcher & tombol petunjuk arah.
 */

// Default Wilayah Desa Bantarsari, Kec. Rancabungur, Kab. Bogor
var DEFAULT_LAT = -6.5290;
var DEFAULT_LNG = 106.6970;
var DEFAULT_ZOOM = 14;

/**
 * Mendapatkan kumpulan layer dasar (Base Maps)
 */
function createBaseLayers() {
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    });
    
    var satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    });
    
    var carto = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
    });

    return {
        defaultLayer: osm,
        baseMaps: {
            "🗺️ Peta Jalan": osm,
            "🛰️ Citra Satelit": satelit,
            "⚪ Peta Terang": carto
        }
    };
}

/**
 * Inisialisasi peta interaktif (admin: pencarian, switcher layer, klik/drag pin)
 */
function initMapPicker(mapElementId, latInputId, lngInputId, coordDisplayId, initLat, initLng) {
    var latInput = document.getElementById(latInputId);
    var lngInput = document.getElementById(lngInputId);
    var coordDisplay = document.getElementById(coordDisplayId);
    
    var lat = DEFAULT_LAT;
    var lng = DEFAULT_LNG;
    var hasInitialCoords = false;

    // 1. Cek parameter initLat/initLng
    if (initLat !== undefined && initLat !== null && !isNaN(parseFloat(initLat)) &&
        initLng !== undefined && initLng !== null && !isNaN(parseFloat(initLng))) {
        lat = parseFloat(initLat);
        lng = parseFloat(initLng);
        hasInitialCoords = true;
    } 
    // 2. Cek nilai dari elemen hidden input jika ada
    else if (latInput && latInput.value && lngInput && lngInput.value) {
        var pLat = parseFloat(latInput.value);
        var pLng = parseFloat(lngInput.value);
        if (!isNaN(pLat) && !isNaN(pLng)) {
            lat = pLat;
            lng = pLng;
            hasInitialCoords = true;
        }
    }
    
    // Inisialisasi Peta
    var map = L.map(mapElementId, {
        tap: true
    }).setView([lat, lng], hasInitialCoords ? 16 : DEFAULT_ZOOM);
    
    // Layer Control (Peta Jalan, Satelit, Terang)
    var layers = createBaseLayers();
    layers.defaultLayer.addTo(map);
    L.control.layers(layers.baseMaps, null, { position: 'topright' }).addTo(map);

    var marker = null;

    // Fungsi update input & teks koordinat
    function updateCoords(latlng) {
        var formattedLat = latlng.lat.toFixed(8);
        var formattedLng = latlng.lng.toFixed(8);
        
        if (latInput) latInput.value = formattedLat;
        if (lngInput) lngInput.value = formattedLng;
        if (coordDisplay) {
            coordDisplay.textContent = formattedLat + ', ' + formattedLng;
            coordDisplay.style.color = '#2d6a4f';
            coordDisplay.style.fontWeight = 'bold';
        }
    }

    // Fungsi set atau pindahkan marker
    function setOrUpdateMarker(latlng) {
        if (!marker) {
            marker = L.marker(latlng, { draggable: true }).addTo(map);
            marker.on('dragend', function(e) {
                updateCoords(e.target.getLatLng());
            });
        } else {
            marker.setLatLng(latlng);
        }
        updateCoords(latlng);
    }

    // Jika sudah ada koordinat awal, pasang marker langsung
    if (hasInitialCoords) {
        setOrUpdateMarker(L.latLng(lat, lng));
    } else if (coordDisplay) {
        coordDisplay.textContent = 'Belum ditentukan (Klik peta atau cari alamat untuk pasang pin)';
        coordDisplay.style.color = '#e76f51';
    }

    // Klik di peta = pasang/pindahkan pin marker
    map.on('click', function(e) {
        setOrUpdateMarker(e.latlng);
    });

    // Integrated Search / Geocoder Control
    if (typeof L.Control !== 'undefined' && typeof L.Control.Geocoder !== 'undefined') {
        var geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: '🔍 Cari jalan / lokasi...',
            errorMessage: 'Lokasi tidak ditemukan'
        }).on('markgeocode', function(e) {
            var center = e.geocode.center;
            map.flyTo(center, 16);
            setOrUpdateMarker(center);
        }).addTo(map);
    }

    // Tombol "Gunakan Lokasi Saya" (Geolocation GPS)
    var locControl = L.control({ position: 'topleft' });
    locControl.onAdd = function() {
        var div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
        div.innerHTML = '<a href="#" title="Gunakan Lokasi Saya Saat Ini" style="display:flex; align-items:center; justify-content:center; font-size:16px; width:30px; height:30px; text-decoration:none; background:#fff; color:#1b4332; font-weight:bold;">🎯</a>';
        div.onclick = function(e) {
            e.preventDefault();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(pos) {
                    var uLat = pos.coords.latitude;
                    var uLng = pos.coords.longitude;
                    var userLatLng = L.latLng(uLat, uLng);
                    map.flyTo(userLatLng, 16);
                    setOrUpdateMarker(userLatLng);
                }, function() {
                    alert("Gagal mengakses lokasi GPS Anda. Pastikan izin lokasi diizinkan di browser.");
                });
            } else {
                alert("Browser Anda tidak mendukung fitur Geolocation.");
            }
        };
        return div;
    };
    locControl.addTo(map);

    // Fix render jika ditaruh dalam tab / container yang tersembunyi
    setTimeout(function() {
        map.invalidateSize();
    }, 300);

    return { map: map, getMarker: function() { return marker; } };
}

/**
 * Inisialisasi peta read-only (publik: tampilkan lokasi toko & layer switcher)
 */
function initMapReadonly(mapElementId, lat, lng, popupText) {
    if (!lat || !lng || isNaN(lat) || isNaN(lng)) return null;
    
    var targetLat = parseFloat(lat);
    var targetLng = parseFloat(lng);

    var map = L.map(mapElementId, {
        tap: true,
        scrollWheelZoom: false
    }).setView([targetLat, targetLng], 15);
    
    var layers = createBaseLayers();
    layers.defaultLayer.addTo(map);
    L.control.layers(layers.baseMaps, null, { position: 'topright' }).addTo(map);

    var marker = L.marker([targetLat, targetLng]).addTo(map);
    
    if (popupText) {
        marker.bindPopup('<b>' + popupText + '</b><br><a href="https://www.google.com/maps/dir/?api=1&destination=' + targetLat + ',' + targetLng + '" target="_blank">🗺️ Rute Google Maps ↗</a>').openPopup();
    }

    setTimeout(function() {
        map.invalidateSize();
    }, 300);
    
    return { map: map, marker: marker };
}
