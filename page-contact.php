<?php
/**
 * Template Name: Blossom - Contact
 */
get_header();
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
                <a href="https://www.tiktok.com/@ariascarolina559" target="_blank" rel="noopener noreferrer" class="blossom-btn blossom-btn--primary">TikTok @ariascarolina559 &rarr;</a>
            </div>

            <div class="contact-card">
                <h3><?php echo esc_html( tb_t( 'Atención al Cliente', 'Customer Support' ) ); ?></h3>
                <p><?php echo esc_html( tb_t( 'Actualiza aquí el correo y número de WhatsApp oficial del cliente.', 'Update with the client’s official email and WhatsApp number here.' ) ); ?></p>
                <p><strong>Email:</strong> hola@tiendablossom.com</p>
                <p><strong>WhatsApp:</strong> +1 (000) 000-0000</p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
