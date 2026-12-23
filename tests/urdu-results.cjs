// Test public quantity displays and Urdu specifications without placing orders.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict'),{execFileSync}=require('node:child_process');
const root=path.resolve(__dirname,'..'),calc=path.join(root,'assets/calculator');
const live=process.argv.includes('--live'),host=live?'https://stateart.pk':'https://preview.invalid';
const html=execFileSync('php',['-r',"require 'inc/localize.php';echo stateart_render_urdu(file_get_contents('assets/calculator/index.html'),'/urdu/estimator/','https://preview.invalid','/assets');"],{cwd:root,encoding:'utf8'});
(async()=>{
 const b=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined,args:['--disable-gpu']});
 try{
  const p=await b.newPage({serviceWorkers:'block'});
  const errors=[];
  p.on('pageerror',e=>errors.push(e.message));
  p.setDefaultTimeout(live?45000:7000);
  if(!live)await p.route('**/*',route=>{
    const u=new URL(route.request().url());
    if(u.origin!==host)return route.abort();
    if(u.pathname.endsWith('/estimator/'))return route.fulfill({body:html,contentType:'text/html; charset=utf-8'});
    if(u.pathname.includes('wp-json'))return route.fulfill({json:{}});
    for(const dir of [calc,path.join(root,'assets/css'),process.env.TEST_FONTS].filter(Boolean)){
      const f=path.join(dir,path.basename(u.pathname));
      if(fs.existsSync(f)&&fs.statSync(f).isFile())return route.fulfill({path:f});
    }
    return route.abort();
  });
  await p.goto(host+'/urdu/estimator/?tab=printing&product=flyer',{waitUntil:'domcontentloaded'});
  await p.waitForSelector('#printProduct');
  await p.waitForSelector('#calculator[data-pricing=ready]');
  await p.evaluate(()=>document.fonts.ready);
  assert.equal(await p.evaluate(()=>document.dir),'rtl');
  assert.match(await p.innerText('#printResult'),/ہر شیٹ پر 6 عدد، 8٪ ضیاع سمیت کل 180 شیٹس/);
  assert.match(await p.innerText('#printResult'),/14,002/);
  await p.evaluate(()=>{window.print=()=>{};Object.defineProperty(navigator,'share',{configurable:true,value:async data=>{window.sharePreview=data.text}})});
  const pick=async id=>{
    await p.locator('.browse button').evaluate(e=>e.click());
    await p.locator('.directory-list button[data-id="'+id+'"]').evaluate(e=>e.click());
    await p.waitForFunction(id=>document.querySelector('#service').value===id,id);
  };
  const ids=await p.locator('.directory-list button').evaluateAll(rows=>rows.map(n=>n.dataset.id));
  assert.equal(ids.length,live?38:26);
  const products=await p.locator('#printProduct option').evaluateAll(rows=>rows.map(n=>n.value));
  assert.equal(products.length,22);
  for(const width of [390,1440,320]){
    await p.setViewportSize({width,height:844});
    for(const id of ids) {
      await pick(id);
      for(const product of (id==='printing'?products:[null])){
        if(product)await p.selectOption('#printProduct',product);
        await p.evaluate(async()=>{
          for(const f of document.querySelectorAll('main input[type=number]')){
            if(!f.offsetWidth)continue;
            f.value='3';f.dispatchEvent(new Event('input',{bubbles:true}));
          }
          await new Promise(r=>requestAnimationFrame(()=>requestAnimationFrame(r)));
        });
        const result=await p.evaluate(()=>{
          const controls=[...document.querySelectorAll('main [aria-label]')].filter(el=>el.offsetWidth);
          return {text:document.querySelector('main').innerText+'\n'+controls.map(n=>n.ariaLabel).join('\n'),overflow:document.documentElement.scrollWidth-innerWidth};
        });
        const test=id+'/'+product+' @ '+width;
        assert(result.overflow<=1,test+' overflows '+result.overflow);
        // Preserve the artwork upload's exact file-format legend in either locale.
        const remaining=result.text.replace('JPG, PNG, WebP · 10 MB','').replace(/\bGSM\b/g,'').match(/[A-Za-z]{3,}/g);
        assert.equal(remaining,null,test+' '+remaining);
        if(id==='smd')assert.match(result.text,/اسکرینیں.*ملی میٹر/);
        if(process.env.TEST_SHOTS&&['flyer','flex','smd','packaging'].includes(product||id)&&width!==1440){
          const section=product?'#printResult':id==='packaging'?'#projectResult':'#'+id+' .res';
          await p.locator(section).evaluate(n=>n.scrollIntoView({block:'start'}));
          await p.waitForTimeout(380);
          await p.screenshot({path:path.join(process.env.TEST_SHOTS,'rtl-'+(product||id)+'-'+width+'.png')});
        }
        if(width===390&&['flyer','smd','packaging','flex','signage'].includes(product||id)){
          await p.locator('.spec-print').evaluate(e=>e.click());
          assert.match(await p.textContent('#specSheet'),/اسٹیٹ آرٹ اسمارٹ/);
          await p.evaluate(()=>{window.sharePreview='';document.querySelector('#share').click()});
          assert.match(await p.evaluate(()=>window.sharePreview),/اسٹیٹ آرٹ اسمارٹ/);
        }
      }
    }
    console.log('PASS',width,'Urdu results:',ids.length,'services, 21 print products and general printing');
  }
  assert.deepEqual(errors,[]);
  await p.close();
 }finally{await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
