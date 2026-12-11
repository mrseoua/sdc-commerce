<?php
defined('ABSPATH') || exit;
// Keep the previous homepage available until every approved artwork file is installed.
$sdc_artwork = ['hero','gazobeton','cegla','trotuarna-plytka','pokrivlia','cement','budivelni-sumishi','uteplennia','armatura','calculator','delivery','showroom'];
$sdc_ready = true;
foreach ($sdc_artwork as $sdc_image) {
    if (!is_readable(get_template_directory() . '/assets/' . $sdc_image . '.webp')) {
        $sdc_ready = false;
        break;
    }
}
if ($sdc_ready && is_readable(get_template_directory() . '/premium-home.php')) {
    require get_template_directory() . '/premium-home.php';
    return;
}
?>
<?php
defined('ABSPATH') || exit;
$shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
$cart = function_exists('wc_get_cart_url') ? wc_get_cart_url() : $shop;
$account = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : $shop;
$categories = [
    ['gazobeton', __('Газобетон', 'sdc-premium'), __('Блоки для стін та перегородок', 'sdc-premium'), 'block'],
    ['cegla', __('Цегла', 'sdc-premium'), __('Будівельна та облицювальна', 'sdc-premium'), 'brick'],
    ['pokrivlia', __('Покрівля', 'sdc-premium'), __('Матеріали для даху', 'sdc-premium'), 'roof'],
    ['trotuarna-plytka', __('Тротуарна плитка', 'sdc-premium'), __('Для двору та доріжок', 'sdc-premium'), 'paving'],
    ['budivelni-sumishi', __('Будівельні суміші', 'sdc-premium'), __('Клеї, цемент та штукатурки', 'sdc-premium'), 'bag'],
    ['uteplennia', __('Утеплення', 'sdc-premium'), __('Теплоізоляційні матеріали', 'sdc-premium'), 'insulation'],
];
$category_url = static function ($slug, $name) {
    $term = get_term_by('slug', $slug, 'product_cat');
    if ($term) {
        $link = get_term_link($term);
        if (!is_wp_error($link)) {
            return $link;
        }
    }
    return add_query_arg(['s' => $name, 'post_type' => 'product'], home_url('/'));
};
$art = static function ($kind) {
    $shapes = [
        'block' => '<path fill="#e9e6dc" d="M18 56 89 22l97 29-73 36z"/><path fill="#c9c8bf" d="M18 56v62l95 33V87z"/><path fill="#969b97" d="M113 87l73-36v64l-73 36z"/><path fill="none" stroke="#b8b7af" stroke-width="1.2" d="m29 79 72 25m-67 1 64 22m-1-92 56 17"/><g fill="#aaa99e" opacity=".55"><circle cx="38" cy="73" r="2"/><circle cx="59" cy="92" r="1.7"/><circle cx="94" cy="118" r="2"/><circle cx="78" cy="70" r="1.5"/><circle cx="47" cy="116" r="1.5"/><circle cx="134" cy="98" r="1.8"/><circle cx="161" cy="74" r="2"/></g>',
        'brick' => '<path fill="#d58c61" d="m17 68 78-40 91 34-78 39z"/><path fill="#ac5536" d="m17 68 91 33v48l-91-32z"/><path fill="#783e2d" d="m108 101 78-39v49l-78 38z"/><g fill="#774533"><ellipse cx="65" cy="65" rx="11" ry="5"/><ellipse cx="91" cy="53" rx="11" ry="5"/><ellipse cx="108" cy="81" rx="11" ry="5"/><ellipse cx="134" cy="69" rx="11" ry="5"/></g><path stroke="#e39a71" stroke-width="2" opacity=".55" d="m27 83 72 26m-72-10 72 26"/>',
        'roof' => '<path fill="#767d80" d="m13 111 73-87 100 50-75 78z"/><path fill="#303a40" d="m13 111 98 41 75-78v12l-75 78-98-41z"/><g fill="none" stroke="#444e54" stroke-width="8"><path d="m29 117 72-85m-52 94 73-84m-52 93 72-83m-53 91 73-82"/></g><g fill="none" stroke="#969da0" stroke-width="2"><path d="m24 114 72-84m-52 93 72-83m-52 93 73-83m-53 92 73-82"/></g>',
        'paving' => '<path fill="#a5a29a" d="m14 89 79-52 92 42-78 52z"/><path fill="#72766f" d="m14 89 93 42v17l-93-43z"/><path fill="#555d57" d="m107 131 78-52v17l-78 52z"/><g fill="none" stroke="#e1dfd6" stroke-width="2"><path d="m42 71 92 42m-65-60 91 42M45 103l79-52m-48 66 79-52"/></g>',
        'bag' => '<path fill="#cfb48a" d="m55 28 96 10 14 107-121-3z"/><path fill="#af9168" d="m151 38 22 14 9 84-17 9z"/><path fill="#eee4d0" d="m59 58 95 8 7 56-109-4z"/><path fill="#d46c34" d="m54 91 104 5 3 15-109-4z"/><path stroke="#8d785d" stroke-width="3" d="m58 39 93 10m-101 82 111 4"/>',
        'insulation' => '<path fill="#d9bf70" d="m15 66 77-36 94 31-79 39z"/><path fill="#b59c58" d="m15 66 92 34v47l-92-33z"/><path fill="#8d7846" d="m107 100 79-39v47l-79 39z"/><g fill="none" stroke="#f2d98d" stroke-width="2" opacity=".75"><path d="m22 78 78 30m-78-19 78 30m-78-19 78 30m-78-19 78 30m19-31 59-30m-59 40 59-30m-59 40 59-30"/></g>',
    ];
    echo '<svg viewBox="0 0 200 180" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg"><ellipse cx="102" cy="158" rx="79" ry="10" fill="#151c20" opacity=".12"/>' . $shapes[$kind] . '</svg>';
};
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<style>
.sdc-home{--ink:#191e23;--orange:#ed782e;--paper:#f5f3ee;--muted:#626a70;background:var(--paper);color:var(--ink);font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
.sdc-home *{box-sizing:border-box}.sdc-home a{text-decoration:none}.sdc-home a:focus-visible,.sdc-home button:focus-visible,.sdc-home input:focus-visible,.sdc-home label:focus-visible{outline:3px solid #ed782e;outline-offset:4px}
.sdc-wrap{width:min(1440px,100%);margin:auto;padding-inline:clamp(18px,4vw,64px)}
.sdc-top{background:#191e23;color:#d9dddf;font-size:12px;letter-spacing:.02em}.sdc-top .sdc-wrap{display:flex;justify-content:space-between;gap:12px;align-items:center;min-height:38px}
.sdc-nav{background:#fff;border-bottom:1px solid #e7e5e0}.sdc-nav-main{display:grid;grid-template-columns:auto minmax(140px,1fr) auto;gap:clamp(14px,3vw,42px);align-items:center;padding-block:22px}
.sdc-home-brand{display:flex;gap:12px;align-items:center}.sdc-home-brand .custom-logo{width:auto;max-width:152px;max-height:52px}.sdc-home-brand .custom-logo-link{display:block}.sdc-wordmark{font-weight:950;font-size:45px;line-height:.9;letter-spacing:-.105em;color:var(--ink)}.sdc-wordmark b{color:var(--orange)}.sdc-brand-sub{font-size:11px;line-height:1.25;font-weight:650;color:#656b70}
.sdc-search{display:flex;min-width:0;border:1px solid #dedfdb;border-radius:9px;overflow:hidden;background:#f8f8f5}.sdc-search input{border:0;background:transparent;width:100%;min-width:0;padding:13px 16px;font:inherit;color:var(--ink)}.sdc-search button{border:0;padding:0 19px;background:transparent;cursor:pointer;color:var(--ink)}.sdc-icon{width:23px;height:23px;vertical-align:middle;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.sdc-actions{display:flex;gap:22px}.sdc-actions a{display:grid;justify-items:center;gap:3px;font-size:11px;font-weight:650}.sdc-menu{display:flex;gap:clamp(14px,2.4vw,32px);align-items:center;overflow-x:auto;padding-block:0 15px;white-space:nowrap;font-weight:650;font-size:13px}.sdc-menu .sdc-all{display:inline-flex;align-items:center;gap:8px;background:var(--ink);color:#fff;border-radius:7px;padding:12px 19px}.sdc-menu a:hover{color:#b74d18}.sdc-menu .sdc-all:hover{color:#fff;background:#343c42}
.sdc-home-main{padding-block:26px 76px}.sdc-hero{position:relative;isolation:isolate;display:grid;grid-template-columns:1.03fr .97fr;min-height:510px;background:#20272b;color:#fff;border-radius:18px;overflow:hidden;box-shadow:0 24px 60px #141a2118}
.sdc-hero-copy{position:relative;z-index:2;display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:clamp(28px,5vw,76px)}.sdc-kicker{display:inline-flex;align-items:center;gap:10px;font-size:12px;letter-spacing:.14em;font-weight:750;text-transform:uppercase}.sdc-kicker:before{content:"";display:inline-block;width:28px;height:2px;background:var(--orange)}
.sdc-hero h1{font-size:clamp(42px,5.2vw,82px);font-weight:820;letter-spacing:-.065em;line-height:1.01;margin:24px 0 20px;max-width:650px}.sdc-hero h1 em{font-style:normal;color:#f18a4c}.sdc-hero p{font-size:clamp(15px,1.4vw,19px);line-height:1.6;color:#c6ced0;max-width:470px;margin:0 0 28px}.sdc-primary{display:inline-flex;align-items:center;gap:28px;justify-content:center;background:var(--orange);color:#151b20;font-weight:800;padding:15px 24px;border-radius:7px;transition:transform .2s,background .2s}.sdc-primary:hover{transform:translateY(-2px);background:#ff9c5d}
.sdc-stage{position:relative;min-width:0;display:flex;align-items:center;justify-content:center;flex-direction:column;padding:28px 30px 30px;background:radial-gradient(ellipse at 46% 44%,#59615d 0,#313b3e 40%,#20272b 74%)}.sdc-stage:before{content:"";position:absolute;inset:0;pointer-events:none;background:linear-gradient(#ffffff0a 1px,transparent 1px),linear-gradient(90deg,#ffffff0a 1px,transparent 1px);background-size:38px 38px;mask-image:radial-gradient(ellipse,#000 15%,transparent 72%)}.sdc-stage-no{position:absolute;top:25px;right:29px;color:#9ca6a5;font-size:11px;letter-spacing:.15em}.sdc-scene{position:relative;width:100%;max-width:470px;aspect-ratio:1.15;display:grid;place-items:center}.sdc-scene:before{content:"";position:absolute;width:77%;height:20%;bottom:12%;background:#080f14;border-radius:50%;filter:blur(21px);opacity:.65}.sdc-scene figure{margin:0;display:none;position:relative;width:92%;filter:drop-shadow(0 22px 20px #0e1518aa)}.sdc-scene svg{width:100%;height:auto;overflow:visible;animation:sdc-in .45s ease-out both}@keyframes sdc-in{from{opacity:.4;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}.sdc-stage input{position:absolute;opacity:0;width:1px;height:1px}.sdc-tabs{display:flex;position:relative;flex-wrap:wrap;justify-content:center;gap:7px}.sdc-tabs label{cursor:pointer;color:#d1d8d9;font-size:13px;font-weight:650;padding:9px 13px;border:1px solid #ffffff30;border-radius:5px;transition:background .2s,color .2s}.sdc-tabs label:hover{background:#ffffff15}
#sdc-block:checked~.sdc-scene .sdc-figure-block,#sdc-brick:checked~.sdc-scene .sdc-figure-brick,#sdc-roof:checked~.sdc-scene .sdc-figure-roof{display:block}
#sdc-block:checked~.sdc-tabs [for=sdc-block],#sdc-brick:checked~.sdc-tabs [for=sdc-brick],#sdc-roof:checked~.sdc-tabs [for=sdc-roof]{background:var(--orange);border-color:var(--orange);color:#151b20}
#sdc-block:focus-visible~.sdc-tabs [for=sdc-block],#sdc-brick:focus-visible~.sdc-tabs [for=sdc-brick],#sdc-roof:focus-visible~.sdc-tabs [for=sdc-roof]{outline:2px solid white;outline-offset:3px}
.sdc-stage-caption{color:#aeb9b9;font-size:11px;letter-spacing:.05em;margin-top:14px;text-align:center}
.sdc-strip{display:grid;grid-template-columns:repeat(3,1fr);background:#fff;border:1px solid #e8e5de;border-radius:10px;margin-top:18px}.sdc-strip>div{padding:20px 24px;display:flex;align-items:center;gap:14px}.sdc-strip>div+div{border-left:1px solid #e8e5de}.sdc-strip strong{display:block;font-size:14px}.sdc-strip small{display:block;color:#687078;font-size:12px}.sdc-strip .sdc-icon{color:#ae4b1a;flex:none}
.sdc-section{margin-top:65px}.sdc-section-head{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:24px}.sdc-section h2{font-size:clamp(29px,3.2vw,48px);line-height:1.1;letter-spacing:-.045em;margin:8px 0 0}.sdc-section .sdc-kicker{color:#626a70;font-size:11px}.sdc-section-head>a{font-weight:750;font-size:14px;white-space:nowrap}
.sdc-category-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.sdc-category{display:grid;grid-template-columns:1fr 46%;min-height:178px;align-items:center;background:#fff;border:1px solid #e7e4dc;border-radius:10px;padding:22px;transition:transform .22s,border-color .22s,box-shadow .22s;overflow:hidden}.sdc-category:hover{transform:translateY(-4px);border-color:#e9874a;box-shadow:0 12px 22px #181d2310}.sdc-category h3{font-size:clamp(17px,1.8vw,24px);letter-spacing:-.04em;line-height:1.2;margin:0 0 8px}.sdc-category p{font-size:12px;color:#687078;line-height:1.5;margin:0 0 16px}.sdc-category svg{width:100%;height:auto}.sdc-arrow{font-size:20px;color:#b64f20}
.sdc-feature{margin-top:58px;background:#e9e5dc;border-radius:12px;display:grid;grid-template-columns:1fr auto;align-items:center;gap:20px;padding:clamp(24px,4vw,48px)}.sdc-feature h2{font-size:clamp(26px,3.1vw,42px);line-height:1.1;letter-spacing:-.04em;margin:0 0 10px}.sdc-feature p{margin:0;color:#515a60}.sdc-home-footer{background:#191e23;color:#bfc6c8;padding-block:32px;font-size:13px}.sdc-home-footer .sdc-wrap{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap}
@media(max-width:1000px){.sdc-brand-sub{display:none}.sdc-hero{min-height:430px}.sdc-category-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.sdc-strip>div{padding:16px}.sdc-stage{padding:18px}}
@media(max-width:720px){.sdc-top .sdc-wrap{font-size:10px}.sdc-top .sdc-wrap span:last-child{display:none}.sdc-nav-main{grid-template-columns:1fr auto;gap:14px;padding-block:16px}.sdc-search{grid-column:1/-1;grid-row:2}.sdc-actions{gap:18px}.sdc-wordmark{font-size:38px}.sdc-menu{gap:18px;padding-bottom:12px}.sdc-hero{grid-template-columns:1fr}.sdc-hero-copy{padding:32px 25px 12px}.sdc-hero h1{font-size:clamp(41px,10vw,60px);margin-top:18px}.sdc-stage{min-height:270px;padding:10px 15px 24px}.sdc-scene{max-width:300px;aspect-ratio:1.35}.sdc-stage-no{display:none}.sdc-strip{grid-template-columns:1fr}.sdc-strip>div+div{border-left:0;border-top:1px solid #e8e5de}.sdc-section{margin-top:42px}.sdc-category-grid{gap:10px}.sdc-category{grid-template-columns:1fr;min-height:175px;padding:14px}.sdc-category svg{max-width:105px;justify-self:end;grid-row:1}.sdc-category p{margin-bottom:6px}.sdc-section-head{align-items:start}.sdc-section-head>a{font-size:12px}.sdc-feature{grid-template-columns:1fr;margin-top:38px}.sdc-home-main{padding-bottom:42px}}
@media(prefers-reduced-motion:reduce){.sdc-home *, .sdc-home *:before,.sdc-home *:after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body <?php body_class('sdc-home'); ?>>
<?php wp_body_open(); ?>
<header>
<div class="sdc-top"><div class="sdc-wrap"><span><?php esc_html_e('SDC · Будівельні матеріали', 'sdc-premium'); ?></span><span><?php esc_html_e('Кривий Ріг · Дніпро', 'sdc-premium'); ?></span></div></div>
<div class="sdc-nav"><div class="sdc-wrap">
<div class="sdc-nav-main">
<div class="sdc-home-brand">
<?php if (has_custom_logo()) { the_custom_logo(); } else { ?><a class="sdc-wordmark" aria-label="SDC" href="<?php echo esc_url(home_url('/')); ?>">SD<b>C</b></a><?php } ?>
<span class="sdc-brand-sub"><?php esc_html_e('Будівельні', 'sdc-premium'); ?><br><?php esc_html_e('матеріали', 'sdc-premium'); ?></span>
</div>
<form role="search" class="sdc-search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><input type="search" name="s" aria-label="<?php esc_attr_e('Пошук товарів', 'sdc-premium'); ?>" placeholder="<?php esc_attr_e('Знайти матеріали, товари, бренди…', 'sdc-premium'); ?>"><input type="hidden" name="post_type" value="product"><button type="submit" aria-label="<?php esc_attr_e('Шукати', 'sdc-premium'); ?>"><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg></button></form>
<div class="sdc-actions"><a href="<?php echo esc_url($account); ?>"><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7.5" r="3.5"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg><?php esc_html_e('Кабінет', 'sdc-premium'); ?></a><a href="<?php echo esc_url($cart); ?>"><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l3 12h11l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg><?php esc_html_e('Кошик', 'sdc-premium'); ?></a></div>
</div>
<nav class="sdc-menu" aria-label="<?php esc_attr_e('Каталог матеріалів', 'sdc-premium'); ?>"><a class="sdc-all" href="#sdc-categories">☰ <?php esc_html_e('Весь каталог', 'sdc-premium'); ?></a><?php foreach ($categories as $item) : ?><a href="<?php echo esc_url($category_url($item[0], $item[1])); ?>"><?php echo esc_html($item[1]); ?></a><?php endforeach; ?></nav>
</div></div>
</header>
<main id="content" class="sdc-wrap sdc-home-main">
<section class="sdc-hero" aria-labelledby="sdc-heading">
<div class="sdc-hero-copy">
<span class="sdc-kicker"><?php esc_html_e('Матеріали для вашого проєкту', 'sdc-premium'); ?></span>
<h1 id="sdc-heading"><?php esc_html_e('Будуємо', 'sdc-premium'); ?><br><em><?php esc_html_e('надійне', 'sdc-premium'); ?></em><br><?php esc_html_e('майбутнє.', 'sdc-premium'); ?></h1>
<p><?php esc_html_e('Від першого блоку до останньої деталі. Обирайте будівельні матеріали для дому, ремонту та великих проєктів.', 'sdc-premium'); ?></p>
<a class="sdc-primary" href="#sdc-categories"><?php esc_html_e('Обрати матеріали', 'sdc-premium'); ?><span aria-hidden="true">↗</span></a>
</div>
<div class="sdc-stage" role="group" aria-label="<?php esc_attr_e('Інтерактивна вітрина матеріалів', 'sdc-premium'); ?>">
<span class="sdc-stage-no" aria-hidden="true">SDC / MATERIAL LAB</span>
<input type="radio" name="sdc-material" id="sdc-block" checked><input type="radio" name="sdc-material" id="sdc-brick"><input type="radio" name="sdc-material" id="sdc-roof">
<div class="sdc-scene"><figure class="sdc-figure-block"><?php $art('block'); ?></figure><figure class="sdc-figure-brick"><?php $art('brick'); ?></figure><figure class="sdc-figure-roof"><?php $art('roof'); ?></figure></div>
<div class="sdc-tabs"><label for="sdc-block"><?php esc_html_e('Газобетон', 'sdc-premium'); ?></label><label for="sdc-brick"><?php esc_html_e('Цегла', 'sdc-premium'); ?></label><label for="sdc-roof"><?php esc_html_e('Покрівля', 'sdc-premium'); ?></label></div>
<div class="sdc-stage-caption"><?php esc_html_e('Концептуальні ілюстрації матеріалів', 'sdc-premium'); ?></div>
</div>
</section>
<div class="sdc-strip">
<div><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 7 9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4m-9 4v10"/></svg><span><strong><?php esc_html_e('Для різних етапів будівництва', 'sdc-premium'); ?></strong><small><?php esc_html_e('Від стін до покрівлі', 'sdc-premium'); ?></small></span></div>
<div><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></svg><span><strong><?php esc_html_e('Кривий Ріг та Дніпро', 'sdc-premium'); ?></strong><small><?php esc_html_e('Регіональні магазини SDC', 'sdc-premium'); ?></small></span></div>
<div><svg class="sdc-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v12H9l-5 4zM8 9h8m-8 4h5"/></svg><span><strong><?php esc_html_e('Підбір матеріалів', 'sdc-premium'); ?></strong><small><?php esc_html_e('Для вашого проєкту', 'sdc-premium'); ?></small></span></div>
</div>
<section id="sdc-categories" class="sdc-section" aria-labelledby="sdc-category-title">
<div class="sdc-section-head"><div><span class="sdc-kicker"><?php esc_html_e('01 / Каталог', 'sdc-premium'); ?></span><h2 id="sdc-category-title"><?php esc_html_e('З чого будемо будувати?', 'sdc-premium'); ?></h2></div><a href="<?php echo esc_url($shop); ?>"><?php esc_html_e('Усі товари', 'sdc-premium'); ?> ↗</a></div>
<div class="sdc-category-grid"><?php foreach ($categories as $item) : ?><a class="sdc-category" href="<?php echo esc_url($category_url($item[0], $item[1])); ?>"><div><h3><?php echo esc_html($item[1]); ?></h3><p><?php echo esc_html($item[2]); ?></p><span class="sdc-arrow" aria-hidden="true">↗</span></div><?php $art($item[3]); ?></a><?php endforeach; ?></div>
</section>
<section class="sdc-feature"><div><h2><?php esc_html_e('Від ідеї до будівництва.', 'sdc-premium'); ?></h2><p><?php esc_html_e('Почніть із вибору матеріалів для свого проєкту.', 'sdc-premium'); ?></p></div><a class="sdc-primary" href="<?php echo esc_url($shop); ?>"><?php esc_html_e('Перейти до магазину', 'sdc-premium'); ?> ↗</a></section>
</main>
<footer class="sdc-home-footer"><div class="sdc-wrap"><strong>SDC · <?php esc_html_e('Будівельні матеріали', 'sdc-premium'); ?></strong><span><?php esc_html_e('Кривий Ріг · Дніпро', 'sdc-premium'); ?></span><a href="<?php echo esc_url($shop); ?>"><?php esc_html_e('Каталог', 'sdc-premium'); ?></a></div></footer>
<?php wp_footer(); ?>
</body></html>
