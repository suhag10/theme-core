<?php 

namespace ThemeCore\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

// use \lementor\Controls_Stack;
// use \Elementor\Element_Base;
use \Elementor\Widget_Base;

/**
 * Base Class
 *
 * @category    Widgets
 * @package     ThemeCore\Elementor\Widgets
 * @version     1.0.0
 * @extends     Widget_Base
 */
abstract class Base extends Widget_Base {

    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );
    }

    /**
     * Get widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        /**
         * Automatically generate widget name from class
         *
         * Card will be card
         * Blog_Card will be blog-card
         */
        $name = str_replace(strtolower(__NAMESPACE__), '', strtolower($this->get_class_name()));
        $name = str_replace('_', '-', $name);
        $name = ltrim($name, '\\');
        $name = 'tc-' . $name;
        return $name;
    }

    /**
     * Retrieve the widget icon.
     *
     * @since 1.0.0
     *
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-elementor-circle';
    }

    /**
     * Get widget categories.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Widget categories.
     */
    public function get_categories(): array {
        return ['theme-core'];
    }

    public function get_script_depends() {
		return ['jquery'];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return ! tc_elementor()->experiments->is_feature_active( 'e_optimized_markup' );
	}

    /**
     * Override from addon to add custom wrapper class.
     *
     * @return string
     */
    protected function get_custom_wrapper_class() {
        return '';
    }

    /**
     * Overriding default function to add custom html class.
     *
     * @return string
     */
    public function get_html_wrapper_class() {
        $html_class = parent::get_html_wrapper_class();
        $html_class .= ' theme-core-widget';
        $html_class .= ' ' . $this->get_name();
        $html_class .= ' ' . $this->get_custom_wrapper_class();
        return rtrim($html_class);
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {

        do_action( 'ThemeCore/start/register_controls', $this );

        $this->register_content_controls();

		do_action( 'ThemeCore/after/register_content_controls', $this );

        $this->register_style_controls();

        do_action( 'ThemeCore/end/register_controls', $this );
    }

    /**
     * Register content controls
     *
     * @return void
     */
    abstract protected function register_content_controls();

    /**
     * Register style controls
     *
     * @return void
     */
    abstract protected function register_style_controls();

    /**
     * In 2.6.0 Elementor removed render_edit_tools method.
     */
    protected function render_edit_tools() {
        if (tc_is_elementor_version('<=', '2.5.16')) {
            parent::render_edit_tools();
        }
    }
}