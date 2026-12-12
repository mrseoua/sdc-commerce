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
 <summary class="sp-btn sp-catalog-trigger" id="sp-catalog-trigger"><span class="sp-menu-symbol"><?php $icon('menu'); ?></span><span>Каталог товарів</span><svg class="sp-mega-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
 <nav class="sp-mega sp-mega-v2" id="sp-mega" aria-label="Каталог товарів" data-menu-version="2">
 <div class="sp-mega-shell">
  <div class="sp-mega-top">
   <div class="sp-mega-intro"><span class="sp-mega-kicker"><i></i> SDC / MATERIALS</span><h2>З чого <em>будуємо?</em></h2><p>Оберіть напрям будівництва</p></div>
   <div class="sp-mega-controls"><label class="sp-mega-search"><?php $icon('search'); ?><input type="search" data-mega-search placeholder="Знайти категорію" aria-label="Знайти категорію"></label><a class="sp-mega-all" href="<?php echo esc_url($shop); ?>">Усі товари <?php $icon('arrow'); ?></a><button type="button" class="sp-mega-close" aria-label="Закрити каталог" data-mega-close>×</button></div>
  </div>
  <div class="sp-mega-gallery" data-mega-gallery>
  <?php $menu_index=0; foreach($menu_items as $slug=>$term): $url=$menu_url($term);if(!$url)continue; $children=$by_parent[(int)$term->term_id]??[];$label=$menu_labels[$slug]??['Каталог матеріалів',''];$menu_index++;?>
   <article class="sp-mega-card" data-mega-card data-search="<?php echo esc_attr($term->name.' '.$label[0].' '.implode(' ',array_map(static fn($t)=>$t->name,$children))); ?>">
    <a class="sp-mega-card-link" href="<?php echo esc_url($url); ?>" data-mega-target="<?php echo esc_attr($slug); ?>">
     <?php if(isset($cats[$slug])): ?><img src="<?php echo esc_url($assets.$slug.'.webp'); ?>" alt="" loading="lazy" decoding="async" width="1000" height="750"><?php else: ?><span class="sp-mega-placeholder"><?php $icon('cube'); ?></span><?php endif; ?>
     <span class="sp-mega-num"><?php echo esc_html(str_pad((string)$menu_index,2,'0',STR_PAD_LEFT)); ?></span>
     <span class="sp-mega-card-copy"><span class="sp-mega-card-label"><?php echo esc_html($label[0]); ?></span><strong><?php echo esc_html($term->name); ?></strong></span>
     <span class="sp-mega-arrow"><?php $icon('arrow'); ?></span>
    </a>
    <?php if($children): ?><details class="sp-mega-sub"><summary>Підкатегорії <span>+</span></summary><ul><?php foreach($children as $child): $child_url=$menu_url($child);if(!$child_url)continue; ?><li><a href="<?php echo esc_url($child_url); ?>"><?php echo esc_html($child->name); ?></a><?php if(!empty($by_parent[(int)$child->term_id])): ?><ul><?php foreach($by_parent[(int)$child->term_id] as $grandchild): $grand_url=$menu_url($grandchild);if(!$grand_url)continue; ?><li><a href="<?php echo esc_url($grand_url); ?>"><?php echo esc_html($grandchild->name); ?></a></li><?php endforeach; ?></ul><?php endif; ?></li><?php endforeach; ?></ul></details><?php endif; ?>
   </article>
  <?php endforeach; ?>
  </div>
  <p class="sp-mega-empty" data-mega-empty hidden>Категорії не знайдено. Спробуйте інший запит.</p>
  <div class="sp-mega-bottom"><a href="<?php echo esc_url($home_section('sp-calculator')); ?>"><span class="sp-mega-service-icon"><?php $icon('cube'); ?></span><span><strong>Розрахувати матеріали</strong><small>Будівельні калькулятори</small></span><?php $icon('arrow'); ?></a><a href="<?php echo esc_url($home_section('sp-delivery')); ?>"><span class="sp-mega-service-icon"><?php $icon('truck'); ?></span><span><strong>Доставка та консультація</strong><small>Кривий Ріг · Дніпро</small></span><?php $icon('arrow'); ?></a></div>
 </div>
 </nav>
</details>
