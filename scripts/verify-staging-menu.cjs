const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const {pathToFileURL}=require('node:url');
const path=require('node:path');
const fs=require('node:fs');
const fixture=process.argv.includes('--fixture');
const origin='https://www.sdc-dev.mrseo.com.ua';
const url=fixture?pathToFileURL(path.resolve('sdc-menu-fixture.html')).href:origin+'/';
const manifest=JSON.parse(fs.readFileSync('catalog/current.json','utf8'));
const roots=manifest.categories.filter(c=>!c.parent);
const nested=manifest.categories.filter(c=>c.parent);
const delay=ms=>new Promise(r=>setTimeout(r,ms));
(async()=>{
 const browser=await chromium.launch({headless:true});
 try{
 const page=await browser.newPage({viewport:{width:1440,height:900}});
 const errors=[];page.on('pageerror',e=>errors.push(e.message));
 if(fixture){await page.goto(url,{waitUntil:'load'});}
 else{
  const deadline=Date.now()+360000;
  while(true){
   const response=await page.goto(url,{waitUntil:'domcontentloaded',timeout:20000});
   if(response?.status()===429)throw Error('Staging host returned HTTP 429; live verification blocked, not a UI test failure.');
   if(response?.ok()&&await page.locator('#sp-mega[data-menu-version="25"].is-enhanced').count())break;
   if(Date.now()>=deadline)throw Error('V25 not yet observed on live staging');
   await delay(60000);
  }
  assert.equal(await page.locator('[data-home-grid] [data-home-category]').count(),16,'homepage photo grid preserved');
 }
 const content=page.locator(fixture?'[data-fixture-content]':'.sp-hero').first();
 const originalTop=await content.evaluate(e=>e.getBoundingClientRect().top+scrollY);
 await page.locator('#sp-catalog-trigger').click();
 const menu=page.locator('#sp-mega[data-menu-version="25"].is-enhanced');
 await menu.waitFor({state:'visible'});
 await page.waitForTimeout(300);
 const geometry=await menu.evaluate(e=>{const r=e.getBoundingClientRect(),c=document.querySelector('[data-fixture-content], .sp-hero').getBoundingClientRect(),wrapper=document.getElementById('sp-catalog');return {x:r.x,right:r.right,width:r.width,bottom:r.bottom,contentTop:c.top+scrollY,contentViewportTop:c.top,position:getComputedStyle(wrapper).position,viewport:document.documentElement.clientWidth,backdrop:getComputedStyle(wrapper.closest('.sp-site-header'),'::after').backgroundColor};});
 assert.equal(geometry.position,'absolute','catalog overlays page');
 assert.ok(Math.abs(geometry.x-(geometry.viewport-geometry.right))<=2&&geometry.width<=1321&&geometry.width>=1100,'centered overlay within viewport');
 assert.ok(Math.abs(geometry.contentTop-originalTop)<=2,'opening menu does not shift content');
 assert.ok(geometry.bottom>geometry.contentViewportTop+100,'catalog covers underlying content');
 assert.equal(geometry.backdrop,'rgba(18, 17, 16, 0.64)','background is dimmed');
 console.log('PASS: overlay catalog, no layout shift, backdrop',geometry);


 assert.equal(await menu.locator('[data-mm-row]').count(),roots.length);
 const symbols=menu.locator('[data-mm-row]>a>.sdc-mm-symbol');
 assert.equal(await symbols.count(),roots.length,'one pictogram per category');
 assert.equal(new Set(await symbols.locator('path').evaluateAll(els=>els.map(e=>e.getAttribute('d')))).size,roots.length,'distinct category pictograms');
 assert.equal(await symbols.first().getAttribute('aria-hidden'),'true');
 assert.equal(await symbols.first().evaluate(e=>getComputedStyle(e).width),'21px');
 assert.equal(await menu.locator('.sdc-mm-row.is-active').evaluate(e=>getComputedStyle(e).backgroundColor),'rgb(255, 241, 231)');
 assert.equal(await menu.locator('[data-mm-art]').count(),35,'35 group illustrations');
 assert.equal(await menu.locator('.sdc-mm-rail [data-mm-art]').count(),0,'approved left rail unchanged');
 assert.equal(await menu.locator('[data-mm-photo-panel]').count(),16);
 const typography=await menu.evaluate(e=>{
  const style=s=>getComputedStyle(e.querySelector(s));
  return {root:parseFloat(style('.sdc-mm-row>a').fontSize),child:parseFloat(style('.sdc-mm-child').fontSize),nested:parseFloat(style('.sdc-mm-sub-list a').fontSize),rail:style('.sdc-mm-rail').backgroundColor,stage:style('.sdc-mm-stage').backgroundColor};
 });
 assert.ok(typography.root>=16&&typography.child>=18&&typography.nested>=17,'readable menu typography');
 assert.equal(typography.rail,'rgb(246, 246, 246)');
 assert.equal(typography.stage,'rgb(255, 255, 255)');
 console.log('PASS: larger typography and contrasting panels',typography);

 assert.equal(await menu.locator('[data-mm-panel]:visible').count(),1);
 if(fixture){assert.equal(await menu.locator('[data-mm-panel="cegla"] [data-mm-legacy-brand]').count(),4,'four explicitly labeled old SDC brand links');assert.equal(await menu.locator('[data-mm-panel="cegla"] [data-mm-brand-official]').count(),4,'four reviewed original logos in empty fixture');}
 for(const im of await menu.locator('[data-mm-panel="cegla"] [data-mm-brand-official]').all()){await im.evaluate(e=>e.decode());assert.ok(await im.evaluate(e=>e.naturalWidth>0));}
 for(const href of await menu.locator('[data-mm-brand]:not([data-mm-legacy-brand])').evaluateAll(a=>a.map(x=>x.href)))assert.ok(new URL(href).searchParams.has('filter_brand'),'brand link uses native attribute filter');
 const slugs=await menu.locator('[data-mm-child]').evaluateAll(els=>els.map(e=>e.dataset.mmChild));
 assert.deepEqual([...new Set(slugs)].sort(),nested.map(c=>c.slug).sort(),'all nested category links');
 const first=menu.locator('[data-mm-panel="cegla"]');
 await first.waitFor({state:'visible'});
 assert.equal(await first.locator('.sdc-mm-link-section').count(),3);
 for(const im of await first.locator('[data-mm-art]').all()){await im.scrollIntoViewIfNeeded();await im.evaluate(e=>e.decode());assert.ok(await im.evaluate(e=>e.naturalWidth>0));}
 assert.equal(await first.locator('.sdc-mm-link-section h3').first().textContent(),'Для кладки');
 assert.equal(await first.locator('.sdc-mm-link-section h3').first().evaluate(e=>getComputedStyle(e).fontSize),'21px');
 assert.ok(await menu.locator('.sdc-mm-assistance').isVisible());
 assert.equal(await first.locator('.sdc-mm-link-section').first().evaluate(e=>getComputedStyle(e).backgroundColor),'rgb(248, 247, 245)');
 assert.equal(await menu.locator('.sdc-mm-assistance').evaluate(e=>getComputedStyle(e).backgroundColor),'rgb(248, 245, 241)');
 if(await first.locator('[data-mm-brand]').count())assert.ok(await first.locator('[data-mm-brand]').first().evaluate(e=>e.getBoundingClientRect().height>=85));
 const next=menu.locator('[data-mm-panel="budivelni-bloky"]');
 // A transient mouse crossing must not switch the active panel.
 await menu.locator('[data-mm-row="budivelni-bloky"]').evaluate(row=>{
   row.dispatchEvent(new PointerEvent('pointerenter',{pointerType:'mouse'}));
   row.dispatchEvent(new PointerEvent('pointerleave',{pointerType:'mouse'}));
 });
 await page.waitForTimeout(100);assert.ok(await first.isVisible(),'transient hover cancelled');
 // Measure event to visibility in browser, independent of Playwright polling.
 await page.evaluate(()=>{
   const row=document.querySelector('[data-mm-row="budivelni-bloky"]'),panel=document.querySelector('[data-mm-panel="budivelni-bloky"]');
   window.sdcHoverTiming=new Promise(resolve=>{
     let start;
     const observer=new MutationObserver(()=>{if(start!==undefined&&!panel.hidden){observer.disconnect();resolve(performance.now()-start);}});
     observer.observe(panel,{attributes:true,attributeFilter:['hidden']});
     row.addEventListener('pointerenter',()=>{start=performance.now();},{once:true,capture:true});
   });
 });
 await menu.locator('[data-mega-side="budivelni-bloky"]').hover();
 await next.waitFor({state:'visible',timeout:1000});
 const elapsed=await page.evaluate(()=>window.sdcHoverTiming);
 assert.ok(elapsed>=45&&elapsed<200,'fast hover response: '+elapsed+'ms');
 assert.equal(await next.evaluate(el=>getComputedStyle(el).animationName),'none','no desktop panel entrance animation');
 console.log('PASS: hover switch in '+elapsed.toFixed(1)+'ms');
 const groupStyle=await next.locator('.sdc-mm-group').first().evaluate(el=>{const s=getComputedStyle(el);return {background:s.backgroundColor,top:s.borderTopWidth,bottom:s.borderBottomWidth};});
 assert.equal(groupStyle.background,'rgba(0, 0, 0, 0)');
 assert.equal(groupStyle.top,'0px');
 assert.ok(['0px','1px'].includes(groupStyle.bottom));
 const rail=await menu.locator('.sdc-mm-rail').boundingBox(),panel=await next.boundingBox();
 assert.ok(panel.x>=rail.x+rail.width-1,'panel to right of rail');
 assert.ok(panel.x+panel.width<=1441,'panel fits viewport');
 await next.locator('[data-mm-child="gazobeton"]').hover();
 await page.waitForTimeout(380);assert.ok(await next.isVisible(),'panel stays open while pointer moves across');
 assert.equal(await next.locator('[data-mm-child]').count(),manifest.categories.filter(c=>c.parent==='budivelni-bloky'||c.parent==='gazobeton'||c.parent==='keramichni-bloky').length);
 assert.equal(await next.locator('.sdc-mm-children').evaluate(e=>getComputedStyle(e).display),'grid');
 const gas=await next.locator('[data-mm-child="gazobeton"]').getAttribute('href');
 const block=await menu.locator('[data-mega-target="budivelni-bloky"]').getAttribute('href');
 assert.equal(new URL(gas,origin).origin,origin);
 assert.equal(new URL(block,origin).origin,origin);
 await menu.locator('[data-mega-side="profnastyl-ta-shtakhetnyk"]').hover();
 const profile=menu.locator('[data-mm-panel="profnastyl-ta-shtakhetnyk"]');await profile.waitFor({state:'visible'});
 assert.ok(await profile.locator('.sdc-mm-group').count()>=2);
 assert.equal(await menu.locator('.sdc-mm-top, .sdc-mm-panel-kicker, .sdc-mm-topic').count(),0,'decorative menu sections removed');
 assert.equal(await profile.locator('.sdc-mm-panel-heading h2').evaluate(e=>getComputedStyle(e).fontSize),'36px');
 assert.equal(await profile.locator('[data-mm-child="profnastyl-t57"]').count(),1);
 await page.screenshot({path:fixture?'sdc-menu-fixture-desktop.png':'sdc-menu-live-desktop.png'});
 for(const root of roots){
  await menu.locator('[data-mega-side="'+root.slug+'"]').focus();
  const panel=menu.locator('[data-mm-panel="'+root.slug+'"]');
  await panel.waitFor({state:'visible'});
  assert.ok(await panel.locator('.sdc-mm-link-section').count()>0);
  assert.equal(await panel.locator('[data-mm-art]').count(),await panel.locator('.sdc-mm-link-section').count(),'each group has an illustration '+root.slug);
  for(const im of await panel.locator('[data-mm-brand-concept], [data-mm-brand-official]').all()){await im.evaluate(e=>e.decode());assert.ok(await im.evaluate(e=>e.naturalWidth>0));}
  for(const badge of await panel.locator('[data-mm-nameplate]').all())assert.ok((await badge.textContent()).trim());
  for(const image of await panel.locator('[data-mm-art]').all()){
   await image.scrollIntoViewIfNeeded();await image.evaluate(e=>e.decode());assert.ok(await image.evaluate(e=>e.naturalWidth>0),'category art '+root.slug);
  }
  assert.ok(await panel.evaluate(e=>e.scrollWidth<=e.clientWidth+2),'panel overflow '+root.slug);
  if(fixture)await page.screenshot({path:'sdc-menu-all-'+root.slug+'.png'});
 }
 console.log('PASS: all 16 category panels and their actual images.');
 await menu.locator('[data-mega-search]').fill('Арматура');
 assert.equal(await menu.locator('[data-mm-row]:visible').count(),1);
 await menu.locator('[data-mega-search]').fill('zzznothing');
 await menu.locator('[data-mega-empty]').waitFor({state:'visible'});
 assert.equal(await menu.locator('[data-mm-panel]:visible').count(),0);
 await menu.locator('[data-mega-search]').fill('');
 await page.keyboard.press('Escape');assert.equal(await page.locator('#sp-catalog').getAttribute('data-open'),null);
 assert.ok(await page.locator('#sp-catalog-trigger').evaluate(e=>e===document.activeElement));
 await page.waitForTimeout(300);assert.ok(Math.abs(await content.evaluate(e=>e.getBoundingClientRect().top+scrollY)-originalTop)<=2,'content geometry unchanged after closing');
 await page.locator(fixture?'[data-sp-open-catalog]':'#sp-catalog-trigger').click();await menu.waitFor({state:'visible'});
 await menu.locator('[data-mega-side="pokrivlia"]').focus();
 await menu.locator('[data-mm-panel="pokrivlia"]').waitFor({state:'visible'});
 await page.keyboard.press('ArrowRight');
 assert.ok(await menu.locator('[data-mm-panel="pokrivlia"]').evaluate(e=>e.contains(document.activeElement)));
 await page.keyboard.press('ArrowLeft');assert.ok(await menu.locator('[data-mega-side="pokrivlia"]').evaluate(e=>e===document.activeElement));
 await page.keyboard.press('ArrowDown');assert.ok(await menu.locator('[data-mega-side="klinkerna-plytka"]').evaluate(e=>e===document.activeElement));
 await menu.locator('[data-mega-close]').click();
 assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
 assert.deepEqual(errors,[]);
 const mobile=await browser.newPage({viewport:{width:390,height:844},isMobile:true,hasTouch:true});
 await mobile.goto(url,{waitUntil:'domcontentloaded'});
 const m=mobile.locator('#sp-mega[data-menu-version="25"].is-enhanced');
 await mobile.locator('#sp-catalog-trigger').tap();await m.waitFor({state:'visible'});await mobile.waitForTimeout(300);
 assert.ok(await m.evaluate(e=>Math.abs(e.getBoundingClientRect().width-document.documentElement.clientWidth)<=1),'mobile full width');
 await m.locator('.sdc-mm-rail').waitFor({state:'visible'});
 assert.equal(await m.locator('.sdc-mm-stage').isVisible(),false);
 await m.locator('[data-mm-open="budivelni-bloky"]').tap();
 await m.locator('[data-mm-panel="budivelni-bloky"]').waitFor({state:'visible'});
 assert.equal(await m.locator('.sdc-mm-rail').isVisible(),false);
 await mobile.screenshot({path:fixture?'sdc-menu-fixture-mobile.png':'sdc-menu-live-mobile.png'});
 await m.locator('[data-mm-back]').tap();await m.locator('.sdc-mm-rail').waitFor({state:'visible'});
 assert.equal(await m.locator('.sdc-mm-stage').isVisible(),false);
 assert.ok(await mobile.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
 await m.locator('[data-mega-close]').tap();assert.equal(await mobile.locator('#sp-catalog').getAttribute('data-open'),null);
 await mobile.close();

 console.log('PASS: '+(fixture?'offline fixture':'live UI')+' — 16 roots, all nested links, 70ms hover intent, right panel, keyboard, search and mobile drill-down.');
 if(!fixture){
  await page.locator('[data-home-category="budivelni-bloky"]').click();
  await page.locator('[data-sdc-category="budivelni-bloky"]').waitFor({state:'visible'});
  assert.equal(await page.locator('[data-category-child]').count(),manifest.categories.filter(c=>c.parent==='budivelni-bloky').length);
  assert.equal(await page.locator('[data-store-layout="classic-v3"]').count(),1);
  await page.locator('[data-category-child="gazobeton"]').click();
  await page.locator('[data-sdc-category="gazobeton"]').waitFor({state:'visible'});
  assert.equal(await page.locator('[data-local-category="gazobeton"][aria-current="page"]').count(),1);
  await page.locator('#sp-catalog-trigger').click();
  await page.locator('[data-mm-panel="budivelni-bloky"]:visible').waitFor();
  await page.locator('[data-mega-target="cegla"]').click();
  await page.locator('[data-sdc-category="cegla"]').waitFor({state:'visible'});
  console.log('PASS: live category links and child tiles navigate to real WooCommerce pages.');
 }
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
