<?php
/**
 * SDC staging catalog import v2. CLI only, explicit create/update by SKU.
 * Never changes prices, stock, publication state of existing products or deletes data.
 */
if (!defined('WP_CLI') || !WP_CLI) exit;
$base = '/home/fv630979/sdc-dev.mrseo.com.ua';
if (realpath(ABSPATH) !== $base.'/www'
    || rtrim((string)get_option('home'),'/') !== 'https://www.sdc-dev.mrseo.com.ua'
    || rtrim((string)get_option('siteurl'),'/') !== 'https://www.sdc-dev.mrseo.com.ua'
    || (string)get_option('blog_public') !== '0'
    || !class_exists('WC_Product_Simple') || !taxonomy_exists('product_cat')) {
    WP_CLI::error('Refusing: expected noindex SDC staging WooCommerce.');
}
$file = $args[0] ?? '';
if (!is_string($file) || !is_file($file) || filesize($file)>1048576
    || !str_starts_with((string)realpath($file),$base.'/repository/catalog/')) WP_CLI::error('Invalid manifest path.');
$lock=fopen($base.'/catalog-import.lock','c');
if (!$lock || !flock($lock,LOCK_EX|LOCK_NB)) WP_CLI::error('Catalog importer is busy.');
require_once get_template_directory().'/inc/url-standard.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/image.php';
$fail=static function($message){throw new RuntimeException($message);};
$plain=static fn($v,$max=240)=>is_string($v)&&trim($v)!==''&&strlen($v)<=$max&&sanitize_text_field($v)===$v;
$slug_ok=static fn($v)=>is_string($v)&&preg_match('/^[a-z0-9][a-z0-9-]{0,79}$/D',$v);
$keys=static function($v,$allowed)use($fail){if(!is_array($v)||array_diff(array_keys($v),$allowed))$fail('Unknown or invalid fields.');};
$approved_hosts=['sdc.ua','www.sdc.ua','sdc.kr.ua','www.sdc.kr.ua','sdc-stroy.com.ua','www.sdc-stroy.com.ua'];
$remote_ok=static function($url)use($approved_hosts){
    if(!is_string($url)||strlen($url)>2048||preg_match('/[\x00-\x20]/',$url))return false;
    $u=wp_parse_url($url);
    return is_array($u)&&($u['scheme']??'')==='https'&&in_array(strtolower($u['host']??''),$approved_hosts,true)
        &&!isset($u['user'])&&!isset($u['pass'])&&!isset($u['port'])&&!isset($u['fragment'])&&wp_http_validate_url($url);
};
$check_seo=static function($v)use($keys,$plain,$fail){
    $keys($v,['title','description']);
    foreach($v as $k=>$value)if(!$plain($value,1024))$fail('Invalid SEO text.');
};
$set_seo=static function($type,$id,$seo){
    foreach($seo as $k=>$v){
        if($type==='term')update_term_meta($id,'_sdc_seo_'.$k,$v);
        else update_post_meta($id,'_sdc_seo_'.$k,$v);
        $got=$type==='term'?get_term_meta($id,'_sdc_seo_'.$k,true):get_post_meta($id,'_sdc_seo_'.$k,true);
        if($got!==$v)throw new RuntimeException('SEO readback mismatch.');
    }
};
$import_image=static function($spec,$sku,$fixture)use($base,$fail){
    $tmp=wp_tempnam('sdc-catalog-image');
    if(!$tmp)$fail('Cannot allocate temporary image.');
    try {
        if(isset($spec['fixture'])){
            if(!$fixture || $spec['fixture']!=='media-transfer-check.webp')$fail('Fixture only for synthetic test.');
            $src=$base.'/repository/themes/sdc-premium/media-transfer-check.webp';
            if(!is_file($src)||!copy($src,$tmp))$fail('Fixture missing.');
        }else{
            $r=wp_safe_remote_get($spec['url'],['timeout'=>15,'redirection'=>0,'stream'=>true,'filename'=>$tmp,'limit_response_size'=>8388609,'sslverify'=>true]);
            if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200)$fail('Image source failed (direct HTTPS 200 required).');
        }
        clearstatcache(true,$tmp);
        $size=filesize($tmp);
        $info=@getimagesize($tmp);
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$info['mime']??'']??'';
        if(!$size||$size>8388608||!$info||!$ext||$info[0]>5000||$info[1]>5000||$info[0]*$info[1]>12000000)$fail('Invalid or oversized raster image.');
        $digest=hash_file('sha256',$tmp);
        $identity=hash('sha256',strtolower($sku)."\0".$digest."\0".$spec['alt']);
        $ids=get_posts(['post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>2,'fields'=>'ids','meta_key'=>'_sdc_import_image_identity','meta_value'=>$identity,'no_found_rows'=>true]);
        foreach($ids as $id){
            $existing=get_attached_file($id);
            if($existing&&is_file($existing)&&get_post_meta($id,'_wp_attachment_image_alt',true)===$spec['alt'])return (int)$id;
        }
        $filename=sanitize_file_name(strtolower($sku).'-'.substr($digest,0,12).'.'.$ext);
        $type=wp_check_filetype_and_ext($tmp,$filename);
        if(($type['ext']??'')!==$ext)$fail('Image extension check failed.');
        $id=media_handle_sideload(['name'=>$filename,'tmp_name'=>$tmp],0,$spec['alt']);
        if(is_wp_error($id))$fail('WordPress media import failed: '.$id->get_error_code());
        update_post_meta($id,'_sdc_import_image_identity',$identity);
        update_post_meta($id,'_sdc_import_image_sha256',$digest);
        update_post_meta($id,'_wp_attachment_image_alt',$spec['alt']);
        if(!get_attached_file($id)||!is_file(get_attached_file($id))||get_post_meta($id,'_wp_attachment_image_alt',true)!==$spec['alt'])$fail('Attachment readback failed.');
        return (int)$id;
    }finally{if(is_file($tmp))unlink($tmp);}
};
try{
    $raw=file_get_contents($file);
    $data=json_decode($raw,true,32,JSON_THROW_ON_ERROR);
    $keys($data,['categories','products','structure_version']);
    $structure=($data['structure_version']??'')==='sdc-unified-v1';
    if(isset($data['structure_version'])&&!$structure)$fail('Unknown structure version.');
    // Exact, one-time migration of empty staging seed categories only.
    $approved_seed_moves=[
        'gazobeton'=>['Газобетон','','Газобетон','budivelni-bloky'],
        'cement'=>['Цемент','','Цемент','cement-ta-sypuchi'],
        'uteplennia'=>['Системи утеплення фасадів','','Утеплення та ізоляція',''],
        'armatura'=>['Арматура','','Композитна арматура та сітка',''],
    ];
    $seed_changes=[];
    if(!isset($data['categories'],$data['products'])||!is_array($data['categories'])||!array_is_list($data['categories'])||!is_array($data['products'])||!array_is_list($data['products'])||count($data['categories'])>($structure?160:100)||count($data['products'])>100)$fail('Expected lists; maximum 100 products and 100 categories (160 for approved structure manifest).');
    $seen=[];$ids=[];$skus=[];$existing=[];$image_count=0;$pilot_terms=[];
    $pilot_allow=[
        'SDC-PILOT-BRICK-M100'=>['https://sdc.ua/ua/kirpich-ryadovoy-m100-polnotelyy-keramicheskiy/','рядовой М100'],
        'SDC-PILOT-BRICK-M200'=>['https://sdc.ua/ua/ryadovoy-kirpich/4576/','рядовой М200'],
        'SDC-PILOT-BRICK-KAGAMLIK'=>['https://sdc.ua/ua/kyrpych-riadovoi-m100-polnotelyi-keramycheskyi-250kh120kh65-kahamlyk/','kagamlik'],
    ];
    $pilot_labels=['pa_brand'=>'Бренд','pa_strength'=>'Марка міцності','pa_brick-body'=>'Повнотілість','pa_format'=>'Формат'];

    foreach($data['categories'] as $c){
        $keys($c,['slug','name','parent','description','seo']);
        if(!$slug_ok($c['slug']??null)||!$plain($c['name']??null)||isset($seen[$c['slug']]))$fail('Invalid or duplicate category.');
        $parent=$c['parent']??'';
        if($parent!==''&&(!$slug_ok($parent)||!isset($seen[$parent])))$fail('Parent must precede child.');
        if(isset($c['description'])&&(!is_string($c['description'])||strlen($c['description'])>20000))$fail('Invalid category description.');
        if(isset($c['seo']))$check_seo($c['seo']);
        $term=get_term_by('slug',$c['slug'],'product_cat');
        if($term){
            if($term->name!==$c['name']||(int)$term->parent!==($parent===''?0:($ids[$parent]??-1))){
                $rule=$approved_seed_moves[$c['slug']]??null;
                if(!$structure||!$rule||$term->name!==$rule[0]||(int)$term->parent!==0||$c['name']!==$rule[2]||$parent!==$rule[3])$fail('Existing category conflict: '.$c['slug']);
                $objects=get_objects_in_term((int)$term->term_id,'product_cat');
                $children=get_terms(['taxonomy'=>'product_cat','parent'=>(int)$term->term_id,'hide_empty'=>false,'fields'=>'ids']);
                if(is_wp_error($objects)||is_wp_error($children)||!empty($objects)||!empty($children))$fail('Refusing to restructure non-empty seed category: '.$c['slug']);
                $seed_changes[$c['slug']]=true;
            }
            $ids[$c['slug']]=(int)$term->term_id;
        }
        $seen[$c['slug']]=true;
    }
    foreach($data['products'] as $p){
        $keys($p,['sku','mode','name','slug','categories','description','short_description','attributes','images','seo','fixture','pilot_source']);
        $sku=$p['sku']??null;$mode=$p['mode']??'create';
        if(!is_string($sku)||!preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]{0,79}$/D',$sku)||isset($skus[strtolower($sku)])||!in_array($mode,['create','update','upsert'],true))$fail('Invalid or duplicate SKU/mode.');
        $skus[strtolower($sku)]=true;
        if(isset($p['slug'])&&(!is_string($p['slug'])||strlen($p['slug'])>120||!sdc_latin_slug_valid($p['slug'])))$fail('Invalid product slug.');
        $pilot=isset($p['pilot_source']);
        if($pilot){
            $keys($p['pilot_source'],['url','sku']);
            if(!$structure||!isset($pilot_allow[$sku])||[$p['pilot_source']['url']??'', $p['pilot_source']['sku']??'']!==$pilot_allow[$sku]||($p['categories']??[])!==['riadova-tsehla']||$mode!=='upsert'||isset($p['fixture']))$fail('Unapproved staging pilot.');
        }

        $id=wc_get_product_id_by_sku($sku);
        if($id){
            $obj=wc_get_product($id);
            if(!$obj||!$obj->is_type('simple')||get_post_status($id)==='trash'||$obj->get_sku()!==$sku)$fail('SKU conflicts with unsupported product: '.$sku);
            if($pilot&&($obj->get_meta('_sdc_pilot_source_url',true)!==$p['pilot_source']['url']||$obj->get_price('edit')!==''))$fail('Refusing to overwrite non-pilot or priced product.');
            $existing[$sku]=(int)$id;
        }elseif($mode==='update')$fail('Update target not found: '.$sku);
        if((!$id||isset($p['name']))&&!$plain($p['name']??null))$fail('Missing or invalid product name.');
        if(!$id||isset($p['categories'])){
            if(!isset($p['categories'])||!is_array($p['categories'])||!array_is_list($p['categories'])||count($p['categories'])<1||count($p['categories'])>20)$fail('Invalid categories.');
            foreach($p['categories'] as $s)if(!$slug_ok($s)||!isset($seen[$s]))$fail('Unknown product category.');
        }
        foreach(['description','short_description'] as $k)if(isset($p[$k])&&(!is_string($p[$k])||strlen($p[$k])>30000))$fail('Invalid product description.');
        if(isset($p['seo']))$check_seo($p['seo']);
        if(isset($p['attributes'])){
            if(!is_array($p['attributes'])||!array_is_list($p['attributes'])||count($p['attributes'])>30)$fail('Invalid attributes.');
            $attribute_keys=[];
            foreach($p['attributes'] as $a){
                $keys($a,['name','values','taxonomy']);
                if(!$plain($a['name']??null,120)||!isset($a['values'])||!is_array($a['values'])||!array_is_list($a['values'])||count($a['values'])<1||count($a['values'])>20)$fail('Invalid attribute.');
                $ak=sanitize_title($a['name']);
                if(isset($a['taxonomy'])){
                    if(!is_string($a['taxonomy'])||!preg_match('/^pa_[a-z0-9-]{1,28}$/D',$a['taxonomy']))$fail('Invalid global attribute taxonomy.');
                    if($pilot&&isset($pilot_labels[$a['taxonomy']])&&$a['name']===$pilot_labels[$a['taxonomy']]){
                        $pilot_terms[$a['taxonomy']]??=[];
                    }elseif(!taxonomy_exists($a['taxonomy'])||!wc_attribute_taxonomy_id_by_name($a['taxonomy']))$fail('Global attribute must be provisioned first.');
                    $ak=$a['taxonomy'];
                }
                if(!$ak||isset($attribute_keys[$ak]))$fail('Duplicate attribute.');
                $attribute_keys[$ak]=true;
                foreach($a['values'] as $v){
                    if(!$plain($v,240))$fail('Invalid attribute value.');
                    if(isset($a['taxonomy'])){
                        if($pilot&&isset($pilot_terms[$a['taxonomy']]))$pilot_terms[$a['taxonomy']][$v]=true;
                        elseif(!get_term_by('name',$v,$a['taxonomy']))$fail('Global attribute value must be provisioned first.');
                    }
                }
            }
        }
        $fixture=($p['fixture']??false)===true;
        if(isset($p['fixture'])&&(!$fixture||!in_array($sku,['SDC-TEST-001','SDC-TEST-MEDIA-002'],true)||($id&&$obj->get_status()!=='draft')))$fail('Fixture not allowed.');
        if(isset($p['images'])){
            if(!is_array($p['images'])||!array_is_list($p['images'])||count($p['images'])<1||count($p['images'])>6)$fail('Invalid image list.');
            $image_count+=count($p['images']);
            if($image_count>100)$fail('Maximum 100 images per manifest; split large imports.');
            foreach($p['images'] as $im){
                $keys($im,['url','fixture','alt']);
                if(!$plain($im['alt']??null,500)||isset($im['url'])===isset($im['fixture']))$fail('Invalid image fields.');
                if(isset($im['fixture'])){if(!$fixture||$im['fixture']!=='media-transfer-check.webp')$fail('Invalid fixture image.');}
                elseif(!$remote_ok($im['url']))$fail('Image URL not in HTTPS SDC allowlist.');
            }
        }
    }
    // Provision only the four explicitly allowed pilot attribute taxonomies, after preflight.
    foreach($pilot_terms as $tax=>$values){
        $slug=substr($tax,3);
        $attribute_id=wc_attribute_taxonomy_id_by_name($tax);
        if(!$attribute_id){
            $attribute_id=wc_create_attribute(['name'=>$pilot_labels[$tax],'slug'=>$slug,'type'=>'select','order_by'=>'name','has_archives'=>false]);
            if(is_wp_error($attribute_id)||!$attribute_id)$fail('Pilot attribute creation failed.');
        }
        // New WC attributes are normally registered on the next request. Register locally for this CLI run.
        if(!taxonomy_exists($tax)){
            $registered=register_taxonomy($tax,['product'],['hierarchical'=>true,'public'=>false,'show_ui'=>false,'query_var'=>true,'rewrite'=>false]);
            if(is_wp_error($registered))$fail('Pilot taxonomy registration failed.');
        }
        foreach(array_keys($values) as $v)if(!get_term_by('name',$v,$tax)){
            $term=wp_insert_term($v,$tax);
            if(is_wp_error($term))$fail('Pilot attribute term creation failed.');
        }
    }
    $counts=['created'=>0,'updated'=>0,'skipped'=>0,'images_linked'=>0,'categories'=>0];
    foreach($data['categories'] as $c){
        $s=$c['slug'];
        if(!isset($ids[$s])){
            $parent=$c['parent']??'';
            $r=wp_insert_term($c['name'],'product_cat',['slug'=>$s,'parent'=>$parent===''?0:$ids[$parent]]);
            if(is_wp_error($r))$fail('Category creation failed: '.$r->get_error_code());
            $ids[$s]=(int)$r['term_id'];
            $term=get_term($ids[$s],'product_cat');
            if(!$term||is_wp_error($term)||$term->slug!==$s)$fail('Category readback mismatch.');
        }
        if(isset($seed_changes[$s])){
            $parent=$c['parent']??'';
            $r=wp_update_term($ids[$s],'product_cat',['name'=>$c['name'],'slug'=>$s,'parent'=>$parent===''?0:$ids[$parent]]);
            if(is_wp_error($r))$fail('Seed structure update failed: '.$r->get_error_code());
        }
        $actual=get_term($ids[$s],'product_cat');
        if(!$actual||is_wp_error($actual)||$actual->slug!==$s||$actual->name!==$c['name']||(int)$actual->parent!==(!empty($c['parent'])?$ids[$c['parent']]:0))$fail('Category structure readback failed: '.$s);
        if(isset($c['description'])){
            $r=wp_update_term($ids[$s],'product_cat',['description'=>wp_kses_post($c['description'])]);
            if(is_wp_error($r))$fail('Category description update failed.');
        }
        if(isset($c['seo']))$set_seo('term',$ids[$s],$c['seo']);
        $counts['categories']++;
    }
    $fixtures=[];
    foreach($data['products'] as $p){
        $sku=$p['sku'];$mode=$p['mode']??'create';$id=$existing[$sku]??0;
        if($id&&$mode==='create'){$counts['skipped']++;continue;}
        $obj=$id?wc_get_product($id):new WC_Product_Simple();
        $pilot=isset($p['pilot_source']);
        $status=$id?$obj->get_status():($pilot?'publish':'draft');
        $old_price=$obj->get_regular_price('edit');$old_stock=$obj->get_stock_quantity('edit');$old_sale=$obj->get_sale_price('edit');
        if(!$id){$obj->set_sku($sku);$obj->set_status('draft');$obj->set_slug($p['slug']??sdc_latin_slug($p['name'],'product'));}
        $old_slug=$id?$obj->get_slug('edit'):'';
        if($pilot){
            $obj->update_meta_data('_sdc_pilot_source_url',$p['pilot_source']['url']);
            $obj->update_meta_data('_sdc_pilot_source_sku',$p['pilot_source']['sku']);
        }
        if(isset($p['name']))$obj->set_name($p['name']);
        if(isset($p['categories']))$obj->set_category_ids(array_values(array_unique(array_map(static fn($s)=>$ids[$s],$p['categories']))));
        if(isset($p['description']))$obj->set_description(wp_kses_post($p['description']));
        if(isset($p['short_description']))$obj->set_short_description(wp_kses_post($p['short_description']));
        if(isset($p['attributes'])){
            $attrs=$obj->get_attributes('edit');
            foreach($p['attributes'] as $a){
                $key=$a['taxonomy']??sanitize_title($a['name']);
                if(isset($attrs[$key])&&$attrs[$key]->is_taxonomy()&&!isset($a['taxonomy']))$fail('Refusing to replace global attribute with local attribute.');
                $options=$a['values'];$attribute_id=0;
                if(isset($a['taxonomy'])){
                    $attribute_id=wc_attribute_taxonomy_id_by_name($key);$options=[];
                    foreach($a['values'] as $v){$t=get_term_by('name',$v,$key);if(!$t)$fail('Global term disappeared.');$options[]=(int)$t->term_id;}
                    $options=array_values(array_unique($options));
                }
                $att=new WC_Product_Attribute();$att->set_id($attribute_id);$att->set_name($a['taxonomy']??$a['name']);$att->set_options($options);$att->set_visible(true);$att->set_variation(false);$att->set_position(isset($attrs[$key])?$attrs[$key]->get_position():count($attrs));$attrs[$key]=$att;
            }
            $obj->set_attributes(array_values($attrs));
        }
        $media=[];
        if(isset($p['images'])){
            foreach($p['images'] as $im)$media[]=$import_image($im,$sku,($p['fixture']??false)===true);
            $media=array_values(array_unique($media));$obj->set_image_id($media[0]);$obj->set_gallery_image_ids(array_slice($media,1));
        }
        if($pilot&&!$id)$obj->set_status('publish');
        $saved=$obj->save();if(!$saved)$fail('Product save failed.');
        if(isset($p['seo']))$set_seo('post',$saved,$p['seo']);
        $check=wc_get_product($saved);
        if(!$check||$check->get_status()!==$status||$check->get_sku()!==$sku||$check->get_regular_price('edit')!==$old_price||$check->get_sale_price('edit')!==$old_sale||$check->get_stock_quantity('edit')!==$old_stock)$fail('Product identity/status/price/stock readback mismatch.');
        if((!$id&&!sdc_latin_slug_valid($check->get_slug('edit')))||($id&&$old_slug!==''&&$check->get_slug('edit')!==$old_slug))$fail('Product URL readback mismatch.');
        if(isset($p['name'])&&$check->get_name('edit')!==$p['name'])$fail('Product name readback mismatch.');
        foreach(['description','short_description'] as $k)if(isset($p[$k])&&$check->{'get_'.$k}('edit')!==wp_kses_post($p[$k]))$fail('Description readback mismatch.');
        if(isset($p['categories'])){$want=array_values(array_unique(array_map(static fn($s)=>$ids[$s],$p['categories'])));$got=array_map('intval',$check->get_category_ids('edit'));sort($want);sort($got);if($want!==$got)$fail('Product category readback mismatch.');}
        if(isset($p['attributes']))foreach($p['attributes'] as $a){
            $key=$a['taxonomy']??sanitize_title($a['name']);$at=$check->get_attributes('edit')[$key]??null;
            if(!$at)$fail('Attribute readback missing.');
            if(isset($a['taxonomy'])){
                $want=[];foreach($a['values'] as $v){$t=get_term_by('name',$v,$key);if(!$t)$fail('Global term missing.');$want[]=(int)$t->term_id;}
                $actual=array_map('intval',$at->get_options());$want=array_values(array_unique($want));sort($actual);sort($want);
                if(!$at->is_taxonomy()||$actual!==$want)$fail('Global attribute readback mismatch.');
            }elseif($at->get_options()!==$a['values'])$fail('Attribute readback mismatch.');
        }
        if($media&&((int)$check->get_image_id()!==$media[0]||array_map('intval',$check->get_gallery_image_ids())!==array_slice($media,1)))$fail('Product media readback mismatch.');
        $counts[$id?'updated':'created']++;$counts['images_linked']+=count($media);
        if(($p['fixture']??false)===true){
            if($check->get_status()!=='draft'||!$media)$fail('Fixture must remain draft with image.');
            $fixtures[$sku]=['verified'=>true,'id'=>(int)$saved,'image_url'=>wp_get_attachment_url($media[0])];
        }
        WP_CLI::log(($id?'UPDATED: ':'CREATED DRAFT: ').$sku.' #'.$saved);
    }
    // A public receipt contains only synthetic fixture IDs and image URL, never real catalog records.
    if($fixtures){
        $dir=realpath(get_template_directory());
        if($dir!==$base.'/www/wp-content/themes/sdc-premium')$fail('Unexpected theme receipt directory.');
        $tmp=tempnam($dir,'.sdc-receipt-');
        if(!$tmp)$fail('Receipt temp failed.');
        $receipt=['schema'=>2,'manifest_sha256'=>hash('sha256',$raw),'fixtures'=>$fixtures,'verified'=>true];
        if(file_put_contents($tmp,wp_json_encode($receipt),LOCK_EX)===false||!chmod($tmp,0644)||!rename($tmp,$dir.'/catalog-smoke-receipt.json')){if(is_file($tmp))unlink($tmp);$fail('Receipt write failed.');}
    }
    if($structure){
        $dir=realpath(get_template_directory());
        if($dir!==$base.'/www/wp-content/themes/sdc-premium')$fail('Unexpected structure receipt directory.');
        $terms=[];
        foreach($data['categories'] as $c){
            $term=get_term($ids[$c['slug']],'product_cat');
            $url=get_term_link($term);
            if(is_wp_error($url))$fail('Category URL unavailable.');
            $terms[]=['slug'=>$term->slug,'name'=>$term->name,'parent'=>$c['parent']??'','id'=>(int)$term->term_id,'url'=>$url];
        }
        $receipt=['schema'=>'sdc-unified-v1','manifest_sha256'=>hash('sha256',$raw),'categories'=>$terms,'verified'=>true];
        $tmp=tempnam($dir,'.sdc-structure-');
        if(!$tmp||file_put_contents($tmp,wp_json_encode($receipt),LOCK_EX)===false||!chmod($tmp,0644)||!rename($tmp,$dir.'/catalog-structure-receipt.json')){if($tmp&&is_file($tmp))unlink($tmp);$fail('Structure receipt write failed.');}
    }
    WP_CLI::success('SDC catalog v2 verified: '.wp_json_encode($counts));
}catch(Throwable $e){WP_CLI::error('Catalog import stopped; earlier writes may remain: '.$e->getMessage());}
