import {createPricing} from './productionRates';
export function connectCalculator(onService,options,describeOptions,extraServices) {
const $=id=>document.getElementById(id);
const fmt=(n,d=2)=>Number(n).toLocaleString('en-PK',{maximumFractionDigits:d});
const M2FT=10.7639, FT=0.3048, IN=0.0254;
const T={
 ur:{service:'Service chunein',units:'Paimaish',dimensions:'Screen ka size dekhne ke liye chauraai aur unchaai dono zero se zyada likhein.',lang:'English',title:'Stateart Smart Estimator',tag:'Size, tadaad ya kharchay ka andaza laganay ke liye service chunein.',tFlex:'Square feet',tSmd:'Screen size',
  instT:'App install karein',instD:'Stateart Calculator ko home screen par lagayein.',instB:'Install',
  size:'Banner ka size',w:'Chauraai (width)',h:'Unchaai (height)',copies:'Kitne piece',rate:'Rate fi sq ft (Rs, optional)',
  p1:'Banner 6×3',p2:'Dukaan board 10×4',p3:'Standee 2.5×6',p4:'Billboard 40×20',total:'Kul area',each:'sq ft fi piece',m2:'kul square metre',run:'frame ke liye kinara (kul)',cost:'printing ka andaza',addRate:'Rate likhein',
  fNote:'Sirf andaza hai. Flex ki qisam, finishing, frame aur fitting se qeemat badalti hai. Final quote Stateart dega.',
  sSize:'Screen ka size',fType:'Flex ki qisam',sModel:'Screen ka model',bright:'is model ki aam brightness',pitch:'Pixel pitch',cab:'Cabinet (mm)',screens:'Kitni screens',q1:'Dukaan 3×1.5 m',q2:'Stage 16:9 4×2.25 m',q3:'Event 6×3.5 m',q4:'Billboard 9.6×5.76 m',
  build:'Qareeb tareen banne wala size',res:'resolution (pixels)',area:'screen area (kul)',ratio:'aspect ratio',view:'behtareen dekhne ka faasla',cabs:'cabinets',
  sNote:'Screen poore cabinets se banti hai, is liye final size qareebi cabinet grid par aata hai. Cabinet size brand ke hisaab se badalta hai. Size, brightness aur resolution Stateart quote ke saath confirm karega.',
  foot:'Stateart, Lahore ki taraf se. 2006 se printing, signage aur advertising.',call:'Call',share:'Share',quote:'Order ki darkhwast',shared:'Copy ho gaya'},
 en:{dimensions:'Enter a positive width and height to see the screen size.',}
};
T.ur.email='Client ka email (quote ke liye zaroori)';
T.ur.sRate='Aap ka rate fi m² (Rs, ikhtiyari)';
T.ur.emailHint='Quote ki darkhwast bhejne se Stateart ko aap ka email milta hai. Share button se email nahin jata.';
T.ur.emailError='Durust email likhein, jaise name@company.com.';
let calcUrdu=document.documentElement.lang==='ur';
const calcStorage = {
 getItem(key){try{return localStorage.getItem(key)}catch{return null}},
 setItem(key,value){try{localStorage.setItem(key,value)}catch{}}
};
function setCopy(source){
 source.querySelectorAll('[data-t]').forEach(e=>T.en[e.dataset.t]=e.textContent);
 T.en.lang='Roman Urdu';T.en.addRate='Add rate';T.en.cabs='cabinets';T.en.shared='Copied';
 if(!calcUrdu){
   $('estimateSource').querySelector('summary').textContent='Original estimator details';
   $('clearSpec').textContent='Remove reference';
   return;
 }
 Object.assign(T.en,{lang:'English',quote:'آرڈر کی درخواست',addRate:'ریٹ درج کریں',cabs:'کیبنٹ',shared:'کاپی ہو گیا',dimensions:'سائز دیکھنے کے لیے چوڑائی اور اونچائی صفر سے زیادہ درج کریں۔'});
 $('lang').hidden=true;
 $('estimateSource').querySelector('summary').textContent='تخمینے کی اصل تفصیل';
 $('clearSpec').textContent='حوالہ ہٹائیں';
}
setCopy($('calculator-copy').content);
// Fetch only the public language template. Keep the mounted planners, upload
// input, contact field, chat reference and edited estimates in this document.
$('calcLocale').addEventListener('click',async e=>{
 if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||e.button>0)return;
 e.preventDefault();
 const link=e.currentTarget;
 if(link.hasAttribute('aria-busy'))return;
 link.setAttribute('aria-busy','true');
 const next=calcUrdu?'en':'ur';
 const dest=new URL(next==='ur'?'/urdu/estimator/':'/estimator/',location.origin);
 try{
   const response=await fetch(dest,{mode:'same-origin',referrerPolicy:'no-referrer'});
   if(!response.ok)throw Error('Missing translation');
   const page=new DOMParser().parseFromString(await response.text(),'text/html');
   const source=page.getElementById('calculator-copy')?.content;
   if(page.documentElement.lang!==next||!source?.querySelector('[data-t="title"]'))throw Error('Invalid translation');
   const css=page.querySelector('link[href*="/css/urdu.css"]');
   if(css&&!document.querySelector('link[href*="/css/urdu.css"]')){
     const sheet=document.createElement('link');
     sheet.rel='stylesheet';sheet.href=css.href;document.head.append(sheet);
   }
   dest.searchParams.set('tab',tab);
   if(tab==='printing'&&$('printProduct'))dest.searchParams.set('product',$('printProduct').value);
   history.replaceState(history.state,'',dest);
   document.documentElement.lang=next;
   calcUrdu=next==='ur';
   document.documentElement.dir=calcUrdu?'rtl':'ltr';
   document.title=page.title;
   const canonical=document.querySelector('link[rel=canonical]');
   if(canonical)canonical.href=dest.pathname;
   setCopy(source);
   L='en';
   calcStorage.setItem('sa-lang',L);
   applyLang();
   if(estimate)showReferenceHelp(estimate.tab);
   refreshPhone();
 }catch{
   window.alert(calcUrdu?'زبان تبدیل نہیں ہو سکی۔ دوبارہ کوشش کریں۔':'Could not switch languages. Please try again.');
 }finally{link.removeAttribute('aria-busy')}
});
let L=!calcUrdu&&calcStorage.getItem('sa-lang')==='ur'?'ur':'en';
const t=k=>T[L][k]||T.en[k]||k;
function applyLang(){drawTypes();if(!calcUrdu)document.documentElement.lang=L==='ur'?'ur-Latn':'en';document.querySelectorAll('[data-t]').forEach(e=>{if(T[L][e.dataset.t])e.textContent=T[L][e.dataset.t];else e.textContent=T.en[e.dataset.t]});$('lang').textContent=t('lang');calcF();calcS();showTab(tab)}
$('lang').onclick=()=>{L=L==='en'?'ur':'en';calcStorage.setItem('sa-lang',L);applyLang()};


