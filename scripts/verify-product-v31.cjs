const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
(async()=>{
const ids=JSON.parse(fs.readFileSync(process.env.SDC_FIXTURE_OUTPUT,'utf8'));
const browser=await chromium.launch({headless:true});
try{
const page=await browser.newPage({viewport:{width:1440,height:1000}});
const open=async id=>{const r=await page.goto('http://127.0.0.1:8080/?post_type=product&p='+id,{waitUntil:'domcontentloaded'});assert.ok(r.ok(),'product HTML');await page.locator('[data-pdp-heading]').waitFor();};
await open(ids.pilot);
assert.equal(await page.locator('main h1').count(),1);
assert.match(await page.locator('main h1').innerText(),/М100/);
assert.equal(await page.locator('.sdc-pdp-specs dd').count(),6);
assert.match(await page.title(),/Кіровоград №1/);
assert.match(await page.locator('head meta[name="description"]').getAttribute('content'),/250×120×65/);
assert.equal(await page.locator('.single_add_to_cart_button').count(),0);
assert.equal(await page.locator('[data-pdp-phone]').count(),1);
assert.match(await page.locator('.sdc-pdp-code').innerText(),/рядовой М100/);
assert.equal(await page.locator('head meta[name="description"]').count(),1);
assert.equal(await page.locator('head link[rel="canonical"]').count(),1);
const schemas=await page.locator('script[type="application/ld+json"]').allTextContents();
const walk=x=>Array.isArray(x)?x.flatMap(walk):x&&typeof x==='object'?[x,...Object.values(x).flatMap(walk)]:[];
const product=schemas.flatMap(s=>{try{return walk(JSON.parse(s))}catch{return []}}).find(x=>x['@type']==='Product');
if(product){assert.ok(!product.offers,'no fictional offer');assert.equal(product.sku,'рядовой М100');}
await page.screenshot({path:'sdc-v31-desktop.png',fullPage:true});
await page.locator('[data-pdp-calc] summary').click();
await page.locator('[data-pdp-area]').fill('10');await page.locator('[data-pdp-rate]').fill('52');
assert.match(await page.locator('[data-pdp-result]').innerText(),/546/);
assert.equal(await page.locator('[data-pdp-apply]').count(),0);
await page.screenshot({path:'sdc-v31-calculator.png',fullPage:true});
await page.setViewportSize({width:390,height:844});
assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'mobile overflow');
await page.screenshot({path:'sdc-v31-mobile.png',fullPage:true});
await page.setViewportSize({width:1440,height:1000});
await open(ids.paid);
assert.equal(await page.locator('.single_add_to_cart_button').count(),1);
await page.locator('[data-pdp-calc] summary').click();
await page.locator('[data-pdp-area]').fill('10');
assert.match(await page.locator('[data-pdp-result]').innerText(),/546/);
await page.locator('[data-pdp-apply]').click();assert.equal(await page.locator('.summary form.cart input.qty').inputValue(),'546');
console.log('PASS: local WordPress/WooCommerce pilot and priced fixture, title, attributes, canonical, quote safety, calculator and mobile. Photo imported:',ids.source_photo_imported);
}finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1)});
