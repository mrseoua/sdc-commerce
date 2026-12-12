const { chromium } = require('playwright');
const assert=require('node:assert/strict'),fs=require('node:fs');
const origin='https://www.sdc-dev.mrseo.com.ua';
(async()=>{const browser=await chromium.launch({headless:true});const page=await browser.newPage({viewport:{width:1440,height:900}});try{
 const deadline=Date.now()+360000;
 while(true){try{const r=await page.request.get(origin+'/wp-content/themes/sdc-premium/assets/store-header.js?qa='+Date.now(),{timeout:15000});if(r.ok()&&(await r.body()).equals(fs.readFileSync('themes/sdc-premium/assets/store-header.js')))break;}catch(e){}if(Date.now()>deadline)throw Error('Updated menu JS not delivered');await new Promise(r=>setTimeout(r,10000));}
 await page.goto(origin+'/?menuqa='+Date.now(),{waitUntil:'domcontentloaded'});await page.locator('#sp-catalog-trigger').click();
 await page.locator('#sp-mega[data-menu-version="2"].is-enhanced').waitFor({state:'visible'});
 assert.ok(await page.locator('[data-mega-card]:visible').count()>=8);
 assert.equal(await page.locator('[data-mega-target="sdc-test-catalog"]').count(),0);
 await page.locator('[data-mega-target="cegla"] img').evaluate(img=>img.decode());
 await page.screenshot({path:'sdc-menu-desktop.png'});
 const search=page.locator('[data-mega-search]');await search.fill('Цегла');assert.equal(await page.locator('[data-mega-card]:visible').count(),1);
 await search.fill('zzznothing');await page.locator('[data-mega-empty]').waitFor({state:'visible'});await search.fill('');
 await page.keyboard.press('Escape');assert.equal(await page.locator('#sp-catalog').getAttribute('open'),null);
 assert.equal(await page.locator('#sp-catalog-trigger').evaluate(el=>el===document.activeElement),true);
 await page.locator('[data-sp-open-catalog]').click();await page.locator('#sp-mega').waitFor({state:'visible'});
 const href=await page.locator('[data-mega-target="cegla"]').getAttribute('href');assert.equal(new URL(href,origin).origin,origin);
 await page.locator('[data-mega-close]').click();assert.equal(await page.locator('#sp-catalog').getAttribute('open'),null);
 const mobile=await browser.newPage({viewport:{width:390,height:844},isMobile:true,hasTouch:true});await mobile.goto(origin+'/?menuqa='+Date.now(),{waitUntil:'domcontentloaded'});await mobile.locator('#sp-catalog-trigger').tap();await mobile.locator('#sp-mega.is-enhanced').waitFor({state:'visible'});
 assert.ok(await mobile.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth+1));await mobile.screenshot({path:'sdc-menu-mobile.png'});
 await mobile.locator('[data-mega-search]').fill('Арматура');assert.equal(await mobile.locator('[data-mega-card]:visible').count(),1);
 await mobile.locator('[data-mega-close]').tap();assert.equal(await mobile.locator('#sp-catalog').getAttribute('open'),null);await mobile.close();
 await page.goto(href,{waitUntil:'domcontentloaded'});await page.locator('#sp-catalog-trigger').waitFor({state:'visible'});
 console.log('PASS: SDC gallery menu, live taxonomy, image decode, search, Escape, close, mobile layout and category header');
 }finally{await browser.close();}})().catch(e=>{console.error(e);process.exit(1);});
