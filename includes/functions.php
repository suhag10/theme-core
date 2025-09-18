<?php

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! function_exists( 'sanitize_request' ) ) {
    function sanitize_request( $name ) {
        return sanitize_text_field( wp_unslash( $name ) );
    }
}

if ( ! function_exists( 'lowercase' ) ) {
    function lowercase($text) {
        return strtolower($text);
    }
}

if ( ! function_exists( 'capitalize' ) ) {
    function capitalize($text) {
        return ucwords($text);
    }
}

if ( ! function_exists( 'uppercase' ) ) {
    function uppercase($text) {
        return strtoupper($text);
    }
}

if ( ! function_exists( 'tc_toplevel_slug' ) ) {
    /**
     * Get the theme core top-level slug.
     *
     * @return string The sanitized top-level slug.
     */
    function tc_toplevel_slug() {
        $name = !empty(THEME_CORE_NAME) ? sanitize_key(THEME_CORE_NAME) : 'themecore';
        return $name;
    }
}

if ( ! function_exists( 'tc_is_toplevel_page' ) ) {
    /**
     * Check if current admin page is theme core page.
     *
     * @return bool
     */
    function tc_is_toplevel_page() {
        $is_page = isset($_GET['page']) 
        ? (tc_toplevel_slug() == sanitize_request($_GET['page']) ? true : false) 
        : false;
        return (bool) $is_page;
    }
}

if ( ! function_exists( 'add_menu' ) ) {
    function add_menu($page_title, $menu_title, $capability, $menu_slug, $callback='', $icon_url='', $position=null) {
        return add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $callback, $icon_url, $position );
    }
}

if ( ! function_exists( 'add_submenu' ) ) {
    function add_submenu($parent_slug='', $page_title='', $menu_title='', $capability='', $menu_slug='', $callback='', $position=null) {
        return add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $callback, $position);
    }
}

if ( ! function_exists( 'remove_menu' ) ) {
    function remove_menu( $menu_slug ) {
        if ( is_array($menu_slug) ) {
            foreach ($menu_slug as $slug) {
                remove_menu_page( $slug );
            }
            return;
        }
        return remove_menu_page( $menu_slug );
    }
}

/**
 * Add inline script to enqueued JS file
 * 
 * @param string $handle   Script handle (must be enqueued before).
 * @param string $script   JavaScript code to include inline.
 * @param string $position before|after.
 */
if ( ! function_exists( 'add_inline_script' ) ) {
    function add_inline_script( $handle, $script, $position = 'after') {
        wp_add_inline_script( $handle, $script, $position );
    }
}

/**
 * Add inline style to enqueued CSS file
 * 
 * @param string $handle   Style handle (must be enqueued before).
 * @param string $script   CSS code to include inline.
 * @param string $position before|after.
 */
if ( ! function_exists( 'add_inline_style' ) ) {
    function add_inline_style( $handle, $script, $position = 'after') {
        wp_add_inline_style( $handle, $script, $position );
    }
}

if (!function_exists('tc_elementor')) {
	/**
	 * Get elementor instance
	 *
	 * @return \Elementor\Plugin
	 */
	function tc_elementor() {
	    return \Elementor\Plugin::instance();
	}
}

if (!function_exists('tc_is_elementor_version')) {
	/**
	 * Check elementor version
	 *
	 * @param string $version
	 * @param string $operator
	 * @return bool
	 */
    function tc_is_elementor_version($operator = '<', $version = '2.6.0') {
        return defined('ELEMENTOR_VERSION') && version_compare(ELEMENTOR_VERSION, $version, $operator);
    }
}

if (!function_exists('tc_is_elementor_pro')) {
    /**
     * Check if elementor pro is installed
     *
     * @return bool
     */
    function tc_is_elementor_pro() {
        return defined('ELEMENTOR_PRO_VERSION');
    }
}
