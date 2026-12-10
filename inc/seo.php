<?php
/**
 * Tienda Blossom — Google E-Commerce SEO & Structured Data Engine
 * Follows Google Search Central guidelines:
 * - Initial-HTML JSON-LD for Product Merchant Listings (offers, availability, return policy, shipping)
 * - BreadcrumbList, Organization, and WebSite SearchAction schema
 * - Self-referencing canonical, meta descriptions, Open Graph & Twitter Cards
 * - Automatically defers meta tags if Yoast SEO or Rank Math is active
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tb_has_seo_plugin() {
    return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'AIOSEO\\Plugin\\AIOSEO' );
}

/**
 * Output SEO Meta Tags, Canonical, Open Graph & Twitter Cards.
 */
function tiendablossom_seo_meta_tags() {
    if ( tb_has_seo_plugin() ) {
        return;
    }

    $site_name = get_bloginfo( 'name' ) ?: 'Tienda Blossom';
    $title     = wp_get_document_title();
    $desc      = get_bloginfo( 'description' ) ?: 'Tienda Blossom — Perfumes, Modas, Joyería y Accesorios. Envío rápido y pago seguro con Stripe.';
    $url       = home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
    $image     = get_template_directory_uri() . '/assets/images/hero-banner.jpg';
    $og_type   = 'website';

    if ( function_exists( 'is_product' ) && is_product() ) {
        global $post;
        $product = wc_get_product( $post->ID );
        if ( $product ) {
            $og_type = 'product';
            $raw_desc = $product->get_short_description() ?: $product->get_description();
            if ( $raw_desc ) {
                $desc = wp_trim_words( wp_strip_all_tags( $raw_desc ), 28, '...' );
            }
            $url = get_permalink( $product->get_id() );
            if ( $product->get_image_id() ) {
                $img_src = wp_get_attachment_image_url( $product->get_image_id(), 'large' );
                if ( $img_src ) {
                    $image = $img_src;
                }
            } elseif ( function_exists( 'tiendablossom_fallback_product_image_url' ) ) {
                $image = tiendablossom_fallback_product_image_url( $product );
            }
        }
    } elseif ( is_singular() ) {
        $url = get_permalink();
        $excerpt = get_the_excerpt();
        if ( $excerpt ) {
            $desc = wp_trim_words( wp_strip_all_tags( $excerpt ), 28, '...' );
        }
    }

    // Strip transient ?lang= from canonical so Google consolidates ranking signals cleanly.
    $canonical = remove_query_arg( 'lang', $url );
    ?>
    <meta name="description" content="<?php echo esc_attr( $desc ); ?>" />
    <link rel="canonical" href="<?php echo esc_url( $canonical ); ?>" />
    <meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>" />
    <meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>" />
    <meta property="og:title" content="<?php echo esc_attr( $title ); ?>" />
    <meta property="og:description" content="<?php echo esc_attr( $desc ); ?>" />
    <meta property="og:url" content="<?php echo esc_url( $canonical ); ?>" />
    <meta property="og:image" content="<?php echo esc_url( $image ); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>" />
    <meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>" />
    <meta name="twitter:image" content="<?php echo esc_url( $image ); ?>" />
    <?php
    if ( 'product' === $og_type && isset( $product ) && $product ) {
        $price = $product->get_price();
        if ( '' !== $price ) {
            ?>
            <meta property="product:price:amount" content="<?php echo esc_attr( $price ); ?>" />
            <meta property="product:price:currency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>" />
            <?php
        }
    }
}
add_action( 'wp_head', 'tiendablossom_seo_meta_tags', 2 );

/**
 * Output Initial-HTML JSON-LD Structured Data per Google Search Central E-Commerce Rules.
 */
