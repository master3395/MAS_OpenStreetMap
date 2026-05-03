<?php
if (!defined('CMS_VERSION')) {
    exit;
}

$this->RemovePreference(MAS_OpenStreetMap::PREF_DEFAULT_LAT);
$this->RemovePreference(MAS_OpenStreetMap::PREF_DEFAULT_LON);
$this->RemovePreference(MAS_OpenStreetMap::PREF_DEFAULT_ZOOM);
$this->RemovePreference(MAS_OpenStreetMap::PREF_MAP_HEIGHT);
$this->RemovePreference(MAS_OpenStreetMap::PREF_MAP_WIDTH);
$this->RemovePreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME);
$this->RemovePreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE);
$this->RemovePreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI);
$this->RemovePreference('hidedonationstab');

$this->RemovePermission(MAS_OpenStreetMap::PERM_MANAGE);
