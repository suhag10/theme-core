<?php 

namespace ThemeCore\WordPress\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists('WP_Query') ) {
	require_once ABSPATH . 'wp-includes/class-wp-query.php';
}

use WP_Query;

/**
 * WP_Recent_Post Class
 * 
 * @category 	Widgets
 * @package 	WP_Recent_Post
 * @version 	1.0.0
 * @extends 	ThemeCore\WordPress\Widgets\Base
 */
class WP_Recent_Post extends Base {

	public function get_title() {}
    public function get_description() {}

	public function widget($args, $instance) {

		extract($args);
	 	echo $before_widget;

	 	if($instance['title']) : 
	     	echo $before_title;
	     	echo apply_filters( 'widget_title', $instance['title'] );
	     	echo $after_title;
     	endif;

		?>
		<div class="tc-wp-recent-post">
		    <!-- code -->
		</div>
		<?php 

		echo $after_widget;
	}

	public function form($instance) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : '';
		
		?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>">Title</label>
			<input type="text" name="<?php echo $this->get_field_name('title'); ?>" 
		    	id="<?php echo $this->get_field_id('title'); ?>" 
		    	value="<?php echo esc_attr( $title ); ?>" 
		    	class="widefat">
		</p>
		<?php 
	}
}
