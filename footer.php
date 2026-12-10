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
                <div class="footer-brand">BLOSSOM</div>
                <p class="footer-tagline">
                    <?php echo esc_html( tb_t( 'Perfumes, Modas, Joyería y Accesorios. Todo lo que amas en un solo lugar.', 'Perfumes, Fashion, Jewelry & Accessories. Everything you love in one place.' ) ); ?>
                </p>
            </div>

            <div class="footer-col">
                <h4><?php echo esc_html( tb_t( 'Colecciones', 'Collections' ) ); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' ) ); ?>"><?php echo esc_html( tb_t( 'Joyería y Accesorios', 'Jewelry & Accessories' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' ) ); ?>"><?php echo esc_html( tb_t( 'Viste con Actitud', 'Dress with Attitude' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' ) ); ?>"><?php echo esc_html( tb_t( 'Cuidado Corporal y Fragancias', 'Body Care & Fragrances' ) ); ?></a></li>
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
                        <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo esc_html( tb_t( 'Mi Carrito', 'My Cart' ) ); ?></a></li>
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
    <a class="whatsapp-fab" href="https://wa.me/<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
        WhatsApp
    </a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
