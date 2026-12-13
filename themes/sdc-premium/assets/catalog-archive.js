(() => {
 'use strict';
 const drawer=document.getElementById('sdc-filter-drawer');if(!drawer)return;
 const summary=drawer.querySelector('summary'),body=drawer.querySelector('.sdc-filter-body'),close=drawer.querySelector('[data-sdc-filter-close]'),mobile=matchMedia('(max-width:760px)');
 drawer.classList.add('is-drawer-ready');
 const local=document.querySelector('[data-local-category-nav]');
 function sync(){drawer.open=!mobile.matches;if(local)local.open=!mobile.matches;}
 function shut(){if(!mobile.matches)return;drawer.open=false;summary.focus({preventScroll:true});}
 sync();mobile.addEventListener('change',sync);
 close?.addEventListener('click',shut);
 drawer.addEventListener('click',e=>{if(mobile.matches&&drawer.open&&e.target===drawer)shut();});
 drawer.addEventListener('toggle',()=>{if(mobile.matches&&drawer.open)close?.focus({preventScroll:true});});
 document.addEventListener('keydown',e=>{if(mobile.matches&&drawer.open&&e.key==='Escape'){e.preventDefault();shut();}});
 document.addEventListener('pointerdown',e=>{if(mobile.matches&&drawer.open&&!body.contains(e.target)&&!summary.contains(e.target))shut();});
})();