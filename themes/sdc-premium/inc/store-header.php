<?php $sdc_rseo_header_region=function_exists('sdc_rseo_current')?(sdc_rseo_current()['region']??''):''; $sdc_rseo_header_contact=$sdc_rseo_header_region&&function_exists('sdc_regions')?(sdc_regions()[$sdc_rseo_header_region]??[]):[]; $sdc_local_layout=$sdc_rseo_header_region?sdc_rseo_layout($sdc_rseo_header_region):[];
$sdc_local_root=!empty($sdc_local_layout['root'])?get_permalink($sdc_local_layout['root']):'';
$sdc_local_single=($sdc_local_layout['mode']??'')==='single';
$sdc_local_term=$sdc_local_single&&!empty($sdc_local_layout['focus'])?get_term($sdc_local_layout['focus'],'product_cat'):null;
$sdc_local_label=$sdc_local_term&&!is_wp_error($sdc_local_term)?$sdc_local_term->name:'Товари регіону';
$sdc_local_base=$sdc_local_root?:home_url('/');
$sdc_local_mega=$sdc_rseo_header_region&&!$sdc_local_single&&sdc_rseo_local_categories($sdc_rseo_header_region);
$sdc_has_menu=!$sdc_rseo_header_region||$sdc_local_mega;
$sdc_delivery=$sdc_rseo_header_region?$sdc_local_base.'#sdc-local-delivery':$home_section('sp-delivery');
$sdc_payment=$sdc_rseo_header_region?$sdc_delivery:$home_section('sp-payment');
$sdc_about=$sdc_rseo_header_region?$sdc_local_base.'#sdc-local-about':$home_section('sp-about');
$sdc_catalog=$sdc_rseo_header_region?$sdc_local_base.($sdc_local_mega?'#sdc-local-categories':'#sdc-local-offers'):$shop;
$sdc_phone=$sdc_rseo_header_contact['phone']??'+380675644002';
$sdc_phone_label=$sdc_rseo_header_contact['phone_label']??'067 564 40 02';
$sdc_regional_search=$sdc_rseo_header_region&&function_exists('sdc_rseo_search_phrase')?sdc_rseo_search_phrase():'';
$sdc_optional_links=[];
foreach(['aktsii'=>'Акції','blog'=>'Блог','opt'=>'Опт'] as $slug=>$label){$p=get_page_by_path($slug);if($p&&$p->post_status==='publish')$sdc_optional_links[]=[$label,get_permalink($p)];}
?>
<header class="sp-site-header sdc-header-v47 sdc-header-v62<?php echo $sdc_rseo_header_region?' sdc-rseo-header-local':''; ?>" data-sdc-header-v62>
<div class="sp-top"><div class="sp-wrap sdc-v62-utility">
 <div class="sdc-v62-utility-left"><a href="<?php echo esc_url($sdc_delivery); ?>"><?php $icon('truck'); ?>Доставка <?php echo $sdc_rseo_header_region?'по місту':'по Україні'; ?></a><a href="<?php echo esc_url($sdc_payment); ?>"><?php $icon('payment'); ?>Оплата після погодження</a><span><?php $icon('clock'); ?><?php echo $sdc_rseo_header_region?'Уточнюйте графік':'Пн–Пт 09:00–18:00 · Сб 09:00–14:00'; ?></span></div>
 <div class="sdc-v62-utility-right"><a href="<?php echo esc_url($sdc_about); ?>"><?php $icon('cube'); ?>Про SDC</a><a href="<?php echo esc_url($sdc_delivery); ?>"><?php $icon('help'); ?>Допомога</a><a href="<?php echo esc_url($sdc_delivery); ?>"><?php $icon('phone'); ?>Контакти</a></div>
