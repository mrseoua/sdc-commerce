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
 const tabs=Array.from(mega.querySelectorAll('[data-mega-target]')), panels=Array.from(mega.querySelectorAll('[data-mega-panel]'));
 const mobile=window.matchMedia('(max-width:760px)'), fine=window.matchMedia('(hover:hover) and (pointer:fine)');
 const back=mega.querySelector('[data-mega-back]');
 let active=null;
 function select(tab,drill=false){
  const panel=panels.find(p=>p.dataset.megaPanel===tab.dataset.megaTarget);
  if(!panel)return false;
  active=tab;
  tabs.forEach(t=>{const selected=t===tab;t.classList.toggle('is-active',selected);if(selected)t.setAttribute('aria-current','true');else t.removeAttribute('aria-current');});
  panels.forEach(p=>p.hidden=p!==panel);
  if(drill&&mobile.matches){mega.classList.add('is-drilled');mega.scrollTop=0;back?.focus();}
  return true;
 }
 function reset(){mega.classList.remove('is-drilled');mega.scrollTop=0;}
 function close(focus=false){details.open=false;reset();if(focus)trigger.focus();}
 function fit(){if(details.open){const top=mega.getBoundingClientRect().top;mega.style.maxHeight=Math.max(120,Math.min(680,window.innerHeight-top-12))+'px';}}
 if(tabs.length&&panels.length){mega.classList.add('is-enhanced');select(tabs[0]);}
 tabs.forEach(tab=>{
  tab.addEventListener('pointerenter',()=>{if(details.open&&fine.matches&&!mobile.matches)select(tab);});
  tab.addEventListener('focus',()=>{if(details.open&&!mobile.matches)select(tab);});
  tab.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;if(select(tab,true)){e.preventDefault();if(!mobile.matches)mega.querySelector('[data-mega-panel]:not([hidden]) .sp-mega-category-link')?.focus();}});
 });
 details.addEventListener('toggle',()=>{if(details.open){reset();fit();}else reset();});
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 back?.addEventListener('click',()=>{reset();active?.focus();});
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();details.open=true;trigger.focus();fit();}));
 document.addEventListener('pointerdown',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();close(true);}});
 document.addEventListener('focusin',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 mobile.addEventListener('change',()=>{reset();fit();});
 window.addEventListener('resize',fit,{passive:true});
 mega.querySelectorAll('a[href]').forEach(a=>{if(!a.hasAttribute('data-mega-target'))a.addEventListener('click',()=>close());});
})();
