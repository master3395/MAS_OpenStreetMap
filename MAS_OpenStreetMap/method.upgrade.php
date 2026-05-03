<?php
if (!defined('CMS_VERSION')) {
    exit;
}

$old = isset($oldversion) ? (string) $oldversion : '';
$newVersion = $this->GetVersion();
if ($old !== '' && function_exists('audit')) {
    audit('', 'MAS_OpenStreetMap', 'Upgraded from ' . $old . ' to ' . $newVersion);
}

if ((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME, '') === '') {
    $this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME, 'light');
}
if ((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE, '') === '') {
    $this->SetPreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE, 'rect');
}
if ((string) $this->GetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, '') === '') {
    $this->SetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, '1');
}
