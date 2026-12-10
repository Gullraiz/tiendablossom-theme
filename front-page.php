<?php get_header(); ?>

<main>
    <section class="blossom-hero">
        <div class="hero-content">
            <div class="hero-kicker">Perfumes, Modas y Accesorios</div>
            <h1 class="hero-title">BLOSSOM</h1>
            <p class="hero-subtitle">Todo lo que amas en un solo lugar</p>
            <?php
            $shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : '#categorias';
            ?>
            <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn">
                Explorar tienda &rarr;
            </a>
        </div>
    </section>

    <section id="categorias" class="blossom-section blossom-section--blush">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nuestras Colecciones</h2>
                <p class="section-desc">Descubre nuestras líneas exclusivas de fragancias, moda y joyería.</p>
            </div>

            <div class="category-grid">
                <div class="category-card">
                    <h3>Cuidado Corporal y Fragancias</h3>
                    <p>No solo es una fragancia, es la forma en que quieres que te recuerden.</p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">Explorar productos &rarr;</a>
                </div>

                <div class="category-card">
                    <h3>Viste con Actitud</h3>
                    <p>Encuentra piezas que te hagan sentir tan bien como te ves.</p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">Explorar looks &rarr;</a>
                </div>

                <div class="category-card">
                    <h3>Joyería y Accesorios</h3>
                    <p>Elegancia en cada detalle: collares, aretes, pulseras y más.</p>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="blossom-btn blossom-btn--primary">Explorar tu pieza perfecta &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
        <section class="blossom-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Productos Destacados</h2>
                    <p class="section-desc">Lo más nuevo en Tienda Blossom</p>
                </div>
                <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
