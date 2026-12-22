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
  for(const {id} of services){
   await page.goto(host+'/estimator-preview/?tab='+id);
   const tab=id==='cards'?'printing':id;
   await page.waitForFunction(({tab,id})=>{
    const href=document.querySelector('a.official')?.href;
    return href && new URL(href).searchParams.get('tab')===tab && (id!=='cards'||href.includes('business-card'));
   },{tab,id});
   if(id==='printing'){
     for(const width of [1280,960,390]){
       await page.setViewportSize({width,height:844});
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
    await page.getByRole('button',{name:/View estimate/}).click();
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
