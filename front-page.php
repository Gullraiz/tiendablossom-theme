<?php get_header(); ?>

<?php
$shop_url      = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : '#categorias';
$img_base      = get_template_directory_uri() . '/assets/images/';
$cat_jewelry   = tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' );
$cat_fashion   = tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' );
$cat_fragrance = tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' );
$tiktok_url    = tb_mod( 'tb_social_tiktok', 'https://www.tiktok.com/@ariascarolina559' );

$hero_slides = array(
    array(
        'img'    => tb_mod( 'tb_slide1_img', $img_base . 'hero-slide-1.jpg' ),
        'title'  => tb_mod( 'tb_slide1_title', 'BLOSSOM' ),
        'script' => tb_mod_lang( 'tb_slide1_script', 'en plena floración', 'in full bloom' ),
        'sub'    => tb_mod_lang( 'tb_slide1_sub', 'Joyería Fina, Moda y Fragancias', 'Jewelry, Clothing & Fragrances' ),
        'cta1'   => array( tb_t( 'Explorar Colección', 'Shop Collection' ), $shop_url ),
        'cta2'   => array( tb_t( 'Ver Editorial', 'Explore Editorial' ), '#editorial' ),
    ),
    array(
        'img'    => tb_mod( 'tb_slide2_img', $img_base . 'hero-slide-2.jpg' ),
        'title'  => tb_mod( 'tb_slide2_title', 'FINE JEWELRY' ),
        'script' => tb_mod_lang( 'tb_slide2_script', 'brillo atemporal', 'timeless radiance' ),
        'sub'    => tb_mod_lang( 'tb_slide2_sub', 'Oro 18k, Perlas y Piedras Seleccionadas', '18k Gold, Pearls & Curated Gemstones' ),
        'cta1'   => array( tb_t( 'Ver Joyería', 'Shop Fine Jewelry' ), $cat_jewelry ),
        'cta2'   => array( tb_t( 'Toda la Tienda', 'View All' ), $shop_url ),
    ),
    array(
        'img'    => tb_mod( 'tb_slide3_img', $img_base . 'hero-slide-3.jpg' ),
        'title'  => tb_mod( 'tb_slide3_title', 'SILK & SCENTS' ),
        'script' => tb_mod_lang( 'tb_slide3_script', 'elegancia inolvidable', 'unforgettable allure' ),
        'sub'    => tb_mod_lang( 'tb_slide3_sub', 'Siluetas Femeninas y Fragancias Exclusivas', 'Feminine Silhouettes & Signature Perfumes' ),
        'cta1'   => array( tb_t( 'Explorar Moda', 'Shop Apparel' ), $cat_fashion ),
        'cta2'   => array( tb_t( 'Fragancias', 'Signature Scents' ), $cat_fragrance ),
    ),
);

$col1_img = tb_mod( 'tb_col1_img', $img_base . 'cat-jewelry.jpg' );
$col2_img = tb_mod( 'tb_col2_img', $img_base . 'cat-fashion.jpg' );
$col3_img = tb_mod( 'tb_col3_img', $img_base . 'cat-fragrance.jpg' );
?>

