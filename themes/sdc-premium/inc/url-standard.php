<?php
defined('ABSPATH') || exit;
/* V52: Latin slug generation on writes only. Never transliterate incoming URL queries. */
function sdc_latin_slug(string $value,string $fallback='item'): string {
    $value=mb_strtolower(rawurldecode(wp_unslash($value)),'UTF-8');
    $value=preg_replace('/(?<=\d)[х×](?=\d)/u','x',$value);
    $value=strtr($value,[
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','ґ'=>'g','д'=>'d','е'=>'e','є'=>'ie','ё'=>'yo',
        'ж'=>'zh','з'=>'z','и'=>'y','і'=>'i','ї'=>'i','й'=>'i','к'=>'k','л'=>'l','м'=>'m',
        'н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'kh',
        'ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch','ъ'=>'','ь'=>'','ы'=>'y','э'=>'e',
        'ю'=>'iu','я'=>'ia','’'=>'','ʼ'=>'',"'"=>'',
    ]);
    $value=strtolower(remove_accents($value));
    $value=trim(preg_replace('/[^a-z0-9]+/','-',$value),'-');
    return $value!==''?rtrim(substr($value,0,120),'-'):$fallback;
}
function sdc_latin_slug_valid(string $slug): bool {
    return (bool)preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug);
}
add_filter('wp_insert_post_data',static function($data,$postarr,$raw,$update){
    if(!in_array($data['post_type']??'',['product','page','post'],true)||in_array($data['post_status']??'',['auto-draft','trash','inherit'],true))return $data;
    $id=(int)($postarr['ID']??0);
    $old=$id?get_post($id):null;
    $slug=(string)($data['post_name']??'');
    if($old&&$old->post_name!==''&&($slug===$old->post_name||$slug==='')){$data['post_name']=$old->post_name;return $data;}
    $base=sdc_latin_slug_valid($slug)?$slug:sdc_latin_slug(!empty($raw['post_name'])?$slug:(string)$data['post_title'],$data['post_type']);
    $data['post_name']=wp_unique_post_slug($base,$id,'publish',$data['post_type'],(int)($data['post_parent']??0));
    return $data;
},30,4);
add_filter('wp_unique_term_slug',static function($slug,$term,$original){
    $taxonomy=$term->taxonomy??'';
    if(!empty($term->term_id)||(!in_array($taxonomy,['product_cat','product_tag','product_brand','category','post_tag'],true)&&!str_starts_with($taxonomy,'pa_')))return $slug;
    if(sdc_latin_slug_valid($slug))return $slug;
    // Re-run native uniqueness with a Latin base and no potentially Cyrillic parent suffix.
    return wp_unique_term_slug(sdc_latin_slug($original,'term'),(object)['taxonomy'=>$taxonomy,'parent'=>0]);
},30,3);
/* Exact staging host aliases only; never match by suffix or request Host header. */
function sdc_v52_staging_origin(string $url): bool {
    return in_array(rtrim($url,'/'),['https://www.sdc-dev.mrseo.com.ua','https://sdc-dev.mrseo.com.ua'],true);
}
function sdc_v52_staging_enabled(): bool {
    return sdc_v52_staging_origin((string)get_option('home'))&&sdc_v52_staging_origin((string)get_option('siteurl'))&&(string)get_option('blog_public')==='0';
}
/* Explicit, bounded migration of the three known pilot products, never of the old production site. */
function sdc_v52_migrate_pilot_urls(): array {
    $home=rtrim((string)get_option('home'),'/');$site=rtrim((string)get_option('siteurl'),'/');
    $allowed=sdc_v52_staging_enabled()||($home==='http://127.0.0.1:8080'&&$site===$home&&get_option('sdc_v52_fixture')==='yes'&&(string)get_option('blog_public')==='0');
    if(!$allowed||!function_exists('wc_get_product_id_by_sku'))return [];
    $targets=[
      'SDC-PILOT-BRICK-M100'=>['tsegla-riadova-m100-povnotila-keramichna','https://sdc.ua/ua/kirpich-ryadovoy-m100-polnotelyy-keramicheskiy/'],
      'SDC-PILOT-BRICK-M200'=>['tsegla-riadova-m200-povnotila-keramichna','https://sdc.ua/ua/ryadovoy-kirpich/4576/'],
      'SDC-PILOT-BRICK-KAGAMLIK'=>['tsegla-riadova-m100-povnotila-keramichna-250x120x65-kagamlyk','https://sdc.ua/ua/kyrpych-riadovoi-m100-polnotelyi-keramycheskyi-250kh120kh65-kahamlyk/'],
    ];
    $report=[];$map=get_option('sdc_v52_redirect_paths',[]);if(!is_array($map))$map=[];
    foreach($targets as $sku=>[$target,$source]){
        $id=(int)wc_get_product_id_by_sku($sku);$p=$id?get_post($id):null;
        if(!$p||$p->post_type!=='product'||$p->post_status!=='publish'||get_post_meta($id,'_sdc_pilot_source_url',true)!==$source){$report[$sku]='not_found_or_unverified';continue;}
        if(sdc_latin_slug_valid($p->post_name)){$report[$sku]='already_latin';continue;}
        if(wp_unique_post_slug($target,$id,'publish','product',(int)$p->post_parent)!==$target){$report[$sku]='slug_conflict';continue;}
        $old_path=wp_parse_url(get_permalink($id),PHP_URL_PATH);
        if(!is_string($old_path)||$old_path===''||$old_path==='/'){$report[$sku]='old_path_unavailable';continue;}
        $key=untrailingslashit(rawurldecode($old_path));
        if(isset($map[$key])&&(int)$map[$key]!==$id){$report[$sku]='redirect_conflict';continue;}
        $map[$key]=$id;update_option('sdc_v52_redirect_paths',$map,false);
        $saved=wp_update_post(['ID'=>$id,'post_name'=>$target],true);
        if(is_wp_error($saved)||get_post_field('post_name',$id)!==$target){$report[$sku]='update_failed';continue;}
        $report[$sku]='migrated';
    }
    update_option('sdc_v52_migration_report',$report,false);
    return $report;
}
function sdc_v52_maybe_migrate(): void {
    if(get_option('sdc_v52_migration_checked')==='yes'||($_SERVER['REQUEST_METHOD']??'')!=='GET'||wp_doing_ajax()||wp_doing_cron()||!current_user_can('manage_woocommerce'))return;
    if(!sdc_v52_staging_enabled())return;
    if(!add_option('sdc_v52_migration_lock',time(),'','no'))return;
    try{
        $result=sdc_v52_migrate_pilot_urls();
        if(count($result)===3&&!array_diff(array_values($result),['migrated','already_latin']))update_option('sdc_v52_migration_checked','yes',false);
    }finally{delete_option('sdc_v52_migration_lock');}
}
add_action('wp_loaded','sdc_v52_maybe_migrate',30);
add_action('admin_init','sdc_v52_maybe_migrate',30);
/* Private diagnostic on product admin screens, not a public endpoint. */
add_action('admin_notices',static function(){
    if(!current_user_can('manage_woocommerce')||!sdc_v52_staging_origin((string)get_option('home')))return;
    $screen=get_current_screen();if(!$screen||$screen->post_type!=='product')return;
    $report=get_option('sdc_v52_migration_report',[]);
    $done=get_option('sdc_v52_migration_checked')==='yes';
    $message=$done?'V52: міграцію URL завершено.':(!sdc_v52_staging_enabled()?'V52: міграцію заблоковано налаштуваннями siteurl / видимості.':'V52: міграцію URL ще не завершено.');
    echo '<div class="notice '.($done?'notice-success':'notice-warning').'"><p>'.esc_html($message).'</p>';
    if(is_array($report)&&$report){echo '<ul>';foreach($report as $sku=>$status)echo '<li>'.esc_html($sku.': '.$status).'</li>';echo '</ul>';}
    if(!$done&&get_option('sdc_v52_migration_lock'))echo '<p>Migration lock active.</p>';
    echo '</div>';
});
add_action('template_redirect',static function(){
    if(!is_404()||!in_array($_SERVER['REQUEST_METHOD']??'',['GET','HEAD'],true))return;
    $path=wp_parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH);
    if(!is_string($path))return;
    $key=untrailingslashit(rawurldecode($path));
    $map=get_option('sdc_v52_redirect_paths',[]);
    if(!is_array($map)||empty($map[$key]))return;
    $id=(int)$map[$key];
    if(get_post_type($id)!=='product'||get_post_status($id)!=='publish')return;
    $url=get_permalink($id);
    if(!$url||untrailingslashit(rawurldecode((string)wp_parse_url($url,PHP_URL_PATH)))===$key)return;
    $tracking=[];
    foreach($_GET as $k=>$v)if(is_string($v)&&strlen($v)<=500&&preg_match('/^(utm_[a-z0-9_]+|gclid|gbraid|wbraid|msclkid)$/D',$k))$tracking[$k]=sanitize_text_field(wp_unslash($v));
    if($tracking)$url=add_query_arg($tracking,$url);
    if(wp_safe_redirect($url,301,'SDC URL migration'))exit;
},1);
