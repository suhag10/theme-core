<?php 

namespace ThemeCore\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Pages Class
 * 
 * @since 1.0.0
 * 
 * @package ThemeCore
 */
class Pages {

    /**
     * ThemeCore dashboard handler
     * 
     * @since 1.0.0
     *
     * @return void
     */
    public function admin_pages() {
        $page = isset( $_GET['page'] ) ? wp_unslash($_GET['page']): 'dashboard';
        
        switch ( $page ) {
            
            case 'dashboard':
            default:
                $template = '/admin/dashboard.php';
                break;
        }

        if (file_exists( THEME_CORE_TEMPLATE_PATH . $template )) {
            include_once THEME_CORE_TEMPLATE_PATH . $template;
        }
    }
}