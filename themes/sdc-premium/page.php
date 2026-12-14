<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="content" class="sdc-inner-page sp-wrap" data-store-layout="classic-v1">
<?php while(have_posts()):the_post(); ?>
<article <?php post_class(); ?>>
<?php if(!function_exists('is_checkout')||!is_checkout()||!is_wc_endpoint_url('order-received')): ?><h1><?php the_title(); ?></h1><?php endif; ?>
<?php if(sdc_checkout_v40()&&sdc_m100_shared_test_cart()): ?>
<div class="sdc-checkout-test-notice" role="status"><?php esc_html_e('Тестовий режим: ціна умовна, реальну оплату та надсилання замовлення вимкнено.','sdc-premium'); ?></div>
<?php endif; ?>
<div class="sdc-page-content"><?php if(sdc_checkout_v40()&&sdc_checkout_request_mode()){echo do_shortcode('[woocommerce_checkout]');}else{the_content();} ?></div>
</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
