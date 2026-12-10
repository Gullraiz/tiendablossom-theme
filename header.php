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
$cart_url          = class_exists( 'WooCommerce' ) ? wc_get_cart_url() : '#';
$whatsapp          = preg_replace( '/[^0-9]/', '', tb_mod( 'tb_contact_whatsapp', '50432881558' ) );
$show_announcement = get_theme_mod( 'tb_announcement_show', true );
$announcement_txt  = tb_mod_lang(
    'tb_announcement',
    '✦ ENVÍO GRATIS EN PEDIDOS MAYORES A $75 • PAGO 100% SEGURO CON STRIPE',
    '✦ COMPLIMENTARY SHIPPING ON ORDERS OVER $75 • 100% SECURE STRIPE CHECKOUT'
);
$cat_jewelry   = tb_get_category_url( 'joyeria-y-accesorios', 'Joyería y Accesorios' );
$cat_fashion   = tb_get_category_url( 'viste-con-actitud', 'Viste con Actitud' );
$cat_fragrance = tb_get_category_url( 'cuidado-corporal-y-fragancias', 'Cuidado Corporal y Fragancias' );
?>

<?php if ( $show_announcement && $announcement_txt ) : ?>
    <div class="announcement-bar">
        <div class="container announcement-inner">
            <span class="announcement-spacer" aria-hidden="true"></span>
            <p class="announcement-text"><?php echo esc_html( $announcement_txt ); ?></p>
            <div class="announcement-right">
                <span class="lang-inline">
                    <a href="<?php echo esc_url( add_query_arg( 'lang', 'es' ) ); ?>" class="<?php echo 'es' === $current_lang ? 'is-active' : ''; ?>">ES</a>
                    <span>/</span>
                    <a href="<?php echo esc_url( add_query_arg( 'lang', 'en' ) ); ?>" class="<?php echo 'en' === $current_lang ? 'is-active' : ''; ?>">EN</a>
                </span>
                <?php if ( $whatsapp ) : ?>
                    <span class="dot-sep" aria-hidden="true">•</span>
                    <a href="https://wa.me/<?php echo esc_attr( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer" class="live-chat-link">
                        <?php echo esc_html( tb_t( 'CHAT EN VIVO', 'LIVE CHAT' ) ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-brand">
            <span class="brand-emblem" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.4">
                    <path d="M16 3L19.5 12.5L29 16L19.5 19.5L16 29L12.5 19.5L3 16L12.5 12.5L16 3Z"/>
                    <circle cx="16" cy="16" r="3"/>
                </svg>
            </span>
            <span class="brand-wordmark brand-wordmark--cursive">
                <?php
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    echo esc_html( get_bloginfo( 'name' ) ?: 'Tienda Blossom' );
                }
                ?>
            </span>
        </a>

        <nav class="main-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'tiendablossom' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'depth'          => 3,
                ) );
            } else {
                ?>
                <ul class="menu">
                    <li><a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Nuevo', 'New In' ) ); ?></a></li>
                    <li class="menu-item-has-children">
                        <a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Colección', 'Shop' ) ); ?></a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Todos los Productos', 'All Products' ) ); ?></a></li>
                            <li><a href="<?php echo esc_url( $cat_jewelry ); ?>"><?php echo esc_html( tb_t( 'Joyería Fina', 'Fine Jewelry' ) ); ?></a></li>
                            <li><a href="<?php echo esc_url( $cat_fashion ); ?>"><?php echo esc_html( tb_t( 'Moda y Seda', 'Silk & Linen Apparel' ) ); ?></a></li>
                            <li><a href="<?php echo esc_url( $cat_fragrance ); ?>"><?php echo esc_html( tb_t( 'Fragancias y Velas', 'Fragrances & Candles' ) ); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo esc_url( $cat_jewelry ); ?>"><?php echo esc_html( tb_t( 'Joyería', 'Jewelry' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( $cat_fashion ); ?>"><?php echo esc_html( tb_t( 'Moda', 'Apparel' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( $cat_fragrance ); ?>"><?php echo esc_html( tb_t( 'Fragancias', 'Scents' ) ); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <div class="header-actions">
            <form role="search" method="get" class="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="hidden" name="post_type" value="product" />
                <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" name="s" placeholder="<?php echo esc_attr( tb_t( 'Buscar...', 'Search...' ) ); ?>" aria-label="<?php echo esc_attr( tb_t( 'Buscar productos', 'Search products' ) ); ?>" />
            </form>

            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a class="bag-pill" href="<?php echo esc_url( $cart_url ); ?>" data-open-cart>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="bag-label"><?php echo esc_html( tb_t( 'BOLSA', 'BAG' ) ); ?></span>
                    (<span class="cart-count"><?php echo esc_html( $cart_count ); ?></span>)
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
            <form role="search" method="get" class="mobile-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="hidden" name="post_type" value="product" />
                <input type="search" name="s" placeholder="<?php echo esc_attr( tb_t( 'Buscar colección...', 'Search collection...' ) ); ?>" />
            </form>

            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'mobile-menu-list',
                    'depth'          => 3,
                ) );
            } else {
                ?>
                <ul class="mobile-menu-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tb_t( 'Inicio', 'Home' ) ); ?></a></li>
                    <li class="menu-item-has-children">
                        <a href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( tb_t( 'Colección Completa', 'Shop Collection' ) ); ?></a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url( $cat_jewelry ); ?>"><?php echo esc_html( tb_t( 'Joyería Fina', 'Fine Jewelry' ) ); ?></a></li>
                            <li><a href="<?php echo esc_url( $cat_fashion ); ?>"><?php echo esc_html( tb_t( 'Moda y Seda', 'Silk & Linen Apparel' ) ); ?></a></li>
                            <li><a href="<?php echo esc_url( $cat_fragrance ); ?>"><?php echo esc_html( tb_t( 'Fragancias Exclusivas', 'Signature Scents' ) ); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php echo esc_html( tb_t( 'Finalizar Compra', 'Express Checkout' ) ); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </div>
    </div>
</header>
