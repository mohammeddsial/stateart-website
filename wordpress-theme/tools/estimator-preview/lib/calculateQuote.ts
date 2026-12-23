import type {Card, Service, Selection, Quote} from './types';

const sizes: Record<string, [number,number]> = {
  A4:[210,297], A5:[148,210], A6:[105,148], DL:[99,210], Card:[89,51],
};
const B = BigInt;
const zero=B(0), one=B(1), thousand=B(1000), scale=B(10000);
const ceil = (a:bigint,b:bigint) => (a+b-one)/b;
const round = (a:bigint,b:bigint) => (a+b/B(2))/b;
const money = (paisa:bigint) => Number(paisa)/100;
const hundredths = (n:number) => B(Math.round(n*100));
const num = (v:number, max=10_000_000) => Number.isFinite(v) && v>=0 && v<=max && Math.abs(v*100 - Math.round(v*100))<1e-6;
const count = (v:number, max=1_000_000) => Number.isInteger(v) && v>=1 && v<=max;
const error = (message:string):Quote => ({base:0,extras:0,design:0,tax:0,total:0,unit:0,process:'',usage:'',error:message});

export function defaults(service:Service):Selection {
  const sheet = service.pricingModel==='SHEET_BASED';
  const area = service.pricingModel==='AREA_BASED';
  const size = !sheet ? (area?'Custom':'Fixed') : service.id==='cards'?'Card':service.id==='packaging'?'Custom':'A4';
  const areaDefaults:Record<string,[number,number]> = {
    'architectural-models':[1.5,1], 'exhibition-stands':[3,3], 'exhibition-stall-fabrication':[3,3],
    smd:[4,2.25], 'events-stages':[16,10], 'billboard-advertising':[30,10],
    'interiors-fit-outs':[12,10], flags:[3,2], 'sculptures-monuments':[2,2],
  };
  const [width,height] = sizes[size] ?? (area ? (Object.hasOwn(areaDefaults,service.id)?areaDefaults[service.id]:[6,3]) : sheet ? [300,200] : [0,0]);
  const stocks = service.materials.filter(row=>row.active);
  const stock = stocks.find(row=>row.id==='art150') ?? stocks[0];
  return {service:service.id, quantity:Math.max(service.moq,sheet?1000:1), size,width,height,
    factors:(service.factors??[]).map(f=>f.initial), material:stock?.id ?? '', double:sheet,
    addons:service.id==='printing' && service.addons.some(a=>a.active && a.id==='matte') ? ['matte'] : []};
}

export function totalUnits(selection:Selection):number {
  const factors=selection.factors??[];
  if (!Array.isArray(factors) || !count(selection.quantity)) return 0;
  let units=selection.quantity;
  for (const factor of factors) {
    if (!count(factor) || units*factor>1_000_000) return 0;
    units*=factor;
  }
  return units;
}

