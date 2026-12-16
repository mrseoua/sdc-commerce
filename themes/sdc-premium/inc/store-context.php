<?php
defined('ABSPATH') || exit;
$shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$cart = function_exists('wc_get_cart_url') ? wc_get_cart_url() : $shop;
$account = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : $shop;
$assets = trailingslashit(get_template_directory_uri());
require get_template_directory().'/inc/catalog-directions.php';
$cats=[];
foreach($sdc_featured as $slug)$cats[$slug]=$sdc_directions[$slug]['name'];
$category_url = static function ($slug, $name) {
 $term = get_term_by('slug', $slug, 'product_cat');
 if ($term) { $url = get_term_link($term); if (!is_wp_error($url)) return $url; }
 return add_query_arg(['s'=>$name,'post_type'=>'product'], home_url('/'));
};
$icon = static function ($name) {
 $paths = [
 'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
 'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
 'pin'=>'<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/>',
 'user'=>'<circle cx="12" cy="7" r="3.5"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
 'cart'=>'<path d="M2 4h3l3 12h11l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>',
 'phone'=>'<path d="m5 3 4 1 2 5-3 2c1 3 3 5 6 6l2-3 5 2 1 4c-7 5-22-10-17-17z"/>',
 'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>',
 'cube'=>'<path d="m3 7 9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4m-9 4v10"/>',
 'award'=>'<circle cx="12" cy="9" r="6"/><path d="m8 14-2 7 6-3 6 3-2-7"/>',
 'truck'=>'<path d="M2 4h13v13H2zM15 8h4l3 5v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
 'payment'=>'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h5"/>',
 'help'=>'<circle cx="12" cy="12" r="9"/><path d="M9 9a3 3 0 1 1 5 2c-2 1-2 2-2 3m0 3h.01"/>',
 'heart'=>'<path d="M20.8 5.8a5 5 0 0 0-7.1 0L12 7.5l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 22l8.8-9.1a5 5 0 0 0 0-7.1Z"/>',
 'arrow'=>'<path d="M3 12h17m-6-6 6 6-6 6"/>',
 ];
 echo '<svg class="sp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
};

$home_section = static fn($id) => is_front_page() ? '#'.$id : home_url('/').'#'.$id;
