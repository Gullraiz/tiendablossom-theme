<?php
/**
 * Template Name: Blossom - Contact
 */
get_header();
$tiktok_url = tb_mod( 'tb_social_tiktok', 'https://www.tiktok.com/@ariascarolina559' );
$email      = tb_mod( 'tb_contact_email', 'hola@tiendablossom.com' );
$whatsapp   = tb_mod( 'tb_contact_whatsapp', '' );
?>

<main class="blossom-page-shell">
    <section class="page-hero">
        <div class="container">
            <h1><?php echo esc_html( tb_t( 'Contáctanos', 'Contact Us' ) ); ?></h1>
            <p><?php echo esc_html( tb_t( '¿Tienes preguntas sobre tallas, envíos o pedidos? Estamos aquí para ayudarte.', 'Have questions about sizing, shipping, or orders? We are here to help.' ) ); ?></p>
        </div>
    </section>

    <section class="blossom-section">
        <div class="container contact-grid">
            <div class="contact-card">
                <h3><?php echo esc_html( tb_t( 'Redes Sociales', 'Social Media' ) ); ?></h3>
                <p><?php echo esc_html( tb_t( 'Mira nuestras novedades diarias y looks en TikTok.', 'See our daily arrivals and looks on TikTok.' ) ); ?></p>
                <a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer" class="blossom-btn blossom-btn--primary">TikTok &rarr;</a>
            </div>

            <div class="contact-card">
                <h3><?php echo esc_html( tb_t( 'Atención al Cliente', 'Customer Support' ) ); ?></h3>
                <p><?php echo esc_html( tb_t( 'Editable desde Apariencia → Personalizar → Tienda Blossom.', 'Editable from Appearance → Customize → Tienda Blossom.' ) ); ?></p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
                <?php if ( $whatsapp ) : ?>
                    <p><strong>WhatsApp:</strong> <a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?>" target="_blank" rel="noopener noreferrer">+<?php echo esc_html( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?></a></p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
