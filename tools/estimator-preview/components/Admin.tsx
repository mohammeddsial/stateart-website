'use client';

import { useState } from 'react';
import { Calculator, Check, Plus, Upload, ArrowRight } from 'lucide-react';
import type { Card, Selection, Service, Tier, Material, Addon, PricingModel } from '../lib/types';
import { defaults, calculateQuote, validateCard, totalUnits } from '../lib/calculateQuote';
import './admin.css';

const tabs = ['Services', 'Materials', 'Volume tiers', 'Add-ons'] as const;
const models: Record<PricingModel, string> = {
  SHEET_BASED: 'Sheet based', AREA_BASED: 'Area based', FIXED_DESIGN: 'Fixed per unit'
};
const sizes: Record<string,[number,number]> = {
  A4:[210,297], A5:[148,210], A6:[105,148], DL:[99,210], Card:[89,51]
};
const money = (n:number) => n.toLocaleString('en-PK', {maximumFractionDigits:2});
const uid = () => 'item-' + crypto.randomUUID();
const unitName = (s:Service) => s.unitLabel || (s.pricingModel==='FIXED_DESIGN'?'design':'piece');
const rateBasis = (s:Service) => s.pricingModel==='AREA_BASED'
  ? (s.dimensionUnit==='m'?'m²':'sq ft')
  : s.pricingModel==='SHEET_BASED'?'sheet':unitName(s);

function groupServices(services:Service[]) {
  const groups = new Map<string,Service[]>();
  const printing = services.find(s=>s.id==='printing');
  for (const service of services) {
    const group=(service.id==='cards'?printing?.group:service.group) || service.group || 'Other services';
    const rows=groups.get(group)??[];
    rows.push(service);
    groups.set(group,rows);
  }
  return Array.from(groups);
}

function Num({label,value,onChange,integer=false,min=0}:{
  label:string;value:number;onChange:(v:number)=>void;integer?:boolean;min?:number
}) {
  return <label>{label}<input type="number" min={min} step={integer ? 1 : 'any'}
    value={Number.isFinite(value) ? value : ''} onChange={e=>onChange(e.target.valueAsNumber)} /></label>;
}

function Row({item,change,children}:{item:{name:string;active:boolean};change:(v:Partial<{name:string;active:boolean}>)=>void;children:React.ReactNode}) {
  return <div className={'adm-row'+(item.active?'':' is-off')}>
    <label className="adm-name">Name<input value={item.name} onChange={e=>change({name:e.target.value})}/></label>
    {children}
    <label className="adm-check"><input type="checkbox" checked={item.active} onChange={e=>change({active:e.target.checked})}/>{item.active?'Active':'Inactive'}</label>
  </div>;
}

