import card from '../lib/mock-card.json';
import type {Card,Service} from '../lib/types';
import {calculateQuote,defaults} from '../lib/calculateQuote';

const catalog=card as Card;
const service=(id:string)=>catalog.services.find(s=>s.id===id)!;
const round=(value:number)=>Math.round((value+Number.EPSILON)*100)/100;
const money=(n:number)=>'Rs '+n.toLocaleString('en-PK',{maximumFractionDigits:2});
type Job={copies:number;designs:number;spec:Record<string,string>};
export type Choices={material:string;addons:string[]};
export const emptyChoices=():Choices=>({material:'',addons:[]});
export type Locale='en'|'ur'|'ur-PK';
export function labels(lang:Locale){
  return (en:string,roman:string,urdu:string)=>lang==='ur-PK'?urdu:lang==='ur'?roman:en;
}
export function sampleBreakdown(base:number,extras:number,lang:Locale){
  const t=labels(lang);
  const total=round(base+extras);
  if(!Number.isSafeInteger(Math.round(total*100)) || total<=0)return null;
  const detail=[
    t('Production','Tayyari','تیاری')+' · '+money(base),
    extras?t('Finishing & extras','Izafi kaam','اضافی کام')+' · '+money(extras):'',
  ].filter(Boolean).join('\n');
  const title=t('Sample estimate','Misali andaza','نمونہ تخمینہ');
  return {total,detail,title,amount:title+' · '+money(total),display:detail+'\n'+title+' · '+money(total),
    summary:(lang==='ur-PK'?'نمونہ تخمینہ':'Sample only')+' · '+money(total)};
}

function addonCost(s:Service,choices:Choices,pieces:number,sqft:number){
  return s.addons.filter(a=>a.active && choices.addons.includes(a.id)).reduce((sum,a)=>
    sum+round(a.cost*(a.per==='piece'?pieces:a.per==='sqft'?sqft:1)),0);
}

// Use only the built-in demonstration card. Private WordPress drafts and live prices
// are never loaded into the public estimator.
export function createSamplePricing(options:(slug:string)=>Choices,locale:()=>Locale){
  function measured(slug:string,unit:string,quantity:number,pieces:number,kind?:string,fields:Record<string,string>={}){
    const s=service(slug),choice=options(slug);
    const metric=unit==='m²'?quantity:quantity*0.3048**2;
    const sqft=unit==='sq ft'?quantity:quantity/0.3048**2;
    const units=unit==='unit'?quantity:(s.dimensionUnit==='m'?metric:sqft);
    const count=unit==='unit'?quantity:pieces;
    const tier=s.tiers.filter(row=>row.active && row.min<=count).sort((a,b)=>b.min-a.min)[0];
    if(!tier || quantity<=0)return null;
    const material=s.materials.find(m=>m.id===(kind??choice.material))??s.materials[0];
    const stock=material?material.cost*(1+material.markup/100)*(1+s.waste/100):0;
    // The box tool measures six finished faces, not a flat press sheet.
    const base=slug==='packaging'?metric*420: tier.setup+units*(stock+tier.rate*(1-tier.discount/100));
    const linked=['led-backlighting','halo-lighting','flag-pole'];
    const addons=choice.addons.filter(key=>!linked.includes(key));
    if(fields.lighting==='1')addons.push('led-backlighting','halo-lighting');
    if(fields.pole==='1')addons.push('flag-pole');
    const extras=addonCost(s,{...choice,addons},count,sqft);
    return sampleBreakdown(round(base),extras,locale());
  }

  function print(product:string,job:Job,copies:number){
    const {spec,designs}=job;
    const quantity=designs*copies;
    const isCard=product==='business-card';
    const s=service(isCard?'cards':'printing');
    const choice=options('printing');
    const material=spec.stock+spec.gsm;
    let base:number,extras:number,usage='',cheaperCopies:number|undefined;
    const t=labels(locale());
    const size=isCard?'Card':spec.size?.toUpperCase();
    const sheet=(isCard && spec.size==='card' || product==='flyer' && ['A4','A5','A6','DL'].includes(size))
      && s.materials.some(m=>m.id===material) && ['none','matte','uv'].includes(spec.finish);
    if(sheet){
      const addons=spec.finish==='none'?[]:[spec.finish];
      const result=calculateQuote({...catalog,tax:0},{...defaults(s),size,material,quantity:copies,
        double:spec.sides==='two',addons}, locale()==='ur-PK'
          ? (pieces,sheets,waste)=>'ہر شیٹ پر '+pieces+' عدد، '+waste+'٪ ضیاع سمیت کل '+sheets+' شیٹس۔'
          : undefined);
      if(result.error)return null;
      base=round(result.base*designs);
      extras=round(result.extras*designs);
      const method=result.process==='Digital'?t('Digital','Digital','ڈیجیٹل'):
        result.process==='Offset'?t('Offset','Offset','آفسیٹ'):
        result.process==='Bulk offset'?t('Bulk offset','Bulk offset','بلک آفسیٹ'):result.process;
      usage=method+' · '+result.usage;
      if(result.nudge && result.nudge.total<result.total && result.nudge.quantity*designs<=1_000_000){
        cheaperCopies=result.nudge.quantity;
      }
    }else{
      // Only a per-item example is available for the remaining print formats.
      base=quantity*20;
      extras=0;
    }
    extras+=addonCost(s,choice,quantity,0);
    const result=sampleBreakdown(base,extras,locale());
    const note=sheet?t('Per design','Har design','فی ڈیزائن')+' · '+usage:
      t('Flat sample rate per item. Stock and finishing require review.',
        'Har item ka misali rate. Kaghaz aur finishing ki tasdeeq baqi hai.',
        'فی عدد نمونہ ریٹ۔ کاغذ اور فنشنگ کی قیمت کی تصدیق باقی ہے۔');
    return result?{...result,copies,quantity,unit:round(result.total/quantity),note,cheaperCopies}:null;
  }
  return {measured,print};
}
