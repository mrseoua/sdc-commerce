<?php
defined('ABSPATH') || exit;
/* V42: enhance the actual WooCommerce success notice, never simulate an add. */
add_filter('wc_add_to_cart_message_html',static function($message,$products,$show_qty){
    if(!is_array($products)||count($products)!==1)return $message;
    $id=(int)array_key_first($products);
    $product=wc_get_product($id);
    if(!$product||!sdc_m100_test_purchase($product))return $message;
    $quantity=wc_stock_amount($products[$id]);
    $name=$product->get_name();
    $image=$product->get_image('woocommerce_thumbnail',['class'=>'sdc-added-photo','alt'=>$name]);
    return '<div class="sdc-cart-added"><span class="sdc-added-check" aria-hidden="true">✓</span>'
        .'<div class="sdc-added-image">'.wp_kses_post($image).'</div>'
        .'<div class="sdc-added-copy"><strong>'.esc_html__('Товар додано до кошика','sdc-premium').'</strong>'
        .'<span>'.esc_html($name).' · '.esc_html(sprintf(__('%s шт.','sdc-premium'),wc_format_localized_decimal($quantity))).'</span></div>'
        .'<div class="sdc-added-actions"><a class="sdc-added-cart" href="'.esc_url(wc_get_cart_url()).'">'.esc_html__('Перейти до кошика','sdc-premium').'</a>'
        .'<a class="sdc-added-checkout" href="'.esc_url(wc_get_checkout_url()).'">'.esc_html__('Оформити замовлення','sdc-premium').'</a></div></div>';
},30,3);
add_action('wp_enqueue_scripts',static function(){
    if(!function_exists('is_product')||(!is_product()&&!is_cart()&&!is_checkout()))return;
    $dir=get_template_directory();$uri=get_template_directory_uri();
    wp_enqueue_style('sdc-cart-notice',$uri.'/assets/cart-notice.css',['sdc-inner-store'],substr(hash_file('sha256',$dir.'/assets/cart-notice.css'),0,16));
},55);
