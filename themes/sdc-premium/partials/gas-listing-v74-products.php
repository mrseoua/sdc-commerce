<?php defined('ABSPATH') || exit; $gas_root_v78=!empty($gas_root_v78); ?>
<section id="sdc-local-offers" class="sdc-gas-v74-offers" data-gas-listing>
  <div class="sdc-gas-v74-layout">
    <aside class="sdc-gas-v74-filters" aria-label="Фільтри товарів">
      <h2><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 4h18l-7 8v7l-4 2v-9z"/></svg> Фільтри</h2>
      <div data-gas-controls hidden>
      <?php foreach(($gas_root_v78?['brand','density','thickness','size','availability']:['brand','price','density','thickness','size','availability']) as $key): ?>
        <details<?php if($gas_root_v78&&in_array($key,['brand','density','thickness'],true))echo ' open'; ?>>
          <summary><?php echo esc_html($key==='price'?'Ціна':($gas_root_v78&&$key==='thickness'?'Товщина, мм':$gas_listing['labels'][$key])); ?></summary>
          <?php if($key==='price'): ?><p>Ціну уточнюйте у менеджера.</p>
          <?php elseif(!$gas_listing['options'][$key]): ?><p>Характеристики уточнюються.</p>
          <?php else:foreach($gas_listing['options'][$key] as $value): ?>
            <label><input type="checkbox" data-gas-filter="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>"> <span><?php echo esc_html($value); ?></span><small data-gas-facet-count><?php echo count(array_filter($gas_listing['rows'],static fn($row)=>in_array($value,$row['values'][$key]??[],true))); ?></small></label>
          <?php endforeach;endif; ?>
        </details>
      <?php endforeach; ?>
      <button type="button" class="sdc-gas-v74-reset" data-gas-reset>Скинути фільтри</button>
      </div>
      <noscript><p>Увімкніть JavaScript для фільтрів.</p></noscript>
    </aside>
    <div class="sdc-gas-v74-results">
      <?php if($search!==''): ?><h2><?php echo esc_html('Результати пошуку: '.$search); ?></h2><?php endif; ?>
      <div class="sdc-gas-v78-results-head"><div class="sdc-gas-v74-count" data-gas-count aria-live="polite"><?php echo esc_html('Товарів: '.count($gas_listing['rows'])); ?></div>
      <?php if($gas_root_v78): ?><label class="sdc-gas-v78-sort" data-gas-sort-wrap hidden>Сортування: <select data-gas-sort aria-label="Сортування товарів"><option value="default">За замовчуванням</option><option value="name">За назвою</option><option value="thickness">За товщиною</option></select></label><?php endif; ?></div>
      <div class="sdc-gas-v74-grid">
        <?php foreach($gas_listing['rows'] as $row):
          $product=$row['product'];$values=$row['values'];$legacy=$row['legacy']??null;
          $url=$legacy?sdc_gas_preview_url_v77($legacy):$product->get_permalink();
          if(!$url)continue;
          $name=$legacy?$legacy['name']:$product->get_name();
          $photo='';$fallback='';$representative=false;
          if($legacy){
              $image=sdc_gas_preview_image_v77($legacy);
              $fallback=$image['fallback'];$photo=$image['src'];$representative=$image['representative'];
          }
        ?>
        <article class="sdc-gas-v74-card" data-gas-card<?php if($legacy): ?> data-gas-legacy="<?php echo esc_attr($legacy['article']); ?>"<?php endif; ?> data-gas-values="<?php echo esc_attr(wp_json_encode($values)); ?>">
          <a class="sdc-gas-v74-photo" href="<?php echo esc_url($url); ?>">
            <?php if($gas_root_v78&&in_array('UDK',array_map('strtoupper',$values['brand']??[]),true)): ?><span class="sdc-gas-v78-product-brand"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/menu/brands/official/udk.webp'); ?>" width="56" height="36" alt="UDK" loading="lazy"></span><?php endif; ?>
            <?php if($legacy): ?>
              <img src="<?php echo esc_url($photo); ?>" <?php if($photo!==$fallback): ?>data-gas-photo-fallback="<?php echo esc_url($fallback); ?>"<?php endif; ?> width="336" height="220" alt="<?php echo esc_attr($representative?'Зображення типу блоку':$name); ?>" loading="lazy" decoding="async">
            <?php elseif($product->get_image_id()):echo wp_kses_post($product->get_image('woocommerce_thumbnail',['loading'=>'lazy','decoding'=>'async']));else: ?><span>Фото уточнюється</span><?php endif; ?>
          </a>
          <div class="sdc-gas-v74-card-body">
            <a class="sdc-gas-v74-name" href="<?php echo esc_url($url); ?>"><?php echo esc_html($name); ?></a>
            <?php if($gas_root_v78): ?><dl class="sdc-gas-v78-card-specs"><?php foreach(['density'=>'Щільність','size'=>'Розмір','thickness'=>'Товщина'] as $spec_key=>$spec_label):if(empty($values[$spec_key]))continue; ?><div><dt><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/></svg><?php echo esc_html($spec_label); ?>:</dt><dd><?php echo esc_html(implode(', ',$values[$spec_key])); ?></dd></div><?php endforeach; ?></dl><?php else: ?><p class="sdc-gas-v74-meta"><?php echo esc_html(implode(' · ',array_merge($values['density']??[],$values['size']??[]))); ?></p><?php endif; ?>
            <?php if($legacy): ?><small class="sdc-gas-v75-photo-note" data-gas-photo-note <?php if(!$representative)echo 'hidden'; ?>>Зображення типу блоку</small><?php endif; ?>
            <p class="sdc-gas-v74-stock"><?php echo esc_html(implode(' · ',$values['availability']??[])); ?></p>
            <a class="sdc-gas-v74-quote" href="<?php echo esc_url(!empty($region['phone'])?'tel:'.$region['phone']:$url); ?>" aria-label="<?php echo esc_attr('Дізнатися ціну: '.$name); ?>"><?php if($gas_root_v78): ?><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19 19 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.8l.5 3a2 2 0 0 1-.5 2l-1.4 1.4a15 15 0 0 0 6 6l1.4-1.4a2 2 0 0 1 2-.5l3 .5a2 2 0 0 1 1.9 2.1z"/></svg><?php endif; ?>Дізнатися ціну<?php if(!$gas_root_v78): ?> <span aria-hidden="true">›</span><?php endif; ?></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php if($gas_listing['legacy']): ?><p class="sdc-gas-v75-source">Асортимент за каталогом SDC. Актуальну наявність та ціну уточнюйте у менеджера. Фото виробника: <a href="https://udk.ua/">ТОВ «ЮДК»</a>; окремі зображення показують тип блоку.</p><?php endif; ?>
      <p class="sdc-gas-v74-empty" data-gas-empty <?php if($gas_listing['rows'])echo 'hidden'; ?>><?php echo $gas_listing['rows']?'За обраними фільтрами товарів не знайдено.':'Підтверджені регіональні пропозиції ще не додані.'; ?></p>
      <?php if(count($gas_listing['rows'])>=120): ?><p>Показано перші 120 товарів. Скористайтеся пошуком для уточнення.</p><?php endif; ?>
    </div>
  </div>
</section>
<?php if(!$gas_root_v78): ?><div id="sdc-local-delivery" class="sdc-gas-v74-delivery"><h2>Доставка та консультація</h2><p><?php echo esc_html($d['description']?:'Уточнюйте доступний асортимент та умови замовлення у менеджера SDC.'); ?></p><p><?php echo esc_html($d['delivery']?:'Умови доставки та самовивозу необхідно погодити з менеджером.'); ?></p><?php if(!empty($region['phone'])): ?><a class="sdc-rseo-cta" href="<?php echo esc_url('tel:'.$region['phone']); ?>">Зателефонувати · <?php echo esc_html($region['phone_label']??$region['phone']); ?></a><?php endif; ?></div>
<?php endif; ?>
