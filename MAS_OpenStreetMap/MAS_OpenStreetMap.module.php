<?php
/**
 * MAS_OpenStreetMap: OpenStreetMap embed for CMS Made Simple (MIT).
 *
 * @author master3395
 */
if (!defined('CMS_VERSION')) {
    exit;
}

final class MAS_OpenStreetMap extends CMSModule
{
    public const PERM_MANAGE = 'Manage MAS_OpenStreetMap';

    public const PREF_DEFAULT_LAT = 'mas_osm_default_lat';

    public const PREF_DEFAULT_LON = 'mas_osm_default_lon';

    public const PREF_DEFAULT_ZOOM = 'mas_osm_default_zoom';

    public const PREF_MAP_HEIGHT = 'mas_osm_map_height';

    public const PREF_MAP_WIDTH = 'mas_osm_map_width';

    /** Map tile style: `light` (OSM) or `dark` (Carto dark_all, separate attribution). */
    public const PREF_DEFAULT_THEME = 'mas_osm_default_theme';

    /** Map frame: `rect`, `rounded`, or `circle` (circle uses a square sized from height and optional width). */
    public const PREF_DEFAULT_SHAPE = 'mas_osm_default_shape';

    /** When true, visitors see buttons to switch between light and dark tile presets (still allowlisted in PHP). */
    public const PREF_SHOW_VISITOR_THEME_UI = 'mas_osm_show_visitor_theme_ui';

    public function GetName()
    {
        return 'MAS_OpenStreetMap';
    }

    public function GetFriendlyName()
    {
        return $this->Lang('friendlyname');
    }

    public function GetVersion()
    {
        return '1.0.8';
    }

    public function GetAuthor()
    {
        return 'master3395';
    }

    public function GetAuthorEmail()
    {
        return 'info@newstargeted.com';
    }

    public function GetAdminDescription()
    {
        return $this->Lang('moddescription');
    }

    public function GetHelp()
    {
        $smarty = cms_utils::get_smarty();
        if (!$smarty) {
            return '';
        }
        $tplPath = cms_join_path($this->GetModulePath(), 'templates', 'help.tpl');
        if (!is_file($tplPath)) {
            return '';
        }
        $tpl = $smarty->CreateTemplate($this->GetTemplateResource('help.tpl'));
        $tpl->assign('mod', $this);
        $smarty->assign('mod', $this);

        return (string) $tpl->fetch();
    }

    public function GetAbout()
    {
        $smarty = cms_utils::get_smarty();
        if (!$smarty) {
            return '';
        }
        $tplPath = cms_join_path($this->GetModulePath(), 'templates', 'about.tpl');
        if (!is_file($tplPath)) {
            return '';
        }
        $tpl = $smarty->CreateTemplate($this->GetTemplateResource('about.tpl'));
        $tpl->assign('mod', $this);
        $smarty->assign('mod', $this);

        $html = (string) $tpl->fetch();
        $changelogHtml = $this->GetChangeLog();
        if ($changelogHtml !== '') {
            $html .= '<div class="pageoverflow mas-osm-about-changelog" style="margin-top:16px;">'
                . '<h3>' . cms_htmlentities($this->Lang('about_heading_changelog')) . '</h3>'
                . $changelogHtml
                . '</div>';
        }

        return $html;
    }

    public function GetChangeLog()
    {
        $baseDir = realpath($this->GetModulePath());
        $file = realpath($this->GetModulePath() . DIRECTORY_SEPARATOR . 'CHANGELOG.md');
        if (!$baseDir || !$file || !is_file($file) || !is_readable($file)) {
            return '';
        }
        if (strpos($file, $baseDir) !== 0 || basename($file) !== 'CHANGELOG.md') {
            return '';
        }
        $markdown = @file_get_contents($file);
        if ($markdown === false || $markdown === '') {
            return '';
        }

        return '<div class="mas_osm_changelog_html">' . $this->changelogMarkdownToHtml((string) $markdown) . '</div>';
    }

