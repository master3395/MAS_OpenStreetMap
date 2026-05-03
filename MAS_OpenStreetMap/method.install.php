<?php
if (!defined('CMS_VERSION')) {
    exit;
}

$this->CreatePermission(MAS_OpenStreetMap::PERM_MANAGE, 'Configure MAS_OpenStreetMap map defaults and admin tabs');

$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LAT, '59.9139');
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LON, '10.7522');
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_ZOOM, '13');
$this->SetPreference(MAS_OpenStreetMap::PREF_MAP_HEIGHT, '400');
$this->SetPreference(MAS_OpenStreetMap::PREF_MAP_WIDTH, '');
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME, 'light');
$this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE, 'rect');
$this->SetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, '1');
$this->SetPreference('hidedonationstab', '');
