<?php
defined('ABSPATH') || exit;
$sdc_menu_region=function_exists('sdc_rseo_current')?(sdc_rseo_current()['region']??''):'';
$menu_local_urls=[];$current_id=0;$current_root='';$kr_blocks_group='';
$menu_aliases=['gazobeton'=>'budivelni-bloky','profnastyl'=>'profnastyl-ta-shtakhetnyk','shtakhetnyk'=>'profnastyl-ta-shtakhetnyk','hipsokarton'=>'hipsokarton-ta-lystovi-materialy','osb-plyty'=>'hipsokarton-ta-lystovi-materialy','cement'=>'cement-ta-sypuchi'];
$menu_groups=require __DIR__.'/menu-groups.php';
$menu_art=require __DIR__.'/menu-group-art.php';
require_once __DIR__.'/menu-brands.php';
require_once __DIR__.'/menu-icons.php';
require_once __DIR__.'/menu-tiles-v61.php';
if($sdc_menu_region){
    // Use the exact local WP page hierarchy, not national taxonomy parentage.
    // Term IDs identify shared products; page IDs/URLs identify local navigation.
    $menu_items=[];$by_parent=[];$seen=[];
    $local_pages=sdc_rseo_local_categories($sdc_menu_region);
    $current_id=(int)(sdc_rseo_current()['term']??0);
    $walk=static function($p,$parent_term,$root_slug,$depth=0)use(&$walk,&$menu_items,&$by_parent,&$menu_local_urls,&$seen,&$current_root,$current_id,$sdc_menu_region){
        if($depth>8||isset($seen[$p->ID]))return;
        $seen[$p->ID]=true;
        $d=sdc_rseo_data($p->ID);$t=get_term((int)($d['term']??0),'product_cat');
        if(!$t||is_wp_error($t))return;
        $t=clone $t;$t->name=sdc_rseo_catalog_label($p->ID);
        $id=(int)$t->term_id;
        if(isset($menu_local_urls[$id]))return;
        $menu_local_urls[$id]=get_permalink($p);
        if(!$parent_term){$root_slug=$t->slug;$menu_items[$root_slug]=$t;}
        else $by_parent[$parent_term][]=$t;
        if($id===$current_id)$current_root=$root_slug;
        foreach(sdc_rseo_local_categories($sdc_menu_region,(int)$p->ID) as $child)$walk($child,$id,$root_slug,$depth+1);
    };
    foreach($local_pages as $p)$walk($p,0,'');
    if($sdc_menu_region==='kr'&&function_exists('sdc_kr_catalog_v63')){
        // Presentation grouping only: retain original regional URLs and page hierarchy.
        $ordered=[];
        foreach(sdc_kr_catalog_v63() as $node)if(isset($menu_items[$node[0]]))$ordered[$node[0]]=$menu_items[$node[0]];
        $menu_items=$ordered+$menu_items;
        foreach(['profnastyl-ta-shtakhetnyk'=>['profnastyl','shtakhetnyk'],'cement-ta-sypuchi'=>['cement'],'derevyna-ta-plyty'=>['osb-plyty']] as $group=>$members){
            if(!isset($menu_items[$group]))continue;
            $gid=(int)$menu_items[$group]->term_id;
            $linked=[];
            foreach($members as $member)if(isset($menu_items[$member])){
                $linked[]=$menu_items[$member];unset($menu_items[$member]);
            }
            $by_parent[$gid]=array_merge($linked,$by_parent[$gid]??[]);
        }
    }
    // V70: gas concrete is a material, not a synonym for all masonry blocks.
    // Split unrelated blocks into a presentation-only sibling panel; preserve every local URL.
    if($sdc_menu_region==='kr'&&isset($menu_items['gazobeton'])){
        $gas_id=(int)$menu_items['gazobeton']->term_id;
        $other_slugs=['betonni-bloky','keramichni-bloky','shlakobloky'];
        $other=[];$gas_children=[];
        foreach($by_parent[$gas_id]??[] as $child){
            if(in_array($child->slug,$other_slugs,true))$other[]=$child;
            else $gas_children[]=$child;
        }
        $parent=get_term_by('slug','budivelni-bloky','product_cat');
        if($other&&$parent&&!is_wp_error($parent)){
            $parent=clone $parent;$parent->name='Будівельні блоки';
            $pid=(int)$parent->term_id;
            $by_parent[$gas_id]=$gas_children;
            $existing=$by_parent[$pid]??[];
            $seen_ids=array_map(static fn($t)=>(int)$t->term_id,$existing);
            foreach($other as $t)if(!in_array((int)$t->term_id,$seen_ids,true))$existing[]=$t;
            $by_parent[$pid]=$existing;
            $local=sdc_rseo_url('kr',$pid);
            if($local)$menu_local_urls[$pid]=$local;
            else{
                $menu_local_urls[$pid]='#sdc-mm-panel-'.$pid;
                $kr_blocks_group='budivelni-bloky';
            }
            $reordered=[];
            foreach($menu_items as $key=>$item){
                if($key==='budivelni-bloky')continue;
                $reordered[$key]=$item;
                if($key==='gazobeton')$reordered['budivelni-bloky']=$parent;
            }
            $menu_items=$reordered;
            foreach($other as $child)if((int)$child->term_id===$current_id)$current_root='budivelni-bloky';
        }
    }
    // Regional groups are presentation only. Actual local children are never added or removed.
    if($sdc_menu_region==='kr'){
        $menu_groups['cegla']=[
            ['Для кладки',['tsehla-m100','tsehla-m125','sylikatna-tsehla']],
            ['Для облицювання',['klinkerna-tsehla-kerameya','hiperpresovana-tsehla-evrotsehla','klinkerna-tsehla-evroton']],
            ['Для печей',['pichna-tsehla','vohnetryvka-tsehla']],
        ];
        $menu_groups['budivelni-sumishi'][0][1][]='klei-dlia-kaminiv';
        $menu_groups['budivelni-sumishi'][1][1][]='dekoratyvni-shtukaturky';
    }
    $menu_groups['hipsokarton']=[['Листові матеріали',['vohnestiikyi-hipsokarton','stinovyi-hipsokarton','stelovyi-hipsokarton']],['Монтаж та оздоблення',['profil-dlia-hipsokartonu','shtukaturni-maiaky']]];
    $menu_groups['cement']=[['В’яжучі матеріали',['cement-m400','cement-m500']]];
    foreach($menu_aliases as $slug=>$alias){
        if(isset($menu_art[$alias]))$menu_art[$slug]=$menu_art[$alias];
        if(isset($sdc_directions[$alias])&&!isset($sdc_directions[$slug]))$sdc_directions[$slug]=$sdc_directions[$alias];
    }
    $menu_url=static fn($term)=>(string)($menu_local_urls[(int)$term->term_id]??'');
    // One bounded regional product sample, shared by all menu panels.
    // No prices, stock claims or national brand suggestions in local menus.
    $menu_brands=[];$menu_products=[];$root_for=[];$kr_photo_candidates=[];
    $map_branch=static function($term,$slug,$depth=0)use(&$map_branch,&$root_for,$by_parent){
        $id=(int)$term->term_id;if($depth>8||isset($root_for[$id]))return;
        $root_for[$id]=$slug;
        foreach($by_parent[$id]??[] as $child)$map_branch($child,$slug,$depth+1);
    };
    foreach($menu_items as $slug=>$term)$map_branch($term,$slug);
    $product_sample=$menu_items?sdc_rseo_products($sdc_menu_region,0,120):[];
    foreach($product_sample as $product){
        if(!$product->is_visible())continue;
        $roots=[];
        if($sdc_menu_region==='kr'&&$product->get_image_id()){
            $image_info=wp_get_attachment_image_src($product->get_image_id(),'medium_large');
            $photo=$image_info&&$image_info[1]>0&&$image_info[2]>0&&$image_info[1]/$image_info[2]<=2&&$image_info[2]/$image_info[1]<=2?$image_info[0]:'';
            if($photo)foreach($product->get_category_ids() as $cat_id){
                $kr_photo_candidates[(int)$cat_id][]=$photo;
            }
        }
        foreach($product->get_category_ids() as $cat_id){
            foreach(array_merge([(int)$cat_id],get_ancestors((int)$cat_id,'product_cat','taxonomy')) as $id){
                if(isset($root_for[$id])){$roots[$root_for[$id]]=true;break;}
            }
        }
        if(!$roots)continue;
        $brands=taxonomy_exists('pa_brand')?get_the_terms($product->get_id(),'pa_brand'):[];
        foreach(array_keys($roots) as $slug){
            if(count($menu_products[$slug]??[])<3)$menu_products[$slug][]=$product;
            if(is_array($brands))foreach($brands as $brand){
                if(count($menu_brands[$slug]??[])>=6)break;
                $menu_brands[$slug][$brand->term_id]=['id'=>(int)$brand->term_id,'name'=>$brand->name,'slug'=>$brand->slug];
            }
        }
    }
    $menu_root=sdc_rseo_url($sdc_menu_region)?:get_permalink(sdc_rseo_layout($sdc_menu_region)['root']);
    $menu_shop=$menu_root.'#sdc-local-categories';
    $menu_delivery=$menu_root.'#sdc-local-delivery';
}else{
    [$menu_items,$by_parent]=sdc_catalog_tree_data($sdc_directions);
    $menu_url=static function($term){$url=get_term_link($term);return is_wp_error($url)?'':$url;};
    $menu_items=array_filter($menu_items,static fn($term)=>$menu_url($term)!=='');
    $menu_brands=sdc_menu_brand_map($menu_items,$by_parent);
    $menu_shop=$shop;$menu_delivery=$home_section('sp-delivery');
    if(function_exists('is_product_category')&&is_product_category()){
        $current=get_queried_object();
        if($current instanceof WP_Term){
            $current_id=(int)$current->term_id;
            $ancestors=array_map('intval',get_ancestors($current_id,'product_cat','taxonomy'));
            foreach($menu_items as $root_slug=>$root_term)if((int)$root_term->term_id===$current_id||in_array((int)$root_term->term_id,$ancestors,true)){$current_root=$root_slug;break;}
        }
    }
}
$kr_photo_candidates=$kr_photo_candidates??[];
$kr_photo_used=[];
$kr_photo_by_term=[];
$tile_image=static function($term,$root_slug)use($sdc_menu_region,$sdc_directions,$menu_groups,$menu_art,$assets,&$kr_photo_used,&$kr_photo_by_term,$kr_photo_candidates){
    if($sdc_menu_region!=='kr')return sdc_mm_tile_image($term,$root_slug,$sdc_directions,$menu_groups,$menu_art,$assets);
    $id=(int)$term->term_id;
    if(array_key_exists($id,$kr_photo_by_term))return $kr_photo_by_term[$id];
    $slug=(string)$term->slug;
    if($photo=sdc_kr_packshot_url($slug))return $kr_photo_by_term[$id]=$photo;
    // Exact local product photos only. Never reuse editorial/category banners or SVG.
    foreach($kr_photo_candidates[$id]??[] as $src){
        if(!$src||isset($kr_photo_used[$src])||preg_match('/\.svg(?:\?|$)/i',$src))continue;
        $kr_photo_used[$src]=$id;
        return $kr_photo_by_term[$id]=$src;
    }
    return $kr_photo_by_term[$id]=sdc_kr_category_photo($term,$kr_photo_used);
};
$overview_slug='sdc-catalog-overview';
$kr_icons=$sdc_menu_region==='kr';
if($kr_icons&&!isset($menu_items[$current_root]))$current_root=isset($menu_items['gazobeton'])?'gazobeton':(string)array_key_first($menu_items);
$tile_branch=static function($terms,$root_slug,$depth=0)use(&$tile_branch,$by_parent,$menu_url,$tile_image,$kr_icons){
    if($depth>8)return;
    foreach($terms as $child){
        sdc_mm_tile($child,$menu_url($child),$tile_image($child,$root_slug),$root_slug,true,'','',$kr_icons);
        $tile_branch($by_parent[(int)$child->term_id]??[],$root_slug,$depth+1);
    }
};
$branch_terms=static function($terms,$depth=0)use(&$branch_terms,$by_parent){
    if($depth>8)return [];
    $out=[];foreach($terms as $term){$out[]=$term;$out=array_merge($out,$branch_terms($by_parent[(int)$term->term_id]??[],$depth+1));}return $out;
};
$branch_names=static function($term,$depth=0)use(&$branch_names,$by_parent){
    $names=[$term->name];
    if($depth<8)foreach($by_parent[(int)$term->term_id]??[] as $child)$names=array_merge($names,$branch_names($child,$depth+1));
    return $names;
};
$render_nested=static function($terms,$depth=0)use(&$render_nested,$by_parent,$menu_url,$current_id){
    if($depth>8||!$terms)return;
    echo '<ul class="sdc-mm-sub-list">';
    foreach($terms as $term){$url=$menu_url($term);if(!$url)continue;echo '<li><a data-mm-child="'.esc_attr($term->slug).'" href="'.esc_url($url).'"'.((int)$term->term_id===$current_id?' aria-current="page"':'').'>'.esc_html($term->name).'</a>';$render_nested($by_parent[(int)$term->term_id]??[],$depth+1);echo '</li>';}
    echo '</ul>';
};
?>
<div class="sdc-mm-flow" id="sp-catalog" inert aria-hidden="true"><div class="sdc-mm-flow-inner">
 <nav class="sp-mega sp-mega-v7" id="sp-mega" aria-label="Каталог товарів" data-menu-version="61" data-menu-layout="tiles"<?php if($kr_icons)echo ' data-menu-style="material-icons" data-kr-menu-version="72"'; ?> data-current-root="<?php echo esc_attr($current_root?:$overview_slug); ?>">
  <button type="button" data-mega-close class="sdc-mm-close" aria-label="Закрити каталог">×</button>
  <div class="sdc-mm-layout">
   <div class="sdc-mm-rail">
    <div class="sdc-mm-rail-tools">
     <label class="sdc-mm-search"><?php $icon('search'); ?><input type="search" data-mega-search placeholder="Знайти категорію" aria-label="Знайти категорію"></label>
     <span class="sdc-mm-screen-reader" data-mega-status aria-live="polite"><?php echo count($menu_items); ?></span>
    </div>
    <ul class="sdc-mm-root-list">
     <?php if(!$kr_icons): ?><li class="sdc-mm-row sdc-mm-overview-row" data-mm-row="sdc-catalog-overview" data-mm-search="Будівельні матеріали Усі категорії Каталог"><a data-mega-side="sdc-catalog-overview" data-mega-target="sdc-catalog-overview" href="<?php echo esc_url($menu_shop); ?>"><?php sdc_menu_material_icon('cegla'); ?><span>Будівельні матеріали</span></a><button type="button" class="sdc-mm-next" data-mm-open="sdc-catalog-overview" aria-label="Усі категорії" aria-expanded="false" aria-controls="sdc-mm-overview"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button></li><?php endif; ?>
    <?php foreach($menu_items as $slug=>$term): $url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[]; ?>
     <li class="sdc-mm-row" data-mm-row="<?php echo esc_attr($slug); ?>" data-mm-search="<?php echo esc_attr(implode(' ',array_merge($branch_names($term),array_column($menu_brands[$slug]??[],'name')))); ?>">
      <a data-mega-side="<?php echo esc_attr($slug); ?>" data-mega-target="<?php echo esc_attr($slug); ?>"<?php if($slug===$kr_blocks_group)echo ' data-mm-presentation-group'; ?> href="<?php echo esc_url($url); ?>"<?php if((int)$term->term_id===$current_id)echo ' aria-current="page"'; ?>><?php sdc_menu_material_icon($sdc_menu_region?($menu_aliases[$slug]??$slug):$slug); ?><span><?php echo esc_html($term->name); ?></span></a>
      <?php if($kids): ?><button type="button" class="sdc-mm-next" data-mm-open="<?php echo esc_attr($slug); ?>" aria-label="<?php echo esc_attr('Підкатегорії: '.$term->name); ?>" aria-expanded="false" aria-controls="sdc-mm-panel-<?php echo (int)$term->term_id; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif; ?>
     </li>
    <?php endforeach; ?>
    </ul>
    <p class="sdc-mm-empty" data-mega-empty hidden>Категорії не знайдено.</p>
   </div>
   <div class="sdc-mm-stage">
   <button type="button" class="sdc-mm-back" data-mm-back>← Усі категорії</button>
   <?php if(!$kr_icons): ?><section class="sdc-mm-panel" id="sdc-mm-overview" data-mm-panel="sdc-catalog-overview">
      <div class="sdc-mm-panel-heading"><h2>Будівельні матеріали</h2><a class="sdc-mm-category-all" href="<?php echo esc_url($menu_shop); ?>">Усі товари розділу <?php $icon('arrow'); ?></a></div>
      <div class="sdc-mm-tile-grid" data-mm-overview-grid>
        <?php foreach($menu_items as $root_slug=>$root_term)sdc_mm_tile($root_term,$menu_url($root_term),$tile_image($root_term,$root_slug),$root_slug); ?>
      </div>
   </section><?php endif; ?>
   <?php foreach($menu_items as $slug=>$term):$url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[];?>
    <section class="sdc-mm-panel" id="sdc-mm-panel-<?php echo (int)$term->term_id; ?>" data-mm-panel="<?php echo esc_attr($slug); ?>" data-mm-photo-panel<?php if($slug==='cegla')echo ' data-mm-brick-panel'; ?>>
     <div class="sdc-mm-panel-heading"><h2><?php if($slug===$kr_blocks_group): ?><?php echo esc_html($term->name); ?><?php else: ?><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($term->name); ?></a><?php endif; ?></h2><?php if($slug!==$kr_blocks_group): ?><a class="sdc-mm-category-all" href="<?php echo esc_url($url); ?>">Усі товари категорії <?php $icon('arrow'); ?></a><?php endif; ?></div>
     <?php $is_kr_gas=$sdc_menu_region==='kr'&&$slug==='gazobeton'; ?>
     <?php if($kids||$is_kr_gas): ?>
       <div class="sdc-mm-tile-grid" data-mm-groups>
         <?php $tile_branch($kids,$slug); ?>
         <?php if($is_kr_gas):
           $glue=get_term_by('slug','klei-dlia-hazobetonu','product_cat');
           if($glue&&!is_wp_error($glue)&&!in_array($glue->slug,array_map(static fn($t)=>$t->slug,$kids),true)){
             $glue_url=sdc_rseo_url('kr',(int)$glue->term_id);
             if($glue_url)sdc_mm_tile($glue,$glue_url,$tile_image($glue,'budivelni-sumishi'),'budivelni-sumishi',false,'Клей для газобетону','related',$kr_icons);
           }
           if(!$kids)sdc_mm_tile($term,$url,$tile_image($term,$slug),$slug,false,'Переглянути товари','',$kr_icons);
         endif; ?>
       </div>
     <?php elseif($sdc_menu_region&&!empty($menu_products[$slug])): ?>
       <div class="sdc-mm-tile-grid" data-mm-groups><?php foreach($menu_products[$slug] as $product): ?>
         <a class="sdc-mm-tile" href="<?php echo esc_url($product->get_permalink()); ?>" data-mm-local-product><span class="sdc-mm-tile-media"><?php echo wp_kses_post($product->get_image('woocommerce_thumbnail',['loading'=>'lazy','decoding'=>'async'])); ?></span><span class="sdc-mm-tile-label"><?php echo esc_html($product->get_name()); ?></span></a>
       <?php endforeach; ?></div>
     <?php else: ?>
       <div class="sdc-mm-tile-grid" data-mm-groups><?php sdc_mm_tile($term,$url,$tile_image($term,$slug),$slug,false,'Переглянути товари',$sdc_menu_region?'leaf':'',$kr_icons); ?></div>
     <?php endif; ?>
     <?php if($is_kr_gas): ?><div class="sdc-mm-gas-brand sdc-mm-tile-brand" data-mm-gas-v60><a href="https://udk.ua/" target="_blank" rel="noopener noreferrer" aria-label="UDK — джерело фотографій"><img src="<?php echo esc_url($assets.'assets/menu/brands/official/udk.webp'); ?>" width="120" height="44" alt="UDK" loading="lazy" decoding="async"></a><span>Обирайте за призначенням · <a href="https://udk.ua/" target="_blank" rel="noopener noreferrer">Фото: UDK</a></span></div><?php endif; ?>
     <?php if($kr_icons)sdc_kr_packshot_credits($branch_terms($kids?:[$term])); ?>
     <?php if($sdc_menu_region){
         $local_brands=array_values($menu_brands[$slug]??[]);
         if($sdc_menu_region==='kr'&&$slug==='gazobeton')$local_brands=array_values(array_filter($local_brands,static fn($b)=>!in_array(mb_strtolower($b['name'],'UTF-8'),['udk','юдк'],true)&&$b['slug']!=='udk'));
         sdc_render_menu_brands($local_brands,$url,$slug,$assets,true);
     }
     else sdc_render_menu_brands($menu_brands[$slug]??[],$url,$slug,$assets); ?>
    </section>
   <?php endforeach;?>
   <div class="sdc-mm-assistance"><div class="sdc-mm-assistance-icon"><?php $icon('phone'); ?></div><div><strong>Потрібна допомога з вибором?</strong><span>Підбір матеріалів та консультація</span></div><a href="<?php echo esc_url($menu_delivery); ?>">Зв’язатися з нами <?php $icon('arrow'); ?></a></div>
   </div>
  </div>
  <div class="sdc-mm-bottom"><a href="<?php echo esc_url($menu_shop); ?>">Усі товари</a><?php if(!$sdc_menu_region): ?><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><?php $icon('cube'); ?> Калькулятори</a><?php endif; ?><a href="<?php echo esc_url($menu_delivery); ?>"><?php $icon('truck'); ?> Доставка та консультація</a></div>
 </nav>
</div></div>
