<?php
defined('ABSPATH') || exit;
/* Only explicit rectangular-block sizes; never use U-blocks or lintels as ordinary masonry. */
$calc_presets=[];
$calc_groups=['stinovyi-hazobeton','perehorodkovyi-hazobeton'];
foreach($gas_listing['rows'] as $calc_row){
    $legacy=$calc_row['legacy']??null;
    $values=$calc_row['values']??[];
    $product=$calc_row['product']??null;
    if($legacy){
        if(!in_array($legacy['category'],$calc_groups,true))continue;
        $size=$legacy['size'];$thick=$legacy['thickness'];$name=$legacy['name'];
    }else{
        if(!$product instanceof WC_Product||count($values['size']??[])!==1||count($values['thickness']??[])!==1)continue;
        $slugs=[];
        foreach($product->get_category_ids() as $category_id){
            $category=get_term($category_id,'product_cat');
            if($category&&!is_wp_error($category))$slugs[]=$category->slug;
        }
        if(!array_intersect($calc_groups,$slugs)||array_intersect(['hazobetonovi-u-bloky','hazobetonovi-peremychky','betonni-bloky','keramichni-bloky','shlakobloky'],$slugs))continue;
        $size=$values['size'][0];$thick=$values['thickness'][0];$name=$product->get_name();
    }
    // Explicit millimetres and explicit thickness matching the last dimension.
    if(!preg_match('/^\s*(\d{2,4})\s*[×xхXХ*]\s*(\d{2,4})\s*[×xхXХ*]\s*(\d{2,4})\s*(?:мм|mm)\s*$/ui',$size,$m))continue;
    if(!preg_match('/^\s*(\d{2,4})\s*(?:мм|mm)\s*$/ui',$thick,$t)||(int)$m[3]!==(int)$t[1])continue;
    $dims=[(int)$m[1],(int)$m[2],(int)$m[3]];
    if(min($dims)<20||max($dims)>2000)continue;
    $key=implode('x',$dims);
    if(!isset($calc_presets[$key]))$calc_presets[$key]=['dims'=>$dims,'label'=>($legacy?'UDK · ':(!empty($values['brand'][0])?$values['brand'][0].' · ':'' )).implode(' × ',$dims).' мм'];
}
uasort($calc_presets,static fn($a,$b)=>$a['dims'][2]<=>$b['dims'][2]?:$a['dims'][0]<=>$b['dims'][0]?:$a['dims'][1]<=>$b['dims'][1]);
$calc_asset='/assets/gas-calculator-v80.js';
wp_enqueue_script('sdc-gas-calculator-v80',get_template_directory_uri().$calc_asset,[],substr(hash_file('sha256',get_template_directory().$calc_asset),0,16),true);
?>
<section id="sdc-gas-calculator" class="sdc-gas-v80-calc sdc-gas-v81-calc" data-gas-calculator="81" aria-labelledby="sdc-gas-calc-title">
  <div class="sdc-gas-v80-layout">
    <div class="sdc-gas-v81-left">
      <header class="sdc-gas-v80-heading">
        <div class="sdc-gas-v80-heading-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="6" y="3" width="20" height="26" rx="3"/><rect x="10" y="7" width="12" height="6" rx="1"/><path d="M10 17h3m6 0h3m-12 5h3m6 0h3m-12 4h3m6 0h3"/></svg></div>
        <div class="sdc-gas-v81-heading-copy"><h2 id="sdc-gas-calc-title">Калькулятор газобетону</h2><p>Розрахуйте необхідну кількість блоків для вашого проєкту</p></div>
        <img class="sdc-gas-v81-logo" src="<?php echo esc_url(get_template_directory_uri().'/assets/menu/brands/official/udk.webp'); ?>" width="120" height="68" alt="UDK" loading="lazy" decoding="async">
      </header>
      <form class="sdc-gas-v80-form" data-calc-form novalidate>
        <fieldset data-calc-fields disabled>
          <div class="sdc-gas-v80-mode" role="group" aria-label="Спосіб розрахунку">
            <label><input type="radio" name="sdc_calc_mode" value="area" checked> За площею</label>
            <label><input type="radio" name="sdc_calc_mode" value="length"> За довжиною та висотою</label>
          </div>
          <div class="sdc-gas-v81-primary">
            <div class="sdc-gas-v81-main-fields">
              <div class="sdc-gas-v81-field" data-calc-mode="area">
                <label>Площа стін, м²<input type="number" data-calc-input="area" min="0.01" max="10000000" step="any" inputmode="decimal" placeholder="60" required></label>
              </div>
              <div class="sdc-gas-v81-field sdc-gas-v81-length" data-calc-mode="length" hidden>
                <label>Довжина, м<input type="number" data-calc-input="length" min="0.01" max="100000" step="any" inputmode="decimal" placeholder="20" required disabled></label>
                <label>Висота, м<input type="number" data-calc-input="height" min="0.01" max="100" step="any" inputmode="decimal" placeholder="3" required disabled></label>
              </div>
              <div class="sdc-gas-v81-field">
                <?php if($calc_presets): ?><label>Розмір блока, мм<select data-calc-preset><option value="">Власний розмір</option><?php foreach($calc_presets as $key=>$preset): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($key,'600x200x300'); ?>><?php echo esc_html(implode(' × ',$preset['dims'])); ?></option><?php endforeach; ?></select></label><?php else: ?><strong class="sdc-gas-v81-label">Власний розмір блока</strong><?php endif; ?>
              </div>
              <label>Товщина шва, мм<input type="number" data-calc-joint min="0" max="20" step="any" inputmode="decimal" value="0" aria-describedby="sdc-gas-v81-joint-note"></label>
              <label>Запас на підрізку, %<input type="number" data-calc-input="reserve" min="0" max="50" step="any" inputmode="decimal" value="5" required></label>
            </div>
            <div class="sdc-gas-v81-submit"><button type="submit" class="sdc-gas-v80-calculate"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M7 6h10M8 11h2m4 0h2M8 15h2m4 0h2M8 19h2m4 0h2"/></svg> Розрахувати</button></div>
          </div>
          <div class="sdc-gas-v80-fields sdc-gas-v80-three sdc-gas-v81-custom" data-calc-custom<?php if($calc_presets&&isset($calc_presets['600x200x300']))echo ' hidden'; ?>>
            <label>Довжина блока, мм<input type="number" data-calc-input="blockLength" min="20" max="2000" step="any" inputmode="decimal" placeholder="600" required></label>
            <label>Висота блока, мм<input type="number" data-calc-input="blockHeight" min="20" max="2000" step="any" inputmode="decimal" placeholder="200" required></label>
            <label>Товщина стіни, мм<input type="number" data-calc-input="blockThickness" min="20" max="2000" step="any" inputmode="decimal" placeholder="300" required></label>
          </div>
          <p class="sdc-gas-v80-hint" id="sdc-gas-v81-joint-note">Один розрахунок — одна товщина стіни. 0 мм — без швів; 5% — змінний запас, не норма виробника.</p>
          <details class="sdc-gas-v80-advanced" data-calc-openings-details><summary>Вікна, двері та інші ділянки без блоків</summary>
            <div data-calc-openings class="sdc-gas-v80-openings"></div>
            <button type="button" class="sdc-gas-v80-add" data-calc-add><span aria-hidden="true">+</span> Додати проріз</button>
            <template data-calc-opening-template><div data-calc-opening class="sdc-gas-v80-opening">
              <label>Ширина, м<input type="number" data-opening="width" min="0.01" max="1000" step="any" inputmode="decimal" required></label>
              <label>Висота, м<input type="number" data-opening="height" min="0.01" max="100" step="any" inputmode="decimal" required></label>
              <label>Кількість<input type="number" data-opening="count" min="1" max="10000" step="1" inputmode="numeric" value="1" required></label>
              <button type="button" data-calc-remove class="sdc-gas-v80-remove" aria-label="Видалити проріз">×</button>
            </div></template>
            <label class="sdc-gas-v80-other">Інша площа без газоблоків, м²<input type="number" data-calc-input="other" min="0" max="10000000" step="any" inputmode="decimal" value="0" required></label>
            <p class="sdc-gas-v80-hint">Введіть загальну площу до віднімання прорізів. Не віднімайте ту саму ділянку двічі.</p>
          </details>
          <details class="sdc-gas-v80-advanced" data-calc-advanced><summary>Різні шви та кількість блоків на піддоні</summary>
            <div class="sdc-gas-v80-fields sdc-gas-v80-three">
              <label>Вертикальний шов, мм<input type="number" data-calc-input="jointV" min="0" max="20" step="any" inputmode="decimal" value="0" required></label>
              <label>Горизонтальний шов, мм<input type="number" data-calc-input="jointH" min="0" max="20" step="any" inputmode="decimal" value="0" required></label>
              <label>Блоків на піддоні, шт.<input type="number" data-calc-input="pallet" min="1" max="10000" step="1" inputmode="numeric" placeholder="За паспортом"></label>
            </div><p class="sdc-gas-v80-hint">Вказуйте фактичні параметри за проєктом або документацією виробника.</p>
          </details>
        </fieldset>
        <noscript><p>Для інтерактивного розрахунку увімкніть JavaScript. Формула наведена нижче.</p></noscript>
      </form>
    </div>
    <aside class="sdc-gas-v80-result" aria-label="Результат розрахунку">
      <div class="sdc-gas-v80-result-top">
        <h3>Необхідна кількість</h3>
        <div class="sdc-gas-v81-number-row"><div class="sdc-gas-v80-big"><output data-calc-out="order">—</output><span>блоків</span></div>
        <svg class="sdc-gas-v81-block" viewBox="0 0 150 100" aria-hidden="true"><defs><linearGradient id="sdc-v81-top" x2="0" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#dedede"/></linearGradient><linearGradient id="sdc-v81-front" x2="0" y2="1"><stop stop-color="#e0e0e0"/><stop offset="1" stop-color="#bababa"/></linearGradient></defs><path d="M6 32 103 7 144 27 46 53Z" fill="url(#sdc-v81-top)" stroke="#eee"/><path d="M6 32 46 53 46 94 6 72Z" fill="#a8a8a8" stroke="#d8d8d8"/><path d="M46 53 144 27 144 67 46 94Z" fill="url(#sdc-v81-front)" stroke="#ddd"/></svg></div>
      </div>
      <p data-calc-status role="status" aria-live="polite" class="sdc-gas-v80-status">Введіть площу та розмір блока.</p>
      <dl class="sdc-gas-v80-metrics">
        <div><dt>Чиста площа кладки</dt><dd><output data-calc-out="net">—</output> м²</dd></div>
        <div><dt>Об’єм кладки</dt><dd><output data-calc-out="wallVolume">—</output> м³</dd></div>
        <div><dt>Об’єм до замовлення</dt><dd><output data-calc-out="orderVolume">—</output> м³</dd></div>
      </dl>
      <details class="sdc-gas-v81-result-details"><summary>Деталі розрахунку</summary><dl class="sdc-gas-v80-metrics">
        <div><dt>Блоків без запасу</dt><dd><output data-calc-out="base">—</output> шт.</dd></div>
        <div data-calc-pallet-result hidden><dt>Піддонів (цілими)</dt><dd><output data-calc-out="pallets">—</output> шт.</dd></div>
        <div data-calc-pallet-result hidden><dt>Блоків на цілих піддонах</dt><dd><output data-calc-out="packed">—</output> шт.</dd></div>
      </dl></details>
      <div class="sdc-gas-v80-result-actions"><?php if($gas_phone): ?><a class="sdc-rseo-cta sdc-gas-v80-price" href="<?php echo esc_url($gas_phone); ?>">Дізнатися ціну</a><?php endif; ?><button type="button" data-calc-copy disabled>Скопіювати</button></div>
      <p class="sdc-gas-v80-result-note">Орієнтовна геометрична оцінка. U-блоки, перемички та армовані елементи розраховують окремо.</p>
    </aside>
  </div>
  <details class="sdc-gas-v80-formula"><summary>Як працює калькулятор газобетону?</summary>
    <p><strong>Чиста площа:</strong> довжина × висота (або задана площа) мінус сумарна площа прорізів та інших ділянок без блоків. <strong>Об’єм кладки:</strong> чиста площа × товщина стіни в метрах.</p>
    <p><strong>Кількість:</strong> чиста площа ÷ площа одного блока зі швами, тобто (довжина блока + вертикальний шов) × (висота блока + горизонтальний шов). Кількість із запасом = теоретична кількість × (1 + запас / 100), округлена вгору до цілих блоків. Об’єм замовлення = ця кількість × геометричний об’єм блока. Шви й фактична розкладка можуть змінити витрату.</p>
    <p>Приклад без швів: 60 м² кладки, блок 600 × 200 × 300 мм → 500 блоків без запасу та 525 блоків із запасом 5%; об’єм блоків до замовлення — 18,9 м³.</p>
  </details>
</section>
