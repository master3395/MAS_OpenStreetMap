<div class="pageoverflow">
  <h2>{$mod->Lang('friendlyname')} <span style="font-weight:normal;font-size:12px;">v{$mas_osm_version|escape}</span></h2>
  <p class="pagetext">{$mod->Lang('moddescription')}</p>
</div>

{$form_start}
<input type="hidden" name="{$actionid}active_tab" value="settings">

<h3 class="pagetext">{$mod->Lang('section_map_defaults')}</h3>

<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('default_lat')}</p>
  <p class="pageinput"><input type="text" name="{$actionid}default_lat" value="{$default_lat|escape}" style="width:160px;" inputmode="decimal" autocomplete="off"></p>
</div>

<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('default_lon')}</p>
  <p class="pageinput"><input type="text" name="{$actionid}default_lon" value="{$default_lon|escape}" style="width:160px;" inputmode="decimal" autocomplete="off"></p>
</div>

<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('default_zoom')}</p>
  <p class="pageinput"><input type="number" name="{$actionid}default_zoom" value="{$default_zoom|escape}" min="1" max="20" step="1" style="width:100px;"></p>
</div>

<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('map_height')}</p>
  <p class="pageinput"><input type="number" name="{$actionid}map_height" value="{$map_height|escape}" min="120" max="1200" step="1" style="width:100px;"></p>
</div>

<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('map_width')}</p>
  <p class="pageinput"><input type="number" name="{$actionid}map_width" value="{$map_width|escape}" min="200" max="2400" step="1" style="width:120px;"> <span class="information">{$mod->Lang('map_width_help')}</span></p>
</div>

<h3 class="pagetext">{$mod->Lang('section_appearance')}</h3>
<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('default_theme')}</p>
  <p class="pageinput">
    <label style="margin-right:16px;"><input type="radio" name="{$actionid}default_theme" value="light" {if $default_theme == 'light'}checked{/if}> {$mod->Lang('theme_light')}</label>
    <label><input type="radio" name="{$actionid}default_theme" value="dark" {if $default_theme == 'dark'}checked{/if}> {$mod->Lang('theme_dark')}</label>
  </p>
  <p class="pageinput"><span class="information">{$mod->Lang('default_theme_help')}</span></p>
</div>
<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('default_shape')}</p>
  <p class="pageinput">
    <label style="margin-right:12px;"><input type="radio" name="{$actionid}default_shape" value="rect" {if $default_shape == 'rect'}checked{/if}> {$mod->Lang('shape_rect')}</label>
    <label style="margin-right:12px;"><input type="radio" name="{$actionid}default_shape" value="rounded" {if $default_shape == 'rounded'}checked{/if}> {$mod->Lang('shape_rounded')}</label>
    <label><input type="radio" name="{$actionid}default_shape" value="circle" {if $default_shape == 'circle'}checked{/if}> {$mod->Lang('shape_circle')}</label>
  </p>
  <p class="pageinput"><span class="information">{$mod->Lang('default_shape_help')}</span></p>
</div>
<div class="pageoverflow">
  <p class="pagetext">{$mod->Lang('show_visitor_theme_control')}</p>
  <p class="pageinput"><label><input type="checkbox" name="{$actionid}show_visitor_theme_control" value="1" {if $show_visitor_theme_control_checked == '1'}checked{/if}> {$mod->Lang('show_visitor_theme_control_help')}</label></p>
</div>

<h3 class="pagetext">{$mod->Lang('show_donations_tab')}</h3>
<div class="pageoverflow">
  <p class="pageinput"><label><input type="checkbox" name="{$actionid}show_donations_tab_settings" value="1" {if $show_donations_tab_checked == '1'}checked{/if}> {$mod->Lang('show_donations_tab_help')}</label></p>
</div>

<h3 class="pagetext">{$mod->Lang('section_osm_notice')}</h3>
<div class="pageoverflow">
  <p class="information">{$mod->Lang('osm_notice_body')}</p>
  <p class="pageinput"><a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">https://www.openstreetmap.org/copyright</a></p>
  <p class="pageinput"><a href="https://operations.osmfoundation.org/policies/tiles/" target="_blank" rel="noopener noreferrer">Tile usage policy</a></p>
</div>

<div class="pageoverflow">
  <p class="pageinput"><input type="submit" class="pagebutton" value="{$mod->Lang('save')}"></p>
</div>

{$form_end}
