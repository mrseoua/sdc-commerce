<?php
defined('ABSPATH') || exit;
/* V49: one home-only brand strip. Reuse existing reviewed logos, never recolor them. */
$sdc_strip_brands=[
 'fakro'=>'FAKRO','roto'=>'Roto','velux'=>'VELUX','oman'=>'OMAN',
 'wienerberger'=>'Wienerberger','brukland'=>'Brukland','zolotyi-mandaryn'=>'Золотий Мандарин',
 'avenue'=>'AVENUE','vandersanden'=>'Vandersanden','udk'=>'UDK','kerameya'=>'Керамейя',
 'evroton'=>'Євротон','feldhaus'=>'Feldhaus','roben'=>'Röben','baumit'=>'Baumit',
 'knauf'=>'KNAUF','ruukki'=>'Ruukki','king-klinker'=>'King Klinker',
];
$sdc_strip_brands=array_filter($sdc_strip_brands,static function($name,$slug){
 return is_file(get_template_directory().'/assets/menu/brands/official/'.$slug.'.webp');
},ARRAY_FILTER_USE_BOTH);
if(count($sdc_strip_brands)<2)return;
$sdc_strip_render=static function()use($sdc_strip_brands,$assets){
 foreach($sdc_strip_brands as $slug=>$name): ?>
 <li class="sdc-bs-card"><img src="<?php echo esc_url($assets.'assets/menu/brands/official/'.$slug.'.webp'); ?>" alt="<?php echo esc_attr($name); ?>" width="134" height="52" decoding="async" loading="eager"></li>
 <?php endforeach;
};
?>
<section class="sdc-brand-strip-v49" aria-labelledby="sdc-bs-title">
 <div class="sdc-bs-inner">
  <h2 id="sdc-bs-title">Працюємо <br>з брендами</h2>
    <div class="sdc-bs-viewport" tabindex="0" aria-label="Бренди SDC. Пробіл — призупинити або відновити рух">
   <div class="sdc-bs-track">
    <ul class="sdc-bs-group"><?php $sdc_strip_render(); ?></ul>
    <ul class="sdc-bs-group sdc-bs-copy" aria-hidden="true"><?php $sdc_strip_render(); ?></ul>
   </div>
  </div>
     </div>
</section>
<style>
.sdc-brand-strip-v49{background:#171c20;color:#f4f3f1;border-top:1px solid #ffffff10;border-bottom:1px solid #ffffff19;padding:17px 0}
.sdc-brand-strip-v49 .sdc-bs-inner{width:min(100%,1920px);margin:auto;padding-inline:clamp(16px,3.8vw,72px);display:flex;align-items:center;gap:20px;min-width:0}
.sdc-brand-strip-v49 h2{font-size:clamp(18px,1.5vw,24px);line-height:1.2;font-weight:700;letter-spacing:-.025em;flex:none;margin:0;padding-left:14px;border-left:2px solid #ed8028;color:#f5f4f2}
.sdc-brand-strip-v49 .sdc-bs-viewport{flex:1;min-width:0;overflow:hidden}
.sdc-brand-strip-v49 .sdc-bs-track{display:flex;width:max-content;animation:sdc-brand-loop-v50 86s linear infinite}
.sdc-brand-strip-v49 .sdc-bs-group{display:flex;align-items:stretch;gap:12px;list-style:none;margin:0;padding:0 12px 0 0;flex:none}
.sdc-brand-strip-v49 .sdc-bs-card{width:156px;height:76px;flex:none;display:grid;place-items:center;background:#23292e;border:1px solid #ffffff20;border-radius:10px;padding:8px;box-sizing:border-box}
.sdc-brand-strip-v49 .sdc-bs-card img{display:block;width:100%;height:100%;max-width:134px;max-height:52px;object-fit:contain;background:#f8f8f7;border-radius:4px;padding:4px;box-sizing:border-box}
.sdc-brand-strip-v49 .sdc-bs-viewport:focus-visible{outline:1px solid #ffab70;outline-offset:3px}
.sdc-brand-strip-v49 .sdc-bs-viewport[data-paused] .sdc-bs-track{animation-play-state:paused}
@keyframes sdc-brand-loop-v50{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@media(max-width:760px){.sdc-brand-strip-v49{padding:14px 0}.sdc-brand-strip-v49 .sdc-bs-inner{flex-wrap:wrap;gap:10px}.sdc-brand-strip-v49 h2{flex:1 1 100%;font-size:18px}.sdc-brand-strip-v49 h2 br{display:none}.sdc-brand-strip-v49 .sdc-bs-viewport{flex:1 1 100%}.sdc-brand-strip-v49 .sdc-bs-card{width:134px;height:66px}.sdc-brand-strip-v49 .sdc-bs-card img{max-width:112px;max-height:46px}}
@media(prefers-reduced-motion:reduce){.sdc-brand-strip-v49 .sdc-bs-track{animation:none}.sdc-brand-strip-v49 .sdc-bs-copy{display:none}.sdc-brand-strip-v49 .sdc-bs-viewport{overflow-x:auto}}
</style>
<script>
(()=>{
 const viewport=document.querySelector('.sdc-brand-strip-v49 .sdc-bs-viewport');
 if(!viewport)return;
 // No visible controls and no hover pause. Keyboard pause remains available for accessibility.
 viewport.addEventListener('keydown',event=>{
  if(event.key===' '){event.preventDefault();viewport.toggleAttribute('data-paused');}
 });
})();
</script>
