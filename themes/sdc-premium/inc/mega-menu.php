<?php
defined('ABSPATH') || exit;
$sdc_menu_region=function_exists('sdc_rseo_current')?(sdc_rseo_current()['region']??''):'';
$menu_local_urls=[];$current_id=0;$current_root='';
$menu_aliases=['gazobeton'=>'budivelni-bloky','profnastyl'=>'profnastyl-ta-shtakhetnyk','shtakhetnyk'=>'profnastyl-ta-shtakhetnyk','hipsokarton'=>'hipsokarton-ta-lystovi-materialy','osb-plyty'=>'hipsokarton-ta-lystovi-materialy','cement'=>'cement-ta-sypuchi'];
$menu_groups=require __DIR__.'/menu-groups.php';
$menu_art=require __DIR__.'/menu-group-art.php';
require_once __DIR__.'/menu-brands.php';
require_once __DIR__.'/menu-icons.php';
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
    $menu_brands=[];$menu_products=[];$root_for=[];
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
 <nav class="sp-mega sp-mega-v7" id="sp-mega" aria-label="Каталог товарів" data-menu-version="25" data-current-root="<?php echo esc_attr($current_root); ?>">
  <button type="button" data-mega-close class="sdc-mm-close" aria-label="Закрити каталог">×</button>
  <div class="sdc-mm-layout">
   <div class="sdc-mm-rail">
    <div class="sdc-mm-rail-tools">
     <label class="sdc-mm-search"><?php $icon('search'); ?><input type="search" data-mega-search placeholder="Знайти категорію" aria-label="Знайти категорію"></label>
     <span class="sdc-mm-screen-reader" data-mega-status aria-live="polite"><?php echo count($menu_items); ?></span>
    </div>
    <ul class="sdc-mm-root-list">
    <?php foreach($menu_items as $slug=>$term): $url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[]; ?>
     <li class="sdc-mm-row" data-mm-row="<?php echo esc_attr($slug); ?>" data-mm-search="<?php echo esc_attr(implode(' ',array_merge($branch_names($term),array_column($menu_brands[$slug]??[],'name')))); ?>">
      <a data-mega-side="<?php echo esc_attr($slug); ?>" data-mega-target="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>"<?php if((int)$term->term_id===$current_id)echo ' aria-current="page"'; ?>><?php sdc_menu_material_icon($sdc_menu_region?($menu_aliases[$slug]??$slug):$slug); ?><span><?php echo esc_html($term->name); ?></span></a>
      <?php if($kids): ?><button type="button" class="sdc-mm-next" data-mm-open="<?php echo esc_attr($slug); ?>" aria-label="<?php echo esc_attr('Підкатегорії: '.$term->name); ?>" aria-expanded="false" aria-controls="sdc-mm-panel-<?php echo (int)$term->term_id; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif; ?>
     </li>
    <?php endforeach; ?>
    </ul>
    <p class="sdc-mm-empty" data-mega-empty hidden>Категорії не знайдено.</p>
   </div>
   <div class="sdc-mm-stage">
   <button type="button" class="sdc-mm-back" data-mm-back>← Усі категорії</button>
   <?php foreach($menu_items as $slug=>$term):$url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[];?>
    <section class="sdc-mm-panel" id="sdc-mm-panel-<?php echo (int)$term->term_id; ?>" data-mm-panel="<?php echo esc_attr($slug); ?>" data-mm-photo-panel<?php if($slug==='cegla')echo ' data-mm-brick-panel'; ?>>
     <div class="sdc-mm-panel-heading"><h2><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($term->name); ?></a></h2><a class="sdc-mm-category-all" href="<?php echo esc_url($url); ?>">Усі товари категорії <?php $icon('arrow'); ?></a></div>
     <?php if($sdc_menu_region==='kr'&&$slug==='gazobeton'):
        $gas_icons=[
            'stinovyi-hazobeton'=>'M3 5h18v14H3zM3 12h18M9 5v7m6 0v7',
            'perehorodkovyi-hazobeton'=>'m6 4 10-2 3 3v15l-10 2-3-3zM9 7l10-2M9 7v15',
            'hazobetonovi-u-bloky'=>'m3 8 7-4 11 5v11l-11 2-7-5zM3 8l7 5 11-4M10 13v9M7 6v6m10-5v4',
            'hazobetonovi-peremychky'=>'M2 7h20v7H2zM2 17h6v4H2zm14 0h6v4h-6z',
            'klei-dlia-hazobetonu'=>'M7 3h10l-1 4 3 5v9H5v-9l3-5zM8 7h8M9 14h6',
        ];
        $gas_group_icon=static function($slug)use($gas_icons){
            echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.esc_attr($gas_icons[$slug]??'M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10').'"/></svg>';
        };
        $gas_glue=get_term_by('slug','klei-dlia-hazobetonu','product_cat');
        $gas_glue_url=$gas_glue&&!is_wp_error($gas_glue)?sdc_rseo_url('kr',(int)$gas_glue->term_id):'';
        ?>
        <div class="sdc-mm-gas" data-mm-gas-v60>
          <div class="sdc-mm-gas-brand"><img src="<?php echo esc_url($assets.'assets/menu/brands/official/udk.webp'); ?>" width="134" height="52" alt="UDK" loading="lazy" decoding="async"><div><strong>Обирайте за призначенням</strong><span>Блоки та добірні елементи</span></div></div>
          <?php if($kids||$gas_glue_url): ?><div class="sdc-mm-gas-grid">
          <?php foreach($kids as $child):$child_url=$menu_url($child);if(!$child_url)continue;?>
            <div class="sdc-mm-gas-card"><a href="<?php echo esc_url($child_url); ?>" data-mm-child="<?php echo esc_attr($child->slug); ?>"<?php if((int)$child->term_id===$current_id)echo ' aria-current="page"'; ?>><span class="sdc-mm-gas-symbol"><?php $gas_group_icon($child->slug); ?></span><strong><?php echo esc_html($child->name); ?></strong><span class="sdc-mm-gas-arrow" aria-hidden="true">›</span></a><?php $render_nested($by_parent[(int)$child->term_id]??[]); ?></div>
          <?php endforeach; ?>
          <?php if($gas_glue_url&&!in_array('klei-dlia-hazobetonu',array_map(static fn($t)=>$t->slug,$kids),true)): ?><div class="sdc-mm-gas-card"><a href="<?php echo esc_url($gas_glue_url); ?>" data-mm-gas-related><span class="sdc-mm-gas-symbol"><?php $gas_group_icon('klei-dlia-hazobetonu'); ?></span><strong>Клей для газобетону<small>Супутній матеріал</small></strong><span class="sdc-mm-gas-arrow" aria-hidden="true">›</span></a></div><?php endif; ?>
          </div><?php else: ?><a class="sdc-mm-category-all" href="<?php echo esc_url($url); ?>">Переглянути товари <?php $icon('arrow'); ?></a><?php endif; ?>
        </div>
     <?php elseif($kids):
      $kid_map=[];foreach($kids as $kid)$kid_map[$kid->slug]=$kid;
      $display_groups=[];$used=[];
      foreach($menu_groups[$slug]??[] as [$heading,$slugs]){
       $items=[];foreach($slugs as $child_slug)if(isset($kid_map[$child_slug])){$items[]=$kid_map[$child_slug];$used[$child_slug]=true;}
       if($items)$display_groups[]=[$heading,$items];
      }
      $rest=array_diff_key($kid_map,$used);if($rest)$display_groups[]=['Інші матеріали',array_values($rest)];
     ?>
     <?php
     // Presentation only: a single broad group with multiple children is split into real child cards.
     if(count($display_groups)===1&&count($display_groups[0][1])>1){
       $single=$display_groups[0][1];$display_groups=[];
       foreach($single as $child)$display_groups[]=[$child->name,[$child]];
     }
     $grouped=true;
     ?>
     <div class="sdc-mm-children<?php echo $grouped?' sdc-mm-grouped':''; ?>" data-mm-groups<?php if($grouped)echo ' data-mm-group-count="'.min(3,count($display_groups)).'"'; ?>>
     <?php foreach($display_groups as [$heading,$items]): ?>
      <?php if($grouped): ?><section class="sdc-mm-link-section">
      <?php
      $photo=$menu_art[$slug][$heading]??(!empty($sdc_directions[$slug]['image'])?[$sdc_directions[$slug]['image'],$slug]:null);
      $custom_photo='';
      if($sdc_menu_region&&count($items)===1){$thumb=(int)get_term_meta((int)$items[0]->term_id,'thumbnail_id',true);if($thumb)$custom_photo=wp_get_attachment_image_url($thumb,'medium_large')?:'';}
      if($photo||$custom_photo): ?>
       <img class="sdc-mm-group-photo" src="<?php echo esc_url($custom_photo?:$assets.$photo[0]); ?>" alt="" width="353" height="126" loading="lazy" decoding="async" data-mm-art>
      <?php endif; ?>
      <?php if(!$sdc_menu_region||count($items)!==1||$heading!==$items[0]->name): ?><h3><?php sdc_menu_material_icon($photo?$photo[1]:$slug); ?><?php echo esc_html($heading); ?></h3><?php endif; ?>
      <?php endif; ?>
      <?php foreach($items as $child):$child_url=$menu_url($child);if(!$child_url)continue;?>
       <div class="sdc-mm-group"><a class="sdc-mm-child" data-mm-child="<?php echo esc_attr($child->slug); ?>" href="<?php echo esc_url($child_url); ?>"<?php if((int)$child->term_id===$current_id)echo ' aria-current="page"'; ?>><?php echo esc_html($child->name); ?></a><?php $render_nested($by_parent[(int)$child->term_id]??[]); ?></div>
      <?php endforeach; ?>
      <?php if($grouped): ?></section><?php endif; ?>
     <?php endforeach; ?>
     </div><?php endif; ?>
     <?php if($sdc_menu_region&&!$kids&&!($sdc_menu_region==='kr'&&$slug==='gazobeton')):
        $leaf_photo=['gazobeton'=>'assets/menu/groups/gas-blocks-0f70d95f5779.webp','profnastyl'=>'assets/menu/groups/profile-sheets-750e77a36d3e.webp','shtakhetnyk'=>'assets/menu/groups/fence-7142f37344bc.webp','osb-plyty'=>'assets/menu/groups/sheet-materials.webp','trotuarna-plytka'=>'assets/menu/groups/paving-ecad37ef01ff.webp'][$slug]??($sdc_directions[$slug]['image']??'');
        $thumb=(int)get_term_meta((int)$term->term_id,'thumbnail_id',true);
        $leaf_src=$thumb?wp_get_attachment_image_url($thumb,'medium_large'):'';
        if(!$leaf_src&&$leaf_photo)$leaf_src=$assets.$leaf_photo;
        $local_products=$menu_products[$slug]??[];
        if($local_products): ?>
        <div class="sdc-mm-children sdc-mm-grouped sdc-mm-local-products" data-mm-groups data-mm-group-count="<?php echo count($local_products); ?>">
        <?php foreach($local_products as $product): ?>
          <section class="sdc-mm-link-section"><a class="sdc-mm-local-product" href="<?php echo esc_url($product->get_permalink()); ?>" data-mm-local-product><?php echo wp_kses_post($product->get_image('woocommerce_thumbnail',['loading'=>'lazy','decoding'=>'async'])); ?><span><?php echo esc_html($product->get_name()); ?></span></a></section>
        <?php endforeach; ?></div>
        <?php else: ?>
        <div class="sdc-mm-children sdc-mm-grouped" data-mm-groups data-mm-group-count="1"><section class="sdc-mm-link-section sdc-mm-local-leaf"><a class="sdc-mm-local-leaf-link" href="<?php echo esc_url($url); ?>" data-mm-local-leaf>
        <?php if($leaf_src): ?><img class="sdc-mm-group-photo" src="<?php echo esc_url($leaf_src); ?>" alt="" width="353" height="126" loading="lazy" decoding="async" data-mm-art><?php endif; ?>
        <span>Переглянути товари <?php $icon('arrow'); ?></span></a></section></div>
        <?php endif; endif; ?>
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
