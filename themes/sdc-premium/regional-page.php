<?php
defined('ABSPATH') || exit;
get_header();
while(have_posts()):the_post();
$id=get_the_ID();$d=sdc_rseo_data($id);$region=sdc_regions()[$d['region']]??[];$term=(int)($d['term']??0);
$root=sdc_rseo_url($d['region']);$products=sdc_rseo_products($d['region'],$term);
?>
<main id="content" class="sp-wrap sdc-rseo-page">
<nav class="sdc-rseo-crumb" aria-label="Хлібні крихти"><a href="<?php echo esc_url(home_url('/')); ?>">Головна</a> / <?php if($term&&$root): ?><a href="<?php echo esc_url($root); ?>"><?php echo esc_html($region['label']??'Регіон'); ?></a> / <?php endif; ?><span><?php the_title(); ?></span></nav>
<section class="sdc-rseo-hero"><div><span class="sdc-rseo-kicker">SDC · <?php echo esc_html($region['label']??'Регіон'); ?></span><h1><?php the_title(); ?></h1><p><?php echo esc_html($d['description']?:'Уточнюйте доступний асортимент та умови замовлення у менеджера SDC.'); ?></p>
<?php if(!empty($region['phone'])): ?><a class="sdc-rseo-cta" href="<?php echo esc_url('tel:'.$region['phone']); ?>">Зателефонувати · <?php echo esc_html($region['phone_label']??$region['phone']); ?></a><?php endif; ?>
</div><aside><h2>Доставка та консультація</h2><p><?php echo esc_html($d['delivery']?:'Умови доставки та самовивозу необхідно погодити з менеджером.'); ?></p></aside></section>
<?php if(!sdc_rseo_ready($id)): ?><p class="sdc-rseo-note">Регіональна сторінка готується. Асортимент та місцеві умови ще потребують підтвердження.</p><?php endif; ?>
<?php if(!$term): ?><section><h2>Категорії регіону</h2><div class="sdc-rseo-grid">
<?php foreach(sdc_rseo_pages($d['region']) as $p): if((int)$p->post_parent!==$id||(!sdc_rseo_ready($p->ID)&&(string)get_option('blog_public')==='1'))continue; ?><a class="sdc-rseo-card" href="<?php echo esc_url(get_permalink($p)); ?>"><strong><?php echo esc_html($p->post_title); ?></strong><span><?php echo sdc_rseo_ready($p->ID)?'Переглянути пропозиції →':'Уточнити умови →'; ?></span></a><?php endforeach; ?>
</div></section><?php endif; ?>
<?php if($products): ?><section><h2>Регіональні пропозиції</h2><div class="sdc-rseo-grid">
<?php foreach($products as $p): ?><a class="sdc-rseo-card" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo wp_kses_post($p->get_image('woocommerce_thumbnail')); ?><strong><?php echo esc_html($p->get_name()); ?></strong><span>Ціну та наявність уточнюйте →</span></a><?php endforeach; ?>
</div></section><?php else: ?><p>Підтверджені регіональні пропозиції ще не додані.</p><?php endif; ?>
<?php if($term): $url=get_term_link($term,'product_cat');if(!is_wp_error($url)): ?><p><a href="<?php echo esc_url($url); ?>">Переглянути загальноукраїнський каталог категорії →</a></p><?php endif; endif; ?>
<div class="sdc-rseo-content"><?php the_content(); ?></div>
<nav class="sdc-rseo-crumb" aria-label="Інші регіони"><a href="<?php echo esc_url(home_url('/')); ?>">Вся Україна</a><?php foreach(sdc_regions() as $key=>$r):if($key===$d['region'])continue;$url=sdc_rseo_url($key,$term)?:sdc_rseo_url($key);if($url): ?> · <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($r['label']); ?></a><?php endif;endforeach; ?></nav>
</main>
<?php endwhile;get_footer(); ?>
