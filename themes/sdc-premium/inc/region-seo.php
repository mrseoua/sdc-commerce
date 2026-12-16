<?php
defined('ABSPATH') || exit;
/* V53: real hierarchical WordPress pages, one national product record per SKU. */
function sdc_rseo_data(int $id): array {
    $d=get_post_meta($id,'_sdc_rseo',true);
    return is_array($d)&&!empty($d['region'])?$d:[];
}
function sdc_rseo_pages(string $region='',bool $refresh=false): array {
    static $all=null;
    $cacheable=!is_admin()&&!(defined('WP_CLI')&&WP_CLI);
    if($refresh||!$cacheable||$all===null){
        $pages=get_posts(['post_type'=>'page','post_status'=>'publish','numberposts'=>-1,'meta_key'=>'_sdc_rseo','orderby'=>'menu_order title','order'=>'ASC','suppress_filters'=>false]);
        $regions=sdc_regions();
        $all=array_values(array_filter($pages,static function($p)use($regions){
            $d=sdc_rseo_data($p->ID);
            return $d&&isset($regions[$d['region']])&&empty($regions[$d['region']]['preview']);
        }));
    }
    return $region===''?$all:array_values(array_filter($all,static fn($p)=>sdc_rseo_data($p->ID)['region']===$region));
}
function sdc_rseo_find(string $region,int $term=0): int {
    foreach(sdc_rseo_pages($region) as $p){
        $d=sdc_rseo_data($p->ID);
        if((int)($d['term']??0)===$term)return (int)$p->ID;
    }
    return 0;
}
function sdc_rseo_current(): array {
    return is_page()?sdc_rseo_data((int)get_queried_object_id()):[];
}
/* V54: root page determines the storefront layout and allowed product range. */
function sdc_rseo_layout(string $region): array {
    $root=sdc_rseo_find($region);
    $d=$root?sdc_rseo_data($root):[];
    $focus=(int)($d['focus_term']??0);
    return ['root'=>$root,'mode'=>($d['mode']??'multi')==='single'?'single':'multi','focus'=>$focus];
}
function sdc_rseo_local_categories(string $region,int $parent=0): array {
    $layout=sdc_rseo_layout($region);
    if($layout['mode']==='single')return [];
    $out=[];
    foreach(sdc_rseo_pages($region) as $p){
        $d=sdc_rseo_data($p->ID);
        if((int)$p->post_parent!==($parent?:$layout['root'])||empty($d['term'])||!empty($d['catalog_hidden']))continue;
        if(sdc_rseo_ready($p->ID)||(string)get_option('blog_public')==='0')$out[]=$p;
    }
    return $out;
}
function sdc_rseo_storefront_products(string $region,int $term=0): array {
    $layout=sdc_rseo_layout($region);
    if($layout['mode']==='single')return !$term&&$layout['focus']?sdc_rseo_products($region,$layout['focus']):[];
    if($term)return sdc_rseo_products($region,$term);
    $out=[];
    foreach(sdc_rseo_local_categories($region) as $p){
        foreach(sdc_rseo_products($region,(int)sdc_rseo_data($p->ID)['term']) as $product){
            $out[$product->get_id()]=$product;
            if(count($out)>=24)break 2;
        }
    }
    return array_values($out);
}
function sdc_rseo_url(string $region,int $term=0): string {
    $layout=sdc_rseo_layout($region);
    if($layout['mode']==='single'&&$term){if($term!==$layout['focus'])return ''; $term=0;}
    $id=sdc_rseo_find($region,$term);
    return $id&&(sdc_rseo_ready($id)||(string)get_option('blog_public')==='0')?(string)get_permalink($id):'';
}
function sdc_rseo_switch_url(string $region): string {
    $d=sdc_rseo_current();
    $term=(int)($d['term']??0);
    $national_category=function_exists('is_product_category')&&is_product_category();
    if($national_category)$term=(int)get_queried_object_id();
    if(!$d&&!is_front_page()&&!$national_category)return '';
    if($region==='ua'){
        if($term){$url=get_term_link($term,'product_cat');if(!is_wp_error($url))return $url;}
        return home_url('/');
    }
    $url=sdc_rseo_url($region,$term);
    if($url)return $url;
    $root=sdc_rseo_url($region);
    if($root)return $root;
    if($d){
        // A city without a configured landing must not appear to have the previous city's assortment.
        if($term){$url=get_term_link($term,'product_cat');if(!is_wp_error($url))return $url;}
        return home_url('/');
    }
    return '';
}
/* Query only products explicitly assigned to enabled local warehouses. National stock is not evidence of local stock. */
function sdc_rseo_search_phrase(): string {
    $q=$_GET['sdc_q']??'';
    return is_string($q)?mb_substr(trim(sanitize_text_field(wp_unslash($q))),0,120):'';
}
function sdc_rseo_products(string $region,int $term=0,int $limit=24,string $search=''): array {
    static $cache=[];
    $key=$region.':'.$term.':'.$limit.':'.$search;
    if(isset($cache[$key]))return $cache[$key];
    if(!function_exists('wc_get_product'))return [];
    $meta=['relation'=>'OR'];
    foreach(sdc_warehouses() as $id=>$w){
        if(empty($w['enabled'])||($w['region']??'')!==$region)continue;
        $meta[]=['key'=>'_sdc_warehouse_offers_v1','value'=>'"'.$id.'";','compare'=>'LIKE'];
    }
    if(count($meta)===1)return $cache[$key]=[];
    $args=['post_type'=>'product','post_status'=>'publish','posts_per_page'=>100,'fields'=>'ids','orderby'=>'ID','order'=>'ASC','no_found_rows'=>true,'meta_query'=>$meta,'tax_query'=>[['taxonomy'=>'product_visibility','field'=>'name','terms'=>['exclude-from-catalog'],'operator'=>'NOT IN']]];
    if($search!=='')$args['s']=$search;
    if($term)$args['tax_query'][]=['taxonomy'=>'product_cat','field'=>'term_id','terms'=>[$term],'include_children'=>true];
    $out=[];
    // Scan candidates in bounded batches; exact offer state is verified after the database prefilter.
    for($page=1;$page<=50&&count($out)<$limit;$page++){
        $args['paged']=$page;$ids=get_posts($args);
        foreach($ids as $id){
            $p=wc_get_product($id);
            if(!$p||!isset(sdc_region_product_summary($p)[$region]))continue;
            $out[]=$p;if(count($out)>=$limit)break;
        }
        if(count($ids)<100)break;
    }
    return $cache[$key]=$out;
}
function sdc_rseo_base_ready(int $id): bool {
    $p=get_post($id);$d=sdc_rseo_data($id);$region=sdc_regions()[$d['region']??'']??null;
    if(!$p||$p->post_status!=='publish'||!$d||!$region||!empty($region['preview'])||empty($region['phone'])||empty($d['approved']))return false;
    // Editorial approval and real local delivery details are mandatory, not a city-name replacement.
    if(trim(wp_strip_all_tags($p->post_content))===''||empty($d['description'])||empty($d['delivery']))return false;
    return true;
}
function sdc_rseo_ready(int $id): bool {
    if(!sdc_rseo_base_ready($id))return false;
    $d=sdc_rseo_data($id);$term=(int)($d['term']??0);$p=get_post($id);
    $layout=sdc_rseo_layout($d['region']);
    if($layout['mode']==='single'){
        if($term||$layout['root']!==$id||!$layout['focus'])return false;
        $focus=get_term($layout['focus'],'product_cat');
        return $focus&&!is_wp_error($focus)&&count(sdc_rseo_products($d['region'],$layout['focus'],1))>0;
    }
    if($term){
        $t=get_term($term,'product_cat');$parent=sdc_rseo_data((int)$p->post_parent);
        if(!$t||is_wp_error($t)||!empty($d['catalog_hidden'])||count(sdc_rseo_products($d['region'],$term,1))===0)return false;
        $ancestor=(int)$p->post_parent;$seen=[$id=>true];
        while($ancestor){
            if(isset($seen[$ancestor])||!sdc_rseo_base_ready($ancestor))return false;
            $seen[$ancestor]=true;$a=sdc_rseo_data($ancestor);
            if(($a['region']??'')!==$d['region']||!empty($a['catalog_hidden']))return false;
            if($ancestor===$layout['root'])return empty($a['term']);
            $ancestor=(int)get_post_field('post_parent',$ancestor);
        }
        return false;
    }
    foreach(sdc_rseo_pages($d['region']) as $child){
        if((int)$child->post_parent===$id&&!empty(sdc_rseo_data($child->ID)['term'])&&sdc_rseo_ready((int)$child->ID))return true;
    }
    return false;
}
function sdc_rseo_indexable(int $id): bool {
    return (string)get_option('blog_public')==='1'&&sdc_rseo_ready($id);
}
add_filter('template_include',static function($template){
    return sdc_rseo_current()?get_template_directory().'/regional-page.php':$template;
},99);
add_action('template_redirect',static function(){
    $d=sdc_rseo_current();if(!$d)return;
    if(sdc_rseo_search_phrase()!==''||!sdc_rseo_indexable((int)get_queried_object_id()))header('X-Robots-Tag: noindex, follow',true);
},5);
add_filter('wp_robots',static function($robots){
    if(sdc_rseo_current()&&(sdc_rseo_search_phrase()!==''||!sdc_rseo_indexable((int)get_queried_object_id()))){unset($robots['index'],$robots['nofollow']);$robots['noindex']=true;$robots['follow']=true;}
    return $robots;
},PHP_INT_MAX);
add_filter('pre_get_document_title',static function($title){
    $d=sdc_rseo_current();
    if(!$d||sdc_catalog_seo_external_owner())return $title;
    return !empty($d['title'])?$d['title']:get_the_title(get_queried_object_id()).' | SDC';
},30);
add_action('wp_head',static function(){
    $d=sdc_rseo_current();if(!$d||sdc_catalog_seo_external_owner()||empty($d['description']))return;
    echo '<meta name="description" content="'.esc_attr($d['description']).'">'."\n";
},6);
/* WordPress provides self-canonical for real pages. Exclude unapproved regional pages from native sitemap. */
function sdc_rseo_excluded_ids(): array {
    $ids=get_posts(['post_type'=>'page','post_status'=>'publish','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_sdc_rseo']);
    return array_values(array_filter(array_map('intval',$ids),static fn($id)=>!sdc_rseo_indexable($id)));
}
add_filter('wp_sitemaps_posts_query_args',static function($args,$type){
    if($type==='page')$args['post__not_in']=array_values(array_unique(array_merge($args['post__not_in']??[],sdc_rseo_excluded_ids())));
    return $args;
},20,2);
add_filter('wpseo_exclude_from_sitemap_by_post_ids',static fn($ids)=>array_values(array_unique(array_merge((array)$ids,sdc_rseo_excluded_ids()))));
add_filter('rank_math/sitemap/entry',static function($entry,$type,$object){
    if($type==='post'&&$object instanceof WP_Post&&sdc_rseo_data((int)$object->ID)&&!sdc_rseo_indexable((int)$object->ID))return false;
    return $entry;
},20,3);
add_action('wp_enqueue_scripts',static function(){
    if(!sdc_rseo_current())return;
    $file='/assets/region-seo.css';
    wp_enqueue_style('sdc-region-seo',get_template_directory_uri().$file,['sdc-inner-store'],substr(hash_file('sha256',get_template_directory().$file),0,16));
},60);
/* Links are real HTML anchors, not dependent on the city selector or IP detection. */
add_action('woocommerce_archive_description',static function(){
    if(!is_product_category())return;
    $term=(int)get_queried_object_id();$links=[];
    foreach(sdc_regions() as $id=>$r){$url=sdc_rseo_url($id,$term);if($url)$links[]='<a href="'.esc_url($url).'">'.esc_html($r['label']).'</a>';}
    if($links)echo '<nav class="sdc-rseo-region-links" aria-label="Регіональні пропозиції">Регіони: '.implode(' · ',$links).'</nav>';
},30);
if(is_admin())require_once __DIR__.'/region-seo-admin.php';
require_once __DIR__.'/kr-catalog-v56.php';