/* types */
const FT_TYPES={
 normal:{n:'Normal flex',d:'Frontlit banners and outdoor boards',ud:'Banner aur bahar ke board'},
 star:{n:'Star flex',d:'Thicker, lasts longer outdoors',ud:'Mota, bahar zyada der chalta hai'},
 backlit:{n:'Backlit flex',d:'For lit boxes, light shines through',ud:'Light box ke liye, roshni guzarti hai'},
 vinyl:{n:'Vinyl sticker',d:'Glass, walls and vehicles',ud:'Sheesha, deewar aur gaariyan'},
 oneway:{n:'One-way vision',d:'Shop glass, see out from inside',ud:'Dukaan ka sheesha, andar se bahar nazar'},
 panaflex:{n:'Panaflex sign board',d:'Flex in a lit frame, with fitting',ud:'Frame aur light ke saath, fitting samait'}
};
const SM_MODELS={
 indoor:{n:'Indoor fixed',un:'Indoor fixed',d:'Malls, offices, shops',ud:'Mall, office, dukaan',p:[1.86,2.5,3.076,4],dp:2.5,c:'640x480',br:'800 – 1,200 nits'},
 outdoor:{n:'Outdoor fixed',un:'Outdoor fixed',d:'Billboards, shop fronts',ud:'Billboard, dukaan ka bahar',p:[4,5,6.67,8,10],dp:6.67,c:'960x960',br:'5,000 – 7,000 nits'},
 rental:{n:'Rental / stage',un:'Rental / stage',d:'Events, concerts, weddings',ud:'Event, concert, shaadi',p:[2.6,2.976,3.91,4.81],dp:3.91,c:'500x500',br:'1,000 (indoor) – 4,500 (outdoor) nits'}
};
let fType='normal', sModel='indoor';
function drawTypes(){
 $('fT').innerHTML=Object.entries(FT_TYPES).map(([k,v])=>`<button type="button" class="type" data-k="${k}" aria-pressed="${k===fType}"><b>${calcLabel(v.n)}</b><span>${L==='ur'?v.ud:calcLabel(v.d)}</span></button>`).join('');
 $('sM').innerHTML=Object.entries(SM_MODELS).map(([k,v])=>`<button type="button" class="type" data-k="${k}" aria-pressed="${k===sModel}"><b>${calcLabel(v.n)}</b><span>${L==='ur'?v.ud:calcLabel(v.d)}</span></button>`).join('');
}
function fillPitch(keep){const m=SM_MODELS[sModel],cur=parseFloat($('sP').value);$('sP').innerHTML=m.p.map(p=>`<option value="${p}">P${p===3.076?'3':p===2.976?'2.97':p}</option>`).join('');$('sP').value=String(keep&&m.p.includes(cur)?cur:m.dp)}

