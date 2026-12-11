<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sdc-header"><div class="sdc-shell">
<?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
<a class="sdc-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
<?php } ?>
</div></header>
<main id="content" class="sdc-shell sdc-main">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article <?php post_class(); ?>>
<h1><?php the_title(); ?></h1>
<?php the_content(); ?>
</article>
<?php endwhile; the_posts_pagination(); else : ?>
<p><?php esc_html_e('Сайт у розробці.', 'sdc-premium'); ?></p>
<?php endif; ?>
</main>
<footer class="sdc-footer"><div class="sdc-shell"><?php bloginfo('name'); ?></div></footer>
<?php wp_footer(); ?>
</body></html>
