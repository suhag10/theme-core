<?php 

namespace ThemeCore\Manager;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Widgets Class
 * 
 * @since 1.0.0
 * 
 * @package ThemeCore
 */
class Widgets {

    /**
     * Set the custom Elementor widget names.
     * 
     * @since 1.0.0
     *
     * @return array
     */
    public static function elementor() {
        return [
            'heading',
        ];
    }

    /**
     * Set the custom WooCommerce widget names.
     * 
     * If the WooCommerce class exists, then run the widgets.
     * 
     * @prefix wc-
     * 
     * @since 1.0.0
     * 
     * @return array
     */
    public static function woocommerce() {
        return [
            'wc-product',
        ];
    }

    /**
     * Set the custom WordPress widget names.
     * 
     * @prefix wp-
     * 
     * @since 1.0.0
     *
     * @return array
     */
    public static function wordpress() {
        return [
            'wp-recent-post',
        ];
    }
}