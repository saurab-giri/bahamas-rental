<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'ultrapress_parent_locale_css' ) ):
    function ultrapress_parent_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'ultrapress_parent_locale_css' );

if ( !function_exists( 'ultrapress_parent_css' ) ):
    function ultrapress_parent_css() {
        wp_enqueue_style( 'ultrapress-parent', trailingslashit( get_template_directory_uri() ) . 'style.css', array() );
        wp_enqueue_style( 'ultrapress-child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'ultrapress-parent' ),filemtime(get_stylesheet_directory() . "/style.css" ) );
		wp_enqueue_script('ultrapress-child-js', get_stylesheet_directory_uri() . '/main.js', array('jquery'), filemtime(get_stylesheet_directory() . "/main.js" ));
		wp_localize_script('ultrapress-child-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('custom_ajax_nonce') // Optional for security
    ));
		
		wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css', array(), '1.8.1');
    	wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css', array(), '1.8.1');
    	wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js', array('jquery'), '1.8.1', true);
    }
endif;
add_action( 'wp_enqueue_scripts', 'ultrapress_parent_css', 10 );

// END ENQUEUE PARENT ACTION

function custom_admin_styles_scripts() {
	wp_enqueue_style('custom-admin-css', get_stylesheet_directory_uri() . '/admin-style.css', filemtime(get_stylesheet_directory() . "/admin-style.css" ),filemtime(get_stylesheet_directory() . "/admin-style.css" ));
    wp_enqueue_script('custom-admin-js', get_stylesheet_directory_uri() . '/admin-script.js', array('jquery'),filemtime(get_stylesheet_directory() . "/admin-script.js" ));
}
add_action('admin_enqueue_scripts', 'custom_admin_styles_scripts');


// include necessary files
require get_stylesheet_directory() . "/custom-post-type/custom-fields.php";
require get_stylesheet_directory() . "/custom-post-type/custom-post-type.php";
require get_stylesheet_directory() . "/shortcodes/product-archive-shortcode.php";
require get_stylesheet_directory() . "/shortcodes/home-product-list.php";
require get_stylesheet_directory() . "/shortcodes/contact-page-form-shortcode.php";
require get_stylesheet_directory() . "/inc/savedata.php";
require get_stylesheet_directory() . "/inc/displaydata.php";

// RETURN CURRENT YEAR
function currentYear( $atts ){

    return date('Y');

}

add_shortcode( 'year', 'currentYear' );

function create_request_quote_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'request_quote_table';

    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(255) NOT NULL,
            comments TEXT NOT NULL,
			started_date VARCHAR(255) NOT NULL,
			end_date VARCHAR(255) NOT NULL,
			quantity INT(255) NOT NULL,
            title VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}

add_action('after_setup_theme', 'create_request_quote_table');

function get_category_product_count() {
    if (isset($_POST['category'])) {
        $category_slug = sanitize_text_field($_POST['category']);

        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $category_slug,
                ),
            ),
        );

        $query = new WP_Query($args);
        echo $query->found_posts;
        wp_die();
    }
}
add_action('wp_ajax_get_category_count', 'get_category_product_count');
add_action('wp_ajax_nopriv_get_category_count', 'get_category_product_count');
