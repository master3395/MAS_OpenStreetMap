<div class="clear"></div>

<div class="information" style="margin-top: 20px; padding: 15px; background: #e8f4f8; border-left: 4px solid #2196F3;">
  <p style="margin: 0;"><strong>{$mod->Lang('help_banner_title')|escape:'html'}</strong> {$mod->Lang('help_banner_body')|escape:'html'} <a href="https://newstargeted.com/" target="_blank" rel="noopener noreferrer">newstargeted.com</a></p>
</div>

{* Do not nest div#page_tabs: cms_initTabs() binds every div under the module #page_tabs and hides #help_c when inner tab divs are clicked. *}
<style type="text/css">
#mas_osm_help_subtabs {
  overflow: hidden;
  margin-top: 20px;
}
#mas_osm_help_subtabs a.mas-osm-help-tab {
  color: #585858;
  border-radius: 4px 4px 0 0;
  text-shadow: -1px 1px 0 #fff;
  background: #ddd;
  font-weight: bold;
  text-align: center;
  float: left;
  cursor: pointer;
  white-space: nowrap;
  padding: 11px;
  margin-top: 1px;
  margin-right: 1px;
  text-decoration: none;
  display: block;
  box-sizing: border-box;
}
#mas_osm_help_subtabs a.mas-osm-help-tab:hover,
#mas_osm_help_subtabs a.mas-osm-help-tab:focus {
  color: #147fdb;
}
#mas_osm_help_subtabs a.mas-osm-help-tab.active {
  color: #fff;
  text-shadow: -1px -1px 0 #054882;
  background: #147fdb;
}
#mas_osm_help_subcontent {
  background: #fff;
  border-radius: 0 0 4px 4px;
  padding: 20px 10px;
  border: 1px solid #ddd;
  border-top: 3px solid #147fdb;
  clear: both;
}
</style>

<nav id="mas_osm_help_subtabs" aria-label="Help sections">
  <a href="#" role="tab" class="mas-osm-help-tab active" id="mas_osm_help_tab_general">{$mod->Lang('help_tab_label_general')|escape:'html'}</a>
  <a href="#" role="tab" class="mas-osm-help-tab" id="mas_osm_help_tab_using">{$mod->Lang('help_tab_label_using')|escape:'html'}</a>
  <a href="#" role="tab" class="mas-osm-help-tab" id="mas_osm_help_tab_osm_legal">{$mod->Lang('help_tab_label_osm')|escape:'html'}</a>
  <a href="#" role="tab" class="mas-osm-help-tab" id="mas_osm_help_tab_reference">{$mod->Lang('help_tab_label_reference')|escape:'html'}</a>
</nav>

<div class="clearb"></div>
<div id="mas_osm_help_subcontent">

  <section id="mas_osm_help_panel_general" class="mas-osm-help-panel" role="tabpanel">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_general_tab.tpl'}
  </section>
  <section id="mas_osm_help_panel_using" class="mas-osm-help-panel" style="display:none;" role="tabpanel">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_using_tab.tpl'}
  </section>
  <section id="mas_osm_help_panel_osm_legal" class="mas-osm-help-panel" style="display:none;" role="tabpanel">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_osm_tab.tpl'}
  </section>
  <section id="mas_osm_help_panel_reference" class="mas-osm-help-panel" style="display:none;" role="tabpanel">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_reference_tab.tpl'}
  </section>

  <div class="clearb"></div>
</div>

<script type="text/javascript">
(function () {
  if (typeof jQuery === 'undefined') {
    return;
  }
  jQuery(function ($) {
    var $tabs = $('#mas_osm_help_subtabs a.mas-osm-help-tab');
    var $panels = $('#mas_osm_help_subcontent section.mas-osm-help-panel');
    if (!$tabs.length || !$panels.length) {
      return;
    }
    function activate($tab) {
      var suffix = $tab.attr('id').replace(/^mas_osm_help_tab_/, '');
      $tabs.removeClass('active');
      $tab.addClass('active');
      $panels.hide();
      $('#mas_osm_help_panel_' + suffix).show();
    }
    $tabs.on('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      activate($(this));
      return false;
    });
    var $first = $tabs.filter('.active').first();
    if ($first.length) {
      activate($first);
    } else {
      activate($tabs.first());
    }
  });
})();
</script>
