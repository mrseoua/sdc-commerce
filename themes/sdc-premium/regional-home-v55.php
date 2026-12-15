<?php
defined('ABSPATH') || exit;
get_header();
while(have_posts()):the_post();
$id=get_the_ID();$d=sdc_rseo_data($id);$r=sdc_regions()['kr']??[];
$assets=trailingslashit(get_template_directory_uri());
$hero=get_the_post_thumbnail_url($id,'full')?:$assets.'hero.webp';
$directions=sdc_v55_kr_directions();$pages=sdc_rseo_local_categories('kr');$tiles=[];
foreach($pages as $p){
    $row=sdc_rseo_data($p->ID);$t=get_term((int)$row['term'],'product_cat');
    if(!$t||is_wp_error($t))continue;
    $tiles[$t->slug]=[$p,$t,$directions[$t->slug]??[$t->name,'','Матеріали']];
}
$ordered=[];foreach($directions as $slug=>$spec)if(isset($tiles[$slug])){$ordered[$slug]=$tiles[$slug];unset($tiles[$slug]);}
$ordered+=$tiles;
$products=sdc_rseo_storefront_products('kr');
$phone=$r['phone']??'';$label=$r['phone_label']??$phone;
?>
<main id="content" class="sdc-kr-home" data-region-mode="multi" data-regional-home="v55">
<section class="sdc-kr-hero" aria-labelledby="sdc-kr-title">
<img class="sdc-kr-hero-art" src="<?php echo esc_url($hero); ?>" alt="" fetchpriority="high" decoding="async" width="1672" height="941">
<div class="sp-wrap sdc-kr-hero-inner">
<div class="sdc-kr-eyebrow"><span></span> SDC · Кривий Ріг</div>
<h1 id="sdc-kr-title"><?php the_title(); ?></h1>
<p>Матеріали для будівництва, ремонту та благоустрою. Підберіть потрібне для вашого проєкту й узгодьте доставку з місцевим менеджером.</p>
<div class="sdc-kr-actions"><a class="sdc-kr-button" href="#sdc-local-categories">Перейти в каталог <span aria-hidden="true">→</span></a><?php if($phone): ?><a class="sdc-kr-button sdc-kr-outline" href="<?php echo esc_url('tel:'.$phone); ?>"><?php echo esc_html($label); ?></a><?php endif; ?></div>
<div class="sdc-kr-hero-benefits"><span>01 / Підбір матеріалів</span><span>02 / Самовивіз</span><span>03 / Доставка на об’єкт</span></div>
</div></section>
<div class="sdc-kr-localbar"><div class="sp-wrap"><div><small>ВАШ МАГАЗИН</small><strong>Кривий Ріг</strong></div><?php if(!empty($d['address'])): ?><div><small>АДРЕСА</small><strong><?php echo esc_html($d['address']); ?></strong></div><?php endif; ?><div><small>ОТРИМАННЯ ЗАМОВЛЕННЯ</small><strong>Доставка та самовивіз</strong></div><a href="#sdc-local-delivery">Контакти магазину →</a></div></div>
<section class="sp-wrap sdc-kr-section" id="sdc-local-categories">
<div class="sdc-kr-section-head"><div><span class="sdc-kr-kicker">КАТАЛОГ SDC / КРИВИЙ РІГ</span><h2>Категорії будматеріалів</h2></div><p>Оберіть матеріали для вашого етапу будівництва.</p></div>
<div class="sdc-kr-grid">
<?php foreach($ordered as $slug=>[$p,$t,$spec]):
$thumb=get_the_post_thumbnail_url($p->ID,'large');
if(!$thumb){$tid=(int)get_term_meta($t->term_id,'thumbnail_id',true);if($tid)$thumb=wp_get_attachment_image_url($tid,'large');}
if(!$thumb&&$spec[1])$thumb=$assets.$spec[1];
?>
<a class="sdc-kr-tile" data-kr-category="<?php echo esc_attr($slug); ?>" href="<?php echo esc_url(get_permalink($p)); ?>">
<?php if($thumb): ?><img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
<span class="sdc-kr-tile-copy"><small><?php echo esc_html($spec[2]); ?></small><strong><?php echo esc_html($t->name); ?></strong></span><span class="sdc-kr-tile-arrow" aria-hidden="true">↗</span>
</a>
<?php endforeach; ?>
</div>
<?php if(!$ordered): ?><p>Регіональні категорії ще налаштовуються.</p><?php endif; ?>
</section>
<section class="sp-wrap sdc-kr-section sdc-kr-offers" id="sdc-local-offers"><div class="sdc-kr-section-head"><div><span class="sdc-kr-kicker">ЛОКАЛЬНИЙ АСОРТИМЕНТ</span><h2>Пропозиції у Кривому Розі</h2></div></div>
<?php if($products): ?><div class="sdc-rseo-grid"><?php foreach($products as $p): ?><a class="sdc-rseo-card" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo wp_kses_post($p->get_image('woocommerce_thumbnail')); ?><strong><?php echo esc_html($p->get_name()); ?></strong><span>Ціну та наявність уточнюйте →</span></a><?php endforeach; ?></div>
<?php else: ?><div class="sdc-kr-empty"><div><strong>Підберемо матеріали під ваш проєкт</strong><p>Точний перелік товарів, ціни та наявність уточнюйте у менеджера.</p></div><?php if($phone): ?><a class="sdc-kr-button" href="<?php echo esc_url('tel:'.$phone); ?>">Зв’язатися з менеджером</a><?php endif; ?></div><?php endif; ?>
</section>
<section class="sdc-kr-service" id="sdc-local-delivery"><div class="sp-wrap sdc-kr-service-inner">
<div class="sdc-kr-service-art"><img src="<?php echo esc_url($assets.'assets/home/delivery-v48.webp'); ?>" alt="" loading="lazy" decoding="async"></div>
<div class="sdc-kr-service-copy"><span class="sdc-kr-kicker">ДОСТАВКА / САМОВИВІЗ</span><h2>Будматеріали на ваш об’єкт</h2><p><?php echo esc_html($d['delivery']??'Умови доставки уточнюйте у менеджера.'); ?></p>
<div class="sdc-kr-contact"><?php if(!empty($d['address'])): ?><div><small>АДРЕСА МАГАЗИНУ</small><strong><?php echo esc_html($d['address']); ?></strong></div><?php endif; ?><?php if($phone): ?><div><small>ТЕЛЕФОН</small><a href="<?php echo esc_url('tel:'.$phone); ?>"><?php echo esc_html($label); ?></a></div><?php endif; ?><?php if(!empty($d['email'])): ?><div><small>EMAIL</small><a href="<?php echo esc_url('mailto:'.sanitize_email($d['email'])); ?>"><?php echo esc_html($d['email']); ?></a></div><?php endif; ?></div>
<?php if($phone): ?><a class="sdc-kr-button" href="<?php echo esc_url('tel:'.$phone); ?>">Уточнити доставку →</a><?php endif; ?></div>
</div></section>
<section class="sp-wrap sdc-kr-section sdc-kr-about" id="sdc-local-about"><span class="sdc-kr-kicker">ПРО МАГАЗИН SDC</span><h2>Будівельні матеріали для Кривого Рогу</h2><div class="sdc-kr-about-text"><?php the_content(); ?></div><a href="<?php echo esc_url(home_url('/')); ?>">Перейти до загальноукраїнського каталогу →</a></section>
</main>
<?php endwhile;get_footer(); ?>
