<?php
/**
 * Tienda Blossom — 100% Custom Editable WordPress Customizer
 * Accessible via Appearance > Customize > Tienda Blossom Storefront
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helper to fetch a bilingual theme mod with sensible defaults.
 */
function tb_mod( $key, $default = '' ) {
    $val = get_theme_mod( $key, $default );
    return ( '' === $val || null === $val ) ? $default : $val;
}

function tb_mod_lang( $base_key, $default_es, $default_en ) {
    $lang = function_exists( 'tiendablossom_get_lang' ) ? tiendablossom_get_lang() : 'es';
    if ( 'en' === $lang ) {
        return tb_mod( $base_key . '_en', $default_en );
    }
    return tb_mod( $base_key . '_es', $default_es );
}

function tiendablossom_customize_register( $wp_customize ) {
    $wp_customize->add_panel( 'tb_storefront_panel', array(
        'title'       => __( 'Tienda Blossom — Storefront & Branding', 'tiendablossom' ),
        'description' => __( 'Edit every section, image, color, policy, and bilingual text across Tienda Blossom without writing code.', 'tiendablossom' ),
        'priority'    => 25,
    ) );

    /* =========================================================================
       1. COLORS & BRANDING
    ========================================================================= */
    $wp_customize->add_section( 'tb_colors_section', array(
        'title' => __( '1. Brand Colors', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $colors = array(
        'tb_color_accent' => array( 'Primary Accent (Terracotta Rose)', '#A34040' ),
        'tb_color_blush'  => array( 'Soft Blush Border / Highlight', '#FFE3E3' ),
        'tb_color_cream'  => array( 'Warm Cream Surface', '#FAF9ED' ),
    );
    foreach ( $colors as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
            'label'   => $cfg[0],
            'section' => 'tb_colors_section',
        ) ) );
    }

    /* =========================================================================
       2. ANNOUNCEMENT BAR
    ========================================================================= */
    $wp_customize->add_section( 'tb_announcement_section', array(
        'title' => __( '2. Top Announcement Bar', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $wp_customize->add_setting( 'tb_announcement_show', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp_customize->add_control( 'tb_announcement_show', array(
        'label'   => __( 'Show Announcement Bar', 'tiendablossom' ),
        'section' => 'tb_announcement_section',
        'type'    => 'checkbox',
    ) );

    $wp_customize->add_setting( 'tb_announcement_es', array(
        'default'           => 'Envío gratis en pedidos mayores a $75 · Pago 100% seguro con Stripe',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'tb_announcement_es', array(
        'label'   => __( 'Announcement Text (Español)', 'tiendablossom' ),
        'section' => 'tb_announcement_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'tb_announcement_en', array(
        'default'           => 'Free shipping on orders over $75 · 100% secure Stripe checkout',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'tb_announcement_en', array(
        'label'   => __( 'Announcement Text (English)', 'tiendablossom' ),
        'section' => 'tb_announcement_section',
        'type'    => 'text',
    ) );

    /* =========================================================================
       3. HERO SECTION
    ========================================================================= */
    $wp_customize->add_section( 'tb_hero_section', array(
        'title' => __( '3. Homepage Hero', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $wp_customize->add_setting( 'tb_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'tb_hero_image', array(
        'label'   => __( 'Hero Background Image', 'tiendablossom' ),
        'section' => 'tb_hero_section',
    ) ) );

    $hero_fields = array(
        'tb_hero_kicker_es'   => array( 'Kicker (ES)', 'Perfumes, Modas y Accesorios' ),
        'tb_hero_kicker_en'   => array( 'Kicker (EN)', 'Perfumes, Fashion & Accessories' ),
        'tb_hero_title'       => array( 'Hero Main Title', 'BLOSSOM' ),
        'tb_hero_subtitle_es' => array( 'Subtitle (ES)', 'Todo lo que amas en un solo lugar' ),
        'tb_hero_subtitle_en' => array( 'Subtitle (EN)', 'Everything you love in one place' ),
        'tb_hero_cta_es'      => array( 'Button Text (ES)', 'Explorar tienda' ),
        'tb_hero_cta_en'      => array( 'Button Text (EN)', 'Shop Collection' ),
    );
    foreach ( $hero_fields as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $cfg[0],
            'section' => 'tb_hero_section',
            'type'    => 'text',
        ) );
    }

    /* =========================================================================
       4. COLLECTIONS (3 CARDS)
    ========================================================================= */
    $wp_customize->add_section( 'tb_collections_section', array(
        'title' => __( '4. Homepage Collections (3 Cards)', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $collections = array(
        1 => array(
            'label'   => 'Collection 1 (Fragrances)',
            't_es'    => 'Cuidado Corporal y Fragancias',
            't_en'    => 'Body Care & Fragrances',
            'd_es'    => 'No solo es una fragancia, es la forma en que quieres que te recuerden.',
            'd_en'    => 'More than a fragrance—it is how you want to be remembered.',
            'cta_es'  => 'Explorar productos',
            'cta_en'  => 'Explore products',
        ),
        2 => array(
            'label'   => 'Collection 2 (Fashion)',
            't_es'    => 'Viste con Actitud',
            't_en'    => 'Dress with Attitude',
            'd_es'    => 'Encuentra piezas que te hagan sentir tan bien como te ves.',
            'd_en'    => 'Find pieces that make you feel as good as you look.',
            'cta_es'  => 'Explorar looks',
            'cta_en'  => 'Explore looks',
        ),
        3 => array(
            'label'   => 'Collection 3 (Jewelry)',
            't_es'    => 'Joyería y Accesorios',
            't_en'    => 'Jewelry & Accessories',
            'd_es'    => 'Elegancia en cada detalle: collares, aretes, pulseras y más.',
            'd_en'    => 'Elegance in every detail: necklaces, earrings, bracelets & more.',
            'cta_es'  => 'Explorar tu pieza perfecta',
            'cta_en'  => 'Find your perfect piece',
        ),
    );

    foreach ( $collections as $idx => $c ) {
        $wp_customize->add_setting( "tb_col{$idx}_img", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "tb_col{$idx}_img", array(
            'label'   => $c['label'] . ' — Image',
            'section' => 'tb_collections_section',
        ) ) );

        $subfields = array(
            "tb_col{$idx}_title_es" => array( $c['label'] . ' Title (ES)', $c['t_es'] ),
            "tb_col{$idx}_title_en" => array( $c['label'] . ' Title (EN)', $c['t_en'] ),
            "tb_col{$idx}_desc_es"  => array( $c['label'] . ' Description (ES)', $c['d_es'] ),
            "tb_col{$idx}_desc_en"  => array( $c['label'] . ' Description (EN)', $c['d_en'] ),
            "tb_col{$idx}_cta_es"   => array( $c['label'] . ' Button (ES)', $c['cta_es'] ),
            "tb_col{$idx}_cta_en"   => array( $c['label'] . ' Button (EN)', $c['cta_en'] ),
        );
        foreach ( $subfields as $sid => $scfg ) {
            $wp_customize->add_setting( $sid, array(
                'default'           => $scfg[1],
                'sanitize_callback' => 'sanitize_text_field',
            ) );
            $wp_customize->add_control( $sid, array(
                'label'   => $scfg[0],
                'section' => 'tb_collections_section',
                'type'    => 'text',
            ) );
        }
    }

    /* =========================================================================
       5. PRODUCT PAGE POLICIES & TRUST
    ========================================================================= */
    $wp_customize->add_section( 'tb_product_section', array(
        'title' => __( '5. Product Page Shipping & Returns', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $prod_fields = array(
        'tb_shipping_es' => array( 'Shipping Accordion (ES)', 'Procesamos tu pedido en 1–2 días hábiles con número de seguimiento. Envío gratis en compras mayores a $75.' ),
        'tb_shipping_en' => array( 'Shipping Accordion (EN)', 'Orders are processed within 1–2 business days with full tracking. Free shipping on orders over $75.' ),
        'tb_returns_es'  => array( 'Returns & Care Accordion (ES)', 'Devoluciones y cambios sencillos durante 14 días en productos sin usar en su empaque original. Guarda tu joyería en un lugar seco lejos de perfumes directos.' ),
        'tb_returns_en'  => array( 'Returns & Care Accordion (EN)', 'Easy 14-day returns and exchanges on unworn items in original packaging. Store jewelry in a dry pouch away from direct perfume spray.' ),
    );
    foreach ( $prod_fields as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => 'sanitize_textarea_field',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $cfg[0],
            'section' => 'tb_product_section',
            'type'    => 'textarea',
        ) );
    }

    /* =========================================================================
       6. CONTACT, SOCIAL & FOOTER
    ========================================================================= */
    $wp_customize->add_section( 'tb_contact_section', array(
        'title' => __( '6. Contact, WhatsApp & Socials', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $contact_fields = array(
        'tb_contact_email'    => array( 'Support Email', 'hola@tiendablossom.com', 'email' ),
        'tb_contact_whatsapp' => array( 'WhatsApp Number (digits with country code, e.g. 50432881558)', '50432881558', 'text' ),
        'tb_social_tiktok'    => array( 'TikTok URL', 'https://www.tiktok.com/@ariascarolina559', 'url' ),
        'tb_social_facebook'  => array( 'Facebook URL', 'https://www.facebook.com/share/14ZfaoixTV3/', 'url' ),
        'tb_social_instagram' => array( 'Instagram URL (optional)', '', 'url' ),
        'tb_story_title_es'   => array( 'Story Band Title (ES)', 'Tienda Blossom 🌸 — En Tendencia', 'text' ),
        'tb_story_title_en'   => array( 'Story Band Title (EN)', 'Tienda Blossom 🌸 — Trending Boutique', 'text' ),
        'tb_story_body_es'    => array( 'Story Band Text (ES)', 'Un lugar para encontrar ropa, joyería, fragancias y accesorios en tendencia. Más de 4,200 seguidoras y 61K+ likes en TikTok nos respaldan.', 'textarea' ),
        'tb_story_body_en'    => array( 'Story Band Text (EN)', 'Your boutique for trending fashion, jewelry, fragrances, and accessories. Loved by 4,200+ followers and 61K+ likes on TikTok.', 'textarea' ),
    );
    foreach ( $contact_fields as $id => $cfg ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $cfg[1],
            'sanitize_callback' => ( 'url' === $cfg[2] ) ? 'esc_url_raw' : 'sanitize_text_field',
        ) );
        $wp_customize->add_control( $id, array(
            'label'   => $cfg[0],
            'section' => 'tb_contact_section',
            'type'    => $cfg[2],
        ) );
    }
}
add_action( 'customize_register', 'tiendablossom_customize_register' );

/**
 * Output Customizer CSS variables dynamically.
 */
function tiendablossom_customizer_css() {
    $accent = sanitize_hex_color( get_theme_mod( 'tb_color_accent', '#A34040' ) ) ?: '#A34040';
    $blush  = sanitize_hex_color( get_theme_mod( 'tb_color_blush', '#FFE3E3' ) ) ?: '#FFE3E3';
    $cream  = sanitize_hex_color( get_theme_mod( 'tb_color_cream', '#FAF9ED' ) ) ?: '#FAF9ED';
    ?>
    <style id="tiendablossom-customizer-vars">
        :root {
            --blossom-accent: <?php echo esc_html( $accent ); ?>;
            --blossom-blush: <?php echo esc_html( $blush ); ?>;
            --blossom-cream: <?php echo esc_html( $cream ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'tiendablossom_customizer_css', 20 );
