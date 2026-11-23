# Fix Spanish Province Names for WooCommerce

Restores official Galician and Catalan province names in WooCommerce.

## Description

When WooCommerce is set to Spanish (Spain), some province names are displayed in their Castilianized form instead of their official names. This plugin restores the correct toponyms.

The following corrections are applied:

| WooCommerce (incorrect) | Corrected |
|------------------------|-----------|
| La Coruña | A Coruña |
| Orense | Ourense |
| Lérida | Lleida |
| Gerona | Girona |

## Screenshots

### Backend - Plugin activated
![Plugin activated in WordPress admin](.wordpress-org/screenshot-1.png)

### Frontend - Checkout province selector
![Province selector showing corrected names](.wordpress-org/screenshot-2.png)

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- WooCommerce 8.0 or higher

## Installation

1. Upload the plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. The corrections are applied automatically. No configuration needed.

## Frequently Asked Questions

### Does this plugin require WooCommerce?

Yes, this plugin requires WooCommerce to be installed and activated.

### Where are the corrections applied?

The corrections are applied wherever WooCommerce displays Spanish province names: checkout, my account, order details, etc.

### Can I add more corrections?

Currently, the plugin only corrects the four provinces listed. If you need additional corrections, please open an issue on this repository.

## Changelog

### 1.0.0
- Initial release.

## License

GPL-2.0-or-later
