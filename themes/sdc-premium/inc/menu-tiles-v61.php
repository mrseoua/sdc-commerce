<?php
defined('ABSPATH') || exit;
/* V70: one verified local packshot registry for every KR storefront template. */
function sdc_kr_packshot_registry(): array {
    static $registry=null;
    if($registry!==null)return $registry;
    $file=get_template_directory().'/assets/menu/kr-packshots/sources.json';
    $data=is_readable($file)?json_decode((string)file_get_contents($file),true):null;
    return $registry=is_array($data)?$data:[];
}
function sdc_kr_packshot_url(string $slug): string {
    if(!preg_match('/^[a-z0-9-]+$/D',$slug))return '';
    $data=sdc_kr_packshot_registry()[$slug]??[];
    if(!empty($data['review_required'])||empty($data['sha256']))return '';
    $path='/assets/menu/kr-packshots/'.$slug.'.webp';
    if(!is_readable(get_template_directory().$path))return '';
    return add_query_arg('v',substr((string)$data['sha256'],0,12),get_template_directory_uri().$path);
}
/* V71: resolve actual local product images for categories not yet in the packshot registry.
 * Never claim product availability from a category photograph. Bound per-category lookup.
 * Only exact category assignments, no ancestor/sibling substitution or editorial thumbnails.
 */
function sdc_kr_category_photo($term,array &$used): string {
    if(!$term||is_wp_error($term))return '';
    if($src=sdc_kr_packshot_url((string)$term->slug))return $src;
    if(!function_exists('sdc_rseo_products'))return '';
    static $candidates=[];
    $id=(int)$term->term_id;
    if(!array_key_exists($id,$candidates)){
        $key='sdc_kr_photo_v71_'.$id;
        $cached=get_transient($key);
        $candidates[$id]=is_array($cached)?$cached:[];
        if(!is_array($cached)){
        // Directly assigned products from this region; never use stock or products from another city.
        foreach(sdc_rseo_products('kr',$id,12) as $product){
            if(!$product->is_visible()||!in_array($id,array_map('intval',$product->get_category_ids()),true)||!$product->get_image_id())continue;
            $info=wp_get_attachment_image_src($product->get_image_id(),'medium_large');
            if(!$info||$info[1]<90||$info[2]<90||max($info[1],$info[2])/min($info[1],$info[2])>3)continue;
            if(preg_match('/\.svg(?:\?|$)/i',$info[0]))continue;
            $candidates[$id][]=$info[0];
        }
        set_transient($key,array_values(array_unique($candidates[$id])),empty($candidates[$id])?15*MINUTE_IN_SECONDS:6*HOUR_IN_SECONDS);
        }
    }
    foreach($candidates[$id] as $src){
        if(isset($used[$src])&&$used[$src]!==$id)continue;
        $used[$src]=$id;return $src;
    }
    return '';
}

function sdc_kr_packshot_credits(array $terms): void {
    $registry=sdc_kr_packshot_registry();$credits=[];$illustrative=false;
    foreach($terms as $term){
        if(!$term||is_wp_error($term)||isset($credits[$term->slug]))continue;
        $data=$registry[$term->slug]??[];
        if(!sdc_kr_packshot_url($term->slug))continue;
        if(!empty($data['generated'])&&($data['source_type']??'')==='category_illustration')$illustrative=true;
        if(empty($data['credit']))continue;
        $credits[$term->slug]=[$term->name,$data];
    }
    if($illustrative)echo '<p class="sdc-kr-photo-note">Зображення окремих категорій ілюстративні; не є фотографіями конкретних товарів.</p>';
    if(!$credits)return;
    echo '<details class="sdc-kr-photo-credits"><summary>Джерела фотографій</summary><ul>';
    foreach($credits as [$name,$data]){
        echo '<li>'.esc_html($name).': ';
        if(!empty($data['source_page']))echo '<a href="'.esc_url($data['source_page']).'" rel="noopener noreferrer" target="_blank">'.esc_html($data['credit']).'</a>';
        else echo esc_html($data['credit']);
        if(!empty($data['license_url'])&&!empty($data['license']))echo ' · <a href="'.esc_url($data['license_url']).'" rel="noopener noreferrer" target="_blank">'.esc_html(str_starts_with($data['license'],'CC')?$data['license']:'Джерело').'</a>';
        echo ' · адаптовано фон та розмір.</li>';
    }
    echo '</ul></details>';
}

