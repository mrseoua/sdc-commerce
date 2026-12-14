<?php
defined('ABSPATH') || exit;
/* V41: manager-confirmation checkout preview. Never enable real payment or dispatch. */
function sdc_checkout_request_mode(): bool {
    if(!did_action('wp_loaded')||!function_exists('sdc_m100_test_cart')||!sdc_m100_test_cart()||(string)get_option('blog_public')!=='0')return false;
    $host=rtrim(home_url('/'),'/');
    return $host==='https://www.sdc-dev.mrseo.com.ua'||($host==='http://127.0.0.1:8080'&&get_option('sdc_v41_local_fixture')==='yes');
}
add_filter('woocommerce_checkout_fields',static function($fields){
    if(!sdc_checkout_request_mode())return $fields;
    $b=$fields['billing']??[];
    foreach(['billing_last_name','billing_company','billing_postcode','billing_address_2'] as $key)unset($b[$key]);
    $config=[
        'billing_first_name'=>['label'=>'Ім’я','required'=>true,'priority'=>10,'class'=>['form-row-first']],
        'billing_phone'=>['label'=>'Телефон','required'=>true,'priority'=>20,'class'=>['form-row-last']],
        'billing_email'=>['label'=>'E-mail','required'=>false,'priority'=>30,'class'=>['form-row-wide']],
        'billing_country'=>['type'=>'hidden','default'=>'UA','required'=>false,'priority'=>35,'class'=>['form-row-wide']],
        'billing_city'=>['label'=>'Місто / село','required'=>true,'priority'=>40,'class'=>['form-row-first']],
        'billing_state'=>['label'=>'Область','required'=>false,'priority'=>50,'class'=>['form-row-last']],
        'billing_address_1'=>['label'=>'Вулиця, будинок','required'=>false,'priority'=>60,'class'=>['form-row-wide'],'placeholder'=>'Можна уточнити під час дзвінка'],
        'billing_address_2'=>['label'=>'Квартира, офіс або інші деталі','required'=>false,'priority'=>70,'class'=>['form-row-wide']],
    ];
    foreach($config as $key=>$patch)if(isset($b[$key]))$b[$key]=array_replace($b[$key],$patch);
    $fields['billing']=$b;
    if(isset($fields['order']['order_comments']))$fields['order']['order_comments']=array_replace($fields['order']['order_comments'],['label'=>'Коментар до замовлення','placeholder'=>'Наприклад, бажана дата доставки або умови розвантаження','required'=>false]);
    return $fields;
},100);
add_filter('woocommerce_get_country_locale',static function($locale){
    if(!sdc_checkout_request_mode())return $locale;
    foreach(['last_name','postcode','state','address_1','address_2'] as $key)$locale['UA'][$key]['required']=false;
    return $locale;
},100);
add_filter('woocommerce_checkout_get_value',static function($value,$key){
    return sdc_checkout_request_mode()&&$key==='billing_country'?'UA':$value;
},100,2);
add_filter('woocommerce_cart_needs_shipping_address',static fn($needs)=>sdc_checkout_request_mode()?false:$needs,100);
add_filter('woocommerce_no_available_payment_methods_message',static fn($message)=>sdc_checkout_request_mode()?'У тестовому режимі надсилання заявки вимкнено.':$message);
add_filter('woocommerce_order_button_text',static fn($text)=>sdc_checkout_request_mode()?'Надіслати замовлення':$text);
add_filter('woocommerce_available_payment_gateways',static fn($gateways)=>sdc_checkout_request_mode()?[]:$gateways,200);
add_action('woocommerce_after_checkout_validation',static function($data,$errors){
    if(sdc_checkout_request_mode())$errors->add('sdc_v41_preview','Тестовий режим: надсилання заявки вимкнено.');
},200,2);
add_filter('body_class',static function($classes){
    if(sdc_checkout_v40()&&sdc_checkout_request_mode())$classes[]='sdc-checkout-v41';
    return $classes;
});
add_action('woocommerce_after_checkout_billing_form',static function(){
    if(!sdc_checkout_request_mode())return;
    echo '<p class="sdc-request-hint">Менеджер зателефонує, щоб уточнити адресу, наявність і умови доставки. E-mail та точна адреса необов’язкові.</p>';
});
add_action('woocommerce_review_order_before_payment',static function(){
    if(!sdc_checkout_request_mode())return;
    echo '<section class="sdc-request-payment"><h3>Оплата після погодження</h3><p>Менеджер підтвердить наявність, доставку та остаточну вартість. Спосіб оплати узгодимо під час дзвінка. Зараз нічого сплачувати не потрібно.</p></section>';
});

add_filter('gettext',static function($translated,$original,$domain){
    if($domain!=='woocommerce'||!sdc_checkout_request_mode())return $translated;
    if(in_array($original,['Billing details','Billing & Shipping'],true))return 'Контактні дані та доставка';
    if($original==='Additional information')return 'Коментар';
    if($original==='Your order')return 'Підсумок замовлення';
    return $translated;
},20,3);

/* V42: thumbnail in the native order review; do not change the item or totals. */
add_filter('woocommerce_cart_item_name',static function($name,$item,$key){
    if(!sdc_checkout_request_mode())return $name;
    $ajax=isset($_GET['wc-ajax'])&&is_string($_GET['wc-ajax'])&&$_GET['wc-ajax']==='update_order_review';
    if(!is_checkout()&&!$ajax)return $name;
    $product=$item['data']??null;
    if(!$product instanceof WC_Product)return $name;
    return '<span class="sdc-review-product"><span class="sdc-review-photo">'.wp_kses_post($product->get_image('woocommerce_thumbnail',['alt'=>''])).'</span><span class="sdc-review-name">'.wp_kses_post($name).'</span></span>';
},30,3);
