<?php
defined('ABSPATH') || exit;
/* V46: national catalog + regional warehouse configuration. No URL, price or stock overrides. */
function sdc_regions_preview(): bool {
    return (string)get_option('blog_public')==='0' && in_array(rtrim(home_url('/'),'/'),['https://www.sdc-dev.mrseo.com.ua','http://127.0.0.1:8080'],true);
}
function sdc_regions_defaults(): array {
    return [
        'kr'=>['label'=>'Кривий Ріг','phone'=>'+380675644002','phone_label'=>'067 564 40 02','enabled'=>true],
        'dn'=>['label'=>'Дніпро','phone'=>'+380675422003','phone_label'=>'067 542 20 03','enabled'=>true],
    ];
}
function sdc_regions(): array {
    $saved=get_option('sdc_regions_v1',null);
    $rows=is_array($saved)?$saved:sdc_regions_defaults();
    $national=['label'=>'Вся Україна','phone'=>'+380675644002','phone_label'=>'067 564 40 02','enabled'=>true];
    $out=['ua'=>$national];
    foreach($rows as $id=>$r)if(is_array($r)&&!empty($r['enabled'])&&preg_match('/^[a-z0-9-]{1,40}$/D',(string)$id)&&!in_array($id,['ua','vn-preview'],true)&&!empty($r['label']))$out[$id]=$r;
    if(sdc_regions_preview())$out['vn-preview']=['label'=>'Вінниця (тест)','phone'=>'','phone_label'=>'','enabled'=>true,'preview'=>true];
    return $out;
}
function sdc_warehouses(): array {
    $rows=get_option('sdc_warehouses_v1',[]);
    return is_array($rows)?$rows:[];
}
function sdc_region_options(): void {
    foreach(sdc_regions() as $id=>$region){
        $attrs=['data-phone'=>$region['phone']??'','data-phone-label'=>$region['phone_label']??'','data-preview'=>empty($region['preview'])?'0':'1'];
        if(function_exists('sdc_rseo_switch_url')){
            $url=sdc_rseo_switch_url($id);
            if($url!=='')$attrs['data-rseo-url']=$url;
        }
        echo '<option value="'.esc_attr($id).'"';
        foreach($attrs as $k=>$v)echo ' '.$k.'="'.esc_attr($v).'"';
        $current=function_exists('sdc_rseo_current')?sdc_rseo_current():[];
        if(($current['region']??'')===$id)echo ' selected';
        echo '>'.esc_html($region['label']).'</option>';
    }
}
/* Only explicit product-to-warehouse assignments are evidence of a regional offer. */
function sdc_region_product_summary($p): array {
    $summary=[];
    if(!$p instanceof WC_Product)return $summary;
    $offers=$p->get_meta('_sdc_warehouse_offers_v1',true);
    if(!is_array($offers))return $summary;
    $regions=sdc_regions();
    foreach(sdc_warehouses() as $id=>$w){
        $city=$w['region']??'';
        if(empty($w['enabled'])||!isset($regions[$city])||!empty($regions[$city]['preview'])||!isset($offers[$id])||!is_array($offers[$id]))continue;
        $offer=$offers[$id];
        if(($offer['status']??'')==='local')$summary[$city]='local';
        elseif(($offer['status']??'')==='request'&&!isset($summary[$city]))$summary[$city]='request';
    }
    return $summary;
}
add_action('woocommerce_single_product_summary',static function(){
    global $product;
    if(!$product instanceof WC_Product)return;
    echo '<p class="sdc-region-product" data-sdc-region-product="'.esc_attr(wp_json_encode(sdc_region_product_summary($product))).'" hidden aria-live="polite"></p>';
},14);
add_action('wp_enqueue_scripts',static function(){
    $d=get_template_directory();$u=get_template_directory_uri();
    wp_enqueue_script('sdc-regions',$u.'/assets/regions.js',[],substr(hash_file('sha256',$d.'/assets/regions.js'),0,16),true);
    wp_enqueue_style('sdc-regions',$u.'/assets/regions.css',['sdc-store-header'],substr(hash_file('sha256',$d.'/assets/regions.css'),0,16));
},45);
/* Preserve a validated user-selected region on future classic checkout orders, not an address or routing decision. */
add_action('woocommerce_after_order_notes',static function(){
    echo '<input type="hidden" name="sdc_selected_region" value="ua" data-sdc-region-order>';
});
add_action('woocommerce_checkout_create_order',static function($order){
    $raw=$_POST['sdc_selected_region']??'ua';
    $id=is_string($raw)?sanitize_key(wp_unslash($raw)):'ua';
    $regions=sdc_regions();
    if(!isset($regions[$id])||!empty($regions[$id]['preview']))$id='ua';
    $order->update_meta_data('_sdc_selected_region',$id);
},10);
if(is_admin())require_once __DIR__.'/regions-admin.php';
