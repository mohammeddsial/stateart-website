const {readFileSync} = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');
const root = process.argv[2] || path.resolve(__dirname, '..');
const trackingRoot = process.argv[3] || root;
const source = readFileSync(path.join(trackingRoot, 'assets/js/lead-tracking.js'), 'utf8');
function setup(host='stateart.pk', pathname='/contact/', standalone=false, iframe=false, options={}) {
 const events=[], listeners={}, scripts=[];
 const document={referrer:options.referrer || 'https://example.com/private/token?email=private@example.com', head:{appendChild:s=>scripts.push(s)}, createElement:()=>({}),
  addEventListener:(name,fn)=>(listeners[name] ||= []).push(fn)};
 if(options.delayed)document.querySelector=selector=>selector==='script#google_gtagjs-js-after[type="litespeed/javascript"]'?{}:null;
 const window={frameElement:iframe?{}:null, gtag:standalone||options.delayed?undefined:(...args)=>events.push(args),document,Event};
 const parent=options.parent || {gtag:(...args)=>events.push(args)};
 const location=new URL(`https://${host}${pathname}?email=private@example.com${options.hash || '#secret'}`);
 const context=vm.createContext({window,document,parent,URL,Date,location});
 document.querySelectorAll=()=>options.links||[];
 document.getElementById=()=>options.bridge;
 window.setTimeout=fn=>fn();
 location.replace=href=>window.destination=href;
 window.sessionStorage=options.storage;
 if(options.query)location.search=options.query;
 vm.runInContext(source,context);
 const emit=(name,value={})=>(listeners[name]||[]).forEach(fn=>fn(value));
 document.dispatchEvent=event=>emit(event.type,event);
 const click=(href,id='')=>emit('click',{button:0,target:{closest:()=>({href,id})}});
 return {events,window,scripts,context,emit,click};
}
{
 const app=setup();
 app.click('tel:+923117778601');
 app.click('https://wa.me/923117778601?text=private');
 app.click('https://api.whatsapp.com/send?phone=923117778601&text=private');
 app.click('https://wa.me/?text=private');
 app.click('https://wa.me/923001234567');
 assert.deepEqual(app.events.map(e=>e[1]),['call_click','whatsapp_click','whatsapp_click']);
 app.emit('focusin',{target:{closest:()=>true}});
 app.emit('focusin',{target:{closest:()=>true}});
 assert.equal(app.events.filter(e=>e[1]==='quotation_start').length,1);
 app.emit('stateart:brief-sent');
 assert.equal(app.events.at(-1)[1],'generate_lead');
 vm.runInContext(source,app.context);
 app.click('tel:+923117778601');
 assert.equal(app.events.filter(e=>e[1]==='call_click').length,2,'repeated initialization adds no duplicate listener');
 assert(!JSON.stringify(app.events).includes('private'));
 assert(app.events.every(e=>e[2].page_location==='https://stateart.pk/contact/'));
 assert(app.events.every(e=>e[2].page_referrer==='https://example.com'));
 assert(app.events.every(e=>e[2].contact_source==='website' && e[2].site_language==='en'));
 assert(app.events.every(e=>(e[2].form_id==='project_brief')===(e[2].contact_method==='form')));
}
{
 const app=setup('stateart.pk','/urdu/contact/');
 for(const number of ['+923117778601','03117778601','00923117778601','+923314214942;ext=2','03314214942','1234'])app.click('tel:'+number);
 app.click('https://web.whatsapp.com/send/?phone=%2B923117778601&text=private');
 app.click('https://wa.me.example.com/923117778601');
 app.click('ftp://wa.me/923117778601');
 app.click('tel:');
 assert.deepEqual(app.events.map(e=>e[2].contact_destination),['office','office','office','printing_press','printing_press','other','office']);
 assert(app.events.every(e=>e[2].site_language==='ur' && !('form_id' in e[2])));
 assert(!/private|3117778601|3314214942|1234/.test(JSON.stringify(app.events)));
}
for(const host of ['localhost','127.0.0.1','stateart-website.vercel.app']) {
 const app=setup(host);app.click('tel:+923117778601');app.emit('stateart:brief-sent');
 assert.equal(app.events.length,0);
}
{
 const page=setup('stateart.pk','/services/printing/',false,false,{delayed:true});
 page.click('tel:+923117778601');
 page.click('https://wa.me/923117778601?text=private');
 assert.equal(page.scripts.length,0,'Site Kit continues to own its delayed tag');
 assert.equal(page.events.length,0);
 page.window.gtag=(...args)=>page.events.push(args);
 page.emit('DOMContentLiteSpeedLoaded');
 page.emit('DOMContentLiteSpeedLoaded');
 assert.deepEqual(page.events.map(e=>e[1]),['call_click','whatsapp_click']);
 assert(!/private|3117778601/.test(JSON.stringify(page.events)));
 const brief=setup('stateart.pk','/contact/',false,false,{delayed:true});
 brief.emit('focusin',{target:{closest:()=>true}});
 brief.window.gtag=(...args)=>brief.events.push(args);
 brief.emit('stateart:brief-sent');
 brief.emit('DOMContentLiteSpeedLoaded');
 assert.deepEqual(brief.events.map(e=>e[1]),['quotation_start','generate_lead'],'preserve ordering when the tag becomes ready before LiteSpeed completes');
 const blocked=setup('stateart.pk','/',false,false,{delayed:true});
 blocked.click('tel:+923117778601');
 assert.doesNotThrow(()=>blocked.emit('DOMContentLiteSpeedLoaded'));
 assert.equal(blocked.scripts.length,0);
}
async function workerTest(prefix) {
 const src=readFileSync(path.join(trackingRoot,'assets/calculator/sw.js'),'utf8');
 const scope='https://stateart.pk'+prefix+'/estimator/', listeners={}, removed=[];
 const key=prefix?'stateart-estimator-ur-v':'stateart-estimator-v';
 let installed;
 const self={registration:{scope},addEventListener:(name,fn)=>listeners[name]=fn,clients:{claim(){}},skipWaiting(){}};
 let activeVersion;
 const caches={open:async name=>{activeVersion=Number(name.slice(key.length));assert(name.startsWith(key)&&Number.isInteger(activeVersion)&&activeVersion>=14);return {addAll:files=>installed=files,match:path=>path}},delete:name=>removed.push(name)};
 vm.runInNewContext(src,{self,caches,fetch:async()=>{throw Error('mock offline')}});
 let completion;
 const event={waitUntil:promise=>completion=promise};
 listeners.install(event);await completion;
 listeners.activate(event);await completion;
 for (const file of ['tracking.js','print-catalog.js','print-products.js','print-products.css']) assert(installed.includes(file));
 assert(removed.includes(key+(activeVersion-1))&&removed.every(name=>name.startsWith(key)&&name!==key+activeVersion),'clear only old caches in the active locale');
 listeners.fetch({request:{url:scope+'tracking.js',method:'GET'},respondWith:promise=>completion=promise});
 assert.equal(await completion,'tracking.js');
}
{
 for(const [query,referrer,expected] of [['?utm_source=ig','','instagram'],['?utm_source=facebook&utm_medium=cpc','','facebook_ads'],['?msclkid=private','','bing_ads'],['','https://www.google.com.pk/','google'],['','https://bing.com/','bing'],['','https://fakeinstagram.com/','website']]){
  const storage={getItem(){return this.value},setItem(k,v){this.value=v}};
  const links=[{href:'https://wa.me/923117778601?text=Hi%20%5BSA%3Awebsite%5D'},{href:'https://wa.me/1234567'},{href:'https://wa.me/923286132802?text=Hi'}];
  const site=setup('stateart.pk','/',false,false,{query,referrer,links,storage});
  assert.equal(new URL(links[0].href).searchParams.get('text'),'Hi [SA:'+expected+']');
  assert.equal(links[1].href,'https://wa.me/1234567');
  assert.equal(new URL(links[2].href).searchParams.get('text'),'Hi [SA:'+expected+']');
  const next=setup('stateart.pk','/contact/',false,false,{referrer:'https://stateart.pk/',storage});
  next.click(links[0].href);
  assert.equal(next.events[0][2].sa_enquiry_source,expected);
  assert(!JSON.stringify(next.events).includes('private'));
 }
 const bridge={href:'https://wa.me/923117778601?text=Hi%20%5BSA%3Ax%5D',addEventListener(){}};
 const link=setup('stateart.pk','/wa/x/',true,false,{bridge});
 assert.equal(link.window.destination,bridge.href);
 assert.equal(link.window.dataLayer[2][1],'whatsapp_click');
 assert.equal(link.window.dataLayer[2][2].sa_enquiry_source,'x');
 assert(!JSON.stringify(link.window.dataLayer).includes('923117778601'));
 const app=setup('stateart.pk','/estimator/',true);
 assert.equal(app.scripts.length,1);
 assert.equal(app.window.dataLayer[1][0],'config');
 assert.equal(app.window.dataLayer[1][2].page_location,'https://stateart.pk/estimator/');
 app.click('https://wa.me/923117778601','whatsapp');
 assert.equal(app.window.dataLayer.length,2,'invalid calculator chat attempt is not tracked');
 app.emit('stateart:whatsapp-open');assert.equal(app.window.dataLayer[2][1],'whatsapp_click');
 assert.equal(app.window.dataLayer[2][2].contact_source,'calculator');
}
{
 const focus={target:{closest:()=>true}};
 for(const prefix of ['','/urdu']){
  const source=setup('stateart.pk',prefix+'/estimator/');
  source.emit('stateart:quotation-start');
  const handoff={referrer:source.context.location.href,hash:'#calc-quote=Flex&summary=private&emailRef=private'};
  const contact=setup('stateart.pk',prefix+'/contact/',false,false,handoff);
  contact.emit('focusin',focus);
  contact.emit('stateart:brief-sent');
  const events=source.events.concat(contact.events);
  assert.deepEqual(events.map(e=>e[1]),['quotation_start','generate_lead']);
  assert(events.every(e=>e[2].contact_source==='calculator'));
  assert(!JSON.stringify(events).includes('private'));
  contact.emit('focusin',focus);
  assert.equal(contact.events.at(-1)[1],'quotation_start');
  assert.equal(contact.events.at(-1)[2].contact_source,'website');
 }
 const preview=setup('stateart.pk','/contact/',false,false,{referrer:'https://stateart-website.vercel.app/estimator/',hash:'#calc-quote=Flex&summary=private'});
 preview.emit('focusin',focus);
 assert.equal(preview.events[0][1],'quotation_start','Preview redirects have no production start yet');
 const page=setup('stateart.pk','/services/flex-printing/');
 page.window.stateartQuote=()=>{};
 const frame=setup('stateart.pk','/estimator/',true,true,{parent:page.window});
 for(let i=0;i<2;i++){
  frame.emit('stateart:quotation-start');
  page.emit('focusin',focus);
  page.emit('stateart:brief-sent');
 }
 assert.deepEqual(page.events.map(e=>e[1]),['quotation_start','generate_lead','quotation_start','generate_lead']);
 assert(page.events.every(e=>e[2].contact_source==='embedded_calculator' && e[2].page_location==='https://stateart.pk/services/flex-printing/'));
 assert.equal(frame.events.length,0);
}
{
 const app=setup('stateart.pk','/urdu/estimator/',true,true);
 assert.equal(app.scripts.length,0,'embedded calculator reuses parent Google tag');
 app.emit('stateart:quotation-start');assert.equal(app.events[0][1],'quotation_start');
 app.window.gtag=()=>{throw Error('blocked analytics')};
 const nonEmbedded=setup();nonEmbedded.window.gtag=app.window.gtag;
 assert.doesNotThrow(()=>nonEmbedded.click('tel:+923117778601'));
}
class FakeFormData {
 constructor(){this.data=new Map([['name','Sample'],['email','private@example.com'],['phone','123456789'],['message','Private message']]);}
 get(k){return this.data.get(k)} getAll(k){return k==='service'?['Signage']:[]} set(k,v){this.data.set(k,v)} delete(k){this.data.delete(k)} has(k){return this.data.has(k)}
}
async function formTest(file, action, response, expected, failed=false) {
 const js=readFileSync(path.join(root,file),'utf8').replace(/\r\n/g,'\n');
 const start=js.indexOf("form.addEventListener('submit',async e=>{");
 const closing=/\n\s*\}\);/.exec(js.slice(start));
 const end=closing ? start+closing.index+closing[0].length : -1;
 assert(start>0&&end>start);
 let handler,done=0,reset=0;const sent=[];
 const form={action,addEventListener:(_,fn)=>handler=fn, reset:()=>reset++,dispatchEvent:()=>{}};
 const context={form,FormData:FakeFormData,Event,URL,window:{},urBrief:false,fallback:'info@stateart.pk',siteEmail:'info@stateart.pk',
  document:{dispatchEvent:e=>sent.push(e.type),createElement:()=>({click(){}})},
  $:()=>({disabled:false}),setStatus:()=>{},briefDone:()=>done++,fetch:async()=>{if(failed)throw Error('offline');return response}};
 vm.runInNewContext(js.slice(start,end),context);
 await handler({preventDefault(){}});
 assert.equal(sent.length,expected,`${file} ${action} expected accepted-lead event`);
 assert.equal(done,expected);assert.equal(reset,expected);
}
(async()=>{
 await workerTest('');await workerTest('/urdu');
 for(const file of ['assets/js/site.js','assets/js/case.js']) {
  const cf='https://stateart.pk/wp-json/contact-form-7/v1/contact-forms/1/feedback';
  const first='https://stateart.pk/wp-json/stateart/v1/brief';
  await formTest(file,cf,{ok:true,status:200,json:async()=>({status:'mail_sent'})},1);
  for(const status of ['spam','validation_failed','mail_failed']) await formTest(file,cf,{ok:true,status:200,json:async()=>({status})},0);
  await formTest(file,cf,{ok:false,status:403},0);
  await formTest(file,cf,{ok:false,status:500},0);
  await formTest(file,first,{ok:true,status:200,json:async()=>({ok:true})},1);
  await formTest(file,first,{ok:true,status:200,json:async()=>({ok:false})},0);
  await formTest(file,first,{ok:true,status:200,json:async()=>{throw Error('malformed')}},0);
  await formTest(file,first,{},0,true);
  await formTest(file,'https://formspree.io/YOUR_FORM_ID',{},0);
 }
 console.log('PASS: event privacy, duplicate prevention, production gating, calculator/iframe handling and 22 real form-handler response scenarios; no requests sent');
})().catch(e=>{console.error(e);process.exitCode=1});
