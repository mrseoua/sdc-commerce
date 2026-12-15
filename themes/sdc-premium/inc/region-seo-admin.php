<?php
defined('ABSPATH') || exit;
function sdc_rseo_create(string $region,string $slug,string $title,int $term=0,int $parent=0,string $status='draft'): int {
    $r=sdc_regions()[$region]??null;
    if(!$r||$region==='ua'||!empty($r['preview'])||!sdc_latin_slug_valid($slug)||strlen($slug)>80||!in_array($status,['draft','publish'],true))throw new RuntimeException('Некоректний регіон або URL.');
    if($term){
        $t=get_term($term,'product_cat');$d=sdc_rseo_data($parent);
        if(($d['mode']??'multi')==='single'||sdc_rseo_layout($region)['mode']==='single')throw new RuntimeException('У спеціалізованому регіоні категорії не створюються. Спочатку змініть формат головної.');
        if(!$t||is_wp_error($t)||($d['region']??'')!==$region||get_post_status($parent)!=='publish')throw new RuntimeException('Спочатку опублікуйте регіональну головну.');
    }elseif($parent)throw new RuntimeException('Некоректна ієрархія.');
    $existing=get_posts(['post_type'=>'page','post_status'=>['publish','draft','pending','private','future'],'numberposts'=>-1,'meta_key'=>'_sdc_rseo']);
    foreach($existing as $p){
        $d=sdc_rseo_data($p->ID);
        if(($d['region']??'')===$region&&(int)($d['term']??0)===$term)return (int)$p->ID;
    }
    $path=$parent?get_page_uri($parent).'/'.$slug:$slug;
    if(get_page_by_path($path)||wp_unique_post_slug($slug,0,'publish','page',$parent)!==$slug)throw new RuntimeException('URL вже використовується. Існуючу сторінку не змінено.');
    $id=wp_insert_post(['post_type'=>'page','post_status'=>$status,'post_title'=>$title,'post_name'=>$slug,'post_parent'=>$parent,'meta_input'=>['_sdc_rseo'=>['region'=>$region,'term'=>$term,'title'=>'','description'=>'','delivery'=>'','approved'=>false]]],true);
    if(is_wp_error($id))throw new RuntimeException($id->get_error_message());
    if(get_post_field('post_name',$id)!==$slug)throw new RuntimeException('Неочікуваний slug. Перевірте нову чернетку.');
    return (int)$id;
}
add_action('admin_menu',static function(){
    add_submenu_page('woocommerce','Регіональне SEO','Регіональне SEO','manage_woocommerce','sdc-region-seo','sdc_rseo_admin');
});
function sdc_rseo_admin(): void {
    if(!current_user_can('manage_woocommerce')||!current_user_can('edit_pages'))return;
    if(isset($_POST['sdc_rseo_create'])){
        check_admin_referer('sdc_rseo_create');
        try{
            $region=sanitize_key((string)($_POST['region']??''));
            $term=absint($_POST['term']??0);
            $slug=sanitize_text_field(wp_unslash((string)($_POST['slug']??'')));
            $title=sanitize_text_field(wp_unslash((string)($_POST['title']??'')));
            if(!$title)throw new RuntimeException('Заповніть H1.');
            $parent=$term?sdc_rseo_find($region):0;
            $id=sdc_rseo_create($region,$slug,$title,$term,$parent);
            echo '<div class="notice notice-success"><p><a href="'.esc_url(get_edit_post_link($id)).'">Відкрити сторінку для редагування</a></p></div>';
        }catch(Throwable $e){echo '<div class="notice notice-error"><p>'.esc_html($e->getMessage()).'</p></div>';}
    }
    echo '<div class="wrap"><h1>Регіональне SEO SDC</h1><p>Окремі сторінки міст і категорій. Немає дублювання товарів. Індексація дозволяється тільки після заповнення локального контенту, умов доставки, перевірки асортименту та ручного погодження. Тестовий сайт завжди noindex.</p><p>Створіть регіональну головну та оберіть формат у її налаштуваннях: багатокатегорійний магазин або спеціалізована вітрина одного напряму. Дочірні категорії потрібні лише для багатокатегорійного магазину. Товари підтягуються з явно призначених складів у розділі «Запаси».</p><form method="post">';
    wp_nonce_field('sdc_rseo_create');
    echo '<p><label>Регіон <select name="region">';
    foreach(sdc_regions() as $id=>$r)if($id!=='ua'&&empty($r['preview']))echo '<option value="'.esc_attr($id).'">'.esc_html($r['label']).'</option>';
    echo '</select></label> <label>Категорія ';
    wp_dropdown_categories(['taxonomy'=>'product_cat','hide_empty'=>false,'name'=>'term','show_option_none'=>'Головна міста','option_none_value'=>0,'hierarchical'=>true]);
    echo '</label></p><p><label>Slug <input required name="slug" placeholder="kryvyi-rih" pattern="[a-z0-9]+(-[a-z0-9]+)*"></label> <label>H1 <input required name="title" class="regular-text"></label></p>';
    submit_button('Створити чернетку','primary','sdc_rseo_create');echo '</form><h2>Регіональні сторінки</h2><table class="widefat striped"><thead><tr><th>Сторінка</th><th>URL</th><th>Стан</th><th>Готовність до індексації</th></tr></thead><tbody>';
    $pages=get_posts(['post_type'=>'page','post_status'=>['publish','draft','pending','private'],'numberposts'=>-1,'meta_key'=>'_sdc_rseo']);
    foreach($pages as $p){
        echo '<tr><td><a href="'.esc_url(get_edit_post_link($p->ID)).'">'.esc_html($p->post_title).'</a></td><td><a href="'.esc_url(get_permalink($p)).'">'.esc_html(get_page_uri($p)).'</a></td><td>'.esc_html($p->post_status).'</td><td>'.(sdc_rseo_ready($p->ID)?'Готова (залежить від видимості сайту)':'noindex — потрібне підтвердження').'</td></tr>';
    }
    echo '</tbody></table></div>';
}
add_action('add_meta_boxes_page',static function($post){
    if(!sdc_rseo_data((int)$post->ID)||!current_user_can('manage_woocommerce'))return;
    add_meta_box('sdc-rseo','Регіональне SEO SDC',static function($p){
        $d=sdc_rseo_data((int)$p->ID);wp_nonce_field('sdc_rseo_edit','sdc_rseo_nonce');
        echo '<p>Регіон: '.esc_html($d['region']).' · ID категорії: '.(int)$d['term'].'</p><p>H1 — заголовок сторінки. Основний локальний контент редагуйте у редакторі WordPress.</p>';
        if(empty($d['term'])){
            echo '<h3>Формат регіональної вітрини</h3><p><label>Формат <select name="sdc_rseo[mode]"><option value="multi" '.selected($d['mode']??'multi','multi',false).'>Магазин з власними категоріями</option><option value="single" '.selected($d['mode']??'multi','single',false).'>Спеціалізована вітрина одного напряму</option></select></label></p>';
            echo '<p><label>Основний напрям (лише для спеціалізованої вітрини) ';
            wp_dropdown_categories(['taxonomy'=>'product_cat','hide_empty'=>false,'name'=>'sdc_rseo[focus_term]','id'=>'sdc-rseo-focus-term','show_option_none'=>'Оберіть напрям','option_none_value'=>0,'hierarchical'=>true,'selected'=>(int)($d['focus_term']??0)]);
            echo '</label></p><p>Спеціалізована головна показує тільки товари вибраного напряму з призначених складів регіону, без загального мегаменю та плиток категорій. Раніше створені дочірні сторінки залишаються збереженими, але не індексуються і не відображаються у навігації. Змінюйте формат лише після перевірки SEO-адрес. Зображення запису — банер регіону.</p>';
        }
        foreach(['title'=>'SEO Title','description'=>'Meta Description','delivery'=>'Локальні умови доставки / самовивозу (фактичні)'] as $key=>$label){
            echo '<p><label>'.esc_html($label).'<br><textarea name="sdc_rseo['.esc_attr($key).']" rows="'.($key==='delivery'?4:2).'" style="width:100%">'.esc_textarea($d[$key]??'').'</textarea></label></p>';
        }
        echo '<p><label><input type="checkbox" name="sdc_rseo[approved]" value="1" '.checked(!empty($d['approved']),true,false).'> Перевірено фактичний асортимент, локальний контент і умови. Дозволити індексацію, коли виконані всі умови.</label></p>';
        echo '<p>Поточний стан: '.(sdc_rseo_ready($p->ID)?'готова':'noindex / не готова').'</p>';
    },'page','normal','high');
});
add_action('save_post_page',static function($id,$post){
    $d=sdc_rseo_data((int)$id);
    if(!$d||wp_is_post_revision($id)||wp_is_post_autosave($id)||!current_user_can('manage_woocommerce')||!current_user_can('edit_post',$id)||!isset($_POST['sdc_rseo_nonce'])||!is_string($_POST['sdc_rseo_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sdc_rseo_nonce'])),'sdc_rseo_edit'))return;
    $raw=isset($_POST['sdc_rseo'])&&is_array($_POST['sdc_rseo'])?wp_unslash($_POST['sdc_rseo']):[];
    foreach(['title','description','delivery'] as $k)$d[$k]=is_string($raw[$k]??null)?sanitize_textarea_field($raw[$k]):'';
    $changed=false;
    if(empty($d['term'])&&isset($raw['mode'])){
        $mode=$raw['mode']==='single'?'single':'multi';
        $focus=absint($raw['focus_term']??0);$t=$focus?get_term($focus,'product_cat'):null;
        if(!$t||is_wp_error($t)||$mode==='multi')$focus=0;
        $changed=$mode!==($d['mode']??'multi')||$focus!==(int)($d['focus_term']??0);
        $d['mode']=$mode;$d['focus_term']=$focus;
    }
    $d['approved']=!$changed&&!empty($raw['approved']);update_post_meta($id,'_sdc_rseo',$d);
},20,2);
/* Only stage previews are provisioned automatically; production never creates city pages on request. */
add_action('admin_init',static function(){
    if(!current_user_can('manage_woocommerce')||!current_user_can('publish_pages')||!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||get_option('sdc_rseo_seed_v53')==='yes')return;
    if(!add_option('sdc_rseo_seed_lock',time(),'','no'))return;
    try{
        $root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
        if(get_post_status($root)!=='publish')return;
        $complete=true;
        foreach(['cegla'=>'Цегла у Кривому Розі','gazobeton'=>'Газобетон у Кривому Розі'] as $slug=>$title){
            $term=get_term_by('slug',$slug,'product_cat');
            if(!$term){$complete=false;continue;}
            sdc_rseo_create('kr',$slug,$title,(int)$term->term_id,$root,'publish');
        }
        if($complete)update_option('sdc_rseo_seed_v53','yes',false);
    }catch(Throwable $e){update_option('sdc_rseo_seed_error',sanitize_text_field($e->getMessage()),false);}
    finally{delete_option('sdc_rseo_seed_lock');}
},35);

