// Offline React handoff test. Build tools/estimator-preview first.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const root=path.resolve(__dirname,'..');
const estimator=path.join(root,'tools/estimator-preview');
const services=require(path.join(estimator,'lib/mock-card.json')).services;
const host='https://preview.invalid';
(async()=>{
 const browser=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined,headless:true});
 try {
  const page=await browser.newPage({serviceWorkers:'block',viewport:{width:390,height:844}});
  const errors=[];
  page.on('pageerror',err=>errors.push(err.message));
  await page.route('**/*',route=>{
   const url=new URL(route.request().url());
   if(url.origin!==host || route.request().method()!=='GET')return route.abort();
   if(url.pathname.startsWith('/wp-json/'))return route.fulfill({json:{mode:'off'}});
   const calc=url.pathname.startsWith('/calculator/');
   const dir=calc?path.join(root,'assets/calculator'):path.join(estimator,'out');
   const file=path.join(dir,url.pathname.replace(/^\/(calculator|estimator-preview)\//,'')||'index.html');
   if(!file.startsWith(dir)||!fs.existsSync(file)||!fs.statSync(file).isFile())return route.abort();
   return route.fulfill({path:file});
  });
  page.setDefaultTimeout(5000);
  async function checkFooter(label){
    const footer=page.locator('footer.tool-footer');
    assert(await footer.isVisible());
    assert.equal(await footer.locator('a').count(),2);
    assert.equal(await footer.locator('a[href="/privacy-policy/"]').count(),1);
    assert.equal(await footer.locator('a[href="/"]').count(),1);
    assert.equal(await page.locator('.tool-actions [href="tel:+923117778601"]').count(),1);
    assert(await page.locator('.tool-actions #share').isVisible());
    assert((await page.locator('.tool-actions #quote').textContent()).includes(label));
    assert(!/0311 7778601|Share with Stateart on WhatsApp/.test(await page.locator('body').innerText()));
    const bar=await page.locator('.tool-actions').boundingBox();
    assert(Math.abs(bar.y+bar.height-page.viewportSize().height)<1);
    assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
    return bar;
  }
  for(const {id} of services){
   await page.goto(host+'/estimator-preview/?tab='+id);
   const tab=id==='cards'?'printing':id;
   await page.waitForFunction(({tab,id})=>{
    const href=document.querySelector('a.official')?.href;
    return href && new URL(href).searchParams.get('tab')===tab && (id!=='cards'||href.includes('business-card'));
   },{tab,id});
   if(id==='printing'){
     for(const width of [1280,960,320,390]){
       await page.setViewportSize({width,height:844});
       const bar=await checkFooter('Request order');
       if(width<=850){
         const drawer=await page.locator('.drawer').boundingBox();
         assert(Math.abs(drawer.y+drawer.height-bar.y)<1,'no gap or overlap above actions');
       }
       const grid=await page.locator('.services').boundingBox();
       const main=await page.locator('main.shell').boundingBox();
       const controls=await page.locator('.options').boundingBox();
       const result=await page.locator('.estimate').boundingBox();
       assert(Math.abs(grid.width-main.width)<2,'full-width service grid at '+width);
       assert(controls.y>=grid.y+grid.height,'details follow service selection');
       if(width>850){
         assert(Math.abs(result.y-controls.y)<2,'estimate starts next to details');
         assert(result.x>=controls.x+controls.width,'separate results column');
       }else assert(await page.locator('.drawer').isVisible());
     }
   }
   const href=await page.locator('a.official').getAttribute('href');
   const data=JSON.parse(decodeURIComponent(href.split('#estimate=')[1]));
   assert.equal(await page.locator('.back-home').getAttribute('href'),'/');
   assert.equal(await page.locator('.tool-quote').getAttribute('href').then(h=>new URLSearchParams(h.split('#')[1]).get('summary')),data.summary);
   if(id==='printing'){
    await page.locator('#share').click();
    await page.locator('dialog[open]').getByRole('button',{name:'Done'}).click();
    await page.getByRole('button',{name:/View estimate/}).click();
    const box=await page.locator('.receipt').boundingBox();
    assert(box.y+box.height<=(await checkFooter('Request order')).y+1);
    await page.locator('.official').click();
   }else await page.goto(host+href);
   await page.waitForSelector('#estimateSource');
   assert.equal(await page.inputValue('#service'),tab);
   assert.equal(await page.textContent('#originalSpec'),data.summary);
   assert.equal(new URL(page.url()).hash,'');
   assert.equal(await page.locator('.back-home').getAttribute('href'),'/');
   const actual=await page.evaluate(()=>Object.fromEntries([...document.querySelectorAll('input[name],select[name]')].filter(e=>e.offsetWidth>0).map(e=>[e.name,e.value])));
   for(const [key,value] of Object.entries(data.values)){
     if(key in actual)assert.equal(actual[key],String(value),id+' '+key);
   }
   if(['flex','smd'].includes(id))assert.equal(await page.inputValue('#'+id[0]+'W'),String(data.values.width));
   assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),id+' overflow');
   if(id==='printing'){
     await checkFooter('Get a quote');
     assert.equal(await page.locator('#whatsapp,a[href*="wa.me/"]').count(),0);
     await page.fill('#clientEmail','test@example.invalid');
     await page.evaluate(()=>Object.defineProperty(navigator,'share',{value:async payload=>{window.sampleShare=payload.text}}));
     await page.locator('#share').click();
     const shared=await page.evaluate(()=>window.sampleShare);
     assert(shared && !shared.includes('test@example.invalid'));
     assert.equal(actual.copies,'1000');
     assert.equal(actual.finish,'matte');
     await page.emulateMedia({media:'print'});
     assert(await page.locator('#printResult').isVisible());
     assert(!await page.locator('#clientEmail').isVisible());
     await page.emulateMedia({media:'screen'});
     await page.getByRole('button',{name:'Flex printing'}).click();
     assert(await page.locator('#estimateSource').isHidden());
     assert(await page.locator('#fW').isVisible());
   }
  }
  assert.deepEqual(errors,[]);
  console.log('PASS: 26 calculator services and business cards, mobile prefill, home links, service change and print privacy.');
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
