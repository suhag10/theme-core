<?php

namespace ThemeCore;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Installation related functions and actions.
 * 
 */
class Installer {

    private $plugin_name;
    private $plugin_version;

    public function __construct() {
        $this->plugin_name    = sprintf('%s_version', tc_toplevel_slug());
        $this->plugin_version = THEME_CORE_VERSION;

        // plugin activation
        register_activation_hook(THEME_CORE_FILE, [ $this, 'activate' ]);
    }

    public function activate() {

        $version = get_option( $this->plugin_name, null );

        if ( $version != $this->plugin_version ) {
            update_option( $this->plugin_name, $this->plugin_version );
        }
        
        flush_rewrite_rules();
    }
}