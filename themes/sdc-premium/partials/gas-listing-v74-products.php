<?php defined('ABSPATH') || exit; ?>
<section id="sdc-local-offers" class="sdc-gas-v74-offers" data-gas-listing>
  <div class="sdc-gas-v74-layout">
    <aside class="sdc-gas-v74-filters" aria-label="Фільтри товарів">
      <h2><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 4h18l-7 8v7l-4 2v-9z"/></svg> Фільтри</h2>
      <div data-gas-controls hidden>
      <?php foreach(['brand','price','density','thickness','size','availability'] as $key): ?>
        <details>
          <summary><?php echo esc_html($key==='price'?'Ціна':$gas_listing['labels'][$key]); ?></summary>
          <?php if($key==='price'): ?><p>Ціну уточнюйте у менеджера.</p>
          <?php elseif(!$gas_listing['options'][$key]): ?><p>Характеристики уточнюються.</p>
          <?php else:foreach($gas_listing['options'][$key] as $value): ?>
            <label><input type="checkbox" data-gas-filter="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($value); ?>"> <span><?php echo esc_html($value); ?></span></label>
          <?php endforeach;endif; ?>
        </details>
      <?php endforeach; ?>
      <button type="button" class="sdc-gas-v74-reset" data-gas-reset>Скинути фільтри</button>
      </div>
      <noscript><p>Увімкніть JavaScript для фільтрів.</p></noscript>
    </aside>
    <div class="sdc-gas-v74-results">
      <?php if($search!==''): ?><h2><?php echo esc_html('Результати пошуку: '.$search); ?></h2><?php endif; ?>
      <div class="sdc-gas-v74-count" data-gas-count aria-live="polite"><?php echo esc_html('Товарів: '.count($gas_listing['rows'])); ?></div>
      <div class="sdc-gas-v74-grid">
        <?php foreach($gas_listing['rows'] as $row):$product=$row['product'];$values=$row['values'];$url=$product->get_permalink(); ?>
        <article class="sdc-gas-v74-card" data-gas-card data-gas-values="<?php echo esc_attr(wp_json_encode($values)); ?>">
          <a class="sdc-gas-v74-photo" href="<?php echo esc_url($url); ?>">
            <?php if($product->get_image_id()):echo wp_kses_post($product->get_image('woocommerce_thumbnail',['loading'=>'lazy','decoding'=>'async']));else: ?><span>Фото уточнюється</span><?php endif; ?>
          </a>
          <div class="sdc-gas-v74-card-body">
            <a class="sdc-gas-v74-name" href="<?php echo esc_url($url); ?>"><?php echo esc_html($product->get_name()); ?></a>
            <p class="sdc-gas-v74-meta"><?php echo esc_html(implode(' · ',array_merge($values['density']??[],$values['thickness']??[],$values['size']??[]))); ?></p>
            <p class="sdc-gas-v74-stock"><?php echo esc_html(implode(' · ',$values['availability']??[])); ?></p>
            <a class="sdc-gas-v74-quote" href="<?php echo esc_url(!empty($region['phone'])?'tel:'.$region['phone']:$url); ?>" aria-label="<?php echo esc_attr('Дізнатися ціну: '.$product->get_name()); ?>">Дізнатися ціну <span aria-hidden="true">›</span></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <p class="sdc-gas-v74-empty" data-gas-empty <?php if($gas_listing['rows'])echo 'hidden'; ?>><?php echo $gas_listing['rows']?'За обраними фільтрами товарів не знайдено.':'Підтверджені регіональні пропозиції ще не додані.'; ?></p>
      <?php if(count($gas_listing['rows'])>=120): ?><p>Показано перші 120 товарів. Скористайтеся пошуком для уточнення.</p><?php endif; ?>
    </div>
  </div>
</section>
<div id="sdc-local-delivery" class="sdc-gas-v74-delivery"><h2>Доставка та консультація</h2><p><?php echo esc_html($d['description']?:'Уточнюйте доступний асортимент та умови замовлення у менеджера SDC.'); ?></p><p><?php echo esc_html($d['delivery']?:'Умови доставки та самовивозу необхідно погодити з менеджером.'); ?></p><?php if(!empty($region['phone'])): ?><a class="sdc-rseo-cta" href="<?php echo esc_url('tel:'.$region['phone']); ?>">Зателефонувати · <?php echo esc_html($region['phone_label']??$region['phone']); ?></a><?php endif; ?></div>
