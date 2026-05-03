<?php
$lang['friendlyname'] = 'MAS OpenStreetMap';
$lang['moddescription'] = 'Embed OpenStreetMap-based maps (light or dark tiles), optional frame shapes, correct attribution, and an optional NewsTargeted donations tab.';
$lang['postinstall'] = 'MAS_OpenStreetMap installed. Grant "Manage MAS_OpenStreetMap" to trusted admins and review map defaults on the Settings tab.';
$lang['postuninstall'] = 'MAS_OpenStreetMap removed.';
$lang['really_uninstall'] = 'Remove MAS_OpenStreetMap and its permission? Map preferences will be deleted.';
$lang['accessdenied'] = 'Access denied';
$lang['tab_settings'] = 'Settings';
$lang['tab_help'] = 'Help';
$lang['tab_about'] = 'About';
$lang['tab_changelog'] = 'Changelog';
$lang['donations_tab'] = 'Donations';
$lang['save'] = 'Save settings';
$lang['saved'] = 'Settings saved.';
$lang['hidedonationssubmit'] = 'Hide Donations tab';
$lang['sponsors'] = 'Sponsor';
$lang['donationstext'] = 'If MAS_OpenStreetMap helps your project, you can support continued development with a donation.';
$lang['donations_sponsor_logo_alt'] = 'News Targeted logo';
$lang['donations_sponsor_link'] = 'Visit NewsTargeted';
$lang['section_map_defaults'] = 'Map defaults';
$lang['default_lat'] = 'Default latitude';
$lang['default_lon'] = 'Default longitude';
$lang['default_zoom'] = 'Default zoom level';
$lang['map_height'] = 'Map height (pixels)';
$lang['map_width'] = 'Map width (pixels, optional)';
$lang['map_width_help'] = 'Leave empty for full width of the content area.';
$lang['section_appearance'] = 'Map appearance';
$lang['default_theme'] = 'Default map style';
$lang['theme_light'] = 'Light (OpenStreetMap tiles)';
$lang['theme_dark'] = 'Dark (Carto dark_all tiles)';
$lang['default_theme_help'] = 'Dark mode loads tiles from basemaps.cartocdn.com. Attribution on the map includes OpenStreetMap and CARTO. Follow each provider’s usage terms for production traffic.';
$lang['default_shape'] = 'Default map frame';
$lang['shape_rect'] = 'Rectangle';
$lang['shape_rounded'] = 'Rounded corners';
$lang['shape_circle'] = 'Circle';
$lang['default_shape_help'] = 'Circle uses a square frame sized from height, or the smaller of width and height when both are set.';
$lang['show_visitor_theme_control'] = 'Visitor map style control';
$lang['show_visitor_theme_control_help'] = 'Show Light and Dark buttons on the public map so visitors can switch tile style. Tile URLs remain fixed in the module; only the two built-in presets are offered.';
$lang['ui_theme_controls_label'] = 'Map tile style';
$lang['show_donations_tab'] = 'Show Donations tab';
$lang['show_donations_tab_help'] = 'When turned off, the Donations tab is hidden until you turn it on again here.';
$lang['section_osm_notice'] = 'OpenStreetMap use';
$lang['osm_notice_body'] = 'OpenStreetMap data is open data under the Open Database License (ODbL). Maps on your site must credit OpenStreetMap and link to the copyright page. Heavy traffic should follow the OSMF tile usage policy or use your own tile server.';
$lang['help_title'] = 'MAS OpenStreetMap Help';
$lang['help_intro'] = 'Use the Settings tab for default center, zoom, appearance (light or dark tiles, frame shape). Place the module tag in a page or template to show a Leaflet map with required attribution.';
$lang['help_tag_title'] = 'Module tag example';
$lang['help_tag_example'] = "{cms_module module='MAS_OpenStreetMap' lat='59.91' lon='10.75' zoom='13' height='420' theme='dark' shape='rounded' controls='1' marker='1' marker_title='Oslo'}";
$lang['help_tag_params'] = 'Optional parameters: lat, lon, zoom (max 19 for light OSM tiles, up to 20 for dark), height, width, theme (light or dark), shape (rect, rounded, or circle), controls (1 to show visitor Light/Dark buttons, 0 to hide them; if omitted, use the Settings checkbox), marker (1 to show a marker at the map center), marker_lat, marker_lon, marker_title.';
$lang['help_osm_title'] = 'Licensing and tiles';
$lang['help_osm_body'] = 'Attribution is included automatically on embedded maps. Read the official pages for full terms.';
$lang['help_param_action'] = 'Frontend action (default shows the map).';

$lang['help_banner_title'] = 'Need more help?';
$lang['help_banner_body'] = 'NewsTargeted CMS modules and site:';

$lang['help_tab_label_general'] = 'General';
$lang['help_tab_label_using'] = 'How do I use it';
$lang['help_tab_label_osm'] = 'OpenStreetMap and licensing';
$lang['help_tab_label_reference'] = 'Parameters';

$lang['help_general_heading_what'] = 'What does this module do?';
$lang['help_general_what_body'] = 'MAS_OpenStreetMap embeds interactive maps on your public site using OpenStreetMap data, Leaflet, and the standard OSM tile service. The module admin lets you set default map center, zoom, and size, and optionally show a Donations tab for continued development support.';
$lang['help_general_heading_features'] = 'Features';
$lang['help_general_feat_maps'] = 'Interactive maps:';
$lang['help_general_feat_maps_body'] = 'Leaflet map with zoom, pan, optional marker, light or dark tile presets, optional visitor buttons to switch style on the map, and rectangle, rounded, or circular frame.';
$lang['help_general_feat_admin'] = 'Admin defaults:';
$lang['help_general_feat_admin_body'] = 'Configure latitude, longitude, zoom, height, and optional width used when tag parameters are omitted.';
$lang['help_general_feat_attr'] = 'Attribution:';
$lang['help_general_feat_attr_body'] = 'Required OpenStreetMap credit and copyright link are included on every embedded map.';
$lang['help_general_feat_donate'] = 'Donations tab:';
$lang['help_general_feat_donate_body'] = 'Optional tab with sponsor information and PayPal donation (can be hidden from Settings).';

