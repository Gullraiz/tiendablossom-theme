<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$current_lang      = tiendablossom_get_lang();
$shop_url          = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/#categorias' );
$cart_count        = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$show_announcement = get_theme_mod( 'tb_announcement_show', true );
$announcement_txt  = tb_mod_lang(
    'tb_announcement',
    'Envío gratis en pedidos mayores a $75 · Pago 100% seguro con Stripe',
    'Free shipping on orders over $75 · 100% secure Stripe checkout'
);
?>

<?php if ( $show_announcement && $announcement_txt ) : ?>
    <div class="announcement-bar">
        <div class="container"><?php echo esc_html( $announcement_txt ); ?></div>
    </div>
<?php endif; ?>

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
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tb_t( 'Inicio', 'Home' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Tienda', 'Shop' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' ) ); ?>"><?php echo esc_html( tb_t( 'Joyería', 'Jewelry' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' ) ); ?>"><?php echo esc_html( tb_t( 'Moda', 'Fashion' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' ) ); ?>"><?php echo esc_html( tb_t( 'Fragancias', 'Fragrances' ) ); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <div class="header-actions">
            <div class="lang-switcher" aria-label="Language Switcher">
                <a href="<?php echo esc_url( add_query_arg( 'lang', 'es' ) ); ?>" class="<?php echo $current_lang === 'es' ? 'active' : ''; ?>">ES</a>
                <span>/</span>
                <a href="<?php echo esc_url( add_query_arg( 'lang', 'en' ) ); ?>" class="<?php echo $current_lang === 'en' ? 'active' : ''; ?>">EN</a>
            </div>

            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                    <span class="cart-label"><?php echo esc_html( tb_t( 'Carrito', 'Cart' ) ); ?></span>
                    <span class="cart-count"><?php echo esc_html( $cart_count ); ?></span>
                </a>
            <?php endif; ?>

            <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-label="<?php echo esc_attr( tb_t( 'Abrir menú', 'Open menu' ) ); ?>">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <div class="mobile-nav-drawer" aria-label="<?php echo esc_attr( tb_t( 'Menú móvil', 'Mobile Menu' ) ); ?>">
        <div class="container">
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tb_t( 'Inicio', 'Home' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Tienda Completa', 'Shop All' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' ) ); ?>"><?php echo esc_html( tb_t( 'Joyería y Accesorios', 'Jewelry & Accessories' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' ) ); ?>"><?php echo esc_html( tb_t( 'Viste con Actitud', 'Dress with Attitude' ) ); ?></a></li>
                <li><a href="<?php echo esc_url( tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' ) ); ?>"><?php echo esc_html( tb_t( 'Cuidado Corporal y Fragancias', 'Body Care & Fragrances' ) ); ?></a></li>
            </ul>
        </div>
    </div>
</header>
