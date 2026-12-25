<?php
defined('ABSPATH') || exit;
get_header();
while(have_posts()):the_post();
$id=get_the_ID();$d=sdc_rseo_data($id);$region=sdc_regions()[$d['region']]??[];$term=(int)($d['term']??0);
$root=sdc_rseo_url($d['region']);$layout=sdc_rseo_layout($d['region']);$single=$layout['mode']==='single';$products=sdc_rseo_storefront_products($d['region'],$term);$categories=sdc_rseo_local_categories($d['region'],$term?$id:0);
$search=sdc_rseo_search_phrase();
if($search!=='')$products=sdc_rseo_products($d['region'],$single?(int)$layout['focus']:$term,60,$search);
$hero=get_the_post_thumbnail_url($id,'full');
$active_term=$term?get_term($term,'product_cat'):null;
$gas_v74=$d['region']==='kr'&&!$single&&$active_term&&!is_wp_error($active_term)&&in_array($active_term->slug,['gazobeton','stinovyi-hazobeton','perehorodkovyi-hazobeton','hazobetonovi-u-bloky','hazobetonovi-peremychky'],true);
if($gas_v74){
    $products=sdc_rseo_products('kr',$term,120,$search);
    if($active_term->slug==='gazobeton'){
        $exclude=[];
        foreach(['betonni-bloky','keramichni-bloky','shlakobloky'] as $slug){
            $t=get_term_by('slug',$slug,'product_cat');
            if($t&&!is_wp_error($t)){$exclude[]=(int)$t->term_id;$children=get_term_children((int)$t->term_id,'product_cat');if(!is_wp_error($children))$exclude=array_merge($exclude,array_map('intval',$children));}
        }
        $products=array_values(array_filter($products,static fn($p)=>!array_intersect($exclude,array_map('intval',$p->get_category_ids()))));
    }
    $products=array_values(array_filter($products,static fn($p)=>$p->is_visible()));
    require_once get_template_directory().'/inc/gas-listing-v74-data.php';
    $gas_listing=sdc_gas_listing_data_v74($products,$active_term->slug,$search);
    $asset='/assets/gas-listing-v74.js';
    wp_enqueue_script('sdc-gas-listing-v74',get_template_directory_uri().$asset,[],substr(hash_file('sha256',get_template_directory().$asset),0,16),true);
}
if(!$term&&!$single){require get_template_directory().'/partials/kryvyi-rih-home.php';continue;}
$gas_root_v78=$gas_v74&&$active_term->slug==='gazobeton';
if($gas_root_v78){require get_template_directory().'/partials/gas-root-v78.php';continue;}
?>
<main id="content" class="sp-wrap sdc-rseo-page<?php echo $single?' sdc-rseo-single':''; ?><?php echo $gas_v74?' sdc-gas-listing-v74':''; ?>" data-region-mode="<?php echo esc_attr($layout['mode']); ?>">
<nav class="sdc-rseo-crumb" aria-label="Хлібні крихти"><a href="<?php echo esc_url(home_url('/')); ?>">Головна</a> / <?php if($term&&$root): ?><a href="<?php echo esc_url($root); ?>"><?php echo esc_html($region['label']??'Регіон'); ?></a> / <?php endif; ?><?php if($gas_v74&&$active_term->slug!=='gazobeton'): $gas_root=get_term_by('slug','gazobeton','product_cat');$gas_url=$gas_root&&!is_wp_error($gas_root)?sdc_rseo_url('kr',(int)$gas_root->term_id):'';if($gas_url): ?><a href="<?php echo esc_url($gas_url); ?>">Газобетон</a> / <?php endif;endif; ?><span><?php echo esc_html($gas_v74?sdc_rseo_catalog_label($id):get_the_title()); ?></span></nav>
<?php if($gas_v74): require get_template_directory().'/partials/gas-listing-v74-hero.php'; else: ?>
<section class="sdc-rseo-hero"<?php if($hero): ?> style="--sdc-region-hero:url(<?php echo esc_attr(wp_json_encode($hero)); ?>)"<?php endif; ?>><div><span class="sdc-rseo-kicker">SDC · <?php echo esc_html($region['label']??'Регіон'); ?></span><h1><?php the_title(); ?></h1><p><?php echo esc_html($d['description']?:'Уточнюйте доступний асортимент та умови замовлення у менеджера SDC.'); ?></p>
<?php if(!empty($region['phone'])): ?><a class="sdc-rseo-cta" href="<?php echo esc_url('tel:'.$region['phone']); ?>">Зателефонувати · <?php echo esc_html($region['phone_label']??$region['phone']); ?></a><?php endif; ?>
</div><aside id="sdc-local-delivery"><h2>Доставка та консультація</h2><p><?php echo esc_html($d['delivery']?:'Умови доставки та самовивозу необхідно погодити з менеджером.'); ?></p></aside></section>
<?php endif; ?>
<?php if(!sdc_rseo_ready($id)&&!($gas_v74&&!empty($gas_listing['legacy']))): ?><p class="sdc-rseo-note">Регіональна сторінка готується. Асортимент та місцеві умови ще потребують підтвердження.</p><?php endif; ?>
<?php if(!$single&&$categories):
$category_groups=[['id'=>'sdc-local-categories','title'=>$term?'Підкатегорії':'Каталог','pages'=>$categories]];
$active_term=$term?get_term($term,'product_cat'):null;
if($d['region']==='kr'&&$active_term&&!is_wp_error($active_term)&&$active_term->slug==='gazobeton'){
    $gas=[];$other=[];
    foreach($categories as $p){$ct=get_term((int)(sdc_rseo_data($p->ID)['term']??0),'product_cat');
        if($ct&&!is_wp_error($ct)&&in_array($ct->slug,['betonni-bloky','keramichni-bloky','shlakobloky'],true))$other[]=$p;else $gas[]=$p;}
    $category_groups[0]['pages']=$gas;
    if($other)$category_groups[]=['id'=>'sdc-local-other-blocks','title'=>'Інші будівельні блоки','pages'=>$other];
}
foreach($category_groups as $group):if(!$group['pages'])continue; ?>
<section id="<?php echo esc_attr($group['id']); ?>"><h2><?php echo esc_html($group['title']); ?></h2><div class="sdc-rseo-grid">
<?php $credit_terms=[];$used_photos=[];foreach($group['pages'] as $p): $ct=get_term((int)(sdc_rseo_data($p->ID)['term']??0),'product_cat');$photo=$d['region']==='kr'&&$ct&&!is_wp_error($ct)&&function_exists('sdc_kr_category_photo')?sdc_kr_category_photo($ct,$used_photos):'';if($photo)$credit_terms[]=$ct; ?><a class="sdc-rseo-card" href="<?php echo esc_url(get_permalink($p)); ?>"><?php if($photo): ?><img src="<?php echo esc_url($photo); ?>" width="336" height="280" alt="" loading="lazy" decoding="async"><?php endif; ?><strong><?php echo esc_html(sdc_rseo_catalog_label($p->ID)); ?></strong><span><?php echo sdc_rseo_ready($p->ID)?'Переглянути пропозиції →':'Уточнити умови →'; ?></span></a><?php endforeach; ?>
</div><?php if($d['region']==='kr'&&function_exists('sdc_kr_packshot_credits'))sdc_kr_packshot_credits($credit_terms); ?></section>
<?php endforeach;endif; ?>
<?php if($gas_v74): require get_template_directory().'/partials/gas-listing-v74-products.php'; else: ?>
<section id="sdc-local-offers"><h2><?php echo esc_html($search!==''?'Результати пошуку: '.$search:($single?'Товари напряму':'Регіональні пропозиції')); ?></h2><?php if($products): ?><div class="sdc-rseo-grid">
<?php foreach($products as $p): ?><a class="sdc-rseo-card" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo wp_kses_post($p->get_image('woocommerce_thumbnail')); ?><strong><?php echo esc_html($p->get_name()); ?></strong><span>Ціну та наявність уточнюйте →</span></a><?php endforeach; ?>
</div><?php else: ?><p><?php echo $search!==''?'За вашим запитом товарів не знайдено.':'Підтверджені регіональні пропозиції ще не додані.'; ?></p><?php endif; ?></section>
<?php endif; ?>
<?php if($term&&!$single): $url=get_term_link($term,'product_cat');if(!is_wp_error($url)): ?><p><a href="<?php echo esc_url($url); ?>">Переглянути загальноукраїнський каталог категорії →</a></p><?php endif; endif; ?>
<div class="sdc-rseo-content" id="sdc-local-about"><?php the_content(); ?></div>
<nav class="sdc-rseo-crumb" aria-label="Інші регіони"><a href="<?php echo esc_url(home_url('/')); ?>">Вся Україна</a><?php foreach(sdc_regions() as $key=>$r):if($key===$d['region'])continue;$url=sdc_rseo_url($key,$term)?:sdc_rseo_url($key);if($url): ?> · <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($r['label']); ?></a><?php endif;endforeach; ?></nav>
</main>
<?php endwhile;get_footer(); ?>
