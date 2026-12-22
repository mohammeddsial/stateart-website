// Local by default. The optional live smoke test uses an isolated browser and no submissions.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict'),{execFileSync}=require('node:child_process');
const live=process.argv.includes('--live'),host=live?'https://stateart.pk':'https://preview.invalid';
const root=path.resolve(__dirname,'..'),calc=path.join(root,'assets/calculator');
const en=fs.readFileSync(path.join(calc,'index.html'),'utf8');
const ur=execFileSync('php',['-r',"require 'inc/localize.php'; echo stateart_render_urdu(file_get_contents('assets/calculator/index.html'),'/urdu/calculator/','https://preview.invalid','/assets');"],{cwd:root,encoding:'utf8'});
(async()=>{
 const browser=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined});
 try{
 async function run(width,start){
  const p=await browser.newPage({viewport:{width,height:844},isMobile:width<500,serviceWorkers:'block'});
  p.setDefaultTimeout(live?42000:7000);
  const errors=[];
  p.on('pageerror',e=>errors.push(e.message));
  p.on('dialog',async d=>{errors.push(d.message());await d.dismiss()});
  let unavailable=false;
  if(!live)await p.route('**/*',route=>{
   const req=route.request(),u=new URL(req.url());
   if(u.origin!==host)return route.abort();
   assert.equal(req.method(),'GET');
   assert(!req.url().includes('example.invalid'));
   if(u.pathname.endsWith('/calculator/'))return unavailable?route.abort():route.fulfill({contentType:'text/html; charset=utf-8',body:u.pathname.startsWith('/urdu/')?ur:en});
   if(u.pathname.includes('wp-json'))return route.fulfill({json:{mode:'off',rates:{},quotes:[]}});
   const f=path.join(calc,path.basename(u.pathname));
   return fs.existsSync(f)&&fs.statSync(f).isFile()?route.fulfill({path:f}):route.abort();
  });
  await p.goto(host+(start==='ur'?'/urdu':'')+'/calculator/?tab=printing&product=flyer',{waitUntil:'domcontentloaded'});
  await p.waitForSelector('#printProduct');
  await p.fill('#clientEmail','draft@example.invalid');
  await p.selectOption('#printFields [name=size]','a5');
  await p.fill('#printFields [name=copies]','1350');
  const amount=()=>p.locator('#printResult').innerText().then(t=>t.match(/Rs [0-9,.]+/)?.[0]);
  assert.equal(await amount(),'Rs 14,231.2');
  const state=()=>p.evaluate(()=>[...document.querySelectorAll('main input,main select,main textarea')].filter(el=>el.offsetWidth).map(el=>[el.id,el.name,el.value,el.checked,el.files?.[0]?.size]));
  const toggle=async()=>{
   const target=await p.evaluate(()=>document.documentElement.lang==='ur'?'en':'ur');
   const before=await state();
   await p.click('#calcLocale');
   await p.waitForFunction(lang=>document.documentElement.lang===lang&&document.querySelector('#calcLocale').lang!==lang,target);
   assert.deepEqual(await state(),before);
   assert.equal(await p.getAttribute('html','dir'),target==='ur'?'rtl':'ltr');
   assert.equal(await p.getAttribute('.back-home','href'),target==='ur'?'/urdu/':'/');
   assert.equal(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),true);
   assert(!await p.evaluate(()=>[location.href,JSON.stringify(sessionStorage),JSON.stringify(localStorage)].some(s=>/draft@|example.invalid|test-art.pdf/.test(s))));
   assert.deepEqual(errors,[]);
  };
  await toggle();assert.equal(await amount(),'Rs 14,231.2');await toggle();
  await p.check('#project .production-options input[type=checkbox]');
  const extras=await amount();assert.notEqual(extras,'Rs 14,231.2');
  await toggle();assert.equal(await amount(),extras);
  await p.selectOption('#printProduct','business-card');
  await p.fill('#printFields [name=copies]','775');
  await toggle();
  await p.selectOption('#printProduct','flyer');assert.equal(await amount(),extras);
  async function choose(id){
    await p.click('.browse button');
    await p.click('.directory-list button[data-id="'+id+'"]');
  }
  await choose('signage');
  await p.locator('#projectFields input[type=number]').first().fill('17');
  await toggle();
  await choose('flex');await p.fill('#fW','13.5');await p.fill('#fQ','23');await toggle();
  await choose('smd');await p.fill('#sH','4');await p.fill('#sW','6');await toggle();
  await choose('corporate-gifts');
  await p.locator('.gift-choices input').first().check();
  await p.setInputFiles('#giftDesign',{name:'test-art.pdf',mimeType:'application/pdf',buffer:Buffer.from('%PDF-test')});
  await toggle();await toggle();
  assert.equal(await p.evaluate(()=>document.querySelector('#giftDesign').files[0].name),'test-art.pdf');
  await choose('printing');assert.equal(await amount(),extras);
  if(!live){
   unavailable=true;
   const before=await state();await p.click('#calcLocale');
   await p.waitForSelector('#calcLocale[aria-busy]',{state:'detached'});
   assert.equal(errors.length,1);assert.deepEqual(await state(),before);
  }
  console.log('PASS',width,start,'flyer price, add-ons, product drafts, signs, Flex, SMD, gift file, contact and privacy');
 }
 const results=await Promise.allSettled([run(390,'en'),run(1440,'ur')]);
 for(const r of results)if(r.status==='rejected'){console.error(r.reason);process.exitCode=1}
 }finally{await browser.close()}
})();
