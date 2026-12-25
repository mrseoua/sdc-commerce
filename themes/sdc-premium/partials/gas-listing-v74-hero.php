<?php defined('ABSPATH') || exit; ?>
<div class="sdc-gas-v74-hero">
  <img class="sdc-gas-v74-hero-art" src="<?php echo esc_url(get_template_directory_uri().'/assets/menu/kr-packshots/gazobeton.webp'); ?>" alt="" width="600" height="400" decoding="async">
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
