<?php
defined('ABSPATH') || exit;
function sdc_catalog_tree_data(array $directions): array {
    $terms=taxonomy_exists('product_cat')?get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]):[];
    if(is_wp_error($terms))$terms=[];
    $children=[];$roots=[];$by_slug=[];$default=(int)get_option('default_product_cat');
    foreach($terms as $t){
        if((int)$t->term_id===$default||str_starts_with($t->slug,'sdc-test-'))continue;
        $children[(int)$t->parent][]=$t;$by_slug[$t->slug]=$t;
    }
    foreach($directions as $slug=>$d)if(isset($by_slug[$slug])&&(int)$by_slug[$slug]->parent===0)$roots[$slug]=$by_slug[$slug];
    foreach($children[0]??[] as $t)if(!isset($roots[$t->slug]))$roots[$t->slug]=$t;
    return [$roots,$children];
}
function sdc_render_catalog_tree(array $roots,array $children,string $prefix='menu'): void {
    $current=is_tax('product_cat')?(int)get_queried_object_id():0;
    $ancestors=$current?array_map('intval',get_ancestors($current,'product_cat','taxonomy')):[];
    $render=static function($terms,$depth=0)use(&$render,$children,$prefix,$current,$ancestors){
        if($depth>8)return;
        echo '<ul class="sdc-tree-list sdc-tree-level-'.(int)$depth.'">';
        foreach($terms as $term){
            $id=(int)$term->term_id;$url=get_term_link($term);
            if(is_wp_error($url))continue;
            $kids=$children[$id]??[];$expanded=in_array($id,$ancestors,true)||$current===$id;
            echo '<li class="sdc-tree-node'.($kids?' has-children':'').($expanded?' is-branch':'').'">';
            echo '<a class="sdc-tree-link'.($current===$id?' is-current':'').'" href="'.esc_url($url).'" data-tree-slug="'.esc_attr($term->slug).'"'.($depth===0&&$prefix==='menu'?' data-mega-side="'.esc_attr($term->slug).'"':'').($current===$id?' aria-current="page"':'').'>'.esc_html($term->name).'</a>';
            if($kids){
                echo '<details class="sdc-tree-branch" data-tree-branch="'.esc_attr($term->slug).'"'.($expanded&&$prefix!=='menu'?' open':'').'><summary aria-label="'.esc_attr(sprintf(__('Підкатегорії: %s','sdc-premium'),$term->name)).'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></summary>';
                $render($kids,$depth+1);
                echo '</details>';
            }
            echo '</li>';
        }
        echo '</ul>';
    };
    echo '<nav class="sdc-catalog-tree" aria-label="'.esc_attr__('Категорії та підкатегорії','sdc-premium').'">';
    $render($roots);
    echo '</nav>';
}
