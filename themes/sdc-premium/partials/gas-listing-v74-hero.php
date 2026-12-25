<?php defined('ABSPATH') || exit;
$gas_art_slug=in_array($active_term->slug,['stinovyi-hazobeton','perehorodkovyi-hazobeton','hazobetonovi-u-bloky','hazobetonovi-peremychky'],true)?$active_term->slug:'stinovyi-hazobeton';
$gas_art=sdc_kr_packshot_url($gas_art_slug);
if($gas_art&&function_exists('sdc_kr_packshot_credits')){
    $gas_art_term=get_term_by('slug',$gas_art_slug,'product_cat');
    if($gas_art_term&&!is_wp_error($gas_art_term))$GLOBALS['sdc_menu_credit_terms'][$gas_art_slug]=$gas_art_term;
}
?>
<div class="sdc-gas-v74-hero" data-gas-release="77">
  <?php if($gas_art): ?><img class="sdc-gas-v74-hero-art" src="<?php echo esc_url($gas_art); ?>" alt="" width="600" height="400" decoding="async"><?php endif; ?>
  <div class="sdc-gas-v74-hero-copy">
    <h1><?php $gas_titles=['stinovyi-hazobeton'=>'Стіновий газобетон','perehorodkovyi-hazobeton'=>'Перегородковий газобетон','hazobetonovi-u-bloky'=>'Газобетонні U-блоки'];echo esc_html($gas_titles[$active_term->slug]??sdc_rseo_catalog_label($id)); ?></h1>
    <div class="sdc-gas-v74-accent" aria-hidden="true"></div>
    <div class="sdc-gas-v74-quick" data-gas-quick hidden aria-label="Швидкі фільтри">
      <?php $quick_count=0;foreach(['density','thickness'] as $key):foreach($gas_listing['options'][$key] as $value):if($quick_count>=12)break 2;$quick_count++; ?>
      <button type="button" data-gas-key="<?php echo esc_attr($key); ?>" data-gas-value="<?php echo esc_attr($value); ?>" aria-pressed="false"><?php echo esc_html($value); ?></button>
      <?php endforeach;endforeach; ?>
    </div>
  </div>
</div>
