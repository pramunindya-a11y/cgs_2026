<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGS_2026</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-search/3.0.9/leaflet-search.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-panel-layers@1.3.0/dist/leaflet-panel-layers.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    @stack('css')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        /* Ensure container won't collapse and map element fills viewport */
        .container-fluid.p-0 {
            min-height: 100vh;
        }
        /* Default map container height if view uses #map */
        #map {
            height: 100vh;
            width: 100%;
        }
        /* Widget toolbar (kanan vertikal) */
        #widget-toolbar {
            position: absolute;
            right: 20px;
            top: 80px;
            z-index: 1100;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .widget-btn {
            width: 44px; height: 44px;
            border-radius: 6px;
            background: white;
            border: 1px solid #ddd;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            cursor: pointer;
            color: #444;
        }
        .widget-btn:hover { background:#f4f6f8; color:#007bff }

        /* Panels (legend / basemap) */
        .widget-panel {
            position: absolute;
            right: 80px;
            top: 80px;
            z-index: 1110;
            width: 320px;
            max-height: 70vh;
            overflow: auto;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            display: none;
            padding: 12px;
        }
        .widget-panel h4 { margin:0 0 8px 0; font-size:14px }
        .legend-item { display:flex; gap:8px; align-items:center; margin-bottom:8px }
        .legend-swatch { width:28px; height:16px; border-radius:3px; border:1px solid #ccc }
        .close-btn {
            position: absolute;
            right: 8px; top: 8px;
            background: transparent; border: none; font-size:18px; cursor: pointer; color: #666;
        }
        @media (max-width: 768px) {
            .widget-panel { width: 90vw; right: 5vw; left: 5vw; }
            #widget-toolbar { right: 10px; top: 70px }
            #search-wrapper { left: 20px; top: 70px; width: calc(100% - 160px); }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        @yield('content')
    </div>

    <!-- Widget toolbar (global) -->
    <div id="widget-toolbar" aria-hidden="true">
        <div class="widget-btn" title="Layer List" onclick="togglePanelLayers()"><i class="fa-solid fa-layer-group"></i></div>
        <div class="widget-btn" title="Legend" onclick="toggleLegend()"><i class="fa-solid fa-list"></i></div>
        <div class="widget-btn" title="Basemap" onclick="toggleBasemapGallery()"><i class="fa-solid fa-earth-americas"></i></div>
        <div class="widget-btn" title="Print" onclick="window.print()"><i class="fa-solid fa-print"></i></div>
    </div>

    <div id="legend-panel" class="widget-panel" aria-hidden="true">
        <button class="close-btn" onclick="document.getElementById('legend-panel').style.display='none'">×</button>
        <h4>Legend</h4>
        <div id="legend-content">
            <!-- Legend items will be inserted here -->
        </div>
    </div>

    <div id="basemap-panel" class="widget-panel" aria-hidden="true">
        <button class="close-btn" onclick="document.getElementById('basemap-panel').style.display='none'">×</button>
        <h4>Basemap Gallery</h4>
        <div id="basemap-content"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-search/3.0.9/leaflet-search.min.js"></script>
     <script src="https://unpkg.com/leaflet-panel-layers@1.3.0/dist/leaflet-panel-layers.min.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>
    @stack('js')

</body>
</html>
