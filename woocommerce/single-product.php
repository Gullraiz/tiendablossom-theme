<?php
/**
 * Tienda Blossom — High-Converting Luxury Single Product Page
 * Follows Google E-Commerce UX & SEO Best Practices:
 * - Semantic Breadcrumbs
 * - Sticky Multi-Image Interactive Gallery with Hover Zoom & Fullscreen Lightbox
 * - Clear Pricing, Savings Badge, Live Stock / Low-Stock Urgency Indicator
 * - Native WooCommerce Add-to-Cart (Simple + Variable Products) with Quantity Stepper
 * - Conversion Trust Stack (Stripe, 14-Day Returns, Tracked Shipping)
 * - Smooth Animated Accordions (Description, Shipping, Returns & Care, Reviews)
 * - Related Products ("Complete the Look")
 * - Sticky Mobile Add-to-Cart Bar on Scroll
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    global $product;
    if ( ! $product ) {
        $product = wc_get_product( get_the_ID() );
    }

    $gallery_urls = tiendablossom_get_product_gallery_urls( $product );
    $primary_img  = ! empty( $gallery_urls ) ? $gallery_urls[0] : ( get_template_directory_uri() . '/assets/images/cat-jewelry.jpg' );
    $terms        = get_the_terms( $product->get_id(), 'product_cat' );
    $primary_cat  = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0] : null;
    $in_stock     = $product->is_in_stock();
    $stock_qty    = $product->get_stock_quantity();
    $is_low_stock = $in_stock && is_numeric( $stock_qty ) && $stock_qty > 0 && $stock_qty <= 5;
    $is_on_sale   = $product->is_on_sale();
    $shop_url     = wc_get_page_permalink( 'shop' );
    $shipping_txt = tb_mod_lang(
        'tb_shipping',
        'Procesamos tu pedido en 1–2 días hábiles con número de seguimiento. Envío gratis en compras mayores a $75.',
        'Orders are processed within 1–2 business days with full tracking. Free shipping on orders over $75.'
    );
    $returns_txt  = tb_mod_lang(
        'tb_returns',
        'Devoluciones y cambios sencillos durante 14 días en productos sin usar en su empaque original. Guarda tu joyería en un lugar seco lejos de perfumes directos.',
        'Easy 14-day returns and exchanges on unworn items in original packaging. Store jewelry in a dry pouch away from direct perfume spray.'
    );
    ?>

    <main id="product-<?php the_ID(); ?>" <?php wc_product_class( 'pdp-page', $product ); ?>>
        <div class="container">

            <!-- Semantic Crawlable Breadcrumbs -->
            <nav class="pdp-breadcrumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tb_t( 'Inicio', 'Home' ) ); ?></a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Tienda', 'Shop' ) ); ?></a>
                <?php if ( $primary_cat ) : ?>
                    <span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>"><?php echo esc_html( $primary_cat->name ); ?></a>
                <?php endif; ?>
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page"><?php the_title(); ?></span>
            </nav>

            <?php wc_print_notices(); ?>

            <!-- 2-Column Editorial Product Grid -->
            <div class="pdp-grid">

                <!-- LEFT: Sticky Multi-Image Gallery -->
                <div class="pdp-gallery" data-pdp-gallery>
                    <div class="pdp-main-stage">
                        <?php if ( $is_on_sale ) : ?>
                            <span class="pdp-badge pdp-badge--sale"><?php echo esc_html( tb_t( 'Oferta', 'Sale' ) ); ?></span>
                        <?php endif; ?>
                        <img
                            id="pdp-main-image"
                            src="<?php echo esc_url( $primary_img ); ?>"
                            alt="<?php echo esc_attr( $product->get_name() ); ?>"
                            fetchpriority="high"
                            decoding="async"
                            data-lightbox-trigger
                        />
                        <button type="button" class="pdp-zoom-hint" data-lightbox-trigger aria-label="<?php echo esc_attr( tb_t( 'Ampliar imagen', 'Zoom image' ) ); ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                        </button>
                    </div>

                    <?php if ( count( $gallery_urls ) > 1 ) : ?>
                        <div class="pdp-thumbs" role="tablist" aria-label="<?php echo esc_attr( tb_t( 'Galería de producto', 'Product gallery' ) ); ?>">
                            <?php foreach ( $gallery_urls as $index => $img_url ) : ?>
                                <button
                                    type="button"
                                    class="pdp-thumb <?php echo 0 === $index ? 'is-active' : ''; ?>"
                                    data-gallery-src="<?php echo esc_url( $img_url ); ?>"
                                    aria-label="<?php echo esc_attr( sprintf( '%s — %d', $product->get_name(), $index + 1 ) ); ?>"
                                >
                                    <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( sprintf( '%s %d', $product->get_name(), $index + 1 ) ); ?>" loading="lazy" decoding="async" />
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- RIGHT: High-Converting Buy Box -->
                <div class="pdp-summary">
                    <?php if ( $primary_cat ) : ?>
                        <a href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>" class="pdp-eyebrow">
                            <?php echo esc_html( $primary_cat->name ); ?>
                        </a>
                    <?php endif; ?>

                    <h1 class="pdp-title"><?php the_title(); ?></h1>

                    <div class="pdp-price-row">
                        <div class="pdp-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

                        <?php if ( $is_low_stock ) : ?>
                            <span class="pdp-stock pdp-stock--low">
                                <span class="stock-dot"></span>
                                <?php echo esc_html( sprintf( tb_t( '¡Solo quedan %d!', 'Only %d left!' ), $stock_qty ) ); ?>
                            </span>
                        <?php elseif ( $in_stock ) : ?>
                            <span class="pdp-stock pdp-stock--in">
                                <span class="stock-dot"></span>
                                <?php echo esc_html( tb_t( 'En stock · Listo para enviar', 'In Stock · Ready to Ship' ) ); ?>
                            </span>
                        <?php else : ?>
                            <span class="pdp-stock pdp-stock--out">
                                <?php echo esc_html( tb_t( 'Agotado', 'Out of Stock' ) ); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ( $product->get_review_count() > 0 ) : ?>
                        <div class="pdp-rating-row">
                            <?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ); ?>
                            <a href="#pdp-reviews" class="pdp-rating-link">
                                (<?php echo esc_html( $product->get_review_count() ); ?> <?php echo esc_html( tb_t( 'reseñas', 'reviews' ) ); ?>)
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ( $product->get_short_description() ) : ?>
                        <div class="pdp-short-desc">
                            <?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Native WooCommerce Add to Cart (Simple + Variable) -->
                    <div class="pdp-buy-form" id="pdp-buy-form">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                    </div>

                    <!-- Conversion Trust Stack -->
                    <div class="pdp-trust-stack">
                        <div class="pdp-trust-item">
                            <span class="pdp-trust-icon" aria-hidden="true">🔒</span>
                            <div>
                                <strong><?php echo esc_html( tb_t( 'Pago Seguro con Stripe', 'Secure Stripe Payment' ) ); ?></strong>
                                <span><?php echo esc_html( tb_t( 'Encriptación SSL de 256 bits', '256-bit SSL encrypted checkout' ) ); ?></span>
                            </div>
                        </div>
                        <div class="pdp-trust-item">
                            <span class="pdp-trust-icon" aria-hidden="true">✨</span>
                            <div>
                                <strong><?php echo esc_html( tb_t( 'Envío Rápido con Tracking', 'Fast Tracked Shipping' ) ); ?></strong>
                                <span><?php echo esc_html( tb_t( 'Despacho en 1–2 días hábiles', 'Dispatched in 1–2 business days' ) ); ?></span>
                            </div>
                        </div>
                        <div class="pdp-trust-item">
                            <span class="pdp-trust-icon" aria-hidden="true">↺</span>
                            <div>
                                <strong><?php echo esc_html( tb_t( 'Cambios sin Complicaciones', '14-Day Easy Returns' ) ); ?></strong>
                                <span><?php echo esc_html( tb_t( 'Garantía de satisfacción Blossom', 'Blossom satisfaction guarantee' ) ); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Meta (SKU & Tags) -->
                    <div class="pdp-meta-line">
                        <?php if ( $product->get_sku() ) : ?>
                            <span><strong>SKU:</strong> <?php echo esc_html( $product->get_sku() ); ?></span>
                        <?php endif; ?>
                        <?php
                        $tags = wc_get_product_tag_list( $product->get_id(), ', ' );
                        if ( $tags ) :
                            ?>
                            <span><strong><?php echo esc_html( tb_t( 'Etiquetas:', 'Tags:' ) ); ?></strong> <?php echo wp_kses_post( $tags ); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Clean Animated Accordions -->
                    <div class="pdp-accordions">
                        <details class="pdp-accordion" open>
                            <summary><?php echo esc_html( tb_t( 'Descripción y Detalles', 'Description & Details' ) ); ?></summary>
                            <div class="pdp-accordion-body">
                                <?php
                                $full_desc = $product->get_description();
                                echo $full_desc ? wp_kses_post( wpautop( $full_desc ) ) : wp_kses_post( wpautop( $product->get_short_description() ) );
                                ?>
                            </div>
                        </details>

                        <details class="pdp-accordion">
                            <summary><?php echo esc_html( tb_t( 'Envíos y Entrega', 'Shipping & Delivery' ) ); ?></summary>
                            <div class="pdp-accordion-body">
                                <p><?php echo esc_html( $shipping_txt ); ?></p>
                            </div>
                        </details>

                        <details class="pdp-accordion">
                            <summary><?php echo esc_html( tb_t( 'Devoluciones y Cuidado', 'Returns & Care' ) ); ?></summary>
                            <div class="pdp-accordion-body">
                                <p><?php echo esc_html( $returns_txt ); ?></p>
                            </div>
                        </details>

                        <details class="pdp-accordion" id="pdp-reviews">
                            <summary>
                                <?php echo esc_html( tb_t( 'Reseñas de Clientes', 'Customer Reviews' ) ); ?>
                                (<?php echo esc_html( $product->get_review_count() ); ?>)
                            </summary>
                            <div class="pdp-accordion-body">
                                <?php comments_template(); ?>
                            </div>
                        </details>
                    </div>
                </div>
            </div>

            <!-- Complete the Look / Related Products -->
            <?php
            $related_ids = wc_get_related_products( $product->get_id(), 4 );
            if ( ! empty( $related_ids ) ) :
                ?>
                <section class="pdp-related" data-reveal>
                    <div class="section-header">
                        <h2 class="section-title"><?php echo esc_html( tb_t( 'Completa tu Look', 'Complete the Look' ) ); ?></h2>
                        <p class="section-desc"><?php echo esc_html( tb_t( 'Otras piezas seleccionadas que combinan perfecto contigo.', 'Curated pieces that pair effortlessly with this item.' ) ); ?></p>
                    </div>
                    <?php echo do_shortcode( '[products ids="' . esc_attr( implode( ',', $related_ids ) ) . '" columns="4" limit="4"]' ); ?>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <!-- Fullscreen Image Lightbox -->
    <div class="pdp-lightbox" id="pdp-lightbox" hidden aria-modal="true" role="dialog">
        <button type="button" class="pdp-lightbox-close" aria-label="<?php echo esc_attr( tb_t( 'Cerrar', 'Close' ) ); ?>">&times;</button>
        <img id="pdp-lightbox-img" src="<?php echo esc_url( $primary_img ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" />
    </div>

    <!-- Sticky Mobile Add-to-Cart Bar -->
    <?php if ( $in_stock ) : ?>
        <div class="pdp-sticky-bar" id="pdp-sticky-bar" aria-hidden="true">
            <div class="pdp-sticky-info">
                <span class="pdp-sticky-title"><?php the_title(); ?></span>
                <span class="pdp-sticky-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
            </div>
            <button type="button" class="blossom-btn blossom-btn--primary pdp-sticky-cta" data-scroll-to-buy>
                <?php echo esc_html( tb_t( 'Agregar al carrito', 'Add to Cart' ) ); ?>
            </button>
        </div>
    <?php endif; ?>

<?php
endwhile;

get_footer();
