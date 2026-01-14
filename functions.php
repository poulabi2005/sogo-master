<?php
// Custom Post Type: Doctor
function Services(){
    $labels = array('name' => 'Services');
    $args = array( 
        'labels'      => $labels,
        'public'      => true,
       'supports'    => array('title', 'editor','thumbnail', 'excerpt', 'comments')
    );
    register_post_type('Services',$args);
}
add_action('init', 'Services');

// Custom Post Type: Medicine
function Rooms(){
    $labels = array('name' => 'Rooms');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments')
    );
    register_post_type('Rooms',$args);
}
add_action('init', 'Rooms');

//menu 
function Menus(){
    register_nav_menus(array(
        'header-menu'=>('Header Menu'),
        'footer-menu'=>('Footer Menu'),
        'footer-menu2'=>('Footer Menu2'),

        'menu_class'     => 'menu',

    ));
}
add_action('init','Menus');

function mytheme_custom_logo_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}



// Custom Post Type: offers
function offers(){
    $labels = array('name' => 'offers');
    $args = array( 
        'labels'      => $labels,
        'public'      => true,
       'supports'    => array('title', 'editor','thumbnail', 'excerpt', 'comments')
    );
    register_post_type('offers',$args);
}
add_action('init', 'offers');





// Custom Post Type: team
function team(){
    $labels = array('name' => 'team');
    $args = array( 
        'labels'      => $labels,
        'public'      => true,
       'supports'    => array('title', 'editor','thumbnail', 'excerpt', 'comments')
    );
    register_post_type('team',$args);
}
add_action('init', 'team');

add_action('after_setup_theme', 'mytheme_custom_logo_setup');
add_theme_support('post-thumbnails');

// Custom Post Type: events
function events(){
    $labels = array('name' => 'events');
    $args = array( 
        'labels'      => $labels,
        'public'      => true,
       'supports'    => array('title', 'editor','thumbnail', 'excerpt', 'comments')
    );
    register_post_type('events',$args);
}
add_action('init', 'events');



// Custom Post Type: menu_item
function menu_item(){
    $labels = array('name' => 'menu_item');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
       'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
      // 'menu_icon'   => 'dashicons-admin-users',//change post icon 
       'taxonomies' => array('category'),

    );
    register_post_type('menu_item',$args);
}
add_action('init', 'menu_item');

//enque style
function mytheme_enqueue_styles() {

    // Google Fonts
    wp_enqueue_style(
        'mytheme-google-fonts',
        '//fonts.googleapis.com/css?family=Roboto+Sans:400,700|Playfair+Display:400,700',
        array(),
        null
    );

    $theme_uri = get_template_directory_uri() . '/assents/css/';

    wp_enqueue_style('bootstrap', $theme_uri . 'bootstrap.min.css');
    wp_enqueue_style('animate', $theme_uri . 'animate.css');
    wp_enqueue_style('owl-carousel', $theme_uri . 'owl.carousel.min.css');
    wp_enqueue_style('aos', $theme_uri . 'aos.css');
    wp_enqueue_style('datepicker', $theme_uri . 'bootstrap-datepicker.css');
    wp_enqueue_style('timepicker', $theme_uri . 'jquery.timepicker.css');
    wp_enqueue_style('fancybox', $theme_uri . 'fancybox.min.css');

    // Icons
    wp_enqueue_style(
        'ionicons',
        get_template_directory_uri() . '/assents/fonts/ionicons/css/ionicons.min.css'
    );

    wp_enqueue_style(
        'fontawesome',
        get_template_directory_uri() . '/assents/fonts/fontawesome/css/font-awesome.min.css'
    );

    // Theme Style
    wp_enqueue_style('mytheme-style', $theme_uri . 'style.css');
}

add_action('wp_enqueue_scripts', 'mytheme_enqueue_styles');



function mytheme_enqueue_scripts() {

    $theme_js = get_template_directory_uri() . '/assents/js/';

    wp_enqueue_script('jquery-3', $theme_js . 'jquery-3.3.1.min.js', array(), null, true);
    wp_enqueue_script('jquery-migrate', $theme_js . 'jquery-migrate-3.0.1.min.js', array('jquery-3'), null, true);

    wp_enqueue_script('popper', $theme_js . 'popper.min.js', array('jquery-3'), null, true);
    wp_enqueue_script('bootstrap', $theme_js . 'bootstrap.min.js', array('jquery-3'), null, true);

    wp_enqueue_script('owl', $theme_js . 'owl.carousel.min.js', array('jquery-3'), null, true);
    wp_enqueue_script('stellar', $theme_js . 'jquery.stellar.min.js', array('jquery-3'), null, true);
    wp_enqueue_script('fancybox', $theme_js . 'jquery.fancybox.min.js', array('jquery-3'), null, true);

    wp_enqueue_script('aos', $theme_js . 'aos.js', array('jquery-3'), null, true);
    wp_enqueue_script('datepicker', $theme_js . 'bootstrap-datepicker.js', array('jquery-3'), null, true);
    wp_enqueue_script('timepicker', $theme_js . 'jquery.timepicker.min.js', array('jquery-3'), null, true);

    // Main theme script
    wp_enqueue_script('theme-main', $theme_js . 'main.js', array('jquery-3'), null, true);
}

add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');

?>