const pricing=createPricing(options,()=>calcUrdu?'ur-PK':L);
const useLiveForm = location.hostname === 'stateart-website.vercel.app' ||
  /^stateart-website-[a-z0-9-]+-zahidshersial\.vercel\.app$/.test(location.hostname);
const planner = createServicePlanner(pricing,extraServices);
const embedded = document.documentElement.classList.contains('embedded');
const dedicated = id => id === 'flex' || id === 'smd';
let tab = calcStorage.getItem('sa-tab') || (embedded?'flex':'printing');
function showTab(id) {
  tab = planner.has(id) && (!embedded || dedicated(id)) ? id : 'flex';

  $('share').disabled = tab === 'smd' && $('sResult').hidden;
  if (!embedded) calcStorage.setItem('sa-tab',tab);
  document.querySelectorAll('.tab').forEach(button => {
    button.setAttribute('aria-selected',button.getAttribute('aria-controls') === tab);
  });
  planner.render(tab,calcUrdu?'ur-PK':L);
  if (dedicated(tab)) refresh();
  onService(tab, calcUrdu?'ur-PK':L, T.en.title);
  syncEstimate();
}
function selectTab(id) {
  showTab(id);
  const url = new URL(location.href);
  url.searchParams.set('tab',tab);
  url.hash = '';
  history.replaceState(null,'',url);
}

document.querySelectorAll('.tab').forEach(button => {
  button.onclick = () => selectTab(button.getAttribute('aria-controls'));
});

function seg(id,cb){const g=$(id);g.querySelectorAll('button').forEach(b=>b.onclick=()=>{g.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x===b));cb(b.dataset.u)})}
const segVal=id=>$(id).querySelector('[aria-pressed=true]').dataset.u;
const setSeg=(id,u)=>$(id).querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',x.dataset.u===u));
const num=id=>Math.max(0,parseFloat($(id).value)||0);

