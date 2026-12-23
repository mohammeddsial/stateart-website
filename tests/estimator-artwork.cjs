// Local fixtures by default. Live checks only load public pages and select an image locally.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict'),{execFileSync}=require('node:child_process');
const root=path.resolve(__dirname,'..'),calc=path.join(root,'assets/calculator');
const live=process.argv.includes('--live'),host=live?'https://stateart.pk':'https://preview.invalid';
const html=fs.readFileSync(path.join(calc,'index.html'),'utf8');
const ur=live?'':execFileSync('php',['-r',"require 'inc/localize.php'; echo stateart_render_urdu(file_get_contents('assets/calculator/index.html'),'/urdu/calculator/','https://preview.invalid','/assets');"],{cwd:root,encoding:'utf8'});
(async()=>{
 const browser=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined,timeout:110000,args:['--disable-gpu']});
 try {
 for(const [width,lang] of [[390,'ur'],[375,'en'],[1366,'en']]){
  console.log("Start",width,lang);
  const page=await browser.newPage({viewport:{width,height:844},isMobile:width<500,serviceWorkers:'block'});
  const errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  page.setDefaultTimeout(live?90000:45000);
  await page.route('**/*',route=>{
   const req=route.request(),u=new URL(req.url());
   if(u.protocol==='blob:')return route.continue();
   if(u.origin!==host || req.method()!=='GET')return route.abort();
   if(live)return route.continue();
   if(u.pathname.endsWith('/calculator/'))return route.fulfill({contentType:'text/html; charset=utf-8',body:u.pathname.startsWith('/urdu/')?ur:html});
   if(u.pathname.includes('wp-json'))return route.fulfill({json:{mode:'off',rates:{},quotes:[]}});
   const f=path.join(calc,path.basename(u.pathname));
   return fs.existsSync(f)&&fs.statSync(f).isFile()?route.fulfill({path:f}):route.abort();
  });
  await page.goto(host+(lang==='ur'?'/urdu':'')+'/calculator/?tab=flex',{waitUntil:'domcontentloaded'});
  await page.waitForSelector('#flex .art-choose');
  const fixture={name:'private-design.png',mimeType:'image/png',buffer:fs.readFileSync(path.join(calc,'icons/icon-512.png'))};
  const shot=async id=>{
   if(process.env.ART_SHOTS)await page.locator('#'+id+' .artwork').screenshot({path:path.join(process.env.ART_SHOTS,id+'-'+width+'.png')});
  };
  async function check(id,ratio){
   const selector='#'+id+' .preview img';
   await page.waitForSelector(selector);
   const data=await page.locator(selector).evaluate(el=>{
    const {width,height}=el.getBoundingClientRect();
    return [width/height,getComputedStyle(el).objectFit,el.currentSrc.startsWith('blob:'),el.naturalWidth>0,document.documentElement.scrollWidth<=innerWidth+1];
   });
   assert(Math.abs(data[0]-ratio)<.01,JSON.stringify(data));
   assert.deepEqual(data.slice(1),['contain',true,true,true]);
   assert(!await page.evaluate(()=>[location.href,JSON.stringify(sessionStorage),JSON.stringify(localStorage)].some(s=>/private-design|blob:/.test(s))));
  }
  await page.waitForSelector('#calculator[data-pricing=ready]');
  await page.fill('#fW','3');await page.fill('#fH','3');
  const price=await page.locator('#fCost').textContent();
  assert(await page.isVisible('#fPrev'));
  const chooser=page.waitForEvent('filechooser');
  await page.click('#flex .art-choose');
  await (await chooser).setFiles(fixture);
  await check('flex',1);await shot('flex');
  assert.equal(await page.locator('#fCost').textContent(),price);
  assert(!await page.isVisible('#fPrev'));
  await page.fill('#fW','6');await check('flex',2);
  const toggle=async()=>{
    const target=await page.evaluate(()=>document.documentElement.lang==='ur'?'en':'ur');
    await page.click('#calcLocale');
    await page.waitForFunction(lang=>document.documentElement.lang===lang,target);
  };
  await toggle();await check('flex',2);await toggle();
  const choose=async id=>{await page.click('.browse button');await page.click('.directory-list button[data-id="'+id+'"]')};
  console.log('Flex artwork and language passed');
  await choose('smd');
  await page.fill('#sW','3.2');await page.fill('#sH','2.88');
  await page.selectOption('#sC','640x480');
  assert(await page.isVisible('#sPrev'));
  await page.setInputFiles('#sArtwork',fixture);
  await check('smd',3.2/2.88);await shot('smd');
  assert(!await page.isVisible('#sPrev'));
  await page.fill('#sH','4.8');await check('smd',3.2/4.8);
  console.log('SMD artwork and resize passed');
  await page.click('#smd .art-remove');
  assert(await page.isVisible('#sPrev'));
  await page.setInputFiles('#sArtwork',{...fixture,buffer:Buffer.from('not an image')});
  await page.waitForSelector('#smd .artwork [role=alert]');
  assert(await page.isVisible('#sPrev'));
  console.log('Invalid file rejected');
  await choose('flex');await check('flex',2);
  await page.click('#flex .art-remove');
  assert(await page.isVisible('#fPrev'));
  assert.deepEqual(errors,[]);
  console.log('PASS',live?'live':'local',width,lang,'Flex, cabinet geometry, language, privacy, fallback, price');
  await page.close();
 }
 }catch(e){console.error(e);process.exitCode=1}finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});