</div></div>
<div class="sp-header"><div class="sp-wrap sp-mainbar sdc-v62-mainbar">
 <div class="sdc-v62-brand"><a class="sp-logo" href="<?php echo esc_url($sdc_rseo_header_region?$sdc_local_base:home_url('/')); ?>" aria-label="SDC"><img class="sdc-brand-logo-v47" src="<?php echo esc_url($assets.'assets/sdc-logo-v47.svg'); ?>" width="202" height="70" alt="SDC"></a><span class="sdc-v62-tagline">Будівельні<br>матеріали</span></div>
 <div class="sp-city"><?php $icon('pin'); ?><div class="sdc-v62-city-content"><small>Регіон доставки</small><select id="sp-city" aria-label="Регіон доставки" data-rseo-region="<?php echo esc_attr($sdc_rseo_header_region); ?>"><?php sdc_region_options(); ?></select></div></div>
 <nav class="sdc-v62-nav" aria-label="Головна навігація"><a href="<?php echo esc_url($sdc_about); ?>">Про SDC</a><?php foreach($sdc_optional_links as [$label,$link]): ?><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?><a href="<?php echo esc_url($sdc_delivery); ?>">Доставка</a><a href="<?php echo esc_url($sdc_payment); ?>">Оплата</a><?php if(!$sdc_rseo_header_region): ?><a href="<?php echo esc_url($home_section('sp-calculator')); ?>">Калькулятори</a><?php endif; ?></nav>
 <div class="sdc-v62-phone"><a id="sp-phone" href="<?php echo esc_url('tel:'.$sdc_phone); ?>"><?php $icon('phone'); ?><span id="sp-phone-text"><?php echo esc_html($sdc_phone_label); ?></span></a><small>Консультація менеджера</small></div>
</div>
<div class="sp-wrap sdc-v62-catalogbar">
 <a class="sp-btn sp-catalog-trigger<?php echo $sdc_has_menu?'':' sdc-rseo-local-catalog'; ?>"<?php if($sdc_has_menu): ?> id="sp-catalog-trigger" aria-controls="sp-mega"<?php endif; ?> href="<?php echo esc_url($sdc_catalog); ?>"><span class="sp-menu-symbol"><?php $icon('menu'); ?></span><span>Каталог</span><?php if($sdc_has_menu): ?><svg class="sp-mega-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg><?php endif; ?></a>
 <form class="sp-search" role="search" action="<?php echo esc_url($sdc_rseo_header_region?$sdc_local_base:home_url('/')); ?><?php echo $sdc_rseo_header_region?'#sdc-local-offers':''; ?>" method="get"><input type="search" name="<?php echo $sdc_rseo_header_region?'sdc_q':'s'; ?>" value="<?php echo esc_attr($sdc_rseo_header_region?$sdc_regional_search:get_search_query(false)); ?>" aria-label="Пошук товарів" placeholder="<?php echo $sdc_rseo_header_region?'Пошук товарів…':'Пошук товарів, категорій, брендів…'; ?>"><?php if(!$sdc_rseo_header_region): ?><input type="hidden" name="post_type" value="product"><?php endif; ?><button type="submit" aria-label="Пошук"><?php $icon('search'); ?></button></form>
 <div class="sp-actions sdc-v62-actions"><a href="<?php echo esc_url($account); ?>" aria-label="Особистий кабінет"><?php $icon('user'); ?><span>Увійти<br>в кабінет</span></a><button type="button" data-sdc-favorites-open aria-label="Обране"><?php $icon('heart'); ?><span>Обране</span><i data-sdc-favorites-count hidden></i></button><a href="<?php echo esc_url($cart); ?>" aria-label="Кошик"><?php $icon('cart'); ?><span>Кошик</span><span class="sp-count"><?php echo function_exists('WC')&&WC()->cart?esc_html((string)WC()->cart->get_cart_contents_count()):'0'; ?></span></a></div>
</div></div>
<dialog class="sdc-v62-favorites" data-sdc-favorites-dialog><div><h2>Обране</h2><button type="button" data-sdc-favorites-close aria-label="Закрити">×</button></div><p data-sdc-favorites-empty>Зберігайте товари, які вам сподобалися.</p><ul data-sdc-favorites-list></ul></dialog>
<?php if($sdc_has_menu)require get_template_directory().'/inc/mega-menu.php'; ?>
</header>