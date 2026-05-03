<?php
if (!function_exists('cmsms')) {
    exit;
}
if (!$this->VisibleToAdminUser()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

$activeTab = isset($params['active_tab']) ? (string) $params['active_tab'] : 'settings';
$allowedTabs = array('settings', 'help', 'about', 'changelog', 'donations');
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'settings';
}

if (!empty($params['hidedonationssubmit'])) {
    $showDonationsTab = !empty($params['show_donations_tab']);
    $this->SetPreference('hidedonationstab', $showDonationsTab ? '' : $this->GetVersion());
    $this->Redirect($id, 'defaultadmin', $returnid, array('msg' => 'saved', 'active_tab' => 'settings'));
    return;
}

$latRaw = isset($params['default_lat']) ? trim((string) $params['default_lat']) : '';
$lonRaw = isset($params['default_lon']) ? trim((string) $params['default_lon']) : '';
$zoomRaw = isset($params['default_zoom']) ? trim((string) $params['default_zoom']) : '';
$heightRaw = isset($params['map_height']) ? trim((string) $params['map_height']) : '';
$widthRaw = isset($params['map_width']) ? trim((string) $params['map_width']) : '';

$lat = filter_var($latRaw, FILTER_VALIDATE_FLOAT);
$lon = filter_var($lonRaw, FILTER_VALIDATE_FLOAT);
$zoom = filter_var($zoomRaw, FILTER_VALIDATE_INT);
$height = filter_var($heightRaw, FILTER_VALIDATE_INT);
$width = $widthRaw === '' ? null : filter_var($widthRaw, FILTER_VALIDATE_INT);

if ($lat === false || $lat < -90.0 || $lat > 90.0) {
    $lat = 59.9139;
}
if ($lon === false || $lon < -180.0 || $lon > 180.0) {
    $lon = 10.7522;
}
if ($zoom === false) {
    $zoom = 13;
}
if ($zoom < 1) {
    $zoom = 1;
}
if ($zoom > 20) {
    $zoom = 20;
}
if ($height === false) {
    $height = 400;
}
if ($height < 120) {
    $height = 120;
}
if ($height > 1200) {
    $height = 1200;
}

$widthStr = '';
if ($width !== null) {
    if ($width < 200) {
        $width = 200;
    }
    if ($width > 2400) {
        $width = 2400;
    }
    $widthStr = (string) $width;
}

$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LAT, (string) $lat);
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LON, (string) $lon);
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_ZOOM, (string) $zoom);
$this->SetPreference(MAS_OpenStreetMap::PREF_MAP_HEIGHT, (string) $height);
$this->SetPreference(MAS_OpenStreetMap::PREF_MAP_WIDTH, $widthStr);

$this->SetPreference(
    MAS_OpenStreetMap::PREF_DEFAULT_THEME,
    MAS_OpenStreetMap::normalizeMapTheme(isset($params['default_theme']) ? (string) $params['default_theme'] : 'light')
);
$this->SetPreference(
    MAS_OpenStreetMap::PREF_DEFAULT_SHAPE,
    MAS_OpenStreetMap::normalizeMapShape(isset($params['default_shape']) ? (string) $params['default_shape'] : 'rect')
);

$visitorThemeUi = !empty($params['show_visitor_theme_control']);
$this->SetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, $visitorThemeUi ? '1' : '0');

$showDonations = !empty($params['show_donations_tab_settings']);
$this->SetPreference('hidedonationstab', $showDonations ? '' : $this->GetVersion());

if (function_exists('audit')) {
    audit(0, 'MAS_OpenStreetMap', 'Settings saved');
}

$this->Redirect($id, 'defaultadmin', $returnid, array('msg' => 'saved', 'active_tab' => $activeTab));
