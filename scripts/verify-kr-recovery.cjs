const {chromium}=require('playwright');
const fs=require('node:fs'),crypto=require('node:crypto');
const origin='https://www.sdc-dev.mrseo.com.ua';
const assets=['assets/store-header.js','assets/store-header.css','assets/region-seo.css','assets/gas-listing-v74.js','assets/gas-calculator-v80.js','assets/menu/kr-packshots/sources.json','assets/menu/kr-packshots/stinovyi-hazobeton.webp'];
const hash=b=>crypto.createHash('sha256').update(b).digest('hex');
(async()=>{
 const browser=await chromium.launch({headless:true});
 const page=await browser.newPage({viewport:{width:1440,height:1000}});
 const errors=[],bad=[],failures=[];
 page.on('pageerror',e=>errors.push(e.message));
 page.on('console',m=>{if(m.type()==='error')errors.push(m.text().slice(0,300));});
 page.on('requestfailed',r=>{if(r.url().startsWith(origin))bad.push([r.url(),r.failure()?.errorText]);});
 page.on('response',r=>{if(r.url().startsWith(origin)&&r.status()>=400)bad.push([r.url(),r.status()]);});
 try{
  for(const asset of assets){
   try{const r=await page.request.get(origin+'/wp-content/themes/sdc-premium/'+asset+'?sdc_audit=v81',{timeout:15000});
    const exact=r.ok()&&hash(await r.body())===hash(fs.readFileSync('themes/sdc-premium/'+asset));
    console.log('ASSET',asset,r.status(),exact?'MATCH':'DIFF');
    if(!exact)failures.push('asset '+asset);
   }catch(e){failures.push('asset '+asset);console.log('ASSET ERROR',asset,e.message);}
  }
  for(const [name,path] of [['home','/kryvyi-rih/'],['gas','/kryvyi-rih/gazobeton/'],['wall','/kryvyi-rih/gazobeton/stinovyi-hazobeton/']]){
   try{
    const r=await page.goto(origin+path+'?sdc_qa=v81',{waitUntil:'domcontentloaded',timeout:25000});
    await page.waitForTimeout(1200);
    const state=await page.evaluate(()=>{
     const menu=document.querySelector('#sp-mega'),gas=document.querySelector('[data-gas-root-release]'),quick=document.querySelector('[data-gas-quick]'),calc=document.querySelector('[data-gas-calculator]');
     return {url:location.href,title:document.title,bodyClass:document.body.className,menu:menu?.dataset.krMenuVersion||null,content:menu?.dataset.menuContentVersion||null,rows:menu?.querySelectorAll('[data-mm-row]').length||0,enhanced:menu?.classList.contains('is-enhanced')||false,gas:gas?.dataset.gasRootRelease||null,cards:document.querySelectorAll('[data-gas-card]').length,quickHidden:quick?quick.hidden:null,quickDisplay:quick?getComputedStyle(quick).display:null,calc:calc?.dataset.gasCalculator||null,scripts:[...document.scripts].map(s=>s.src).filter(s=>/sdc-premium/.test(s)),comingSoon:!!document.querySelector('.wp-block-woocommerce-coming-soon')||/незабаром стане доступним|coming soon/i.test(document.body.innerText.slice(0,600))};
    });
    console.log('PAGE',name,r?.status(),JSON.stringify(state));
    if(state.menu!=='72'||state.content!=='73'||!state.enhanced)failures.push(name+' menu');
    if(name!=='home'&&(!state.cards||state.quickHidden||state.quickDisplay==='none'))failures.push(name+' listing');
    if(name==='gas'&&(state.gas!=='81'||state.calc!=='81'))failures.push('gas release');
    await page.screenshot({path:'kr-recovery-'+name+'.png',fullPage:name==='gas'});
    if(name==='home'&&state.menu==='72'){
     await page.locator('#sp-catalog-trigger').click({timeout:5000});
     await page.locator('[data-mm-panel="gazobeton"]').waitFor({state:'visible',timeout:5000});
     const menu=await page.locator('#sp-mega').evaluate(async nav=>{
      const tiles=[...nav.querySelectorAll('[data-mm-panel] .sdc-mm-tile')],missing=[],broken=[],old=[];
      const seen=new Map(),duplicates=[];
      for(const tile of tiles){const panel=tile.closest('[data-mm-panel]').dataset.mmPanel;
       const img=tile.querySelector('.sdc-mm-tile-media img');
       if(!img){missing.push(tile.textContent.trim());continue;}
       const src=img.getAttribute('src')||'';
       if(!src.includes('/kr-packshots/'))old.push([panel,src]);
       if(!seen.has(panel))seen.set(panel,new Set());
       if(seen.get(panel).has(src))duplicates.push([panel,src]);seen.get(panel).add(src);
       try{await img.decode();if(!img.naturalWidth)throw Error('empty');}catch(e){broken.push([panel,src]);}
      }
      return {tiles:tiles.length,missing,broken,old,duplicates,forbidden:nav.querySelectorAll('.sdc-mm-brands,.sdc-mm-gas-brand,.sdc-kr-photo-credits,.sdc-kr-photo-note,[data-mm-brand]').length};
     });
     console.log('MENU',JSON.stringify(menu));
     if(menu.missing.length||menu.broken.length||menu.duplicates.length||menu.forbidden)failures.push('menu coverage');
     await page.screenshot({path:'kr-recovery-menu.png'});
    }
   }catch(e){console.log('PAGE ERROR',name,e.message);failures.push(name+' '+e.message.split('\n')[0]);}
  }
  console.log('BROWSER_ERRORS',JSON.stringify(errors));console.log('FAILED_REQUESTS',JSON.stringify(bad));console.log('FAILURES',JSON.stringify(failures));
  if(failures.length)process.exitCode=1;
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
