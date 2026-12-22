// Offline only. Set PLAYWRIGHT_MODULE if Playwright is installed outside the project.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict'),{execFileSync}=require('node:child_process');
const root=path.resolve(__dirname,'..'),calc=path.join(root,'assets/calculator'),host='https://preview.invalid';
const en=fs.readFileSync(path.join(calc,'index.html'),'utf8');
const ur=execFileSync('php',['-r', "require 'inc/localize.php'; echo stateart_render_urdu(file_get_contents('assets/calculator/index.html'),'/urdu/calculator/','https://preview.invalid','/assets');"],{cwd:root,encoding:'utf8'});
const token='a'.repeat(32);
(async()=>{
 const browser=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined,headless:true});
 try{
  const page=await browser.newPage({serviceWorkers:'block'});
  page.setDefaultTimeout(5000);
  let lookups=0;
  await page.route('**/*',async route=>{
    const req=route.request(),u=new URL(req.url());
    if(u.origin!==host)return route.abort();
    assert(!u.search.includes(token));
    if(u.pathname.endsWith('/quote-chat')){
      assert.equal(req.postDataJSON().ref,token); lookups++;
      return route.fulfill({json:{last4:'1234'}});
    }
    assert.equal(req.method(),'GET');
    if(u.pathname.includes('/wp-json/'))return route.fulfill({json:{mode:'off',rates:{},quotes:[]}});
    if(u.pathname.endsWith('/contact/'))return route.fulfill({contentType:'text/html',body:
      '<html lang="'+(u.pathname.startsWith('/urdu/')?'ur':'en')+'"><dialog><form id="brief-form"><fieldset class="chips"><input type="checkbox" name="service" value="Printing"></fieldset><div class="f-row"><input name="phone"></div><input name="email"><textarea name="message"></textarea></form></dialog><script src="/calculator-quote.js"></script></html>'});
    if(u.pathname.endsWith('/calculator/'))return route.fulfill({body:u.pathname.startsWith('/urdu/')?ur:en,contentType:'text/html; charset=UTF-8'});
    const f=u.pathname==='/calculator-quote.js'?path.join(root,'assets/js/calculator-quote.js'):path.join(calc,path.basename(u.pathname));
    if(fs.existsSync(f)&&fs.statSync(f).isFile())return route.fulfill({path:f});
    return route.abort();
  });
  await page.goto(host+'/calculator/?tab=printing&product=flyer#wa='+token);
  for(const [i,lang] of ['en','ur','en','ur'].entries()){
    if(i) await page.click('#calcLocale');
    await page.waitForFunction(l=>document.documentElement.lang===l&&document.querySelector('#linkedPhone')?.hidden===false,lang);
    assert.equal(await page.inputValue('#service'),'printing');
    assert.equal(await page.inputValue('#printProduct'),'flyer');
    assert(!page.url().includes(token));
    assert(!await page.evaluate(t=>[...document.links].some(a=>a.href.includes(t))||JSON.stringify(sessionStorage).includes(t)||JSON.stringify(localStorage).includes(t),token));
  }
  await page.fill('#clientEmail','person@example.invalid');
  await page.click('#quote');
  await page.waitForSelector('input[name=sa_wa_phone_ref]',{state:'attached'});
  assert.equal(new URL(page.url()).pathname,'/urdu/contact/');
  assert.equal(await page.inputValue('[name=sa_wa_phone_ref]'),token);
  assert.equal(await page.inputValue('[name=sa_wa_ref]'),token);
  assert(await page.isChecked('[name=sa_wa_ref]'));
  assert.equal(await page.inputValue('[name=email]'),'person@example.invalid');
  assert.equal(lookups,5);
  await page.goto(host+'/calculator/?tab=printing#wa=bad');
  await page.click('#calcLocale');await page.waitForURL('**/urdu/calculator/**');
  assert.equal(lookups,5);
  console.log('PASS: English → Urdu → English → Urdu, service, product, masked phone, receipt opt-in, email and private reference. No external requests.');
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
