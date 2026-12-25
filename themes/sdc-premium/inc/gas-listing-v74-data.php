<?php
defined('ABSPATH') || exit;
/* The old KR catalogue is public evidence of a product range, not of 1C identity or current stock.
 * Only a closed, explicitly allowed staging site can use these quote-only catalogue references.
 * Do not create duplicate WooCommerce products or write warehouse offers from public pages.
 */
function sdc_gas_legacy_preview_allowed_v75(): bool {
    $home=rtrim((string)get_option('home'),'/');$site=rtrim((string)get_option('siteurl'),'/');
    $fixture=$home==='http://127.0.0.1:8080'&&$site===$home&&get_option('sdc_kr_v58_fixture')==='yes';
    return (string)get_option('blog_public')==='0'&&(sdc_v52_staging_enabled()||$fixture);
}
function sdc_gas_legacy_catalog_v77(): array {
    static $products=null;
    if($products!==null)return $products;
    $file=get_template_directory().'/assets/gas-legacy-v75.json';
    $data=is_readable($file)?json_decode((string)file_get_contents($file),true):null;
    return $products=is_array($data['products']??null)?$data['products']:[];
}
function sdc_gas_legacy_rows_v75(string $slug,string $search): array {
    if(!sdc_gas_legacy_preview_allowed_v75())return [];
    $rows=[];
    foreach(sdc_gas_legacy_catalog_v77() as $r){
        if($slug!=='gazobeton'&&$slug!==$r['category'])continue;
        if($search!==''&&mb_stripos($r['name'].' '.$r['article'].' '.$r['brand'],$search,0,'UTF-8')===false)continue;
        $values=['brand'=>[$r['brand']],'density'=>[$r['density']],'thickness'=>[$r['thickness']],'size'=>[$r['size']],'availability'=>['Уточнити наявність']];
        $rows[]=['product'=>null,'legacy'=>$r,'values'=>$values];
    }
    return $rows;
}
function sdc_gas_listing_data_v74(array $products,string $slug='',string $search=''): array {
    $labels=['brand'=>'Виробник','density'=>'Щільність','thickness'=>'Товщина','size'=>'Розмір','availability'=>'Наявність'];
    $options=array_fill_keys(array_keys($labels),[]);$rows=[];
    foreach($products as $product){
        $values=[];
        foreach($product->get_attributes() as $attribute){
            if(!$attribute instanceof WC_Product_Attribute||!$attribute->get_visible())continue;
            $name=$attribute->get_name();
            $label=mb_strtolower(wc_attribute_label($name,$product).' '.$name,'UTF-8');
            $key='';
            if(preg_match('/brand|manufacturer|vyrobnyk|виробник|производитель|бренд/u',$label))$key='brand';
            elseif(preg_match('/density|shchiln|shhiln|gustyna|щільність|густина|плотность/u',$label))$key='density';
            elseif(preg_match('/thickness|tovshch|товщина|толщина/u',$label))$key='thickness';
            elseif(preg_match('/size|dimensions|format|rozmir|розмір|формат|размер|габарит/u',$label))$key='size';
            if(!$key)continue;
            $items=$attribute->is_taxonomy()?wc_get_product_terms($product->get_id(),$name,['fields'=>'names']):$attribute->get_options();
            if(is_wp_error($items))continue;
            foreach($items as $item){$item=trim(wp_strip_all_tags((string)$item));if($item!=='')$values[$key][]=$item;}
        }
        $status=sdc_region_product_summary($product)['kr']??'';
        if($status==='request')$values['availability']=['Під замовлення'];
        elseif($status==='local')$values['availability']=['Уточнити наявність'];
        foreach($values as $key=>$items){$values[$key]=array_values(array_unique($items));$options[$key]=array_values(array_unique(array_merge($options[$key],$values[$key])));}
        $rows[]=['product'=>$product,'values'=>$values];
    }
    // Only use the source catalogue where no confirmed WC results exist in this category.
    // This avoids duplicate identities and does not override confirmed local availability.
    if(!$rows){
        $rows=sdc_gas_legacy_rows_v75($slug,$search);
        foreach($rows as $row)foreach($row['values'] as $key=>$items)$options[$key]=array_values(array_unique(array_merge($options[$key],$items)));
    }
    foreach($options as &$items)natcasesort($items);unset($items);
    return ['labels'=>$labels,'options'=>$options,'rows'=>$rows,'legacy'=>!empty($rows[0]['legacy'])];
}
