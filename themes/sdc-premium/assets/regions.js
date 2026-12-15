(() => {
 'use strict';
 const select=document.getElementById('sp-city');
 if(!select)return;
 const options=Array.from(select.options);
 const central=options.find(o=>o.value==='ua')||options[0];
 if(!central)return;
 try{
  const saved=localStorage.getItem('sdc_selected_region')||localStorage.getItem('sdc_contact_city');
  const current=select.dataset.rseoRegion;
  if(current&&options.some(o=>o.value===current))select.value=current;
  else if(saved&&options.some(o=>o.value===saved&&!o.dataset.rseoUrl))select.value=saved;
 }catch(e){}
 function update(){
  const option=select.selectedOptions[0]||central;
  const id=option.value,preview=option.dataset.preview==='1';
  const phone=option.dataset.phone||central.dataset.phone;
  const label=option.dataset.phoneLabel||central.dataset.phoneLabel||phone;
  const header=document.getElementById('sp-phone'), text=document.getElementById('sp-phone-text');
  if(phone){
   if(header)header.href='tel:'+phone;
   if(text)text.textContent=label;
   document.querySelectorAll('[data-pdp-phone]').forEach(a=>{
    a.href='tel:'+phone;
    const t=a.querySelector('[data-pdp-phone-number]');if(t)t.textContent=label;
   });
  }
  try{localStorage.setItem('sdc_selected_region',id);}catch(e){}
  document.querySelectorAll('[data-sdc-region-product]').forEach(el=>{
   let offers={};try{offers=JSON.parse(el.dataset.sdcRegionProduct)||{};}catch(e){}
   el.hidden=id==='ua';
   if(preview){
    el.textContent='Вінниця · тестовий регіон. Наявність, ціна та доставка цього товару не підтверджені.';
   }else if(offers[id]==='local'){
    el.textContent=option.textContent.trim()+' · Місцева пропозиція. Наявність та ціну уточнюйте.';
   }else if(offers[id]==='request'){
    el.textContent=option.textContent.trim()+' · Під замовлення. Умови уточнюйте.';
   }else{
    el.textContent=option.textContent.trim()+' · Наявність та доставку уточнюйте у менеджера.';
   }
  });
  document.querySelectorAll('[data-mm-panel]').forEach(panel=>{
   let note=panel.querySelector('[data-sdc-region-menu]');
   if(!note&&preview){
    note=document.createElement('p');
    note.dataset.sdcRegionMenu='';
    note.className='sdc-region-menu-note';
    const heading=panel.querySelector('.sdc-mm-panel-heading');
    if(heading)heading.after(note);
   }
   if(!note)return;
   note.hidden=!preview;
   if(preview)note.textContent=panel.dataset.mmPanel==='budivelni-bloky'
    ?'Вінниця · тест: локальний напрямок — газобетон. Наявність товарів не підтверджена.'
    :'Вінниця · тест: місцевий асортимент не налаштовано. Можливість доставки уточнюйте.';
  });
  document.querySelectorAll('[data-sdc-region-order]').forEach(el=>{el.value=preview?'ua':id;});
 }
 select.addEventListener('change',()=>{
  update();
  const url=select.selectedOptions[0]?.dataset.rseoUrl;
  if(url){const dest=new URL(url,location.href);if(dest.origin===location.origin&&dest.pathname!==location.pathname)location.assign(dest.href);}
 });
 update();
})();
