<?php
/**
 * Template Name: Blossom - About Us
 */
get_header();
?>

<main class="blossom-page-shell">
    <section class="page-hero">
        <div class="container">
            <h1><?php echo esc_html( tb_t( 'Sobre Tienda Blossom', 'About Tienda Blossom' ) ); ?></h1>
            <p><?php echo esc_html( tb_t( 'Perfumes, Modas y Accesorios — Todo lo que amas en un solo lugar.', 'Perfumes, Fashion & Accessories — Everything you love in one place.' ) ); ?></p>
        </div>
    </section>

    <section class="blossom-section">
        <div class="container content-narrow">
            <p><?php echo esc_html( tb_t( 'En Tienda Blossom creemos que cada detalle cuenta. Seleccionamos cuidadosamente piezas de joyería, moda femenina, cuidado corporal y fragancias para que te sientas segura, elegante y única en cada momento.', 'At Tienda Blossom we believe every detail matters. We carefully curate jewelry, women’s fashion, body care, and fine fragrances so you feel confident, elegant, and unique every day.' ) ); ?></p>
            <?php
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
