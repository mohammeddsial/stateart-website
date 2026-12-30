import {createSamplePricing,firstMaterial,labels,type Choices,type Locale} from './sample';

type Unit='unit'|'sq_ft'|'sq_m';
type Rate={unit:Unit;rate:number};
type PriceList={types?:Record<string,string>;mode?:string;rates?:Record<string,Rate>;printProducts?:string[]};
type Job={spec:Record<string,string>;designs:number;copies:number};
type Row={copies:number;quantity:number;total:number;unit:number};
const money=(n:number)=>'Rs '+n.toLocaleString('en-PK',{maximumFractionDigits:2});
const validMoney=(n:number)=>Number.isFinite(n)&&n>0&&n<=99999999999.99&&Number(n.toFixed(2))===n;

// The built-in examples for these are far from the Lahore market, so show no amount
// until Stateart publishes a rate.
const withoutSample=['smd','3d-sign-boards','packaging','exhibition-stands','exhibition-stall-fabrication','printing'];

// Rates can be split by type, for example flex:star. Once a service has any type rate,
// a type without one is priced on request rather than borrowing another type's rate.
export function pickRate(rates:Record<string,Rate>|undefined,slug:string,type:string|undefined,lit:boolean){
  const own=(key:string)=>rates&&Object.hasOwn(rates,key)?rates[key]:undefined;
  const types=Object.keys(rates??{}).filter(key=>key.startsWith(slug+':')&&!key.startsWith(slug+':custom-')&&!key.startsWith('packaging:paan-')&&key!=='trophies:brass-15');
  if(!types.length)return {row:own(slug),request:false};
  const priced=lit&&types.some(key=>key.endsWith('-lit'));
  const row=own(slug+':'+type+(priced?'-lit':''));
  return {row,request:!row};
}

// Planners return either a count or an area in the selected display units.
// Normalize measurement noise before multiplying the published rate in paisa.
export function serviceTotal(row:Rate,unit:string,quantity:number){
  if(!validMoney(row?.rate)||row.rate>999999999.99||!Number.isFinite(quantity)||quantity<=0)return null;
  const feet=0.3048**2;
  let amount=quantity;
  if(unit==='unit'){
    if(row.unit!=='unit'||!Number.isSafeInteger(quantity))return null;
  }else if(unit==='sq ft'||unit==='m²'){
    if(row.unit!=='sq_m'&&row.unit!=='sq_ft')return null;
    if(unit==='sq ft'&&row.unit==='sq_m')amount*=feet;
    if(unit==='m²'&&row.unit==='sq_ft')amount/=feet;
  }else return null;
  if(amount>1e13)return null;
  const [digits,exponent]=amount.toExponential(14).split('e');
  const divisor=10n**BigInt(14-Number(exponent));
  const paisa=BigInt(digits.replace('.',''))*BigInt(Math.round(row.rate*100));
  const total=Number((paisa+divisor/2n)/divisor)/100;
  return validMoney(total)?total:null;
}

async function read(path:string,signal:AbortSignal){
  const response=await fetch('/wp-json/stateart/v1/'+path,{
    signal,cache:'no-store',credentials:'omit',mode:'same-origin',referrerPolicy:'no-referrer'
  });
  if(!response.ok)throw Error('Rate lookup failed');
  return response.json();
}