function Preview({draft,service}:{draft:Card;service:Service}) {
  const [selection,setSelection] = useState<Selection>(()=>defaults(service));
  const patch = (v:Partial<Selection>)=>setSelection(s=>({...s,...v}));
  const sheet = service.pricingModel==='SHEET_BASED';
  const fixed = service.pricingModel==='FIXED_DESIGN';
  const unit = sheet?'mm':service.dimensionUnit??'ft';
  const factors = service.factors ?? [];
  const multipliers = factors.map((f,i)=>selection.factors?.[i]??f.initial);
  const materials = service.materials.filter(m=>m.active);
  const addons = service.addons.filter(a=>a.active);
  const config = {...selection,factors:multipliers,
    material:materials.find(m=>m.id===selection.material)?.id ?? materials[0]?.id ?? '',
    addons:selection.addons.filter(id=>addons.some(a=>a.id===id))
  };
  const quote = calculateQuote(draft,config);
  const units = totalUnits(config);
  return <aside className="adm-panel adm-preview">
    <h3><Calculator size={18}/>Live preview sandbox</h3>
    <p>{service.name}</p>
    <div className="adm-preview-grid">
      <Num label={service.quantityLabel || 'Quantity'} value={selection.quantity} onChange={quantity=>patch({quantity})} integer min={1}/>
      {factors.map(({label},i)=><Num key={i} label={label} value={multipliers[i]} integer min={1}
        onChange={v=>patch({factors:multipliers.map((n,j)=>i===j?v:n)})}/>)}
      {sheet && <label>Size<select value={selection.size} onChange={e=>{
        const size=e.target.value;
        const [width,height]=sizes[size]??[selection.width,selection.height];
        patch({size,width,height});
      }}>{[...Object.keys(sizes),'Custom'].map(s=><option key={s}>{s}</option>)}</select></label>}
      {!fixed && (!sheet || selection.size==='Custom') && <>
        <Num label={(service.widthLabel||'Width')+' ('+unit+')'} min={sheet?25:unit==='m'?0.1:0.25} value={selection.width} onChange={width=>patch({width})}/>
        <Num label={(service.heightLabel||'Height')+' ('+unit+')'} min={sheet?25:unit==='m'?0.1:0.25} value={selection.height} onChange={height=>patch({height})}/>
      </>}
    </div>
    {factors.length>0 && units>0 && <p className="adm-units">{[selection.quantity,...multipliers].map(money).join(' × ')} = {money(units)} · {unitName(service)} count</p>}
    {!fixed && materials.length>0 && <label>Material<select value={config.material} onChange={e=>patch({material:e.target.value})}>
      {materials.map(m=><option value={m.id} key={m.id}>{m.name}</option>)}
    </select></label>}
    {sheet && <label className="adm-check"><input type="checkbox" checked={selection.double} onChange={e=>patch({double:e.target.checked})}/>Double-sided</label>}
    {addons.map(a=><label className="adm-check" key={a.id}><input type="checkbox" checked={config.addons.includes(a.id)}
      onChange={e=>patch({addons:e.target.checked?[...config.addons,a.id]:config.addons.filter(id=>id!==a.id)})}/>{a.name}</label>)}
    <div className="adm-total" aria-live="polite">
      {!service.active || quote.error || !Number.isFinite(quote.total)
        ? <p>{!service.active?'Activate this service to preview it.':quote.error||'Check the draft inputs.'}</p>
        : <>
          <span>{quote.process}</span><p>{quote.usage}</p>
          {[['Base',quote.base],['Extras',quote.extras],['Design',quote.design],['Tax',quote.tax]].map(([name,cost])=>
            <div key={name}>{name}<span>{money(Number(cost))}</span></div>)}
          <div className="adm-price">Total<strong>PKR {money(quote.total)}</strong></div>
          <div>Per {unitName(service)}<span>PKR {money(quote.unit)}</span></div>
        </>}
    </div>
  </aside>;
}

