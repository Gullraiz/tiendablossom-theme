<?php
/**
 * Tienda Blossom Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Determine active language ('es' or 'en') via ?lang= query param or cookie.
 */
function tiendablossom_init_language() {
    if ( isset( $_GET['lang'] ) ) {
        $lang = strtolower( sanitize_text_field( wp_unslash( $_GET['lang'] ) ) );
        if ( in_array( $lang, array( 'es', 'en' ), true ) ) {
            setcookie( 'tb_lang', $lang, time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH ?: '/' );
            $_COOKIE['tb_lang'] = $lang;
        }
    }
}
add_action( 'init', 'tiendablossom_init_language' );

function tiendablossom_get_lang() {
    if ( isset( $_GET['lang'] ) ) {
        $lang = strtolower( sanitize_text_field( wp_unslash( $_GET['lang'] ) ) );
        if ( in_array( $lang, array( 'es', 'en' ), true ) ) {
            return $lang;
        }
    }
    if ( isset( $_COOKIE['tb_lang'] ) && in_array( $_COOKIE['tb_lang'], array( 'es', 'en' ), true ) ) {
        return $_COOKIE['tb_lang'];
    }
    return 'es';
}

function tb_t( $es, $en ) {
    return tiendablossom_get_lang() === 'en' ? $en : $es;
}

function tiendablossom_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    // WooCommerce support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'tiendablossom' ),
        'footer'  => __( 'Footer Menu', 'tiendablossom' ),
    ) );
}
add_action( 'after_setup_theme', 'tiendablossom_setup' );

function tiendablossom_scripts() {
    wp_enqueue_style(
        'tiendablossom-fonts',
        'https://fonts.googleapis.com/css2?family=Fascinate+Inline&family=Frank+Ruhl+Libre:wght@700;900&family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'tiendablossom-style',
        get_stylesheet_uri(),
        array( 'tiendablossom-fonts' ),
        '1.1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'tiendablossom_scripts' );
