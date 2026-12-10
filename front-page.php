<?php get_header(); ?>

<?php
$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : '#categorias';
?>

<main>
    <section class="blossom-hero">
        <div class="hero-content">
            <div class="hero-kicker">
                <?php echo esc_html( tb_t( 'Perfumes, Modas y Accesorios', 'Perfumes, Fashion & Accessories' ) ); ?>
            </div>
            <h1 class="hero-title">BLOSSOM</h1>
            <p class="hero-subtitle">
                <?php echo esc_html( tb_t( 'Todo lo que amas en un solo lugar', 'Everything you love in one place' ) ); ?>
            </p>
            <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn">
                <?php echo esc_html( tb_t( 'Explorar tienda', 'Shop Collection' ) ); ?> &rarr;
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
            <div class="section-header">
                <h2 class="section-title"><?php echo esc_html( tb_t( 'Nuestras Colecciones', 'Our Collections' ) ); ?></h2>
                <p class="section-desc">
                    <?php echo esc_html( tb_t( 'Descubre nuestras líneas exclusivas de fragancias, moda y joyería.', 'Discover our exclusive lines of fragrances, fashion, and jewelry.' ) ); ?>
                </p>
            </div>

            <div class="category-grid">
                <div class="category-card">
                    <h3><?php echo esc_html( tb_t( 'Cuidado Corporal y Fragancias', 'Body Care & Fragrances' ) ); ?></h3>
                    <p><?php echo esc_html( tb_t( 'No solo es una fragancia, es la forma en que quieres que te recuerden.', 'More than a fragrance—it is how you want to be remembered.' ) ); ?></p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">
                        <?php echo esc_html( tb_t( 'Explorar productos', 'Explore products' ) ); ?> &rarr;
                    </a>
                </div>

                <div class="category-card">
                    <h3><?php echo esc_html( tb_t( 'Viste con Actitud', 'Dress with Attitude' ) ); ?></h3>
                    <p><?php echo esc_html( tb_t( 'Encuentra piezas que te hagan sentir tan bien como te ves.', 'Find pieces that make you feel as good as you look.' ) ); ?></p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">
                        <?php echo esc_html( tb_t( 'Explorar looks', 'Explore looks' ) ); ?> &rarr;
                    </a>
                </div>

                <div class="category-card">
                    <h3><?php echo esc_html( tb_t( 'Joyería y Accesorios', 'Jewelry & Accessories' ) ); ?></h3>
                    <p><?php echo esc_html( tb_t( 'Elegancia en cada detalle: collares, aretes, pulseras y más.', 'Elegance in every detail: necklaces, earrings, bracelets & more.' ) ); ?></p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">
                        <?php echo esc_html( tb_t( 'Explorar tu pieza perfecta', 'Find your perfect piece' ) ); ?> &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <section class="blossom-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title"><?php echo esc_html( tb_t( 'Productos Destacados', 'Featured Products' ) ); ?></h2>
                    <p class="section-desc"><?php echo esc_html( tb_t( 'Lo más nuevo en Tienda Blossom', 'Newest arrivals at Tienda Blossom' ) ); ?></p>
                </div>
                <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
