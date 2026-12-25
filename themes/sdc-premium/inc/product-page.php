<?php
defined('ABSPATH') || exit;
/* SDC V31 — classic WooCommerce hooks, no replacement cart or variation logic. */
function sdc_pdp_current(): ?WC_Product {
    global $product;
    return $product instanceof WC_Product ? $product : null;
}
function sdc_pdp_enabled($p): bool {
    if(!$p instanceof WC_Product)return false;
    $host=rtrim(home_url('/'),'/');
    if((string)get_option('blog_public')!=='0')return false;
    // Reuse the approved quote layout for real unpriced KR gas products when imported.
    if(function_exists('sdc_gas_legacy_preview_allowed_v75')&&sdc_gas_legacy_preview_allowed_v75()&&$p->is_type('simple')&&$p->get_price()===''&&isset(sdc_region_product_summary($p)['kr'])){
        foreach($p->get_category_ids() as $id){
            $t=get_term($id,'product_cat');
            if($t&&!is_wp_error($t)&&in_array($t->slug,['gazobeton','stinovyi-hazobeton','perehorodkovyi-hazobeton','hazobetonovi-u-bloky','hazobetonovi-peremychky'],true))return true;
        }
    }
    if(in_array($host,['https://www.sdc-dev.mrseo.com.ua','http://127.0.0.1:8080'],true)&&$p->get_sku()==='SDC-PILOT-BRICK-M100'&&sdc_is_quote_pilot($p))return true;
    return rtrim(home_url('/'),'/')==='http://127.0.0.1:8080' && (string)get_option('blog_public')==='0' && $p->get_sku()==='LOCAL-V31-ONLY';
}
function sdc_pdp_quote(WC_Product $p): bool {
    return (sdc_is_quote_pilot($p) && !sdc_m100_test_purchase($p)) || ($p->is_type('simple') && $p->get_price()==='');
}
function sdc_pdp_specs(WC_Product $p): array {
    $out=[];
    $priority=['pa_brand','pa_strength','pa_brick-body','pa_format','pa_color','pa_thickness','pa_size','pa_material','pa_country'];
    $attrs=$p->get_attributes();
    uksort($attrs,static function($a,$b)use($priority){
        $x=array_search($a,$priority,true);$y=array_search($b,$priority,true);
        return ($x===false?100:$x)<=>($y===false?100:$y);
    });
    foreach($attrs as $attr){
        if(!$attr instanceof WC_Product_Attribute||!$attr->get_visible())continue;
        $value=trim(wp_strip_all_tags($p->get_attribute($attr->get_name())));
        if($value!=='')$out[]=[wc_attribute_label($attr->get_name(),$p),$value];
        if(count($out)>=6)break;
    }
    return $out;
}
function sdc_pdp_brick(WC_Product $p): bool {
    foreach($p->get_category_ids() as $id){
        $term=get_term($id,'product_cat');
        if(!$term||is_wp_error($term))continue;
        if($term->slug==='cegla')return true;
        foreach(get_ancestors($id,'product_cat','taxonomy') as $ancestor){
            $t=get_term($ancestor,'product_cat');
            if($t&&!is_wp_error($t)&&$t->slug==='cegla')return true;
        }
    }
    return false;
}
function sdc_pdp_heading(): void {
    $p=sdc_pdp_current();if(!$p)return;
    $sku=sdc_is_quote_pilot($p)?$p->get_meta('_sdc_pilot_source_sku',true):$p->get_sku();
    echo '<header class="sdc-pdp-heading" data-pdp-heading>';
    woocommerce_template_single_title();
    if($sku!=='')echo '<p class="sdc-pdp-code">'.esc_html(sprintf(__('Артикул: %s','sdc-premium'),$sku)).'</p>';
    echo '</header>';
}
function sdc_pdp_quick_specs(): void {
    $p=sdc_pdp_current();if(!$p)return;
    $rows=sdc_pdp_specs($p);
    sdc_pdp_specs_markup($rows,$p);
}
function sdc_pdp_specs_markup(array $rows,?WC_Product $p=null): void {
    if(!$rows)return;
    echo '<section class="sdc-pdp-specs" aria-label="'.esc_attr__('Основні характеристики','sdc-premium').'"><h2>'.esc_html__('Основні характеристики','sdc-premium').'</h2><dl>';
    foreach($rows as [$label,$value]){
        if($label==='Формат')$value=preg_replace('/\s*[хx×]\s*/u',' × ',$value).' мм';
        echo '<div><dt>'.esc_html($label).'</dt><dd>'.esc_html($value);
        if($p&&$label==='Бренд'&&sdc_is_quote_pilot($p)&&$p->get_attribute('pa_brand')==='Кировоград №1'){
            $file='/assets/menu/brands/official/kirovohrad.webp';
            if(is_file(get_template_directory().$file))echo '<img class="sdc-pdp-brand-mark" src="'.esc_url(get_template_directory_uri().$file).'" alt="'.esc_attr__('Кіровоград №1 — архівний знак виробника','sdc-premium').'" width="42" height="30">';
        }
        echo '</dd></div>';
    }
    echo '</dl>';
    echo '<a class="sdc-pdp-detail-link" href="#tab-additional_information">'.esc_html__('Усі характеристики','sdc-premium').' <span aria-hidden="true">↓</span></a></section>';
}
function sdc_pdp_phone_button(bool $primary=false,?array $contact=null,string $label=''): void {
    if($contact!==null&&empty($contact['phone']))return;
    $phone=$contact['phone']??'+380675644002';$phone_label=$contact['phone_label']??($contact===null?'067 564 40 02':$phone);
    $label=$label!==''?$label:__('Зателефонувати','sdc-premium');
    echo '<a class="'.($primary?'button alt sdc-pdp-primary':'sdc-pdp-call'). ' sdc-pdp-phone-cta" data-pdp-phone href="'.esc_url('tel:'.$phone).'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-5.5-5.5 18 18 0 0 1-2.8-7.9A2 2 0 0 1 5.6 3h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 2l-1.3 1.3a14 14 0 0 0 5.5 5.5l1.3-1.3a2 2 0 0 1 2-.6l3 .5a2 2 0 0 1 1 1.8z"/></svg><span class="sdc-pdp-phone-label"><strong>'.esc_html($label).'</strong><span data-pdp-phone-number>'.esc_html($phone_label).'</span></span></a>';
}
function sdc_pdp_quote_action(): void {
    $p=sdc_pdp_current();if(!$p||!sdc_pdp_quote($p))return;
    echo '<div class="sdc-pdp-quote"><p class="sdc-pdp-stock-note">'.esc_html__('Зателефонуйте, щоб уточнити ціну, наявність та оформити замовлення.','sdc-premium').'</p>';
    sdc_pdp_phone_button(true);
    if(sdc_pdp_brick($p))echo '<a class="sdc-pdp-calc-jump" href="#sdc-pdp-calculator">'.esc_html__('Розрахувати кількість','sdc-premium').' <span aria-hidden="true">↓</span></a>';
    echo '</div>';
}
function sdc_pdp_calculator(): void {
    $p=sdc_pdp_current();if(!$p||!sdc_pdp_brick($p)||!$p->is_type('simple'))return;
    $rate=$p->get_meta('_sdc_units_per_m2',true);
    $rate=is_numeric($rate)&&$rate>0&&$rate<=10000?(string)$rate:'';
    $per=$p->get_meta('_sdc_units_per_pallet',true);
    $per=is_numeric($per)&&$per>0&&floor((float)$per)==(float)$per?(int)$per:0;
    $canCart=!sdc_pdp_quote($p)&&$p->is_purchasable()&&$p->is_in_stock()&&!$p->is_sold_individually()&&($p->get_meta('_sdc_sale_unit',true)==='piece'||sdc_m100_test_purchase($p));
    ?>
    <?php $quote=sdc_pdp_quote($p)||sdc_m100_test_purchase($p); ?>
    <?php if($quote): ?>
    <section id="sdc-pdp-calculator" class="sdc-pdp-calc" data-pdp-calc data-pallet="<?php echo esc_attr((string)$per); ?>" aria-labelledby="sdc-calc-heading">
      <div class="sdc-pdp-calc-heading"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 6h8M8 10h2m4 0h2M8 14h2m4 0h2M8 18h2m4 0h2"/></svg><div><h2 id="sdc-calc-heading"><?php esc_html_e('Розрахунок кількості цегли','sdc-premium'); ?></h2><p><?php esc_html_e('Оцініть потребу в матеріалі для проєкту.','sdc-premium'); ?></p></div></div>
    <?php else: ?>
    <details id="sdc-pdp-calculator" class="sdc-pdp-calc" data-pdp-calc data-pallet="<?php echo esc_attr((string)$per); ?>">
      <summary><?php esc_html_e('Розрахувати кількість цегли','sdc-premium'); ?><span aria-hidden="true">+</span></summary>
    <?php endif; ?>
      <div class="sdc-pdp-calc-body">
        <p><?php esc_html_e('Вкажіть чисту площу кладки та витрату за вашим проєктом. Результат орієнтовний.','sdc-premium'); ?></p>
        <div class="sdc-pdp-calc-fields">
          <label><?php esc_html_e('Площа, м²','sdc-premium'); ?><input data-pdp-area type="number" min="0.01" max="100000" step="any" inputmode="decimal" placeholder="10"></label>
          <label><?php esc_html_e('Витрата, шт./м²','sdc-premium'); ?><input data-pdp-rate type="number" min="0.01" max="10000" step="any" inputmode="decimal" value="<?php echo esc_attr($rate); ?>" placeholder="<?php esc_attr_e('За проєктом','sdc-premium'); ?>"></label>
          <label><?php esc_html_e('Запас, %','sdc-premium'); ?><input data-pdp-reserve type="number" min="0" max="50" step="any" value="5" inputmode="decimal"></label>
        </div>
        <p class="sdc-pdp-calc-result" data-pdp-result aria-live="polite"><?php esc_html_e('Введіть площу та витрату для розрахунку.','sdc-premium'); ?></p>
        <?php if($canCart): ?><button type="button" class="button" data-pdp-apply disabled><?php esc_html_e('Перенести кількість у кошик','sdc-premium'); ?></button><?php endif; ?>
        <noscript><?php esc_html_e('Для калькулятора потрібен JavaScript.','sdc-premium'); ?></noscript>
      </div>
    <?php if($quote): ?></section><?php else: ?></details><?php endif; ?>
    <?php
}
function sdc_pdp_why_sdc(): void {
    $items=[
        ['M5 2h14v20H5zM8 6h8M8 10h2m4 0h2M8 14h2m4 0h2M8 18h2m4 0h2','Допомагаємо розрахувати кількість','Щоб ви замовили оптимальний обсяг матеріалу.'],
        ['M2 4h13v13H2zM15 8h4l3 5v4h-7M2 17h2m4 0h8m4 0h2','Доставка по Кривому Рогу та області','Підберемо зручний варіант відвантаження.'],
        ['M3 6h17m-4-4 4 4-4 4M21 18H4m4-4-4 4 4 4','Підбір аналогів під бюджет','Запропонуємо відповідні заміни за потреби.'],
        ['M3 4h18v12H9l-6 5zM7 8h10M7 12h7','Консультація перед замовленням','Допоможемо з вибором та комплектацією.'],
    ];
    echo '<section class="sdc-pdp-why"><h2>'.esc_html__('Чому купують в SDC','sdc-premium').'</h2><ul>';
    foreach($items as $i=>[$path,$title,$desc]){
        echo '<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.esc_attr($path).'"/>';
        if($i===1)echo '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>';
        echo '</svg><div><strong>'.esc_html($title).'</strong><p>'.esc_html($desc).'</p></div></li>';
    }
    echo '</ul></section>';
}
function sdc_pdp_service_summary(string $delivery_url=''): void {
    echo '<section class="sdc-pdp-service"><div class="sdc-pdp-service-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2 4h13v13H2zM15 8h4l3 5v4h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/></svg><div><h2>'.esc_html__('Доставка на об’єкт','sdc-premium').'</h2><p>'.esc_html__('Розрахунок за обсягом, вагою та адресою.','sdc-premium').'</p></div></div><div class="sdc-pdp-service-row"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 7 9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4m-9 4v10"/></svg><div><h2>'.esc_html__('Самовивіз та розвантаження','sdc-premium').'</h2><p>'.esc_html__('Умови уточнюйте у менеджера.','sdc-premium').'</p></div></div><a href="'.esc_url($delivery_url?:home_url('/').'#sp-delivery').'">'.esc_html__('Умови та контакти SDC','sdc-premium').' →</a></section>';
}
add_action('wp',static function(){
    if(!function_exists('is_product')||!is_product()||!sdc_pdp_enabled(wc_get_product(get_queried_object_id())))return;
    remove_action('woocommerce_single_product_summary','woocommerce_template_single_title',5);
    if(!sdc_pdp_quote(wc_get_product(get_queried_object_id()))&&!sdc_m100_test_purchase(wc_get_product(get_queried_object_id())))add_action('woocommerce_before_single_product_summary','sdc_pdp_heading',3);
    $p=wc_get_product(get_queried_object_id());
    if(sdc_pdp_quote($p)||sdc_m100_test_purchase($p)){
        if(sdc_pdp_quote($p)&&!sdc_m100_test_purchase($p))remove_action('woocommerce_single_product_summary','woocommerce_template_single_add_to_cart',30);
        add_action('woocommerce_single_product_summary',static function(){echo '<div class="sdc-pdp-buy"><div class="sdc-pdp-order">';},6);
        if(sdc_m100_test_purchase($p)){
            remove_action('woocommerce_single_product_summary','woocommerce_template_single_add_to_cart',30);
            add_action('woocommerce_single_product_summary',static function(){
                echo '<p class="sdc-pdp-test-label">Тестова ціна за 1 шт. · Не є реальною пропозицією</p>';
            },11);
            add_action('woocommerce_single_product_summary','woocommerce_template_single_add_to_cart',12);
            add_action('woocommerce_single_product_summary',static function(){sdc_pdp_phone_button();},12);
        }else add_action('woocommerce_single_product_summary','sdc_pdp_quote_action',12);
        add_action('woocommerce_single_product_summary','sdc_pdp_service_summary',13);
        add_action('woocommerce_single_product_summary',static function(){echo '</div>';sdc_pdp_why_sdc();echo '</div><div class="sdc-pdp-facts">';},15);
        add_action('woocommerce_single_product_summary','sdc_pdp_heading',15);
        add_action('woocommerce_single_product_summary','sdc_pdp_quick_specs',24);
        add_action('woocommerce_single_product_summary',static function(){echo '</div>';},25);
    }else{
        add_action('woocommerce_single_product_summary','sdc_pdp_quick_specs',16);
        add_action('woocommerce_single_product_summary',static function(){sdc_pdp_phone_button();},31);
        add_action('woocommerce_single_product_summary','sdc_pdp_service_summary',35);
    }
    add_action('woocommerce_single_product_summary','sdc_pdp_calculator',32);
    if($p&&sdc_is_quote_pilot($p)){
        remove_action('woocommerce_single_product_summary','woocommerce_template_single_meta',40);
        add_action('woocommerce_single_product_summary',static function(){
            $p=sdc_pdp_current();if($p)echo '<div class="product_meta">'.wp_kses_post(wc_get_product_category_list($p->get_id(),', ','<span class="posted_in">'.esc_html__('Категорія: ','sdc-premium'),'</span>')).'</div>';
        },40);
    }
});
add_action('wp_enqueue_scripts',static function(){
    if(!function_exists('is_product')||!is_product()||!sdc_pdp_enabled(wc_get_product(get_queried_object_id())))return;
    $d=get_template_directory();$u=get_template_directory_uri();
    wp_enqueue_style('sdc-product-page',$u.'/assets/product-page.css',['sdc-inner-store'],substr(hash_file('sha256',$d.'/assets/product-page.css'),0,16));
    wp_enqueue_script('sdc-product-page',$u.'/assets/product-page.js',[],substr(hash_file('sha256',$d.'/assets/product-page.js'),0,16),true);
},40);
add_filter('woocommerce_structured_data_product',static function($markup,$p){
    if(!sdc_pdp_enabled($p))return $markup;
    if(sdc_pdp_quote($p)||sdc_m100_test_purchase($p))unset($markup['offers']);
    if(sdc_is_quote_pilot($p)){
        $sku=$p->get_meta('_sdc_pilot_source_sku',true);
        if($sku!=='')$markup['sku']=$sku;else unset($markup['sku']);
    }
    $brand=trim(wp_strip_all_tags($p->get_attribute('pa_brand')));
    if($brand!==''&&!str_contains($brand,',' )&&empty($markup['brand']))$markup['brand']=['@type'=>'Brand','name'=>$brand];
    return $markup;
},20,2);

