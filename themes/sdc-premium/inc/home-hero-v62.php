<?php
defined('ABSPATH')||exit;
$hero62_local=!empty($sdc_hero_region);
$hero62_image=$hero62_local&&!empty($hero)?$hero:$assets.'hero.webp';
$hero62_catalog=$hero62_local?($categories?'#sdc-local-categories':'#sdc-local-offers'):'#sp-categories';
$hero62_delivery=$hero62_local?'#sdc-local-delivery':'#sp-delivery';
$hero62_about=$hero62_local?'#sdc-local-about':'#sp-about';
$hero62_slides=[
 ['image'=>$hero62_image,'title'=>'','description'=>'','link'=>$hero62_catalog,'button'=>'До каталогу'],
 ['image'=>$assets.'assets/home/delivery-v48.webp','title'=>'Доставка на ваш об’єкт','description'=>'Уточніть умови та вартість доставки у менеджера SDC.','link'=>$hero62_delivery,'button'=>'Умови доставки'],
 ['image'=>$assets.'assets/home/showroom-v48.webp','title'=>'Матеріали для вашого проєкту','description'=>'Допоможемо підібрати матеріали та погодити замовлення.','link'=>$hero62_about,'button'=>'Про SDC'],
];
?>
<section class="sp-hero sdc-hero-v62<?php echo $hero62_local?' sdc-kr-hero':''; ?>" data-sdc-hero-v62 aria-label="SDC">
 <?php foreach($hero62_slides as $i=>$slide): ?>
 <div class="sdc-v62-slide" data-sdc-slide="<?php echo (int)$i; ?>"<?php if($i): ?> hidden<?php endif; ?>>
  <img class="sdc-v62-hero-image<?php if(!$i): ?> sp-hero-art<?php endif; ?>" <?php if(!$i): ?>src<?php else: ?>data-src<?php endif; ?>="<?php echo esc_url($slide['image']); ?>" alt="" width="1672" height="941" decoding="async"<?php if(!$i): ?> fetchpriority="high"<?php endif; ?>>
  <div class="sdc-v62-hero-wrap"><div class="sdc-v62-hero-copy">
  <?php if(!$i): ?>
   <h1 id="<?php echo $hero62_local?'sdc-kr-h1':'sp-h1'; ?>"><?php if($hero62_local): the_title(); else: ?>Будівельні матеріали<br>для вашого проєкту<?php endif; ?></h1>
   <p><?php echo esc_html($hero62_local?($d['description']?:'Від фундаменту до покрівлі — усе для будівництва та ремонту.'):'Від фундаменту до покрівлі — усе в одному місці.'); ?></p>
  <?php else: ?><h2><?php echo esc_html($slide['title']); ?></h2><p><?php echo esc_html($slide['description']); ?></p><?php endif; ?>
   <a class="sp-btn sdc-v62-hero-button" href="<?php echo esc_url($slide['link']); ?>"><?php echo esc_html($slide['button']); ?> <span aria-hidden="true">→</span></a>
  </div></div>
 </div>
 <?php endforeach; ?>
 <div class="sdc-v62-slider-controls" aria-label="Банери">
   <div class="sdc-v62-dots"><?php foreach($hero62_slides as $i=>$slide): ?><button type="button" data-sdc-dot="<?php echo (int)$i; ?>" aria-label="<?php echo esc_attr('Банер '.($i+1)); ?>" aria-pressed="<?php echo $i?'false':'true'; ?>"></button><?php endforeach; ?></div>
   <button type="button" data-sdc-slide-prev aria-label="Попередній банер">‹</button><button type="button" data-sdc-slide-next aria-label="Наступний банер">›</button>
 </div>
</section>
