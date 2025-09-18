<?php 

namespace ThemeCore\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Menu Class
 * 
 * @since 1.0.0
 * 
 * @package ThemeCore
 */
class Menu {

	public $pages;

    public function __construct( $pages ) {

        $this->pages = $pages;
        
        add_action( 'admin_menu', array($this, 'admin_menu') );
    }
	
	/**
	 * Add menu page
	 */
	public function admin_menu() {

        $menu_slug = tc_toplevel_slug();

		// Menu settings
        $menu_title = THEME_CORE_NAME;
        $capability = 'edit_theme_options'; // Default capability
        $position   = 20;
        $menu_icon  = 'dashicons-welcome-learn-more';

        if ( current_user_can('manage_options') ) {
            $capability = 'manage_options';
        }

        add_menu(
            $menu_title,
            $menu_title,
            $capability,
            $menu_slug,
            [$this->pages, 'admin_pages'],
            $menu_icon,
            $position,
        );

        add_submenu(
            $menu_slug,
            __('Dashboard', 'theme-core'),
            __('Dashboard', 'theme-core'),
            $capability,
            $menu_slug,
        );

        // add_submenu(
        //     $menu_slug,
        //     __('Settings', 'theme-core'),
        //     __('Settings', 'theme-core'),
        //     $capability,
        //     "admin.php?page={$menu_slug}&uri_path=settings",
        // );
    }
}