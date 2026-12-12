(() => {
 'use strict';
 const details=document.getElementById('sp-catalog'), mega=document.getElementById('sp-mega'), trigger=document.getElementById('sp-catalog-trigger');
 const city=document.getElementById('sp-city'),phone=document.getElementById('sp-phone'),phoneText=document.getElementById('sp-phone-text');
 if(city&&phone&&phoneText){
 const contacts={kr:['+380675644002','067 564 40 02'],dn:['+380675422003','067 542 20 03']};
 const update=()=>{const c=contacts[city.value]||contacts.kr;phone.href='tel:'+c[0];phoneText.textContent=c[1];try{localStorage.setItem('sdc_contact_city',city.value)}catch(e){}};
 try{const saved=localStorage.getItem('sdc_contact_city');if(saved&&contacts[saved])city.value=saved}catch(e){}city.addEventListener('change',update);update();
 }
 if(!details||!mega||!trigger)return;
 const cards=Array.from(mega.querySelectorAll('[data-mega-card]'));
 const sides=Array.from(mega.querySelectorAll('[data-mega-side]')),panels=Array.from(mega.querySelectorAll('[data-mega-panel]')),buttons=Array.from(mega.querySelectorAll('[data-mega-detail]'));
 const search=mega.querySelector('[data-mega-search]'),empty=mega.querySelector('[data-mega-empty]'),status=mega.querySelector('[data-mega-status]');
 const stage=mega.querySelector('.sp-mega-stage'),layer=mega.querySelector('[data-mega-details]'),sidebar=mega.querySelector('.sp-mega-sidebar');
 const desktop=window.matchMedia('(min-width: 761px) and (hover: hover) and (pointer: fine)');
 let active=null,anchor=null,lastButton=null,hideTimer=null,showTimer=null;
 mega.classList.add('is-enhanced');
 panels.forEach(p=>p.hidden=true);
 function cancelTimers(){clearTimeout(hideTimer);clearTimeout(showTimer);}
 function hidePanels(){cancelTimers();active=null;anchor=null;panels.forEach(p=>p.hidden=true);buttons.forEach(b=>b.setAttribute('aria-expanded','false'));sides.forEach(a=>a.classList.remove('is-active'));if(layer){layer.classList.remove('is-open');layer.style.removeProperty('--fly-top');layer.style.removeProperty('--fly-height');}}
 function filter(){const q=(search?.value||'').trim().toLocaleLowerCase('uk');let count=0;cards.forEach(card=>{const match=(card.dataset.search||'').toLocaleLowerCase('uk').includes(q);card.hidden=!match;if(match)count++;});if(empty)empty.hidden=count!==0;if(status)status.textContent=count+' напрямів';}
 function reset(){if(search)search.value='';hidePanels();filter();mega.scrollTop=0;}
 function close(focus=false){details.open=false;reset();if(focus)trigger.focus();}
 function positionPanel(){
   if(!active||!layer||!stage||!desktop.matches)return;
   const bounds=mega.getBoundingClientRect(),stageRect=stage.getBoundingClientRect(),row=anchor?.getBoundingClientRect();
   const visibleTop=Math.max(bounds.top,stageRect.top),visibleBottom=Math.min(bounds.bottom,window.innerHeight);
   const room=Math.max(100,visibleBottom-visibleTop-12);
   const panel=panels.find(p=>!p.hidden);
   const height=Math.min(room,panel?.scrollHeight||room);
   const y=Math.min(Math.max(visibleTop+4,row?.top||visibleTop),Math.max(visibleTop+4,visibleBottom-height-8));
   layer.style.setProperty('--fly-top',Math.max(0,y-stageRect.top)+'px');
   layer.style.setProperty('--fly-height',room+'px');
 }
 function fit(){if(details.open){const top=mega.getBoundingClientRect().top;const h=Math.max(120,window.innerHeight-Math.max(0,top)-12);mega.style.maxHeight=h+'px';mega.style.setProperty('--sp-mega-available',h+'px');positionPanel();}}
 function openPanel(slug,source,focus=false){
   cancelTimers();const panel=panels.find(p=>p.dataset.megaPanel===slug);if(!panel){hidePanels();return false;}
   active=slug;anchor=source;lastButton=source;
   panels.forEach(p=>p.hidden!==true&&p!==panel?p.hidden=true:null);panel.hidden=false;
   buttons.forEach(b=>b.setAttribute('aria-expanded',String(b.dataset.megaDetail===slug)));
   sides.forEach(a=>a.classList.toggle('is-active',a.dataset.megaSide===slug));
   layer?.classList.add('is-open');positionPanel();
   if(!desktop.matches){panel.scrollIntoView({block:'nearest',behavior:'auto'});}
   if(focus)panel.querySelector('a[href]')?.focus({preventScroll:true});
   return true;
 }
 function scheduleHide(){clearTimeout(showTimer);clearTimeout(hideTimer);hideTimer=setTimeout(()=>{if(layer?.contains(document.activeElement))return;hidePanels();},280);}
 sides.forEach(a=>{
   const row=a.closest('.sdc-tree-node'),branch=row?.querySelector(':scope > .sdc-tree-branch'),summary=branch?.querySelector(':scope > summary');
   row?.addEventListener('pointerenter',()=>{if(!desktop.matches||!details.open)return;cancelTimers();showTimer=setTimeout(()=>openPanel(a.dataset.megaSide,a),90);});
   row?.addEventListener('pointerleave',()=>{if(desktop.matches)scheduleHide();});
   summary?.addEventListener('click',e=>{if(!desktop.matches)return;e.preventDefault();if(active===a.dataset.megaSide)hidePanels();else openPanel(a.dataset.megaSide,a,true);});
   summary?.addEventListener('keydown',e=>{if(desktop.matches&&e.key==='ArrowRight'){e.preventDefault();openPanel(a.dataset.megaSide,a,true);}});
 });
 layer?.addEventListener('pointerenter',cancelTimers);layer?.addEventListener('pointerleave',()=>{if(desktop.matches)scheduleHide();});
 layer?.addEventListener('focusin',cancelTimers);
 layer?.addEventListener('focusout',e=>{if(desktop.matches&&!layer.contains(e.relatedTarget))scheduleHide();});
 search?.addEventListener('input',()=>{hidePanels();filter();});
 mega.querySelector('[data-mega-reset]')?.addEventListener('click',reset);
 buttons.forEach(b=>b.addEventListener('click',()=>{if(active===b.dataset.megaDetail)hidePanels();else openPanel(b.dataset.megaDetail,b,true);}));
 mega.querySelectorAll('[data-mega-back]').forEach(b=>b.addEventListener('click',()=>{const prev=lastButton;hidePanels();prev?.focus({preventScroll:true});}));
 details.addEventListener('toggle',()=>{if(details.open){reset();fit();}else reset();});
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();details.open=true;trigger.focus();fit();}));
 document.addEventListener('pointerdown',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();if(active){const prev=lastButton;hidePanels();prev?.focus({preventScroll:true});}else close(true);}});
 document.addEventListener('focusin',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 window.addEventListener('resize',fit,{passive:true});mega.addEventListener('scroll',positionPanel,{passive:true});sidebar?.addEventListener('scroll',positionPanel,{passive:true});desktop.addEventListener('change',hidePanels);
 mega.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',()=>close()));
})();
