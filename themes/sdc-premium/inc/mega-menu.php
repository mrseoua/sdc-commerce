<?php
defined('ABSPATH') || exit;
[$menu_items,$by_parent]=sdc_catalog_tree_data($sdc_directions);
$menu_url=static function($term){$url=get_term_link($term);return is_wp_error($url)?'':$url;};
$menu_items=array_filter($menu_items,static fn($term)=>$menu_url($term)!=='');
$menu_groups=require __DIR__.'/menu-groups.php';
require_once __DIR__.'/menu-brands.php';
$menu_brands=sdc_menu_brand_map($menu_items,$by_parent);
$symbols=[
 'cegla'=>'M3 5h18v14H3zM3 12h18M9 5v7m6 0v7',
 'budivelni-bloky'=>'M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10',
 'trotuarna-plytka'=>'M3 3h18v18H3zM3 9h18M3 15h18M9 3v6m6 0v6m-6 0v6',
 'pokrivlia'=>'M2 12 12 3l10 9M5 10v10h14V10M9 20v-7h6v7',
 'klinkerna-plytka'=>'M3 4h18v16H3zM3 12h18M11 4v8m3 0v8',
 'budivelni-sumishi'=>'M7 3h10l3 6-2 12H6L4 9zM4 9h16M9 14h6',
 'cement-ta-sypuchi'=>'M6 3h12l-2 4 3 13H5L8 7zM8 7h8M9 14h6',
 'uteplennia'=>'m3 7 9-4 9 4-9 4zM3 12l9 4 9-4M3 17l9 4 9-4',
 'profnastyl-ta-shtakhetnyk'=>'M3 21V4l3-2 3 2v17M9 21V4l3-2 3 2v17M15 21V4l3-2 3 2v17',
 'vodostichni-systemy'=>'M3 4h18M5 4v5a7 7 0 0 0 14 0V4M15 15v6',
 'mansardni-vikna-ta-skhody'=>'M4 3h16v18H4zM12 3v18M4 12h16',
 'fasadni-paneli'=>'M3 3h18v18H3zM3 9h18M3 15h18',
 'hipsokarton-ta-lystovi-materialy'=>'M5 4h14v12H5zM3 8v12h14',
 'materialy-dlia-pechei-ta-kaminiv'=>'M12 2c1 5 6 7 6 12a6 6 0 0 1-12 0c0-3 2-5 4-7 0 3 1 4 2 5 1-3 1-6 0-10z',
 'armatura'=>'M3 3h18v18H3zM3 9h18M3 15h18M9 3v18M15 3v18',
 'lakofarbovi-materialy'=>'M3 4h14v5H3zM17 6h4v6h-9v9',
];
$menu_icon=static function($slug)use($symbols){echo '<svg class="sdc-mm-symbol" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.esc_attr($symbols[$slug]??'M3 7l9-4 9 4v10l-9 4-9-4z'). '"/></svg>';};
$branch_names=static function($term,$depth=0)use(&$branch_names,$by_parent){
    $names=[$term->name];
    if($depth<8)foreach($by_parent[(int)$term->term_id]??[] as $child)$names=array_merge($names,$branch_names($child,$depth+1));
    return $names;
};
$render_nested=static function($terms,$depth=0)use(&$render_nested,$by_parent,$menu_url){
    if($depth>8||!$terms)return;
    echo '<ul class="sdc-mm-sub-list">';
    foreach($terms as $term){$url=$menu_url($term);if(!$url)continue;echo '<li><a data-mm-child="'.esc_attr($term->slug).'" href="'.esc_url($url).'">'.esc_html($term->name).'</a>';$render_nested($by_parent[(int)$term->term_id]??[],$depth+1);echo '</li>';}
    echo '</ul>';
};
?>
<div class="sdc-mm-flow" id="sp-catalog" inert aria-hidden="true"><div class="sdc-mm-flow-inner">
 <nav class="sp-mega sp-mega-v7" id="sp-mega" aria-label="Каталог товарів" data-menu-version="14">
  <div class="sdc-mm-top"><div class="sdc-mm-brand"><strong>Каталог матеріалів</strong></div><label class="sdc-mm-search"><?php $icon('search'); ?><input type="search" data-mega-search placeholder="Знайти категорію" aria-label="Знайти категорію"></label><a class="sdc-mm-all" href="<?php echo esc_url($shop); ?>">Усі товари <?php $icon('arrow'); ?></a><button type="button" data-mega-close class="sdc-mm-close" aria-label="Закрити каталог">×</button></div>
  <div class="sdc-mm-layout">
   <div class="sdc-mm-rail">
    <div class="sdc-mm-rail-title">НАПРЯМИ <span data-mega-status><?php echo count($menu_items); ?></span></div>
    <ul class="sdc-mm-root-list">
    <?php foreach($menu_items as $slug=>$term): $url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[]; ?>
     <li class="sdc-mm-row" data-mm-row="<?php echo esc_attr($slug); ?>" data-mm-search="<?php echo esc_attr(implode(' ',array_merge($branch_names($term),array_column($menu_brands[$slug]??[],'name')))); ?>">
      <a data-mega-side="<?php echo esc_attr($slug); ?>" data-mega-target="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>"><?php $menu_icon($slug); ?><span><?php echo esc_html($term->name); ?></span></a>
      <?php if($kids): ?><button type="button" class="sdc-mm-next" data-mm-open="<?php echo esc_attr($slug); ?>" aria-label="<?php echo esc_attr('Підкатегорії: '.$term->name); ?>" aria-expanded="false" aria-controls="sdc-mm-panel-<?php echo (int)$term->term_id; ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button><?php endif; ?>
     </li>
    <?php endforeach; ?>
    </ul>
    <p class="sdc-mm-empty" data-mega-empty hidden>Категорії не знайдено.</p>
   </div>
   <div class="sdc-mm-stage">
   <button type="button" class="sdc-mm-back" data-mm-back>← Усі категорії</button>
   <?php foreach($menu_items as $slug=>$term):$url=$menu_url($term);$kids=$by_parent[(int)$term->term_id]??[];?>
    <section class="sdc-mm-panel" id="sdc-mm-panel-<?php echo (int)$term->term_id; ?>" data-mm-panel="<?php echo esc_attr($slug); ?>">
     <div class="sdc-mm-panel-heading"><div class="sdc-mm-panel-title">
     <div class="sdc-mm-panel-kicker"><?php echo esc_html($sdc_directions[$slug]['label']??'Каталог матеріалів'); ?></div>
     <h2><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($term->name); ?></a></h2>
     </div><a class="sdc-mm-category-all" href="<?php echo esc_url($url); ?>">Уся категорія <?php $icon('arrow'); ?></a></div>
     <?php if($kids):
      $kid_map=[];foreach($kids as $kid)$kid_map[$kid->slug]=$kid;
      $display_groups=[];$used=[];
      foreach($menu_groups[$slug]??[] as [$heading,$slugs]){
       $items=[];foreach($slugs as $child_slug)if(isset($kid_map[$child_slug])){$items[]=$kid_map[$child_slug];$used[$child_slug]=true;}
       if($items)$display_groups[]=[$heading,$items];
      }
      $rest=array_diff_key($kid_map,$used);if($rest)$display_groups[]=['Інші матеріали',array_values($rest)];
     ?>
     <div class="sdc-mm-children" data-mm-groups>
     <?php foreach($display_groups as [$heading,$items]): ?>
      <div class="sdc-mm-topic"><h3><?php echo esc_html($heading); ?></h3>
      <?php foreach($items as $child):$child_url=$menu_url($child);if(!$child_url)continue;?>
       <div class="sdc-mm-group"><a class="sdc-mm-child" data-mm-child="<?php echo esc_attr($child->slug); ?>" href="<?php echo esc_url($child_url); ?>"><?php echo esc_html($child->name); ?><span aria-hidden="true">↗</span></a><?php $render_nested($by_parent[(int)$child->term_id]??[]); ?></div>
      <?php endforeach; ?>
      </div>
     <?php endforeach; ?>
     </div><?php endif; ?>
     <?php sdc_render_menu_brands($menu_brands[$slug]??[],$url); ?>
    </section>
   <?php endforeach;?>
   </div>
  </div>
  <div class="sdc-mm-bottom"><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><?php $icon('cube'); ?> Калькулятори</a><a href="<?php echo esc_url($home_section('sp-delivery')); ?>"><?php $icon('truck'); ?> Доставка та консультація</a></div>
 </nav>
</div></div>
