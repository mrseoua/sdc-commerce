(()=>{const listing=document.querySelector('[data-gas-listing]');if(!listing)return;
const controls=listing.querySelector('[data-gas-controls]'),quick=document.querySelector('[data-gas-quick]');
for(const img of listing.querySelectorAll('[data-gas-photo-fallback]')){
 const fallback=()=>{if(!img.dataset.gasPhotoFallback)return;img.src=img.dataset.gasPhotoFallback;delete img.dataset.gasPhotoFallback;img.alt='Зображення типу блоку';const note=img.closest('[data-gas-card]').querySelector('[data-gas-photo-note]');if(note)note.hidden=false;};
 img.addEventListener('error',fallback,{once:true});if(img.complete&&!img.naturalWidth)fallback();
}
const inputs=[...listing.querySelectorAll('[data-gas-filter]')],chips=[...document.querySelectorAll('[data-gas-key]')],cards=[...listing.querySelectorAll('[data-gas-card]')].map(el=>({el,values:JSON.parse(el.dataset.gasValues)}));
const all=quick?.querySelector('[data-gas-all]'),sort=listing.querySelector('[data-gas-sort]');
function update(){const chosen={};for(const input of inputs)if(input.checked)(chosen[input.dataset.gasFilter]??=[]).push(input.value);
let count=0;for(const {el,values} of cards){const show=Object.entries(chosen).every(([key,items])=>items.some(v=>(values[key]||[]).includes(v)));el.hidden=!show;if(show)count++;}
for(const input of inputs){const key=input.dataset.gasFilter;const n=cards.filter(({values})=>(values[key]||[]).includes(input.value)&&Object.entries(chosen).every(([k,items])=>k===key||items.some(v=>(values[k]||[]).includes(v)))).length;const countEl=input.closest('label').querySelector('[data-gas-facet-count]');if(countEl)countEl.textContent=String(n);input.disabled=!input.checked&&n===0;}
for(const chip of chips){const input=inputs.find(i=>i.dataset.gasFilter===chip.dataset.gasKey&&i.value===chip.dataset.gasValue);chip.setAttribute('aria-pressed',String(!!input?.checked));chip.disabled=!!input?.disabled;}
if(all)all.setAttribute('aria-pressed',String(!Object.keys(chosen).length));
listing.querySelector('[data-gas-count]').textContent='Товарів: '+count;listing.querySelector('[data-gas-empty]').hidden=count>0;}
for(const input of inputs)input.addEventListener('change',update);
for(const chip of chips)chip.addEventListener('click',()=>{const input=inputs.find(i=>i.dataset.gasFilter===chip.dataset.gasKey&&i.value===chip.dataset.gasValue);if(input){input.checked=!input.checked;update();}});
const reset=()=>{for(const input of inputs)input.checked=false;update();};
listing.querySelector('[data-gas-reset]').addEventListener('click',reset);all?.addEventListener('click',reset);
if(sort){const grid=listing.querySelector('.sdc-gas-v74-grid');sort.addEventListener('change',()=>{const order=[...cards];if(sort.value==='name')order.sort((a,b)=>a.el.querySelector('.sdc-gas-v74-name').textContent.localeCompare(b.el.querySelector('.sdc-gas-v74-name').textContent,'uk',{numeric:true}));if(sort.value==='thickness'){const mm=c=>{const n=parseFloat(c.values.thickness?.[0]);return Number.isFinite(n)?n:Infinity;};order.sort((a,b)=>mm(a)-mm(b));}for(const card of order)grid.appendChild(card.el);});listing.querySelector('[data-gas-sort-wrap]').hidden=false;}
controls.hidden=false;if(quick&&(chips.length||all))quick.hidden=false;update();
})();