export function createPricing(options:(id:string)=>Choices,locale:()=>Locale){
  const samples=createSamplePricing(options,locale);
  const preview=(window as Window & {stateartSampleRates?:PriceList}).stateartSampleRates;
  let list:PriceList={};
  const demo=preview?.mode==='sample';
  let checking=true;
  function connect(refresh:()=>void){
    const apply=(next:PriceList)=>{
      list=next;
      checking=false;
      refresh();
      document.getElementById('calculator')?.setAttribute('data-pricing','ready');
    };
    if(demo){apply(preview);return;}
    let request:AbortController|undefined;
    let checked=0;
    async function reload(){
      request?.abort();
      const current=request=new AbortController();
      const timeout=setTimeout(()=>current.abort(),6000);
      let next:PriceList={};
      try{
        const data=await read('quotation-rates',current.signal);
        if(data?.mode==='live'||data?.mode==='off')next=data;
      }catch{ /* An unavailable public feed leaves only labelled examples. */ }
      finally{clearTimeout(timeout);}
      if(current!==request)return;
      checked=Date.now();apply(next);
    }
    void reload();
    window.addEventListener('online',reload);
    window.addEventListener('pageshow',event=>{if(event.persisted)void reload()});
    document.addEventListener('visibilitychange',()=>{
      if(!document.hidden&&Date.now()-checked>60000)void reload();
    });
    window.setInterval(()=>{if(!document.hidden&&Date.now()-checked>240000)void reload()},300000);
  }

  function variants(slug:string){
    const result:Record<string,string>={};
    for(const [key,label] of Object.entries(list.types??{})){
      if(key.startsWith(slug+':custom-')&&list.rates?.[key]&&typeof label==='string')result[key.slice(slug.length+1)]=label;
    }
    return result;
  }

  function measured(...args:[...Required<Parameters<typeof samples.measured>>,string?]|Parameters<typeof samples.measured>){
    if(checking)return {display:labels(locale())('Checking prices…','Rate dekh rahe hain…','قیمت معلوم کر رہے ہیں…'),summary:''};
    const [slug,unit,quantity,,,fields,type]=args;
    const variant=fields?.rateType;
    const shield=slug==='trophies'&&variant==='brass-15';
    const paan=slug==='packaging'&&variant==='paan';
    const stock=fields?.boxStock??'';
    const run=paan&&[1000,5000].includes(quantity)&&['300','350'].includes(stock);
    const exact=run?list.rates?.['packaging:paan-'+stock+'-'+quantity]:variant&&(shield||Object.hasOwn(variants(slug),variant))?list.rates?.[slug+':'+variant]:undefined;
    const customTrophy=slug==='trophies'&&!variant&&!!(fields?.finish?.trim()||fields?.engraving?.trim());
    const {row,request}=variant||customTrophy?{row:exact,request:!exact}:pickRate(demo||list.mode==='live'?list.rates:undefined,slug,
      type??(options(slug).material||firstMaterial(slug)),fields?.lighting==='1');
    if(request||!row&&withoutSample.includes(slug)){
      const text=labels(locale())('Price on request','Qeemat darkhwast par','قیمت درخواست پر');
      return {display:text,summary:text};
    }
    if(!row)return samples.measured(...args.slice(0,6) as Parameters<typeof samples.measured>);
    const total=serviceTotal(row,unit,quantity);
    if(total===null)return null;
    const t=labels(locale());
    const title=demo?t('Sample estimate','Misali andaza','نمونہ تخمینہ'):
      t('Stateart base estimate','Stateart ka bunyadi andaza','اسٹیٹ آرٹ کا بنیادی تخمینہ');
    if(variant||slug==='trophies'){
      const subtotal=Math.round(total);
      const gst=Math.round(subtotal*16/100);
      const perBox=paan?money(row.rate)+' '+t('per box','fi dabba','فی ڈبہ')+' · ':'';
      const amount=title+' · '+perBox+money(subtotal)+' + GST 16% '+money(gst)+' · '+t('Total','Kul','کل')+' '+money(subtotal+gst);
      const detail=t('Delivery and extras quoted separately.','Delivery aur izafi kaam alag hain.','ترسیل اور اضافی کام کی قیمت الگ ہوگی۔');
      return {total:subtotal+gst,detail,title,amount,display:amount+'\n'+detail,summary:demo?'':amount+' · '+detail};
    }
    const detail=t('Extras and material changes quoted separately.','Izafi kaam aur material ki tabdeeli alag hain.','اضافی کام اور مواد کی تبدیلی کی قیمت الگ ہوگی۔');
    const amount=title+' · '+money(total);
    // A private draft must never accompany the customer's order or share.
    return {total,detail,title,amount,display:amount+'\n'+detail,summary:demo?'':amount+' · '+detail};
  }

  function hasProfile(product:string){
    return !demo&&Array.isArray(list.printProducts)&&list.printProducts.includes(product);
  }

  async function lookup(product:string,job:Job,signal:AbortSignal){
    const {spec,designs,copies}=job;
    const query=new URLSearchParams({product,spec:JSON.stringify(spec),designs:String(designs),copies:String(copies)});
    const data=await read('print-estimate?'+query,signal);
    if(data?.mode!=='live'||!Array.isArray(data.quotes))return null;
    const rows:Row[]=data.quotes;
    if(rows[0]?.copies!==copies||rows.length>4||new Set(rows.map(r=>r.copies)).size!==rows.length||
       rows.some(r=>!Number.isSafeInteger(r.copies)||r.copies<1||r.quantity!==r.copies*designs||
       r.quantity>1_000_000||!validMoney(r.total)||!Number.isFinite(r.unit)||Math.abs(r.total/r.quantity-r.unit)>0.000001))return null;
    const t=labels(locale());
    const title=t('Stateart print estimate','Stateart ka print andaza','اسٹیٹ آرٹ کی پرنٹنگ کا تخمینہ');
    const note=t('Design work quoted separately.','Design ki qeemat alag hai.','ڈیزائن کی قیمت الگ ہوگی۔');
    return rows.map(({copies,quantity,total,unit})=>({copies,quantity,total,unit,title,detail:'',note,
      summary:title+' · '+money(total)+' · '+note}));
  }
  return {connect,variants,measured,print:samples.print,hasProfile,lookup,checking:()=>checking};
}
