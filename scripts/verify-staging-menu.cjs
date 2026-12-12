const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const origin = 'https://www.sdc-dev.mrseo.com.ua';
(async()=>{
 const browser=await chromium.launch({headless:true});
 const page=await browser.newPage({viewport:{width:1440,height:900}});
 try {
  const deadline=Date.now()+360000;
  while(true){
   try{
    const url=origin+'/wp-content/themes/sdc-premium/assets/store-header.js?qa='+Date.now();
    const response=await page.request.get(url,{timeout:15000});
    if(response.ok() && (await response.body()).equals(fs.readFileSync('themes/sdc-premium/assets/store-header.js'))) break;
   }catch(e){}
   if(Date.now()>deadline)throw Error('Updated menu JS not delivered');
   await new Promise(r=>setTimeout(r,10000));
  }
  await page.goto(origin+'/?menuqa='+Date.now(),{waitUntil:'domcontentloaded'});
  const summary=page.locator('#sp-catalog-trigger');
  await summary.click();
  await page.locator('#sp-mega.is-enhanced').waitFor({state:'visible'});
  assert.equal(await page.locator('[data-mega-target]').count()>=8,true);
  assert.equal(await page.locator('[data-mega-target="sdc-test-catalog"]').count(),0);
  await page.locator('[data-mega-target="cegla"]').hover();
  await page.locator('[data-mega-panel="cegla"]').waitFor({state:'visible'});
  assert.equal(await page.locator('[data-mega-panel]:visible').count(),1);
  const category=page.locator('[data-mega-panel="cegla"] .sp-mega-category-link');
  const href=await category.getAttribute('href');
  assert.ok(href && new URL(href,origin).origin===origin);
  await page.locator('[data-mega-panel="cegla"] img').evaluate(img=>img.decode());
  await page.screenshot({path:'sdc-menu-desktop.png'});
  await page.keyboard.press('Escape');
  assert.equal(await page.locator('#sp-catalog').getAttribute('open'),null);
  assert.equal(await summary.evaluate(el=>el===document.activeElement),true);
  await page.locator('[data-sp-open-catalog]').click();
  await page.locator('#sp-mega').waitFor({state:'visible'});
  await page.locator('[data-mega-close]').click();
  assert.equal(await page.locator('#sp-catalog').getAttribute('open'),null);
  const mobile=await browser.newPage({viewport:{width:390,height:844},isMobile:true,hasTouch:true});
  await mobile.goto(origin+'/?menuqa='+Date.now(),{waitUntil:'domcontentloaded'});
  await mobile.locator('#sp-catalog-trigger').tap();
  await mobile.locator('#sp-mega.is-enhanced').waitFor({state:'visible'});
  await mobile.locator('[data-mega-target="armatura"]').tap();
  await mobile.locator('#sp-mega.is-drilled [data-mega-panel="armatura"]').waitFor({state:'visible'});
  await mobile.screenshot({path:'sdc-menu-mobile-detail.png'});
  await mobile.locator('[data-mega-back]').tap();
  await mobile.locator('.sp-mega-side').waitFor({state:'visible'});
  assert.equal(await mobile.locator('.sp-mega-content').isVisible(),false);
  assert.ok(await mobile.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth+1));
  await mobile.screenshot({path:'sdc-menu-mobile.png'});
  await mobile.locator('[data-mega-close]').tap();
  assert.equal(await mobile.locator('#sp-catalog').getAttribute('open'),null);
  await mobile.close();
  await page.goto(href,{waitUntil:'domcontentloaded'});
  await page.locator('#sp-catalog-trigger').waitFor({state:'visible'});
  console.log('PASS: desktop hover, actual taxonomy links, Escape, close, mobile drill-down/back, no overflow, category header');
 }finally{await browser.close();}
})().catch(err=>{console.error(err);process.exit(1);});
