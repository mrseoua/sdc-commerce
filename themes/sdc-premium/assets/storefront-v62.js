(()=>{
'use strict';
const header=document.querySelector('[data-sdc-header-v62]'),hero=document.querySelector('[data-sdc-hero-v62]'),strip=document.querySelector('.sdc-brand-strip-v49');
if(hero&&header){
 const slides=[...hero.querySelectorAll('[data-sdc-slide]')],dots=[...hero.querySelectorAll('[data-sdc-dot]')];let current=0;
 function choose(index){current=(index+slides.length)%slides.length;slides.forEach((slide,i)=>{if(i===current){const im=slide.querySelector('img[data-src]');if(im){im.src=im.dataset.src;im.removeAttribute('data-src');}}slide.hidden=i!==current;});dots.forEach((dot,i)=>dot.setAttribute('aria-pressed',String(i===current)));}
 hero.querySelector('[data-sdc-slide-prev]')?.addEventListener('click',()=>choose(current-1));
 hero.querySelector('[data-sdc-slide-next]')?.addEventListener('click',()=>choose(current+1));
 dots.forEach((dot,i)=>dot.addEventListener('click',()=>choose(i)));
 function fit(){if(innerWidth<=760){hero.style.removeProperty('--sdc-hero-fit');return;}const top=hero.getBoundingClientRect().top+scrollY;const reserve=strip?strip.getBoundingClientRect().height:0;const available=innerHeight-top-reserve;hero.style.setProperty('--sdc-hero-fit',Math.max(300,Math.min(760,Math.floor(available)))+'px');}
 fit();addEventListener('resize',fit,{passive:true});
 if('ResizeObserver'in window){const observer=new ResizeObserver(fit);observer.observe(header);if(strip)observer.observe(strip);}
}
if(!header)return;
const dialog=header.querySelector('[data-sdc-favorites-dialog]'),list=dialog?.querySelector('[data-sdc-favorites-list]'),empty=dialog?.querySelector('[data-sdc-favorites-empty]'),count=header.querySelector('[data-sdc-favorites-count]');
const key='sdc_favorites_v62';let items=[];
function safeURL(raw){try{const u=new URL(raw,location.href);return u.origin===location.origin&&/^https?:$/.test(u.protocol)?u.href:'';}catch{return '';}}
try{const data=JSON.parse(localStorage.getItem(key)||'[]');if(Array.isArray(data))items=data.filter(x=>x&&typeof x.id==='string'&&typeof x.name==='string'&&safeURL(x.url)).slice(0,100);}catch{}
const buttons=[...document.querySelectorAll('[data-sdc-save-product]')];
function sync(){
 if(count){count.hidden=items.length===0;count.textContent=String(items.length);}
 buttons.forEach(b=>{const saved=items.some(x=>x.id===b.dataset.sdcSaveProduct);b.setAttribute('aria-pressed',String(saved));b.textContent=saved?'♥ У обраному':'♡ Додати до обраного';});
 if(!list)return;
 list.replaceChildren();if(empty)empty.hidden=items.length>0;
 items.forEach(item=>{const li=document.createElement('li'),a=document.createElement('a'),remove=document.createElement('button');a.href=safeURL(item.url);a.textContent=item.name;remove.type='button';remove.textContent='×';remove.setAttribute('aria-label','Видалити '+item.name);remove.addEventListener('click',()=>{items=items.filter(x=>x.id!==item.id);persist();});li.append(a,remove);list.append(li);});
}
function persist(){try{localStorage.setItem(key,JSON.stringify(items));}catch{}sync();}
buttons.forEach(b=>b.addEventListener('click',()=>{const id=b.dataset.sdcSaveProduct;if(items.some(x=>x.id===id))items=items.filter(x=>x.id!==id);else{const url=safeURL(b.dataset.productUrl);if(url&&items.length<100)items.push({id,name:b.dataset.productName||'Товар',url});}persist();}));
header.querySelector('[data-sdc-favorites-open]')?.addEventListener('click',()=>{sync();if(dialog&&!dialog.open)dialog.showModal();});
header.querySelector('[data-sdc-favorites-close]')?.addEventListener('click',()=>dialog?.close());
dialog?.addEventListener('click',e=>{if(e.target===dialog){const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close();}});
sync();
})();
