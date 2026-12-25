<?php
defined('ABSPATH') || exit;
function sdc_gas_listing_data_v74(array $products): array {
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
            elseif(preg_match('/density|shchiln|щільність|плотность/u',$label))$key='density';
            elseif(preg_match('/thickness|tovshch|товщина|толщина/u',$label))$key='thickness';
            elseif(preg_match('/size|dimensions|rozmir|розмір|размер|габарит/u',$label))$key='size';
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
    foreach($options as &$items)natcasesort($items);unset($items);
    return ['labels'=>$labels,'options'=>$options,'rows'=>$rows];
}
