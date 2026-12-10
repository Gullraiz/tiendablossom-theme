<?php
/**
 * Tienda Blossom — 100% Custom Editable WordPress Customizer (v3.0.0 Mood Board Edition)
 * Accessible via Appearance > Customize > Tienda Blossom — Storefront & Branding
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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
        'description' => __( '100% custom editable brand colors, hero slider, collections, policies, and bilingual copy.', 'tiendablossom' ),
        'priority'    => 25,
    ) );

    /* 1. BRAND COLORS (Mood Board System) */
    $wp_customize->add_section( 'tb_colors_section', array(
        'title' => __( '1. Brand Colors (Mood Board)', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $colors = array(
        'tb_color_aubergine' => array( 'Currant Aubergine (Primary Luxury Velvet)', '#3B1E30' ),
        'tb_color_lilac'     => array( 'Muted Lilac (Soft Silk Accent)', '#C4B2C8' ),
        'tb_color_gold'      => array( 'Honey Amber Gold (Polished Antique Brass)', '#D49E52' ),
        'tb_color_ecru'      => array( 'Pale Ecru (Woven Silk Linen Background)', '#F6F3EE' ),
        'tb_color_charcoal'  => array( 'Obsidian Charcoal (Grounding Contrast)', '#1E191D' ),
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

    /* 2. ANNOUNCEMENT BAR */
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
        'default'           => '✦ ENVÍO GRATIS EN PEDIDOS MAYORES A $75 • PAGO 100% SEGURO CON STRIPE',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'tb_announcement_es', array(
        'label'   => __( 'Announcement Text (Español)', 'tiendablossom' ),
        'section' => 'tb_announcement_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'tb_announcement_en', array(
        'default'           => '✦ COMPLIMENTARY SHIPPING ON ORDERS OVER $75 • 100% SECURE STRIPE CHECKOUT',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'tb_announcement_en', array(
        'label'   => __( 'Announcement Text (English)', 'tiendablossom' ),
        'section' => 'tb_announcement_section',
        'type'    => 'text',
    ) );

    /* 3. HERO SLIDER (3 SLIDES) */
    $wp_customize->add_section( 'tb_hero_section', array(
        'title' => __( '3. Homepage Hero Slider', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $slides = array(
        1 => array(
            'label'      => 'Slide 1 (Boutique)',
            'title'      => 'BLOSSOM',
            'script_es'  => 'en plena floración',
            'script_en'  => 'in full bloom',
            'sub_es'     => 'Joyería Fina, Moda y Fragancias',
            'sub_en'     => 'Jewelry, Clothing & Fragrances',
        ),
        2 => array(
            'label'      => 'Slide 2 (Fine Jewelry)',
            'title'      => 'FINE JEWELRY',
            'script_es'  => 'brillo atemporal',
            'script_en'  => 'timeless radiance',
            'sub_es'     => 'Oro 18k, Perlas y Piedras Seleccionadas',
            'sub_en'     => '18k Gold, Pearls & Curated Gemstones',
        ),
        3 => array(
            'label'      => 'Slide 3 (Apparel & Scents)',
            'title'      => 'SILK & SCENTS',
            'script_es'  => 'elegancia inolvidable',
            'script_en'  => 'unforgettable allure',
            'sub_es'     => 'Siluetas Femeninas y Fragancias Exclusivas',
            'sub_en'     => 'Feminine Silhouettes & Signature Perfumes',
        ),
    );

    foreach ( $slides as $idx => $s ) {
        $wp_customize->add_setting( "tb_slide{$idx}_img", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "tb_slide{$idx}_img", array(
            'label'   => $s['label'] . ' — Background Image',
            'section' => 'tb_hero_section',
        ) ) );

        $fields = array(
            "tb_slide{$idx}_title"     => array( $s['label'] . ' — Main Display Title', $s['title'] ),
            "tb_slide{$idx}_script_es" => array( $s['label'] . ' — Cursive Subtitle (ES)', $s['script_es'] ),
            "tb_slide{$idx}_script_en" => array( $s['label'] . ' — Cursive Subtitle (EN)', $s['script_en'] ),
            "tb_slide{$idx}_sub_es"    => array( $s['label'] . ' — Tagline (ES)', $s['sub_es'] ),
            "tb_slide{$idx}_sub_en"    => array( $s['label'] . ' — Tagline (EN)', $s['sub_en'] ),
        );
        foreach ( $fields as $fid => $fcfg ) {
            $wp_customize->add_setting( $fid, array(
                'default'           => $fcfg[1],
                'sanitize_callback' => 'sanitize_text_field',
            ) );
            $wp_customize->add_control( $fid, array(
                'label'   => $fcfg[0],
                'section' => 'tb_hero_section',
                'type'    => 'text',
            ) );
        }
    }

    /* 4. ARCHED COLLECTIONS (3 CARDS) */
    $wp_customize->add_section( 'tb_collections_section', array(
        'title' => __( '4. Arched Collections (3 Cards)', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $collections = array(
        1 => array(
            'label'  => 'Collection 1 (Fine Jewelry)',
            't_es'   => 'Joyería Fina',
            't_en'   => 'Fine Jewelry',
            'd_es'   => 'Elegancia en cada detalle: collares, aretes, pulseras y relojes.',
            'd_en'   => 'Elegance in every detail: layered necklaces, earrings, bracelets & watches.',
            'cta_es' => 'Explorar joyería',
            'cta_en' => 'Explore Jewelry',
        ),
        2 => array(
            'label'  => 'Collection 2 (Silk & Linen Apparel)',
            't_es'   => 'Moda y Seda',
            't_en'   => 'Silk & Linen',
            'd_es'   => 'Piezas femeninas que te hacen sentir tan bien como te ves.',
            'd_en'   => 'Feminine silhouettes and handbags that feel as refined as they look.',
            'cta_es' => 'Explorar looks',
            'cta_en' => 'Explore Apparel',
        ),
        3 => array(
            'label'  => 'Collection 3 (Signature Scents)',
            't_es'   => 'Fragancias Exclusivas',
            't_en'   => 'Signature Scents',
            'd_es'   => 'Perfumes, cuidado corporal y velas aromáticas inolvidables.',
            'd_en'   => 'Fine perfumes, body care rituals, and warm scented candles.',
            'cta_es' => 'Explorar fragancias',
            'cta_en' => 'Explore Scents',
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

    /* 5. PRODUCT PAGE SHIPPING & RETURNS */
    $wp_customize->add_section( 'tb_product_section', array(
        'title' => __( '5. Product Page Shipping & Returns', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $prod_fields = array(
        'tb_shipping_es' => array( 'Shipping Accordion (ES)', 'Procesamos tu pedido en 1–2 días hábiles con seguimiento completo. Envío gratis en compras mayores a $75.' ),
        'tb_shipping_en' => array( 'Shipping Accordion (EN)', 'Orders are processed within 1–2 business days with full tracking. Complimentary shipping on orders over $75.' ),
        'tb_returns_es'  => array( 'Returns & Care Accordion (ES)', 'Devoluciones y cambios sencillos durante 14 días en productos sin usar en su empaque original. Guarda tu joyería en un lugar seco lejos de perfumes directos.' ),
        'tb_returns_en'  => array( 'Returns & Care Accordion (EN)', 'Easy 14-day returns and exchanges on unworn items in original packaging. Store fine jewelry in a dry silk pouch away from direct perfume spray.' ),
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

    /* 6. CONTACT, WHATSAPP & SOCIALS */
    $wp_customize->add_section( 'tb_contact_section', array(
        'title' => __( '6. Contact, WhatsApp & Socials', 'tiendablossom' ),
        'panel' => 'tb_storefront_panel',
    ) );

    $contact_fields = array(
        'tb_contact_email'    => array( 'Support Email', 'hola@tiendablossom.com', 'email' ),
        'tb_contact_whatsapp' => array( 'WhatsApp Number (digits with country code)', '50432881558', 'text' ),
        'tb_social_tiktok'    => array( 'TikTok URL', 'https://www.tiktok.com/@ariascarolina559', 'url' ),
        'tb_social_facebook'  => array( 'Facebook URL', 'https://www.facebook.com/share/14ZfaoixTV3/', 'url' ),
        'tb_social_instagram' => array( 'Instagram URL (optional)', '', 'url' ),
        'tb_story_title_es'   => array( 'Story Band Title (ES)', 'Tienda Blossom', 'text' ),
        'tb_story_title_en'   => array( 'Story Band Title (EN)', 'Tienda Blossom', 'text' ),
        'tb_story_body_es'    => array( 'Story Band Text (ES)', 'Un lugar para encontrar ropa, joyería, fragancias y accesorios en tendencia. Más de 4,200 seguidoras y 61K+ likes en TikTok nos respaldan.', 'textarea' ),
        'tb_story_body_en'    => array( 'Story Band Text (EN)', 'Your luxury boutique for trending fashion, fine jewelry, and signature fragrances. Loved by 4,200+ followers and 61K+ likes on TikTok.', 'textarea' ),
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

function tiendablossom_customizer_css() {
    $aubergine = sanitize_hex_color( get_theme_mod( 'tb_color_aubergine', '#3B1E30' ) ) ?: '#3B1E30';
    $lilac     = sanitize_hex_color( get_theme_mod( 'tb_color_lilac', '#C4B2C8' ) ) ?: '#C4B2C8';
    $gold      = sanitize_hex_color( get_theme_mod( 'tb_color_gold', '#D49E52' ) ) ?: '#D49E52';
    $ecru      = sanitize_hex_color( get_theme_mod( 'tb_color_ecru', '#F6F3EE' ) ) ?: '#F6F3EE';
    $charcoal  = sanitize_hex_color( get_theme_mod( 'tb_color_charcoal', '#1E191D' ) ) ?: '#1E191D';
    ?>
    <style id="tiendablossom-customizer-vars">
        :root {
            --tb-aubergine: <?php echo esc_html( $aubergine ); ?>;
            --tb-lilac: <?php echo esc_html( $lilac ); ?>;
            --tb-gold: <?php echo esc_html( $gold ); ?>;
            --tb-ecru: <?php echo esc_html( $ecru ); ?>;
            --tb-charcoal: <?php echo esc_html( $charcoal ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'tiendablossom_customizer_css', 20 );
