<?php
/**
 * Tienda Blossom Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/checkout-cro.php';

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

/**
 * Resolve a WooCommerce product category link by slug or name, falling back to Shop.
 */
function tb_get_category_url( $slug, $fallback_name = '' ) {
    if ( class_exists( 'WooCommerce' ) ) {
        $term = get_term_by( 'slug', $slug, 'product_cat' );
        if ( ! $term && $fallback_name ) {
            $term = get_term_by( 'name', $fallback_name, 'product_cat' );
        }
        if ( $term && ! is_wp_error( $term ) ) {
            $link = get_term_link( $term );
            if ( ! is_wp_error( $link ) ) {
                return $link;
            }
        }
        return wc_get_page_permalink( 'shop' );
    }
    return home_url( '/#categorias' );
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
    $ver = wp_get_theme()->get( 'Version' ) ?: '3.0.0';

    wp_enqueue_style(
        'tiendablossom-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'tiendablossom-style',
        get_stylesheet_uri(),
        array( 'tiendablossom-fonts' ),
        $ver
    );

    wp_enqueue_script(
        'tiendablossom-script',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        $ver,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'tiendablossom_scripts' );

/**
 * Keep header cart counter in sync via WooCommerce AJAX fragments.
 */
function tiendablossom_cart_count_fragment( $fragments ) {
    if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
        return $fragments;
    }
    ob_start();
    ?>
    <span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
    <?php
    $fragments['span.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'tiendablossom_cart_count_fragment' );

/**
 * Display crawlable category filter pills above the WooCommerce shop loop.
 */
function tiendablossom_shop_category_pills() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'exclude'    => array( get_option( 'default_product_cat' ) ),
    ) );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        return;
    }

    $shop_url     = wc_get_page_permalink( 'shop' );
    $current_term = is_product_category() ? get_queried_object() : null;
    $current_slug = $current_term ? $current_term->slug : '';
    ?>
    <div class="blossom-cat-pills" aria-label="<?php echo esc_attr( tb_t( 'Filtrar por categoría', 'Filter by category' ) ); ?>">
        <a href="<?php echo esc_url( $shop_url ); ?>" class="cat-pill <?php echo '' === $current_slug ? 'is-active' : ''; ?>">
            <?php echo esc_html( tb_t( 'Todos', 'All' ) ); ?>
        </a>
        <?php foreach ( $terms as $term ) : ?>
            <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="cat-pill <?php echo $current_slug === $term->slug ? 'is-active' : ''; ?>">
                <?php echo esc_html( $term->name ); ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * Return the primary fallback boutique image URL based on product category.
 */
function tiendablossom_fallback_product_image_url( $product ) {
    $gallery = tiendablossom_fallback_product_gallery_urls( $product );
    return $gallery[0];
}

/**
 * Return a curated 3-angle boutique gallery per category when a product has no uploaded photos yet.
 */
function tiendablossom_fallback_product_gallery_urls( $product ) {
    $base = get_template_directory_uri() . '/assets/images/';
    if ( $product ) {
        $cats = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
        if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
            foreach ( $cats as $slug ) {
                if ( strpos( $slug, 'fragancia' ) !== false || strpos( $slug, 'corporal' ) !== false || strpos( $slug, 'perfume' ) !== false ) {
                    return array(
                        $base . 'prod-fragrance-detail.jpg',
                        $base . 'cat-fragrance.jpg',
                        $base . 'hero-banner.jpg',
                    );
                }
                if ( strpos( $slug, 'viste' ) !== false || strpos( $slug, 'moda' ) !== false || strpos( $slug, 'ropa' ) !== false || strpos( $slug, 'fashion' ) !== false ) {
                    return array(
                        $base . 'prod-fashion-detail.jpg',
                        $base . 'cat-fashion.jpg',
                        $base . 'hero-banner.jpg',
                    );
                }
                if ( strpos( $slug, 'joyeria' ) !== false || strpos( $slug, 'accesorio' ) !== false || strpos( $slug, 'jewelry' ) !== false ) {
                    return array(
                        $base . 'prod-jewelry-detail.jpg',
                        $base . 'cat-jewelry.jpg',
                        $base . 'hero-banner.jpg',
                    );
                }
            }
        }
    }
    return array(
        $base . 'prod-jewelry-detail.jpg',
        $base . 'cat-jewelry.jpg',
        $base . 'hero-banner.jpg',
    );
}

/**
 * Return real WooCommerce uploaded product + gallery URLs, or fall back to curated multi-angle boutique shots.
 */
function tiendablossom_get_product_gallery_urls( $product ) {
    $urls = array();
    if ( $product ) {
        $main_id = $product->get_image_id();
        if ( $main_id ) {
            $main_url = wp_get_attachment_image_url( $main_id, 'large' );
            if ( $main_url ) {
                $urls[] = $main_url;
            }
        }
        $gallery_ids = $product->get_gallery_image_ids();
        if ( ! empty( $gallery_ids ) ) {
            foreach ( $gallery_ids as $gid ) {
                $gurl = wp_get_attachment_image_url( $gid, 'large' );
                if ( $gurl && ! in_array( $gurl, $urls, true ) ) {
                    $urls[] = $gurl;
                }
            }
        }
    }
    if ( empty( $urls ) ) {
        return tiendablossom_fallback_product_gallery_urls( $product );
    }
    return $urls;
}

function tiendablossom_product_image_fallback( $image, $product, $size, $attr, $placeholder ) {
    if ( $product && ! $product->get_image_id() ) {
        $src = tiendablossom_fallback_product_image_url( $product );
        $alt = esc_attr( $product->get_name() );
        return '<img src="' . esc_url( $src ) . '" alt="' . $alt . '" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail blossom-fallback-img" loading="lazy" decoding="async" />';
    }
    return $image;
}
add_filter( 'woocommerce_product_get_image', 'tiendablossom_product_image_fallback', 10, 5 );

function tiendablossom_placeholder_img_src( $src ) {
    return get_template_directory_uri() . '/assets/images/prod-jewelry-detail.jpg';
}
add_filter( 'woocommerce_placeholder_img_src', 'tiendablossom_placeholder_img_src' );
