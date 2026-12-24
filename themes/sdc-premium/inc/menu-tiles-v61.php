<?php
defined('ABSPATH') || exit;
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
    ?>
    <a class="sdc-mm-tile" href="<?php echo esc_url($url); ?>" <?php if($child): ?>data-mm-child="<?php echo esc_attr($term->slug); ?>"<?php else: ?>data-mm-catalog-tile="<?php echo esc_attr($term->slug); ?>"<?php endif; ?><?php if($attribute==='leaf')echo ' data-mm-local-leaf';if($attribute==='related')echo ' data-mm-gas-related'; ?>>
      <?php if($material_icon&&!$image): ?><span data-mm-photo-missing hidden aria-hidden="true"></span><?php else: ?><span class="sdc-mm-tile-media"><?php if($image): ?><img src="<?php echo esc_url($image); ?>" width="210" height="126" alt="" loading="lazy" decoding="async" data-mm-art><?php else:sdc_menu_material_icon($root_slug);endif; ?></span><?php endif; ?>
      <span class="sdc-mm-tile-label"><?php echo esc_html($label?:$term->name); ?></span>
    </a>
    <?php
}
