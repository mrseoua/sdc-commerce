<?php
defined('ABSPATH') || exit;
/* V55: KR multi-category homepage only. Regional pages and products remain managed by V53/V54. */
$assets=trailingslashit(get_template_directory_uri());
require get_template_directory().'/inc/catalog-directions.php';
$hero=$hero?:$assets.'hero.webp';
$phone=$region['phone']??'';
$phone_label=$region['phone_label']??$phone;
$images=['gazobeton'=>'gazobeton-v2.webp','profnastyl'=>'profnastyl-ta-shtakhetnyk.webp','shtakhetnyk'=>'profnastyl-ta-shtakhetnyk.webp','hipsokarton'=>'hipsokarton-ta-lystovi-materialy.webp','osb-plyty'=>'hipsokarton-ta-lystovi-materialy.webp','cement'=>'cement.webp'];
?>
<style>
.sdc-kr-home{--kr-ink:#242321;--kr-accent:#d65a18;--kr-paper:#f3efe9;background:var(--kr-paper);color:#252321;overflow:hidden}
.sdc-kr-home *{box-sizing:border-box}.sdc-kr-home a{text-decoration:none}.sdc-kr-home a:focus-visible{outline:3px solid #ee8a4f;outline-offset:4px}
.sdc-kr-wrap{width:min(100%,1600px);margin-inline:auto;padding-inline:clamp(16px,3.2vw,60px)}
.sdc-kr-hero{position:relative;isolation:isolate;min-height:clamp(380px,calc(100svh - 280px),610px);display:flex;align-items:center;background:#242321;color:#fff;overflow:hidden}
.sdc-kr-hero>img{position:absolute;inset:0 0 0 auto;width:83%;height:100%;object-fit:cover;object-position:right center;z-index:-2;mask-image:linear-gradient(90deg,transparent,#000 28%)}
.sdc-kr-hero:after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(90deg,#242321 0%,#242321ef 27%,#24232175 54%,transparent 90%)}
.sdc-kr-hero .sdc-kr-wrap{padding-block:clamp(30px,5vw,66px)}.sdc-kr-copy{max-width:650px;width:57%}
.sdc-kr-eyebrow{font-size:12px;font-weight:750;letter-spacing:.13em;text-transform:uppercase;color:#f5a46b;display:block;margin-bottom:15px}
.sdc-kr-hero h1{font-size:clamp(36px,4.6vw,73px);line-height:1.04;letter-spacing:-.055em;margin:0 0 18px;color:white;font-weight:850;overflow-wrap:anywhere}
.sdc-kr-hero p{font-size:clamp(15px,1.3vw,20px);max-width:500px;line-height:1.55;margin:0 0 25px;color:#f1ece6}
.sdc-kr-actions{display:flex;gap:12px;flex-wrap:wrap}.sdc-kr-btn{display:inline-flex;align-items:center;justify-content:center;gap:12px;padding:14px 22px;border-radius:5px;color:#fff!important;background:var(--kr-accent);font-weight:750;font-size:15px}.sdc-kr-btn:hover{background:#b54811}.sdc-kr-btn-alt{background:#23232177;border:1px solid #ffffff90}.sdc-kr-btn-alt:hover{background:#3b3835}
.sdc-kr-servicebar{background:#242321;color:white;border-top:1px solid #fff2}.sdc-kr-servicebar .sdc-kr-wrap{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;padding-block:20px}.sdc-kr-servicebar a{color:inherit;font-weight:650}.sdc-kr-servicebar span{display:block;color:#d7cec5;font-size:13px;margin-top:4px}.sdc-kr-servicebar b{color:#f5a46b;margin-right:8px}
.sdc-kr-section{padding-block:clamp(30px,4vw,58px)}.sdc-kr-section+.sdc-kr-section{padding-top:0}.sdc-kr-section h2{font-size:clamp(28px,3vw,46px);line-height:1.1;letter-spacing:-.045em;margin:0 0 22px;font-weight:820;color:#242321}
.sdc-kr-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.sdc-kr-cat{position:relative;isolation:isolate;overflow:hidden;aspect-ratio:4/3;background:#3b3530;color:white!important;border-radius:6px;display:flex;align-items:end;padding:18px;border:1px solid #fff8}.sdc-kr-cat img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2;transition:transform .35s}.sdc-kr-cat:after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(0deg,#141210ed,#14121080 35%,transparent 85%)}.sdc-kr-cat:hover img{transform:scale(1.045)}.sdc-kr-cat:hover{border-color:#d65a18}.sdc-kr-cat>div{flex:1;min-width:0}.sdc-kr-cat strong{font-size:clamp(17px,1.7vw,25px);line-height:1.15;display:block;overflow-wrap:anywhere}.sdc-kr-cat small{color:#ffd6bc;font-size:11px;display:block;margin-bottom:5px}.sdc-kr-arrow{display:grid;place-items:center;border:1px solid #fff9;width:34px;height:34px;border-radius:50%;flex:none;margin-left:8px}.sdc-kr-cat:hover .sdc-kr-arrow{background:var(--kr-accent)}
.sdc-kr-home .sdc-rseo-card{padding:18px;border-color:#e4ddd4;box-shadow:0 8px 18px #2b211008}.sdc-kr-home .sdc-rseo-card:hover{border-color:#d65a18}.sdc-kr-home .sdc-rseo-grid{grid-template-columns:repeat(4,minmax(0,1fr))}
.sdc-kr-local{display:grid;grid-template-columns:1.2fr 1fr;gap:12px}.sdc-kr-local article{padding:clamp(22px,3vw,42px);background:#fff;border:1px solid #e3dbd1;border-radius:8px}.sdc-kr-local h3{font-size:clamp(23px,2.4vw,32px);margin:0 0 12px;letter-spacing:-.03em}.sdc-kr-local p{line-height:1.65;margin:0 0 15px}.sdc-kr-local .sdc-kr-contact{background:#242321;color:#fff;border-color:#242321}.sdc-kr-contact h3{color:#fff}.sdc-kr-contact a:not(.sdc-kr-btn){color:#f4a16b;font-weight:750}.sdc-kr-home .sdc-rseo-note{margin:22px 0 0}.sdc-kr-home .sdc-rseo-content{max-width:900px;margin:0;line-height:1.75}.sdc-kr-home .sdc-rseo-content a{color:#a74613}.sdc-kr-home [id^="sdc-local-"]{scroll-margin-top:25px}
@media(max-width:1000px){.sdc-kr-grid,.sdc-kr-home .sdc-rseo-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.sdc-kr-copy{width:65%}}
@media(max-width:760px){.sdc-kr-hero{min-height:560px;align-items:start}.sdc-kr-hero>img{width:100%;height:58%;top:auto;bottom:0;mask-image:none}.sdc-kr-hero:after{background:linear-gradient(180deg,#242321 0%,#242321 31%,#242321d0 45%,transparent 85%)}.sdc-kr-copy{width:100%;max-width:550px}.sdc-kr-hero h1{font-size:clamp(35px,8.5vw,52px)}.sdc-kr-hero .sdc-kr-wrap{padding-block:28px}.sdc-kr-servicebar .sdc-kr-wrap{grid-template-columns:1fr;gap:13px;padding-block:18px}.sdc-kr-grid,.sdc-kr-home .sdc-rseo-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.sdc-kr-cat{aspect-ratio:1/1;padding:12px}.sdc-kr-cat strong{font-size:clamp(15px,4vw,20px)}.sdc-kr-arrow{width:26px;height:26px}.sdc-kr-local{grid-template-columns:1fr}.sdc-kr-btn{padding:12px 15px;font-size:13px}}
@media(prefers-reduced-motion:reduce){.sdc-kr-cat img{transition:none}}
</style>
<main id="content" class="sdc-kr-home" data-region-mode="multi" data-sdc-kr-home="v55">
<section class="sdc-kr-hero" aria-labelledby="sdc-kr-h1">
<img src="<?php echo esc_url($hero); ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
<div class="sdc-kr-wrap"><div class="sdc-kr-copy">
<span class="sdc-kr-eyebrow">SDC / Кривий Ріг</span>
<h1 id="sdc-kr-h1"><?php the_title(); ?></h1>
<p><?php echo esc_html($d['description']?:'Матеріали для будівництва, ремонту та благоустрою. Підберемо потрібні позиції й погодимо доставку на ваш об’єкт.'); ?></p>
<div class="sdc-kr-actions"><a class="sdc-kr-btn" href="<?php echo $categories?'#sdc-local-categories':'#sdc-local-offers'; ?>">Перейти до каталогу <span aria-hidden="true">→</span></a><?php if($phone): ?><a class="sdc-kr-btn sdc-kr-btn-alt" href="<?php echo esc_url('tel:'.$phone); ?>">Зателефонувати</a><?php endif; ?></div>
</div></div></section>
<?php require get_template_directory().'/inc/home-brand-strip.php'; ?>
<div class="sdc-kr-servicebar"><div class="sdc-kr-wrap">
<a href="#sdc-local-delivery"><b>01</b> Доставка по місту<span>Умови та вартість уточнить менеджер</span></a>
<a href="#sdc-local-delivery"><b>02</b> Самовивіз<span>Погодимо місце та час отримання</span></a>
<a href="#sdc-local-contact"><b>03</b> Оплата після погодження<span>Підтвердження замовлення телефоном</span></a>
</div></div>
<div class="sdc-kr-wrap">
<?php if(!sdc_rseo_ready($id)): ?><p class="sdc-rseo-note">Регіональна вітрина готується. Наявність матеріалів та умови замовлення уточнюйте у менеджера.</p><?php endif; ?>
<?php if($categories): ?><section class="sdc-kr-section" id="sdc-local-categories"><h2>Каталог будматеріалів</h2><div class="sdc-kr-grid">
<?php foreach($categories as $p): $cat=get_term((int)sdc_rseo_data($p->ID)['term'],'product_cat');if(!$cat||is_wp_error($cat))continue;
$direction=$sdc_directions[$cat->slug]??[];$image=get_the_post_thumbnail_url($p->ID,'large');
if(!$image){$thumb=(int)get_term_meta($cat->term_id,'thumbnail_id',true);$image=$thumb?wp_get_attachment_image_url($thumb,'large'):false;}
if(!$image){$file=$direction['image']??($images[$cat->slug]??'');if($file&&is_readable(get_template_directory().'/'.$file))$image=$assets.$file;}
?>
<a class="sdc-kr-cat" href="<?php echo esc_url(get_permalink($p)); ?>"><?php if($image): ?><img src="<?php echo esc_url($image); ?>" alt="" width="480" height="360" loading="lazy" decoding="async"><?php endif; ?><div><small><?php echo esc_html($direction['label']??'Каталог SDC'); ?></small><strong><?php echo esc_html(sdc_rseo_catalog_label($p->ID)); ?></strong></div><span class="sdc-kr-arrow" aria-hidden="true">↗</span></a>
<?php endforeach; ?></div></section><?php endif; ?>
<section class="sdc-kr-section" id="sdc-local-offers"><h2>Товари у Кривому Розі</h2>
<?php if($products): ?><div class="sdc-rseo-grid"><?php foreach($products as $p): ?><a class="sdc-rseo-card" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo wp_kses_post($p->get_image('woocommerce_thumbnail')); ?><strong><?php echo esc_html($p->get_name()); ?></strong><span>Ціну та наявність уточнюйте →</span></a><?php endforeach; ?></div>
<?php else: ?><p>Зверніться до менеджера для підбору матеріалів та уточнення наявності.</p><?php endif; ?></section>
<section class="sdc-kr-section" id="sdc-local-delivery"><h2>Доставка, оплата та контакти</h2><div class="sdc-kr-local">
<article><h3>Доставка та самовивіз</h3><p><?php echo esc_html($d['delivery']?:'Підберемо варіант доставки по Кривому Рогу або погодимо самовивіз. Вартість залежить від обсягу замовлення та адреси.'); ?></p><p><strong>Оплата після погодження.</strong> Менеджер підтвердить наявність, підсумкову вартість та спосіб оплати. Заздалегідь сплачувати не потрібно.</p></article>
<article class="sdc-kr-contact" id="sdc-local-contact"><span class="sdc-kr-eyebrow">Ваш регіональний магазин</span><h3>SDC Кривий Ріг</h3><?php if($phone): ?><p><a href="<?php echo esc_url('tel:'.$phone); ?>"><?php echo esc_html($phone_label); ?></a></p><a class="sdc-kr-btn" href="<?php echo esc_url('tel:'.$phone); ?>">Зв’язатися з менеджером</a><?php endif; ?></article>
</div></section>
<section class="sdc-kr-section" id="sdc-local-about"><div class="sdc-rseo-content"><?php if(trim(wp_strip_all_tags(get_post_field('post_content',$id)))!==''){the_content();}else{ ?><h2>Будматеріали для вашого проєкту</h2><p>Підбирайте матеріали для зведення стін, покрівлі, ремонту й облаштування подвір’я. Уточніть у менеджера сумісність матеріалів, потрібну кількість та умови отримання замовлення.</p><?php } ?></div></section>
</div></main>