// V61: compact catalogue tiles. A category thumbnail always wins over decorative art.
function sdc_mm_tile_image($term,string $root_slug,array $directions,array $groups,array $art,string $assets): string {
    $id=(int)$term->term_id;
    $thumb=(int)get_term_meta($id,'thumbnail_id',true);
    if($thumb&&($src=wp_get_attachment_image_url($thumb,'medium_large')))return $src;
    $slug=$term->slug;
    $exact=[
      'gazobeton'=>'assets/menu/groups/gas-blocks-0f70d95f5779.webp',
      'keramichni-bloky'=>'assets/menu/groups/ceramic-blocks-df6920182198.webp',
      'profnastyl'=>'assets/menu/groups/profile-sheets-750e77a36d3e.webp',
      'shtakhetnyk'=>'assets/menu/groups/fence-7142f37344bc.webp',
      'osb-plyty'=>'assets/menu/groups/sheet-materials.webp',
      'hipsokarton'=>'assets/menu/groups/sheet-materials.webp',
      'profil-dlia-hipsokartonu'=>'assets/menu/groups/drywall-profile.webp',
      'cement'=>'assets/menu/groups/cement-binder-53214fc1decc.webp',
      'cement-m400'=>'assets/menu/groups/cement-binder-53214fc1decc.webp',
      'cement-m500'=>'assets/menu/groups/cement-binder-53214fc1decc.webp',
      'metalocherepytsia'=>'assets/menu/groups/metal-roof-72f48444ee67.webp',
      'trotuarna-plytka'=>'assets/menu/groups/paving-ecad37ef01ff.webp',
      'kompozytna-armatura'=>'assets/menu/groups/rebar-rods.webp',
      'kompozytna-sitka'=>'assets/menu/groups/rebar-mesh.webp',
      'klei-dlia-hazobetonu'=>'assets/menu/groups/adhesives-3bc2a482fb8a.webp',
    ];
    // Distinguish block shapes with dedicated illustrations instead of a misleading shared photograph.
    if(in_array($slug,['stinovyi-hazobeton','perehorodkovyi-hazobeton','hazobetonovi-u-bloky','hazobetonovi-peremychky'],true))return $assets.'assets/menu/tiles/'.$slug.'.svg';
    $path=$exact[$slug]??($directions[$slug]['image']??'');
    if(!$path){
        foreach($groups[$root_slug]??[] as [$heading,$slugs]){
            if(in_array($slug,$slugs,true)&&!empty($art[$root_slug][$heading][0])){$path=$art[$root_slug][$heading][0];break;}
        }
    }
    return $path&&is_readable(get_template_directory().'/'.$path)?$assets.$path:'';
}
function sdc_mm_tile($term,string $url,string $image,string $root_slug,bool $child=false,string $label='',string $attribute='',bool $material_icon=false):void {
    if(!$url)return;
    // V73: retain attribution for actual registered category visuals outside the menu.
    if($material_icon&&$image&&$image===sdc_kr_packshot_url((string)$term->slug)){
        $GLOBALS['sdc_menu_credit_terms'][(string)$term->slug]=$term;
    }
    ?>
    <a class="sdc-mm-tile" href="<?php echo esc_url($url); ?>" <?php if($child): ?>data-mm-child="<?php echo esc_attr($term->slug); ?>"<?php else: ?>data-mm-catalog-tile="<?php echo esc_attr($term->slug); ?>"<?php endif; ?><?php if($attribute==='leaf')echo ' data-mm-local-leaf';if($attribute==='related')echo ' data-mm-gas-related'; ?>>
      <span class="sdc-mm-tile-media"><?php if($material_icon&&!$image): ?><span data-mm-photo-missing aria-hidden="true"></span><?php elseif($image): ?><img src="<?php echo esc_url($image); ?>" width="210" height="126" alt="" loading="lazy" decoding="async" data-mm-art><?php else:sdc_menu_material_icon($root_slug);endif; ?></span>
      <span class="sdc-mm-tile-label"><?php echo esc_html($label?:$term->name); ?></span>
    </a>
    <?php
}
