# MAS_OpenStreetMap

CMS Made Simple module: Leaflet maps with OpenStreetMap (and Carto dark) tiles, required attribution, admin defaults, optional visitor light/dark control, and an optional donations tab.

## Requirements

- CMS Made Simple 2.2.10 or newer
- PHP 7.4.0 or newer

## Installation

1. Copy this folder into your site `modules/` directory so the path is `modules/MAS_OpenStreetMap/` (folder name must match the module name).
2. In the CMSMS admin, open **Extensions**, then **Module Manager**, find **MAS OpenStreetMap**, and **Install** or **Upgrade**.
3. Grant **Manage MAS_OpenStreetMap** to trusted admins and review the **Settings** tab.

## Usage

Example tag:

```
{cms_module module='MAS_OpenStreetMap'}
```

Optional parameters include `lat`, `lon`, `zoom`, `height`, `width`, `theme`, `shape`, `controls`, and marker options. See the module **Help** tab in the admin for the full list.

## Changelog

See `CHANGELOG.md` in this folder.

## License

MIT (see source file headers).

## Author

master3395
