// Isolated browser + real PHP price functions with in-memory options only.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs'), path=require('node:path'), {execFileSync}=require('node:child_process');
const root=path.resolve(__dirname,'..'),calc=path.join(root,'assets/calculator');
const host='https://preview.invalid';
const php=code=>execFileSync('php',['-r',code],{cwd:root,encoding:'utf8'});
const en=fs.readFileSync(path.join(calc,'index.html'),'utf8');
const ur=php("require 'inc/localize.php';echo stateart_render_urdu(file_get_contents('assets/calculator/index.html'),'/urdu/estimator/','https://preview.invalid','/assets');");
const seed=String.raw`
ob_start(); require 'tests/print-pricing.php'; ob_end_clean();
$spec=['size'=>'a4','stock'=>'art','gsm'=>'150','sides'=>'two','ink'=>'cmyk','finish'=>'matte'];
$key=stateart_print_key('flyer',$spec);
$costs=array_fill_keys(array_keys(stateart_print_cost_fields()),0);
$costs['paper']=5;
$costs['setup']=25;
$options['stateart_print_profiles']['live']=[$key=>['product'=>'flyer','spec'=>$spec,'costs'=>$costs]];
$options['stateart_quote_prices']['live']=[
  'flex'=>['unit'=>'sq_ft','rate'=>72.35],
  'packaging'=>['unit'=>'sq_m','rate'=>331],
  'printing'=>['unit'=>'unit','rate'=>23.75],
  'project-execution'=>['unit'=>'unit','rate'=>155.25]];
echo json_encode([stateart_rate_data(),stateart_print_estimate('flyer',$spec,1,1000),stateart_print_estimate('flyer',$spec,1,2000)]);`;
const [published,normal,large]=JSON.parse(php(seed));
assert.equal(normal.quotes[0].total,5025);
(async()=>{
 const b=await chromium.launch({channel:process.env.CHROME_CHANNEL||undefined,args:['--disable-gpu']});
 try{
 for(const width of [390,1440]){
  const p=await b.newPage({viewport:{width,height:844},isMobile:width<500,serviceWorkers:'block'});
  p.setDefaultTimeout(14000);
  const errors=[];let list=published,offline=false,fail=false,slow=false,seen=0;
  p.on('pageerror',e=>errors.push(e.message));
  await p.route('**/*',async route=>{
   const req=route.request(),u=new URL(req.url());
   if(u.origin!==host||req.method()!=='GET')return route.abort();
   if(u.pathname.endsWith('/estimator/'))return route.fulfill({contentType:'text/html; charset=utf-8',body:u.pathname.startsWith('/urdu/')?ur:en});
   if(u.pathname.startsWith('/wp-json/')){
    assert(!req.headers().referer&&!req.headers().cookie&&!u.href.includes('private'));
    if(u.pathname.endsWith('/quotation-rates'))return offline?route.abort():route.fulfill({json:list});
    assert(u.pathname.endsWith('/print-estimate'));
    assert.deepEqual([...u.searchParams.keys()].sort(),['copies','designs','product','spec']);
    const fields=JSON.parse(u.searchParams.get('spec'));
    assert.deepEqual(Object.keys(fields).sort(),['finish','gsm','ink','sides','size','stock']);
    seen++;
    if(fail)return route.fulfill({status:503,body:'offline'});
    if(fields.size!=='a4')return route.fulfill({json:{mode:'off',quotes:[]}});
    const n=u.searchParams.get('copies');
    if(slow&&n==='2000')await new Promise(r=>setTimeout(r,600));
    return route.fulfill({json:n==='2000'?large:normal}).catch(()=>{});
   }
   for(const dir of [calc,path.join(root,'assets/css'),process.env.TEST_FONTS].filter(Boolean)){
    const f=path.join(dir,path.basename(u.pathname));
    if(fs.existsSync(f)&&fs.statSync(f).isFile())return route.fulfill({path:f});
   }
   return route.abort();
  });
  const request=lang=>lang==='ur'?'قیمت درخواست پر':'on request';
  const amount=(selector,part)=>p.waitForFunction(([s,v])=>document.querySelector(s)?.textContent.includes(v),[selector,part]);
  const select=async id=>{await p.selectOption('#service',id,{force:true});};
  if(process.env.DESK_DOCUMENTS){
   const [preview,rates]=JSON.parse(execFileSync('php',['tests/quote-review.php'],{cwd:root,encoding:'utf8'}));
   const manual=JSON.parse(php(String.raw`
namespace Stateart\Desk;
define('ABSPATH', __DIR__);
function wp_unslash($s){return $s;}
function sanitize_text_field($s){return trim(strip_tags($s));}
function input($k){return $_POST[$k]??'';}
require getenv('DESK_DOCUMENTS');
$_POST=['scope'=>'Unsaved shield check','item_desc'=>['15-inch brass shield with laser-printed logo and name'],'item_unit'=>['piece'],
'item_qty'=>['1'],'item_rate'=>[getenv('TEST_UNIT_PRICE')?:'101'],'tax_rate'=>(string) GST_RATE,'delivery'=>'Delivery separate'];
echo json_encode(read_quote());`));
   await p.addInitScript(data=>{if(location.search.includes('preview'))window.stateartSampleRates=data},preview);
   const cost=p.locator('#estimateCost');
   // Optional snapshot of the public quotation-rates endpoint. Never send test orders.
   const snapshot=process.env.PUBLIC_RATE_FILE && JSON.parse(fs.readFileSync(process.env.PUBLIC_RATE_FILE,'utf8'));
   for(const mode of ['private','preview','published',...(snapshot?['public-feed']:[])]){
    if(mode==='published')list=rates;
    if(mode==='public-feed'){
     assert.equal(snapshot.mode,'live');
     assert.deepEqual(snapshot.rates['trophies:brass-15'],{unit:'unit',rate:manual.items[0].rate});
     list=snapshot;
    }
    await p.goto(host+'/estimator/?tab=trophies&mode='+mode);
    await p.waitForSelector('[data-pricing=ready]');
    await p.fill('[name=per]','1');
    await p.selectOption('[name=rateType]','brass-15');
    const result=await cost.innerText();
    if(mode==='private'){assert.match(result,/on request/);continue;}
    const amounts=(result.match(/Rs [\d,]+/g)||[]).map(x=>Number(x.slice(3).replaceAll(',','')));
    assert.deepEqual(amounts,[manual.price-manual.tax,manual.tax,manual.price]);
    assert.match(result,/Delivery and extras quoted separately/);
    console.log(width,mode,result);
    await p.fill('[name=per]','2');
    assert.ok((await cost.innerText()).includes('Rs '+(manual.items[0].amount*2).toLocaleString('en-PK')));
   }
   const boxes=JSON.parse(php(String.raw`
namespace Stateart\Desk;
define('ABSPATH', __DIR__);
function wp_unslash($s){return $s;}
function sanitize_text_field($s){return trim(strip_tags($s));}
function input($k){return $_POST[$k]??'';}
require getenv('DESK_DOCUMENTS');
$checks=[];
foreach([[300,1000,28],[300,5000,20],[350,1000,38],[350,5000,28]] as [$stock,$qty,$price]){
 $_POST=['scope'=>'Paan boxes','item_desc'=>[$stock.' GSM art card with four colour printing'.($stock===350?' with lamination spot UV embossing logo':'')],
 'item_unit'=>['pcs'],'item_qty'=>[(string)$qty],'item_rate'=>[(string)$price],'tax_rate'=>(string)GST_RATE,'delivery'=>'Delivery separate'];
 $q=read_quote();
 $checks[]=[$stock,$qty,$price,$q['price']-$q['tax'],$q['tax'],$q['price']];
}
echo json_encode($checks);`));
   list=snapshot||structuredClone(published);
   if(!snapshot)for(const [stock,qty,rate] of boxes)list.rates['packaging:paan-'+stock+'-'+qty]={unit:'unit',rate};
   for(const prefix of ['','/urdu']){
    await p.goto(host+prefix+'/estimator/?tab=packaging');
    await p.waitForSelector('[data-pricing=ready]');
    await p.fill('[name=length]','12');
    await p.selectOption('[name=rateType]','paan');
    assert(!await p.isVisible('#project .production-options'));
    assert(!await p.isVisible('[name=length]'));
    for(const [stock,qty,...expected] of boxes){
     await p.selectOption('[name=boxStock]',String(stock));
     await p.selectOption('[name=boxQty]',String(qty));
     const result=await cost.innerText();
     const amounts=(result.match(/Rs [\d,]+/g)||[]).map(x=>Number(x.slice(3).replaceAll(',','')));
     assert.deepEqual(amounts,expected,result);
     assert.match(result,/Delivery and extras quoted separately|ترسیل/);
     assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
    }
    await p.selectOption('[name=rateType]','');
    assert.equal(await p.inputValue('[name=length]'),'12');
    assert(await p.isVisible('#project .production-options'));
    console.log('PASS paan box: all four Desk totals, GST, delivery and standard controls',width,prefix||'en');
   }
   list=rates;
   await p.goto(host+'/estimator/?tab=medals');
   await p.waitForSelector('[data-pricing=ready]');
   await p.fill('[name=per]','1');
   await p.selectOption('[name=rateType]','custom-test-award');
   assert.ok((await cost.innerText()).includes('Rs '+(manual.items[0].amount+1).toLocaleString('en-PK')));
   list=published;
  }
  for(const lang of ['en','ur']){
   const url=host+(lang==='ur'?'/urdu':'')+'/estimator/?tab=printing&product=flyer';
   await p.goto(url);
   await amount('.pp-value','5,025');
   assert.match(await p.innerText('.pp-headline'),lang==='ur'?/اسٹیٹ آرٹ/:/Stateart print estimate/);
   await p.fill('#clientEmail','private@example.invalid');
   await p.check('#project .production-options input[type=checkbox]');
   await amount('.pp-value','5,025');
   assert.match(await p.innerText('.pp-note'),lang==='ur'?/ڈیزائن/:/Design work/);
   slow=true;
   const requested=p.waitForRequest(r=>r.url().includes('copies=2000'));
   await p.fill('#printFields [name=copies]','2000');await requested;
   assert(!/Rs/.test(await p.innerText('.pp-headline')));
   await p.fill('#printFields [name=copies]','1000');
   await amount('.pp-value','5,025');await p.waitForTimeout(650);
   assert.equal(await p.innerText('.pp-value'),'Rs 5,025');
   await p.selectOption('#printFields [name=size]','a5');
   await amount('.pp-headline',lang==='ur'?'نمونہ':'Sample');
   assert(!/23,750/.test(await p.innerText('.pp-headline')));
   fail=true;
   await p.selectOption('#printFields [name=size]','a4');
   await amount('.pp-headline',lang==='ur'?'نمونہ':'Sample');
   fail=false;
   await p.selectOption('#printProduct','general');
   await p.fill('#projectFields [name=copies]','400');
   await amount('#estimateCost','9,500');
   await select('project-execution');
   await p.fill('[name=sites]','2');await p.fill('[name=days]','3');await p.fill('[name=teams]','2');
   await amount('#estimateCost','1,863');
   await select('packaging');
   for(const k of ['width','length','height'])await p.fill('#projectFields [name='+k+']','10');
   await amount('#estimateCost','19.86');
   await select('flex');
   await p.fill('#fW','3');await p.fill('#fH','2');await p.fill('#fQ','2');
   await amount('#fCost','868.2');
   assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));
   // Types replace the general rate. A type without a rate is never priced from another type.
   list={mode:'live',printProducts:[],rates:{flex:{unit:'sq_ft',rate:72.35},'flex:star':{unit:'sq_ft',rate:55},
     'smd:indoor-2.5':{unit:'sq_ft',rate:22000},'smd:outdoor-10':{unit:'sq_ft',rate:8500},
     '3d-sign-boards':{unit:'sq_ft',rate:4000},'3d-sign-boards:standard':{unit:'sq_ft',rate:3750},'3d-sign-boards:standard-lit':{unit:'sq_ft',rate:6250}}};
   await p.evaluate(()=>window.dispatchEvent(new Event('online')));
   await p.click('#fT [data-k=star]');await amount('#fCost','660');
   await p.click('#fT [data-k=backlit]');await amount('#fCost',request(lang));
   assert(!/Rs/.test(await p.innerText('#fCost')));
   await select('smd');
   await p.click('#sM [data-k=indoor]');await p.fill('#sW','3.2');await p.fill('#sH','1.44');await amount('#sCost','1,091,');
   await p.selectOption('#sP','4');await amount('#sCost',request(lang));
   await p.click('#sM [data-k=rental]');await amount('#sCost',request(lang));
   await p.click('#sM [data-k=outdoor]');await amount('#sCost',request(lang));
   await p.selectOption('#sP','10');await amount('#sCost','Rs');
   await select('3d-sign-boards');
   await p.fill('#projectFields [name=width]','10');await p.fill('#projectFields [name=height]','2');
   await amount('#estimateCost','75,000');
   await p.selectOption('#projectFields [name=lighting]','1');await amount('#estimateCost','125,000');
   await p.selectOption('#materialChoice','premium');await amount('#estimateCost',request(lang));
   list={mode:'off',rates:{},printProducts:[]};
   await p.evaluate(()=>window.dispatchEvent(new Event('online')));
   await select('smd');await amount('#sCost',request(lang));
   await select('packaging');await amount('#estimateCost',request(lang));
   await select('printing');await p.selectOption('#printProduct','letterhead');
   assert(!/Rs/.test(await p.innerText('.pp-headline')));
   list=published;await p.evaluate(()=>window.dispatchEvent(new Event('online')));
   await select('flex');await p.click('#fT [data-k=normal]');await amount('#fCost','868.2');
   offline=true;await p.evaluate(()=>window.dispatchEvent(new Event('online')));
   await amount('#fCost',lang==='ur'?'نمونہ':'Sample');
   offline=false;await p.evaluate(()=>window.dispatchEvent(new Event('online')));
   await amount('#fCost','868.2');
   assert.deepEqual(errors,[]);
   console.log('PASS',width,lang,'PHP rates, exact specs, race, fallback, extras, service units, refresh and privacy');
  }
  assert(seen>=10);
  await p.close();
 }
 }finally{await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
