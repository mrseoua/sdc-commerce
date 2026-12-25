(()=>{const listing=document.querySelector('[data-gas-listing]');if(!listing)return;
const controls=listing.querySelector('[data-gas-controls]'),quick=document.querySelector('[data-gas-quick]');
const inputs=[...listing.querySelectorAll('[data-gas-filter]')],chips=[...document.querySelectorAll('[data-gas-key]')],cards=[...listing.querySelectorAll('[data-gas-card]')].map(el=>({el,values:JSON.parse(el.dataset.gasValues)}));
function update(){const chosen={};for(const input of inputs)if(input.checked)(chosen[input.dataset.gasFilter]??=[]).push(input.value);
let count=0;for(const {el,values} of cards){const show=Object.entries(chosen).every(([key,items])=>items.some(v=>(values[key]||[]).includes(v)));el.hidden=!show;if(show)count++;}
for(const chip of chips)chip.setAttribute('aria-pressed',String((chosen[chip.dataset.gasKey]||[]).includes(chip.dataset.gasValue)));
listing.querySelector('[data-gas-count]').textContent='Товарів: '+count;listing.querySelector('[data-gas-empty]').hidden=count>0;}
for(const input of inputs)input.addEventListener('change',update);
for(const chip of chips)chip.addEventListener('click',()=>{const input=inputs.find(i=>i.dataset.gasFilter===chip.dataset.gasKey&&i.value===chip.dataset.gasValue);if(input){input.checked=!input.checked;update();}});
listing.querySelector('[data-gas-reset]').addEventListener('click',()=>{for(const input of inputs)input.checked=false;update();});
controls.hidden=false;if(quick&&chips.length)quick.hidden=false;update();
})();