export function validateCard(card:Card):string[] {
  const errors:string[] = [];
  if (!card || !Array.isArray(card.services)) return ['A service list is required.'];
  if (!count(card.version,Number.MAX_SAFE_INTEGER)) errors.push('Set a positive whole version number.');
  if (!num(card.tax,100)) errors.push('Tax must be between 0 and 100%.');
  if (!count(card.validDays,365)) errors.push('Quote validity must be 1–365 days.');
  if (!card.services.some(s=>s?.active)) errors.push('Enable at least one service.');
  const checkRows = (rows:{id:string;name:string;active:boolean}[], label:string) => {
    const ids=new Set<string>();
    for (const row of rows) {
      if (!row || typeof row.id!=='string' || !row.id.trim() || ids.has(row.id)
        || typeof row.name!=='string' || !row.name.trim() || typeof row.active!=='boolean') {
        errors.push(label+' requires unique IDs, names and availability.'); return false;
      }
      ids.add(row.id);
    }
    return true;
  };
  if (!checkRows(card.services,'Services')) return errors;
  for (const s of card.services) {
    const fail=(msg:string)=>errors.push(s.name+' — '+msg);
    if (!['SHEET_BASED','AREA_BASED','FIXED_DESIGN'].includes(s.pricingModel)) fail('Choose a pricing model.');
    if (!count(s.moq)) fail('Minimum order must be a whole number from 1 to 1,000,000.');
    if (s.dimensionUnit!==undefined && !['ft','m'].includes(s.dimensionUnit)) fail('Choose feet or metres.');
    if (s.factors!==undefined && (!Array.isArray(s.factors) ||
      s.factors.some(f=>!f || typeof f.label!=='string' || !f.label.trim() || !count(f.initial)) ||
      s.factors.reduce((n,f)=>n*f.initial,s.moq)>1_000_000)) fail('Check multiplier labels, whole counts and maximum combined quantity.');
    if (!num(s.waste,100)) fail('Waste must be between 0 and 100%.');
    if (![s.tiers,s.materials,s.addons].every(Array.isArray)) {fail('Incomplete service configuration.');continue;}
    if (!checkRows(s.tiers,s.name+' tiers') || !checkRows(s.materials,s.name+' materials') || !checkRows(s.addons,s.name+' extras')) continue;
    if (s.active && s.pricingModel!=='FIXED_DESIGN' && !s.materials.some(m=>m.active)) fail('Enable at least one material.');
    if (s.materials.some(m=>!num(m.cost) || !num(m.markup,1000) || (m.active && m.cost<=0))) fail('Check material costs and markup.');
    const tiers=s.tiers.filter(t=>t.active);
    if (s.active && !tiers.some(t=>t.min<=s.moq)) fail('An active rate must cover the minimum order.');
    if (new Set(tiers.map(t=>t.min)).size!==tiers.length) fail('Active tier thresholds must be unique.');
    if (s.tiers.some(t=>!count(t.min)||!num(t.setup)||!num(t.rate)||!num(t.discount,99.99)||(t.active && !t.setup && !t.rate))) fail('Check tier quantity, setup, rate and discount.');
    if (s.addons.some(a=>!num(a.cost)||!['job','piece','sqft'].includes(a.per)||(a.per==='sqft'&&(s.pricingModel!=='AREA_BASED'||s.dimensionUnit==='m')))) fail('Check extra prices and billing units.');
  }
  return errors;
}

