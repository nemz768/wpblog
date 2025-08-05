<?php

function wpblog_setup () {
   load_theme_textdomain('wpblog');

   add_theme_support('title-tag');
   add_theme_support('custom-logo', array('height' => 31, 'width' => 134, 'flex-height' => true));

   add_theme_support('post-thumbnails');
   set_post_thumbnail_size( 730, 446 );

   add_theme_support('html5',
    array('search_form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    add_theme_support('post_formats', array(
        'aside',
        'image',
        'video',
        'gallery'
    ));

    register_nav_menu('primary', 'Primary_menu');


}

add_action('after_setup_theme', 'wpblog_setup');

function wpblog_enqueue_scripts() {
    // --- СТИЛИ ---
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css');
    wp_enqueue_style('animate', get_template_directory_uri() . '/css/animate.min.css');
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/css/font-awesome.min.css');
    wp_enqueue_style('style-css', get_stylesheet_uri()); // твой основной стиль

    // --- СКРИПТЫ ---

    // jQuery (WordPress подключает свою версию, не надо использовать Google CDN)
    wp_enqueue_script('jquery');

    // Bootstrap (зависит от jQuery)
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/js/bootstrap.min.js', ['jquery'], null, true);

    // CSS3 Animate It
    wp_enqueue_script('css3-animate-it', get_template_directory_uri() . '/js/css3-animate-it.js', ['jquery'], null, true);

    // jQuery Easing (CDN)
    wp_enqueue_script('jquery-easing', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.3/jquery.easing.min.js', ['jquery'], '1.3', true);

    // Custom theme script (agency.js)
    wp_enqueue_script('agency', get_template_directory_uri() . '/js/agency.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'wpblog_enqueue_scripts');

?>



<?php

function wpblog_pagination( $args = array() ) {

    $defaults = array(
        'range'           => 4,
        'custom_query'    => FALSE,
        'previous_string' => __( 'Previous', 'text-domain' ),
        'next_string'     => __( 'Next', 'text-domain' ),
        'before_output'   => '<div class="post-nav"><ul class="page-numbers">',
        'after_output'    => '</ul></div>'
    );

    $args = wp_parse_args(
        $args,
        apply_filters( 'wp_bootstrap_pagination_defaults', $defaults )
    );

    $args['range'] = (int) $args['range'] - 1;
    if ( !$args['custom_query'] )
        $args['custom_query'] = @$GLOBALS['wp_query'];
    $count = (int) $args['custom_query']->max_num_pages;
    $page  = intval( get_query_var( 'paged' ) );
    $ceil  = ceil( $args['range'] / 2 );

    if ( $count <= 1 )
        return FALSE;

    if ( !$page )
        $page = 1;

    if ( $count > $args['range'] ) {
        if ( $page <= $args['range'] ) {
            $min = 1;
            $max = $args['range'] + 1;
        } elseif ( $page >= ($count - $ceil) ) {
            $min = $count - $args['range'];
            $max = $count;
        } elseif ( $page >= $args['range'] && $page < ($count - $ceil) ) {
            $min = $page - $ceil;
            $max = $page + $ceil;
        }
    } else {
        $min = 1;
        $max = $count;
    }

    $echo = '';
    $previous = intval($page) - 1;
    $previous = esc_attr( get_pagenum_link($previous) );


    if ( $previous && (1 != $page) )
        $echo .= '<li><a href="' . $previous . '" class="page-numbers" title="' . __( 'previous', 'text-domain') . '">' . $args['previous_string'] . '</a></li>';

    if ( !empty($min) && !empty($max) ) {
        for( $i = $min; $i <= $max; $i++ ) {
            if ($page == $i) {
                $echo .= '<li class="active"><span class="page-numbers current">' . str_pad( (int)$i, 1, '0', STR_PAD_LEFT ) . '</span></li>';
            } else {
                $echo .= sprintf( '<li><a href="%s" class="page-numbers">%2d</a></li>', esc_attr( get_pagenum_link($i) ), $i );
            }
        }
    }

    $next = intval($page) + 1;
    $next = esc_attr( get_pagenum_link($next) );
    if ($next && ($count != $page) )
        $echo .= '<li><a href="' . $next . '"  class="page-numbers" title="' . __( 'next', 'text-domain') . '">' . $args['next_string'] . '</a></li>';

    if ( isset($echo) )
        echo $args['before_output'] . $echo . $args['after_output'];
}

function wpblog_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Main Sidebar', 'wpblog' ),
		'id'            => 'sidebar-1',
		'before_widget' => ' <div id="%1$s" class="sidebar_wrap %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="side_bar_heading"><h6>',
		'after_title'   => '</h6></div>',
	) );

}
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );
add_action('widgets_init', 'wpblog_widgets_init');