/* Staging-only convenience URL. Redirect to the product's native permalink. */
add_action('template_redirect',static function(){
    if(rtrim(home_url('/'),'/')!=='https://www.sdc-dev.mrseo.com.ua'||(string)get_option('blog_public')!=='0')return;
    if(!isset($_GET['sdc_preview'])||!is_string($_GET['sdc_preview'])||$_GET['sdc_preview']!=='m100')return;
    $id=wc_get_product_id_by_sku('SDC-PILOT-BRICK-M100');
    $p=$id?wc_get_product($id):null;
    if(!$p||!sdc_pdp_enabled($p)||$p->get_status()!=='publish'){wp_die(esc_html__('Тестовий товар ще не опубліковано.','sdc-premium'),'', ['response'=>404]);}
    nocache_headers();wp_safe_redirect(get_permalink($id),302);exit;
},1);

add_filter('body_class',static function($classes){
    if(!function_exists('is_product')||!is_product())return $classes;
    $p=wc_get_product(get_queried_object_id());
    if(sdc_pdp_enabled($p)){
        $classes[]='sdc-pdp-v32';
        if(sdc_pdp_quote($p)||sdc_m100_test_purchase($p)){$classes[]='sdc-pdp-quote-mode';$classes[]='sdc-pdp-v33';}
        if(sdc_m100_test_purchase($p))$classes[]='sdc-pdp-test-purchase';
    }
    return $classes;
});

