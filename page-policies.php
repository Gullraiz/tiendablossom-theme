<?php
/**
 * Template Name: Blossom - Shipping & Returns
 */
get_header();
?>

<main class="blossom-page-shell">
    <section class="page-hero">
        <div class="container">
            <h1><?php echo esc_html( tb_t( 'Envíos y Devoluciones', 'Shipping & Returns' ) ); ?></h1>
            <p><?php echo esc_html( tb_t( 'Información clara y transparente sobre tus pedidos en Tienda Blossom.', 'Clear and transparent information about your Tienda Blossom orders.' ) ); ?></p>
        </div>
    </section>

    <section class="blossom-section">
        <div class="container content-narrow">
            <h2><?php echo esc_html( tb_t( 'Envíos', 'Shipping' ) ); ?></h2>
            <p><?php echo esc_html( tb_t( 'Procesamos los pedidos en 1–2 días hábiles. Una vez enviado, recibirás un número de seguimiento por correo electrónico.', 'Orders are processed within 1–2 business days. Once shipped, you will receive a tracking number via email.' ) ); ?></p>

            <h2><?php echo esc_html( tb_t( 'Devoluciones y Cambios', 'Returns & Exchanges' ) ); ?></h2>
            <p><?php echo esc_html( tb_t( 'Aceptamos cambios y devoluciones dentro de los 14 días posteriores a la entrega para artículos sin usar y en su empaque original. Por razones de higiene, los aretes y productos de cuidado corporal abiertos son venta final.', 'We accept returns and exchanges within 14 days of delivery for unworn items in original packaging. For hygiene reasons, earrings and opened body care items are final sale.' ) ); ?></p>

            <h2><?php echo esc_html( tb_t( 'Pagos Seguros', 'Secure Payments' ) ); ?></h2>
            <p><?php echo esc_html( tb_t( 'Todos los pagos con tarjeta se procesan de forma segura y encriptada mediante Stripe.', 'All card payments are securely encrypted and processed via Stripe.' ) ); ?></p>
        </div>
    </section>
</main>

<?php get_footer(); ?>
