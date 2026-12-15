<?php
defined('ABSPATH') || exit;
/**
 * Suggestions from published, catalog-visible products only. One bounded, cached
 * product query for the whole menu, not a product query for each category.
 * pa_brand is also used by the archive's native WooCommerce layered navigation.
 */
function sdc_menu_brand_map(array $roots,array $by_parent): array {
    if(!$roots||!taxonomy_exists('pa_brand')||!class_exists('WP_Query')||!function_exists('wc_get_product_visibility_term_ids'))return [];
    $root_for=[];$visited=[];
    $walk=static function($term,$slug,$depth=0)use(&$walk,&$root_for,&$visited,$by_parent){
        $id=(int)$term->term_id;if($depth>8||isset($visited[$id]))return;
        $visited[$id]=true;$root_for[$id]=$slug;
        foreach($by_parent[$id]??[] as $child)$walk($child,$slug,$depth+1);
    };
    foreach($roots as $slug=>$term)$walk($term,$slug);
    $key='sdc_mm_brand_v1_'.md5(get_locale().wp_json_encode($root_for).get_option('woocommerce_hide_out_of_stock_items'));
    $cached=get_transient($key);if(is_array($cached))return $cached;
    $visibility=wc_get_product_visibility_term_ids();
    $exclude=array_filter([(int)($visibility['exclude-from-catalog']??0)]);
    if(get_option('woocommerce_hide_out_of_stock_items')==='yes'&&!empty($visibility['outofstock']))$exclude[]=(int)$visibility['outofstock'];
    $tax=[['taxonomy'=>'product_cat','field'=>'term_id','terms'=>array_map(static fn($t)=>(int)$t->term_id,array_values($roots)),'include_children'=>true],['taxonomy'=>'pa_brand','operator'=>'EXISTS']];
    if($exclude)$tax[]=['taxonomy'=>'product_visibility','field'=>'term_id','terms'=>$exclude,'operator'=>'NOT IN'];
    $q=new WP_Query(['post_type'=>'product','post_status'=>'publish','has_password'=>false,'fields'=>'ids','posts_per_page'=>800,'orderby'=>'ID','order'=>'DESC','no_found_rows'=>true,'ignore_sticky_posts'=>true,'update_post_meta_cache'=>false,'update_post_term_cache'=>false,'tax_query'=>$tax]);
    $result=[];
    if($q->posts){
        $terms=wp_get_object_terms($q->posts,['product_cat','pa_brand'],['fields'=>'all_with_object_id']);
        if(is_wp_error($terms))return [];
        $cats=[];$brands=[];
        foreach($terms as $term){
            $id=(int)$term->object_id;
            if($term->taxonomy==='product_cat'&&isset($root_for[(int)$term->term_id]))$cats[$id][$root_for[(int)$term->term_id]]=true;
            elseif($term->taxonomy==='pa_brand')$brands[$id][(int)$term->term_id]=['id'=>(int)$term->term_id,'name'=>$term->name,'slug'=>$term->slug];
        }
        foreach($cats as $id=>$slugs)foreach($slugs as $slug=>$_)foreach($brands[$id]??[] as $brand_id=>$brand){
            if(!isset($result[$slug][$brand_id]))$result[$slug][$brand_id]=$brand+['products'=>0];
            $result[$slug][$brand_id]['products']++;
        }
        foreach($result as $slug=>$items){
            usort($items,static fn($a,$b)=>($b['products']<=>$a['products'])?:strnatcasecmp($a['name'],$b['name']));
            $result[$slug]=array_slice($items,0,6);
        }
    }
    set_transient($key,$result,300);
    return $result;
}
function sdc_render_menu_brands(array $brands,string $category_url,string $root_slug='',string $assets='',bool $regional=false): void {
    $staging_concepts=!$regional&&(defined('SDC_MENU_FIXTURE')||(function_exists('home_url')&&rtrim(home_url('/'),'/')==='https://www.sdc-dev.mrseo.com.ua'&&(string)get_option('blog_public')==='0'));
    $concept_map=['євротон'=>'evroton','тм євротон'=>'evroton','керамейя'=>'kerameya','тм керамейя'=>'kerameya','feldhaus'=>'feldhaus','feldhaus klinker'=>'feldhaus','roben'=>'roben','röben'=>'roben','кагамлик'=>'kagamlik','кахамлик'=>'kagamlik','кировоград №1'=>'kirovohrad','кіровоград №1'=>'kirovohrad'];

    // Only the staging site may expose transitional links to the old catalog.
    $legacy_map=$staging_concepts?(require __DIR__.'/menu-legacy-brands.php'):[];
    $legacy=$legacy_map[$root_slug]??[];
    if($legacy){
        $ordered=[];$used=[];
        foreach($legacy as $item){
            foreach($brands as $brand)if(in_array(mb_strtolower($brand['name'],'UTF-8'),$item['aliases'],true)){
                $ordered[]=$brand;$used[$brand['id']]=true;continue 2;
            }
            $ordered[]=$item+['legacy'=>true,'id'=>0];
        }
        $remaining=array_values(array_filter($brands,static fn($b)=>!isset($used[$b['id']])));
        if($root_slug==='cegla')usort($remaining,static function($a,$b){$rank=static fn($x)=>str_contains(mb_strtolower($x['name'],'UTF-8'),'кагамлик')?0:1;return $rank($a)<=>$rank($b);});
        foreach($remaining as $brand)$ordered[]=$brand;
        $brands=array_slice($ordered,0,6);
    }
    if(!$brands)return;
    // Reviewed original marks are local assets, available for real and transitional brands.
    $official_map=['arvit'=>'arvit','baumit'=>'baumit','belife'=>'belife','brukland'=>'brukland','євротон'=>'evroton','тм євротон'=>'evroton','evroton'=>'evroton','fakro'=>'fakro','feldhaus'=>'feldhaus','feldhaus klinker'=>'feldhaus','керамейя'=>'kerameya','тм керамейя'=>'kerameya','kerameya'=>'kerameya','king klinker'=>'king-klinker','king-klinker'=>'king-klinker','röben'=>'roben','roben'=>'roben','udk'=>'udk','юдк'=>'udk','золотий мандарин'=>'zolotyi-mandaryn','zolotyi-mandaryn'=>'zolotyi-mandaryn'];
    $official_map += ['knauf'=>'knauf','porotherm'=>'porotherm','wienerberger'=>'wienerberger','roto'=>'roto','jacobi'=>'jacobi','galeco'=>'galeco','tegola'=>'tegola','vandersanden'=>'vandersanden','gresmanc'=>'gresmanc','abc-klinkergruppe'=>'abc-klinkergruppe','abc klinkergruppe'=>'abc-klinkergruppe','jacobi walther'=>'jacobi','tegola canadese'=>'tegola'];
    $official_map += ['velux'=>'velux','iko'=>'iko','кератерм'=>'keraterm','кератерм®'=>'keraterm','keraterm'=>'keraterm','hirsch'=>'hirsch','hirsch porozell'=>'hirsch','kmew'=>'kmew'];
    $official_map += ['ruukki'=>'ruukki','nelskamp'=>'nelskamp','anserglob'=>'anserglob','ансерглоб'=>'anserglob','skamol'=>'skamol','oman'=>'oman','avenue'=>'avenue','авеню'=>'avenue','heidelbergcement'=>'heidelbergcement','heidelberg'=>'heidelbergcement','hard'=>'hard','hardplus'=>'hard','hard+'=>'hard','hobby lack'=>'hobby-lack','hobby-lack'=>'hobby-lack'];
    $official_map += ['vanmix'=>'vanmix','ванмікс'=>'vanmix','ванмикс'=>'vanmix','kirovohrad'=>'kirovohrad','кировоград №1'=>'kirovohrad','кіровоград №1'=>'kirovohrad','кзбм №1'=>'kirovohrad','кзсм №1'=>'kirovohrad'];
    // All staging-only placeholders use graphic nameplates, never claim official marks.
    $has_concept=$staging_concepts;
    ?>
    <section class="sdc-mm-brands" aria-label="<?php esc_attr_e('Виробники','sdc-premium'); ?>">
      <h3><?php esc_html_e('Виробники','sdc-premium'); ?><?php if($has_concept): ?><small class="sdc-mm-concept-note">Оригінальні логотипи та тимчасові позначення</small><?php endif; ?></h3>
      <div class="sdc-mm-brand-grid">
      <?php foreach($brands as $brand):
          $is_legacy=!empty($brand['legacy']);
          $url=$is_legacy?$brand['url']:add_query_arg(['filter_brand'=>$brand['slug'],'query_type_brand'=>'or'],$category_url);
          $logo=$is_legacy?0:(int)get_term_meta($brand['id'],'thumbnail_id',true);
          $image=$logo?wp_get_attachment_image($logo,'medium',false,['class'=>'sdc-mm-brand-logo','loading'=>'lazy','decoding'=>'async','alt'=>$brand['name']]):'';
          $official=$official_map[mb_strtolower($brand['name'],'UTF-8')]??($official_map[$brand['slug']]??'');
          if($official&&!is_file(__DIR__.'/../assets/menu/brands/official/'.$official.'.webp'))$official='';
          $concept=$staging_concepts&&!$image&&!$official?($concept_map[mb_strtolower($brand['name'],'UTF-8')]??''):'';
          $nameplate=$staging_concepts&&!$image&&!$official&&!$concept;
          $legacy_label=($brand['link_type']??'brand')==='category'?'Старий розділ ↗':(($brand['link_type']??'brand')==='product'?'Старий товар ↗':(($brand['source_status']??'listed')==='observed'?'Діючий каталог ↗':'Старий каталог ↗'));
          $color=['#b74721','#1f5479','#256349','#895321','#8b3940','#4e516f'][abs(crc32($brand['slug']))%6];
      ?>
        <<?php echo $regional?'span':'a'; ?> class="sdc-mm-brand-link<?php echo ($image||$official||$concept||$nameplate)?' has-logo':' is-text-brand'; ?>" data-mm-brand="<?php echo esc_attr($brand['slug']); ?>"<?php if($is_legacy)echo ' data-mm-legacy-brand'; ?><?php if(!$regional): ?> href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($brand['name'].($is_legacy?' — на діючому сайті SDC':'')); ?>"<?php endif; ?>><?php if($official): ?><img class="sdc-mm-brand-logo" data-mm-brand-official src="<?php echo esc_url($assets.'assets/menu/brands/official/'.$official.'.webp'); ?>" alt="<?php echo esc_attr($brand['name']); ?>" loading="lazy" decoding="async"><?php elseif($image):echo $image;elseif($concept): ?><img class="sdc-mm-brand-logo sdc-mm-brand-concept" data-mm-brand-concept src="<?php echo esc_url($assets.'assets/menu/brands/'.$concept.'.webp'); ?>" alt="<?php echo esc_attr($brand['name'].' — ескіз'); ?>" loading="lazy" decoding="async"><?php elseif($nameplate): ?><span class="sdc-mm-brand-nameplate" data-mm-nameplate style="--sdc-brand-accent:<?php echo esc_attr($color); ?>"><svg viewBox="0 0 36 23" width="36" height="23" aria-hidden="true" focusable="false"><path d="M3 19 13 5h8L11 19ZM17 19 27 5h6L23 19Z" fill="currentColor"/></svg><span><?php echo esc_html($brand['name']); ?></span></span><?php else: ?><span class="sdc-mm-brand-name"><?php echo esc_html($brand['name']); ?></span><?php endif; ?><?php if($is_legacy): ?><small class="sdc-mm-brand-legacy"><?php echo esc_html($legacy_label); ?></small><?php endif; ?></<?php echo $regional?'span':'a'; ?>>
      <?php endforeach; ?>
      </div>
    </section>
    <?php
}
