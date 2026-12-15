<?php
defined('ABSPATH') || exit;
/* Source: https://sdc.kr.ua/ Ukrainian catalogue navigation.
 * Regional tree is independent from national product taxonomy.
 * [term slug, local label, children, optional parent term for missing taxonomy].
 */
function sdc_kr_catalog_v56(): array {
    return [
      ['gazobeton','Газобетон',[]],
      ['cegla','Цегла',[
        ['tsehla-m100','Загальнобудівельна цегла М100',[],'riadova-tsehla'],
        ['tsehla-m125','Загальнобудівельна цегла М125',[],'riadova-tsehla'],
        ['pichna-tsehla','Пічна цегла',[]],
        ['klinkerna-tsehla-kerameya','Клінкерна цегла Керамейя',[],'klinkerna-tsehla'],
        ['sylikatna-tsehla','Силікатна цегла',[]],
        ['vohnetryvka-tsehla','Вогнетривка цегла',[]],
        ['hiperpresovana-tsehla-evrotsehla','Облицювальна гіперпресована цегла «Євроцегла»',[],'oblytsiuvalna-tsehla'],
        ['klinkerna-tsehla-evroton','Клінкерна цегла «Євротон»',[],'klinkerna-tsehla'],
      ]],
      ['trotuarna-plytka','Тротуарна плитка',[]],
      ['pokrivlia','Покрівля',[
        ['metalocherepytsia','Металочерепиця',[]],
      ]],
      ['profnastyl','Профнастил',[]],
      ['shtakhetnyk','Штахетник',[]],
      ['hipsokarton','Гіпсокартон',[
        ['vohnestiikyi-hipsokarton','Вогнестійкий гіпсокартон Knauf',[]],
        ['stinovyi-hipsokarton','Стіновий гіпсокартон Knauf',[]],
        ['stelovyi-hipsokarton','Стельовий гіпсокартон Knauf',[]],
        ['profil-dlia-hipsokartonu','Профіль для гіпсокартону',[]],
        ['shtukaturni-maiaky','Маяки штукатурні',[]],
      ]],
      ['lakofarbovi-materialy','Лакофарбова продукція',[
        ['akrylova-emal','Емаль акрилова',[]],
      ]],
      ['osb-plyty','ОСБ Плита',[]],
      ['cement','Цемент',[
        ['cement-m400','Цемент М400',[]],['cement-m500','Цемент М500',[]],
      ]],
      ['budivelni-sumishi','Будівельні суміші',[
        ['hidroizoliatsiia','Гідроізоляція',[]],
        ['klei-dlia-plytky','Клей для плитки',[]],
        ['shtukaturky','Штукатурки',[]],
        ['dekoratyvni-shtukaturky','Штукатурки декоративні',[]],
        ['klei-dlia-kaminiv','Клей для камінів',[],'budivelni-sumishi'],
        ['tsementna-stiazhka','Стяжка цементна',[]],
        ['klei-dlia-hazobetonu','Клей для газобетону',[]],
        ['sumishi-dlia-utepliuvacha','Суміш для утеплювача',[]],
        ['tsementno-pishchani-sumishi','Цементно-піщана суміш',[]],
        ['klei-dlia-teploizoliatsii','Клей для теплоізоляції',[]],
      ]],
      ['uteplennia','Системи утеплення фасадів',[
        ['pinoplast','Пінопласт для утеплення',[]],['mineralna-vata','Мінеральна вата',[]],
      ]],
      ['materialy-dlia-pechei-ta-kaminiv','Піч',[
        ['plyty-dlia-pechi','Плити для печі',[]],
        ['izoliatsiia-dlia-kamina','Ізоляція для каміна',[]],
        ['teploizoliatsiinyi-karton','Картон теплоізоляційний',[]],
        ['vohnetryvni-shnury','Шнури вогнетривкі',[]],
        ['termostiiki-hermetyky','Термостійкі герметики',[]],
        ['klei-dlia-kaminiv-ta-pechei','Клей для камінів та печей',[]],
        ['pichna-shpaklivka','Шпаклівка пічна',[]],
      ]],
      ['armatura','Арматура',[
        ['kompozytna-armatura','Композитна арматура',[
          ['kompozytna-armatura-arvit','Композитна арматура Arvit',[],'kompozytna-armatura'],
          ['kompozytna-armatura-hard','Композитна арматура Hard',[],'kompozytna-armatura'],
        ]],
        ['kompozytna-sitka','Композитна сітка',[
          ['kompozytna-sitka-arvit','Композитна сітка Arvit',[],'kompozytna-sitka'],
          ['kompozytna-sitka-hard','Композитна сітка Hard',[],'kompozytna-sitka'],
        ]],
      ]],
    ];
}
function sdc_rseo_catalog_label(int $id): string {
    $d=sdc_rseo_data($id);
    if(!empty($d['catalog_label']))return (string)$d['catalog_label'];
    $term=get_term((int)($d['term']??0),'product_cat');
    return $term&&!is_wp_error($term)?$term->name:get_the_title($id);
}
function sdc_rseo_catalog_tree(string $region,int $parent=0): void {
    $pages=sdc_rseo_local_categories($region,$parent);
    if(!$pages)return;
    echo '<ul class="sdc-local-tree">';
    foreach($pages as $p){
        echo '<li><a href="'.esc_url(get_permalink($p)).'">'.esc_html(sdc_rseo_catalog_label($p->ID)).'</a>';
        sdc_rseo_catalog_tree($region,(int)$p->ID);
        echo '</li>';
    }
    echo '</ul>';
}
/* V58: bounded, idempotent repair of the closed staging catalogue.
 * Runs before the frontend query as well as in admin. No request-supplied
 * data, production writes, price/stock changes or changes to existing URLs.
 */
