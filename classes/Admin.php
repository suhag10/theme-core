<?php

namespace ThemeCore;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Admin Class
 * 
 * @since 1.0.0
 */
class Admin {

    public function __construct() {
        
        $pages = new Admin\Pages();

        self::dispatch_actions( $pages );
        
        new Admin\Menu( $pages );
    }

    public function dispatch_actions( $pages ) {
        // add_action( 'admin_init', array($pages, 'admin_page') );
    }
}