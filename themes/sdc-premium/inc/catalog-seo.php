<?php
defined('ABSPATH') || exit;
/**
 * SDC metadata fallback for products and categories.
 * Leave title/description ownership to an installed SEO plugin instead of duplicating tags.
 */
function sdc_catalog_seo_external_owner(): bool {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')
        || defined('SEOPRESS_VERSION') || defined('THE_SEO_FRAMEWORK_VERSION');
}
function sdc_catalog_seo_value(string $key): string {
    if (sdc_catalog_seo_external_owner() || !in_array($key,['title','description'],true)) return '';
    if (is_singular('product')) return (string)get_post_meta(get_queried_object_id(),'_sdc_seo_'.$key,true);
    if (is_tax('product_cat')) return (string)get_term_meta(get_queried_object_id(),'_sdc_seo_'.$key,true);
    return '';
}
add_filter('pre_get_document_title',static function($title){
    $custom=sdc_catalog_seo_value('title');
    return $custom!=='' ? $custom : $title;
},20);
add_action('wp_head',static function(){
    $description=sdc_catalog_seo_value('description');
    if($description!=='') echo '<meta name="description" content="'.esc_attr($description).'">'."\n";
},5);
