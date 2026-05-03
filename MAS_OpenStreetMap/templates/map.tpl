<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
<style type="text/css">
.mas-osm-wrap { position: relative; display: block; box-sizing: border-box; }
.mas-osm-wrap.mas-osm-shape-rounded { border-radius: 14px; overflow: hidden; }
.mas-osm-wrap.mas-osm-shape-circle { border-radius: 50%; overflow: hidden; }
.mas-osm-inner { position: absolute; left: 0; top: 0; right: 0; bottom: 0; }
.mas-osm-theme-bar { position: absolute; z-index: 1000; top: 10px; right: 10px; display: flex; flex-wrap: wrap; gap: 6px; pointer-events: auto; max-width: calc(100% - 20px); }
.mas-osm-theme-btn { margin: 0; padding: 6px 10px; font-size: 13px; line-height: 1.2; cursor: pointer; border-radius: 6px; border: 1px solid rgba(0, 0, 0, 0.2); background: rgba(255, 255, 255, 0.92); color: #222; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15); }
.mas-osm-theme-btn:hover { background: #fff; }
.mas-osm-theme-btn:focus { outline: 2px solid #2563eb; outline-offset: 1px; }
.mas-osm-theme-btn-active { font-weight: 600; background: #1e293b; color: #f8fafc; border-color: #334155; }
</style>
<div class="{$mas_osm_wrap_class|escape}" style="{$mas_osm_wrap_style|escape}">
<div id="{$mas_osm_map_id|escape}" class="mas-osm-inner mas-osm-map" style="z-index:0;"></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous"></script>
<script>
{literal}
(function () {
  var THEME_STORAGE_KEY = 'mas_osm_tile_theme';
  var cfg = JSON.parse(atob('{/literal}{$mas_osm_cfg_b64 nofilter}{literal}'));
  var el = document.getElementById(cfg.mapId);
  if (!el || typeof L === 'undefined') {
    return;
  }
  var map = L.map(el).setView([cfg.lat, cfg.lon], cfg.zoom);
  var base = null;
  function tileOptsFromPreset(p) {
    var o = {
      maxZoom: p.maxZoom,
      attribution: p.attribution,
      updateWhenZooming: false,
      keepBuffer: 1
    };
    if (p.subdomains && String(p.subdomains).length > 0) {
      o.subdomains = p.subdomains;
    }
    return o;
  }
  function clampZoomToLayer(layer) {
    var mz = layer && layer.options && typeof layer.options.maxZoom === 'number' ? layer.options.maxZoom : 19;
    var z = map.getZoom();
    if (z > mz) {
      map.setZoom(mz);
    }
  }
  function attachBaseLayer(layer) {
    if (base) {
      map.removeLayer(base);
    }
    base = layer;
    base.addTo(map);
    clampZoomToLayer(base);
  }
  if (cfg.themeUi && cfg.presetLight && cfg.presetDark) {
    try {
      if (window.localStorage) {
        var mem = localStorage.getItem(THEME_STORAGE_KEY);
        if (mem === 'light' || mem === 'dark') {
          cfg.initialTheme = mem;
        }
      }
    } catch (e0) {
    }
    var lightLayer = L.tileLayer(cfg.presetLight.url, tileOptsFromPreset(cfg.presetLight));
    var darkLayer = L.tileLayer(cfg.presetDark.url, tileOptsFromPreset(cfg.presetDark));
    var curTheme = cfg.initialTheme === 'dark' ? 'dark' : 'light';
    attachBaseLayer(curTheme === 'dark' ? darkLayer : lightLayer);
    try {
      if (window.localStorage) {
        localStorage.setItem(THEME_STORAGE_KEY, curTheme);
      }
    } catch (e2) {
    }
    var wrap = el.parentNode;
    if (wrap) {
      var bar = document.createElement('div');
      bar.className = 'mas-osm-theme-bar';
      bar.setAttribute('role', 'group');
      bar.setAttribute('aria-label', (cfg.labels && cfg.labels.group) ? String(cfg.labels.group) : 'Map style');
      function updatePressed() {
        var btns = bar.querySelectorAll('.mas-osm-theme-btn');
        for (var i = 0; i < btns.length; i++) {
          var b = btns[i];
          var t = b.getAttribute('data-theme');
          b.setAttribute('aria-pressed', t === curTheme ? 'true' : 'false');
          if (t === curTheme) {
            b.classList.add('mas-osm-theme-btn-active');
          } else {
            b.classList.remove('mas-osm-theme-btn-active');
          }
        }
      }
      function applyTheme(next) {
        if (next !== 'light' && next !== 'dark') {
          return;
        }
        curTheme = next;
        attachBaseLayer(next === 'dark' ? darkLayer : lightLayer);
        try {
          if (window.localStorage) {
            localStorage.setItem(THEME_STORAGE_KEY, next);
          }
        } catch (e1) {
        }
        updatePressed();
      }
      function addBtn(theme, label) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mas-osm-theme-btn';
        btn.setAttribute('data-theme', theme);
        btn.textContent = label;
        btn.addEventListener('click', function () {
          applyTheme(theme);
        });
        bar.appendChild(btn);
      }
      addBtn('light', (cfg.labels && cfg.labels.light) ? String(cfg.labels.light) : 'Light');
      addBtn('dark', (cfg.labels && cfg.labels.dark) ? String(cfg.labels.dark) : 'Dark');
      wrap.appendChild(bar);
      updatePressed();
    }
  } else {
    var opt = {
      maxZoom: cfg.tileMaxZoom,
      attribution: cfg.tileAttribution,
      updateWhenZooming: false,
      keepBuffer: 1
    };
    if (cfg.tileSubdomains && String(cfg.tileSubdomains).length > 0) {
      opt.subdomains = cfg.tileSubdomains;
    }
    base = L.tileLayer(cfg.tileUrl, opt).addTo(map);
    clampZoomToLayer(base);
  }
  setTimeout(function () { map.invalidateSize(); }, 0);
  if (cfg.showMarker) {
    var m = L.marker([cfg.markerLat, cfg.markerLon]).addTo(map);
    var t = (cfg.markerTitle !== undefined && cfg.markerTitle !== null) ? String(cfg.markerTitle) : '';
    if (t.length > 0) {
      var pop = document.createElement('div');
      pop.textContent = t;
      m.bindPopup(pop);
    }
  }
})();
{/literal}
</script>
