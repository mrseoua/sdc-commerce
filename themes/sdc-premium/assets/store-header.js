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
 const search=mega.querySelector('[data-mega-search]'), empty=mega.querySelector('[data-mega-empty]');
 mega.classList.add('is-enhanced');
 function filter(){const q=(search?.value||'').trim().toLocaleLowerCase('uk');let count=0;cards.forEach(card=>{const match=(card.dataset.search||'').toLocaleLowerCase('uk').includes(q);card.hidden=!match;if(match)count++;});if(empty)empty.hidden=count!==0;}
 function reset(){if(search)search.value='';filter();mega.scrollTop=0;}
 function close(focus=false){details.open=false;reset();if(focus)trigger.focus();}
 function fit(){if(details.open){const top=mega.getBoundingClientRect().top;mega.style.maxHeight=Math.max(120,window.innerHeight-top-12)+'px';}}
 search?.addEventListener('input',filter);
 details.addEventListener('toggle',()=>{if(details.open){reset();fit();}else reset();});
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();details.open=true;trigger.focus();fit();}));
 document.addEventListener('pointerdown',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();close(true);}});
 document.addEventListener('focusin',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 window.addEventListener('resize',fit,{passive:true});
 mega.querySelectorAll('a[href]').forEach(a=>a.addEventListener('click',()=>close()));
})();
