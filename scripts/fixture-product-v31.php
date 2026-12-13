<?php
// Isolated WordPress integration fixture; never run against SDC or production.
if (rtrim(home_url('/'),'/')!=='http://127.0.0.1:8080' || (string)get_option('blog_public')!=='0')throw new RuntimeException('Local fixture only.');
$manifest=json_decode(file_get_contents(__DIR__.'/../catalog/current.json'),true,32,JSON_THROW_ON_ERROR);
$src=$manifest['products'][0];
$root=wp_insert_term('Цегла','product_cat',['slug'=>'cegla']);
$child=wp_insert_term('Рядова цегла','product_cat',['slug'=>'riadova-tsehla','parent'=>$root['term_id']]);
$attributes=[];
foreach($src['attributes'] as $i=>$row){
 if(empty($row['taxonomy'])){$a=new WC_Product_Attribute();$a->set_name($row['name']);$a->set_options($row['values']);$a->set_visible(true);$a->set_position($i);$attributes[]=$a;continue;}
 $slug=substr($row['taxonomy'],3);$id=wc_create_attribute(['name'=>$row['name'],'slug'=>$slug,'type'=>'select']);
 if(is_wp_error($id))throw new RuntimeException($id->get_error_message());
 if(!taxonomy_exists($row['taxonomy']))register_taxonomy($row['taxonomy'],['product'],['public'=>false]);
 $ids=[];foreach($row['values'] as $v){$t=wp_insert_term($v,$row['taxonomy']);$ids[]=(int)$t['term_id'];}
 $a=new WC_Product_Attribute();$a->set_id($id);$a->set_name($row['taxonomy']);$a->set_options($ids);$a->set_visible(true);$a->set_position($i);$attributes[]=$a;
}
$photo=0;
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/image.php';
$tmp=download_url($src['images'][0]['url'],15);
if(!is_wp_error($tmp)){
 $photo=media_handle_sideload(['name'=>'sdc-reference-brick.webp','tmp_name'=>$tmp],0,$src['name']);
 if(is_wp_error($photo)){$photo=0;@unlink($tmp);}else update_post_meta($photo,'_wp_attachment_image_alt',$src['name']);
}
$p=new WC_Product_Simple();$p->set_name($src['name']);$p->set_sku($src['sku']);$p->set_category_ids([$child['term_id']]);$p->set_attributes($attributes);$p->set_status('publish');if($photo)$p->set_image_id($photo);
$p->update_meta_data('_sdc_pilot_source_sku',$src['pilot_source']['sku']);$p->update_meta_data('_sdc_pilot_source_url',$src['pilot_source']['url']);$p->set_description($src['description']);$p->set_short_description($src['short_description']);$pilot=$p->save();foreach($src['seo'] as $k=>$v)update_post_meta($pilot,'_sdc_seo_'.$k,$v);
$q=new WC_Product_Simple();$q->set_name('Тестовий товар — тільки локальна перевірка');$q->set_sku('LOCAL-V31-ONLY');$q->set_status('publish');$q->set_catalog_visibility('hidden');$q->set_category_ids([$child['term_id']]);$q->set_regular_price('20');$q->set_stock_status('instock');$q->set_attributes($attributes);$q->update_meta_data('_sdc_sale_unit','piece');$q->update_meta_data('_sdc_units_per_m2','52');$q->update_meta_data('_sdc_units_per_pallet','400');$paid=$q->save();
// Keep WooCommerce's actual generated block checkout for a second visual regression.
$block_checkout=(int)get_option('woocommerce_checkout_page_id');
$block_content=get_post_field('post_content',$block_checkout);
if(!$block_checkout||!has_block('woocommerce/checkout',$block_content)){
 $block_content='<!-- wp:woocommerce/checkout --><div class="wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading"><!-- wp:woocommerce/checkout-fields-block --><div class="wp-block-woocommerce-checkout-fields-block"><!-- wp:woocommerce/checkout-contact-information-block --><div class="wp-block-woocommerce-checkout-contact-information-block"></div><!-- /wp:woocommerce/checkout-contact-information-block --><!-- wp:woocommerce/checkout-shipping-address-block --><div class="wp-block-woocommerce-checkout-shipping-address-block"></div><!-- /wp:woocommerce/checkout-shipping-address-block --><!-- wp:woocommerce/checkout-billing-address-block --><div class="wp-block-woocommerce-checkout-billing-address-block"></div><!-- /wp:woocommerce/checkout-billing-address-block --><!-- wp:woocommerce/checkout-shipping-methods-block --><div class="wp-block-woocommerce-checkout-shipping-methods-block"></div><!-- /wp:woocommerce/checkout-shipping-methods-block --><!-- wp:woocommerce/checkout-payment-block --><div class="wp-block-woocommerce-checkout-payment-block"></div><!-- /wp:woocommerce/checkout-payment-block --><!-- wp:woocommerce/checkout-order-note-block --><div class="wp-block-woocommerce-checkout-order-note-block"></div><!-- /wp:woocommerce/checkout-order-note-block --><!-- wp:woocommerce/checkout-actions-block --><div class="wp-block-woocommerce-checkout-actions-block"></div><!-- /wp:woocommerce/checkout-actions-block --></div><!-- /wp:woocommerce/checkout-fields-block --><!-- wp:woocommerce/checkout-totals-block --><div class="wp-block-woocommerce-checkout-totals-block"><!-- wp:woocommerce/checkout-order-summary-block --><div class="wp-block-woocommerce-checkout-order-summary-block"><!-- wp:woocommerce/checkout-order-summary-cart-items-block --><div class="wp-block-woocommerce-checkout-order-summary-cart-items-block"></div><!-- /wp:woocommerce/checkout-order-summary-cart-items-block --><!-- wp:woocommerce/checkout-order-summary-subtotal-block --><div class="wp-block-woocommerce-checkout-order-summary-subtotal-block"></div><!-- /wp:woocommerce/checkout-order-summary-subtotal-block --></div><!-- /wp:woocommerce/checkout-order-summary-block --></div><!-- /wp:woocommerce/checkout-totals-block --></div><!-- /wp:woocommerce/checkout -->';
 $block_checkout=wp_insert_post(['post_title'=>'Оформлення замовлення','post_type'=>'page','post_status'=>'publish','post_content'=>$block_content]);
}
// Explicit classic cart/checkout pages and offline local payment; no external delivery.
$cart_page=wp_insert_post(['post_title'=>'Local cart','post_type'=>'page','post_status'=>'publish','post_content'=>'[woocommerce_cart]']);
$checkout_page=wp_insert_post(['post_title'=>'Local checkout','post_type'=>'page','post_status'=>'publish','post_content'=>'[woocommerce_checkout]']);
update_option('woocommerce_cart_page_id',$cart_page);
update_option('woocommerce_checkout_page_id',$checkout_page);
update_option('woocommerce_enable_guest_checkout','yes');
update_option('woocommerce_calc_taxes','no');
update_option('woocommerce_default_country','UA');
update_option('woocommerce_allowed_countries','specific');
update_option('woocommerce_specific_allowed_countries',['UA']);
update_option('woocommerce_cod_settings',['enabled'=>'yes','title'=>'Local test only','description'=>'No real payment','enable_for_virtual'=>'yes','enable_for_methods'=>[]]);
$zone=new WC_Shipping_Zone();$zone->set_zone_name('Local fixture Ukraine');$zone->add_location('UA','country');$zone->save();$method=$zone->add_shipping_method('flat_rate');update_option('woocommerce_flat_rate_'.$method.'_settings',['title'=>'Local fixture delivery','tax_status'=>'none','cost'=>'0']);
file_put_contents(getenv('SDC_FIXTURE_OUTPUT'),json_encode(['pilot'=>$pilot,'paid'=>$paid,'cart'=>$cart_page,'checkout'=>$checkout_page,'block_checkout'=>$block_checkout,'source_photo_imported'=>(bool)$photo]));
