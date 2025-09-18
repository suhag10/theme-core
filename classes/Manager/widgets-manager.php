<?php

namespace ThemeCore\Manager;

if ( ! defined( 'ABSPATH' ) ) exit;

class Widgets_Manager {

	/**
	 * Get the Elementor widgets
	 * 
	 * @return array
	 */
	public static function get_elementor_widgets() {
		return Widgets::elementor();
	}

	/**
	 * Get the WooCommerce widgets
	 * 
	 * @return array
	 */
	public static function get_woocommerce_widgets() {
		return Widgets::woocommerce();
	}
	
	/**
	 * Get the WordPress widgets
	 * 
	 * @return array
	 */
	public static function get_wordpress_widgets() {
		return Widgets::wordpress();
	}
	
	/**
	 * Initialize
	 */
	public static function init() {

		function elementor_section_layout( $should_render, $elementor_section ) {
		    if ( 'boxed' === $elementor_section->get_settings( 'layout' ) ) {
		        $elementor_section->set_settings( 'layout', 'full_width' );
		        $elementor_section->set_settings( 'layout', 'container_full_width' );
		    }
		    return $should_render;
		}
		add_filter( 'elementor/frontend/section/should_render', 'elementor_section_layout', 10, 2 );

		// original hook for register widgets
		add_action('elementor/widgets/register', [__CLASS__, 'register']);
		add_action('elementor/frontend/before_render', [__CLASS__, 'add_global_widget_render_attributes']);

		add_action('widgets_init', [__CLASS__, 'register_wordpress']);
	}

	public static function add_global_widget_render_attributes(\Elementor\Element_Base $widget) {
		if ($widget->get_name() === 'global' && method_exists($widget, 'get_original_element_instance')) {
			$original_instance = $widget->get_original_element_instance();
			if (method_exists($original_instance, 'get_html_wrapper_class') && strpos($original_instance->get_data('widgetType'), 'tc-') !== false) {
				$widget->add_render_attribute('_wrapper', [
					'class' => $original_instance->get_html_wrapper_class(),
				]);
			}
		}
	}

	/**
	 * Init WordPress Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public static function register_wordpress() {
		require_once THEME_CORE_PATH . 'base/wp-widget-base.php';
		
		foreach (self::get_wordpress_widgets() as $widget_key) {
			self::register_wordpress_widget($widget_key);
		}
	}

	public static function register_wordpress_widget( $widget_key ) {
		$widget_file = THEME_CORE_PATH . 'widgets/' . $widget_key . '/widget.php';

		if (is_readable($widget_file)) {

			require_once $widget_file;

			$widget_class = '\ThemeCore\WordPress\Widgets\\' . str_replace('-', '_', $widget_key);
			if (class_exists($widget_class)) {
				register_widget($widget_class);
			}
		}		
	}

	/**
	 * Init Elementor Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public static function register( $widgets_manager = null ) {
		require_once THEME_CORE_PATH . 'base/widget-base.php';

		foreach (self::get_elementor_widgets() as $widget_key) {
			self::register_widget($widget_key, $widgets_manager);
		}

		// WooCommerce
		if ( class_exists( 'WooCommerce' ) ) {
			foreach (self::get_woocommerce_widgets() as $widget_key) {
				self::register_widget($widget_key, $widgets_manager);
			}
		}
	}

	protected static function register_widget($widget_key, $widgets_manager = null) {
		$widget_file = THEME_CORE_PATH . 'widgets/' . $widget_key . '/widget.php';

		if (is_readable($widget_file)) {

			require_once $widget_file;

			$widget_class = '\ThemeCore\Elementor\Widgets\\' . str_replace('-', '_', $widget_key);
			if (class_exists($widget_class)) {
				$widgets_manager->register(new $widget_class());
			}
		}
	}
}
