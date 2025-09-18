<?php 

namespace ThemeCore\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

use \Elementor\Controls_Manager;

/**
 * WC_Product Class
 *
 * @since 1.0.0
 * 
 * @package ThemeCore
 */
class WC_Product extends Base {

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'WC Product', 'theme-core' );
	}
    
    /**
	 * Retrieve the widget keywords.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget keywords.
	 */
	public function get_keywords() {
		return [ 'wc product', 'woocommerce', 'product' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	// public function get_script_depends() {
	// 	return [ 'script-handle' ];
	// }

	protected function register_content_controls() {
		$this->start_controls_section(
            'tc_layout',
            [
                'label' => esc_html__('Design Layout', 'theme-core'),
				'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'tc_design_style',
            [
                'label' => esc_html__('Select Layout', 'theme-core'),
                'type'  => Controls_Manager::SELECT,
                'options' => [
                    'layout-1' => esc_html__('Layout 1', 'theme-core'),
                    'layout-2' => esc_html__('Layout 2', 'theme-core'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();
	}

	protected function register_style_controls() {
        // code...
    }

	protected function render() {
		$settings = $this->get_settings_for_display();

		?>
		<div class="tc-product-area">
			<!-- code -->
		</div>
		<?php 
	}
}
