import {createSamplePricing,labels,type Choices,type Locale} from './sample';

type Unit='unit'|'sq_ft'|'sq_m';
type Rate={unit:Unit;rate:number};
type PriceList={mode?:string;rates?:Record<string,Rate>;printProducts?:string[]};
type Job={spec:Record<string,string>;designs:number;copies:number};
type Row={copies:number;quantity:number;total:number;unit:number};
const money=(n:number)=>'Rs '+n.toLocaleString('en-PK',{maximumFractionDigits:2});
const validMoney=(n:number)=>Number.isFinite(n)&&n>0&&n<=99999999999.99&&Number(n.toFixed(2))===n;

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

  function measured(...args:Parameters<typeof samples.measured>){
    if(checking)return {display:labels(locale())('Checking prices…','Rate dekh rahe hain…','قیمت معلوم کر رہے ہیں…'),summary:''};
    const [slug,unit,quantity]=args;
    const row=(demo||list.mode==='live')?list.rates?.[slug]:null;
    if(!row)return samples.measured(...args);
    const total=serviceTotal(row,unit,quantity);
    if(total===null)return null;
    const t=labels(locale());
    const title=demo?t('Sample estimate','Misali andaza','نمونہ تخمینہ'):
      t('Stateart base estimate','Stateart ka bunyadi andaza','اسٹیٹ آرٹ کا بنیادی تخمینہ');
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
  return {connect,measured,print:samples.print,hasProfile,lookup,checking:()=>checking};
}
