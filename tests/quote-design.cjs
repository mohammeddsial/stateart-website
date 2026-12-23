// Test real quote dialogs on an isolated localhost installation, or use --live for a read-only smoke test.
// All outgoing POSTs are blocked. No submission, receipt or CRM item can be generated.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path');
const host=process.argv.includes('--live')?'https://stateart.pk':process.env.QUOTE_TEST_ORIGIN;
assert(host==='https://stateart.pk'||/^http:\/\/127\.0\.0\.1:\d+$/.test(host));
const original=fs.readFileSync(path.join(__dirname,'../assets/calculator/icons/icon-512.png'));
const fixture={name:'sample-original.png',mimeType:'image/png',buffer:original};
(async()=>{
 const browser=await chromium.launch({args:['--disable-gpu']});
 try{
 for(const [tab,lang] of [['flex',''],['smd','/urdu']]){
  const context=await browser.newContext({viewport:{width:390,height:850},serviceWorkers:'block'});
  context.setDefaultTimeout(45000);
  const errors=[];
  let body;
  context.on('page',p=>p.on('pageerror',e=>errors.push(e.message)));
  await context.route('**/*',route=>{
   const req=route.request(),url=new URL(req.url());
   if(url.protocol==='blob:')return route.continue();
   if(url.origin!==host)return route.abort();
   if(req.method()==='GET')return route.continue();
   if(req.method()==='POST'&&/\/(feedback|brief)\/?$/.test(url.pathname)){
    body=req.postDataBuffer();
    return route.fulfill({json:{status:'mail_sent',ok:true}});
   }
   return route.abort();
  });
  const p=await context.newPage();
  await p.goto(host+lang+'/calculator/?tab='+tab,{waitUntil:'domcontentloaded'});
  await p.fill('#clientEmail','preview@example.invalid');
  await p.waitForSelector('#calculator[data-pricing=ready]');
  if(tab==='smd'){await p.fill('#sW','3.2');await p.fill('#sH','2.88')}
  await p.setInputFiles(tab==='flex'?'#fArtwork':'#sArtwork',fixture);
  await p.waitForSelector('#'+tab+' .artwork img');
  const next=context.waitForEvent('page');
  await p.click('#quote');
  const q=await next;
  const file='input[name="quote-design"]';
  await q.waitForSelector(file);
  await q.waitForFunction(selector=>document.querySelector(selector)?.files[0]?.name==='sample-original.png',file);
  assert.equal(await q.inputValue('#brief-form [name=email]'),'preview@example.invalid');
  assert.equal(await q.locator(file).evaluate(i=>i.files[0].size),original.length);
  assert.equal(await q.locator('[data-calc-quote] input:checked').inputValue(),tab==='flex'?'Flex quote':'SMD quote');
  assert(!q.url().includes('sample-original')&&!q.url().includes('preview@'));
  assert(!await q.evaluate(()=>[JSON.stringify(localStorage),JSON.stringify(sessionStorage)].some(s=>s.includes('sample-original'))));
  await q.locator('#brief-form button.u').filter({hasText:/Remove file|فائل ہٹائیں/}).click();
  assert.equal(await q.locator(file).evaluate(i=>i.files.length),0);
  await q.setInputFiles(file,{...fixture,name:'replace.png'});
  if(host!=='https://stateart.pk'){
   await q.fill('#brief-form [name=name]','Local Test');
   await q.fill('#brief-form [name=phone]','03000000000');
   await q.fill('#brief-form [name=city]','Lahore');
   await q.click('#brief-form button.submit');
   await q.waitForFunction(()=>!document.querySelector('input[name="quote-design"]'));
   assert(body?.includes('name="quote-design"; filename="replace.png"')&&body.includes(original));
   assert(!body.includes('name="gift-design"'));
  }
  assert.deepEqual(errors,[]);
  console.log('PASS',tab,'preview → quote, original file, removal and replacement',body?'including intercepted multipart':'without submission');
  await context.close();
 }
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});

