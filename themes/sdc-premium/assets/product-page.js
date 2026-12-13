(() => {
 'use strict';
 const fmt=new Intl.NumberFormat('uk-UA');
 const headerPhone=document.getElementById('sp-phone'), city=document.getElementById('sp-city');
 function syncPhone(){if(headerPhone&&headerPhone.href.startsWith('tel:'))document.querySelectorAll('[data-pdp-phone]').forEach(a=>{a.href=headerPhone.href;const label=a.querySelector('[data-pdp-phone-number]');if(label)label.textContent=document.getElementById('sp-phone-text')?.textContent.trim()||headerPhone.href.slice(4);});}
 city?.addEventListener('change',syncPhone);syncPhone();
 document.querySelectorAll('.sdc-pdp-detail-link').forEach(a=>a.addEventListener('click',e=>{
  const panel=document.getElementById('tab-additional_information'),tab=document.querySelector('.wc-tabs a[href="#tab-additional_information"],.woocommerce-tabs ul.tabs a[href="#tab-additional_information"]');
  if(!panel||!tab)return;e.preventDefault();tab.click();tab.scrollIntoView({block:'start'});tab.focus({preventScroll:true});
 }));
 document.querySelectorAll('.sdc-pdp-calc-jump').forEach(a=>a.addEventListener('click',e=>{
  const calc=document.getElementById('sdc-pdp-calculator');if(!calc)return;
  e.preventDefault();calc.open=true;calc.scrollIntoView({block:'start'});calc.querySelector('[data-pdp-area]')?.focus({preventScroll:true});
 }));
 for(const calc of document.querySelectorAll('[data-pdp-calc]')){
  const area=calc.querySelector('[data-pdp-area]'),rate=calc.querySelector('[data-pdp-rate]'),reserve=calc.querySelector('[data-pdp-reserve]'),result=calc.querySelector('[data-pdp-result]'),apply=calc.querySelector('[data-pdp-apply]');
  let quantity=0;
  const update=()=>{
   const a=Number(area.value),r=Number(rate.value),s=Number(reserve.value);
   if(!area.value||!rate.value||reserve.value===''||!area.validity.valid||!rate.validity.valid||!reserve.validity.valid||a<=0||r<=0||s<0||![a,r,s].every(Number.isFinite)){quantity=0;result.textContent='Введіть коректну площу, витрату та запас.';if(apply)apply.disabled=true;return;}
   quantity=Math.ceil(a*r*(1+s/100)-1e-9);
   const per=Number(calc.dataset.pallet);
   result.textContent='Орієнтовно: '+fmt.format(quantity)+' шт.'+(per>0?' · '+fmt.format(Math.ceil(quantity/per))+' піддонів (якщо замовляти цілими піддонами)':'');
   if(apply)apply.disabled=false;
  };
  [area,rate,reserve].forEach(el=>el.addEventListener('input',update));
  apply?.addEventListener('click',()=>{
   const qty=document.querySelector('.summary form.cart input.qty');if(!qty||qty.disabled||qty.readOnly||!quantity)return;
   const old=qty.value;qty.value=String(quantity);
   if(!qty.validity.valid){qty.value=old;result.textContent='Кількість не відповідає доступному обсягу або кроку замовлення. Уточніть у менеджера.';return;}
   qty.dispatchEvent(new Event('input',{bubbles:true}));qty.dispatchEvent(new Event('change',{bubbles:true}));qty.focus();qty.scrollIntoView({block:'center'});
  });
 }
})();