export default function Admin({card,publish}:{card:Card;publish:(card:Card)=>void}) {
  const [draft,setDraft] = useState(card);
  const [chosen,setChosen] = useState(card.services[0].id);
  const [tab,setTab] = useState<typeof tabs[number]>('Services');
  const [percent,setPercent] = useState(0);
  const [notice,setNotice] = useState('');
  const [errors,setErrors] = useState<string[]>([]);
  const service = draft.services.find(s=>s.id===chosen)??draft.services[0];
  const update = (patch:Partial<Card>)=>{
    setDraft({...draft,...patch}); setErrors([]); setNotice('');
  };
  const edit = (patch:Partial<Service>)=>update({services:draft.services.map(s=>s.id===service.id?{...s,...patch}:s)});
  const changeMaterial = (id:string,patch:Partial<Material>)=>edit({materials:service.materials.map(m=>m.id===id?{...m,...patch}:m)});
  const changeTier = (id:string,patch:Partial<Tier>)=>edit({tiers:service.tiers.map(t=>t.id===id?{...t,...patch}:t)});
  const changeAddon = (id:string,patch:Partial<Addon>)=>edit({addons:service.addons.map(a=>a.id===id?{...a,...patch}:a)});
  const add = ()=>{
    const blank={id:uid(),active:true};
    if(tab==='Services'){
      const newService:Service={...blank,name:'New service',pricingModel:'SHEET_BASED',waste:0,moq:1,materials:[],tiers:[],addons:[]};
      update({services:[...draft.services,newService]});
      setChosen(newService.id); setPercent(0);
    } else if(tab==='Materials'){
      edit({materials:[...service.materials,{...blank,name:'New material',cost:0,markup:0}]});
    } else if(tab==='Volume tiers'){
      edit({tiers:[...service.tiers,{...blank,name:'New slab',min:Math.max(0,...service.tiers.map(t=>t.min))+1,setup:0,rate:0,discount:0}]});
    } else {
      edit({addons:[...service.addons,{...blank,name:'New add-on',cost:0,per:'piece'}]});
    }
  };
  const commit = ()=>{
    try {
      const current=JSON.parse(localStorage.getItem('stateart-demo-v2')||'null');
      if(current && current.version!==card.version){setErrors(['Another tab changed the preview rates. Reload before publishing.']);return;}
    } catch { /* Storage is optional in the standalone demo. */ }
    const problems=validateCard(draft);
    if(problems.length){setErrors(problems);setNotice('');return;}
    const next={...draft,version:card.version+1};
    publish(next);setDraft(next);setErrors([]);setNotice('Version '+next.version+' published to the calculator preview.');
  };
  const activeMaterials=service.materials.filter(m=>m.active);
  const adjust=(cost:number)=>Math.round(cost*(100+percent))/100;
  const validChange=Number.isFinite(percent)&&percent!==0&&percent>-100&&activeMaterials.every(m=>adjust(m.cost)>0&&adjust(m.cost)<=10_000_000);
  const basis=rateBasis(service);
  const fixed=service.pricingModel==='FIXED_DESIGN';
  const area=service.pricingModel==='AREA_BASED';
  const groups=groupServices(draft.services);
  const parts = [
    {name:tabs[1], rows:service.materials},
    {name:tabs[2], rows:service.tiers},
    {name:tabs[3], rows:service.addons}
  ];
  return <div className="admin">
    <div className="adm-top">
      <div><h2>Rate card</h2><p>Sample rates · Version {card.version} · Publishing changes this browser only. Use fictional costs.</p></div>
      <button className="adm-btn primary" onClick={commit} disabled={draft===card}><Upload size={16}/>Publish to preview</button>
    </div>
    {notice && <div className="adm-notice" role="status"><Check size={16}/>{notice}</div>}
    {errors.length>0 && <div className="adm-errors" role="alert"><strong>Check the draft before publishing</strong><ul>{errors.map((error,i)=><li key={i}>{error}</li>)}</ul></div>}
    <div className="adm-panel adm-toolbar">
      <label>Service<select value={service.id} onChange={e=>{setChosen(e.target.value);setPercent(0);}}>
        {groups.map(([group,rows])=><optgroup key={group} label={group}>
          {rows.map(s=><option key={s.id} value={s.id}>{s.id==='cards'?'Printing · ':''}{s.name||'Untitled'}{s.active?'':' (inactive)'}</option>)}
        </optgroup>)}
      </select></label>
      <Num label="Tax (%)" value={draft.tax} onChange={tax=>update({tax})}/>
      <Num label="Validity (days)" value={draft.validDays} onChange={validDays=>update({validDays})} integer min={1}/>
    </div>
    <div className="adm-layout">
      <div className="adm-panel adm-editor">
        <nav aria-label="Rate card sections">{tabs.map(t=><button key={t} aria-pressed={t===tab} onClick={()=>setTab(t)}>{t}</button>)}</nav>
        <div className="adm-head"><h3>{tab}</h3>{!(tab==='Materials'&&fixed)&&<button className="adm-btn" onClick={add}><Plus size={16}/>Add {tab.slice(0,-1).toLowerCase()}</button>}</div>
        {tab==='Services' && <>
          <p>Select a service above to edit its rates. Tax and quote validity apply to the whole card.</p>
          <Row item={service} change={edit}>
            <label className="adm-name">Pricing model<select value={service.pricingModel} onChange={e=>edit({pricingModel:e.target.value as PricingModel})}>
              {Object.entries(models).map(([id,name])=><option key={id} value={id}>{name}</option>)}
            </select></label>
            <Num label="Minimum order" value={service.moq} onChange={moq=>edit({moq})} integer min={1}/>
            {!fixed && <Num label="Waste (%)" value={service.waste} onChange={waste=>edit({waste})}/>}
          </Row>
          <div className="adm-basis">
            <span>Billing unit <strong>{unitName(service)}</strong></span>
            <span>Rate per <strong>{service.pricingModel==='SHEET_BASED'?'1,000 parent sheets':basis}</strong></span>
          </div>
          <div className="adm-summary">{parts.filter(p=>!fixed||p.name!=='Materials').map(({name,rows})=>
            <button key={name} onClick={()=>setTab(name)}>
              <strong>{name}<ArrowRight size={15}/></strong>
              <span>{rows.filter(row=>row.active).length} of {rows.length} active</span>
            </button>)}</div>
        </>}
        {tab==='Materials' && fixed && <p>This service is priced per {unitName(service)}. Edit its setup fee and rate under Volume tiers.</p>}
        {tab==='Materials' && !fixed && <>
          {service.materials.map(m=><Row key={m.id} item={m} change={v=>changeMaterial(m.id,v)}>
            <Num label={'PKR / '+basis} value={m.cost} onChange={cost=>changeMaterial(m.id,{cost})}/>
            <Num label="Markup (%)" value={m.markup} onChange={markup=>changeMaterial(m.id,{markup})}/>
          </Row>)}
          {activeMaterials.length>0 ? <div className="adm-bulk">
            <h3>Adjust material costs</h3><p>Applies only to active materials for {service.name}. Use a negative percentage to reduce costs.</p>
            <div className="adm-head">
              <Num label="Change (%)" value={percent} min={-99.99} onChange={setPercent}/>
              <button className="adm-btn" disabled={!validChange} onClick={()=>{
                edit({materials:service.materials.map(m=>m.active?{...m,cost:adjust(m.cost)}:m)});setPercent(0);
              }}>Apply to draft</button>
            </div>
            {validChange && activeMaterials.map(m=><div className="adm-impact" key={m.id}>{m.name}<span>PKR {m.cost} <ArrowRight size={14}/> {adjust(m.cost)}</span></div>)}
          </div>:<p>No active materials for this service.</p>}
        </>}
        {tab==='Volume tiers' && <>
          {service.pricingModel==='SHEET_BASED' && <p>The estimate uses the lowest eligible press cost, including setup and discounts. Earlier options remain available at higher quantities.</p>}
          <p>Each tier starts at its minimum quantity{service.factors?.length?' after applying all quantity multipliers':''}. Rates are in PKR per {service.pricingModel==='SHEET_BASED'?'1,000 double-sided parent sheets (23 × 36 inches)':basis}.</p>
          {service.tiers.map(t=><Row key={t.id} item={t} change={v=>changeTier(t.id,v)}>
            <Num label="From" value={t.min} integer min={1} onChange={min=>changeTier(t.id,{min})}/>
            <Num label="Setup" value={t.setup} onChange={setup=>changeTier(t.id,{setup})}/>
            <Num label="Rate" value={t.rate} onChange={rate=>changeTier(t.id,{rate})}/>
            <Num label="Discount %" value={t.discount} onChange={discount=>changeTier(t.id,{discount})}/>
          </Row>)}
        </>}
        {tab==='Add-ons' && <>
          {service.addons.length===0 && <p>No add-ons yet.</p>}
          {service.addons.map(a=><Row key={a.id} item={a} change={v=>changeAddon(a.id,v)}>
            <Num label="Cost (PKR)" value={a.cost} onChange={cost=>changeAddon(a.id,{cost})}/>
            <label>Per<select value={a.per} onChange={e=>changeAddon(a.id,{per:e.target.value as Addon['per']})}>
              <option value="piece">{unitName(service)}</option><option value="job">Job</option>{((area&&service.dimensionUnit!=='m')||a.per==='sqft') && <option value="sqft">Square foot</option>}
            </select></label>
          </Row>)}
        </>}
      </div>
      <Preview key={service.id+service.pricingModel} service={service} draft={draft}/>
    </div>
  </div>;
}
