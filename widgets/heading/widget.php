<?php 

namespace ThemeCore\Elementor\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;

/**
 * Heading Class
 *
 * @since 1.0.0
 * 
 * @package ThemeCore
 */
class Heading extends Base {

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
		return __( 'Heading', 'theme-core' );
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
		return [ 'heading', 'title' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	// public function get_script_depends() {
	// 	return [];
	// }

	protected function register_content_controls() {
        $this->start_controls_section(
            'tc_section_title',
            [
                'label' => esc_html__('Section Title', 'theme-core'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'tc_title',
            [
                'label'       => 'Title',
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => '',
                'placeholder' => esc_html__('Type your title', 'theme-core'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
    }

	protected function register_style_controls() {
        // Add Elementor style controls here
        $this->start_controls_section(
            'tc_section_title_style',
            [
                'label' => esc_html__('Title', 'theme-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'tc_title_color',
            [
                'label'     => esc_html__('Color', 'theme-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tc_title_typography',
                'selector' => '{{WRAPPER}} .title',
            ]
        );

        $this->add_responsive_control(
            'tc_title_align',
            [
                'label' => esc_html__('Alignment', 'theme-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                    'title' => esc_html__('Left', 'theme-core'),
                    'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                    'title' => esc_html__('Center', 'theme-core'),
                    'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                    'title' => esc_html__('Right', 'theme-core'),
                    'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

	protected function render() {
		$settings = $this->get_settings_for_display();
        
		?>
		<div class="tc-section-title">
            <?php if(!empty($settings['tc_title'])) : ?>
            <p class="title"><?php print $settings['tc_title']; ?></p>
            <?php endif; ?>
        </div>
		<?php 
	}
}