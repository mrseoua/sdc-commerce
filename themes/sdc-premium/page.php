<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="content" class="sdc-inner-page sp-wrap" data-store-layout="classic-v1">
<?php while(have_posts()):the_post(); ?>
<article <?php post_class(); ?>>
<?php if(!function_exists('is_checkout')||!is_checkout()||!is_wc_endpoint_url('order-received')): ?><h1><?php the_title(); ?></h1><?php endif; ?>
<div class="sdc-page-content"><?php the_content(); ?></div>
</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
