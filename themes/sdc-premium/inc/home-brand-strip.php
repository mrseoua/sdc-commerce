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
 <li class="sdc-bs-card"><img src="<?php echo esc_url($assets.'assets/menu/brands/official/'.$slug.'.webp'); ?>" alt="<?php echo esc_attr($name); ?>" width="112" height="44" decoding="async" loading="lazy"></li>
 <?php endforeach;
};
?>
<section class="sdc-brand-strip-v49" aria-labelledby="sdc-bs-title">
 <div class="sdc-bs-inner">
  <h2 id="sdc-bs-title">Працюємо <br>з брендами</h2>
  <button type="button" class="sdc-bs-control sdc-bs-prev" aria-label="Попередні бренди" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button>
  <div class="sdc-bs-viewport" tabindex="0" aria-label="Бренди SDC">
   <div class="sdc-bs-track">
    <ul class="sdc-bs-group"><?php $sdc_strip_render(); ?></ul>
    <ul class="sdc-bs-group sdc-bs-copy" aria-hidden="true" hidden><?php $sdc_strip_render(); ?></ul>
   </div>
  </div>
  <button type="button" class="sdc-bs-control sdc-bs-next" aria-label="Наступні бренди" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
  <button type="button" class="sdc-bs-control sdc-bs-pause" aria-label="Призупинити рух брендів" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg></button>
 </div>
</section>
<style>
.sdc-brand-strip-v49{background:#171c20;color:#f4f3f1;border-top:1px solid #ffffff10;border-bottom:1px solid #ffffff19;padding:20px 0}
.sdc-brand-strip-v49 .sdc-bs-inner{width:min(100%,1920px);margin:auto;padding-inline:clamp(16px,3.8vw,72px);display:flex;align-items:center;gap:12px;min-width:0}
.sdc-brand-strip-v49 h2{font-size:clamp(17px,1.4vw,22px);line-height:1.2;font-weight:700;letter-spacing:-.025em;flex:none;margin:0 10px 0 0;padding-left:14px;border-left:2px solid #ed8028;color:#f5f4f2}
.sdc-brand-strip-v49 .sdc-bs-viewport{flex:1;min-width:0;overflow-x:auto;scrollbar-width:none;overscroll-behavior-inline:contain}
.sdc-brand-strip-v49 .sdc-bs-viewport::-webkit-scrollbar{display:none}
.sdc-brand-strip-v49 .sdc-bs-track{display:flex;width:max-content}
.sdc-brand-strip-v49 .sdc-bs-group{display:flex;align-items:stretch;gap:10px;list-style:none;margin:0;padding:0 10px 0 0;flex:none}
.sdc-brand-strip-v49 [hidden]{display:none!important}
.sdc-brand-strip-v49 .sdc-bs-card{width:132px;height:66px;flex:none;display:grid;place-items:center;background:#23292e;border:1px solid #ffffff20;border-radius:10px;padding:8px;box-sizing:border-box}
.sdc-brand-strip-v49 .sdc-bs-card img{display:block;width:100%;height:100%;max-width:112px;max-height:44px;object-fit:contain;background:#f8f8f7;border-radius:4px;padding:4px;box-sizing:border-box}
.sdc-brand-strip-v49 .sdc-bs-control{display:grid;place-items:center;background:#282e33;border:1px solid #ffffff13;color:#eceeef;border-radius:50%;width:30px;height:30px;flex:0 0 30px;padding:5px;cursor:pointer}
.sdc-brand-strip-v49 .sdc-bs-control:hover{background:#42494f}
.sdc-brand-strip-v49 .sdc-bs-control svg{width:18px;height:18px}
.sdc-brand-strip-v49 .sdc-bs-control:focus-visible,.sdc-brand-strip-v49 .sdc-bs-viewport:focus-visible{outline:1px solid #ffab70;outline-offset:3px}
@media(max-width:760px){.sdc-brand-strip-v49{padding:14px 0}.sdc-brand-strip-v49 .sdc-bs-inner{flex-wrap:wrap;gap:8px}.sdc-brand-strip-v49 h2{flex:1 1 calc(100% - 50px);font-size:17px;margin-bottom:4px}.sdc-brand-strip-v49 h2 br{display:none}.sdc-brand-strip-v49 h2 br::after{content:" "}.sdc-brand-strip-v49 .sdc-bs-pause{order:0}.sdc-brand-strip-v49 .sdc-bs-prev{order:1}.sdc-brand-strip-v49 .sdc-bs-viewport{order:2;flex:1 1 0}.sdc-brand-strip-v49 .sdc-bs-next{order:3}.sdc-brand-strip-v49 .sdc-bs-card{width:110px;height:58px}}
</style>
<script>
(()=>{
 const root=document.querySelector('.sdc-brand-strip-v49');
 if(!root)return;
 const viewport=root.querySelector('.sdc-bs-viewport'), group=root.querySelector('.sdc-bs-group'), copy=root.querySelector('.sdc-bs-copy'), prev=root.querySelector('.sdc-bs-prev'),next=root.querySelector('.sdc-bs-next'),pause=root.querySelector('.sdc-bs-pause');
 if(!viewport||!group||!copy)return;
 copy.hidden=false;[prev,next,pause].forEach(b=>b.hidden=false);
 const motion=window.matchMedia('(prefers-reduced-motion: reduce)');
 let paused=motion.matches,hover=false,focused=false,last=0,pos=0,internal=false,visible=true;
 if('IntersectionObserver' in window)new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;}).observe(root);
 function label(){pause.setAttribute('aria-label',paused?'Відновити рух брендів':'Призупинити рух брендів');pause.innerHTML=paused?'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m8 5 12 7-12 7z"/></svg>':'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>';}
 function width(){return group.getBoundingClientRect().width;}
 function move(delta){const w=width();if(w<=viewport.clientWidth)return;pos=((pos+delta)%w+w)%w;internal=true;viewport.scrollLeft=pos;internal=false;}
 viewport.addEventListener('scroll',()=>{if(!internal&&Math.abs(viewport.scrollLeft-pos)>2)pos=viewport.scrollLeft;},{passive:true});
 function tick(now){const dt=last?Math.min(now-last,50):0;last=now;if(!paused&&!hover&&!focused&&visible&&!document.hidden)move(dt*.032);requestAnimationFrame(tick);}
 root.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse')hover=true;});
 root.addEventListener('pointerleave',()=>hover=false);
 root.addEventListener('focusin',()=>focused=true);
 root.addEventListener('focusout',e=>{if(!root.contains(e.relatedTarget))focused=false;});
 prev.addEventListener('click',()=>move(-142));next.addEventListener('click',()=>move(142));
 pause.addEventListener('click',()=>{paused=!paused;label();});
 motion.addEventListener('change',e=>{paused=e.matches;label();});
 label();requestAnimationFrame(tick);
})();
</script>
