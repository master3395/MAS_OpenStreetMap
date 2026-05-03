<div class="clear"></div>

<div class="information" style="margin-top: 20px; padding: 15px; background: #e8f4f8; border-left: 4px solid #2196F3;">
  <p style="margin: 0;"><strong>{$mod->Lang('help_banner_title')|escape:'html'}</strong> {$mod->Lang('help_banner_body')|escape:'html'} <a href="https://newstargeted.com/" target="_blank" rel="noopener noreferrer">newstargeted.com</a></p>
</div>

<div id="page_tabs">

  <div id="general" class="active">
    {$mod->Lang('help_tab_label_general')|escape:'html'}
  </div>
  <div id="using">
    {$mod->Lang('help_tab_label_using')|escape:'html'}
  </div>
  <div id="osm_legal">
    {$mod->Lang('help_tab_label_osm')|escape:'html'}
  </div>
  <div id="reference">
    {$mod->Lang('help_tab_label_reference')|escape:'html'}
  </div>
</div>

<div class="clearb"></div>
<div id="page_content">

  <div id="general_c">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_general_tab.tpl'}
  </div>
  <div id="using_c">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_using_tab.tpl'}
  </div>
  <div id="osm_legal_c">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_osm_tab.tpl'}
  </div>
  <div id="reference_c">
    {include file='module_file_tpl:MAS_OpenStreetMap;help_reference_tab.tpl'}
  </div>

  <div class="clearb"></div>
</div>
