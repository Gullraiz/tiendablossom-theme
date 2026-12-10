<?php
/**
 * Tienda Blossom — Custom WooCommerce Shop & Category Archive Template
 * Replaces woocommerce.php so woocommerce/single-product.php & archive-product.php both load cleanly.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$page_title = woocommerce_page_title( false );
$term_desc  = is_product_category() ? term_description() : '';
?>

<main class="shop-archive-page">
    <section class="page-hero shop-hero">
        <div class="container">
            <nav class="pdp-breadcrumbs shop-breadcrumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tb_t( 'Inicio', 'Home' ) ); ?></a>
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page"><?php echo esc_html( $page_title ); ?></span>
            </nav>
            <h1><?php echo esc_html( $page_title ); ?></h1>
            <?php if ( $term_desc ) : ?>
                <div class="shop-term-desc"><?php echo wp_kses_post( $term_desc ); ?></div>
            <?php else : ?>
                <p><?php echo esc_html( tb_t( 'Explora toda nuestra colección de joyería, moda, perfumes y cuidado corporal.', 'Explore our full collection of jewelry, fashion, perfumes, and body care.' ) ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="container woocommerce-page-wrap">
        <?php
        wc_print_notices();

        // Category filter pills (always visible even if current query is filtered)
        if ( function_exists( 'tiendablossom_shop_category_pills' ) ) {
            tiendablossom_shop_category_pills();
        }

        if ( woocommerce_product_loop() ) :
            ?>
            <div class="shop-toolbar">
                <?php woocommerce_result_count(); ?>
                <?php woocommerce_catalog_ordering(); ?>
            </div>

            <?php
            woocommerce_product_loop_start();

            if ( wc_get_loop_prop( 'total' ) ) {
                while ( have_posts() ) {
                    the_post();
                    do_action( 'woocommerce_shop_loop' );
                    wc_get_template_part( 'content', 'product' );
                }
            }

            woocommerce_product_loop_end();

            woocommerce_pagination();
        else :
            ?>
            <div class="shop-empty-state">
                <h2><?php echo esc_html( tb_t( 'Aún no hay productos publicados aquí', 'No products published here yet' ) ); ?></h2>
                <p><?php echo esc_html( tb_t( 'Importa los productos desde Productos → Importar usando el archivo sample-data/tiendablossom-products.csv dentro del tema.', 'Import products via Products → Import using sample-data/tiendablossom-products.csv inside the theme folder.' ) ); ?></p>
                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=product_importer' ) ); ?>" class="blossom-btn blossom-btn--primary">
                    <?php echo esc_html( tb_t( 'Importar productos ahora', 'Import Products Now' ) ); ?> &rarr;
                </a>
            </div>
            <?php
        endif;
        ?>
    </section>
</main>

<?php get_footer(); ?>
