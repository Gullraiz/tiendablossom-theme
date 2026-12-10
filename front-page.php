<?php get_header(); ?>

<?php
$shop_url      = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : '#categorias';
$img_base      = get_template_directory_uri() . '/assets/images/';
$hero_img      = tb_mod( 'tb_hero_image', $img_base . 'hero-banner.jpg' );
$col1_img      = tb_mod( 'tb_col1_img', $img_base . 'cat-fragrance.jpg' );
$col2_img      = tb_mod( 'tb_col2_img', $img_base . 'cat-fashion.jpg' );
$col3_img      = tb_mod( 'tb_col3_img', $img_base . 'cat-jewelry.jpg' );
$cat_fragrance = tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' );
$cat_fashion   = tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' );
$cat_jewelry   = tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' );
$tiktok_url    = tb_mod( 'tb_social_tiktok', 'https://www.tiktok.com/@ariascarolina559' );
?>

<main>
    <section class="blossom-hero" style="background-image: url('<?php echo esc_url( $hero_img ); ?>');">
        <div class="hero-content">
            <div class="hero-kicker">
                <?php echo esc_html( tb_mod_lang( 'tb_hero_kicker', 'Perfumes, Modas y Accesorios', 'Perfumes, Fashion & Accessories' ) ); ?>
            </div>
            <h1 class="hero-title"><?php echo esc_html( tb_mod( 'tb_hero_title', 'BLOSSOM' ) ); ?></h1>
            <p class="hero-subtitle">
                <?php echo esc_html( tb_mod_lang( 'tb_hero_subtitle', 'Todo lo que amas en un solo lugar', 'Everything you love in one place' ) ); ?>
            </p>
            <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn">
                <?php echo esc_html( tb_mod_lang( 'tb_hero_cta', 'Explorar tienda', 'Shop Collection' ) ); ?> &rarr;
            </a>
        </div>
    </section>

    <section class="trust-strip">
        <div class="container trust-grid">
            <div class="trust-item">
                <strong><?php echo esc_html( tb_t( 'Pago Seguro con Stripe', 'Secure Stripe Checkout' ) ); ?></strong>
                <span><?php echo esc_html( tb_t( 'Tarjetas de crédito y débito', 'Credit & debit cards accepted' ) ); ?></span>
            </div>
            <div class="trust-item">
                <strong><?php echo esc_html( tb_t( 'Curaduría Exclusiva', 'Curated Boutique Picks' ) ); ?></strong>
                <span><?php echo esc_html( tb_t( 'Joyería, moda y fragancias', 'Jewelry, fashion & fragrances' ) ); ?></span>
            </div>
            <div class="trust-item">
                <strong><?php echo esc_html( tb_t( 'Atención Personalizada', 'Personal Support' ) ); ?></strong>
                <span><?php echo esc_html( tb_t( 'Español & English', 'English & Español' ) ); ?></span>
            </div>
        </div>
    </section>

    <section id="categorias" class="blossom-section blossom-section--blush">
        <div class="container">
            <div class="section-header" data-reveal>
                <h2 class="section-title"><?php echo esc_html( tb_t( 'Nuestras Colecciones', 'Our Collections' ) ); ?></h2>
                <p class="section-desc">
                    <?php echo esc_html( tb_t( 'Descubre nuestras líneas exclusivas de fragancias, moda y joyería.', 'Discover our exclusive lines of fragrances, fashion, and jewelry.' ) ); ?>
                </p>
            </div>

            <div class="category-grid">
                <div class="category-card" data-reveal>
                    <a href="<?php echo esc_url( $cat_fragrance ); ?>" class="category-card__media">
                        <img src="<?php echo esc_url( $col1_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col1_title', 'Cuidado Corporal y Fragancias', 'Body Care & Fragrances' ) ); ?>" loading="lazy" decoding="async">
                    </a>
                    <div class="category-card__body">
                        <h3><?php echo esc_html( tb_mod_lang( 'tb_col1_title', 'Cuidado Corporal y Fragancias', 'Body Care & Fragrances' ) ); ?></h3>
                        <p><?php echo esc_html( tb_mod_lang( 'tb_col1_desc', 'No solo es una fragancia, es la forma en que quieres que te recuerden.', 'More than a fragrance—it is how you want to be remembered.' ) ); ?></p>
                        <a href="<?php echo esc_url( $cat_fragrance ); ?>" class="blossom-btn blossom-btn--primary">
                            <?php echo esc_html( tb_mod_lang( 'tb_col1_cta', 'Explorar productos', 'Explore products' ) ); ?> &rarr;
                        </a>
                    </div>
                </div>

                <div class="category-card" data-reveal>
                    <a href="<?php echo esc_url( $cat_fashion ); ?>" class="category-card__media">
                        <img src="<?php echo esc_url( $col2_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col2_title', 'Viste con Actitud', 'Dress with Attitude' ) ); ?>" loading="lazy" decoding="async">
                    </a>
                    <div class="category-card__body">
                        <h3><?php echo esc_html( tb_mod_lang( 'tb_col2_title', 'Viste con Actitud', 'Dress with Attitude' ) ); ?></h3>
                        <p><?php echo esc_html( tb_mod_lang( 'tb_col2_desc', 'Encuentra piezas que te hagan sentir tan bien como te ves.', 'Find pieces that make you feel as good as you look.' ) ); ?></p>
                        <a href="<?php echo esc_url( $cat_fashion ); ?>" class="blossom-btn blossom-btn--primary">
                            <?php echo esc_html( tb_mod_lang( 'tb_col2_cta', 'Explorar looks', 'Explore looks' ) ); ?> &rarr;
                        </a>
                    </div>
                </div>

                <div class="category-card" data-reveal>
                    <a href="<?php echo esc_url( $cat_jewelry ); ?>" class="category-card__media">
                        <img src="<?php echo esc_url( $col3_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col3_title', 'Joyería y Accesorios', 'Jewelry & Accessories' ) ); ?>" loading="lazy" decoding="async">
                    </a>
                    <div class="category-card__body">
                        <h3><?php echo esc_html( tb_mod_lang( 'tb_col3_title', 'Joyería y Accesorios', 'Jewelry & Accessories' ) ); ?></h3>
                        <p><?php echo esc_html( tb_mod_lang( 'tb_col3_desc', 'Elegancia en cada detalle: collares, aretes, pulseras y más.', 'Elegance in every detail: necklaces, earrings, bracelets & more.' ) ); ?></p>
                        <a href="<?php echo esc_url( $cat_jewelry ); ?>" class="blossom-btn blossom-btn--primary">
                            <?php echo esc_html( tb_mod_lang( 'tb_col3_cta', 'Explorar tu pieza perfecta', 'Find your perfect piece' ) ); ?> &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <section class="blossom-section">
            <div class="container">
                <div class="section-header" data-reveal>
                    <h2 class="section-title"><?php echo esc_html( tb_t( 'Productos Destacados', 'Featured Products' ) ); ?></h2>
                    <p class="section-desc"><?php echo esc_html( tb_t( 'Lo más nuevo en Tienda Blossom', 'Newest arrivals at Tienda Blossom' ) ); ?></p>
                </div>
                <div data-reveal>
                    <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
                </div>
                <div class="section-cta" data-reveal>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">
                        <?php echo esc_html( tb_t( 'Ver toda la tienda', 'View Full Store' ) ); ?> &rarr;
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="blossom-story-band">
        <div class="container story-inner" data-reveal>
            <span class="story-kicker">TIENDA BLOSSOM</span>
            <h2><?php echo esc_html( tb_mod_lang( 'tb_story_title', 'Elegancia en cada detalle', 'Elegance in every detail' ) ); ?></h2>
            <p>
                <?php echo esc_html( tb_mod_lang( 'tb_story_body', 'Cada pieza de nuestra boutique es seleccionada pensando en tu estilo: desde joyería dorada y moda femenina hasta fragancias y velas inolvidables.', 'Every piece in our boutique is hand-picked for your style—from gold-tone jewelry and women’s fashion to unforgettable fragrances and scented candles.' ) ); ?>
            </p>
            <a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" class="blossom-btn">
                <?php echo esc_html( tb_t( 'Síguenos en TikTok', 'Follow us on TikTok' ) ); ?> &rarr;
            </a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
