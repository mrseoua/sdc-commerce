<?php defined('ABSPATH') || exit; require get_template_directory().'/inc/store-context.php'; ?>
<!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<?php require get_template_directory().'/inc/store-header.php'; ?>
