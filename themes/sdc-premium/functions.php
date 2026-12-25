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
/* V39: virtual test price, restricted to M100 and noindex staging/local fixture.
 * Never writes price or stock into the catalog database. */
function sdc_m100_test_purchase($p): bool {
 return $p instanceof WC_Product && $p->is_type('simple') && sdc_is_quote_pilot($p)
   && $p->get_sku()==='SDC-PILOT-BRICK-M100'
   && (string)get_option('blog_public')==='0'
   && get_option('woocommerce_currency')==='UAH'
   && in_array(rtrim(home_url('/'),'/'),['https://www.sdc-dev.mrseo.com.ua','http://127.0.0.1:8080'],true)
   && $p->get_price('edit')==='' && $p->get_status()==='publish';
}
foreach(['woocommerce_product_get_price','woocommerce_product_get_regular_price'] as $hook)
 add_filter($hook,static fn($value,$p)=>sdc_m100_test_purchase($p)?'10.00':$value,100,2);
add_filter('woocommerce_product_get_stock_status',static fn($value,$p)=>sdc_m100_test_purchase($p)?'instock':$value,100,2);
add_filter('woocommerce_product_get_manage_stock',static fn($value,$p)=>sdc_m100_test_purchase($p)?false:$value,100,2);
add_filter('woocommerce_is_purchasable',static fn($purchasable,$product)=>sdc_is_quote_pilot($product)&&!sdc_m100_test_purchase($product)?false:$purchasable,100,2);
function sdc_m100_test_cart(): bool {
 if(!function_exists('WC')||!WC()->cart)return false;
 foreach(WC()->cart->get_cart() as $line)if(sdc_m100_test_purchase($line['data']??null))return true;
 return false;
}
/* On the shared staging host, permit cart and checkout review, never transmit an actual test order.
 * Isolated localhost may exercise order submission with an offline payment fixture. */
function sdc_m100_shared_test_cart(): bool {
 return rtrim(home_url('/'),'/')==='https://www.sdc-dev.mrseo.com.ua' && sdc_m100_test_cart();
}
add_filter('woocommerce_available_payment_gateways',static function($gateways){
 return sdc_m100_shared_test_cart()?[]:$gateways;
},100);
add_action('woocommerce_after_checkout_validation',static function($data,$errors){
 if(sdc_m100_shared_test_cart())$errors->add('sdc_test_only',__('Тестове замовлення: оплату та надсилання вимкнено.','sdc-premium'));
},100,2);
add_action('woocommerce_store_api_checkout_update_order_from_request',static function(){
 if(sdc_m100_shared_test_cart())throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException('sdc_test_only','Тестове замовлення: оплату та надсилання вимкнено.',400);
},100);
add_action('woocommerce_checkout_create_order',static function(){
 if(sdc_m100_shared_test_cart())throw new Exception('Тестове замовлення: надсилання вимкнено.');
},100);
add_action('woocommerce_before_cart',static function(){if(sdc_m100_shared_test_cart())wc_print_notice('Тестовий кошик: ціна 10 грн/шт. не є реальною пропозицією.','notice');});
add_action('woocommerce_before_checkout_form',static function(){if(sdc_m100_shared_test_cart())wc_print_notice('Тестовий режим. Реальна оплата та надсилання замовлення вимкнені.','notice');});

add_filter('woocommerce_get_stock_html',static fn($html,$product)=>sdc_is_quote_pilot($product)?'':$html,100,2);
add_filter('woocommerce_get_price_html',static function($html,$product){
 if(sdc_is_quote_pilot($product)&&$product->get_price()==='')return '<span class="sdc-quote-price">'.esc_html__('Ціну уточнюйте','sdc-premium').'</span>';
 return $html;
},100,2);
add_filter('woocommerce_product_add_to_cart_text',static fn($text,$product)=>sdc_is_quote_pilot($product)&&!sdc_m100_test_purchase($product)?__('Дізнатися ціну','sdc-premium'):$text,100,2);
require_once get_template_directory() . '/inc/product-page.php';

/* Preserve original quote UI for the other pilot products. */
add_action('woocommerce_single_product_summary',static function(){
 global $product;if(!sdc_is_quote_pilot($product)||sdc_pdp_enabled($product))return;
 echo '<div class="sdc-quote-notice">'.esc_html__('Ціну та наявність уточнюйте у менеджера.','sdc-premium').' <a class="button alt" href="'.esc_url(home_url('/').'#sp-delivery').'">'.esc_html__('Контакти','sdc-premium').'</a></div>';
},31);

/* V40 checkout styling, independent of the checkout block/shortcode implementation. */
function sdc_checkout_v40(): bool {
 return function_exists('is_checkout')&&is_checkout()&&!is_wc_endpoint_url('order-received')&&!is_wc_endpoint_url('order-pay');
}
add_filter('body_class',static function($classes){if(sdc_checkout_v40())$classes[]='sdc-checkout-v40';return $classes;});
add_action('wp_enqueue_scripts',static function(){
 if(!sdc_checkout_v40())return;
 $dir=get_template_directory();$uri=get_template_directory_uri();
 wp_enqueue_style('sdc-checkout',$uri.'/assets/checkout.css',['sdc-inner-store'],substr(hash_file('sha256',$dir.'/assets/checkout.css'),0,16));
},50);

require_once get_template_directory() . '/inc/checkout-request.php';

require_once get_template_directory() . '/inc/cart-notice.php';

require_once get_template_directory() . '/inc/regions.php';

/* V48: shared header controls and home-only footer refinements. */
add_action('wp_enqueue_scripts',static function(){
 $dir=get_template_directory();$uri=get_template_directory_uri();
 wp_enqueue_script('sdc-header-polish-v48',$uri.'/assets/header-polish-v48.js',['sdc-regions'],substr(hash_file('sha256',$dir.'/assets/header-polish-v48.js'),0,16),true);
 wp_enqueue_style('sdc-polish-v48',$uri.'/assets/polish-v48.css',['sdc-store-header'],substr(hash_file('sha256',$dir.'/assets/polish-v48.css'),0,16));
},60);

require_once get_template_directory() . '/inc/url-standard.php';

require_once get_template_directory() . '/inc/region-seo.php';
require_once get_template_directory() . '/inc/gas-product-preview-v77.php';

/* V62: reference storefront layout and browser-local wishlist. */
add_action('wp_enqueue_scripts',static function(){
    $d=get_template_directory();$u=get_template_directory_uri();
    wp_enqueue_style('sdc-storefront-v62',$u.'/assets/storefront-v62.css',['sdc-store-header','sdc-polish-v48'],substr(hash_file('sha256',$d.'/assets/storefront-v62.css'),0,16));
    wp_enqueue_script('sdc-storefront-v62',$u.'/assets/storefront-v62.js',['sdc-store-header','sdc-header-polish-v48'],substr(hash_file('sha256',$d.'/assets/storefront-v62.js'),0,16),true);
},100);
add_action('woocommerce_single_product_summary',static function(){
    global $product;if(!$product instanceof WC_Product)return;
    printf('<button type="button" class="sdc-v62-save" data-sdc-save-product="%s" data-product-name="%s" data-product-url="%s" aria-pressed="false">♡ Додати до обраного</button>',esc_attr((string)$product->get_id()),esc_attr($product->get_name()),esc_url($product->get_permalink()));
},39);
