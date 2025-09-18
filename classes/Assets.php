<?php 

namespace ThemeCore;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Assets Class
 * 
 * @since 1.0.0
 */
class Assets {
    
    public function __construct() {
        
        add_filter( 'script_loader_tag', [ $this, 'editor_scripts_as_a_module' ], 10, 2 );

        // Register all the assets
        add_action('wp_enqueue_scripts', array($this, 'register_assets'));
        add_action('admin_enqueue_scripts', array($this, 'register_assets'));

        add_action('elementor/frontend/after_register_scripts', array($this, 'register_assets'));
        add_action('elementor/editor/after_enqueue_scripts', array($this, 'register_assets'));
    }

    /**
     * Force load editor script as a module
     *
     * @since 1.0.0
     *
     * @param string $tag
     * @param string $handle
     *
     * @return string
     */
    public function editor_scripts_as_a_module( $tag, $handle ) {
        if ( 'tc-el-editor' === $handle ) {
            $tag = str_replace( '<script', '<script type="module"', $tag );
        }
        return $tag;
    }

    public function init_assets( $hook ) {
        // wp_die( $hook );
        $page    = isset( $_GET['page'] )    ? wp_unslash($_GET['page'])    : '';
        $section = isset( $_GET['section'] ) ? wp_unslash($_GET['section']) : '';
        $action  = isset( $_GET['action'] )  ? wp_unslash($_GET['action'])  : '';

        // Elementor Enqueue
        wp_enqueue_style('tc-el-addons-editor');
        wp_enqueue_script('tc-el-hello-world');
        wp_enqueue_script('tc-el-editor');
        
        wp_enqueue_style('tc-theme-core');
        wp_enqueue_script('tc-theme-core');

        // ADMIN TOP LEVEL MENU
        $menu_slug = tc_toplevel_slug();

        if ( "toplevel_page_{$menu_slug}" == $hook ) {
            // Admin Enqueue
            // wp_enqueue_style('tc-admin');
            // wp_enqueue_script('tc-admin');
        }
    }

    public function register_assets( $hook ) {
        $styles  = $this->get_styles();
        $scripts = $this->get_scripts();
        
        foreach ( $scripts as $handle => $script ) {
            $deps = isset( $script['deps'] ) ? $script['deps'] : false;

            wp_register_script( $handle, $script['src'], $deps, $script['version'], true );
        }

        foreach ( $styles as $handle => $style ) {
            $deps = isset( $style['deps'] ) ? $style['deps'] : false;

            wp_register_style( $handle, $style['src'], $deps, $style['version'] );
        }
        
        $this->init_assets( $hook );
    }
    
    public function get_scripts() {
        return [
            'tc-admin' => [
                'src'     => THEME_CORE_ASSETS . '/admin/js/admin.js',
                'version' => filemtime( THEME_CORE_PATH . 'assets/admin/js/admin.js' ),
                'deps'    => ['jquery'],
            ],
            'tc-theme-core' => [
                'src'     => THEME_CORE_ASSETS . '/js/theme-core.js',
                'version' => filemtime( THEME_CORE_PATH . 'assets/js/theme-core.js' ),
                'deps'    => ['jquery'],
            ],
            'tc-el-hello-world' => [
                'src'     => THEME_CORE_ASSETS . '/js/hello-world.js',
                'version' => filemtime( THEME_CORE_PATH . 'assets/js/hello-world.js' ),
                'deps'    => ['jquery'],
            ],
            'tc-el-editor' => [
                'src'     => THEME_CORE_ASSETS . '/js/editor/editor.js',
                'version' => filemtime( THEME_CORE_PATH . 'assets/js/editor/editor.js' ),
                'deps'    => ['elementor-editor'],
            ],
        ];
    }

    public function get_styles() {
        return [
            'tc-admin' => [
                'src'     => THEME_CORE_ASSETS . '/admin/css/admin.css',
                'version' => filemtime( THEME_CORE_PATH . 'assets/admin/css/admin.css' ),
                'deps'    => false,
            ],
            'tc-theme-core'  => [
                'src'     => THEME_CORE_ASSETS . '/css/theme-core.css',
                'version' => filemtime( THEME_CORE_PATH . 'assets/css/theme-core.css' ),
                'deps'    => false,
            ],
            'tc-el-addons-editor' => [
                'src'     => THEME_CORE_ASSETS . '/css/editor.css',
                'version' => filemtime( THEME_CORE_PATH . '/assets/css/editor.css' ),
                'deps'    => false,
            ],
        ];
    }
}