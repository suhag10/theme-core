<?php

namespace ThemeCore;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Manager Class
 * 
 * @since 1.0.0
 */
class Manager {

    public function __construct() {
        $this->init();
    }

    public function init() {
        
        add_action('elementor/elements/categories_registered', [$this, 'register_category'], 10);
	    add_action('elementor/controls/controls_registered', [$this, 'register_controls']);
        
        Manager\Widgets_Manager::init();
        
        // $this->add_page_settings_controls();
    }

    /**
	 * Add Category
	 * 
	 * Elementor widget register category.
	 */
    public function register_category( $manager ) {
        $manager->add_category(
            'theme-core',
            array(
                'title' => esc_html( THEME_CORE_NAME ),
                'icon'  => 'eicon-banner',
            )
        );
    }

    /**
	 * Register controls
	 * 
	 * @param Controls_Manager $controls_Manager
	 */
    public function register_controls( \Elementor\Controls_Manager $controls_Manager ) {
        
        $gradient = 'ThemeCore\Controls\Group_Gradient';

        $controls_Manager->add_group_control($gradient::get_type(), new $gradient());
    }

    /**
	 * Add page settings controls
	 *
	 * Register new settings for a document page settings.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function add_page_settings_controls() {
		require_once( __DIR__ . '/Manager/page-settings.php' );
        new Manager\Page_Settings();
	}
}