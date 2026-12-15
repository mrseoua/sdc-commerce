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
if(is_admin()){
    /* Only the closed staging site is provisioned automatically. Never change
       production taxonomy, existing URLs, approvals, or product assignments. */
    add_action('admin_init',static function(){
        if(!current_user_can('manage_woocommerce')||!current_user_can('publish_pages')||!function_exists('sdc_v52_staging_enabled')||!sdc_v52_staging_enabled()||(string)get_option('blog_public')!=='0'||get_option('sdc_kr_catalog_seed_v56')==='yes')return;
        if(!add_option('sdc_kr_catalog_v56_lock',time(),'','no'))return;
        try{
            $root=sdc_rseo_create('kr','kryvyi-rih','Будівельні матеріали у Кривому Розі',0,0,'publish');
            $rootdata=sdc_rseo_data($root);
            if(get_post_status($root)!=='publish'||($rootdata['mode']??'multi')!=='multi')return;
            $missing=[];$ids=[];
            $seed=static function(array $nodes,int $parent)use(&$seed,&$missing,&$ids){
                foreach($nodes as $order=>$node){
                    [$slug,$label,$children]=$node;
                    $t=get_term_by('slug',$slug,'product_cat');
                    if(!$t&&!empty($node[3])){
                        $taxparent=get_term_by('slug',$node[3],'product_cat');
                        if($taxparent){
                            $made=wp_insert_term($label,'product_cat',['slug'=>$slug,'parent'=>(int)$taxparent->term_id]);
                            if(!is_wp_error($made))$t=get_term((int)$made['term_id'],'product_cat');
                        }
                    }
                    if(!$t||is_wp_error($t)){$missing[]=$slug;continue;}
                    $id=sdc_rseo_create('kr',$slug,$label.' у Кривому Розі',(int)$t->term_id,$parent,'publish');
                    $d=sdc_rseo_data($id);
                    if((int)get_post_field('post_parent',$id)!==$parent){
                        $missing[]=$slug.': existing URL retained';continue;
                    }
                    $ids[]=$id;
                    if(empty($d['approved'])){
                        $d['catalog_label']=$label;unset($d['catalog_hidden']);
                        update_post_meta($id,'_sdc_rseo',$d);
                        wp_update_post(['ID'=>$id,'menu_order'=>$order]);
                    }
                    $seed($children,$id);
                }
            };
            $seed(sdc_kr_catalog_v56(),$root);
            // Hide earlier unapproved grouped preview categories from navigation.
            // Their URLs and contents remain intact and noindex.
            foreach(sdc_rseo_pages('kr') as $p){
                $d=sdc_rseo_data($p->ID);
                if((int)$p->post_parent===$root&&!in_array((int)$p->ID,$ids,true)&&empty($d['approved'])){
                    $d['catalog_hidden']=true;update_post_meta($p->ID,'_sdc_rseo',$d);
                }
            }
            update_option('sdc_kr_catalog_v56_missing',$missing,false);
            if(!$missing)update_option('sdc_kr_catalog_seed_v56','yes',false);
        }catch(Throwable $e){update_option('sdc_kr_catalog_v56_error',sanitize_text_field($e->getMessage()),false);}
        finally{delete_option('sdc_kr_catalog_v56_lock');}
    },37);
}
