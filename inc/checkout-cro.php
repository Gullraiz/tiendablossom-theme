<?php
/**
 * Tienda Blossom — Frictionless WooCommerce & Stripe Conversion Engine (v3.1.0)
 * Based on Stripe & Baymard 2026 Checkout UX Research:
 * - Guest-first checkout (no forced login at start)
 * - 1-Click "Buy Now" Express Checkout button (skips Cart -> straight to Checkout)
 * - Streamlined Checkout fields (collects essential fulfillment & tracking data only)
 * - Slide-out Quick Bag Drawer for instant checkout from anywhere
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Streamline WooCommerce Checkout Fields (fewer steps, faster mobile completion).
 * Collects Full Name, Email, Phone/WhatsApp, and Shipping Address for WooCommerce > Orders tracking.
 */
function tiendablossom_streamline_checkout_fields( $fields ) {
    // Remove unnecessary B2B/clutter fields that hurt mobile conversion
    unset( $fields['billing']['billing_company'] );
    unset( $fields['billing']['billing_address_2'] );
    unset( $fields['shipping']['shipping_company'] );
    unset( $fields['shipping']['shipping_address_2'] );

    // Make phone required so the boutique can send WhatsApp/SMS delivery updates
    if ( isset( $fields['billing']['billing_phone'] ) ) {
        $fields['billing']['billing_phone']['required']    = true;
        $fields['billing']['billing_phone']['placeholder'] = tb_t( 'WhatsApp / Teléfono para tu envío', 'WhatsApp / Phone for delivery updates' );
        $fields['billing']['billing_phone']['priority']    = 25;
    }

    if ( isset( $fields['billing']['billing_email'] ) ) {
        $fields['billing']['billing_email']['priority']    = 22;
        $fields['billing']['billing_email']['placeholder'] = tb_t( 'Correo para confirmación y tracking', 'Email for receipt & tracking' );
    }

    return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'tiendablossom_streamline_checkout_fields' );

/**
 * 2. Ensure Guest Checkout is always available (never block buyers with a login wall).
 */
add_filter( 'pre_option_woocommerce_enable_guest_checkout', function () {
    return 'yes';
} );

add_filter( 'pre_option_woocommerce_enable_signup_and_login_from_checkout', function () {
    return 'yes';
} );

/**
 * 3. Add 1-Click "Buy Now" Express Button next to Add to Cart on Single Product Page.
 */
function tiendablossom_buy_now_button() {
    global $product;
    if ( ! $product || ! $product->is_in_stock() || ! $product->is_purchasable() ) {
        return;
    }
    ?>
    <button
        type="submit"
        name="tb_buy_now"
        value="1"
        class="tb-buy-now-btn"
    >
        <?php echo esc_html( tb_t( '⚡ Comprar Ahora (Pago Rápido)', '⚡ Buy Now (Express Checkout)' ) ); ?>
    </button>
    <?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'tiendablossom_buy_now_button', 20 );

/**
 * Redirect straight to Checkout when "Buy Now" is clicked.
 */
function tiendablossom_buy_now_redirect( $url ) {
    if ( isset( $_REQUEST['tb_buy_now'] ) && '1' === $_REQUEST['tb_buy_now'] ) {
        return wc_get_checkout_url();
    }
    return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'tiendablossom_buy_now_redirect' );

/**
 * 4. Customize Checkout "Place Order" CTA to inspire confidence & action.
 */
function tiendablossom_order_button_text() {
    return tb_t( '🔒 Pagar de Forma Segura con Stripe', '🔒 Complete Secure Payment' );
}
add_filter( 'woocommerce_order_button_text', 'tiendablossom_order_button_text' );

/**
 * 5. Render Slide-Out Quick Bag Drawer in Footer + AJAX Fragment Refresh.
 */
function tiendablossom_render_cart_drawer() {
    if ( ! class_exists( 'WooCommerce' ) || is_cart() || is_checkout() ) {
        return;
    }
    ?>
    <div class="tb-cart-backdrop" id="tb-cart-backdrop" hidden></div>
    <aside class="tb-cart-drawer" id="tb-cart-drawer" aria-hidden="true" aria-label="<?php echo esc_attr( tb_t( 'Tu Bolsa', 'Your Bag' ) ); ?>">
        <div class="tb-cart-drawer__head">
            <h3><?php echo esc_html( tb_t( 'Tu Bolsa', 'Your Bag' ) ); ?></h3>
            <button type="button" class="tb-cart-close" data-close-cart aria-label="<?php echo esc_attr( tb_t( 'Cerrar bolsa', 'Close bag' ) ); ?>">&times;</button>
        </div>
        <div class="tb-cart-drawer__body">
            <div class="widget_shopping_cart_content">
                <?php woocommerce_mini_cart(); ?>
            </div>
        </div>
    </aside>
    <?php
}
add_action( 'wp_footer', 'tiendablossom_render_cart_drawer', 30 );