// Prices are converted to paisa; percentages to basis points. Dimensions are
// hundredths of mm or ft. Round just once per displayed line, then compute tax.
type SheetLabel=(pieces:number,sheets:number,waste:number)=>string;
function price(card:Card,s:Service,x:Selection,sheetLabel?:SheetLabel):Quote {
  if (!count(x.quantity)) return error('Enter a whole quantity between 1 and 1,000,000.');
  if (x.quantity<s.moq) return error('Minimum order: '+s.moq+' '+(s.quantityLabel||'items').toLowerCase()+'.');
  if ((s.factors?.length??0)!==(x.factors?.length??0)) return error('Complete each required quantity.');
  const units=totalUnits(x);
  if (!units) return error('Use positive whole numbers, up to 1,000,000 units in total.');
  const eligible=s.tiers.filter(t=>t.active && t.min<=units).sort((a,b)=>b.min-a.min);
  if (!eligible.length) return error('No active pricing tier covers this quantity.');
  // Area and fixed rates are volume slabs. Sheet rates are competing press options.
  let tier=eligible[0];
  const stock=s.materials.find(m=>m.id===x.material && m.active);
  const fixed=s.pricingModel==='FIXED_DESIGN';
  if (!fixed && !stock) return error('Select an available material.');
  if (!Array.isArray(x.addons) || new Set(x.addons).size!==x.addons.length) return error('Check selected extras.');
  const qty=B(units);
  const discount=scale-hundredths(tier.discount);
  const waste=scale+hundredths(s.waste);
  const marked=stock ? hundredths(stock.cost)*(scale+hundredths(stock.markup)) : zero;
  let usage='',area=zero,base=hundredths(tier.setup);
  if (s.pricingModel==='SHEET_BASED') {
    const dims=x.size==='Custom'?[x.width,x.height]:Object.hasOwn(sizes,x.size)?sizes[x.size]:null;
    if (!dims || dims.some(d=>!num(d,900)||d<25)) return error('Use dimensions from 25 to 900 mm.');
    if (typeof x.double!=='boolean') return error('Select the print sides.');
    // A 23 × 36 inch parent is 584.2 × 914.4 mm. Reserve 3 mm on all four edges.
    const [w,h]=dims.map(d=>hundredths(d)+B(600));
    const yieldFor=(a:bigint,b:bigint)=>(B(58420)/a)*(B(91440)/b);
    const normal=yieldFor(w,h), turned=yieldFor(h,w);
    const up=normal>turned?normal:turned;
    if (!up) return error('This size with bleed does not fit a 23 × 36 inch sheet.');
    const sheets=ceil(qty*waste,up*scale);
    // Compare the actual run, including setup, in paisa. Finishing and tax are
    // common to every press. On a tie, keep the highest eligible minimum.
    const divisor=thousand*(x.double?one:B(2));
    const paper=marked*sheets*divisor;
    const runCost=(option:typeof tier)=>hundredths(option.setup)+round(
      paper+hundredths(option.rate)*sheets*(scale-hundredths(option.discount)),scale*divisor);
    base=runCost(tier);
    for (const option of eligible.slice(1)) {
      const cost=runCost(option);
      if (cost<base) { tier=option; base=cost; }
    }
    usage=sheetLabel ? sheetLabel(Number(up),Number(sheets),s.waste) : up+' up · '+sheets+' sheets incl. '+s.waste+'% waste';
  } else if (s.pricingModel==='AREA_BASED') {
    const metric=s.dimensionUnit==='m';
    const min=metric?0.1:0.25;
    if ([x.width,x.height].some(d=>!num(d,100)||d<min)) return error('Use dimensions from '+min+' to 100 '+(metric?'m':'ft')+' with up to two decimals.');
    area=hundredths(x.width)*hundredths(x.height)*qty;
    const rate=marked*waste+hundredths(tier.rate)*discount*scale;
    base+=round(area*rate,scale*scale*scale);
    usage=Number(area)/10000+(metric?' m²':' sq ft');
  } else {
    base+=round(qty*hundredths(tier.rate)*discount,scale);
    const label=s.unitLabel||'item';
    usage=units+' '+(units===1?label:label.endsWith('y')&&!label.endsWith('ay')?label.slice(0,-1)+'ies':label+'s');
  }
  let extras=zero,design=zero;
  for (const id of x.addons) {
    const addon=s.addons.find(a=>a.id===id && a.active);
    if (!addon) return error('Select available extras only.');
    const cost=hundredths(addon.cost);
    const amount=addon.per==='piece'?cost*qty:addon.per==='sqft'?round(cost*area,scale):cost;
    if (id==='design') design+=amount; else extras+=amount;
  }
  const subtotal=base+extras+design;
  const tax=round(subtotal*hundredths(card.tax),scale),total=subtotal+tax;
  if (total<=zero || total>B(Number.MAX_SAFE_INTEGER)) return error('Please request a custom price.');
  return {base:money(base),extras:money(extras),design:money(design),tax:money(tax),total:money(total),
    unit:money(round(total,qty)),process:tier.name,usage};
}

export function calculateQuote(card:Card, selection:Selection, sheetLabel?:SheetLabel):Quote {
  const service=card.services.find(s=>s.id===selection.service && s.active);
  if (!service) return error('Choose an available service.');
  const issues=validateCard({...card,services:[service]});
  if (issues.length) return error(issues[0]);
  const quote=price(card,service,selection,sheetLabel);
  if (quote.error || service.pricingModel!=='SHEET_BASED') return quote;
  for (const quantity of [...new Set([500,1000,5000,...service.tiers.filter(t=>t.active).map(t=>t.min)])].sort((a,b)=>a-b)) {
    if (quantity<=selection.quantity || selection.quantity*5<quantity*4) continue;
    const larger=price(card,service,{...selection,quantity});
    // Prefer an actual reduction in total over a lower per-piece rate alone.
    if (larger.error) continue;
    const lowerTotal=larger.total<Math.min(quote.total,quote.nudge?.total??quote.total);
    if (lowerTotal || (!quote.nudge && larger.unit<quote.unit)) {
      quote.nudge={quantity,unit:larger.unit,total:larger.total};
    }
  }
  return quote;
}
