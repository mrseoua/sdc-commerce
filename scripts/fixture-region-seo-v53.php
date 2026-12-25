<?php
if(rtrim(home_url('/'),'/')!=='http://127.0.0.1:8080'||(string)get_option('blog_public')!=='0')throw new RuntimeException('Local fixture only');
require_once get_template_directory().'/inc/region-seo-admin.php';
function verify_v53($ok,$message){if(!$ok)throw new RuntimeException($message);}
$term=wp_insert_term('Газобетон','product_cat',['slug'=>'gazobeton']);
$brick=wp_insert_term('Цегла','product_cat',['slug'=>'cegla']);
verify_v53(!is_wp_error($term)&&!is_wp_error($brick),'Taxonomies');
$term=(int)$term['term_id'];$brick=(int)$brick['term_id'];
update_option('sdc_warehouses_v1',[
 'kr-test'=>['region'=>'kr','label'=>'Local fixture KR','enabled'=>true],
 'dn-test'=>['region'=>'dn','label'=>'Local fixture DN','enabled'=>true],
 'kr-disabled'=>['region'=>'kr','label'=>'Disabled fixture','enabled'=>false]
]);
$root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
$gas=sdc_rseo_create('kr','gazobeton','Газобетон у Кривому Розі',$term,$root,'publish');
$empty=sdc_rseo_create('kr','cegla','Цегла у Кривому Розі',$brick,$root,'publish');
$dn=sdc_rseo_create('dn','dnipro','Будівельні матеріали у Дніпрі',0,0,'publish');
verify_v53($root===sdc_rseo_create('kr','kryvyi-rih','Do not overwrite',0,0,'publish'),'Idempotent page creation');
verify_v53(get_page_uri($gas)==='kryvyi-rih/gazobeton','Nested path');
foreach(['KR-ONLY'=>['kr-test'=>'local'],'DN-ONLY'=>['dn-test'=>'local'],'DISABLED'=>['kr-disabled'=>'local'],'UNASSIGNED'=>[]] as $sku=>$offers){
 $p=new WC_Product_Simple();$p->set_name('Fixture '.$sku);$p->set_sku($sku);$p->set_status('publish');$p->set_regular_price('10');$p->set_category_ids([$term]);
 $data=[];foreach($offers as $warehouse=>$status)$data[$warehouse]=['status'=>$status];
 $p->update_meta_data('_sdc_warehouse_offers_v1',$data);
 if($sku==='KR-ONLY'){$attr=new WC_Product_Attribute();$attr->set_name('Щільність');$attr->set_options(['D400']);$attr->set_visible(true);$p->set_attributes([$attr]);}
 $p->save();
}
verify_v53(array_map(static fn($p)=>$p->get_sku(),sdc_rseo_products('kr',$term))===['KR-ONLY'],'Exact city product isolation');
verify_v53(array_map(static fn($p)=>$p->get_sku(),sdc_rseo_products('dn',$term))===['DN-ONLY'],'Other city isolation');
verify_v53(!sdc_rseo_ready($root)&&!sdc_rseo_ready($gas),'Default noindex');
foreach([$root,$gas,$empty] as $id){
 wp_update_post(['ID'=>$id,'post_content'=>'Локальні умови — ізольовані тестові дані.']);
 $d=sdc_rseo_data($id);$d['approved']=true;$d['title']='Fixture SEO '.$id;$d['description']='Fixture description '.$id;$d['delivery']='Fixture delivery details.';update_post_meta($id,'_sdc_rseo',$d);
}
verify_v53(sdc_rseo_ready($root)&&sdc_rseo_ready($gas)&&!sdc_rseo_ready($empty),'Readiness requires local inventory');
verify_v53(!sdc_rseo_indexable($gas),'Staging noindex even after approval');
update_option('blog_public','1');
verify_v53(sdc_rseo_indexable($root)&&sdc_rseo_indexable($gas)&&!sdc_rseo_indexable($empty)&&!sdc_rseo_indexable($dn),'Index gates');
$provider=new WP_Sitemaps_Posts();
$urls=array_column($provider->get_url_list(1,'page'),'loc');
verify_v53(in_array(get_permalink($gas),$urls,true)&&in_array(get_permalink($root),$urls,true)&&!in_array(get_permalink($empty),$urls,true)&&!in_array(get_permalink($dn),$urls,true),'Native sitemap exclusion');
verify_v53(wp_get_canonical_url($gas)===get_permalink($gas),'Self canonical');
verify_v53(sdc_rseo_url('kr',$term)===get_permalink($gas)&&sdc_rseo_url('kr',$brick)==='','Public links only to ready pages');
// V54: independent single-direction storefront in an isolated synthetic region.
$regions=sdc_regions_defaults();$regions['vn-fixture']=['label'=>'Вінниця — fixture','phone'=>'+380000000000','phone_label'=>'Fixture phone','enabled'=>true];update_option('sdc_regions_v1',$regions);
$warehouses=sdc_warehouses();$warehouses['vn-fixture-warehouse']=['region'=>'vn-fixture','label'=>'Fixture warehouse','enabled'=>true];update_option('sdc_warehouses_v1',$warehouses);
$vn=sdc_rseo_create('vn-fixture','vinnytsia','Газобетон у Вінниці',0,0,'publish');
$duplicate=sdc_rseo_create('vn-fixture','gazobeton','Duplicate fixture',$term,$vn,'publish');
foreach([['VN-GAS',$term],['VN-BRICK',$brick]] as [$sku,$cat]){
 $p=new WC_Product_Simple();$p->set_name('Fixture '.$sku);$p->set_sku($sku);$p->set_status('publish');$p->set_category_ids([$cat]);$p->set_regular_price('10');$p->update_meta_data('_sdc_warehouse_offers_v1',['vn-fixture-warehouse'=>['status'=>'local']]);$p->save();
}
foreach([$vn,$duplicate] as $id){
 wp_update_post(['ID'=>$id,'post_content'=>'Fixture local content']);
 $d=sdc_rseo_data($id);$d['approved']=true;$d['title']='Fixture VN title';$d['description']='Fixture VN description';$d['delivery']='Fixture delivery';if($id===$vn){$d['mode']='single';$d['focus_term']=$term;}update_post_meta($id,'_sdc_rseo',$d);
}
verify_v53(sdc_rseo_indexable($vn)&&!sdc_rseo_indexable($duplicate),'Single landing indexable without child, duplicate blocked');
verify_v53(sdc_rseo_url('vn-fixture',$term)===get_permalink($vn)&&sdc_rseo_url('vn-fixture',$brick)==='','Single intent one URL');
verify_v53(sdc_rseo_local_categories('vn-fixture')===[],'No category grid');
verify_v53(array_map(static fn($p)=>$p->get_sku(),sdc_rseo_storefront_products('vn-fixture'))===['VN-GAS'],'Focus product scope excludes even local other categories');
verify_v53(sdc_rseo_storefront_products('vn-fixture',$term)===[],'Old child offers hidden');
$blocked=false;try{sdc_rseo_create('vn-fixture','cegla','Do not create',$brick,$vn,'publish');}catch(RuntimeException $e){$blocked=true;}verify_v53($blocked,'Single category child creation blocked');
// V56: real nested page and exact source menu shape.
$tree=sdc_kr_catalog_v56();
$count_nodes=static function(array $nodes)use(&$count_nodes){$n=count($nodes);foreach($nodes as $node)$n+=$count_nodes($node[2]);return $n;};
verify_v53(count($tree)===14&&$count_nodes($tree)===56,'KR source menu has 14 roots and 42 nested entries');
$nestedterm=wp_insert_term('Fixture nested gas','product_cat',['slug'=>'fixture-nested-gas','parent'=>$term]);
verify_v53(!is_wp_error($nestedterm),'Nested term');
$nestedterm=(int)$nestedterm['term_id'];
$nested=sdc_rseo_create('kr','fixture-nested-gas','Fixture nested page',$nestedterm,$gas,'publish');
verify_v53(get_page_uri($nested)==='kryvyi-rih/gazobeton/fixture-nested-gas','Nested regional path');
$p=wc_get_product(wc_get_product_id_by_sku('KR-ONLY'));$p->set_category_ids([$term,$nestedterm]);$p->save();
wp_update_post(['ID'=>$nested,'post_content'=>'Fixture nested local content']);
$nd=sdc_rseo_data($nested);$nd['approved']=true;$nd['description']='Fixture nested description';$nd['delivery']='Fixture local delivery';update_post_meta($nested,'_sdc_rseo',$nd);
verify_v53(sdc_rseo_ready($nested),'Nested page readiness with approved ancestors and local products');
verify_v53(count(sdc_rseo_local_categories('kr',$gas))===1,'Nested category navigation');
flush_rewrite_rules(false);
file_put_contents('/tmp/sdc-v53.json',wp_json_encode(['root'=>get_permalink($root),'gas'=>get_permalink($gas),'empty'=>get_permalink($empty),'dn'=>get_permalink($dn),'national'=>get_term_link($term,'product_cat'),'title'=>'Fixture SEO '.$gas,'description'=>'Fixture description '.$gas,'vn'=>get_permalink($vn),'duplicate'=>get_permalink($duplicate),'nested'=>get_permalink($nested)]));
echo "PASS: distinct city URLs, product isolation, index gates, canonical and native sitemap.\n";
