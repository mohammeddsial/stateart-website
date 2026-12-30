import {useState} from 'react';
import card from '../lib/mock-card.json';
import {labels,type Choices,type Locale} from './sample';

const names:Record<string,string>={
  'Art Card 300 GSM':'آرٹ کارڈ 300 GSM','Frontlit Flex':'فرنٹ لٹ فلیکس','Vinyl':'ونائل','Kraft Board':'کرافٹ بورڈ','Acrylic':'ایکریلک',
  'Brushed metal':'برشڈ دھات','Raised acrylic':'ابھری ہوئی ایکریلک','Stainless steel':'سٹین لیس سٹیل',
  'Modular panels':'ماڈیولر پینل','Custom joinery':'حسبِ ضرورت جوڑائی','Shell scheme':'شیل سکیم',
  'Timber frame':'لکڑی کا فریم','Modular platform':'ماڈیولر پلیٹ فارم','Timber platform':'لکڑی کا پلیٹ فارم',
  'Printed vinyl':'پرنٹ شدہ ونائل','Cast vinyl':'کاسٹ ونائل','Outdoor flex':'آؤٹ ڈور فلیکس',
  'Mesh banner':'میش بینر','Heavy flex':'بھاری فلیکس','Backlit flex':'بیک لٹ فلیکس','Polyester':'پالیسٹر',
  'Satin':'ساٹن','Laminate':'لیمینیٹ','Timber veneer':'لکڑی کا وینیر','Acrylic model':'ایکریلک ماڈل',
  'Resin model':'ریزن ماڈل','Fibreglass':'فائبر گلاس','Cast resin':'کاسٹ ریزن','Acrylic paint':'ایکریلک پینٹ',
  'Metallic paint':'دھاتی رنگ','Design service':'ڈیزائن سروس','Eyelets':'آئی لیٹس','Protective coating':'حفاظتی تہہ',
  'Matte Lamination':'میٹ لیمینیشن','Spot UV':'اسپاٹ یو وی','Hardcover upgrade':'سخت جلد',
  'LED backlighting':'ایل ای ڈی بیک لائٹ','Halo lighting':'ہیلو لائٹنگ','Video processor rental':'ویڈیو پروسیسر کا کرایہ',
  'Weatherproof casing':'موسم سے محفوظ کور','Reception desk':'استقبالیہ ڈیسک','Illuminated fascia':'روشن فیشیا',
  'Backdrop frame':'بیک ڈراپ کا فریم','LED trim':'ایل ای ڈی پٹی','Express delivery':'فوری ترسیل',
  'Clip-on holder':'کلپ ہولڈر','Surface preparation':'سطح کی تیاری','Mounting kit':'تنصیب کی کٹ',
  'Rigging':'رِگنگ','Flag pole':'پرچم کا کھمبا','Site survey':'جگہ کا سروے','Display case':'ڈسپلے کیس',
  'Plinth':'چبوترہ','Surface priming':'پرائمر','Travel allowance':'سفری خرچ','Individual gift box':'ہر تحفے کا الگ ڈبہ',
  'Printed ribbon':'پرنٹ شدہ ربن','Name engraving':'نام کی کندہ کاری'
};
const local=(value:string,lang:Locale)=>lang==='ur-PK'?names[value]??value:value;
const stockPicker=(id:string)=>!['flex','smd','printing'].includes(id);
const catalog=(id:string)=>card.services.find(s=>s.id===id)!;
export function describe(id:string,choice:Choices,lang:Locale){
  if(id==='packaging'&&document.getElementById('projectFields')?.classList.contains('paan-box'))return '';
  const s=catalog(id);
  if(!s)return '';
  const stock=stockPicker(id) && (s.materials.find(m=>m.id===choice.material)??s.materials[0]);
  return [stock&&local(stock.name,lang),...s.addons.filter(a=>choice.addons.includes(a.id))
    .map(a=>local(a.name,lang))].filter(Boolean).join(' · ');
}
export function ProductionOptions({id,lang,choices,onChange}:{
  id:string;lang:Locale;choices:Choices;onChange:(value:Choices)=>void
}){
  const s=catalog(id);
  const [current,setCurrent]=useState(choices);
  const t=labels(lang);
  const update=(next:Choices)=>{setCurrent(next);onChange(next)};
  const addons=s.addons.filter(a=>a.active && (id!=='printing'||a.id==='design') &&
    !['led-backlighting','halo-lighting','flag-pole'].includes(a.id));
  return <fieldset className="production-options">
    <legend>{t('Materials & finishing','Material aur finishing','مواد اور فنشنگ')}</legend>
    {stockPicker(id)&&s.materials.length>0&&<label className="f">
      <span>{t('Material','Material','مواد')}</span>
      <select id="materialChoice" value={current.material||s.materials[0].id}
        onChange={e=>update({...current,material:e.target.value})}>
        {s.materials.map(m=><option key={m.id} value={m.id}>{local(m.name,lang)}</option>)}
      </select>
    </label>}
    <div className="finish-list">{addons.map(a=><label key={a.id}>
      <input type="checkbox" value={a.id} checked={current.addons.includes(a.id)}
        onChange={e=>update({...current,addons:e.target.checked?[...current.addons,a.id]:current.addons.filter(k=>k!==a.id)})}/>
      {local(a.name,lang)}
    </label>)}</div>
  </fieldset>
}

