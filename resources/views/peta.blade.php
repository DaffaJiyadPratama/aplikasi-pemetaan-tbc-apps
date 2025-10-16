<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pemetaan Kasus TB Palembang</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: sans-serif;
    }

    .container {
        display: flex;
        flex-wrap: wrap;
        height: 100vh;
        overflow: hidden;
    }

    #map {
        flex-grow: 1;
        height: 100%;
    }

    .sidebar {
        width: 400px;
        background: #f5f5f5;
        border-left: 1px solid #ccc;
        overflow-y: auto;
        max-height: 100vh;
        z-index: 1000;
    }

    .container.sidebar-hidden .sidebar {
        display: none;
    }

    .container.sidebar-hidden #map {
        flex: 1 1 100% !important;
    }

    .sidebar-header {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 100;
        padding: 16px;
        border-bottom: 1px solid #ccc;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1e88e5;
        border-left: 4px solid #1e88e5;
        padding-left: 10px;
        margin-bottom: 4px;
    }

    .sidebar-header p {
        font-size: 12px;
        color: #666;
        font-style: italic;
        margin-bottom: 12px;
    }

    .sidebar-header label {
        font-weight: 600;
        margin-top: 10px;
        display: block;
        font-size: 12px;
    }

    .sidebar-header select {
        width: 100%;
        padding: 4px 6px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .chart-container {
        padding: 10px 20px;
        overflow-x: auto;
        max-height: 300px;
    }
    .chart-container canvas {
    display: block;
    margin: 0 auto; /* ✅ center canvas */
}

    .toggle-btn {
        position: absolute;
            top: 10px;
    right: 10px;
        background: #1e88e5;
        color: white;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        z-index: 1001;
        font-size: 12px;
    }
    .search-wrapper {
    position: absolute;
    top: 15px; /* agak turun agar tidak menabrak toggle */
    left: 50px;
    z-index: 999; /* DI BAWAH toggle */
    background: white;
    padding: 3px 6px;
    border-radius: 10px;
    box-shadow: 0 0 4px rgba(0,0,0,0.2);
}

#searchInput {
    font-size: 11px;
    width: 100px;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.autocomplete-container {
    position: absolute;
    z-index: 1002;
    width: 100px;
    max-height: 100px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ccc;
    border-top: none;
    font-size: 11px;
    display: none;
    top: 55px; /* Posisi tetap */
    left: 55px; /* Ikuti posisi kotak input */
    z-index: 998;
}

    .legend {
        line-height: 1.5;
        font-size: 13px;
        color: #333;
        background: white;
        padding: 10px 14px;
        border-radius: 6px;
        box-shadow: 0 0 6px rgba(0, 0, 0, 0.15);
    }

    .legend-title {
        font-weight: 700;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .legend i {
        display: inline-block;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: middle;
    }


.autocomplete-item {
    padding: 6px 10px;
    cursor: pointer;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.autocomplete-item:hover {
    background-color: #f0f0f0;
}

/* Responsive: Tablet dan HP */
@media (max-width: 768px) {
    /* Ukuran autocomplete dan search input disesuaikan */
    #searchInput {
        width: 150px;
        font-size: 13px;
    }

    .autocomplete-container {
        width: 150px;
        left: 55px;
        top: 60px;
        font-size: 13px;
        max-height: 140px;
    }

    /* Sidebar jadi scrollable agar chart terlihat */
    .sidebar {
        height: 100vh;
        overflow-y: scroll;
        padding-bottom: 100px;
    }

    .chart-container {
        max-height: none;
        padding-bottom: 30px;
    }

    .chart-container canvas {
        width: 100% !important;
        max-width: 100%;
        height: auto !important;
    }
}

/* Responsive Extra Small (≤ 480px) */
@media (max-width: 480px) {
    .sidebar {
        width: 50vw;
        height: 100vh;
        position: absolute;
        right: 0;
        top: 0;
        z-index: 1000;
        overflow-y: auto;
        background: #f5f5f5;
        padding: 6px;
    }

    .sidebar-header h2 {
        font-size: 12px;
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .sidebar-header p,
    .sidebar-header label,
    .sidebar-header select,
    .sidebar-header button {
        font-size: 10px;
    }

    .toggle-btn {
    top: 5px;
    right: 10px;
    font-size: 7px;
    padding: 3px 5px;
    z-index: 1001;
}

    /* Kotak pencarian diperkecil dan diposisikan ulang */
    #searchInput {
    font-size: 11px;
    width: 100px;
    padding: 4px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

    .autocomplete-container {
    width: 100px;
    font-size: 11px;
    max-height: 100px;
    left: 18px; /* sejajar dengan pencarian */
    top: 110px;
    z-index: 998;
}

    /* Bungkus pencarian agar bisa diatur posisinya */
    .search-wrapper {
    position: absolute;
    top: 80px; /* agak turun agar tidak menabrak toggle */
    left: 12px;
    z-index: 999; /* DI BAWAH toggle */
    background: white;
    padding: 3px 6px;
    border-radius: 6px;
    box-shadow: 0 0 4px rgba(0,0,0,0.2);
}

/* Chart container */
    .chart-container {
        padding: 6px 0;
        margin-bottom: 8px;
    }

    .chart-container canvas {
        width: 100% !important;
        height: auto !important;
        max-height: 160px !important; /* ✅ Batasi tinggi agar cukup terlihat */
    }

    /* Alternatif untuk bar chart agar proporsional */
    #chartKasus {
        max-height: 160px !important;
    }

    /* Alternatif untuk pie chart agar tidak terlalu kecil */
    #chartUsia,
    #chartKelamin {
        max-width: 160px !important;
        height: auto !important;
        margin: 0 auto; /* ✅ Tengahin pie chart */
    }

    /* Legend TBC */
     .legend {
        font-size: 9px;
        padding: 6px 8px;
    }

    .legend-title {
        font-size: 10px;
    }

    .legend i {
        width: 9px;
        height: 9px;
        margin-right: 4px;
    }
}






</style>

</head>

<body>

    <!-- Pencarian -->
<div class="search-wrapper">
  <input type="text" id="searchInput" placeholder="Cari Lokasi" oninput="showSuggestions()" />
</div>
<div id="autocompleteList" class="autocomplete-container"></div>



    <div class="container" id="mainContainer">
        <script>
                    function toggleSidebar() {
    const container = document.getElementById('mainContainer');
    container.classList.toggle('sidebar-hidden');
    setTimeout(() => map.invalidateSize(), 400);
}
        </script>
        <div id="map"></div>
        <div id="sidebar" class="sidebar">
            <div class="sidebar-header">
                <h2>PEMETAAN KASUS TBC<br>TAHUN 2024</h2>
                <p>Kota Palembang - Berbasis Metode KDE</p>
                <button onclick="currentKelurahanFilter=null; applyFilterAndRender()" style="margin-bottom:0px; background:#f44336; color:white; border:none; padding:4px 8px; border-radius:6px; cursor:pointer;">
                    🔄 Reset Kelurahan
                </button>
                <button onclick="downloadExcel()" style="margin-top: 10px; background: #4caf50; color:white; border:none; padding:4px 8px; border-radius:6px; cursor:pointer;">
                    📄 Cetak ke Excel
                </button>

                <label for="bulanFilter">Filter Bulan:</label>
                <select id="bulanFilter">
                    <option value="">Tahun 2024</option>
                    @foreach(range(1,12) as $b)
                    <option value="{{ $b - 1 }}">{{ DateTime::createFromFormat('!m', $b)->format('F') }}</option>
                    @endforeach
                </select>
                <label for="usiaFilter">Filter Usia:</label>
                <select id="usiaFilter">
                    <option value="">Semua</option>
                    <option value="0-14">0 - 14 tahun</option>
                    <option value="15-24">15 - 24 tahun</option>
                    <option value="25-44">25 - 44 tahun</option>
                    <option value="45-64">45 - 64 tahun</option>
                    <option value="65+">65 tahun ke atas</option>
                </select>
                <label for="kelaminFilter">Filter Jenis Kelamin:</label>
                <select id="kelaminFilter">
                    <option value="">Semua</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="chart-container"><canvas id="chartKasus"></canvas></div>
            <div class="chart-container"><canvas id="chartUsia"></canvas></div>
            <div class="chart-container"><canvas id="chartKelamin"></canvas></div>
        </div>
    </div>

    <button class="toggle-btn" onclick="toggleSidebar()">☰ Statistik</button>

    <script>
        const rawData = {!!json_encode($datatb) !!};

        let currentKelurahanFilter = null;
        let kelurahanPolygons = [];
        let lastSearchType = null;

        const map = L.map('map', {
            maxZoom: 19,
            minZoom: 13,
            maxBounds: [
                [-2.8435040564396417, 104.5833635128323],
                [-3.133338947678297, 104.89657671531438]
            ],
            maxBoundsViscosity: 1.0
        }).setView([-2.9532661, 104.752639], 13);

        L.tileLayer('http://{s}.google.com/vt?lyrs=m&x={x}&y={y}&z={z}', {
            minZoom: 13,
            maxZoom: 19,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        }).addTo(map);


        let heatLayer, chartBar, chartPieUsia, chartPieKelamin;

        function consistentJitterFromString(str, offset = 0) {
            let hash = 0;
            for (let i = 0; i < str.length; i++) {
                hash = str.charCodeAt(i) + ((hash << 5) - hash);
            }
            const x = Math.sin(hash + offset) * 10000;
            return (x - Math.floor(x)) / 500 - 0.001;
        }

        function getWeekNumber(d) {
            const date = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
            const dayNum = date.getUTCDay() || 7;
            date.setUTCDate(date.getUTCDate() + 4 - dayNum);
            const yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
            return Math.ceil((((date - yearStart) / 86400000) + 1) / 7);
        }

        function applyFilterAndRender() {
            const bulan = document.getElementById('bulanFilter').value;
            const usia = document.getElementById('usiaFilter').value;
            const kelamin = document.getElementById('kelaminFilter').value;

            const filteredData = rawData.filter(item => {
                    const date = new Date(item.Tgl_Diagnosis);
                    const month = date.getMonth();
                    const umur = parseInt(item.umur || 0);
                    const usiaCocok =
                        usia === "" ||
                        (usia === "0-14" && umur <= 14) ||
                        (usia === "15-24" && umur >= 15 && umur <= 24) ||
                        (usia === "25-44" && umur >= 25 && umur <= 44) ||
                        (usia === "45-64" && umur >= 45 && umur <= 64) ||
                        (usia === "65+" && umur >= 65);
                    return (
                        (bulan === "" || month == bulan) &&
                        (kelamin === "" || item.Jenis_Kelamin === kelamin) &&
                        usiaCocok &&
                        (currentKelurahanFilter === null || item.kelurahan === currentKelurahanFilter)
                    );
                })
                .slice()
                .sort((a, b) => new Date(a.Tgl_Diagnosis) - new Date(b.Tgl_Diagnosis));

            fetch('/js/DataKoordinat.json?ts=' + Date.now())
                .then(res => res.json())
                .then(coordData => {
                    const coordsForKDE = filteredData.map(item => {
                        const kec = item.kecamatan;
                        const kel = item.kelurahan;
                        const id = item.ID_Unik || `${item.kecamatan}-${item.kelurahan}-${item.Tgl_Diagnosis}-${index}`;
                        if (!coordData[kec] || !coordData[kec][kel]) return null;

                        const lat = parseFloat(coordData[kec][kel].Latitude);
                        const lng = parseFloat(coordData[kec][kel].Longitude);
                        if (isNaN(lat) || isNaN(lng)) return null;

                        console.log(id, consistentJitterFromString(id, 0), consistentJitterFromString(id, 1000));

                        return [
                            lat + consistentJitterFromString(id, 0),
                            lng + consistentJitterFromString(id, 1000)
                        ];
                    }).filter(Boolean);



                    if (heatLayer) heatLayer.remove();

// Hitung nilai KDE maksimum dari data yang terfilter
const maxKDE = Math.max(...filteredData.map(item => parseFloat(item.KDE) || 0)) || 0.001;

const heatPoints = coordsForKDE.map((coord, i) => {
const rawKDE = parseFloat(filteredData[i].KDE) || 0;
const intensity = Math.min(1.0, Math.max(0.2, rawKDE / maxKDE));
    return [...coord, intensity];
});

heatLayer = L.heatLayer(heatPoints, {
    radius: 50,
    blur: 45,
    maxZoom: 19,
    max: 1.0  // karena semua nilai sudah dalam skala 0–1

}).addTo(map);



                    window.filteredDataForExport = filteredData.map((item, i) => {
                        const kec = item.kecamatan;
                        const kel = item.kelurahan;
                        const koord = coordData[kec]?.[kel];
                        const kde = [
                            parseFloat(item.Jittered_Latitude),
                            parseFloat(item.Jittered_Longitude),
                            parseFloat(item.KDE)
                        ];
                        return {
                            No: i + 1,
                            ID_Unik: item.ID_Unik || '',
                            Umur: item.umur,
                            Jenis_Kelamin: item.Jenis_Kelamin,
                            Kecamatan: item.kecamatan,
                            Kelurahan: item.kelurahan,
                            Tgl_Diagnosis: item.Tgl_Diagnosis,
                            Latitude: parseFloat(item.Latitude || ''),
                            Longitude: parseFloat(item.Longitude || ''),
                            Jittered_Latitude: parseFloat(item.Jittered_Latitude || ''),
                            Jittered_Longitude: parseFloat(item.Jittered_Longitude || ''),
                            KDE: parseFloat(item.KDE || 0).toFixed(3)
                        };
                    });


                    // Update charts
                    const usiaGroups = {
                        '0-14': 0,
                        '15-24': 0,
                        '25-44': 0,
                        '45-64': 0,
                        '65+': 0
                    };
                    const genderCount = {
                        'Laki-laki': 0,
                        'Perempuan': 0
                    };
                    let barLabels = bulan === "" ? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] : ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'];
                    let barData = Array(barLabels.length).fill(0);

                    filteredData.forEach(item => {
                        const date = new Date(item.Tgl_Diagnosis);
                        const umur = parseInt(item.umur || 0);
                        const idx = bulan === "" ? date.getMonth() : Math.min(4, Math.max(0, getWeekNumber(date) - getWeekNumber(new Date(date.getFullYear(), date.getMonth(), 1))));
                        barData[idx]++;
                        if (umur <= 14) usiaGroups['0-14']++;
                        else if (umur <= 24) usiaGroups['15-24']++;
                        else if (umur <= 44) usiaGroups['25-44']++;
                        else if (umur <= 64) usiaGroups['45-64']++;
                        else usiaGroups['65+']++;
                        if (item.Jenis_Kelamin in genderCount) genderCount[item.Jenis_Kelamin]++;
                    });
                    const usiaValues = Object.values(usiaGroups);
                    const isUsiaKosong = usiaValues.every(val => val === 0);
                    const kelaminValues = Object.values(genderCount);
                    const isKelaminKosong = kelaminValues.every(val => val === 0);
                    const chartCanvas = document.getElementById('chartKasus');
chartCanvas.height = 240;


                    if (chartBar) chartBar.destroy();
                    if (chartPieUsia) chartPieUsia.destroy();
                    if (chartPieKelamin) chartPieKelamin.destroy();

                    chartBar = new Chart(chartCanvas, {
    type: 'bar',
    data: {
        labels: barLabels,
        datasets: [{
            label: 'Jumlah Kasus',
            data: barData,
            backgroundColor: 'rgba(255, 99, 132, 0.6)'
        }]
    },
    options: {
        maintainAspectRatio: false, // ✅ biar tinggi bisa disesuaikan manual
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                ticks: {
                    font: {
                        size: 10
                    }
                }
            },
            x: {
                ticks: {
                    font: {
                        size: 10
                    }
                }
            }
        }
    }
});

                    chartPieUsia = new Chart(document.getElementById('chartUsia'), {
                        type: 'pie',
                        data: {
                            labels: Object.keys(usiaGroups),
                            datasets: [{
                                data: isUsiaKosong ? [1] : usiaValues,
                                backgroundColor: isUsiaKosong ? ['rgba(200, 200, 200, 0.2)'] : ['#ff6384', '#36a2eb', '#ffce56', '#8bc34a', '#9c27b0']
                            }]
                        },
                        options: {
                            plugins: {
                                legend: {
                                    display: true,
                labels: {
                    font: {
                        size: 5 // ✅ kecilkan ukuran font legend
                    }
                }
                                }
                            }
                        }
                    });

                    chartPieKelamin = new Chart(document.getElementById('chartKelamin'), {
                        type: 'pie',
                        data: {
                            labels: isKelaminKosong ? ["Tidak ada data"] : Object.keys(genderCount),
                            datasets: [{
                                data: isKelaminKosong ? [1] : kelaminValues,
                                backgroundColor: isKelaminKosong ? ['rgba(200, 200, 200, 0.2)'] : ['#42a5f5', '#f06292']
                            }]
                        },
                        options: {
                            plugins: {
                                legend: {
                                    display: true,
                labels: {
                    font: {
                        size: 6 // ✅ kecilkan ukuran font legend
                    }
                }
                                }
                            }
                        }
                    });

                    // Update popup kelurahan
                    kelurahanPolygons.forEach(layer => {
                        const nama = layer.kelurahanName;
                        const count = filteredData.filter(item => item.kelurahan === nama).length;
                        layer.bindPopup(`<b>${nama}</b><br>Jumlah Kasus: ${count}`);
                    });

                })
                .catch(err => {
                    console.error("GAGAL MENGAMBIL KDE:", err);
                });


        };

        let labelKecLayer = L.layerGroup().addTo(map);
        let labelKelLayer = L.layerGroup();

        function showLabelFromDataKoordinat() {
            fetch('/js/DataKoordinat.json')
                .then(res => res.json())
                .then(data => {
                    labelKecLayer.clearLayers();
                    labelKelLayer.clearLayers();

                    for (const [kecamatan, kelurahanList] of Object.entries(data)) {
                        // Label Kecamatan: rata-rata posisi kelurahannya
                        let totalLat = 0,
                            totalLng = 0,
                            count = 0;
                        for (const kel in kelurahanList) {
                            const {
                                Latitude,
                                Longitude
                            } = kelurahanList[kel];
                            const lat = parseFloat(Latitude);
                            const lng = parseFloat(Longitude);
                            if (!isNaN(lat) && !isNaN(lng)) {
                                totalLat += lat;
                                totalLng += lng;
                                count++;

                                // Label Kelurahan
                                const kelLabel = L.marker([lat, lng], {
                                    icon: L.divIcon({
                                        className: 'kel-label',
                                        html: `<b>${kel}</b>`,
                                        iconSize: [150, 18]
                                    })
                                });
                                labelKelLayer.addLayer(kelLabel);
                            }
                        }

                        if (count > 0) {
                            const avgLat = totalLat / count;
                            const avgLng = totalLng / count;

                            // Label Kecamatan
                            const kecLabel = L.marker([avgLat, avgLng], {
                                icon: L.divIcon({
                                    className: 'kec-label',
                                    html: `<b>${kecamatan}</b>`,
                                    iconSize: [150, 20]
                                })
                            });
                            labelKecLayer.addLayer(kecLabel);
                        }
                    }
                });
        }


        map.on('zoomend', () => {
            const zoom = map.getZoom();
            if (zoom >= 14) {
                map.removeLayer(labelKecLayer);
                if (!map.hasLayer(labelKelLayer)) map.addLayer(labelKelLayer);
            } else {
                map.removeLayer(labelKelLayer);
                if (!map.hasLayer(labelKecLayer)) map.addLayer(labelKecLayer);
            }
        });



        document.getElementById('bulanFilter').addEventListener('change', applyFilterAndRender);
        document.getElementById('usiaFilter').addEventListener('change', applyFilterAndRender);
        document.getElementById('kelaminFilter').addEventListener('change', applyFilterAndRender);
        window.addEventListener('load', () => {
            applyFilterAndRender();
            showLabelFromDataKoordinat();
        });


        // Polygon & label
        fetch('/js/KelurahanPalembang.json').then(res => res.json()).then(data => {
            L.geoJSON(data, {
                style: {
                    color: 'blue',
                    weight: 1,
                    fillOpacity: 0.05
                },
                onEachFeature: (feature, layer) => {
                    const props = feature.properties;
                    const kelurahan = props["Nama Kelurahan"] || Object.keys(props)[0];
                    layer.kelurahanName = kelurahan;
                    kelurahanPolygons.push(layer);

                    layer.on('click', () => {
                        currentKelurahanFilter = (currentKelurahanFilter === kelurahan) ? null : kelurahan;
                        applyFilterAndRender(); // popup akan otomatis diperbarui di sini
                    });

                }
            }).addTo(map);
        });

        // Legend
        const legend = L.control({
            position: 'bottomleft'
        });
        legend.onAdd = () => {
            const div = L.DomUtil.create('div', 'legend');
            div.innerHTML = `<div class="legend-title">Daerah Berisiko TBC</div>
    <div><i style="background:red"></i> Sangat Tinggi</div>
    <div><i style="background:orange"></i> Tinggi</div>
    <div><i style="background:yellow"></i> Sedang</div>
    <div><i style="background:green"></i> Rendah</div>
    <div><i style="background:blue"></i> Sangat Rendah</div>`;
            return div;
        };
        legend.addTo(map);

        // Pencarian
        function showSuggestions() {
            const input = document.getElementById('searchInput');
            const keyword = input.value.toLowerCase();
            const list = document.getElementById('autocompleteList');
            list.innerHTML = "";
            if (!keyword) return list.style.display = 'none';
            fetch('/js/DataKoordinat.json').then(res => res.json()).then(data => {
                const suggestions = [];
                Object.entries(data).forEach(([kec, kelData]) => {
                if (kec.toLowerCase().includes(keyword)) {
                    suggestions.push({ label: kec, type: "kecamatan" });
                }

                Object.keys(kelData).forEach(kel => {
                    if (kel.toLowerCase().includes(keyword)) {
                        suggestions.push({ label: kel, type: "kelurahan" });
                    }
                });
            });
                if (suggestions.length === 0) return list.style.display = 'none';
                suggestions.slice(0, 10).forEach(s => {
                    const item = document.createElement('div');
                    item.className = "autocomplete-item";
                    item.textContent = s.label;
                    item.onclick = () => {
                        lastSearchType = s.type;
                    input.value = s.label;
                    list.innerHTML = "";
                    list.style.display = "none";
                    searchLocation();
                    };
                    list.appendChild(item);
                });
                list.style.display = 'block';
            });
        }
        document.addEventListener("click", e => {
            if (!document.getElementById("searchInput").contains(e.target)) {
                document.getElementById("autocompleteList").style.display = "none";
            }
        });

        function searchLocation() {
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            fetch('/js/DataKoordinat.json').then(res => res.json()).then(coordData => {
                let found = null;
                let zoomLevel = 15;

                if (lastSearchType === "kecamatan") {
                    // Cari kecamatan
                    Object.entries(coordData).some(([kec, kelData]) => {
                        if (kec.toLowerCase() === query) {
                            const coords = Object.values(kelData).filter(d => d.Latitude && d.Longitude);
                            if (coords.length) {
                                found = coords.reduce((a, b) => ({
                                    lat: a.lat + parseFloat(b.Latitude),
                                    lng: a.lng + parseFloat(b.Longitude)
                                }), {
                                    lat: 0,
                                    lng: 0
                                });
                                found.lat /= coords.length;
                                found.lng /= coords.length;
                                zoomLevel = 12;
                            }
                            return true;
                        }
                        return false;
                    });
                } else if (lastSearchType === "kelurahan") {
                    // Cari kelurahan
                    Object.entries(coordData).some(([kec, kelData]) => {
                        return Object.entries(kelData).some(([kel, d]) => {
                            if (kel.toLowerCase() === query) {
                                found = {
                                    lat: parseFloat(d.Latitude),
                                    lng: parseFloat(d.Longitude)
                                };
                                zoomLevel = 15;
                                return true;
                            }
                            return false;
                        });
                    });
                }

                if (found) {
                    map.setView([found.lat, found.lng], zoomLevel);
                } else {
                    alert("Lokasi tidak ditemukan.");
                }
            });
        }
    </script>

    <script>
        function downloadExcel() {
            const dataToSend = window.filteredDataForExport || [];
            fetch("/export-kde-excel", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                    body: JSON.stringify({
                        data: dataToSend
                    })
                })
                .then(response => response.blob())
                .then(blob => {
                    const link = document.createElement("a");
                    link.href = window.URL.createObjectURL(blob);
                    link.download = "KDE_Filtered_Data.xlsx";
                    link.click();
                });
        }

    </script>



</body>

</html>
