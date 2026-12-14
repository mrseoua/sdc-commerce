<?php
// Local-only extension of the existing real WooCommerce fixture.
require __DIR__.'/fixture-product-v31.php';
$regions=sdc_regions_defaults();
$regions['local-test']=['label'=>'Тестове місто','phone'=>'+380000000000','phone_label'=>'Local fixture','enabled'=>true];
update_option('sdc_regions_v1',$regions);
update_option('sdc_warehouses_v1',[
 'local-warehouse'=>['region'=>'local-test','label'=>'Локальний склад (fixture)','enabled'=>true],
 'disabled-warehouse'=>['region'=>'dn','label'=>'Disabled fixture','enabled'=>false]
]);
$p=wc_get_product($pilot);
$p->update_meta_data('_sdc_warehouse_offers_v1',['local-warehouse'=>['status'=>'local','price'=>'99','stock'=>'200'],'disabled-warehouse'=>['status'=>'local']]);$p->save();
if(sdc_region_product_summary($p)!==['local-test'=>'local'])throw new RuntimeException('Regional warehouse status mismatch');
if($p->get_price()!=='10.00')throw new RuntimeException('Regional reference price must not override native price');
$b=wp_insert_term('Будівельні блоки','product_cat',['slug'=>'budivelni-bloky']);
if(!is_wp_error($b))wp_insert_term('Газобетон','product_cat',['slug'=>'gazobeton','parent'=>$b['term_id']]);
