<?php
defined('ABSPATH') || exit;
/* V78: approved root-category composition; same product/region model as child listings. */
$gas_groups=[
 'stinovyi-hazobeton'=>'Стіновий газобетон',
 'perehorodkovyi-hazobeton'=>'Перегородковий газобетон',
 'hazobetonovi-u-bloky'=>'U-блоки',
 'hazobetonovi-peremychky'=>'Газобетонні перемички',
];
$gas_links=[];$extra_links=[];
foreach($categories as $category_page){
    $category_term=get_term((int)(sdc_rseo_data($category_page->ID)['term']??0),'product_cat');
    if(!$category_term||is_wp_error($category_term))continue;
    if(isset($gas_groups[$category_term->slug]))$gas_links[$category_term->slug]=get_permalink($category_page);
    else $extra_links[]=['url'=>get_permalink($category_page),'label'=>sdc_rseo_catalog_label($category_page->ID)];
}
$gas_art=[];
foreach($gas_groups as $slug=>$label){
    $gas_art[$slug]=sdc_kr_packshot_url($slug);
    $credit_term=get_term_by('slug',$slug,'product_cat');
    if($gas_art[$slug]&&$credit_term&&!is_wp_error($credit_term))$GLOBALS['sdc_menu_credit_terms'][$slug]=$credit_term;
}
$gas_logo=get_template_directory_uri().'/assets/menu/brands/official/udk.webp';
$gas_phone=!empty($region['phone'])?'tel:'.$region['phone']:'';
$gas_brand_label='Газобетон UDK';
$gas_faq=[
 ['Який газобетон обрати для несучих стін?','Вибір залежить від розрахункового навантаження, міцності, товщини та теплотехнічних вимог проєкту. Марка щільності сама по собі не визначає допустиме навантаження.'],
 ['Чим відрізняються стінові та перегородкові блоки?','Стінові блоки використовують для зовнішніх і внутрішніх стін відповідно до проєкту, перегородкові — для ненесучих перегородок. Підбирайте товщину за вимогами конструкції.'],
 ['Що таке U-блок і для чого він потрібен?','U-блоки використовують як незнімну опалубку для армованих елементів. Армування, бетонування та розміри визначаються проєктом.'],
 ['Чи є доставка по Кривому Рогу?','Умови, вартість доставки та можливість самовивозу узгоджуйте з менеджером з урахуванням обсягу та адреси.'],
 ['Як дізнатися актуальну ціну?','Натисніть «Дізнатися ціну» біля потрібного товару або зателефонуйте менеджеру SDC. Ціну та наявність підтверджує менеджер.'],
];
?>
<main id="content" class="sp-wrap sdc-rseo-page sdc-gas-listing-v74 sdc-gas-root-v78" data-region-mode="multi" data-gas-root-release="81">
  <nav class="sdc-rseo-crumb" aria-label="Хлібні крихти"><a href="<?php echo esc_url(home_url('/')); ?>">Головна</a> / <a href="<?php echo esc_url($root); ?>">Кривий Ріг</a> / <span>Газобетон</span></nav>
  <div class="sdc-gas-v78-hero" data-gas-release="81">
    <div class="sdc-gas-v78-hero-copy">
      <h1>Газобетон</h1>
      <p>Газоблоки для стін, перегородок, U-блоки та перемички. Газобетон UDK, консультація та доставка по Кривому Рогу.</p>
      <div class="sdc-gas-v78-actions">
        <?php if($gas_phone): ?><a class="sdc-rseo-cta sdc-gas-v78-primary" href="<?php echo esc_url($gas_phone); ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19 19 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.8l.5 3a2 2 0 0 1-.5 2l-1.4 1.4a15 15 0 0 0 6 6l1.4-1.4a2 2 0 0 1 2-.5l3 .5a2 2 0 0 1 1.9 2.1z"/></svg> Дізнатися ціну</a><?php endif; ?>
        <a class="sdc-gas-v78-secondary" href="#sdc-local-offers">Перейти до товарів ↓</a>
      </div>
    </div>
    <div class="sdc-gas-v78-art" aria-hidden="true">
      <?php foreach(['stinovyi-hazobeton','hazobetonovi-u-bloky','hazobetonovi-peremychky'] as $slug):if(!$gas_art[$slug])continue; ?><img class="sdc-gas-v78-art-<?php echo esc_attr($slug); ?>" src="<?php echo esc_url($gas_art[$slug]); ?>" alt="" width="420" height="300" decoding="async"><?php endforeach; ?>
    </div>
    <div class="sdc-gas-v78-brand">
      <img src="<?php echo esc_url($gas_logo); ?>" alt="UDK Газобетон" width="180" height="96" decoding="async">
      <div class="sdc-gas-v78-brand-note"><span aria-hidden="true">✓</span><strong>Газобетон UDK<br>у Кривому Розі</strong></div>
    </div>
  </div>
  <nav id="sdc-local-categories" class="sdc-gas-v78-categories" aria-label="Види газобетону">
    <?php foreach($gas_groups as $slug=>$label):if(empty($gas_links[$slug]))continue; ?><a href="<?php echo esc_url($gas_links[$slug]); ?>" data-gas-root-category="<?php echo esc_attr($slug); ?>"><?php if($gas_art[$slug]): ?><img src="<?php echo esc_url($gas_art[$slug]); ?>" alt="" width="120" height="88" decoding="async"><?php endif; ?><strong><?php echo esc_html($label); ?></strong><span aria-hidden="true">›</span></a><?php endforeach; ?>
  </nav>
  <div class="sdc-gas-v74-quick sdc-gas-v78-quick" data-gas-quick hidden aria-label="Швидкий підбір">
    <strong>Швидкий підбір:</strong><button type="button" data-gas-all aria-pressed="true">Усі товари</button>
    <?php foreach(['density','thickness'] as $key):foreach($gas_listing['options'][$key] as $value): ?><button type="button" data-gas-key="<?php echo esc_attr($key); ?>" data-gas-value="<?php echo esc_attr($value); ?>" aria-pressed="false"><?php echo esc_html($value); ?></button><?php endforeach;endforeach; ?>
  </div>
  <?php require get_template_directory().'/partials/gas-listing-v74-products.php'; ?>
  <?php require get_template_directory().'/partials/gas-calculator-v80.php'; ?>
  <section class="sdc-gas-v78-benefits" aria-label="Переваги газобетону UDK">
    <div class="sdc-gas-v78-benefits-logo"><img src="<?php echo esc_url($gas_logo); ?>" alt="UDK" width="160" height="90" loading="lazy" decoding="async"></div>
    <div class="sdc-gas-v78-benefits-body"><h2>Чому обирають газобетон UDK</h2><div class="sdc-gas-v78-benefits-grid">
      <?php foreach([
          ['M12 3 21 8v8l-9 5-9-5V8zM3 8l9 5 9-5M12 13v8','Точна геометрія'],
          ['M20 3C10 3 4 10 4 20c10 0 16-6 16-17zM4 20 15 9M9 15h5','Мала вага'],
          ['M10 14V5a2 2 0 0 1 4 0v9a5 5 0 1 1-4 0zM12 10v7','Теплоізоляційні властивості'],
          ['M2 16h20v5H2zM2 9h20v7H2zM7 9V4h10v5M12 9v7M7 16v5M17 16v5','Зручність кладки']
        ] as [$path,$label]): ?><div><svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr($path); ?>"/></svg><strong><?php echo esc_html($label); ?></strong></div><?php endforeach; ?>
    </div></div>
  </section>
  <section id="sdc-local-about" class="sdc-gas-v78-about">
    <img src="<?php echo esc_url(get_template_directory_uri().'/gazobeton-v2.webp'); ?>" alt="Газобетонні блоки" width="560" height="320" loading="lazy" decoding="async">
    <div><h2>Що таке газобетон і де він застосовується</h2><p>Газобетон — пористий стіновий матеріал. Його використовують для кладки зовнішніх і внутрішніх стін та перегородок. Щільність, міцність, товщину та тип блока підбирають відповідно до проєкту будівництва.</p>
      <ul><li>Стіни будинків і котеджів</li><li>Гаражі та господарські будівлі</li><li>Внутрішні перегородки</li><li>Комерційні будівлі за проєктом</li></ul>
    </div>
  </section>
  <?php require get_template_directory().'/partials/gas-root-seo-v79.php'; ?>
  <section class="sdc-gas-v78-faq"><h2>Поширені запитання про газобетон</h2><div><?php foreach($gas_faq as [$question,$answer]): ?><details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details><?php endforeach; ?></div></section>
  <div id="sdc-local-delivery" class="sdc-gas-v78-delivery"><h2>Доставка та консультація</h2><p><?php echo esc_html($d['delivery']?:'Умови доставки та самовивозу погоджуйте з менеджером SDC.'); ?></p><?php if($gas_phone): ?><a class="sdc-rseo-cta" href="<?php echo esc_url($gas_phone); ?>">Дізнатися ціну · <?php echo esc_html($region['phone_label']??$region['phone']); ?></a><?php endif; ?></div>
  <?php if(trim((string)get_post_field('post_content',$id))!==''): ?><div class="sdc-rseo-content"><?php the_content(); ?></div><?php endif; ?>
  <?php if($extra_links): ?><nav class="sdc-gas-v78-extra" aria-label="Інші категорії будівельних блоків"><?php foreach($extra_links as $link): ?><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a><?php endforeach; ?></nav><?php endif; ?>
  <?php $national=get_term_link($term,'product_cat');if(!is_wp_error($national)): ?><p class="sdc-gas-v78-extra"><a href="<?php echo esc_url($national); ?>">Загальноукраїнський каталог категорії →</a></p><?php endif; ?>
</main>
