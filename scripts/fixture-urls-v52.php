<?php
if(rtrim(home_url('/'),'/')!=='http://127.0.0.1:8080'||(string)get_option('blog_public')!=='0')throw new RuntimeException('Local fixture only');
function check_v52($ok,$message){if(!$ok)throw new RuntimeException($message);}
update_option('sdc_v52_fixture','yes');
check_v52(sdc_v52_staging_origin('https://sdc-dev.mrseo.com.ua/'),'Non-www staging alias');
check_v52(sdc_v52_staging_origin('https://www.sdc-dev.mrseo.com.ua'),'WWW staging alias');
check_v52(!sdc_v52_staging_origin('https://sdc.ua')&&!sdc_v52_staging_origin('https://sdc-dev.mrseo.com.ua.example.org'),'Production and lookalike denied');
check_v52(!sdc_v52_staging_enabled(),'Local test is not staging');
check_v52(sdc_latin_slug('Цегла рядова М100 повнотіла керамічна')==='tsegla-riadova-m100-povnotila-keramichna','Ukrainian transliteration');
check_v52(sdc_latin_slug('Газобетон 600х200×300')==='gazobeton-600x200x300','Dimensions');
$manifest=json_decode(file_get_contents(__DIR__.'/../catalog/current.json'),true,32,JSON_THROW_ON_ERROR);
foreach($manifest['categories'] as $row)check_v52(sdc_latin_slug_valid($row['slug']),'Manifest category slug');
$term=wp_insert_term('Газобетон тест','product_cat');
check_v52(!is_wp_error($term),'Term insert');
$t=get_term($term['term_id'],'product_cat');
check_v52($t->slug==='gazobeton-test','Term Latin slug: '.$t->slug);
$term2=wp_insert_term('Газобетон інший','product_cat',['slug'=>'газобетон-тест']);
check_v52(!is_wp_error($term2),'Term conflict');
$t2=get_term($term2['term_id'],'product_cat');
check_v52(sdc_latin_slug_valid($t2->slug)&&$t2->slug!==$t->slug,'Term collision');
wp_update_term($t->term_id,'product_cat',['name'=>'Нова назва']);
check_v52(get_term($t->term_id,'product_cat')->slug===$t->slug,'Existing category stable');
$page=wp_insert_post(['post_title'=>'Умови доставки','post_type'=>'page','post_status'=>'publish'],true);
check_v52(!is_wp_error($page)&&get_post_field('post_name',$page)==='umovy-dostavky','Page slug');
wp_update_post(['ID'=>$page,'post_title'=>'Нові умови']);
check_v52(get_post_field('post_name',$page)==='umovy-dostavky','Page title edit stable');
$p=new WC_Product_Simple();$p->set_name('Тестовий газоблок');$p->set_sku('V52-NEW-1');$p->set_status('draft');$id=$p->save();
check_v52(get_post_field('post_name',$id)==='testovyi-gazoblok','New draft product slug');
$q=new WC_Product_Simple();$q->set_name('Тестовий газоблок');$q->set_sku('V52-NEW-2');$q->set_status('draft');$id2=$q->save();
check_v52(sdc_latin_slug_valid(get_post_field('post_name',$id2))&&get_post_field('post_name',$id2)!==get_post_field('post_name',$id),'Draft product collision');
global $wpdb;
$rows=[];
foreach($manifest['products'] as $source){
 $p=new WC_Product_Simple();$p->set_name($source['name']);$p->set_sku($source['sku']);$p->set_status('publish');$p->set_regular_price('10');$p->set_manage_stock(true);$p->set_stock_quantity(25);$p->set_category_ids([$t->term_id]);$p->update_meta_data('_sdc_pilot_source_url',$source['pilot_source']['url']);$id=$p->save();
 // Simulate an existing pre-V52 Cyrillic record without altering production data.
 $legacy=sanitize_title($source['name']);check_v52(!sdc_latin_slug_valid($legacy),'Legacy fixture');
 $wpdb->update($wpdb->posts,['post_name'=>$legacy],['ID'=>$id]);clean_post_cache($id);
 $rows[$source['sku']]=['id'=>$id,'old'=>get_permalink($id)];
}
flush_rewrite_rules(false);
$result=sdc_v52_migrate_pilot_urls();
check_v52(count($result)===3&&!array_diff(array_values($result),['migrated']),'Migration: '.wp_json_encode($result));
foreach($rows as $sku=>&$row){
 $id=$row['id'];$p=wc_get_product($id);
 check_v52($p->get_sku()===$sku&&$p->get_regular_price()==='10'&&(int)$p->get_stock_quantity()===25&&$p->get_status()==='publish','Identity and commercial data preserved');
 $row['new']=get_permalink($id);
 check_v52($row['old']!==$row['new']&&sdc_latin_slug_valid($p->get_slug()),'New permalink');
 check_v52(wp_get_canonical_url($id)===$row['new'],'Canonical');
 $p->set_name($p->get_name().' — новий опис');$p->save();
 check_v52(get_permalink($id)===$row['new'],'WooCommerce name edit preserves permalink');
}
unset($row);
$second=sdc_v52_migrate_pilot_urls();check_v52(!array_diff(array_values($second),['already_latin']),'Idempotent');
$provider=new WP_Sitemaps_Posts();$sitemap=array_column($provider->get_url_list(1,'product'),'loc');
foreach($rows as $row)check_v52(in_array($row['new'],$sitemap,true)&&!in_array($row['old'],$sitemap,true),'Sitemap provider');
file_put_contents('/tmp/sdc-v52-urls.json',wp_json_encode(array_values($rows),JSON_PRETTY_PRINT));
echo "PASS: Latin slugs, collisions, stable URLs, three pilot migrations, identity, canonical and sitemap provider.\n";