/* FLEX */
const toFt={ft:1,in:1/12,m:1/FT};
let fUnitPrev='ft', fText='';
seg('fUnit',u=>{const k=toFt[fUnitPrev]/toFt[u];['fW','fH'].forEach(i=>{const v=parseFloat($(i).value);if(v)$(i).value=+(v*k).toFixed(u==='in'?1:3)});fUnitPrev=u;calcF()});
function calcF(){
 const u=segVal('fUnit'),w=num('fW')*toFt[u],h=num('fH')*toFt[u],q=Math.max(1,Math.round(num('fQ'))||1);
 const each=w*h,tot=each*q;
 const price=pricing.measured('flex','sq ft',tot,q,fType==='vinyl'?'vinyl':'flex',{},fType);
 $('fTot').innerHTML=fmt(tot)+'<small>'+calcLabel('sq ft')+'</small>';
 $('fSub').textContent=calcNumber(q+' × '+fmt(each))+' '+calcLabel('sq ft')+'  ('+calcNumber(fmt(w)+' × '+fmt(h))+' '+calcLabel('ft')+')';
 $('fEach').textContent=fmt(each);
 $('fM2').textContent=fmt(tot/M2FT);
 $('fRun').textContent=fmt(2*(w+h)*q,1)+' '+calcLabel('ft');
 $('fCost').textContent=price?.display || '—';
 $('fTypeName').textContent=calcLabel(FT_TYPES[fType].n);
 const p=$('fPrev'),sc=Math.min(240/(w||1),130/(h||1));p.style.width=Math.max(14,w*sc)+'px';p.style.height=Math.max(14,h*sc)+'px';
 p.parentElement.style.setProperty('--art-ratio',w>0&&h>0?String(w/h):'1');
 p.textContent=calcNumber(fmt(w,1)+' × '+fmt(h,1))+' '+calcLabel('ft');
 fText=`${FT_TYPES[fType].n}: ${fmt(w)} × ${fmt(h)} ft × ${q} = ${fmt(tot)} sq ft`+(price?'\n'+price.summary:'');
 if(calcUrdu)fText=calcLabel(FT_TYPES[fType].n)+' · '+$('fSub').textContent+' = '+fmt(tot)+' مربع فٹ'+(price?'\n'+price.summary:'');
 save();
}
['fW','fH','fQ'].forEach(i=>$(i).addEventListener('input',calcF));
$('fT').onclick=e=>{const b=e.target.closest('[data-k]');if(!b)return;fType=b.dataset.k;$('fT').querySelectorAll('.type').forEach(x=>x.setAttribute('aria-pressed',x===b));calcF()};
$('sM').onclick=e=>{const b=e.target.closest('[data-k]');if(!b)return;sModel=b.dataset.k;$('sM').querySelectorAll('.type').forEach(x=>x.setAttribute('aria-pressed',x===b));fillPitch(false);$('sC').value='auto';calcS()};
$('fPresets').onclick=e=>{const b=e.target.closest('[data-p]');if(!b)return;const[w,h]=b.dataset.p.split(',');setSeg('fUnit','ft');fUnitPrev='ft';$('fW').value=w;$('fH').value=h;calcF()};

