<?php
$tiktok_url = tb_mod( 'tb_social_tiktok', 'https://www.tiktok.com/@ariascarolina559' );
$fb_url     = tb_mod( 'tb_social_facebook', 'https://www.facebook.com/share/14ZfaoixTV3/' );
$insta_url  = tb_mod( 'tb_social_instagram', '' );
$whatsapp   = preg_replace( '/[^0-9]/', '', tb_mod( 'tb_contact_whatsapp', '50432881558' ) );
$email      = tb_mod( 'tb_contact_email', 'hola@tiendablossom.com' );
?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <span class="footer-emblem" aria-hidden="true">✦</span>
                    TIENDA BLOSSOM
                </div>
                <p class="footer-script"><?php echo esc_html( tb_t( 'en plena floración', 'in full bloom' ) ); ?></p>
                <p class="footer-tagline">
                    <?php echo esc_html( tb_t( 'Joyería Fina, Moda Femenina y Fragancias Exclusivas.', 'Fine Jewelry, Silk & Linen Apparel, and Signature Fragrances.' ) ); ?>
                </p>
            </div>

            <div class="footer-col">
                <h4><?php echo esc_html( tb_t( 'Colecciones', 'Collections' ) ); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' ) ); ?>"><?php echo esc_html( tb_t( 'Joyería Fina', 'Fine Jewelry' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' ) ); ?>"><?php echo esc_html( tb_t( 'Moda y Seda', 'Silk & Linen Apparel' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' ) ); ?>"><?php echo esc_html( tb_t( 'Fragancias Exclusivas', 'Signature Scents' ) ); ?></a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4><?php echo esc_html( tb_t( 'Conecta con Nosotros', 'Connect With Us' ) ); ?></h4>
                <ul class="footer-links">
                    <?php if ( $tiktok_url ) : ?>
                        <li><a href="<?php echo esc_url( $tiktok_url ); ?>" target="_blank" rel="noopener noreferrer">TikTok (@ariascarolina559)</a></li>
                    <?php endif; ?>
                    <?php if ( $fb_url ) : ?>
                        <li><a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
                    <?php endif; ?>
                    <?php if ( $insta_url ) : ?>
                        <li><a href="<?php echo esc_url( $insta_url ); ?>" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                    <?php endif; ?>
                    <?php if ( $email ) : ?>
                        <li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
                    <?php endif; ?>
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo esc_html( tb_t( 'Mi Bolsa', 'My Bag' ) ); ?></a></li>
                        <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php echo esc_html( tb_t( 'Finalizar Compra (Stripe)', 'Checkout (Stripe)' ) ); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( tb_t( 'Todos los derechos reservados.', 'All rights reserved.' ) ); ?>
            </p>
            <p class="footer-credit">Made with ❤️ by Glensite</p>
        </div>
    </div>
</footer>

<?php if ( $whatsapp ) : ?>
    <a class="whatsapp-pill" href="https://wa.me/<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp us">
        <span class="wa-dot" aria-hidden="true">💬</span>
        <span class="wa-label"><?php echo esc_html( tb_t( 'WhatsApp', 'WhatsApp us' ) ); ?></span>
    </a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
