<?php
// Offline UI fixture: actual theme PHP, CSS, JS and current taxonomy manifest.
// Never deployed or served by WordPress.
define('ABSPATH',__DIR__.'/');
define('SDC_MENU_FIXTURE',true);
function taxonomy_exists($t){return $t==='product_cat';}
function get_terms($args){global $fixture_terms;return $fixture_terms;}
function is_wp_error($v){return false;}
function get_option($v){return 0;}
function get_term_meta($id,$key,$single=false){return 0;}
function get_template_directory(){return dirname(__DIR__).'/themes/sdc-premium';}
function get_term_link($t){return 'https://www.sdc-dev.mrseo.com.ua/product-category/'.$t->slug.'/';}
function esc_attr($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function esc_html($v){return esc_attr($v);}
function esc_url($v){return esc_attr($v);}
function esc_attr_e($v,$domain=''){echo esc_attr($v);}
function esc_html_e($v,$domain=''){echo esc_html($v);}
$root=dirname(__DIR__);
$data=json_decode(file_get_contents($root.'/catalog/current.json'),true,32,JSON_THROW_ON_ERROR);
$fixture_terms=[];$ids=[];
foreach($data['categories'] as $i=>$c){$id=$i+1;$ids[$c['slug']]=$id;$fixture_terms[]=(object)['term_id'=>$id,'slug'=>$c['slug'],'name'=>$c['name'],'parent'=>isset($c['parent'])?$ids[$c['parent']]:0];}
require $root.'/themes/sdc-premium/inc/catalog-directions.php';
require $root.'/themes/sdc-premium/inc/catalog-tree.php';
$shop='https://www.sdc-dev.mrseo.com.ua/shop/';
$assets='themes/sdc-premium/';
$home_section=static fn($id)=>'#'.$id;
$icon=static function($name){echo '<svg class="sp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>';};
?>
<!doctype html><html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="themes/sdc-premium/style.css"><link rel="stylesheet" href="themes/sdc-premium/assets/store-header.css"></head><body>
<header class="sp-site-header"><div class="sp-header"><div class="sp-wrap sp-mainbar"><a class="sp-logo" href="#">SDC</a><a class="sp-btn sp-catalog-trigger" id="sp-catalog-trigger" href="<?php echo esc_url($shop); ?>" aria-controls="sp-mega"><span class="sp-menu-symbol"><?php $icon('menu'); ?></span><span>Каталог товарів</span><svg class="sp-mega-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a><span style="flex:1"></span></div><nav class="sp-nav"><div class="sp-wrap"><a data-sp-open-catalog href="#sp-categories">Будматеріали</a></div></nav></div><?php require $root.'/themes/sdc-premium/inc/mega-menu.php';?></header><main data-fixture-content style="min-height:90vh;padding:24px"><h1>SDC — fixture</h1></main><script src="themes/sdc-premium/assets/store-header.js"></script></body></html>
