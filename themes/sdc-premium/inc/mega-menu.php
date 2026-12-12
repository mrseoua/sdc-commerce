<?php
defined('ABSPATH') || exit;
// Real WooCommerce taxonomy only; synthetic/default categories stay out of navigation.
$menu_items = [];
$all_terms = taxonomy_exists('product_cat') ? get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]) : [];
if (is_wp_error($all_terms)) $all_terms=[];
$default_cat=(int)get_option('default_product_cat');
$by_parent=[];$by_slug=[];
foreach($all_terms as $term){
 if((int)$term->term_id===$default_cat || str_starts_with($term->slug,'sdc-test-')) continue;
 $by_parent[(int)$term->parent][]=$term;$by_slug[$term->slug]=$term;
}
foreach($sdc_directions as $slug=>$direction){
 if(isset($by_slug[$slug]) && (int)$by_slug[$slug]->parent===0) $menu_items[$slug]=$by_slug[$slug];
}
foreach($by_parent[0]??[] as $term) if(!isset($menu_items[$term->slug])) $menu_items[$term->slug]=$term;

$menu_url=static function($term){$url=get_term_link($term);return is_wp_error($url)?'':$url;};
?>
<details class="sp-catalog" id="sp-catalog">
 <summary class="sp-btn sp-catalog-trigger" id="sp-catalog-trigger"><span class="sp-menu-symbol"><?php $icon('menu'); ?></span><span>Каталог товарів</span><svg class="sp-mega-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
 <nav class="sp-mega sp-mega-v3" id="sp-mega" aria-label="Каталог товарів" data-menu-version="3">
 <div class="sp-mega-shell">
  <div class="sp-mega-top"><div class="sp-mega-intro"><span class="sp-mega-kicker"><i></i> SDC / MATERIALS</span><h2>Каталог <em>матеріалів.</em></h2></div>
   <div class="sp-mega-controls"><label class="sp-mega-search"><?php $icon('search'); ?><input type="search" data-mega-search placeholder="Знайти категорію" aria-label="Знайти категорію"></label><a class="sp-mega-all" href="<?php echo esc_url($shop); ?>">Усі товари <?php $icon('arrow'); ?></a><button type="button" class="sp-mega-close" aria-label="Закрити каталог" data-mega-close>×</button></div>
  </div>
  <div class="sp-mega-layout">
   <aside class="sp-mega-sidebar">
    <div class="sp-mega-side-heading">НАПРЯМИ <span><?php echo count($menu_items); ?></span></div>
    <button type="button" class="sp-mega-side-all" data-mega-reset>Усі категорії <span>↗</span></button>
    <div class="sp-mega-side-list">
    <?php $i=0;foreach($menu_items as $slug=>$term): $url=$menu_url($term);if(!$url)continue;$i++; ?>
     <a class="sp-mega-side-link" data-mega-side="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>"><small><?php echo esc_html(str_pad((string)$i,2,'0',STR_PAD_LEFT)); ?></small><span><?php echo esc_html($term->name); ?></span><span aria-hidden="true">›</span></a>
    <?php endforeach; ?>
    </div>
    <div class="sp-mega-side-services"><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><?php $icon('cube'); ?> Калькулятори <?php $icon('arrow'); ?></a><a href="<?php echo esc_url($home_section('sp-delivery')); ?>"><?php $icon('truck'); ?> Доставка <?php $icon('arrow'); ?></a></div>
   </aside>
   <div class="sp-mega-stage">
    <div class="sp-mega-stage-top"><span data-mega-status aria-live="polite"><?php echo count($menu_items); ?> напрямів</span><span>ВІД ФУНДАМЕНТУ ДО ПОКРІВЛІ</span></div>
    <div class="sp-mega-gallery" data-mega-gallery>
    <?php $i=0;foreach($menu_items as $slug=>$term): $url=$menu_url($term);if(!$url)continue;$i++;$children=$by_parent[(int)$term->term_id]??[];$direction=$sdc_directions[$slug]??['label'=>'Каталог матеріалів','image'=>''];$image=$direction['image'];$search_names=[];foreach($children as $child){$search_names[]=$child->name;foreach($by_parent[(int)$child->term_id]??[] as $grandchild)$search_names[]=$grandchild->name;}?>
     <article class="sp-mega-card" data-mega-card data-card-slug="<?php echo esc_attr($slug); ?>" data-search="<?php echo esc_attr($term->name.' '.$direction['label'].' '.implode(' ',$search_names)); ?>">
      <a class="sp-mega-card-link" href="<?php echo esc_url($url); ?>" data-mega-target="<?php echo esc_attr($slug); ?>">
       <?php if($image!==''): ?><img src="<?php echo esc_url($assets.$image); ?>" alt="" loading="lazy" decoding="async"><?php else: ?><span class="sp-mega-material-placeholder" aria-hidden="true"><i></i><i></i><i></i></span><?php endif; ?>
       <span class="sp-mega-num"><?php echo esc_html(str_pad((string)$i,2,'0',STR_PAD_LEFT)); ?></span>
       <span class="sp-mega-card-copy"><span class="sp-mega-card-label"><?php echo esc_html($direction['label']); ?></span><strong><?php echo esc_html($term->name); ?></strong></span><span class="sp-mega-arrow"><?php $icon('arrow'); ?></span>
      </a>
      <?php if($children): ?><button type="button" class="sp-mega-card-footer" data-mega-detail="<?php echo esc_attr($slug); ?>" aria-expanded="false" aria-controls="sp-detail-<?php echo (int)$term->term_id; ?>"><span>Підкатегорії</span><span><?php echo count($children); ?> <b>+</b></span></button><?php else: ?><a class="sp-mega-card-footer" href="<?php echo esc_url($url); ?>"><span>Переглянути</span><span>↗</span></a><?php endif; ?>
     </article>
    <?php endforeach; ?>
    </div>
    <p class="sp-mega-empty" data-mega-empty hidden>Категорії не знайдено. Спробуйте інший запит.</p>
    <div class="sp-mega-details" data-mega-details>
    <?php foreach($menu_items as $slug=>$term):$url=$menu_url($term);if(!$url)continue;$children=$by_parent[(int)$term->term_id]??[];if(!$children)continue;?>
     <section class="sp-mega-detail-panel" id="sp-detail-<?php echo (int)$term->term_id; ?>" data-mega-panel="<?php echo esc_attr($slug); ?>">
      <div class="sp-mega-detail-head"><div><small>ПІДКАТЕГОРІЇ</small><h3><?php echo esc_html($term->name); ?></h3></div><a href="<?php echo esc_url($url); ?>">Уся категорія ↗</a><button type="button" data-mega-back>×</button></div>
      <div class="sp-mega-child-grid"><?php foreach($children as $child):$child_url=$menu_url($child);if(!$child_url)continue;?><div><a href="<?php echo esc_url($child_url); ?>"><?php echo esc_html($child->name); ?> ↗</a><?php foreach($by_parent[(int)$child->term_id]??[] as $grandchild):$grand_url=$menu_url($grandchild);if(!$grand_url)continue;?><a class="sp-mega-grandchild" href="<?php echo esc_url($grand_url); ?>"><?php echo esc_html($grandchild->name); ?></a><?php endforeach;?></div><?php endforeach;?></div>
     </section>
    <?php endforeach;?>
    </div>
   </div>
  </div>
 </div></nav>
</details>