/* V55: fill staging-only KR pilot from existing local shop directions.
 * Existing content, approval, slugs and product warehouse assignments are never overwritten. */
add_action('admin_init',static function(){
    if(!current_user_can('manage_woocommerce')||!current_user_can('publish_pages')||!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||(string)get_option('blog_public')!=='0'||get_option('sdc_rseo_seed_v55')==='yes')return;
    if(!add_option('sdc_rseo_seed_v55_lock',time(),'','no'))return;
    try{
        $root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
        if(get_post_status($root)!=='publish')return;
        $d=sdc_rseo_data($root);
        if(($d['mode']??'multi')!=='multi'||!empty($d['approved']))return;
        $changed=false;
        $defaults=['title'=>'Будматеріали у Кривому Розі — купити з доставкою | SDC','description'=>'Будівельні матеріали у Кривому Розі: оберіть товари для будівництва й ремонту. Наявність, ціну, доставку та самовивіз погодьте з менеджером SDC.','delivery'=>'Доставку по Кривому Рогу та самовивіз погоджує менеджер. Повідомте адресу об’єкта й обсяг замовлення, щоб уточнити умови та вартість.'];
        foreach($defaults as $key=>$value)if(empty($d[$key])){$d[$key]=$value;$changed=true;}
        if($changed)update_post_meta($root,'_sdc_rseo',$d);
        if(trim(wp_strip_all_tags(get_post_field('post_content',$root)))===''){
            $res=wp_update_post(['ID'=>$root,'post_content'=>'<h2>Магазин будматеріалів SDC у Кривому Розі</h2><p>Підберіть матеріали для кладки стін, ремонту, утеплення, покрівлі та благоустрою. Щоб спланувати закупівлю, повідомте менеджеру розміри, потрібну кількість і адресу об’єкта. Умови отримання та остаточну вартість погоджуємо до оплати.</p><p>Контактна адреса магазину: м. Кривий Ріг, вул. Бикова, 10. Перед візитом уточніть графік і наявність потрібних матеріалів.</p>'],true);
            if(is_wp_error($res))throw new RuntimeException($res->get_error_message());
        }
        if(get_option('sdc_kr_catalog_seed_v58')==='yes'){update_option('sdc_rseo_seed_v55','yes',false);return;}
        // Existing local catalogue has 14 directions; common taxonomy combines profile/fence and drywall/OSB.
        $directions=['cegla'=>'Цегла','gazobeton'=>'Газобетон','trotuarna-plytka'=>'Тротуарна плитка','pokrivlia'=>'Покрівля','profnastyl-ta-shtakhetnyk'=>'Профнастил та штахетник','hipsokarton-ta-lystovi-materialy'=>'Гіпсокартон та листові матеріали','lakofarbovi-materialy'=>'Лакофарбові матеріали','cement-ta-sypuchi'=>'Цемент та сипучі матеріали','budivelni-sumishi'=>'Будівельні суміші','uteplennia'=>'Утеплення та ізоляція','materialy-dlia-pechei-ta-kaminiv'=>'Матеріали для печей та камінів','armatura'=>'Композитна арматура та сітка'];
        $missing=[];
        foreach($directions as $slug=>$name){
            $term=get_term_by('slug',$slug,'product_cat');
            if(!$term){$missing[]=$slug;continue;}
            sdc_rseo_create('kr',$slug,$name.' у Кривому Розі',(int)$term->term_id,$root,'publish');
        }
        update_option('sdc_rseo_seed_v55_missing',$missing,false);
        if(!$missing)update_option('sdc_rseo_seed_v55','yes',false);
    }catch(Throwable $e){update_option('sdc_rseo_seed_v55_error',sanitize_text_field($e->getMessage()),false);}
    finally{delete_option('sdc_rseo_seed_v55_lock');}
},36);
