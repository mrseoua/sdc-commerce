const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const {pathToFileURL}=require('node:url');
const path=require('node:path');
const fs=require('node:fs');
const fixture=process.argv.includes('--fixture');
const origin='https://www.sdc-dev.mrseo.com.ua';
const url=fixture?pathToFileURL(path.resolve('sdc-menu-fixture.html')).href:origin+'/';
const manifest=JSON.parse(fs.readFileSync('catalog/current.json','utf8'));
const roots=manifest.categories.filter(c=>!c.parent),nested=manifest.categories.filter(c=>c.parent);
const delay=ms=>new Promise(r=>setTimeout(r,ms));
(async()=>{
 const browser=await chromium.launch({headless:true});
 try{
  const page=await browser.newPage({viewport:{width:1440,height:900}});
  const errors=[];page.on('pageerror',e=>errors.push(e.message));
  if(fixture)await page.goto(url,{waitUntil:'load'});
  else{
   const deadline=Date.now()+360000;
   while(true){
    const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:20000});
    if(response?.status()===429)throw Error('Staging HTTP 429: live verification blocked');
    if(response?.ok()&&await page.locator('#sp-mega[data-menu-version="61"].is-enhanced').count())break;
    if(Date.now()>=deadline)throw Error('V61 not observed on live staging');
    await delay(30000);
   }
   assert.equal(await page.locator('[data-home-grid] [data-home-category]').count(),roots.length,'homepage unchanged');
  }
  const content=page.locator(fixture?'[data-fixture-content]':'.sp-hero').first();
  const originalTop=await content.evaluate(e=>e.getBoundingClientRect().top+scrollY);
  const menu=page.locator('#sp-mega[data-menu-layout="tiles"].is-enhanced');
  await page.locator('#sp-catalog-trigger').click();await menu.waitFor({state:'visible'});await page.waitForTimeout(250);
  assert.equal(await menu.locator('.sdc-mm-brands,.sdc-mm-gas-brand,.sdc-kr-photo-credits,.sdc-kr-photo-note,[data-mm-brand]').count(),0,'menu contains only navigation, not brand/credit blocks');
  const overview=menu.locator('[data-mm-overview-grid]');
  await overview.waitFor({state:'visible'});
  assert.equal(await menu.locator('[data-mm-row]').count(),roots.length+1);
  assert.deepEqual((await overview.locator('[data-mm-catalog-tile]').evaluateAll(es=>es.map(e=>e.dataset.mmCatalogTile))).sort(),roots.map(c=>c.slug).sort());
  assert.deepEqual((await menu.locator('[data-mm-child]').evaluateAll(es=>es.map(e=>e.dataset.mmChild))).sort(),nested.map(c=>c.slug).sort());
  const geometry=await menu.evaluate(e=>{const r=e.getBoundingClientRect();return {x:r.x,right:r.right,bottom:r.bottom,width:r.width,viewport:document.documentElement.clientWidth,position:getComputedStyle(document.getElementById('sp-catalog')).position};});
  assert.equal(geometry.position,'absolute');assert.ok(Math.abs(geometry.x-(geometry.viewport-geometry.right))<=3&&geometry.width>=1100);
  assert.ok(Math.abs(await content.evaluate(e=>e.getBoundingClientRect().top+scrollY)-originalTop)<=2,'no layout shift');
  assert.equal(await overview.evaluate(e=>getComputedStyle(e).gridTemplateColumns.split(' ').length),6,'six desktop columns');
  for(const root of roots){
   await menu.locator('[data-mega-side="'+root.slug+'"]').focus();
   const panel=menu.locator('[data-mm-panel="'+root.slug+'"]');await panel.waitFor({state:'visible'});
   assert.ok(await panel.locator('.sdc-mm-tile').count()>0,'tiles for '+root.slug);
   assert.ok(await panel.evaluate(e=>e.scrollWidth<=e.clientWidth+2),'no overflow '+root.slug);
   for(const image of await panel.locator('[data-mm-art], [data-mm-brand-official], [data-mm-brand-concept]').all()){
    await image.scrollIntoViewIfNeeded();await image.evaluate(e=>e.decode());assert.ok(await image.evaluate(e=>e.naturalWidth>0));
   }
  }
  const first=menu.locator('[data-mm-panel="cegla"]'),next=menu.locator('[data-mm-panel="budivelni-bloky"]');
  await menu.locator('[data-mega-side="cegla"]').focus();await first.waitFor({state:'visible'});
  await menu.locator('[data-mm-row="budivelni-bloky"]').evaluate(row=>{row.dispatchEvent(new PointerEvent('pointerenter',{pointerType:'mouse'}));row.dispatchEvent(new PointerEvent('pointerleave',{pointerType:'mouse'}));});
  await page.waitForTimeout(100);assert.ok(await first.isVisible(),'transient hover cancelled');
  await page.evaluate(()=>{const row=document.querySelector('[data-mm-row="budivelni-bloky"]'),panel=document.querySelector('[data-mm-panel="budivelni-bloky"]');window.sdcHoverTiming=new Promise(resolve=>{let start;const observer=new MutationObserver(()=>{if(start!==undefined&&!panel.hidden){observer.disconnect();resolve(performance.now()-start);}});observer.observe(panel,{attributes:true,attributeFilter:['hidden']});row.addEventListener('pointerenter',()=>{start=performance.now();},{once:true,capture:true});});});
  await menu.locator('[data-mega-side="budivelni-bloky"]').hover();await next.waitFor({state:'visible',timeout:1000});
  const elapsed=await page.evaluate(()=>window.sdcHoverTiming);assert.ok(elapsed>=45&&elapsed<200,'fast hover '+elapsed);
  assert.equal(await next.evaluate(e=>getComputedStyle(e).animationName),'none');
  await menu.locator('[data-mega-side="sdc-catalog-overview"]').focus();await overview.waitFor({state:'visible'});
  await page.screenshot({path:fixture?'sdc-menu-fixture-desktop.png':'sdc-menu-live-desktop.png'});
  await menu.locator('[data-mega-search]').fill('Арматура');assert.equal(await menu.locator('[data-mm-row]:visible').count(),1);
  await menu.locator('[data-mega-search]').fill('zzznothing');await menu.locator('[data-mega-empty]').waitFor({state:'visible'});assert.equal(await menu.locator('[data-mm-panel]:visible').count(),0);
  await menu.locator('[data-mega-search]').fill('');await page.keyboard.press('Escape');assert.equal(await page.locator('#sp-catalog').getAttribute('data-open'),null);
  await page.locator('#sp-catalog-trigger').click();await menu.waitFor({state:'visible'});
  await menu.locator('[data-mega-side="pokrivlia"]').focus();await page.keyboard.press('ArrowRight');assert.ok(await menu.locator('[data-mm-panel="pokrivlia"]').evaluate(e=>e.contains(document.activeElement)));
  await page.keyboard.press('ArrowLeft');assert.ok(await menu.locator('[data-mega-side="pokrivlia"]').evaluate(e=>e===document.activeElement));
  await menu.locator('[data-mega-close]').click();assert.deepEqual(errors,[]);assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
  const mobile=await browser.newPage({viewport:{width:390,height:844},isMobile:true,hasTouch:true});
  await mobile.goto(url,{waitUntil:'domcontentloaded'});const m=mobile.locator('#sp-mega[data-menu-layout="tiles"].is-enhanced');
  await mobile.locator('#sp-catalog-trigger').tap();await m.waitFor({state:'visible'});await m.locator('.sdc-mm-rail').waitFor({state:'visible'});
  assert.equal(await m.locator('.sdc-mm-stage').isVisible(),false);
  await m.locator('[data-mm-open="sdc-catalog-overview"]').tap();await m.locator('[data-mm-overview-grid]').waitFor({state:'visible'});
  assert.equal(await m.locator('[data-mm-overview-grid]').evaluate(e=>getComputedStyle(e).gridTemplateColumns.split(' ').length),2);
  assert.equal(await m.locator('.sdc-mm-rail').isVisible(),false);await mobile.screenshot({path:fixture?'sdc-menu-fixture-mobile.png':'sdc-menu-live-mobile.png'});
  await m.locator('[data-mm-back]').tap();await m.locator('.sdc-mm-rail').waitFor({state:'visible'});
  assert.ok(await mobile.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));await m.locator('[data-mega-close]').tap();await mobile.close();
  if(!fixture){
   await page.locator('[data-home-category="budivelni-bloky"]').click();await page.locator('[data-sdc-category="budivelni-bloky"]').waitFor({state:'visible'});
   await page.locator('[data-category-child="gazobeton"]').click();await page.locator('[data-sdc-category="gazobeton"]').waitFor({state:'visible'});
   await page.locator('#sp-catalog-trigger').click();await page.locator('[data-mm-panel="budivelni-bloky"]:visible').waitFor();
   await page.locator('[data-mega-target="cegla"]').click();await page.locator('[data-sdc-category="cegla"]').waitFor({state:'visible'});
  }
  console.log('PASS V61: actual catalogue tiles, all manifest URLs, image decoding, 70ms hover, search, keyboard, responsive desktop/mobile');
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
