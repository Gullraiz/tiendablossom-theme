<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-brand">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                echo esc_html( get_bloginfo( 'name' ) ?: 'BLOSSOM' );
            }
            ?>
        </a>

        <nav class="main-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'tiendablossom' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                ) );
            } else {
                ?>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Tienda</a></li>
                    <li><a href="#categorias">Categorías</a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <div class="header-actions">
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                    Carrito (<?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>)
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
