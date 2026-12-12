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
 const rows=Array.from(mega.querySelectorAll('[data-mm-row]')), panels=Array.from(mega.querySelectorAll('[data-mm-panel]')), search=mega.querySelector('[data-mega-search]'), empty=mega.querySelector('[data-mega-empty]'),status=mega.querySelector('[data-mega-status]'),rail=mega.querySelector('.sdc-mm-rail'),stage=mega.querySelector('.sdc-mm-stage'),back=mega.querySelector('[data-mm-back]');
 const mobile=window.matchMedia('(max-width:760px)');
 let active=null,timer=null,lastControl=null;
 mega.classList.add('is-enhanced');
 function cancel(){clearTimeout(timer);timer=null;}
 function choose(slug,drill=false,focus=false){
  cancel();active=slug;
  rows.forEach(row=>{const selected=row.dataset.mmRow===slug;row.classList.toggle('is-active',selected);row.querySelector('[data-mm-open]')?.setAttribute('aria-expanded',String(selected&&(!mobile.matches||drill)));});
  panels.forEach(panel=>panel.hidden=panel.dataset.mmPanel!==slug);
  if(drill&&mobile.matches){mega.classList.add('is-drilled');mega.scrollTop=0;if(focus)back?.focus({preventScroll:true});}
  if(stage)stage.scrollTop=0;
 }
 function reset(){
  cancel();if(search)search.value='';rows.forEach(r=>r.hidden=false);if(empty)empty.hidden=true;if(status)status.textContent=String(rows.length);
  mega.classList.remove('is-drilled');choose(rows[0]?.dataset.mmRow||null);mega.scrollTop=0;if(rail)rail.scrollTop=0;
 }
 function fit(){if(!details.open)return;const top=mega.getBoundingClientRect().top;mega.style.setProperty('--sdc-menu-max',Math.max(100,window.innerHeight-Math.max(0,top)-12)+'px');}
 function close(focus=false){cancel();details.open=false;if(focus)trigger.focus();}
 function filter(){
  cancel();const q=(search?.value||'').trim().toLocaleLowerCase('uk');const found=rows.filter(row=>{const match=(row.dataset.mmSearch||'').toLocaleLowerCase('uk').includes(q);row.hidden=!match;return match;});
  if(empty)empty.hidden=found.length>0;if(status)status.textContent=String(found.length);
  mega.classList.remove('is-drilled');choose(found.some(r=>r.dataset.mmRow===active)?active:found[0]?.dataset.mmRow||null);
 }
 rows.forEach(row=>{
   const slug=row.dataset.mmRow,link=row.querySelector('a'),button=row.querySelector('[data-mm-open]');
   row.addEventListener('pointerenter',e=>{if(mobile.matches||e.pointerType!=='mouse'||row.hidden)return;cancel();timer=setTimeout(()=>choose(slug),300);});
   row.addEventListener('pointerleave',cancel);
   link?.addEventListener('focus',()=>{if(!mobile.matches)choose(slug);});
   link?.addEventListener('keydown',e=>{if(e.key==='ArrowRight'&&button){e.preventDefault();lastControl=link;choose(slug,true,true);if(!mobile.matches)panels.find(p=>p.dataset.mmPanel===slug)?.querySelector('a')?.focus();}});
   button?.addEventListener('click',()=>{lastControl=button;choose(slug,true,true);if(!mobile.matches)panels.find(p=>p.dataset.mmPanel===slug)?.querySelector('a')?.focus();});
 });
 stage?.addEventListener('pointerenter',cancel);
 back?.addEventListener('click',()=>{mega.classList.remove('is-drilled');choose(active);lastControl?.focus({preventScroll:true});});
 search?.addEventListener('input',filter);
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 details.addEventListener('toggle',()=>{if(details.open){reset();fit();}else cancel();});
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();details.open=true;trigger.focus();fit();}));
 document.addEventListener('pointerdown',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();if(mobile.matches&&mega.classList.contains('is-drilled')){mega.classList.remove('is-drilled');choose(active);lastControl?.focus({preventScroll:true});}else close(true);}});
 document.addEventListener('focusin',e=>{if(details.open&&!details.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 mobile.addEventListener('change',()=>{reset();fit();});window.addEventListener('resize',fit,{passive:true});
 mega.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',()=>close()));
 reset();
})();
