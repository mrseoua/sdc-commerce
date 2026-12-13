<?php
// Read-only fixture: execute the actual archive template for each manifest category.
// WordPress/WooCommerce APIs are mocked; no database, stock, prices or checkout claims.
define('ABSPATH',__DIR__.'/');
class WP_Term {public function __construct(public int $term_id,public string $slug,public string $name,public int $parent){}}
$theme=dirname(__DIR__).'/themes/sdc-premium';
$data=json_decode(file_get_contents(dirname(__DIR__).'/catalog/current.json'),true,32,JSON_THROW_ON_ERROR);
$terms=[];$ids=[];$selected=null;
foreach($data['categories'] as $i=>$c){$id=$i+1;$ids[$c['slug']]=$id;$terms[$id]=new WP_Term($id,$c['slug'],$c['name'],isset($c['parent'])?$ids[$c['parent']]:0);}
function get_template_directory(){global $theme;return $theme;}
function get_template_directory_uri(){return 'themes/sdc-premium';}
function trailingslashit($s){return rtrim($s,'/').'/';}
function home_url($s='/'){return 'https://www.sdc-dev.mrseo.com.ua'.$s;}
function wc_get_page_permalink($s){return home_url('/'.$s.'/');}
function wc_get_cart_url(){return home_url('/cart/');}
function taxonomy_exists($t){return $t==='product_cat';}
function get_terms($a){global $terms;return array_values($terms);}
function get_term($id,$tax='product_cat'){global $terms;return $terms[$id]??null;}
function get_term_link($t){return home_url('/product-category/'.$t->slug.'/');}
function get_option($k){return 0;}
function get_queried_object(){global $selected;return $selected;}
function is_product_category(){return get_queried_object() instanceof WP_Term;}
function is_shop(){return !is_product_category();}
function is_filtered(){return false;}
function is_wp_error($v){return false;}
function esc_attr($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function esc_html($v){return esc_attr($v);}
function esc_url($v){return esc_attr($v);}
function __($v,$domain=''){return $v;}
function esc_html_e($v,$domain=''){echo esc_html($v);}
function esc_attr_e($v,$domain=''){echo esc_attr($v);}
function get_term_meta(...$a){return 0;}
function get_header(...$a){}
function get_footer(...$a){}
function woocommerce_breadcrumb(){}
function woocommerce_page_title(){echo esc_html(get_queried_object()?->name??'Усі товари');}
function do_action(...$a){}
function have_posts(){return false;}
function sdc_render_archive_filters(){echo '<details id="sdc-filter-drawer" open><summary>Фільтри</summary><div class="sdc-filter-body">Fixture</div></details>';}
function sdc_filter_archive_url(){return get_term_link(get_queried_object());}
require $theme.'/inc/catalog-tree.php';
foreach(array_merge([null],array_values($terms)) as $selected){
 ob_start();require $theme.'/woocommerce/archive-product.php';$html=ob_get_clean();
 $slug=$selected?->slug??'shop';
 $expected=$selected?array_values(array_filter($terms,fn($t)=>$t->parent===$selected->term_id)):array_values(array_filter($terms,fn($t)=>$t->parent===0));
 preg_match_all('/data-category-child="([^"]+)"/',$html,$found);
 $want=array_map(fn($t)=>$t->slug,$expected);$got=$found[1];sort($want);sort($got);
 if($want!==$got||substr_count($html,'<h1>')!==1||!str_contains($html,'data-store-layout="classic-v3"')||!str_contains($html,'data-sdc-category="'.$slug.'"')||substr_count($html,'id="sdc-filter-drawer"')!==1)throw new RuntimeException('Archive layout mismatch: '.$slug);
 if($selected&&$selected->parent){
   $siblings=array_filter($terms,fn($t)=>$t->parent===$selected->parent);
   if(count($siblings)>1&&!preg_match('/data-local-category="'.preg_quote($slug,'/').'"[^>]*aria-current="page"/',$html))throw new RuntimeException('Missing current sibling: '.$slug);
 }
}
echo 'PASS: actual archive template rendered for '.count($terms).' categories and shop; child links, current siblings, H1 and filter placement checked.'.PHP_EOL;
