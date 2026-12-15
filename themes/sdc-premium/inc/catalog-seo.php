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
    if (is_singular('product')) {
        $id=get_queried_object_id();
        $saved=(string)get_post_meta($id,'_sdc_seo_'.$key,true);
        if($saved!=='')return $saved;
        $p=function_exists('wc_get_product')?wc_get_product($id):null;
        if(!$p||!function_exists('sdc_pdp_enabled')||!sdc_pdp_enabled($p))return '';
        $name=trim(wp_strip_all_tags($p->get_name()));
        if($key==='title')return $name.' | SDC';
        $short=trim(preg_replace('/\s+/u',' ',wp_strip_all_tags($p->get_short_description())));
        if($short!=='')return wp_html_excerpt($short,160,'…');
        $parts=[$name];
        foreach(['pa_brand','pa_format','pa_strength'] as $tax){
            $value=trim(wp_strip_all_tags($p->get_attribute($tax)));
            if($value!==''&&mb_stripos(implode(' ', $parts),$value)===false&&mb_strlen(implode('. ',$parts).'. '.$value)<115)$parts[]=$value;
        }
        return wp_html_excerpt(implode('. ',$parts).'. Характеристики та консультація щодо замовлення в SDC.',160,'…');
    }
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

/* V53: the clean national category remains its own canonical destination. */
add_action('wp_head',static function(){
    if(sdc_catalog_seo_external_owner()||!is_tax('product_cat')||is_paged()||(function_exists('is_filtered')&&is_filtered()))return;
    $url=get_term_link(get_queried_object());
    if(!is_wp_error($url))echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
},7);
