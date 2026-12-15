<?php
if(!defined('WP_CLI')||!WP_CLI||rtrim(home_url('/'),'/')!=='http://127.0.0.1:8080')throw new RuntimeException('Local fixture only');
update_option('blog_public','0');
update_option('sdc_kr_v58_fixture','yes');
$manifest=json_decode(file_get_contents(__DIR__.'/../catalog/current.json'),true,32,JSON_THROW_ON_ERROR);
foreach($manifest['categories'] as $c){
    if(get_term_by('slug',$c['slug'],'product_cat'))continue;
    $parent=empty($c['parent'])?0:(int)get_term_by('slug',$c['parent'],'product_cat')->term_id;
    $r=wp_insert_term($c['name'],'product_cat',['slug'=>$c['slug'],'parent'=>$parent]);
    if(is_wp_error($r))throw new RuntimeException($c['slug'].': '.$r->get_error_message());
}
$root=sdc_rseo_find('kr');$gas=sdc_rseo_find('kr',(int)get_term_by('slug','gazobeton','product_cat')->term_id);
$old_url=get_permalink($gas);
$missing=sdc_kr_catalog_seed_v58();
if($missing)throw new RuntimeException(wp_json_encode($missing));
$report=get_option('sdc_kr_catalog_v58_report');
if($report['pages']!==56||$report['roots']!==14)throw new RuntimeException('Incomplete KR migration: '.wp_json_encode($report));
if(get_permalink($gas)!==$old_url)throw new RuntimeException('Old URL changed');
$mix=sdc_rseo_find('kr',(int)get_term_by('slug','budivelni-sumishi','product_cat')->term_id);
$children=sdc_rseo_local_categories('kr',$mix);
if(count($children)!==10)throw new RuntimeException('Mix children missing');
$links=[];
foreach($children as $p)$links[]=get_permalink($p);
$missing=sdc_kr_catalog_seed_v58();
if($missing||count(sdc_rseo_local_categories('kr',$mix))!==10)throw new RuntimeException('Repair not idempotent');
flush_rewrite_rules(false);
file_put_contents('/tmp/sdc-v58.json',wp_json_encode(['root'=>get_permalink($root),'mix'=>get_permalink($mix),'children'=>$links]));
echo "PASS: actual KR pages 14+42, ten mix subcategories, unchanged URLs and idempotent repair.\n";
