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
 const sides=Array.from(mega.querySelectorAll('[data-mega-side]')), panels=Array.from(mega.querySelectorAll('[data-mega-panel]')),buttons=Array.from(mega.querySelectorAll('[data-mega-detail]'));
 const search=mega.querySelector('[data-mega-search]'),empty=mega.querySelector('[data-mega-empty]'),status=mega.querySelector('[data-mega-status]');
 let selected='',lastButton=null;
 mega.classList.add('is-enhanced');panels.forEach(p=>p.hidden=true);
 function hidePanels(){panels.forEach(p=>p.hidden=true);buttons.forEach(b=>b.setAttribute('aria-expanded','false'));}
 function filter(){const q=(search?.value||'').trim().toLocaleLowerCase('uk');let count=0;cards.forEach(card=>{const match=(card.dataset.search||'').toLocaleLowerCase('uk').includes(q);card.hidden=!match;if(match)count++;});if(empty)empty.hidden=count!==0;if(status)status.textContent=count+' напрямів';}
 function reset(){selected='';if(search)search.value='';sides.forEach(a=>a.classList.remove('is-active'));hidePanels();filter();mega.scrollTop=0;}
 function close(focus=false){details.open=false;reset();if(focus)trigger.focus();}
 function fit(){if(details.open){const top=mega.getBoundingClientRect().top;const h=Math.max(120,window.innerHeight-top-12);mega.style.maxHeight=h+'px';mega.style.setProperty('--sp-mega-available',h+'px');}}
 function reveal(el){const bounds=mega.getBoundingClientRect(),r=el.getBoundingClientRect();if(r.top<bounds.top+8)mega.scrollTop+=r.top-bounds.top-8;else if(r.bottom>bounds.bottom-8)mega.scrollTop+=Math.min(r.bottom-bounds.bottom+8,r.top-bounds.top-8);}
 function openPanel(slug,button){const panel=panels.find(p=>p.dataset.megaPanel===slug);if(!panel)return false;const wasOpen=!panel.hidden;hidePanels();if(wasOpen&&button)return true;panel.hidden=false;lastButton=button||null;buttons.filter(b=>b.dataset.megaDetail===slug).forEach(b=>b.setAttribute('aria-expanded','true'));reveal(panel);if(button)panel.querySelector('[data-mega-back]')?.focus({preventScroll:true});return true;}
 search?.addEventListener('input',()=>{hidePanels();selected='';sides.forEach(a=>a.classList.remove('is-active'));filter();});
 mega.querySelector('[data-mega-reset]')?.addEventListener('click',reset);
 sides.forEach(a=>a.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||e.button!==0)return;const slug=a.dataset.megaSide;const card=cards.find(c=>c.dataset.cardSlug===slug);if(!card)return;e.preventDefault();if(search)search.value='';filter();hidePanels();selected=slug;sides.forEach(s=>s.classList.toggle('is-active',s===a));reveal(card);card.querySelector('a[data-mega-target]')?.focus({preventScroll:true});}));
 buttons.forEach(b=>b.addEventListener('click',()=>openPanel(b.dataset.megaDetail,b)));
 mega.querySelectorAll('[data-mega-back]').forEach(b=>b.addEventListener('click',()=>{hidePanels();lastButton?.focus();}));
 details.addEventListener('toggle',()=>{if(details.open){reset();fit();}else reset();});
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();details.open=true;trigger.focus();fit();}));
 document.addEventListener('pointerdown',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();close(true);}});
 document.addEventListener('focusin',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 window.addEventListener('resize',fit,{passive:true});
 mega.querySelectorAll('a[href]:not([data-mega-side])').forEach(a=>a.addEventListener('click',()=>close()));
})();