function tiendablossom_jsonld_schema() {
    $graph     = array();
    $site_name = get_bloginfo( 'name' ) ?: 'Tienda Blossom';
    $home_url  = home_url( '/' );
    $tiktok    = function_exists( 'tb_mod' ) ? tb_mod( 'tb_social_tiktok', 'https://www.tiktok.com/@ariascarolina559' ) : 'https://www.tiktok.com/@ariascarolina559';
    $insta     = function_exists( 'tb_mod' ) ? tb_mod( 'tb_social_instagram', '' ) : '';

    $same_as = array_values( array_filter( array( $tiktok, $insta ) ) );

    // 1. Organization & WebSite on front page
    if ( is_front_page() ) {
        $graph[] = array(
            '@type' => 'Organization',
            '@id'   => $home_url . '#organization',
            'name'  => $site_name,
            'url'   => $home_url,
            'logo'  => get_template_directory_uri() . '/assets/images/hero-banner.jpg',
            'sameAs' => $same_as,
        );

        $graph[] = array(
            '@type'           => 'WebSite',
            '@id'             => $home_url . '#website',
            'url'             => $home_url,
            'name'            => $site_name,
            'potentialAction' => array(
                '@type'       => 'SearchAction',
                'target'      => $home_url . '?s={search_term_string}&post_type=product',
                'query-input' => 'required name=search_term_string',
            ),
        );
    }

    // 2. Product Merchant Listing + BreadcrumbList on Single Product Page
    if ( function_exists( 'is_product' ) && is_product() ) {
        global $post;
        $product = wc_get_product( $post->ID );
        if ( $product ) {
            $images = function_exists( 'tiendablossom_get_product_gallery_urls' )
                ? tiendablossom_get_product_gallery_urls( $product )
                : array();

            $availability = $product->is_in_stock()
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock';

            $price_valid_until = gmdate( 'Y-m-d', strtotime( '+1 year' ) );
            $currency          = get_woocommerce_currency();

            $offer = array(
                '@type'           => 'Offer',
                'url'             => get_permalink( $product->get_id() ),
                'priceCurrency'   => $currency,
                'price'           => $product->get_price() ?: '0.00',
                'priceValidUntil' => $price_valid_until,
                'availability'    => $availability,
                'itemCondition'   => 'https://schema.org/NewCondition',
                'hasMerchantReturnPolicy' => array(
                    '@type'                => 'MerchantReturnPolicy',
                    'applicableCountry'    => 'US',
                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                    'merchantReturnDays'   => 14,
                    'returnMethod'         => 'https://schema.org/ReturnByMail',
                    'returnFees'           => 'https://schema.org/FreeReturn',
                ),
            );

            $product_schema = array(
                '@type'       => 'Product',
                '@id'         => get_permalink( $product->get_id() ) . '#product',
                'name'        => $product->get_name(),
                'description' => wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ?: $product->get_name() ),
                'sku'         => $product->get_sku() ?: ( 'TB-' . $product->get_id() ),
                'image'       => $images,
                'brand'       => array(
                    '@type' => 'Brand',
                    'name'  => $site_name,
                ),
                'offers'      => $offer,
            );

            // Strictly follow Google rules: only output AggregateRating if genuine reviews exist.
            $review_count = (int) $product->get_review_count();
            $avg_rating   = (float) $product->get_average_rating();
            if ( $review_count > 0 && $avg_rating > 0 ) {
                $product_schema['aggregateRating'] = array(
                    '@type'       => 'AggregateRating',
                    'ratingValue' => $avg_rating,
                    'reviewCount' => $review_count,
                );
            }

            $graph[] = $product_schema;

            // BreadcrumbList
            $crumbs = array(
                array(
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => $home_url,
                ),
                array(
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Shop',
                    'item'     => wc_get_page_permalink( 'shop' ),
                ),
            );
            $terms = get_the_terms( $product->get_id(), 'product_cat' );
            $pos   = 3;
            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                $primary_term = $terms[0];
                $crumbs[] = array(
                    '@type'    => 'ListItem',
                    'position' => $pos++,
                    'name'     => $primary_term->name,
                    'item'     => get_term_link( $primary_term ),
                );
            }
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => $pos,
                'name'     => $product->get_name(),
                'item'     => get_permalink( $product->get_id() ),
            );

            $graph[] = array(
                '@type'           => 'BreadcrumbList',
                'itemListElement' => $crumbs,
            );
        }
    }

    if ( ! empty( $graph ) ) {
        $payload = array(
            '@context' => 'https://schema.org',
            '@graph'   => $graph,
        );
        echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}
add_action( 'wp_head', 'tiendablossom_jsonld_schema', 5 );

/**
 * Add preconnect hints for Google Fonts for faster LCP / Core Web Vitals.
 */
function tiendablossom_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'tiendablossom_resource_hints', 10, 2 );
