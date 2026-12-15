<?php
if(!defined('WP_CLI')||!WP_CLI||rtrim(home_url('/'),'/')!=='http://127.0.0.1:8080'||(string)get_option('blog_public')!=='0')throw new RuntimeException('Local fixture only');
$term=get_term_by('slug','profnastyl','product_cat');
if(!$term)throw new RuntimeException('Missing regional category');
if(!taxonomy_exists('pa_brand')){
    $a=wc_create_attribute(['name'=>'Brand','slug'=>'brand','type'=>'select','order_by'=>'menu_order','has_archives'=>false]);
    if(is_wp_error($a))throw new RuntimeException($a->get_error_message());
    register_taxonomy('pa_brand','product',['hierarchical'=>true,'public'=>false]);
}
$b=wp_insert_term('Fixture V59 brand','pa_brand',['slug'=>'fixture-v59-brand']);
if(is_wp_error($b))throw new RuntimeException($b->get_error_message());
foreach(['kr-test'=>'Fixture V59 local sheet','dn-test'=>'Fixture V59 other city sheet'] as $warehouse=>$name){
    $p=new WC_Product_Simple();
    $p->set_name($name);$p->set_status('publish');$p->set_regular_price('10');$p->set_category_ids([(int)$term->term_id]);
    $p->update_meta_data('_sdc_warehouse_offers_v1',[$warehouse=>['status'=>'local']]);$p->save();
    wp_set_object_terms($p->get_id(),[(int)$b['term_id']],'pa_brand');
}