/* SMD */
let sUnitPrev='m', sText='';
seg('sUnit',u=>{const k=u==='ft'?1/FT:FT;['sW','sH'].forEach(i=>{const v=parseFloat($(i).value);if(v)$(i).value=+(v*k).toFixed(2)});sUnitPrev=u;calcS()});
function gcd(a,b){return b?gcd(b,a%b):a}
function ratio(w,h){const r=w/h,known=[[16,9],[16,10],[4,3],[21,9],[2,1],[3,1],[1,1],[3,2],[5,4],[9,16]];let best=null,bd=1e9;for(const[a,b]of known){const d=Math.abs(r-a/b)/(a/b);if(d<bd){bd=d;best=a+':'+b}}return bd<.03?best:fmt(r,2)+':1'}
function calcS(){
 const u=segVal('sUnit'),k=u==='ft'?FT:1,W=num('sW')*k*1000,H=num('sH')*k*1000,p=parseFloat($('sP').value),q=Math.max(1,Math.round(num('sQ'))||1);

 const hasSize=W>0 && H>0;
 $('sResult').hidden=!hasSize;
 $('sPrompt').hidden=hasSize;
 $('share').disabled=tab==='smd' && !hasSize;
 if(!hasSize){
  sText='';
  save();
  return;
 }
 let c=$('sC').value; if(c==='auto')c=SM_MODELS[sModel].c;
 const[cw,ch]=c.split('x').map(Number);
 const cols=Math.max(1,Math.round(W/cw)),rows=Math.max(1,Math.round(H/ch));
 const aw=cols*cw,ah=rows*ch;
 const px=Math.round(aw/p),py=Math.round(ah/p);
 const showU=u==='ft'?'ft':'m',cv=v=>u==='ft'?v/1000/FT:v/1000;
 $('sSz').innerHTML=calcNumber(fmt(cv(aw))+' × '+fmt(cv(ah)))+'<small>'+calcLabel(showU)+'</small>';
 $('sSub').textContent=calcNumber(cols+' × '+rows+(q>1?' × '+q:'')+' = '+(cols*rows*q))+' '+t('cabs')+(q>1?' ('+q+' '+calcLabel('screens')+')':'')+' · '+calcNumber(cw+'×'+ch)+' '+calcLabel('mm');
 $('sRes').textContent=fmt(px,0)+' × '+fmt(py,0);
 const a=aw*ah/1e6*q;$('sArea').textContent=fmt(a)+' '+calcLabel('m²');$('sAreaFt').textContent=fmt(a*M2FT,0)+' '+calcLabel('sq ft')+' · ';
 const price=pricing.measured('smd','m²',a,q,sModel==='outdoor'?'premium':'standard',{},sModel==='rental'?'rental':sModel+'-'+p);
 $('sCost').hidden=!price;
 $('sCost').textContent=price?.display || '';
 $('sRatio').textContent=ratio(aw,ah);
 $('sView').textContent=calcNumber(fmt(p,1)+' – '+fmt(p*3,0))+' '+calcLabel('m');
 const s=$('sPrev'),mw=240,mh=130,sc=Math.min(mw/aw,mh/ah);s.style.width=aw*sc+'px';s.style.height=ah*sc+'px';
 s.parentElement.style.setProperty('--art-ratio',String(aw/ah));
 s.style.gridTemplateColumns=`repeat(${cols},1fr)`;s.style.gridTemplateRows=`repeat(${rows},1fr)`;
 const n=Math.min(cols*rows,600);s.innerHTML='<i></i>'.repeat(n);
 $('sModelName').textContent=calcLabel(SM_MODELS[sModel].n);const brightness=SM_MODELS[sModel].br;
 $('sBright').textContent=calcUrdu?(sModel==='rental'?'اندر 1,000 نٹس، باہر 4,500 نٹس':calcNumber(brightness.split(' nits')[0])+' نٹس'):brightness;
 sText=`SMD ${SM_MODELS[sModel].n} P${p}: ${fmt(cv(aw))} × ${fmt(cv(ah))} ${showU}, ${cols}×${rows} cabinets, ${fmt(px,0)}×${fmt(py,0)} px`+(q>1?`, ${q} screens`:'')+(price?'\n'+price.summary:'');
 if(calcUrdu)sText=calcLabel(SM_MODELS[sModel].n)+' · P'+p+' · '+$('sSz').textContent+' · '+$('sRes').textContent+' پکسل'+(price?'\n'+price.summary:'');
 save();
}
['sW','sH','sQ'].forEach(i=>$(i).addEventListener('input',calcS));['sP','sC'].forEach(i=>$(i).addEventListener('change',calcS));
$('sPresets').onclick=e=>{const b=e.target.closest('[data-p]');if(!b)return;const[w,h]=b.dataset.p.split(',');setSeg('sUnit','m');sUnitPrev='m';$('sW').value=w;$('sH').value=h;const want=+w>=9?'outdoor':(+w>=6?'rental':null);if(want&&want!==sModel){sModel=want;drawTypes();fillPitch(false);$('sC').value='auto'}calcS()};

