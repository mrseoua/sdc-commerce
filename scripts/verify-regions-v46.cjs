const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
(async()=>{
 const ids=JSON.parse(fs.readFileSync(process.env.SDC_FIXTURE_OUTPUT,'utf8'));
 const browser=await chromium.launch({headless:true});
 try{
  const page=await browser.newPage({viewport:{width:1440,height:1000}});
  const origin='http://127.0.0.1:8080';
  const product=origin+'/?post_type=product&p='+ids.pilot;
  await page.goto(product,{waitUntil:'load'});
  const city=page.locator('#sp-city'),note=page.locator('[data-sdc-region-product]');
  await city.waitFor({state:'attached'});
  const chooseRegion=async id=>{await page.locator('.sdc-city-trigger').click();await page.locator('.sdc-city-option[data-region="'+id+'"]').click();assert.equal(await city.inputValue(),id);};
  assert.equal(await city.inputValue(),'ua');
  assert.equal(await city.locator('option').count(),5);
  assert.equal(await note.isVisible(),false);
  const price=await page.locator('.sdc-pdp-order .price').innerText();
  await chooseRegion('local-test');
  assert.match(await note.innerText(),/Місцева пропозиція/);
  assert.equal(await page.locator('.sdc-pdp-order .price').innerText(),price);
  await chooseRegion('vn-preview');
  assert.match(await note.innerText(),/не підтверджені/);
  assert.equal(await page.locator('#sp-phone').getAttribute('href'),'tel:+380675644002');
  await page.reload({waitUntil:'load'});
  assert.equal(await city.inputValue(),'vn-preview');
  await page.locator('#sp-catalog-trigger').click();
  await page.locator('[data-mega-side="budivelni-bloky"]').hover();
  await page.locator('[data-mm-panel="budivelni-bloky"]').waitFor();
  assert.match(await page.locator('[data-mm-panel="budivelni-bloky"] [data-sdc-region-menu]').innerText(),/газобетон/);
  await page.screenshot({path:'sdc-v46-region-menu.png'});
  await page.keyboard.press('Escape');
  await chooseRegion('dn');
  assert.equal(await page.locator('#sp-phone').getAttribute('href'),'tel:+380675422003');
  assert.match(await note.innerText(),/уточнюйте/);
  await chooseRegion('local-test');
  await page.locator('.summary form.cart input.qty').fill('10');
  await page.locator('.single_add_to_cart_button').click();
  await page.goto(origin+'/?page_id='+ids.cart,{waitUntil:'load'});
  const line=page.locator('.woocommerce-cart-form__cart-item');
  await line.waitFor();
  assert.match(await line.locator('.product-subtotal').innerText(),/100[,.]00/);
  await page.goto(origin+'/?page_id='+ids.checkout,{waitUntil:'load'});
  assert.equal(await page.locator('[data-sdc-region-order]').inputValue(),'local-test');
  await chooseRegion('vn-preview');
  assert.equal(await page.locator('[data-sdc-region-order]').inputValue(),'ua');
  // V47: verify actual shared header, not a static mockup.
  await page.goto(origin+'/',{waitUntil:'load'});
  const header=page.locator('.sdc-header-v47');
  await header.waitFor();
  assert.deepEqual(await header.locator('.sp-nav a').allTextContents(),['Калькулятори','Доставка','Оплата','Про нас']);
  assert.equal(await header.locator('.sdc-brand-logo-v47').evaluate(el=>el.complete&&el.naturalWidth>0),true);
  assert.ok(await header.locator('#sp-phone').evaluate(el=>parseFloat(getComputedStyle(el).fontSize)>=17));
  for(const hash of ['sp-calculator','sp-delivery','sp-payment','sp-about'])assert.equal(await page.locator('#'+hash).count(),1);
  await page.screenshot({path:'sdc-v47-header-desktop.png'});
  for(const width of [1024,768,390,320]){
   await page.setViewportSize({width,height:844});
   assert.ok(await header.evaluate(el=>el.scrollWidth<=innerWidth+1),'header overflow at '+width);
   assert.ok(await header.locator('#sp-phone').isVisible(),'phone visible at '+width);
  }
  await page.setViewportSize({width:390,height:844});
  await page.screenshot({path:'sdc-v47-header-mobile.png'});
  await page.setViewportSize({width:1440,height:1000});
  // V48: real dropdown, focus, images, compact default footer and working service links.
  await header.locator('.sdc-city-trigger').click();
  assert.equal(await header.locator('.sdc-city-options').isVisible(),true);
  await page.screenshot({path:'sdc-v48-region-dropdown.png'});
  await page.keyboard.press('Escape');
  assert.equal(await header.locator('.sdc-city-options').isVisible(),false);
  await header.locator('.sp-search input[type=search]').focus();
  assert.equal(await header.locator('.sp-search input[type=search]').evaluate(el=>getComputedStyle(el).outlineStyle),'none');
  assert.equal(await page.locator('.sdc-service-panel:visible').count(),0);
  assert.equal(await page.locator('.sdc-footer-v48').count(),1);
  for(const name of ['calculator','delivery','showroom']){
   const im=page.locator('img[src*="'+name+'-v48.webp"]');await im.scrollIntoViewIfNeeded();
   await im.evaluate(el=>el.decode());
   assert.ok(await im.evaluate(el=>el.naturalWidth>=1200));
  }
  await page.locator('.sdc-footer-v48').scrollIntoViewIfNeeded();
  await page.screenshot({path:'sdc-v48-footer.png'});
  await page.locator('.sdc-footer-v48 a[href="#sp-calculator"]').click();
  await page.locator('#sp-calculator').waitFor();
  for(const [name,value] of Object.entries({length:'5',height:'3',openings:'0',blockLength:'600',blockHeight:'200',reserve:'5'}))await page.locator('#sp-calc-form input[name="'+name+'"]').fill(value);
  await page.locator('#sp-calc-form button').click();
  assert.match(await page.locator('#sp-calc-result').innerText(),/132/);
  await page.locator('#sp-calculator .sdc-service-back').click();
  assert.equal(await page.locator('#sp-calculator').isVisible(),false);
  await page.locator('.sdc-footer-v48 a[href="#sp-payment"]').click();
  await page.locator('#sp-payment').waitFor();
  await page.locator('#sp-payment .sdc-service-back').click();
  await page.setViewportSize({width:390,height:844});
  assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'V48 mobile page overflow');
  await page.locator('.sdc-footer-v48').scrollIntoViewIfNeeded();
  await page.screenshot({path:'sdc-v48-footer-mobile.png'});
  await page.setViewportSize({width:1440,height:1000});
  // V50: measure the real homepage hero across desktop viewport heights.
  await page.goto(origin+'/',{waitUntil:'load'});
  for(const [width,height] of [[1920,1080],[1755,864],[1440,900],[1366,768]]){
   await page.setViewportSize({width,height});
   await page.waitForTimeout(150);
   const hero=await page.locator('.sp-hero').evaluate(el=>({top:el.getBoundingClientRect().top,bottom:el.getBoundingClientRect().bottom,art:getComputedStyle(el.querySelector('img')).objectFit,benefits:el.querySelector('.sp-benefits').getBoundingClientRect().bottom}));
   assert.ok(hero.bottom<=height+2,'hero exceeds viewport '+width+'x'+height+': '+hero.bottom);
   assert.ok(hero.benefits<=hero.bottom,'benefits clipped');
   assert.equal(hero.art,'cover');
   const mask=await page.locator('.sp-hero-art').evaluate(el=>getComputedStyle(el).maskImage);
   assert.match(mask,/linear-gradient/,'hero artwork edge is blended');
   await page.screenshot({path:'sdc-v51-home-'+width+'x'+height+'.png'});
  }
  await page.setViewportSize({width:1440,height:1000});
  // Admin registration and existing warehouse reference values.
  await page.goto(origin+'/wp-login.php');
  await page.locator('#user_login').fill('fixture');
  await page.locator('#user_pass').fill('local-fixture-only');
  await page.locator('#wp-submit').click();
  await page.goto(origin+'/wp-admin/admin.php?page=sdc-regions');
  await page.getByRole('heading',{name:'Регіони та склади SDC'}).waitFor();
  assert.equal(await page.locator('input[value="local-warehouse"]').count(),1);
  await page.screenshot({path:'sdc-v46-regions-admin.png',fullPage:true});
  await page.goto(origin+'/wp-admin/post.php?post='+ids.pilot+'&action=edit');
  await page.locator('input[name="sdc_warehouse_offers[local-warehouse][price]"]').waitFor({state:'attached'});
  assert.equal(await page.locator('input[name="sdc_warehouse_offers[local-warehouse][price]"]').inputValue(),'99');
  console.log('PASS: national URLs, regional selection persistence, preview menu, explicit offers, unchanged native cart subtotal, validated classic checkout context and admin fields.');
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
