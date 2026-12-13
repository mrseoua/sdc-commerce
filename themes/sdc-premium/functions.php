<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', static function () {
    load_theme_textdomain('sdc-premium', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
});
add_action('wp_enqueue_scripts', static function () {
    wp_enqueue_style('sdc-premium', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
});

require_once get_template_directory() . '/inc/catalog-seo.php';

add_action('wp_enqueue_scripts',static function(){
 $dir=get_template_directory();$uri=get_template_directory_uri();
 wp_enqueue_style('sdc-store-header',$uri.'/assets/store-header.css',['sdc-premium'],substr(hash_file('sha256',$dir.'/assets/store-header.css'),0,16));
 wp_enqueue_script('sdc-store-header',$uri.'/assets/store-header.js',[],substr(hash_file('sha256',$dir.'/assets/store-header.js'),0,16),true);
});

require_once get_template_directory() . '/inc/catalog-tree.php';

require_once get_template_directory() . '/inc/catalog-filters.php';
add_action('wp_enqueue_scripts',static function(){
 if(!function_exists('is_shop')||(!is_shop()&&!is_product_category()))return;
 $dir=get_template_directory();$uri=get_template_directory_uri();
 wp_enqueue_style('sdc-catalog-archive',$uri.'/assets/catalog-archive.css',['sdc-store-header'],substr(hash_file('sha256',$dir.'/assets/catalog-archive.css'),0,16));
 wp_enqueue_script('sdc-catalog-archive',$uri.'/assets/catalog-archive.js',[],substr(hash_file('sha256',$dir.'/assets/catalog-archive.js'),0,16),true);
});