function sdc_kr_catalog_seed_v58(): array {
    $fixture=defined('WP_CLI')&&WP_CLI&&get_option('sdc_kr_v58_fixture')==='yes'
        &&rtrim((string)get_option('home'),'/')==='http://127.0.0.1:8080'
        &&rtrim((string)get_option('siteurl'),'/')==='http://127.0.0.1:8080';
    if((string)get_option('blog_public')!=='0'||(!sdc_v52_staging_enabled()&&!$fixture)||!taxonomy_exists('product_cat'))return ['blocked'];
    require_once __DIR__.'/region-seo-admin.php';
    $root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
    $rootdata=sdc_rseo_data($root);
    if(get_post_status($root)!=='publish'||($rootdata['mode']??'multi')!=='multi')return ['root_not_ready'];
    $missing=[];$ids=[];$root_ids=[];
    $seed=static function(array $nodes,int $parent)use(&$seed,&$missing,&$ids,&$root_ids,$root){
        foreach($nodes as $order=>$node){
            [$slug,$label,$children]=$node;
            try{
                $t=get_term_by('slug',$slug,'product_cat');
                if(!$t&&!empty($node[3])){
                    $taxparent=get_term_by('slug',$node[3],'product_cat');
                    if($taxparent){
                        $made=wp_insert_term($label,'product_cat',['slug'=>$slug,'parent'=>(int)$taxparent->term_id]);
                        if(!is_wp_error($made))$t=get_term((int)$made['term_id'],'product_cat');
                        else throw new RuntimeException($made->get_error_code());
                    }
                }
                if(!$t||is_wp_error($t)||$t->slug!==$slug)throw new RuntimeException('missing_taxonomy');
                $id=sdc_rseo_create('kr',$slug,$label.' у Кривому Розі',(int)$t->term_id,$parent,'publish');
                $d=sdc_rseo_data($id);
                if((int)get_post_field('post_parent',$id)!==$parent||get_post_status($id)!=='publish')throw new RuntimeException('existing_page_preserved');
                $ids[]=$id;if($parent===$root)$root_ids[]=$id;
                if(empty($d['approved'])){
                    $d['catalog_label']=$label;unset($d['catalog_hidden']);
                    update_post_meta($id,'_sdc_rseo',$d);
                    if((int)get_post_field('menu_order',$id)!==$order){
                        $saved=wp_update_post(['ID'=>$id,'menu_order'=>$order],true);
                        if(is_wp_error($saved))throw new RuntimeException($saved->get_error_code());
                    }
                }
                $seed($children,$id);
            }catch(Throwable $e){$missing[]=$slug.': '.$e->getMessage();}
        }
    };
    $seed(sdc_kr_catalog_v56(),$root);
    // Do not hide old preview roots until all replacement roots really exist.
    if(count($root_ids)===count(sdc_kr_catalog_v56())){
        foreach(sdc_rseo_pages('kr',true) as $p){
            $d=sdc_rseo_data($p->ID);
            if((int)$p->post_parent===$root&&!in_array((int)$p->ID,$root_ids,true)&&empty($d['approved'])){
                $d['catalog_hidden']=true;update_post_meta($p->ID,'_sdc_rseo',$d);
            }
        }
    }
    sdc_rseo_pages('kr',true);
    update_option('sdc_kr_catalog_v58_report',['pages'=>count($ids),'roots'=>count($root_ids),'missing'=>$missing],false);
    return $missing;
}
add_action('wp_loaded',static function(){
    if(!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||!taxonomy_exists('product_cat')||get_option('sdc_kr_catalog_seed_v58')==='yes')return;
    // Prevent simultaneous repairs and repeated heavy database work on every request.
    if((int)get_option('sdc_kr_catalog_v58_retry',0)>time())return;
    if(!add_option('sdc_kr_catalog_v58_lock',time(),'','no'))return;
    try{
        $missing=sdc_kr_catalog_seed_v58();
        if(!$missing)update_option('sdc_kr_catalog_seed_v58','yes',false);
        else update_option('sdc_kr_catalog_v58_retry',time()+60,false);
    }catch(Throwable $e){
        update_option('sdc_kr_catalog_v58_report',['error'=>$e->getMessage()],false);
        update_option('sdc_kr_catalog_v58_retry',time()+60,false);
    }finally{delete_option('sdc_kr_catalog_v58_lock');}
},30);

