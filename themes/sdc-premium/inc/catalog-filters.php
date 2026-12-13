<?php
defined('ABSPATH') || exit;
/** Classic WooCommerce layered navigation: no custom product SQL or invented attribute values. */
function sdc_filter_schema(): array { static $schema; return $schema??=require __DIR__.'/filter-schema.php'; }
function sdc_filter_fields(): array {
    $schema=sdc_filter_schema();
    if(is_product_category()){
        $term=get_queried_object();
        if($term instanceof WP_Term){
            if(isset($schema[$term->slug]))return $schema[$term->slug];
            foreach(get_ancestors($term->term_id,'product_cat','taxonomy') as $id){
                $parent=get_term($id,'product_cat');
                if($parent instanceof WP_Term && isset($schema[$parent->slug]))return $schema[$parent->slug];
            }
        }
    }
    return [['slug'=>'brand','label'=>__('Бренд','sdc-premium')],['slug'=>'material','label'=>__('Матеріал','sdc-premium')]];
}
function sdc_filter_archive_url(): string {
    if(is_product_category()){
        $url=get_term_link(get_queried_object());
        if(!is_wp_error($url))return $url;
    }
    return wc_get_page_permalink('shop');
}
function sdc_filter_widgets(array $fields): string {
    if(!class_exists('WC_Widget_Layered_Nav'))return '';
    $registered=wc_get_attribute_taxonomies();
    $map=[];foreach($registered as $attribute)$map[$attribute->attribute_name]=$attribute;
    $args=['before_widget'=>'<section class="sdc-filter-widget %s">','after_widget'=>'</section>','before_title'=>'<h3>','after_title'=>'</h3>'];
    ob_start();
    if(class_exists('WC_Widget_Layered_Nav_Filters'))the_widget('WC_Widget_Layered_Nav_Filters',['title'=>__('Обрані фільтри','sdc-premium')],$args);
    if(class_exists('WC_Widget_Price_Filter'))the_widget('WC_Widget_Price_Filter',['title'=>__('Ціна','sdc-premium')],$args);
    foreach($fields as $field){
        $slug=$field['slug'];
        if(!isset($map[$slug])){
            // Support existing global attributes with the exact configured display label.
            foreach($registered as $attribute)if($attribute->attribute_label===$field['label']){$slug=$attribute->attribute_name;break;}
        }
        if(!isset($map[$slug])||!taxonomy_exists(wc_attribute_taxonomy_name($slug)))continue;
        the_widget('WC_Widget_Layered_Nav',['title'=>$field['label'],'attribute'=>$slug,'display_type'=>'list','query_type'=>'or'],$args);
    }
    return (string)ob_get_clean();
}
function sdc_render_archive_filters(): void {
    $fields=sdc_filter_fields();$widgets=sdc_filter_widgets($fields);$active=is_filtered();
    ?>
    <details class="sdc-filter-drawer" id="sdc-filter-drawer" open>
      <summary><span class="sdc-filter-symbol" aria-hidden="true">☷</span> <?php esc_html_e('Фільтри','sdc-premium'); ?> <span class="sdc-filter-summary-arrow" aria-hidden="true">⌄</span></summary>
      <div class="sdc-filter-body" id="sdc-filter-body">
        <div class="sdc-filter-mobile-head"><strong><?php esc_html_e('Фільтри','sdc-premium'); ?></strong><button type="button" data-sdc-filter-close aria-label="<?php esc_attr_e('Закрити фільтри','sdc-premium'); ?>">×</button></div>
        <?php if($active): ?><a class="sdc-filter-reset" href="<?php echo esc_url(sdc_filter_archive_url()); ?>"><?php esc_html_e('Скинути всі фільтри','sdc-premium'); ?> <span aria-hidden="true">×</span></a><?php endif; ?>
        <?php if(trim($widgets)!==''): echo $widgets; // WooCommerce widget output. ?>
        <?php else: ?>
          <p class="sdc-filter-pending"><?php esc_html_e('Фільтри стануть доступними після додавання товарів та їх характеристик.','sdc-premium'); ?></p>
          <div class="sdc-filter-planned" aria-label="<?php esc_attr_e('Заплановані параметри','sdc-premium'); ?>"><?php foreach($fields as $field): ?><span><?php echo esc_html($field['label']); ?></span><?php endforeach; ?></div>
        <?php endif; ?>
      </div>
    </details>
    <?php
}
// Only new filtered archive URLs. Leave SEO plugin ownership and clean category URLs untouched.
add_filter('wp_robots',static function(array $robots): array {
    if(function_exists('is_filtered')&&function_exists('is_product_category')&&(is_shop()||is_product_category())&&is_filtered()&&!sdc_catalog_seo_external_owner()){
        unset($robots['index']);$robots['noindex']=true;
    }
    return $robots;
});
