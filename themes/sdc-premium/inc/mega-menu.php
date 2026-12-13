<?php
defined('ABSPATH') || exit;
[$menu_items,$by_parent]=sdc_catalog_tree_data($sdc_directions);
$menu_url=static function($term){$url=get_term_link($term);return is_wp_error($url)?'':$url;};
$menu_items=array_filter($menu_items,static fn($term)=>$menu_url($term)!=='');
$menu_groups=require __DIR__.'/menu-groups.php';
require_once __DIR__.'/menu-brands.php';
require_once __DIR__.'/menu-icons.php';
$menu_brands=sdc_menu_brand_map($menu_items,$by_parent);
// Select the current category branch without changing the taxonomy or link targets.
$current_id=0;$current_root='';
if(function_exists('is_product_category')&&is_product_category()){
    $current=get_queried_object();
    if($current instanceof WP_Term){
        $current_id=(int)$current->term_id;
        $ancestors=array_map('intval',get_ancestors($current_id,'product_cat','taxonomy'));
        foreach($menu_items as $root_slug=>$root_term)if((int)$root_term->term_id===$current_id||in_array((int)$root_term->term_id,$ancestors,true)){$current_root=$root_slug;break;}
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
 <nav class="sp-mega sp-mega-v7" id="sp-mega" aria-label="Каталог товарів" data-menu-version="24" data-current-root="<?php echo esc_attr($current_root); ?>">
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
      <a data-mega-side="<?php echo esc_attr($slug); ?>" data-mega-target="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>"<?php if((int)$term->term_id===$current_id)echo ' aria-current="page"'; ?>><?php sdc_menu_material_icon($slug); ?><span><?php echo esc_html($term->name); ?></span></a>
      <?php if($slug!=='cegla'&&!empty($sdc_directions[$slug]['image'])): ?>
     <div class="sdc-mm-category-art"><img src="<?php echo esc_url($assets.$sdc_directions[$slug]['image']); ?>" alt="" loading="lazy" decoding="async" data-mm-art></div>
     <?php endif; ?>
     <?php if($kids): ?><button type="button" class="sdc-mm-next" data-mm-open="<?php echo esc_attr($slug); ?>" aria-label="<?php echo esc_attr('Підкатегорії: '.$term->name); ?>" aria-expanded="false" aria-controls="sdc-mm-panel-<?php echo (int)$term->term_id; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif; ?>
     </li>
    <?php endforeach; ?>
    </ul>
    <p class="sdc-mm-empty" data-mega-empty hidden>Категорії не знайдено.</p>
   </div>
   <div class="sdc-mm-stage">
   <button type="button" class="sdc-mm-back" data-mm-back>← Усі категорії</button>
   <?php foreach($menu_items as $slug=>$term):$url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[];?>
    <section class="sdc-mm-panel" id="sdc-mm-panel-<?php echo (int)$term->term_id; ?>" data-mm-panel="<?php echo esc_attr($slug); ?>"data-mm-photo-panel<?php if($slug==='cegla')echo ' data-mm-brick-panel'; ?>>
     <div class="sdc-mm-panel-heading"><h2><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($term->name); ?></a></h2><a class="sdc-mm-category-all" href="<?php echo esc_url($url); ?>">Усі товари категорії <?php $icon('arrow'); ?></a></div>
     <?php if($kids):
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
      $brick_art=['Для кладки'=>['brick-masonry.webp','cegla'],'Для облицювання'=>['brick-facing.webp','klinkerna-plytka'],'Для печей'=>['brick-fireplace.webp','materialy-dlia-pechei-ta-kaminiv']];
      $photo=$slug==='cegla'?($brick_art[$heading]??null):null;
      if($photo): ?>
       <img class="sdc-mm-group-photo" src="<?php echo esc_url($assets.'assets/menu/'.$photo[0]); ?>" alt="" width="353" height="126" loading="lazy" decoding="async" data-mm-art>
      <?php endif; ?>
      <h3><?php sdc_menu_material_icon($photo?$photo[1]:$slug); ?><?php echo esc_html(count($items)===1&&$heading===$items[0]->name?'Категорія':$heading); ?></h3>
      <?php endif; ?>
      <?php foreach($items as $child):$child_url=$menu_url($child);if(!$child_url)continue;?>
       <div class="sdc-mm-group"><a class="sdc-mm-child" data-mm-child="<?php echo esc_attr($child->slug); ?>" href="<?php echo esc_url($child_url); ?>"<?php if((int)$child->term_id===$current_id)echo ' aria-current="page"'; ?>><?php echo esc_html($child->name); ?></a><?php $render_nested($by_parent[(int)$child->term_id]??[]); ?></div>
      <?php endforeach; ?>
      <?php if($grouped): ?></section><?php endif; ?>
     <?php endforeach; ?>
     </div><?php endif; ?>
     <?php sdc_render_menu_brands($menu_brands[$slug]??[],$url,$slug,$assets); ?>
    </section>
   <?php endforeach;?>
   <div class="sdc-mm-assistance"><div class="sdc-mm-assistance-icon"><?php $icon('phone'); ?></div><div><strong>Потрібна допомога з вибором?</strong><span>Підбір матеріалів та консультація</span></div><a href="<?php echo esc_url($home_section('sp-delivery')); ?>">Зв’язатися з нами <?php $icon('arrow'); ?></a></div>
   </div>
  </div>
  <div class="sdc-mm-bottom"><a href="<?php echo esc_url($shop); ?>">Усі товари</a><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><?php $icon('cube'); ?> Калькулятори</a><a href="<?php echo esc_url($home_section('sp-delivery')); ?>"><?php $icon('truck'); ?> Доставка та консультація</a></div>
 </nav>
</div></div>