<main>
    <!-- 01. ANIMATED LUXURY HERO SLIDER -->
    <section class="hero-slider" data-hero-slider aria-label="<?php echo esc_attr( tb_t( 'Destacados de Tienda Blossom', 'Tienda Blossom Highlights' ) ); ?>">
        <div class="hero-slides">
            <?php foreach ( $hero_slides as $idx => $slide ) : ?>
                <article class="hero-slide <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( $idx ); ?>">
                    <div class="hero-slide__bg" style="background-image: url('<?php echo esc_url( $slide['img'] ); ?>');"></div>
                    <div class="hero-slide__overlay"></div>
                    <div class="container hero-slide__content">
                        <h1 class="hero-display"><?php echo esc_html( $slide['title'] ); ?></h1>
                        <div class="hero-script-row">
                            <span class="script-rule" aria-hidden="true"></span>
                            <span class="hero-script"><?php echo esc_html( $slide['script'] ); ?></span>
                            <span class="script-rule" aria-hidden="true"></span>
                        </div>
                        <p class="hero-sub"><?php echo esc_html( $slide['sub'] ); ?></p>
                        <div class="hero-cta-row">
                            <a href="<?php echo esc_url( $slide['cta1'][1] ); ?>" class="btn-ecru">
                                <?php echo esc_html( $slide['cta1'][0] ); ?> &rarr;
                            </a>
                            <a href="<?php echo esc_url( $slide['cta2'][1] ); ?>" class="btn-glass">
                                <?php echo esc_html( $slide['cta2'][0] ); ?>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <button type="button" class="hero-arrow hero-arrow--prev" data-hero-prev aria-label="<?php echo esc_attr( tb_t( 'Diapositiva anterior', 'Previous slide' ) ); ?>">&lsaquo;</button>
        <button type="button" class="hero-arrow hero-arrow--next" data-hero-next aria-label="<?php echo esc_attr( tb_t( 'Siguiente diapositiva', 'Next slide' ) ); ?>">&rsaquo;</button>

        <div class="hero-dots" role="tablist">
            <?php foreach ( $hero_slides as $idx => $slide ) : ?>
                <button type="button" class="hero-dot <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-hero-dot="<?php echo esc_attr( $idx ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Slide %d', $idx + 1 ) ); ?>"></button>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 02. EDITORIAL TRUST BAR (Mood Board 05) -->
    <section class="trust-ribbon">
        <div class="container trust-ribbon__grid">
            <div class="trust-ribbon__item">
                <span class="trust-gold-icon" aria-hidden="true">🔒</span>
                <span><?php echo esc_html( tb_t( '100% Pago Seguro con Stripe • Tarjetas y Apple Pay', '100% Secure Stripe Checkout • Credit Cards & Apple Pay' ) ); ?></span>
            </div>
            <div class="trust-ribbon__item">
                <span class="trust-gold-icon" aria-hidden="true">✦</span>
                <span><?php echo esc_html( tb_t( 'Garantía de Calidad & Curaduría Exclusiva', 'Curated Luxury Craftsmanship Guarantee' ) ); ?></span>
            </div>
            <div class="trust-ribbon__item">
                <span class="trust-gold-icon" aria-hidden="true">💬</span>
                <span><?php echo esc_html( tb_t( 'Atención Bilingüe Personalizada (ES / EN)', 'Bilingual Concierge Support (ES / EN)' ) ); ?></span>
            </div>
        </div>
    </section>

    <!-- 03. ARCHED BOUTIQUE COLLECTIONS (Mood Board 05 Arched Modules) -->
    <section id="categorias" class="blossom-section">
        <div class="container">
            <div class="section-header" data-reveal>
                <span class="section-kicker"><?php echo esc_html( tb_t( 'EXPLORA LA BOUTIQUE', 'EXPLORE THE BOUTIQUE' ) ); ?></span>
                <h2 class="section-heading-mixed">
                    <span><?php echo esc_html( tb_t( 'NUESTRAS', 'OUR' ) ); ?></span>
                    <em class="cursive-accent"><?php echo esc_html( tb_t( 'exclusivas', 'curated' ) ); ?></em>
                    <span><?php echo esc_html( tb_t( 'COLECCIONES', 'COLLECTIONS' ) ); ?></span>
                </h2>
                <p class="section-desc">
                    <?php echo esc_html( tb_t( 'Joyería fina, moda femenina y fragancias seleccionadas para elevar cada momento.', 'Fine jewelry, silk & linen apparel, and signature scents curated to elevate every moment.' ) ); ?>
                </p>
            </div>

            <div class="arched-grid">
                <a href="<?php echo esc_url( $cat_jewelry ); ?>" class="arched-card" data-reveal>
                    <div class="arched-card__frame">
                        <img src="<?php echo esc_url( $col1_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col1_title', 'Joyería Fina', 'Fine Jewelry' ) ); ?>" loading="lazy" decoding="async">
                        <div class="arched-card__veil"></div>
                        <span class="arched-card__label"><?php echo esc_html( tb_mod_lang( 'tb_col1_title', 'Joyería Fina', 'Fine Jewelry' ) ); ?></span>
                    </div>
                    <p class="arched-card__desc"><?php echo esc_html( tb_mod_lang( 'tb_col1_desc', 'Elegancia en cada detalle: collares, aretes, pulseras y relojes.', 'Elegance in every detail: layered necklaces, earrings, bracelets & watches.' ) ); ?></p>
                    <span class="arched-card__link"><?php echo esc_html( tb_mod_lang( 'tb_col1_cta', 'Explorar joyería', 'Explore Jewelry' ) ); ?> &rarr;</span>
                </a>

                <a href="<?php echo esc_url( $cat_fashion ); ?>" class="arched-card" data-reveal>
                    <div class="arched-card__frame">
                        <img src="<?php echo esc_url( $col2_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col2_title', 'Moda y Seda', 'Silk & Linen' ) ); ?>" loading="lazy" decoding="async">
                        <div class="arched-card__veil"></div>
                        <span class="arched-card__label"><?php echo esc_html( tb_mod_lang( 'tb_col2_title', 'Moda y Seda', 'Silk & Linen' ) ); ?></span>
                    </div>
                    <p class="arched-card__desc"><?php echo esc_html( tb_mod_lang( 'tb_col2_desc', 'Piezas femeninas que te hacen sentir tan bien como te ves.', 'Feminine silhouettes and handbags that feel as refined as they look.' ) ); ?></p>
                    <span class="arched-card__link"><?php echo esc_html( tb_mod_lang( 'tb_col2_cta', 'Explorar looks', 'Explore Apparel' ) ); ?> &rarr;</span>
                </a>

                <a href="<?php echo esc_url( $cat_fragrance ); ?>" class="arched-card" data-reveal>
                    <div class="arched-card__frame">
                        <img src="<?php echo esc_url( $col3_img ); ?>" alt="<?php echo esc_attr( tb_mod_lang( 'tb_col3_title', 'Fragancias Exclusivas', 'Signature Scents' ) ); ?>" loading="lazy" decoding="async">
                        <div class="arched-card__veil"></div>
                        <span class="arched-card__label"><?php echo esc_html( tb_mod_lang( 'tb_col3_title', 'Fragancias Exclusivas', 'Signature Scents' ) ); ?></span>
                    </div>
                    <p class="arched-card__desc"><?php echo esc_html( tb_mod_lang( 'tb_col3_desc', 'Perfumes, cuidado corporal y velas aromáticas inolvidables.', 'Fine perfumes, body care rituals, and warm scented candles.' ) ); ?></p>
                    <span class="arched-card__link"><?php echo esc_html( tb_mod_lang( 'tb_col3_cta', 'Explorar fragancias', 'Explore Scents' ) ); ?> &rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 04. SIGNATURE FEATURED PRODUCTS -->
    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <section class="blossom-section blossom-section--linen">
            <div class="container">
                <div class="section-header" data-reveal>
                    <span class="section-kicker"><?php echo esc_html( tb_t( 'NUEVA TEMPORADA', 'NEW SEASON' ) ); ?></span>
                    <h2 class="section-heading-mixed">
                        <span><?php echo esc_html( tb_t( 'PIEZAS', 'SIGNATURE' ) ); ?></span>
                        <em class="cursive-accent"><?php echo esc_html( tb_t( 'destacadas', 'arrivals' ) ); ?></em>
                    </h2>
                    <p class="section-desc"><?php echo esc_html( tb_t( 'Las piezas favoritas de nuestra boutique, listas para brillar contigo.', 'Our boutique’s most coveted pieces, ready to ship to your door.' ) ); ?></p>
                </div>

                <div data-reveal>
                    <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
                </div>

                <div class="section-cta" data-reveal>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-aubergine">
                        <?php echo esc_html( tb_t( 'Ver Toda la Colección', 'View Full Collection' ) ); ?> &rarr;
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 05. EDITORIAL STORY BAND (Currant Aubergine Velvet) -->
    <section id="editorial" class="editorial-band">
        <div class="container editorial-band__inner" data-reveal>
            <span class="editorial-kicker">FINE JEWELRY • APPAREL • FRAGRANCES</span>
            <h2 class="editorial-title">
                <span><?php echo esc_html( tb_mod_lang( 'tb_story_title', 'TIENDA BLOSSOM', 'TIENDA BLOSSOM' ) ); ?></span>
                <em class="cursive-accent cursive-accent--gold"><?php echo esc_html( tb_t( 'en plena floración', 'in full bloom' ) ); ?></em>
            </h2>
            <p class="editorial-body">
                <?php echo esc_html( tb_mod_lang( 'tb_story_body', 'Un lugar para encontrar ropa, joyería, fragancias y accesorios en tendencia. Más de 4,200 seguidoras y 61K+ likes en TikTok nos respaldan.', 'Your luxury boutique for trending fashion, fine jewelry, and signature fragrances. Loved by 4,200+ followers and 61K+ likes on TikTok.' ) ); ?>
            </p>
            <div class="editorial-cta-row">
                <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-ecru"><?php echo esc_html( tb_t( 'Comprar Ahora', 'Shop Now' ) ); ?> &rarr;</a>
                <a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-glass"><?php echo esc_html( tb_t( 'Síguenos en TikTok', 'Follow on TikTok' ) ); ?></a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
