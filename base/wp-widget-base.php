<?php 

namespace ThemeCore\WordPress\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Base Class
 *
 * @category 	Widgets
 * @package 	ThemeCore\WordPress\Base
 * @version 	1.0.0
 * @extends 	\WP_Widget
 */
abstract class Base extends \WP_Widget {
	
	public function __construct() {
		/**
         * Automatically generate widget name from class
         *
         */		
        $name = str_replace(__NAMESPACE__ . '\\', '', get_class($this));
        $name = str_replace('_','-',$name);
        $name = ltrim($name, '\\');
        $name = lowercase($name);

        if ( ! empty($this->get_title()) && ! empty($this->get_description()) ) {

			parent::__construct(
				$name,
				esc_html($this->get_title()),
				array(
					'description' => esc_html($this->get_description()),
				)
			);

		} else {

	        $title = str_replace(['tc-','wp-'],['TC-','TC-'],$name);
	        $title = str_replace('-',' ',$title);
	        $title = capitalize($title);

			parent::__construct(
				$name,
				$title,
				array(
					'description' => sprintf('%s Widget by Theme Core', $title),
				)
			);
		}
	}

	abstract protected function get_title();

	abstract protected function get_description();
}