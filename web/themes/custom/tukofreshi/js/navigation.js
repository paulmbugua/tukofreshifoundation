(function (Drupal) {
  Drupal.behaviors.tukoNavigation = {
    attach: function (context) {
      once('tuko-navigation', '.tf-menu-toggle', context).forEach(function (button) {
        button.addEventListener('click', function () {
          var navigation = document.getElementById(button.getAttribute('aria-controls'));
          var expanded = button.getAttribute('aria-expanded') === 'true';
          button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          navigation.classList.toggle('is-open', !expanded);
        });
      });
      once('tuko-programme-filters', '.tf-filter', context).forEach(function (button) {
        button.addEventListener('click', function () {
          var filter = button.getAttribute('data-filter');
          document.querySelectorAll('.tf-filter').forEach(function (item) {
            var active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
          document.querySelectorAll('.tf-programme-list-card').forEach(function (card) {
            card.classList.toggle('is-hidden', filter !== 'all' && card.getAttribute('data-category') !== filter);
          });
        });
      });
      once('tuko-coverage-dashboard', '[data-coverage-dashboard]', context).forEach(function (dashboard) {
        var cells = Array.prototype.slice.call(dashboard.querySelectorAll('[data-county]'));
        var search = dashboard.querySelector('[data-county-search]');
        var panel = dashboard.querySelector('[data-county-panel]');
        var mosaic = dashboard.querySelector('[data-county-mosaic]');
        var filterPanel = dashboard.querySelector('#tf-coverage-filter-panel');
        var drawerToggle = dashboard.querySelector('.tf-filter-drawer-toggle');
        var mapCanvas = dashboard.querySelector('[data-map-canvas]');
        function countySlug(name) {
          return name.toLowerCase().replace(/[’']/g, '').replace(/\s+/g, '').replace(/[^a-z0-9-]/g, '');
        }
        function renderCountyBoundaries() {
          var base = 'https://cdn.jsdelivr.net/gh/Mondieki/kenya-counties-subcounties@master/geojson/';
          var requests = cells.map(function (cell) { return fetch(base + countySlug(cell.getAttribute('data-county')) + '.json').then(function (response) { if (!response.ok) { throw new Error('County geometry unavailable'); } return response.json(); }).then(function (geometry) { return { name: cell.getAttribute('data-county'), geometry: geometry }; }); });
          Promise.all(requests).then(function (features) {
            var points = [];
            features.forEach(function (feature) { feature.geometry.geometries.forEach(function (geometry) { geometry.coordinates.forEach(function (polygon) { polygon.forEach(function (ring) { ring.forEach(function (point) { points.push(point); }); }); }); }); });
            var xs = points.map(function (point) { return point[0]; }); var ys = points.map(function (point) { return point[1]; });
            var minX = Math.min.apply(Math, xs), maxX = Math.max.apply(Math, xs), minY = Math.min.apply(Math, ys), maxY = Math.max.apply(Math, ys);
            var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg'); svg.setAttribute('class', 'tf-kenya-svg'); svg.setAttribute('viewBox', '0 0 1000 720'); svg.setAttribute('role', 'img'); svg.setAttribute('aria-label', 'Interactive map of Kenya county boundaries');
            function project(point) { return [25 + ((point[0] - minX) / (maxX - minX)) * 950, 25 + ((maxY - point[1]) / (maxY - minY)) * 670]; }
            features.forEach(function (feature) { var cell = cells.find(function (item) { return item.getAttribute('data-county') === feature.name; }); var group = document.createElementNS('http://www.w3.org/2000/svg', 'g'); group.setAttribute('class', 'tf-county-shape' + (cell.classList.contains('is-selected') ? ' is-selected' : '')); group.setAttribute('data-county', feature.name); feature.geometry.geometries.forEach(function (geometry) { geometry.coordinates.forEach(function (polygon) { polygon.forEach(function (ring) { var path = document.createElementNS('http://www.w3.org/2000/svg', 'path'); path.setAttribute('d', ring.map(function (point, index) { var xy = project(point); return (index ? 'L' : 'M') + xy[0].toFixed(2) + ' ' + xy[1].toFixed(2); }).join(' ') + ' Z'); path.setAttribute('data-status', cell.getAttribute('data-status')); group.appendChild(path); }); }); }); var label = document.createElementNS('http://www.w3.org/2000/svg', 'title'); label.textContent = feature.name; group.prepend(label); group.addEventListener('click', function () { selectCounty(cell); svg.querySelectorAll('.tf-county-shape').forEach(function (item) { item.classList.toggle('is-selected', item === group); }); }); svg.appendChild(group); });
            mapCanvas.insertBefore(svg, mosaic); mosaic.style.display = 'none'; var caption = mapCanvas.querySelector('.tf-map-caption'); if (caption) { caption.textContent = '47 county boundaries · select a county to explore coverage'; }
          }).catch(function () { /* The accessible county directory remains available if a geometry source is unavailable. */ });
        }
        async function renderRealCountyBoundaries() {
          var base = 'https://cdn.jsdelivr.net/gh/Mondieki/kenya-counties-subcounties@master/geojson/';
          var features = [];
          for (var index = 0; index < cells.length; index++) {
            try {
              var response = await fetch(base + countySlug(cells[index].getAttribute('data-county')) + '.json');
              if (response.ok) { features.push({ name: cells[index].getAttribute('data-county'), geometry: await response.json() }); }
            } catch (error) { /* Keep the directory fallback for an unavailable boundary. */ }
          }
          if (features.length !== cells.length) { return; }
          var points = [];
          features.forEach(function (feature) { feature.geometry.geometries.forEach(function (geometry) { geometry.coordinates.forEach(function (polygon) { polygon.forEach(function (ring) { ring.forEach(function (point) { points.push(point); }); }); }); }); });
          var xs = points.map(function (point) { return point[0]; }); var ys = points.map(function (point) { return point[1]; }); var minX = Math.min.apply(Math, xs), maxX = Math.max.apply(Math, xs), minY = Math.min.apply(Math, ys), maxY = Math.max.apply(Math, ys);
          var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg'); svg.setAttribute('class', 'tf-kenya-svg'); svg.setAttribute('viewBox', '0 0 1000 720'); svg.setAttribute('role', 'img'); svg.setAttribute('aria-label', 'Interactive map of Kenya county boundaries');
          function project(point) { return [25 + ((point[0] - minX) / (maxX - minX)) * 950, 25 + ((maxY - point[1]) / (maxY - minY)) * 670]; }
          features.forEach(function (feature) { var cell = cells.find(function (item) { return item.getAttribute('data-county') === feature.name; }); var group = document.createElementNS('http://www.w3.org/2000/svg', 'g'); group.setAttribute('class', 'tf-county-shape' + (cell.classList.contains('is-selected') ? ' is-selected' : '')); feature.geometry.geometries.forEach(function (geometry) { geometry.coordinates.forEach(function (polygon) { polygon.forEach(function (ring) { var path = document.createElementNS('http://www.w3.org/2000/svg', 'path'); path.setAttribute('d', ring.map(function (point, pointIndex) { var xy = project(point); return (pointIndex ? 'L' : 'M') + xy[0].toFixed(2) + ' ' + xy[1].toFixed(2); }).join(' ') + ' Z'); group.appendChild(path); }); }); }); group.addEventListener('click', function () { selectCounty(cell); svg.querySelectorAll('.tf-county-shape').forEach(function (item) { item.classList.toggle('is-selected', item === group); }); }); svg.appendChild(group); });
          mapCanvas.insertBefore(svg, mosaic); mosaic.style.display = 'none'; var caption = mapCanvas.querySelector('.tf-map-caption'); if (caption) { caption.textContent = '47 county boundaries · select a county to explore coverage'; }
        }
        async function renderSingleCountyBoundaryLayer() {
          try {
            var response = await fetch('/themes/custom/tukofreshi/assets/kenya-counties.geojson');
            if (!response.ok) { return; }
            var collection = await response.json(); var features = collection.features; var points = [];
            function rings(feature) { return feature.geometry.type === 'MultiPolygon' ? feature.geometry.coordinates.reduce(function (all, polygon) { return all.concat(polygon); }, []) : feature.geometry.coordinates; }
            features.forEach(function (feature) { rings(feature).forEach(function (ring) { ring.forEach(function (point) { points.push(point); }); }); });
            var xs = points.map(function (point) { return point[0]; }); var ys = points.map(function (point) { return point[1]; }); var minX = Math.min.apply(Math, xs), maxX = Math.max.apply(Math, xs), minY = Math.min.apply(Math, ys), maxY = Math.max.apply(Math, ys);
            var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg'); svg.setAttribute('class', 'tf-kenya-svg'); svg.setAttribute('viewBox', '0 0 1000 720'); svg.setAttribute('role', 'img'); svg.setAttribute('aria-label', 'Interactive map of Kenya county boundaries');
            function project(point) { return [25 + ((point[0] - minX) / (maxX - minX)) * 950, 25 + ((maxY - point[1]) / (maxY - minY)) * 670]; }
            features.forEach(function (feature) { var name = feature.properties.COUNTY; var cell = cells.find(function (item) { return item.getAttribute('data-county').toLowerCase().replace(/[’']/g, '') === name.toLowerCase().replace(/[’']/g, '') || item.getAttribute('data-county').toLowerCase().replace(/\s/g, '') === name.toLowerCase().replace(/\s/g, ''); }); if (!cell) { return; } var group = document.createElementNS('http://www.w3.org/2000/svg', 'g'); group.setAttribute('class', 'tf-county-shape' + (cell.classList.contains('is-selected') ? ' is-selected' : '')); group.setAttribute('data-county', cell.getAttribute('data-county')); rings(feature).forEach(function (ring) { var path = document.createElementNS('http://www.w3.org/2000/svg', 'path'); path.setAttribute('d', ring.map(function (point, pointIndex) { var xy = project(point); return (pointIndex ? 'L' : 'M') + xy[0].toFixed(2) + ' ' + xy[1].toFixed(2); }).join(' ') + ' Z'); group.appendChild(path); }); group.addEventListener('click', function () { selectCounty(cell); svg.querySelectorAll('.tf-county-shape').forEach(function (item) { item.classList.toggle('is-selected', item === group); }); }); svg.appendChild(group); });
            mapCanvas.insertBefore(svg, mosaic); mosaic.style.display = 'none'; var caption = mapCanvas.querySelector('.tf-map-caption'); if (caption) { caption.textContent = '47 county boundaries · select a county to explore coverage'; }
          } catch (error) { /* Keep the accessible county directory fallback. */ }
        }
        function renderBundledMapImage() {
          var image = document.createElement('img'); image.className = 'tf-kenya-svg tf-kenya-svg--image'; image.src = '/themes/custom/tukofreshi/assets/kenya-counties.svg'; image.alt = 'Kenya map showing all 47 county boundaries'; image.onload = function () { mapCanvas.insertBefore(image, mosaic); mosaic.style.display = 'none'; var caption = mapCanvas.querySelector('.tf-map-caption'); if (caption) { caption.textContent = '47 county boundaries · use the county directory to explore coverage'; } };
        }
        function selectCounty(cell) {
          cells.forEach(function (item) { item.classList.toggle('is-selected', item === cell); });
          var fields = { name: 'county-name', status: 'county-status', coverage: 'county-coverage', households: 'county-households', children: 'county-children', activities: 'county-activities', programmes: 'county-programmes', period: 'county-period' };
          Object.keys(fields).forEach(function (key) { var target = dashboard.querySelector('[data-' + fields[key] + ']'); if (target) { target.textContent = cell.getAttribute('data-' + key) || ''; } });
        }
        cells.forEach(function (cell) { cell.addEventListener('click', function () { selectCounty(cell); }); });
        dashboard.querySelectorAll('[data-table-county]').forEach(function (button) { button.addEventListener('click', function () { var cell = cells.find(function (item) { return item.getAttribute('data-county') === button.getAttribute('data-table-county'); }); if (cell) { selectCounty(cell); dashboard.querySelector('[data-view="map"]').click(); cell.scrollIntoView({ behavior: 'smooth', block: 'center' }); } }); });
        if (search) { search.addEventListener('input', function () { var query = search.value.toLowerCase().trim(); var visible = 0; cells.forEach(function (cell) { var matches = !query || cell.getAttribute('data-county').toLowerCase().indexOf(query) !== -1; cell.classList.toggle('is-filtered-out', !matches); var row = dashboard.querySelector('[data-county-row="' + CSS.escape(cell.getAttribute('data-county')) + '"]'); if (row) { row.classList.toggle('is-hidden', !matches); } if (matches) { visible++; } }); var count = dashboard.querySelector('[data-visible-count]'); if (count) { count.textContent = visible; } }); }
        dashboard.querySelector('.tf-reset-filters').addEventListener('click', function () { search.value = ''; dashboard.querySelectorAll('select').forEach(function (select) { select.selectedIndex = 0; }); cells.forEach(function (cell) { cell.classList.remove('is-filtered-out'); }); dashboard.querySelectorAll('[data-county-row]').forEach(function (row) { row.classList.remove('is-hidden'); }); dashboard.querySelector('[data-visible-count]').textContent = '47'; });
        dashboard.querySelectorAll('[data-view]').forEach(function (button) { button.addEventListener('click', function () { var isMap = button.getAttribute('data-view') === 'map'; dashboard.querySelectorAll('[data-view]').forEach(function (item) { item.classList.toggle('is-active', item === button); item.setAttribute('aria-pressed', item === button ? 'true' : 'false'); }); dashboard.querySelector('[data-map-view]').hidden = !isMap; dashboard.querySelector('[data-table-view]').hidden = isMap; }); });
        dashboard.querySelector('[data-table-view]').hidden = true;
        dashboard.querySelector('[data-map-zoom="in"]').addEventListener('click', function () { mosaic.style.transform = 'scale(1.12)'; });
        dashboard.querySelector('[data-map-zoom="out"]').addEventListener('click', function () { mosaic.style.transform = 'scale(1)'; });
        dashboard.querySelector('[data-map-fullscreen]').addEventListener('click', function () { var map = dashboard.querySelector('[data-map-canvas]'); if (map.requestFullscreen) { map.requestFullscreen(); } });
        if (drawerToggle) { drawerToggle.addEventListener('click', function () { var open = filterPanel.classList.toggle('is-open'); drawerToggle.setAttribute('aria-expanded', open ? 'true' : 'false'); }); }
        if (panel && cells[29]) { selectCounty(cells[29]); }
        renderBundledMapImage();
      });
      once('tuko-impact-dashboard', '.tf-impact-dashboard', context).forEach(function (dashboard) {
        var apply = dashboard.querySelector('[data-dashboard-apply]'); var reset = dashboard.querySelector('[data-dashboard-reset]');
        if (apply) { apply.addEventListener('click', function () { apply.textContent = 'Filters applied ✓'; setTimeout(function () { apply.textContent = 'Apply filters'; }, 1800); }); }
        if (reset) { reset.addEventListener('click', function () { dashboard.querySelectorAll('select').forEach(function (select) { select.selectedIndex = 0; }); if (apply) { apply.textContent = 'Filters reset ✓'; setTimeout(function () { apply.textContent = 'Apply filters'; }, 1800); } }); }
      });
      once('tuko-home-motion', '.tf-page--home', context).forEach(function (home) {
        var revealItems = home.querySelectorAll('.tf-intro-band, .tf-impact, .tf-programmes, .tf-feature, .tf-map-section, .tf-coverage, .tf-stories, .tf-news, .tf-cta, .tf-newsletter, .tf-stat, .tf-image-card, .tf-story-feature, .tf-story-small');
        revealItems.forEach(function (item, index) { item.classList.add('tf-reveal'); item.style.setProperty('--tf-reveal-delay', Math.min(index % 6, 5) * 70 + 'ms'); });
        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); } });
          }, { threshold: 0.14, rootMargin: '0px 0px -8% 0px' });
          revealItems.forEach(function (item) { observer.observe(item); });
        } else { revealItems.forEach(function (item) { item.classList.add('is-visible'); }); }
        var hero = home.querySelector('.tf-hero--home');
        if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          hero.addEventListener('pointermove', function (event) { var rect = hero.getBoundingClientRect(); hero.style.setProperty('--tf-pointer-x', ((event.clientX - rect.left) / rect.width * 100).toFixed(1) + '%'); hero.style.setProperty('--tf-pointer-y', ((event.clientY - rect.top) / rect.height * 100).toFixed(1) + '%'); });
        }
      });
    }
  };
})(Drupal);