$lang['help_using_heading_embed'] = 'Embedding the map';
$lang['help_using_embed_intro'] = 'Add a CMS Made Simple module tag to any page or template where you want the map to appear.';
$lang['help_using_heading_steps'] = 'Quick setup';
$lang['help_using_step_1'] = 'Open the Settings tab and set default latitude, longitude, zoom, map height, map style (light or dark), and frame shape.';
$lang['help_using_step_2'] = 'Edit a content block or layout template and insert the module tag (see example below).';
$lang['help_using_step_3'] = 'Save and view the page on the frontend. Confirm the map and the attribution line in the corner.';
$lang['help_using_step_4'] = 'Adjust tag parameters per page if you need a different location or marker.';
$lang['help_using_note'] = 'Tag parameters override the saved defaults for that instance only.';

$lang['help_osm_heading_license'] = 'License';
$lang['help_osm_license_body'] = 'OpenStreetMap data is open data, licensed under the Open Database License (ODbL) by the OpenStreetMap Foundation. You must credit OpenStreetMap and make clear the data is under the ODbL when you use the data.';
$lang['help_osm_link_copyright'] = 'Copyright and license (OpenStreetMap)';
$lang['help_osm_link_tiles'] = 'Tile usage policy (OSMF)';
$lang['help_osm_link_osm'] = 'OpenStreetMap.org';

$lang['help_osm_heading_attribution'] = 'Attribution on your site';
$lang['help_osm_attribution_body'] = 'This module adds the required attribution text and a link to the OpenStreetMap copyright page on each map. Do not remove or hide it; doing so would violate the license.';

$lang['help_osm_heading_tiles'] = 'Tile traffic';
$lang['help_osm_tiles_body'] = 'The default tiles are suitable for typical brochure-site traffic. High-volume or commercial sites should read the OSMF tile usage policy and consider hosting their own tiles or using a commercial tile provider.';
$lang['help_osm_dark_tiles'] = 'When you choose dark style, raster tiles are loaded from Carto basemaps (not from tile.openstreetmap.org). Use that mode only where Carto’s terms fit your traffic profile.';
$lang['help_osm_tile_client_cache'] = 'The map defers loading new tiles until a zoom gesture has finished, uses a modest off-screen buffer, and reuses the same tile layers when visitors switch light and dark. If visitor style buttons are enabled, the last choice is saved in the browser (localStorage on this site only) so the next page load can match that style without loading the wrong tile set first. Individual tiles are still subject to each provider’s normal HTTP caching.';

$lang['help_ref_heading_params'] = 'Module tag parameters';
$lang['help_ref_params_intro'] = 'All parameters are optional. Omitted values use the defaults from the Settings tab.';
$lang['help_ref_col_param'] = 'Parameter';
$lang['help_ref_col_desc'] = 'Description';
$lang['help_ref_lat'] = 'Map center latitude (decimal degrees, -90 to 90).';
$lang['help_ref_lon'] = 'Map center longitude (decimal degrees, -180 to 180).';
$lang['help_ref_zoom'] = 'Zoom level from 1 (world) to 19 (street).';
$lang['help_ref_height'] = 'Map height in pixels (120 to 1200).';
$lang['help_ref_width'] = 'Map width in pixels (200 to 2400), or omit for full width.';
$lang['help_ref_marker'] = 'Set to 1 to show a marker (at center, or at marker_lat / marker_lon if set).';
$lang['help_ref_marker_lat'] = 'Marker latitude (defaults to map center).';
$lang['help_ref_marker_lon'] = 'Marker longitude (defaults to map center).';
$lang['help_ref_marker_title'] = 'Plain text for the marker popup (short text recommended).';
$lang['help_ref_theme'] = 'light (default OpenStreetMap tiles) or dark (Carto dark_all). Overrides the default from Settings.';
$lang['help_ref_shape'] = 'rect, rounded, or circle. Circle draws a square map using height or min(width,height). Overrides the default from Settings.';
$lang['help_ref_controls'] = '1 shows the visitor Light/Dark tile buttons; 0 hides them. If you omit this parameter, the map follows the "Visitor map style control" checkbox in Settings.';

$lang['about_banner_title'] = 'About this module';
$lang['about_banner_body'] = 'MAS_OpenStreetMap is maintained for NewsTargeted CMS Made Simple sites.';

$lang['about_heading_module'] = 'Module details';
$lang['about_label_name'] = 'Name:';
$lang['about_label_version'] = 'Version:';
$lang['about_label_author'] = 'Author:';
$lang['about_label_email'] = 'Email:';
$lang['about_label_license'] = 'License:';
$lang['about_license_value'] = 'MIT';

$lang['about_heading_compat'] = 'Compatibility';
$lang['about_min_cms'] = 'Minimum CMS Made Simple:';
$lang['about_min_php'] = 'Minimum PHP:';

$lang['about_heading_summary'] = 'Summary';

$lang['changelog_revision_note'] = 'Changelog is read from CHANGELOG.md in the module folder.';
