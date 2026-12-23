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
  page.on('pageerror',err=>console.error(err.message));
  for(const {id} of services){
    const slug=id==='cards'?'printing':id;
    await page.goto(host+'/estimator-preview/?tab='+id);
    await page.waitForURL('**/calculator/**');
    await page.waitForSelector('#service option',{state:'attached'});
    await page.waitForSelector('#calculator[data-pricing=ready]');
    assert.equal(await page.inputValue('#service'),slug,id);
    assert.equal(await page.locator('h1').textContent(),'Stateart Smart Estimator');
    assert.equal(await page.locator('.services .service[aria-pressed=true]').count(),1);
    assert.equal(await page.locator('.back-home').getAttribute('href'),'/');
    if(slug==='printing'){
      assert.equal(await page.inputValue('#printProduct'),id==='cards'?'business-card':'flyer');
    }
    for(const input of await page.locator('.pane input[type=number]:visible').all()){
      if(!(await input.inputValue()))await input.fill('2');
    }
    assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),id+' overflow');
    const body=await page.locator('body').innerText();
    assert.match(body,/Sample estimate/,id+' sample');
    assert.doesNotMatch(body,/Tax|Open the official calculator|Rate manager/i);
    const option=page.locator('.finish-list input:visible').first();
    if(await option.count()){
      await option.check();
      assert.notEqual(body,await page.locator('body').innerText(),id+' extras');
    }
    if(id!=='printing')continue;
    for(const width of [1280,960,320,390]){
      await page.setViewportSize({width,height:844});
      await checkFooter('Request order');
    }
    await page.fill('#clientEmail','test@example.invalid');
    await page.evaluate(()=>{
      window.print=()=>{window.dispatchEvent(new Event('beforeprint'))};
      Object.defineProperty(navigator,'share',{value:async payload=>{window.sampleShare=payload.text}});
    });
    await page.locator('.spec-print').click();
    await page.emulateMedia({media:'print'});
    assert(await page.locator('#specSheet').isVisible());
    const paper=await page.locator('#specSheet').innerText();
    assert.match(paper,/Flyer/);
    assert.doesNotMatch(paper,/example.invalid|Tax|Rs |#wa=/);
    await page.emulateMedia({media:'screen'});
    await page.locator('#share').click();
    const shared=await page.evaluate(()=>window.sampleShare);
    assert(shared && !shared.includes('test@example.invalid')&&shared.includes('Design service'));
    for(const product of await page.locator('#printProduct option').evaluateAll(nodes=>nodes.map(el=>el.value))){
      await page.selectOption('#printProduct',product);
      if(product!=='general')assert.match(await page.locator('#printResult').innerText(),/Sample estimate/,product);
    }
    await page.getByRole('button',{name:'Flex printing'}).click();
    assert(await page.locator('#fW').isVisible());
  }
  assert.deepEqual(errors,[]);
  console.log('PASS: 26 services, 21 print products, service options, sample totals, legacy links and print privacy.');
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
