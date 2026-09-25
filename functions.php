<?php
require_once get_template_directory() . '/inc/ajax-handlers.php';

function themeStyles(){
    wp_enqueue_style('derham-style', get_stylesheet_uri());
}
function register_my_menu() {
  register_nav_menu('header-menu',__( 'Header Menu' ));
}
add_action( 'init', 'register_my_menu' );
add_theme_support( 'post-thumbnails' );
function themeWidgets() {
    register_sidebar( array(
        'name'          => 'Pääsivupalkki',
        'id'            => 'sidebar-1',
        'description'   => 'Tämä alue näkyy artikkelien vieressä.',
        
        'before_widget' => '<div class="widget">', 
        'after_widget'  => '</div>',
        
        'before_title'  => '<h3 class="widget-header">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'themeWidgets' );

function enqueue_scripts() {
    wp_enqueue_script(
        'load-more',
        get_template_directory_uri() . '/js/load-more.js',
        array(),
        '1.0.0',
        true
    );

    wp_localize_script( 'load-more', 'loadMoreData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'load_more_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'enqueue_scripts' );