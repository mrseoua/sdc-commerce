<?php
defined('ABSPATH') || exit;
/* V55: existing Kryvyi Rih storefront directions, mapped to existing national taxonomy.
 * Source: https://sdc.kr.ua/ (catalog and contacts, checked 2026-12-15).
 * Directions are not a claim of stock; product listings still require warehouse assignments.
 */
function sdc_v55_kr_directions(): array {
    return [
      'gazobeton'=>['Газобетон','gazobeton-v2.webp','Стінові матеріали'],
      'cegla'=>['Цегла','cegla.webp','Кладка та фасад'],
      'trotuarna-plytka'=>['Тротуарна плитка','trotuarna-plytka-v2.webp','Благоустрій'],
      'pokrivlia'=>['Покрівля','pokrivlia.webp','Дах будинку'],
      'profnastyl'=>['Профнастил','profnastyl-ta-shtakhetnyk.webp','Огородження та покриття'],
      'shtakhetnyk'=>['Штахетник','profnastyl-ta-shtakhetnyk.webp','Огорожі'],
      'hipsokarton'=>['Гіпсокартон','hipsokarton-ta-lystovi-materialy.webp','Внутрішні роботи'],
      'osb-plyty'=>['OSB плити','hipsokarton-ta-lystovi-materialy.webp','Листові матеріали'],
      'cement'=>['Цемент','cement.webp','Основи будівництва'],
      'budivelni-sumishi'=>['Будівельні суміші','budivelni-sumishi.webp','Ремонт та оздоблення'],
      'uteplennia'=>['Утеплення та ізоляція','uteplennia-v2.webp','Теплоізоляція'],
      'materialy-dlia-pechei-ta-kaminiv'=>['Матеріали для печей та камінів','materialy-dlia-pechei-ta-kaminiv.webp','Термостійкі матеріали'],
      'armatura'=>['Композитна арматура та сітка','kompozytna-armatura.webp','Армування'],
      'lakofarbovi-materialy'=>['Лакофарбові матеріали','lakofarbovi-materialy.webp','Фарбування'],
    ];
}
function sdc_v55_kr_home(): bool {
    $d=sdc_rseo_current();
    return ($d['region']??'')==='kr'&&empty($d['term'])&&sdc_rseo_layout('kr')['mode']==='multi';
}
function sdc_v55_kr_seed(): bool {
    $root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
    if(get_post_status($root)!=='publish')return false;
    $d=sdc_rseo_data($root);
    if(($d['mode']??'multi')==='single')return false;
    $defaults=[
      'title'=>'Будматеріали Кривий Ріг — будівельний магазин SDC',
      'description'=>'Будівельні матеріали у Кривому Розі: газобетон, цегла, покрівля, суміші та плитка. Доставка на об’єкт, консультація, самовивіз з вул. Бикова, 10.',
      'delivery'=>'Узгодьте з менеджером адресу об’єкта, обсяг матеріалів, вартість доставки та умови розвантаження. Самовивіз — після підтвердження замовлення.',
      'address'=>'м. Кривий Ріг, вул. Бикова, 10',
      'email'=>'sdc.kr.ua@gmail.com',
    ];
    foreach($defaults as $k=>$v)if(empty($d[$k]))$d[$k]=$v;
    update_post_meta($root,'_sdc_rseo',$d);
    if(trim((string)get_post_field('post_content',$root))===''){
        wp_update_post(['ID'=>$root,'post_content'=>'<p>Плануєте будівництво будинку, ремонт квартири чи облаштування подвір’я у Кривому Розі? У регіональному каталозі SDC можна обрати напрям робіт, порівняти характеристики матеріалів та обговорити комплектацію з менеджером.</p><p>Для стін і перегородок розгляньте газобетон та цеглу, для фасаду — утеплення і суміші, для ділянки — тротуарну плитку. Перед замовленням підготуйте розміри, потрібну кількість і адресу доставки: це допоможе уточнити пропозицію та організувати отримання матеріалів.</p>']);
    }
    $complete=true;
    foreach(sdc_v55_kr_directions() as $slug=>[$name,$image,$label]){
        $term=get_term_by('slug',$slug,'product_cat');
        if(!$term){$complete=false;continue;}
        $id=sdc_rseo_create('kr',$slug,$name.' у Кривому Розі',(int)$term->term_id,$root,'publish');
        // Preserve prior page edits; fill only missing metadata. No automatic index approval.
        $row=sdc_rseo_data($id);
        if(empty($row['title']))$row['title']=$name.' — Кривий Ріг | SDC';
        if(empty($row['description']))$row['description']=$name.' у Кривому Розі. Уточніть доступні товари, характеристики, умови замовлення та доставки у менеджера SDC.';
        update_post_meta($id,'_sdc_rseo',$row);
    }
    return $complete;
}
add_filter('template_include',static function($template){
    return sdc_v55_kr_home()?get_template_directory().'/regional-home-v55.php':$template;
},100);
add_action('wp_enqueue_scripts',static function(){
    if(!sdc_v55_kr_home())return;
    $path='/assets/region-home-v55.css';
    wp_enqueue_style('sdc-region-home-v55',get_template_directory_uri().$path,['sdc-region-seo'],substr(hash_file('sha256',get_template_directory().$path),0,16));
},65);
add_action('admin_init',static function(){
    if(!current_user_can('manage_woocommerce')||!current_user_can('publish_pages')||!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||get_option('sdc_v55_kr_seeded')==='yes')return;
    if(!add_option('sdc_v55_kr_lock',time(),'','no'))return;
    try{if(sdc_v55_kr_seed())update_option('sdc_v55_kr_seeded','yes',false);}
    catch(Throwable $e){update_option('sdc_v55_kr_error',sanitize_text_field($e->getMessage()),false);}
    finally{delete_option('sdc_v55_kr_lock');}
},40);
