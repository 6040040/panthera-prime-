<?php
function panthera_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    
    // NIEUW: Registreer een dynamisch menu
    register_nav_menus(array(
        'primary' => 'Hoofdmenu'
    ));
}
add_action('after_setup_theme', 'panthera_theme_setup');

function panthera_enqueue_styles() {
    wp_enqueue_style('panthera-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Oswald:wght@500;700&display=swap', array(), null);
    wp_enqueue_style('panthera-style', get_template_directory_uri() . '/style.css', array(), time(), 'all');
}
add_action('wp_enqueue_scripts', 'panthera_enqueue_styles');
?>