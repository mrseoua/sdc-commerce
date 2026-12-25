<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/gas-listing-v74-data.php';

/* Staging-only, allowlisted detail views on the existing local category URL.
 * Source references are not WooCommerce products; never create duplicate SKU or stock data.
 * Native WC products keep their own permalink and take priority in the listing.
 */
function sdc_gas_preview_url_v77(array $row): string {
    $term=get_term_by('slug',$row['category'],'product_cat');
    $url=$term&&!is_wp_error($term)?sdc_rseo_url('kr',(int)$term->term_id):'';
    if(!$url)$url=sdc_rseo_url('kr',(int)(get_term_by('slug','gazobeton','product_cat')->term_id??0));
    return $url?add_query_arg('sdc_gas_product',$row['preview_slug'],$url):'';
}
function sdc_gas_preview_request_v77(): ?array {
    static $resolved=false,$row=null;
    if($resolved)return $row;
    $resolved=true;
    if(!isset($_GET['sdc_gas_product'])||!sdc_gas_legacy_preview_allowed_v75())return null;
    $raw=$_GET['sdc_gas_product'];if(!is_string($raw))return null;
    $key=wp_unslash($raw);if(!preg_match('/^[a-z0-9-]{1,70}$/D',$key))return null;
    $d=sdc_rseo_current();if(($d['region']??'')!=='kr'||empty($d['term'])||sdc_rseo_layout('kr')['mode']!=='multi')return null;
    $term=get_term((int)$d['term'],'product_cat');if(!$term||is_wp_error($term))return null;
    foreach(sdc_gas_legacy_catalog_v77() as $r){
        if(($r['preview_slug']??'')===$key&&in_array($term->slug,['gazobeton',$r['category']],true))return $row=$r;
    }
    return null;
}
function sdc_gas_preview_image_v77(array $row): array {
    $image=$row['image']??[];
    $base=get_template_directory_uri().'/assets/menu/kr-packshots/';
    $fallback=$base.$row['category'].'.webp';
    $local=$image['local']??'';
    $src=$local?$base.$local:($image['remote']??$fallback);
    return ['src'=>$src,'fallback'=>$fallback,'representative'=>!$local&&empty($image['remote'])];
}
add_action('template_redirect',static function(){
    if(!isset($_GET['sdc_gas_product'])||!sdc_rseo_current())return;
    if(!sdc_gas_preview_request_v77())wp_die(esc_html__('Товар не знайдено.','sdc-premium'),'', ['response'=>404,'back_link'=>true]);
    nocache_headers();
    header('X-Robots-Tag: noindex, follow',true);
},1);
add_filter('redirect_canonical',static function($redirect){
    return sdc_gas_preview_request_v77()?false:$redirect;
});
add_filter('template_include',static function($template){
    return sdc_gas_preview_request_v77()?get_template_directory().'/partials/gas-product-v77.php':$template;
},100);
add_filter('wp_robots',static function($robots){
    if(sdc_gas_preview_request_v77()){unset($robots['index'],$robots['nofollow']);$robots['noindex']=true;$robots['follow']=true;}
    return $robots;
},PHP_INT_MAX);
add_filter('pre_get_document_title',static function($title){
    $r=sdc_gas_preview_request_v77();return $r?$r['name'].' | SDC':$title;
},40);
add_filter('body_class',static function($classes){
    if(sdc_gas_preview_request_v77())$classes=array_merge($classes,['single-product','sdc-pdp-v32','sdc-pdp-v33','sdc-pdp-quote-mode','sdc-gas-pdp-preview']);
    return array_unique($classes);
});
add_action('wp_enqueue_scripts',static function(){
    if(!sdc_gas_preview_request_v77())return;
    $dir=get_template_directory();$uri=get_template_directory_uri();
    wp_enqueue_style('sdc-product-page',$uri.'/assets/product-page.css',['sdc-inner-store'],substr(hash_file('sha256',$dir.'/assets/product-page.css'),0,16));
    wp_enqueue_script('sdc-gas-product-v77',$uri.'/assets/gas-product-v77.js',[],substr(hash_file('sha256',$dir.'/assets/gas-product-v77.js'),0,16),true);
},40);
