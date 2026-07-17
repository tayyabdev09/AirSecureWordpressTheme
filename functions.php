<?php
/**
 * Air Secure Theme Functions and Definitions
 */

function air_secure_assets() {
    // Enqueue Google Fonts
    wp_enqueue_style( 'air-secure-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap', array(), null );

    // Enqueue Main Theme Stylesheet (metadata file)
    wp_enqueue_style( 'air-secure-main-style', get_stylesheet_uri() );

    // Enqueue custom CSS file inside /assets/css/
    wp_enqueue_style( 'air-secure-custom-style', get_theme_file_uri( '/assets/css/style.css' ), array(), '1.0' );

    // Enqueue Script file
    wp_enqueue_script( 'air-secure-script', get_theme_file_uri( '/assets/js/script.js' ), array(), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'air_secure_assets' );

function air_secure_setup() {
    // Add default WordPress features
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'air_secure_setup' );


add_theme_support( 'editor-styles' );
add_editor_style( 'editor-style.css' );