=== Theme Core ===
Contributors: suhag
Tags: theme core, core
Requires at least: 6.0
Tested up to: 6.8
Stable tag: 1.0
Requires PHP: 7.4
License: GPLv3-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.txt

The Ultimate Elementor and WooCommerce Customizer Widgets.

== Description ==

This is a sample plugin to demonstrate how you can write extentions (plugins) to add custom functionality to [Theme Core](https://github.com/suhag10/theme-core/)

Plugin Structure: 
```
assets/
    /admin
        /js
        /css
    /js
    /css  Holds plugin CSS Files
    /img
    /fonts
base/
classes/
    /Admin
    /API
    /Frontend
    /Manager
controls/
includes/
languages/
sample-data/
templates/
    /Admin
widgets/
    heading/
    wc-product/
    wp-recent-post/

autoload.php
index.php
theme-core.php
```


* `assets` directory - Holds plugin assets such as JavaScript, CSS, images, and fonts
    * `/admin/js` directory - Holds admin-specific JavaScript files
    * `/admin/css` directory - Holds admin-specific CSS files
    * `/js` directory - Holds frontend JavaScript files
    * `/css` directory - Holds frontend CSS files
    * `/img` directory - Holds image assets
    * `/fonts` directory - Holds font files
* `widgets` directory - Holds Plugin widgets
    * `/heading/` - Holds the heading widget files
    * `/wc-product/` - Holds the wc-product widget files
    * `/wp-recent-post/` - Holds the wp-recent-post widget files
* `autoload.php` - The plugin loads all files.
* `index.php`	- Prevent direct access to directories
* `theme-core.php`	- Main plugin file, used as a loader if plugin minimum requirements are met.

For more documentation please see [Theme Core Developers Resource](https://github.com/suhag10/theme-core/).
