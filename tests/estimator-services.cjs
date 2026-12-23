// Read-only. The isolated WP fixture includes an extra published trial-test page.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const assert=require('node:assert/strict');
const live=process.argv.includes('--live');
const host=live?'https://stateart.pk':process.env.QUOTE_TEST_ORIGIN;
assert(live || /^http:\/\/127\.0\.0\.1:\d+$/.test(host));
(async()=>{
 const browser=await chromium.launch({args:['--disable-gpu']});
 try {
  for(const lang of ['','/urdu']){
   const context=await browser.newContext({viewport:{width:lang?390:1280,height:850},serviceWorkers:'block'});
   context.setDefaultTimeout(30000);
   await context.route('**/*',route=>{
    const req=route.request();
    return req.method()==='GET' && new URL(req.url()).origin===host ? route.continue() : route.abort();
   });
   const p=await context.newPage(),errors=[];
   p.on('pageerror',e=>{errors.push(e.message);console.error(e.message)});
   const base=host+lang;
   await p.goto(base+'/calculator/?tab=media-planning',{waitUntil:'domcontentloaded'});
   await p.waitForSelector('#service',{state:'attached'});
   const pick=async id=>{
    await p.click('.browse button');
    await p.click('.directory-list [data-id="'+id+'"]');
    assert.equal(await p.inputValue('#service'),id);
   };
   const ids=await p.locator('.directory-list button').evaluateAll(items=>items.map(item=>item.dataset.id));
   console.log(base,ids.length,await p.textContent('#projectTitle'),await p.textContent('#totalValue'));
   assert.equal(new Set(ids).size,ids.length);
   assert(ids.length>=32,ids.join(' '));
   assert.equal(await p.inputValue('#service'),'media-planning');
   assert(!ids.some(id=>['flex-printing','smd-screens','internal-test','protected-test'].includes(id)));
   if(!live){
    await pick('trial-test');
    assert.equal(await p.textContent('#projectTitle'),'Exhibit & Display');
    await p.fill('#projectFields [name=details]','Sample exhibit');
   }
   for(const id of ['flex','smd','printing','digital-marketing','public-relations','brand-activations','video-production','tvc-production','media-planning'])await pick(id);
   assert.match(await p.textContent('#projectTitle'),lang?/[\u0600-\u06ff]/:/media planning/i);
   assert(await p.isHidden('#estimateCost'));
   assert(await p.isHidden('.sample-disclosure'));
   await p.fill('#projectFields [name=goal]','Launch trial');
   await p.selectOption('#projectFields [name=channel]','2');
   await p.fill('#projectFields [name=city]','Lahore');
   await p.fill('#projectFields [name=budget]','99000');
   await p.fill('#clientEmail','preview@example.invalid');
   assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
   await p.click('#quote');
   await p.waitForSelector('dialog[open] [data-calc-quote] input:checked',{state:'attached'});
   assert.match(await p.inputValue('[data-calc-quote] input:checked'),/^media planning$/i);
   const message=await p.inputValue('#brief-form [name=message]');
   for(const value of ['Launch trial','Lahore','99000'])assert(message.includes(value));
   assert.deepEqual(errors,[]);
   console.log('PASS service switching and quote handoff',lang||'en');
   await context.close();
  }
 } finally {await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
