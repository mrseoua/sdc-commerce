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

/* Classic storefront styling is deliberately isolated from the custom front page. */
add_filter('body_class',static function(array $classes):array {
 if(!is_front_page())$classes[]='sdc-inner-store';
 return $classes;
});
add_action('after_setup_theme',static function(){
 add_theme_support('wc-product-gallery-zoom');
 add_theme_support('wc-product-gallery-lightbox');
 add_theme_support('wc-product-gallery-slider');
});
add_action('wp_enqueue_scripts',static function(){
 if(is_front_page())return;
 $dir=get_template_directory();$uri=get_template_directory_uri();
 wp_enqueue_style('sdc-inner-store',$uri.'/assets/inner-store.css',['sdc-store-header'],substr(hash_file('sha256',$dir.'/assets/inner-store.css'),0,16));
},30);
add_action('woocommerce_after_shop_loop_item_title',static function(){
 if(is_front_page())return;
 global $product;
 if(!$product instanceof WC_Product)return;
 $sku=sdc_is_quote_pilot($product)?$product->get_meta('_sdc_pilot_source_sku',true):$product->get_sku();
 if($sku!=='')echo '<div class="sdc-card-sku">'.esc_html(sprintf(__('Артикул: %s','sdc-premium'),$sku)).'</div>';
 $stock=wc_get_stock_html($product);
 if($stock!=='')echo '<div class="sdc-card-stock">'.wp_kses_post($stock).'</div>';
},6);

/* Pilot catalog: reference products on noindex staging only; never sell or claim stock. */
function sdc_is_quote_pilot($product): bool {
 return $product instanceof WC_Product && str_starts_with($product->get_sku(),'SDC-PILOT-BRICK-') && $product->get_meta('_sdc_pilot_source_url',true)!=='';
}
add_filter('woocommerce_is_purchasable',static fn($purchasable,$product)=>sdc_is_quote_pilot($product)?false:$purchasable,100,2);
add_filter('woocommerce_get_stock_html',static fn($html,$product)=>sdc_is_quote_pilot($product)?'':$html,100,2);
add_filter('woocommerce_get_price_html',static function($html,$product){
 if(sdc_is_quote_pilot($product)&&$product->get_price()==='')return '<span class="sdc-quote-price">'.esc_html__('Ціну уточнюйте','sdc-premium').'</span>';
 return $html;
},100,2);
add_filter('woocommerce_product_add_to_cart_text',static fn($text,$product)=>sdc_is_quote_pilot($product)?__('Дізнатися ціну','sdc-premium'):$text,100,2);
require_once get_template_directory() . '/inc/product-page.php';

/* Preserve original quote UI for the other pilot products. */
add_action('woocommerce_single_product_summary',static function(){
 global $product;if(!sdc_is_quote_pilot($product)||sdc_pdp_enabled($product))return;
 echo '<div class="sdc-quote-notice">'.esc_html__('Ціну та наявність уточнюйте у менеджера.','sdc-premium').' <a class="button alt" href="'.esc_url(home_url('/').'#sp-delivery').'">'.esc_html__('Контакти','sdc-premium').'</a></div>';
},31);