/* persist */
const keys=['fW','fH','fQ','sW','sH','sQ','sC'];let ready=false;
function save(){if(!ready)return;const o={fu:segVal('fUnit'),su:segVal('sUnit'),ft:fType,sm:sModel,sP:$('sP').value};keys.forEach(k=>o[k]=$(k).value);calcStorage.setItem('sa-calc',JSON.stringify(o))}
let savedP=null;try{const o=JSON.parse(calcStorage.getItem('sa-calc')||'null');if(o){if(FT_TYPES[o.ft])fType=o.ft;if(SM_MODELS[o.sm])sModel=o.sm;savedP=o.sP;keys.forEach(k=>{if(o[k]!=null)$(k).value=o[k]});if(o.fu){setSeg('fUnit',o.fu);fUnitPrev=o.fu}if(o.su){setSeg('sUnit',o.su);sUnitPrev=o.su}}}catch(e){}
fillPitch(false);if(savedP&&SM_MODELS[sModel].p.includes(+savedP))$('sP').value=savedP;
const qs = new URLSearchParams(location.search);
const requested = qs.get('tab') || location.hash.slice(1);
// Keep the original chat reference in memory only. Shared links omit it.
const waRef = location.hash.match(/^#wa=([a-f0-9]{32})$/)?.[1];
if (waRef) history.replaceState(null,'',location.pathname+location.search);
function refreshPhone(){
  if (!waRef || useLiveForm) return;
  const hint = $('linkedPhone');
  fetch('/wp-json/stateart/v1/quote-chat',{
    method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({ref:waRef}),
    credentials:'omit',cache:'no-store',referrerPolicy:'no-referrer'
  }).then(response => response.ok ? response.json() : null).then(data => {
    if (!/^\d{4}$/.test(data?.last4)) return;
    hint.textContent = calcUrdu || L === 'ur' ? 'واٹس ایپ نمبر منتخب ہے۔ آخری ہندسے ' + data.last4 :
      'WhatsApp •••• ' + data.last4 + ' selected. You can change this number in the quote form.';
    hint.hidden = false;
  }).catch(() => {}); // Keep manual entry available offline.
}
refreshPhone();
if (planner.has(requested)) tab = requested;
let estimate;
function syncEstimate() {
  const product=tab==='printing' ? $('printProduct')?.value : null;
  $('estimateSource').hidden=!estimate || tab!==estimate.tab ||
    (tab==='printing' && product!==(estimate.product || 'general'));
}
$('clearSpec').onclick=()=>{estimate=null;syncEstimate()};
document.addEventListener('change',event=>{if(event.target.id==='printProduct') syncEstimate()});

function importEstimate(){
  if(embedded || !location.hash.startsWith('#estimate='))return;
  const fragment=location.hash.slice(10);
  history.replaceState(null,'',location.pathname+location.search);
  if(fragment.length>12000)return;
  let data;
  try{data=JSON.parse(decodeURIComponent(fragment))}catch{return}
  if(!data || data.tab!==tab || tab!==requested || data.product!==qs.get('product') ||
     typeof data.summary!=='string' || !data.summary || data.summary.length>700 ||
     !data.values || typeof data.values!=='object')return;
  const {values,unit,stock}=data;
  if(dedicated(tab)){
    if(![values.width,values.height,values.qty].every(n=>Number.isFinite(n)&&n>0&&n<=1000000) ||
       !Number.isInteger(values.qty) || !['ft','m'].includes(unit))return;
    const flex=tab==='flex', prefix=flex?'f':'s';
    setSeg(prefix+'Unit',unit);
    $(prefix+'W').value=values.width;
    $(prefix+'H').value=values.height;
    $(prefix+'Q').value=values.qty;

    if(flex){
      fUnitPrev=unit;
      fType=stock==='vinyl'?'vinyl':'normal';
      calcF();
    }else{
      sUnitPrev=unit;
      sModel=stock==='premium'?'outdoor':'indoor';
      $('sC').value='auto';
      fillPitch(false);
      calcS();
    }
    drawTypes();
  }else{
    if(data.product && (tab!=='printing' || !['business-card','flyer','general'].includes(data.product)))return;
    if(['ft','m'].includes(unit) && !$('measure').hidden && $('unit').value!==unit){
      $('unit').value=unit;
      $('unit').dispatchEvent(new Event('change'));
    }
    const form=$(data.product && data.product!=='general'?'printFields':'projectFields');
    // Only fill existing specification controls. Never accept a price via the link.
    for(const input of form.elements){
      const value=values[input.name];
      if(!input.name || input.type==='file' || input.name==='rate' || !['string','number'].includes(typeof value))continue;
      if(input.tagName==='SELECT' && !Array.from(input.options).some(o=>o.value===String(value)))continue;
      if(input.type==='number' && (!Number.isFinite(value) || value<=0 || value>1000000))continue;
      input.value=String(value).slice(0,60);
    }
    planner.update();
  }
  data.summary=data.summary.split('\n')[0].slice(0,340);
  options(tab).material=typeof stock==='string'?stock:'';
  if(Array.isArray(data.addons))options(tab).addons=data.addons.filter(a=>typeof a==='string' &&
    (tab!=='printing'||a==='design')).slice(0,12);
  refresh();
  estimate=data;
  $('originalSpec').textContent=data.summary;
  $('estimateSource').open=showReferenceHelp(tab);
  syncEstimate();
}
function showReferenceHelp(tab){
  const notes={
    packaging:['Enter finished box dimensions below. Your flat sheet size is included above.','نیچے تیار ڈبے کی پیمائش درج کریں۔'],
    'architectural-models':['The model dimensions are shown at 1:1. Enter actual dimensions and scale if needed.','ماڈل کی پیمائش اصل سائز پر ہے۔'],
    'sculptures-monuments':['Add the sculpture height below.','نیچے مجسمے کی اونچائی درج کریں۔']
  };
  $('estimateHelp').textContent=notes[tab]?.[calcUrdu?1:0] || (calcUrdu?'تفصیل چیک کریں۔':'Review the fields below. Extra options are included with your quote request.');
  return !!notes[tab];
}
ready = true;
applyLang();
importEstimate();
pricing.connect(refresh);

function refresh(){
  if(tab==='flex')calcF();
  else if(tab==='smd')calcS();
  else planner.update();
}
function currentBrief() {
  const brief=calculatorBrief();
  if(!brief)return null;
  const notes=describeOptions(tab);
  const reference=$('estimateSource').hidden?'':calcLabel('Original specification')+': '+estimate.summary;
  const summary=[brief.summary,notes,reference].filter(Boolean).join('\n');
  return {...brief,summary:summary.slice(0,700)};
}
function calculatorBrief() {
  if (!dedicated(tab)) return planner.brief();
  const flex = tab === 'flex';
  const inputs = flex ? ['fW','fH','fQ'] : ['sW','sH','sQ'];
  for (const id of inputs) {
    const input = $(id);
    if (!(input.valueAsNumber > 0) || !input.validity.valid) {
      input.setCustomValidity(calcUrdu?'درست پیمائش، ریٹ اور تعداد درج کریں۔':L === 'ur' ? 'Durust size, rate aur tadaad likhein.' : 'Check size, rate and whole quantity.');
      input.reportValidity();
      input.setCustomValidity('');
      return null;
    }
  }
  const prefix = flex ? 'f' : 's';
  const requested = calcLabel('Requested') + ': ' + calcNumber($(prefix+'W').value + ' × ' + $(prefix+'H').value) + ' ' + calcLabel(segVal(prefix+'Unit'));
  const summary = flex
    ? [requested, fText,
       calcLabel('Area per piece') + ': ' + $('fEach').textContent + ' ' + calcLabel('sq ft'),
       calcLabel('Total area') + ': ' + $('fM2').textContent + ' ' + calcLabel('m²'), calcLabel('Total frame edge') + ': ' + $('fRun').textContent].join('\n')
    : [requested, sText, calcLabel('Screens') + ': ' + $('sQ').value, calcLabel('Cabinet layout') + ': ' + $('sSub').textContent,
       calcLabel('Total area') + ': ' + $('sAreaFt').textContent + $('sArea').textContent,
       calcLabel('Aspect ratio') + ': ' + $('sRatio').textContent, calcLabel('Viewing distance') + ': ' + $('sView').textContent,
       calcLabel('Typical brightness') + ': ' + $('sBright').textContent].join('\n');
  const design=$(prefix+'Artwork')?.files?.[0];
  return {type:flex ? 'Flex' : 'SMD',summary,design};
}

const clientEmail = $('clientEmail');
clientEmail.addEventListener('input', () => {
  clientEmail.removeAttribute('aria-invalid');
  $('emailError').hidden = true;
});
function quoteEmail() {
  const value = clientEmail.value.trim();
  if (clientEmail.validity.valid && value.length <= 254 && /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(value)) return value;
  clientEmail.setAttribute('aria-invalid','true');
  $('emailError').hidden = false;
  clientEmail.focus({preventScroll:true});
  clientEmail.scrollIntoView({block:'center'});
  return '';
}
// Transfer the file in memory to the matching quote window, never into a URL or browser storage.
function openLiveQuote(params,email,ref,design) {
  const origin = useLiveForm ? 'https://stateart.pk' : location.origin;
  if (design) params.set('design','1');
  params.set('from',location.origin);
  params.set('emailRef',ref);
  const url = origin + (calcUrdu?'/urdu/contact/#':'/contact/#') + params;
  const popup = window.open(url,'_blank');
  if (!popup) {
    (window.frameElement ? parent : window).location.assign(url);
    return;
  }
  const stop = () => window.removeEventListener('message',send);
  function send(event) {
    if (event.origin !== origin || event.source !== popup ||
        event.data?.type !== 'sa-quote-ready' || event.data.ref !== ref) return;
    stop();
    clearTimeout(timeout);
    popup.postMessage({type:'sa-quote-email',ref,email,design},origin);
  }
  window.addEventListener('message',send);
  const timeout = setTimeout(stop,60000);
}
window.requestStateartQuote = function() {
  const brief = currentBrief();
  if (!brief) return;
  const email = quoteEmail();
  if (!email) return;
  document.dispatchEvent(new Event('stateart:quotation-start'));
  const {type,summary,design} = brief;
  // The static Vercel preview has no mail backend. Open the protected WordPress form.
  if (!useLiveForm && window.frameElement && typeof parent.stateartQuote === 'function') {
    parent.stateartQuote(type,summary,waRef,email,design);
    return;
  }
  const params = new URLSearchParams({'calc-quote':type,summary});
  if (waRef) params.set('wa',waRef);
  const ref = Array.from(crypto.getRandomValues(new Uint8Array(16)), n=>n.toString(16).padStart(2,'0')).join('');
  if (useLiveForm || design) return openLiveQuote(params,email,ref,design);
  try {
    sessionStorage.setItem('sa-quote-email',JSON.stringify({ref,email,expires:Date.now()+120000}));
    params.set('emailRef',ref);
  } catch {} // If storage is blocked, the required contact field stays editable.
  const destination = (calcUrdu?'/urdu/contact/#':'/contact/#') + params;
  (window.frameElement ? parent : window).location.assign(destination);
};
$('quote').addEventListener('click',event => {
  event.preventDefault();
  window.requestStateartQuote();
});
$('share').onclick = async () => {
  const brief = currentBrief();
  if (!brief) return;
  const url = new URL(calcUrdu ? '/urdu/estimator/' : '/estimator/', location.origin);
  url.searchParams.set('tab', tab);
  const product = new URLSearchParams(location.search).get('product');
  if (tab === 'printing' && product && Object.hasOwn(window.stateartPrintCatalog?.products || {}, product)) {
    url.searchParams.set('product', product);
  }
  const title=calcLabel('Stateart Smart Estimator');
  const text = brief.summary + '\n'+title+' ' + url.href;
  if (navigator.share) {
    try {
      await navigator.share({title,text});
      return;
    } catch (error) {
      if (error.name === 'AbortError') return;
    }
  }
  window.open('https://wa.me/?text=' + encodeURIComponent(text),'_blank','noopener');
};


return {selectTab,refresh,valid:()=>!!calculatorBrief()};
}
