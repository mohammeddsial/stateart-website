const {readFileSync} = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');
const root = process.argv[2] || path.resolve(__dirname, '..');
const source = readFileSync(path.join(root, 'assets/js/lead-tracking.js'), 'utf8');
function setup(host='stateart.pk', pathname='/contact/', standalone=false, iframe=false) {
 const events=[], listeners={}, scripts=[];
 const document={referrer:'https://example.com/?email=private@example.com', head:{appendChild:s=>scripts.push(s)}, createElement:()=>({}),
  addEventListener:(name,fn)=>(listeners[name] ||= []).push(fn)};
 const window={frameElement:iframe?{}:null, gtag:standalone?undefined:(...args)=>events.push(args)};
 const parent={gtag:(...args)=>events.push(args)};
 const context=vm.createContext({window,document,parent,URL,Date,location:{hostname:host,pathname,href:`https://${host}${pathname}?email=private@example.com#secret`}});
 vm.runInContext(source,context);
 const emit=(name,value={})=>(listeners[name]||[]).forEach(fn=>fn(value));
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
}
for(const host of ['localhost','127.0.0.1','stateart-website.vercel.app']) {
 const app=setup(host);app.click('tel:+923117778601');app.emit('stateart:brief-sent');
 assert.equal(app.events.length,0);
}
{
 const app=setup('stateart.pk','/calculator/',true);
 assert.equal(app.scripts.length,1);
 assert.equal(app.window.dataLayer[1][0],'config');
 assert.equal(app.window.dataLayer[1][2].page_location,'https://stateart.pk/calculator/');
 app.click('https://wa.me/923117778601','whatsapp');
 assert.equal(app.window.dataLayer.length,2,'invalid calculator chat attempt is not tracked');
 app.emit('stateart:whatsapp-open');assert.equal(app.window.dataLayer[2][1],'whatsapp_click');
}
{
 const app=setup('stateart.pk','/urdu/calculator/',true,true);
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
