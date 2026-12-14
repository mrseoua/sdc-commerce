(() => {
 'use strict';
 const select=document.getElementById('sp-city');
 if(!select||!select.options.length)return;
 const parent=select.parentElement;
 const wrap=document.createElement('div');wrap.className='sdc-city-picker';
 const trigger=document.createElement('button');trigger.type='button';trigger.className='sdc-city-trigger';
 trigger.setAttribute('aria-haspopup','listbox');trigger.setAttribute('aria-expanded','false');trigger.setAttribute('aria-controls','sdc-city-options');trigger.setAttribute('aria-label','Регіон доставки');
 const label=document.createElement('span');const chevron=document.createElement('span');chevron.className='sdc-city-chevron';chevron.setAttribute('aria-hidden','true');
 trigger.append(label,chevron);
 const list=document.createElement('div');list.className='sdc-city-options';list.id='sdc-city-options';list.setAttribute('role','listbox');list.setAttribute('aria-label','Регіон доставки');list.hidden=true;
 const caption=document.createElement('div');caption.className='sdc-city-caption';caption.textContent='Оберіть регіон';caption.setAttribute('aria-hidden','true');list.append(caption);
 const entries=Array.from(select.options).map(option=>{
  const b=document.createElement('button');b.type='button';b.className='sdc-city-option';b.setAttribute('role','option');b.tabIndex=-1;b.dataset.region=option.value;
  const t=document.createElement('span');t.textContent=option.textContent.trim();b.append(t);
  const check=document.createElement('span');check.textContent='✓';check.className='sdc-city-check';check.setAttribute('aria-hidden','true');b.append(check);
  b.addEventListener('click',()=>{select.value=option.value;select.dispatchEvent(new Event('change',{bubbles:true}));close(true);});list.append(b);return b;
 });
 function sync(){
  const option=select.selectedOptions[0]||select.options[0];label.textContent=option.textContent.trim();
  trigger.setAttribute('aria-label','Регіон доставки: '+label.textContent);
  entries.forEach(b=>b.setAttribute('aria-selected',String(b.dataset.region===select.value)));
 }
 function close(focus=false){list.hidden=true;trigger.setAttribute('aria-expanded','false');if(focus)trigger.focus();}
 function open(){list.hidden=false;trigger.setAttribute('aria-expanded','true');(entries.find(b=>b.dataset.region===select.value)||entries[0]).focus();}
 trigger.addEventListener('click',()=>list.hidden?open():close());
 trigger.addEventListener('keydown',e=>{if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();open();}});
 list.addEventListener('keydown',e=>{
  let i=entries.indexOf(document.activeElement);if(e.key==='Escape'){e.preventDefault();close(true);return;}
  if(e.key==='Tab'){close();return;}
  if(e.key==='ArrowDown')i=(i+1)%entries.length;
  else if(e.key==='ArrowUp')i=(i-1+entries.length)%entries.length;
  else if(e.key==='Home')i=0;else if(e.key==='End')i=entries.length-1;else return;
  e.preventDefault();entries[i].focus();
 });
 document.addEventListener('pointerdown',e=>{if(!wrap.contains(e.target))close();});
 document.addEventListener('focusin',e=>{if(!wrap.contains(e.target))close();});
 select.addEventListener('change',sync);
 wrap.append(trigger,list);parent.append(wrap);select.hidden=true;select.tabIndex=-1;sync();
})();