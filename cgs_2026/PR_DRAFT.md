Title: feat(map): Add interactive Map UI (toolbar, legend, basemap, sample data)

Summary:
This branch adds a lightweight Leaflet-based WebGIS UI for local testing, including a right-hand toolbar (layer list, legend, basemap gallery, print), sample GeoJSON data, and UI styling. Assets for each view were moved to Blade stacks and toggles were exposed to the master layout.

Files changed (high level):
- resources/views/map/layouts/master.blade.php
- resources/views/map/map1.blade.php
- resources/views/map/map2.blade.php
- public/js/map1.js
- public/js/map2.js
- public/css/map1.css
- public/css/map2.css
- public/geojson/* (sample geojson files)
- README-MAP.md (documentation)
- README.md (short summary appended)

Testing steps:
1. Run `php artisan serve --host=127.0.0.1 --port=8000`.
2. Visit http://127.0.0.1:8000/ and http://127.0.0.1:8000/geoserver.
3. Verify that the map loads, sample layers appear, toolbar buttons open panels (Legend, Basemap, Layer List), and coordinates update on mousemove.

Notes & next steps:
- Replace sample GeoJSON with production data or connect to WMS/Feature services.
- Replace `public/favicon.ico` with real project logo if desired.
- Consider adding Attribute Table modal and Print templates.

Ready to push this branch and create a PR when you say `push` (provide remote URL if none configured).