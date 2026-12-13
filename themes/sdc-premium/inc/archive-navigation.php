<?php
defined('ABSPATH') || exit;
/** Only the current branch's siblings, not a second copy of the whole menu. */
function sdc_render_sibling_categories($term,array $children):void {
 if(!$term instanceof WP_Term||!(int)$term->parent)return;
 $parent=get_term((int)$term->parent,'product_cat');
 if(!$parent instanceof WP_Term)return;
 $siblings=$children[(int)$term->parent]??[];
 if(count($siblings)<2)return;
 $url=get_term_link($parent);if(is_wp_error($url))return;
 ?>
 <details class="sdc-local-nav" data-local-category-nav open>
  <summary><?php esc_html_e('Категорії розділу','sdc-premium'); ?><span aria-hidden="true">⌄</span></summary>
  <nav aria-label="<?php esc_attr_e('Категорії розділу','sdc-premium'); ?>">
   <a class="sdc-local-parent" href="<?php echo esc_url($url); ?>">‹ <?php echo esc_html($parent->name); ?></a>
   <?php foreach($siblings as $sibling):$link=get_term_link($sibling);if(is_wp_error($link))continue;$current=(int)$sibling->term_id===(int)$term->term_id; ?>
    <a data-local-category="<?php echo esc_attr($sibling->slug); ?>" href="<?php echo esc_url($link); ?>"<?php if($current)echo ' aria-current="page"'; ?>><?php echo esc_html($sibling->name); ?></a>
   <?php endforeach; ?>
  </nav>
 </details>
 <?php
}
