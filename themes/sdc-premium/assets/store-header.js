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
 const hoverDelay=70;
 let active=null,timer=null,lastControl=null;
 mega.classList.add('is-enhanced');
 trigger.setAttribute('role','button');trigger.setAttribute('aria-expanded','false');
 const isOpen=()=>details.hasAttribute('data-open');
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
  mega.classList.remove('is-drilled');choose(rows.some(r=>r.dataset.mmRow===mega.dataset.currentRoot)?mega.dataset.currentRoot:(rows[0]?.dataset.mmRow||null));mega.scrollTop=0;if(rail)rail.scrollTop=0;
 }
 function fit(){if(!isOpen())return;const top=details.getBoundingClientRect().top;mega.style.setProperty('--sdc-menu-max',Math.max(260,window.innerHeight-Math.max(0,top)-16)+'px');}
 function open(){if(isOpen())return;reset();details.setAttribute('data-open','');details.inert=false;details.setAttribute('aria-hidden','false');trigger.setAttribute('aria-expanded','true');fit();if(!mobile.matches&&mega.dataset.currentRoot){requestAnimationFrame(()=>{if(isOpen())rows.find(r=>r.dataset.mmRow===active)?.scrollIntoView({block:'nearest',inline:'nearest'});});}}
 function close(focus=false){if(!isOpen())return;cancel();if(focus||details.contains(document.activeElement))trigger.focus({preventScroll:true});details.inert=true;details.setAttribute('aria-hidden','true');details.removeAttribute('data-open');trigger.setAttribute('aria-expanded','false');}
 trigger.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();if(isOpen())close();else open();});
 trigger.addEventListener('keydown',e=>{if(e.key===' '){e.preventDefault();if(isOpen())close();else open();}else if(e.key==='ArrowDown'||(e.key==='Tab'&&!e.shiftKey&&isOpen())){e.preventDefault();open();(search||rows[0]?.querySelector('a'))?.focus();}});
 function filter(){
  cancel();const q=(search?.value||'').trim().toLocaleLowerCase('uk');const found=rows.filter(row=>{const match=(row.dataset.mmSearch||'').toLocaleLowerCase('uk').includes(q);row.hidden=!match;return match;});
  if(empty)empty.hidden=found.length>0;if(status)status.textContent=String(found.length);
  mega.classList.remove('is-drilled');choose(found.some(r=>r.dataset.mmRow===active)?active:found[0]?.dataset.mmRow||null);
 }
 rows.forEach(row=>{
   const slug=row.dataset.mmRow,link=row.querySelector('a'),button=row.querySelector('[data-mm-open]');
   row.addEventListener('pointerenter',e=>{if(mobile.matches||e.pointerType!=='mouse'||row.hidden)return;cancel();if(slug===active)return;timer=setTimeout(()=>{if(isOpen()&&!row.hidden)choose(slug);},hoverDelay);});
   row.addEventListener('pointerleave',cancel);
   link?.addEventListener('focus',()=>{if(!mobile.matches)choose(slug);});
   link?.addEventListener('keydown',e=>{if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();const visible=rows.filter(r=>!r.hidden),i=visible.indexOf(row),next=visible[(i+(e.key==='ArrowDown'?1:-1)+visible.length)%visible.length];next?.querySelector('a')?.focus();}else if(e.key==='ArrowRight'&&button){e.preventDefault();lastControl=link;choose(slug,true,true);if(!mobile.matches)panels.find(p=>p.dataset.mmPanel===slug)?.querySelector('a')?.focus();}});
   button?.addEventListener('click',()=>{lastControl=button;choose(slug,true,true);if(!mobile.matches)panels.find(p=>p.dataset.mmPanel===slug)?.querySelector('a')?.focus();});
 });
 stage?.addEventListener('pointerenter',cancel);
 stage?.addEventListener('keydown',e=>{if(e.key==='ArrowLeft'&&!mobile.matches){e.preventDefault();rows.find(r=>r.dataset.mmRow===active)?.querySelector('a')?.focus();}});
 back?.addEventListener('click',()=>{mega.classList.remove('is-drilled');choose(active);lastControl?.focus({preventScroll:true});});
 search?.addEventListener('input',filter);
 mega.querySelector('[data-mega-close]')?.addEventListener('click',()=>close(true));
 document.querySelectorAll('[data-sp-open-catalog]').forEach(link=>link.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.altKey||e.shiftKey||e.button!==0)return;e.preventDefault();if(isOpen())close(true);else{open();trigger.focus({preventScroll:true});}}));
 document.addEventListener('pointerdown',e=>{if(isOpen()&&!details.contains(e.target)&&!trigger.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&isOpen()){e.preventDefault();if(mobile.matches&&mega.classList.contains('is-drilled')){mega.classList.remove('is-drilled');choose(active);lastControl?.focus({preventScroll:true});}else close(true);}});
 document.addEventListener('focusin',e=>{if(isOpen()&&!details.contains(e.target)&&!trigger.contains(e.target)&&!e.target.closest('[data-sp-open-catalog]'))close();});
 mobile.addEventListener('change',()=>{reset();fit();});window.addEventListener('resize',fit,{passive:true});
 mega.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',()=>close()));
 reset();
 // Read-only design previews, only on the SDC staging host or local test fixture.
 if(location.hostname==='www.sdc-dev.mrseo.com.ua'||location.hostname==='sdc-dev.mrseo.com.ua'||location.protocol==='file:'){
  const variant=new URLSearchParams(location.search).get('sdc_menu_preview');
  if(['editorial','atelier','graphite'].includes(variant)){
   mega.dataset.menuPreview=variant;
   open();
  }
 }
})();
