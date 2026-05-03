<?php
if (!function_exists('cmsms')) {
    exit;
}
if (!$this->VisibleToAdminUser()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

$smarty = cmsms()->GetSmarty();
$smarty->assign('mod', $this);
$smarty->assign('mas_osm_version', $this->GetVersion());

$showDonations = $this->ShowDonationsTab();

$activeTab = isset($params['active_tab']) ? (string) $params['active_tab'] : 'settings';
$allowedTabs = array('settings', 'help', 'about', 'changelog', 'donations');
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'settings';
}
if ($activeTab === 'donations' && !$showDonations) {
    $activeTab = 'settings';
}

$smarty->assign('show_donations_tab', $showDonations ? '1' : '0');
$smarty->assign('show_donations_tab_checked', $showDonations ? '1' : '0');
$smarty->assign('active_tab', $activeTab);

$smarty->assign('form_start', $this->CreateFormStart($id, 'save_settings', $returnid));
$smarty->assign('form_end', $this->CreateFormEnd());
$smarty->assign('settings_form_start', $this->CreateFormStart($id, 'save_settings', $returnid));
$smarty->assign('settings_form_end', $this->CreateFormEnd());
$smarty->assign('hidedonationssubmit', $this->CreateInputSubmit($id, 'hidedonationssubmit', $this->Lang('hidedonationssubmit')));
$smarty->assign('donationstext', $this->Lang('donationstext'));
$smarty->assign('sponsorstext', $this->Lang('sponsors'));
$smarty->assign('donations_sponsor_href', 'https://newstargeted.com');
$smarty->assign('donations_sponsor_logo_url', 'https://newstargeted.com/hotlink-ok/logo.png');
$smarty->assign('donations_sponsor_logo_alt', $this->Lang('donations_sponsor_logo_alt'));
$smarty->assign('donations_sponsor_link', $this->Lang('donations_sponsor_link'));

$smarty->assign('default_lat', (string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LAT, '59.9139'));
$smarty->assign('default_lon', (string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_LON, '10.7522'));
$smarty->assign('default_zoom', (string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_ZOOM, '13'));
$smarty->assign('map_height', (string) $this->GetPreference(MAS_OpenStreetMap::PREF_MAP_HEIGHT, '400'));
$smarty->assign('map_width', (string) $this->GetPreference(MAS_OpenStreetMap::PREF_MAP_WIDTH, ''));
$smarty->assign('default_theme', MAS_OpenStreetMap::normalizeMapTheme((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_THEME, 'light')));
$smarty->assign('default_shape', MAS_OpenStreetMap::normalizeMapShape((string) $this->GetPreference(MAS_OpenStreetMap::PREF_DEFAULT_SHAPE, 'rect')));
$smarty->assign('show_visitor_theme_control_checked', $this->GetPreference(MAS_OpenStreetMap::PREF_SHOW_VISITOR_THEME_UI, '1') === '1' ? '1' : '0');

$smarty->assign('mas_osm_changelog_html', $this->GetChangeLog());

$msg = isset($params['msg']) ? (string) $params['msg'] : '';
if ($msg === 'saved') {
    echo $this->ShowMessage($this->Lang('saved'));
}

echo $this->StartTabHeaders();
echo $this->SetTabHeader('settings', $this->Lang('tab_settings'), $activeTab === 'settings');
echo $this->SetTabHeader('help', $this->Lang('tab_help'), $activeTab === 'help');
echo $this->SetTabHeader('about', $this->Lang('tab_about'), $activeTab === 'about');
echo $this->SetTabHeader('changelog', $this->Lang('tab_changelog'), $activeTab === 'changelog');
if ($showDonations) {
    echo $this->SetTabHeader('donations', $this->Lang('donations_tab'), $activeTab === 'donations');
}
echo $this->EndTabHeaders();
echo $this->StartTabContent();

echo $this->StartTab('settings');
echo $this->ProcessTemplate('admin_settings.tpl');
echo $this->EndTab();

echo $this->StartTab('help');
echo $this->ProcessTemplate('admin_help.tpl');
echo $this->EndTab();

echo $this->StartTab('about');
echo $this->ProcessTemplate('admin_about.tpl');
echo $this->EndTab();

echo $this->StartTab('changelog');
echo $this->ProcessTemplate('admin_changelog.tpl');
echo $this->EndTab();

if ($showDonations) {
    echo $this->StartTab('donations');
    echo $this->ProcessTemplate('donations.tpl');
    echo $this->EndTab();
}

echo $this->EndTabContent();
