<?php
if (!function_exists('cmsms')) {
    exit;
}

$prefLat = (float) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LAT, '59.9139');
$prefLon = (float) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LON, '10.7522');
$prefZoom = (int) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_ZOOM, '13');
$prefHeight = (int) $this->GetPreference(MAS_OpenStreetMap::PREF_MAP_HEIGHT, '400');
$prefWidthStr = trim((string) $this->GetPreference(MAS_OpenStreetMap::PREF_MAP_WIDTH, ''));
$prefTheme = MAS_OpenStreetMap::normalizeMapTheme((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME, 'light'));
$prefShape = MAS_OpenStreetMap::normalizeMapShape((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE, 'rect'));
$prefVisitorThemeUi = $this->GetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, '1') === '1';
$showVisitorThemeUi = $prefVisitorThemeUi;
if (array_key_exists('controls', $params)) {
    $rawControls = strtolower(trim((string) $params['controls']));
    if ($rawControls === '1' || $rawControls === 'true' || $rawControls === 'on' || $rawControls === 'yes') {
        $showVisitorThemeUi = true;
    } elseif ($rawControls === '0' || $rawControls === 'false' || $rawControls === 'off' || $rawControls === 'no') {
        $showVisitorThemeUi = false;
    }
}

$lat = isset($params['lat']) ? (float) $params['lat'] : $prefLat;
$lon = isset($params['lon']) ? (float) $params['lon'] : $prefLon;
$zoom = isset($params['zoom']) ? (int) $params['zoom'] : $prefZoom;
$height = isset($params['height']) ? (int) $params['height'] : $prefHeight;
$theme = isset($params['theme']) ? MAS_OpenStreetMap::normalizeMapTheme((string) $params['theme']) : $prefTheme;
$shape = isset($params['shape']) ? MAS_OpenStreetMap::normalizeMapShape((string) $params['shape']) : $prefShape;

if ($lat < -90.0 || $lat > 90.0) {
    $lat = $prefLat;
}
if ($lon < -180.0 || $lon > 180.0) {
    $lon = $prefLon;
}
$tilePreset = MAS_OpenStreetMap::tilePresetForTheme($theme);
$tileMaxForZoom = (int) $tilePreset['maxZoom'];
if ($zoom < 1) {
    $zoom = 1;
}
if ($zoom > $tileMaxForZoom) {
    $zoom = $tileMaxForZoom;
}
if ($height < 120) {
    $height = 120;
}
if ($height > 1200) {
    $height = 1200;
}

$widthPx = null;
if (isset($params['width'])) {
    $w = (int) $params['width'];
    if ($w >= 200 && $w <= 2400) {
        $widthPx = $w;
    }
} elseif ($prefWidthStr !== '') {
    $w = (int) $prefWidthStr;
    if ($w >= 200 && $w <= 2400) {
        $widthPx = $w;
    }
}

$showMarker = !empty($params['marker']);
$markerLat = isset($params['marker_lat']) ? (float) $params['marker_lat'] : $lat;
$markerLon = isset($params['marker_lon']) ? (float) $params['marker_lon'] : $lon;
if ($markerLat < -90.0 || $markerLat > 90.0) {
    $markerLat = $lat;
}
if ($markerLon < -180.0 || $markerLon > 180.0) {
    $markerLon = $lon;
}

$markerTitle = '';
if (isset($params['marker_title'])) {
    $markerTitle = trim((string) $params['marker_title']);
    if (function_exists('mb_substr')) {
        $markerTitle = mb_substr($markerTitle, 0, 200, 'UTF-8');
    } else {
        $markerTitle = substr($markerTitle, 0, 200);
    }
}

$mapId = 'mas_osm_' . preg_replace('/[^a-zA-Z0-9_]/', '_', uniqid('', true));

$wrapClass = 'mas-osm-wrap mas-osm-shape-' . ($shape === 'circle' ? 'circle' : ($shape === 'rounded' ? 'rounded' : 'rect'));
if ($shape === 'circle') {
    $side = $height;
    if ($widthPx !== null) {
        $side = min($widthPx, $height);
    }
    if ($side < 120) {
        $side = 120;
    }
    if ($side > 1200) {
        $side = 1200;
    }
    $wrapStyle = 'width:' . $side . 'px;height:' . $side . 'px;max-width:100%;margin:0 auto;';
} elseif ($widthPx !== null) {
    $wrapStyle = 'width:' . $widthPx . 'px;max-width:100%;height:' . $height . 'px;';
} else {
    $wrapStyle = 'width:100%;max-width:100%;height:' . $height . 'px;';
}

$jsCfg = array(
    'mapId' => $mapId,
    'lat' => $lat,
    'lon' => $lon,
    'zoom' => $zoom,
    'showMarker' => $showMarker,
    'markerLat' => $markerLat,
    'markerLon' => $markerLon,
    'markerTitle' => $markerTitle,
    'tileUrl' => $tilePreset['url'],
    'tileAttribution' => $tilePreset['attribution'],
    'tileSubdomains' => (string) $tilePreset['subdomains'],
    'tileMaxZoom' => (int) $tilePreset['maxZoom'],
    'themeUi' => $showVisitorThemeUi,
    'initialTheme' => $theme,
    'labels' => array(
        'group' => $this->Lang('ui_theme_controls_label'),
        'light' => $this->Lang('theme_light'),
        'dark' => $this->Lang('theme_dark'),
    ),
);
if ($showVisitorThemeUi) {
    $jsCfg['presetLight'] = MAS_OpenStreetMap::tilePresetForTheme('light');
    $jsCfg['presetDark'] = MAS_OpenStreetMap::tilePresetForTheme('dark');
}
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

$json = json_encode($jsCfg, $jsonFlags);
if ($json === false) {
    $json = '{}';
}
// Base64 so outer page Smarty passes cannot reinterpret `{z}` in tile URLs inside the script output.
$b64 = base64_encode($json);

$smarty = cmsms()->GetSmarty();
$smarty->assign('mas_osm_map_id', $mapId);
$smarty->assign('mas_osm_wrap_class', $wrapClass);
$smarty->assign('mas_osm_wrap_style', $wrapStyle);
$smarty->assign('mas_osm_cfg_b64', $b64);

echo $this->ProcessTemplate('map.tpl');
