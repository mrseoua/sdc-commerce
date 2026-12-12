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
foreach($cats as $slug=>$name){
 if(isset($by_slug[$slug])) $menu_items[$slug]=$by_slug[$slug];
}
foreach($by_parent[0]??[] as $term) if(!isset($menu_items[$term->slug])) $menu_items[$term->slug]=$term;
$menu_labels=[
 'gazobeton'=>['Стінові матеріали','Матеріали для зведення зовнішніх та внутрішніх стін.'],
 'cegla'=>['Кладка та фасад','Цегла для будівництва й оздоблення.'],
 'trotuarna-plytka'=>['Благоустрій','Покриття для дворів, доріжок і відкритих просторів.'],
 'pokrivlia'=>['Покрівельні матеріали','Матеріали для облаштування даху.'],
 'cement'=>['Основи будівництва','В’яжучі матеріали для будівельних робіт.'],
 'budivelni-sumishi'=>['Ремонт та оздоблення','Суміші для будівельних і ремонтних робіт.'],
 'uteplennia'=>['Теплоізоляція','Матеріали для утеплення фасадів.'],
 'armatura'=>['Конструкційні матеріали','Матеріали для армування конструкцій.'],
];
$menu_url=static function($term){$url=get_term_link($term);return is_wp_error($url)?'':$url;};
?>
<details class="sp-catalog" id="sp-catalog">
 <summary class="sp-btn sp-catalog-trigger" id="sp-catalog-trigger">
  <span class="sp-menu-symbol"><?php $icon('menu'); ?></span><span>Каталог товарів</span><svg class="sp-mega-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
 </summary>
 <nav class="sp-mega" id="sp-mega" aria-label="Каталог товарів">
  <div class="sp-mega-top"><span class="sp-mega-kicker"><i></i> SDC / КАТАЛОГ МАТЕРІАЛІВ</span><a href="<?php echo esc_url($shop); ?>" class="sp-mega-all">Усі товари <?php $icon('arrow'); ?></a><button type="button" class="sp-mega-close" aria-label="Закрити каталог" data-mega-close>×</button></div>
  <div class="sp-mega-layout">
   <div class="sp-mega-side">
    <span class="sp-mega-label">Категорії</span>
    <?php foreach($menu_items as $slug=>$term): $url=$menu_url($term); if(!$url)continue; ?>
     <a class="sp-mega-tab" data-mega-target="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url($url); ?>">
      <?php if(isset($cats[$slug])): ?><img width="48" height="42" loading="lazy" decoding="async" src="<?php echo esc_url($assets.$slug.'.webp'); ?>" alt=""><?php else: ?><span class="sp-mega-mini"><?php $icon('cube'); ?></span><?php endif; ?>
      <span><?php echo esc_html($term->name); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
     </a>
    <?php endforeach; ?>
    <?php if(!$menu_items): ?><a class="sp-mega-all" href="<?php echo esc_url($shop); ?>">Перейти до каталогу <?php $icon('arrow'); ?></a><?php endif; ?>
   </div>
   <div class="sp-mega-content">
    <button class="sp-mega-back" type="button" data-mega-back>← Усі категорії</button>
    <?php foreach($menu_items as $slug=>$term): $url=$menu_url($term);if(!$url)continue; $children=$by_parent[(int)$term->term_id]??[];$label=$menu_labels[$slug]??['Каталог матеріалів','Перегляньте товари цієї категорії.']; ?>
    <section class="sp-mega-panel" data-mega-panel="<?php echo esc_attr($slug); ?>" aria-labelledby="sp-mega-title-<?php echo (int)$term->term_id; ?>">
     <div class="sp-mega-detail">
      <span class="sp-mega-label"><?php echo esc_html($label[0]); ?></span>
      <h2 id="sp-mega-title-<?php echo (int)$term->term_id; ?>"><?php echo esc_html($term->name); ?></h2>
      <p><?php echo esc_html($label[1]); ?></p>
      <?php if($children): ?><div class="sp-mega-children"><?php foreach($children as $child): $child_url=$menu_url($child);if(!$child_url)continue; ?><div class="sp-mega-child"><a href="<?php echo esc_url($child_url); ?>"><?php echo esc_html($child->name); ?> <?php $icon('arrow'); ?></a><?php if(!empty($by_parent[(int)$child->term_id])): ?><ul><?php foreach($by_parent[(int)$child->term_id] as $grandchild): $grand_url=$menu_url($grandchild);if(!$grand_url)continue; ?><li><a href="<?php echo esc_url($grand_url); ?>"><?php echo esc_html($grandchild->name); ?></a></li><?php endforeach; ?></ul><?php endif; ?></div><?php endforeach; ?></div><?php endif; ?>
      <a class="sp-btn sp-mega-category-link" href="<?php echo esc_url($url); ?>">Переглянути категорію <?php $icon('arrow'); ?></a>
     </div>
     <?php if(isset($cats[$slug])): ?><a class="sp-mega-art" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true"><img loading="lazy" decoding="async" alt="" src="<?php echo esc_url($assets.$slug.'.webp'); ?>"><span>SDC / MATERIALS</span></a><?php endif; ?>
    </section>
    <?php endforeach; ?>
   </div>
  </div>
  <div class="sp-mega-bottom"><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><?php $icon('cube'); ?> Будівельні калькулятори <?php $icon('arrow'); ?></a><a href="<?php echo esc_url($home_section('sp-delivery')); ?>"><?php $icon('truck'); ?> Доставка та консультація <?php $icon('arrow'); ?></a></div>
 </nav>
</details>
