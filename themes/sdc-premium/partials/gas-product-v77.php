<?php
defined('ABSPATH') || exit;
$row=sdc_gas_preview_request_v77();
if(!$row)wp_die(esc_html__('Товар не знайдено.','sdc-premium'),'', ['response'=>404]);
get_header();
$contact=sdc_regions()['kr']??[];
$root=sdc_rseo_url('kr');
$gas=get_term_by('slug','gazobeton','product_cat');
$gas_url=$gas&&!is_wp_error($gas)?sdc_rseo_url('kr',(int)$gas->term_id):$root;
$term=get_term_by('slug',$row['category'],'product_cat');
$category_url=$term&&!is_wp_error($term)?sdc_rseo_url('kr',(int)$term->term_id):$gas_url;
$photo=sdc_gas_preview_image_v77($row);
$specs=[['Виробник',$row['brand']],['Щільність',$row['density']],['Товщина',$row['thickness']],['Розмір',$row['size']]];
?>
<main id="content" class="sdc-single-store sp-wrap" data-store-layout="classic-v1" data-gas-product-preview="77">
  <nav class="sdc-rseo-crumb" aria-label="Хлібні крихти"><a href="<?php echo esc_url(home_url('/')); ?>">Головна</a> / <a href="<?php echo esc_url($root); ?>">Кривий Ріг</a> / <a href="<?php echo esc_url($gas_url); ?>">Газобетон</a> / <?php if($term&&!is_wp_error($term)&&$category_url): ?><a href="<?php echo esc_url($category_url); ?>"><?php echo esc_html($term->name); ?></a> / <?php endif; ?><span><?php echo esc_html($row['name']); ?></span></nav>
  <div class="product sdc-gas-pdp-product">
    <div class="images woocommerce-product-gallery">
      <div class="woocommerce-product-gallery__image">
        <img src="<?php echo esc_url($photo['src']); ?>" width="600" height="500" alt="<?php echo esc_attr($photo['representative']?'Зображення типу блоку':$row['name']); ?>" decoding="async"<?php if($photo['src']!==$photo['fallback']): ?> data-gas-pdp-fallback="<?php echo esc_url($photo['fallback']); ?>"<?php endif; ?>>
      </div>
      <p class="sdc-gas-pdp-image-note" data-gas-pdp-note <?php if(!$photo['representative'])echo 'hidden'; ?>>Зображення типу блоку</p>
    </div>
    <div class="summary entry-summary">
      <div class="sdc-pdp-buy">
        <div class="sdc-pdp-order">
          <p class="price"><span class="sdc-quote-price">Ціна за запитом</span></p>
          <div class="sdc-pdp-quote"><p class="sdc-pdp-stock-note">Уточніть ціну та наявність саме цього розміру у менеджера SDC.</p>
          <?php sdc_pdp_phone_button(true,$contact,'Дізнатися ціну'); ?></div>
          <?php sdc_pdp_service_summary($root.'#sdc-local-delivery'); ?>
        </div>
        <?php sdc_pdp_why_sdc(); ?>
      </div>
      <div class="sdc-pdp-facts">
        <header class="sdc-pdp-heading" data-pdp-heading><h1 class="product_title entry-title"><?php echo esc_html($row['name']); ?></h1></header>
        <div class="woocommerce-product-details__short-description"><p><?php echo esc_html($row['brand'].' · '.$row['size'].' · '.$row['density']); ?></p></div>
        <?php sdc_pdp_specs_markup($specs); ?>
      </div>
    </div>
    <div class="woocommerce-tabs sdc-gas-pdp-details" id="tab-additional_information">
      <ul class="tabs"><li class="active"><a href="#tab-additional_information">Характеристики</a></li></ul>
      <div class="panel"><h2>Характеристики товару</h2><dl class="sdc-gas-pdp-spec-table"><?php foreach($specs as [$label,$value]): ?><div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div><?php endforeach; ?></dl><p>Актуальну ціну, наявність та умови доставки підтверджує менеджер.</p><p class="sdc-gas-pdp-source">Дані з каталогу SDC. Фото виробника: <a href="https://udk.ua/">ТОВ «ЮДК»</a>.</p></div>
    </div>
    <section class="related sdc-gas-pdp-related"><h2>Інші розміри</h2><ul class="products"><?php foreach(sdc_gas_legacy_catalog_v77() as $related):if($related['category']!==$row['category']||$related['preview_slug']===$row['preview_slug'])continue;$url=sdc_gas_preview_url_v77($related);if(!$url)continue;$im=sdc_gas_preview_image_v77($related); ?><li class="product"><a href="<?php echo esc_url($url); ?>"><img src="<?php echo esc_url($im['fallback']); ?>" width="95" height="72" alt="" loading="lazy"><span class="woocommerce-loop-product__title"><?php echo esc_html($related['name']); ?></span></a></li><?php endforeach; ?></ul><a class="sdc-gas-pdp-back" href="<?php echo esc_url($category_url); ?>">Усі товари категорії →</a></section>
  </div>
</main>
<?php get_footer(); ?>