// Print from an allowlist of production fields. Contact information and chat references
// never enter this sheet, including when printing through the browser menu.
export function prepareSpecs(id:string,lang:Locale,choices:Choices){
  const t=labels(lang);
  const byId=(name:string)=>document.getElementById(name)!;
  const text=(name:string)=>byId(name)?.textContent?.trim()??'';
  const sheet=byId('specSheet');
  sheet.replaceChildren();
  function add(tag:string,value:string){
    if(!value)return;
    const item=document.createElement(tag);
    item.textContent=value;
    sheet.append(item);
  }
  add('strong',lang==='ur-PK'?'اسٹیٹ آرٹ اسمارٹ ایسٹیمیٹر   /   stateart.pk':'Stateart Smart Estimator   /   stateart.pk');
  add('h1',t('Production specifications','Production ki tafseel','پیداوار کی تفصیلات'));
  add('h2',(byId('service') as HTMLSelectElement).selectedOptions[0]?.textContent??'');
  const dedicated=id==='smd'||id==='flex';
  const product=id==='printing' && (byId('printProduct') as HTMLSelectElement)?.value!=='general';
  const container=byId(dedicated?id:product?'printFields':'projectFields');
  if(product)add('h2',(byId('printProduct') as HTMLSelectElement).selectedOptions[0].text);
  if(dedicated){
    add('p',text(id==='smd'?'sModelName':'fTypeName'));
    add('p',container.querySelector('.seg [aria-pressed=true]')?.textContent??'');
  }
  for(const field of container.querySelectorAll<HTMLInputElement|HTMLSelectElement>('label.f input:not([type=checkbox]),label.f select')){
    if(field.disabled || !field.value || field.id==='materialChoice')continue;
    const label=field.closest('label')?.querySelector('span')?.textContent??field.name;
    const value=field instanceof HTMLSelectElement?field.selectedOptions[0]?.text:field.value;
    add('p',label+' · '+value);
  }
  add('p',describe(id,choices,lang));
  if(product){
    const fields=(byId('printFields') as HTMLFormElement).elements;
    const amount=(key:string)=>Number((fields.namedItem(key) as HTMLInputElement).value);
    add('h2',t('Total quantity','Kul tadaad','کل تعداد')+' · '+amount('copies')*amount('designs'));
  }else if(id==='smd'){
    for(const key of ['sSz','sSub','sRes','sArea','sRatio','sView','sBright']){
      const caption=byId(key).closest('.stat')?.querySelector('[data-t]')?.textContent;
      add('p',(caption?caption+' · ':'')+text(key));
    }
  }else if(id==='flex'){
    add('p',text('fSub'));
    add('p',text('fM2')+(lang==='ur-PK'?' مربع میٹر':' m²'));
    add('p',t('Frame edge','Frame ka kinara','فریم کا کنارہ')+' · '+text('fRun'));
  }else{
    add('h2',text('resultLabel')+' · '+text('totalValue'));
    add('p',text('breakdown'));
  }
}