/* Keep labels in the storefront language even in an English fixture. */
add_filter('woocommerce_product_tabs',static function($tabs){
    if(!function_exists('is_product')||!is_product()||!sdc_pdp_enabled(wc_get_product(get_queried_object_id())))return $tabs;
    if(isset($tabs['description']))$tabs['description']['title']=__('Опис','sdc-premium');
    if(isset($tabs['additional_information']))$tabs['additional_information']['title']=__('Характеристики','sdc-premium');
    if(isset($tabs['reviews'])){$p=wc_get_product(get_queried_object_id());$tabs['reviews']['title']=sprintf(__('Відгуки (%d)','sdc-premium'),$p->get_review_count());}
    return $tabs;
},99);
add_filter('woocommerce_product_description_heading',static fn($heading)=>function_exists('is_product')&&is_product()&&sdc_pdp_enabled(wc_get_product(get_queried_object_id()))?__('Опис товару','sdc-premium'):$heading);
add_filter('woocommerce_product_additional_information_heading',static fn($heading)=>function_exists('is_product')&&is_product()&&sdc_pdp_enabled(wc_get_product(get_queried_object_id()))?__('Характеристики товару','sdc-premium'):$heading);
add_filter('woocommerce_product_related_products_heading',static fn($heading)=>function_exists('is_product')&&is_product()&&sdc_pdp_enabled(wc_get_product(get_queried_object_id()))?__('Схожі товари','sdc-premium'):$heading);

/* Keep native WooCommerce cart logic: only change the visible label for the enabled, purchasable simple product. */
add_filter('woocommerce_product_single_add_to_cart_text',static function($text,$p){
    return sdc_pdp_enabled($p)&&!sdc_pdp_quote($p)&&$p->is_type('simple')&&$p->is_purchasable()&&$p->is_in_stock()?__('Купити','sdc-premium'):$text;
},20,2);