    /**
     * Minimal Markdown to HTML for CHANGELOG.md (headings and list items).
     */
    private function changelogMarkdownToHtml(string $markdown): string
    {
        $lines = preg_split('/\r\n|\r|\n/', $markdown);
        if (!is_array($lines)) {
            return '';
        }
        $out = array();
        $inList = false;
        foreach ($lines as $line) {
            if ($line === '') {
                if ($inList) {
                    $out[] = '</ul>';
                    $inList = false;
                }
                continue;
            }
            if (preg_match('/^###\s+(.+)$/', $line, $m)) {
                if ($inList) {
                    $out[] = '</ul>';
                    $inList = false;
                }
                $out[] = '<h3>' . cms_htmlentities($m[1]) . '</h3>';
                continue;
            }
            if (preg_match('/^##\s+(.+)$/', $line, $m)) {
                if ($inList) {
                    $out[] = '</ul>';
                    $inList = false;
                }
                $out[] = '<h2>' . cms_htmlentities($m[1]) . '</h2>';
                continue;
            }
            if (preg_match('/^#\s+(.+)$/', $line, $m)) {
                if ($inList) {
                    $out[] = '</ul>';
                    $inList = false;
                }
                $out[] = '<h2>' . cms_htmlentities($m[1]) . '</h2>';
                continue;
            }
            if (preg_match('/^[-*]\s+(.+)$/', $line, $m)) {
                if (!$inList) {
                    $out[] = '<ul>';
                    $inList = true;
                }
                $out[] = '<li>' . cms_htmlentities($m[1]) . '</li>';
                continue;
            }
            if ($inList) {
                $out[] = '</ul>';
                $inList = false;
            }
            $out[] = '<p>' . cms_htmlentities($line) . '</p>';
        }
        if ($inList) {
            $out[] = '</ul>';
        }

        return implode("\n", $out);
    }

    /**
     * @return 'light'|'dark'
     */
    public static function normalizeMapTheme(string $value): string
    {
        $v = strtolower(trim($value));

        return ($v === 'dark') ? 'dark' : 'light';
    }

    /**
     * @return 'rect'|'rounded'|'circle'
     */
    public static function normalizeMapShape(string $value): string
    {
        $v = strtolower(trim($value));
        if ($v === 'rounded' || $v === 'round') {
            return 'rounded';
        }
        if ($v === 'circle' || $v === 'circular') {
            return 'circle';
        }

        return 'rect';
    }

    /**
     * Allowlisted tile layers only (no user-controlled tile URLs).
     *
     * @return array{url:string,attribution:string,subdomains:string,maxZoom:int}
     */
    public static function tilePresetForTheme(string $theme): array
    {
        if ($theme === 'dark') {
            return array(
                'url' => 'https://basemaps.cartocdn.com/dark_all/{z}/{x}/{y}.png',
                'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a> &copy; <a href="https://carto.com/attributions" rel="noopener noreferrer">CARTO</a>',
                'subdomains' => '',
                'maxZoom' => 20,
            );
        }

        return array(
            'url' => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>',
            'subdomains' => '',
            'maxZoom' => 19,
        );
    }

    public function IsPluginModule()
    {
        return true;
    }

    public function HasAdmin()
    {
        return true;
    }

    public function GetAdminSection()
    {
        return 'extensions';
    }

    public function VisibleToAdminUser()
    {
        return $this->CheckPermission(self::PERM_MANAGE)
            || $this->CheckPermission('Modify Site Preferences');
    }

    public function GetDependencies()
    {
        return [];
    }

    public function MinimumCMSVersion()
    {
        return '2.2.10';
    }

    public function GetMinimumPHPVersion()
    {
        return '7.4.0';
    }

    public function InstallPostMessage()
    {
        return $this->Lang('postinstall');
    }

    public function UninstallPostMessage()
    {
        return $this->Lang('postuninstall');
    }

    public function UninstallPreMessage()
    {
        return $this->Lang('really_uninstall');
    }

    public function LazyLoadAdmin()
    {
        return false;
    }

    public function LazyLoadFrontend()
    {
        return false;
    }

    public function InitializeFrontend()
    {
        $this->RegisterModulePlugin(true, false);
        $this->RestrictUnknownParams();
        $this->SetParameterType('action', CLEAN_STRING);
        $this->SetParameterType('lat', CLEAN_FLOAT);
        $this->SetParameterType('lon', CLEAN_FLOAT);
        $this->SetParameterType('zoom', CLEAN_INT);
        $this->SetParameterType('height', CLEAN_INT);
        $this->SetParameterType('width', CLEAN_INT);
        $this->SetParameterType('marker', CLEAN_INT);
        $this->SetParameterType('marker_lat', CLEAN_FLOAT);
        $this->SetParameterType('marker_lon', CLEAN_FLOAT);
        $this->SetParameterType('marker_title', CLEAN_STRING);
        $this->SetParameterType('theme', CLEAN_STRING);
        $this->SetParameterType('shape', CLEAN_STRING);
        $this->SetParameterType('controls', CLEAN_INT);
    }

    public function InitializeAdmin()
    {
        $this->CreateParameter('action', 'default', $this->Lang('help_param_action'));
    }

    public function ShowDonationsTab()
    {
        return ($this->GetPreference('hidedonationstab', '') !== $this->GetVersion());
    }
}
