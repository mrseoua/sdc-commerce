<?php
defined('ABSPATH') || exit;
get_header('shop');
require get_template_directory().'/inc/store-context.php';
[$roots,$children]=sdc_catalog_tree_data($sdc_directions);
$term=is_product_category()?get_queried_object():null;
$subcategory_art=['gazobeton'=>'gazobeton-v2.webp','klinkerna-brukivka'=>'','kompozytna-armatura'=>'kompozytna-armatura.webp','cement'=>'cement.webp','profnastyl'=>'profnastyl-ta-shtakhetnyk.webp','shtakhetnyk'=>'profnastyl-ta-shtakhetnyk.webp','mansardni-vikna'=>'mansardni-vikna-ta-skhody.webp','skhody-na-horyshche'=>'mansardni-vikna-ta-skhody.webp','hipsokarton'=>'hipsokarton-ta-lystovi-materialy.webp'];
$items=$term instanceof WP_Term?($children[(int)$term->term_id]??[]):(is_shop()?array_values($roots):[]);
?>
<main id="content" class="sdc-catalog-page" data-sdc-category="<?php echo esc_attr($term instanceof WP_Term?$term->slug:'shop'); ?>">
 <div class="sp-wrap">
 <?php woocommerce_breadcrumb(); ?>
 <div class="sdc-catalog-layout">
  <aside class="sdc-archive-rail">
   <?php sdc_render_archive_filters(); ?>
   <div class="sdc-catalog-sidebar"><div class="sdc-catalog-sidebar-title"><?php esc_html_e('Каталог товарів','sdc-premium'); ?></div><?php sdc_render_catalog_tree($roots,$children,'archive'); ?></div>
  </aside>
  <div class="sdc-catalog-main">
   <div class="sdc-catalog-heading"><span>SDC / MATERIALS</span><h1><?php woocommerce_page_title(); ?></h1><?php do_action('woocommerce_archive_description'); ?></div>
   <?php if($items&&!is_filtered()): ?>
   <section class="sdc-child-section" aria-label="<?php esc_attr_e('Підкатегорії','sdc-premium'); ?>"><h2><?php echo esc_html($term?'Підкатегорії':'Категорії товарів'); ?></h2>
    <div class="sdc-child-tiles">
    <?php foreach($items as $child): $url=get_term_link($child);if(is_wp_error($url))continue;$image=$sdc_directions[$child->slug]['image']??$subcategory_art[$child->slug]??'';$thumb=(int)get_term_meta($child->term_id,'thumbnail_id',true);?>
     <a class="sdc-child-tile" data-category-child="<?php echo esc_attr($child->slug); ?>" href="<?php echo esc_url($url); ?>">
       <?php if($thumb):echo wp_get_attachment_image($thumb,'medium_large',false,['loading'=>'lazy','alt'=>'']);elseif($image!==''):?><img src="<?php echo esc_url($assets.$image); ?>" loading="lazy" decoding="async" alt=""><?php endif;?>
       <span><?php echo esc_html($child->name); ?></span><?php $icon('arrow'); ?>
     </a>
    <?php endforeach; ?>
    </div>
   </section>
   <?php endif; ?>
   <section class="sdc-product-section"><h2><?php esc_html_e('Товари','sdc-premium'); ?></h2>
   <?php if(have_posts()): ?>
   <div class="sdc-product-toolbar"><?php do_action('woocommerce_before_shop_loop'); ?></div>
   <?php wc_set_loop_prop('columns',3); ?>
   <?php // The archive already renders its own category tiles; avoid duplicate WooCommerce subcategory blocks.
   remove_filter('woocommerce_product_loop_start','woocommerce_maybe_show_product_subcategories');
   woocommerce_product_loop_start();
   while(have_posts()){the_post();do_action('woocommerce_shop_loop');wc_get_template_part('content','product');}
   woocommerce_product_loop_end();
   do_action('woocommerce_after_shop_loop'); ?>
   <?php else: ?>
   <div class="sdc-catalog-empty"><strong><?php echo esc_html(is_filtered()?__('За обраними параметрами товарів не знайдено.','sdc-premium'):__('Товари цієї категорії ще додаються до каталогу.','sdc-premium')); ?></strong><?php if(is_filtered()): ?><a href="<?php echo esc_url(sdc_filter_archive_url()); ?>"><?php esc_html_e('Скинути фільтри','sdc-premium'); ?> →</a><?php endif; ?></div>
   <?php endif; ?>
   </section>
  </div>
 </div>
 </div>
</main>
<?php get_footer('shop'); ?>
