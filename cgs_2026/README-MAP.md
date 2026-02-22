Map UI improvements

What I changed
- Added widget toolbar and panels (layer list, legend, basemap, print)
  - resources/views/map/layouts/master.blade.php
- Moved per-view assets into Blade stacks and fixed logo references
  - resources/views/map/map1.blade.php
  - resources/views/map/map2.blade.php
- Exposed toggles and base-layer switching for the toolbar
  - public/js/map1.js
  - public/js/map2.js
- Added UI CSS for map pages
  - public/css/map1.css
  - public/css/map2.css
- Added example GeoJSON for testing
  - public/geojson/adminKw.geojson
  - public/geojson/jalankw.geojson
  - public/geojson/masjid.geojson

How to run locally
1. From project root start Laravel dev server:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

2. Open the map pages in your browser:
- Map1 (home): http://127.0.0.1:8000/
- Map2 (geoserver view): http://127.0.0.1:8000/geoserver

Notes
- Replace `public/geojson/*.geojson` with your production GeoJSON or point these to real services.
- Replace `public/favicon.ico` with your actual `GAS.png` logo and update the view if you want a larger logo.
- If you use Git, I will create a branch and commit the changes locally; push to remote if you want.

Next steps (optional)
- Commit changes to a branch and push to remote.
- Add more widgets (Attribute Table modal, Print layout template).
- Integrate real tile/WMS/Feature services (ArcGIS/GeoServer endpoints).