/* V60: gas-concrete groups are real local pages, not duplicated parent links.
 * No products, stock or price are created. Only closed staging is seeded.
 */
function sdc_kr_gas_groups_v60(): array {
    return [
        'stinovyi-hazobeton'=>'Стінові блоки',
        'perehorodkovyi-hazobeton'=>'Перегородкові блоки',
        'hazobetonovi-u-bloky'=>'U-блоки',
        'hazobetonovi-peremychky'=>'Газобетонні перемички',
    ];
}
function sdc_kr_gas_seed_v60(): array {
    $fixture=defined('WP_CLI')&&WP_CLI&&get_option('sdc_kr_v58_fixture')==='yes'
        &&rtrim((string)get_option('home'),'/')==='http://127.0.0.1:8080'
        &&rtrim((string)get_option('siteurl'),'/')==='http://127.0.0.1:8080';
    if((string)get_option('blog_public')!=='0'||(!sdc_v52_staging_enabled()&&!$fixture)||!taxonomy_exists('product_cat'))return ['blocked'];
    require_once __DIR__.'/region-seo-admin.php';
    $gas=get_term_by('slug','gazobeton','product_cat');
    if(!$gas||is_wp_error($gas))return ['gazobeton_missing'];
    $root=sdc_rseo_find('kr',(int)$gas->term_id);
    if(!$root||sdc_rseo_layout('kr')['mode']!=='multi')return ['local_parent_missing'];
    $missing=[];$order=0;
    foreach(sdc_kr_gas_groups_v60() as $slug=>$label){
        try{
            $t=get_term_by('slug',$slug,'product_cat');
            if(!$t){
                $made=wp_insert_term($label,'product_cat',['slug'=>$slug,'parent'=>(int)$gas->term_id]);
                if(is_wp_error($made))throw new RuntimeException($made->get_error_code());
                $t=get_term((int)$made['term_id'],'product_cat');
            }
            if(!$t||is_wp_error($t)||$t->slug!==$slug||(int)$t->parent!==(int)$gas->term_id)throw new RuntimeException('taxonomy_conflict');
            $id=sdc_rseo_create('kr',$slug,$label.' у Кривому Розі',(int)$t->term_id,$root,'publish');
            if((int)get_post_field('post_parent',$id)!==$root||get_post_status($id)!=='publish')throw new RuntimeException('existing_page_preserved');
            $d=sdc_rseo_data($id);
            if(empty($d['approved'])){
                $d['catalog_label']=$label;unset($d['catalog_hidden']);update_post_meta($id,'_sdc_rseo',$d);
                if((int)get_post_field('menu_order',$id)!==$order)wp_update_post(['ID'=>$id,'menu_order'=>$order]);
            }
        }catch(Throwable $e){$missing[]=$slug.': '.$e->getMessage();}
        $order++;
    }
    sdc_rseo_pages('kr',true);
    update_option('sdc_kr_gas_v60_report',$missing,false);
    return $missing;
}
add_action('wp_loaded',static function(){
    if(!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||get_option('sdc_kr_gas_seed_v60')==='yes'||(int)get_option('sdc_kr_gas_v60_retry',0)>time())return;
    if(!add_option('sdc_kr_gas_v60_lock',time(),'','no'))return;
    try{
        if(!sdc_kr_gas_seed_v60())update_option('sdc_kr_gas_seed_v60','yes',false);
        else update_option('sdc_kr_gas_v60_retry',time()+60,false);
    }catch(Throwable $e){
        update_option('sdc_kr_gas_v60_report',[$e->getMessage()],false);
        update_option('sdc_kr_gas_v60_retry',time()+60,false);
    }finally{delete_option('sdc_kr_gas_v60_lock');}
},31);
