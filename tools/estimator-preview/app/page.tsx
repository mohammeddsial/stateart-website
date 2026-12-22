'use client';

import {useEffect,useRef,useState} from 'react';
import {ArrowUpRight, Check, ChevronDown, Download, FileText, Link2, MessageCircle, Minus, Plus, RotateCcw, SlidersHorizontal, X, TrendingDown} from 'lucide-react';
import {ServicePicker} from '../components/ServicePicker';
import Admin from '../components/Admin';
import seed from '../lib/mock-card.json';
import {calculateQuote, defaults, validateCard, totalUnits} from '../lib/calculateQuote';
import type {Card,Selection,Service} from '../lib/types';

const base=seed as Card, key='stateart-demo-v2';
const canonical=(id:string)=>id==='flyers'?'printing':id==='banners'?'flex':id==='design'?'branding':id;
function localCard(){
  try {
    const current=JSON.parse(localStorage.getItem(key)||'null');
    if(current&&!validateCard(current).length)return current as Card;
    const old=JSON.parse(localStorage.getItem('stateart-demo-v1')||'null') as Card|null;
    if(!old||validateCard(old).length)return base;
    const upgraded={...old,services:base.services.map(s=>{
      const previous=old.services.find(t=>canonical(t.id)===s.id);
      if(!previous||previous.pricingModel!==s.pricingModel)return s;
      return {...s,active:previous.active,moq:previous.moq,waste:previous.waste,materials:previous.materials,tiers:previous.tiers,addons:previous.addons};
    }).concat(old.services.filter(t=>!base.services.some(s=>s.id===canonical(t.id))))};
    return validateCard(upgraded).length?base:upgraded;
  }catch{return base}
}
const num=(n:number)=>n.toLocaleString('en-US');
const rs=(n:number)=>'Rs. '+n.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
const sizes:Record<string,[number,number]>={A4:[210,297],A5:[148,210],A6:[105,148],DL:[99,210],Card:[89,51]};

function Step({n,title,children}:{n:string;title:string;children:React.ReactNode}){
 return <section className="step"><h2><span>{n}</span>{title}</h2>{children}</section>
}
function loadShared(card:Card):Selection|undefined{
 try{
 const h=new URLSearchParams(location.hash.slice(1)).get('spec');
 if(!h||h.length>1600)return;
 const data=JSON.parse(h);
 if(typeof data?.service!=='string')return;
 data.service=canonical(data.service);
 const s=card.services.find(t=>t.active&&t.id===data.service);
 if(!s||typeof data.double!=='boolean'||!Array.isArray(data.addons)||!data.addons.every((a:unknown)=>typeof a==='string'))return;
 const x=defaults(s);
 if(!Object.hasOwn(data,'factors'))data.factors=x.factors;
 if(!Array.isArray(data.factors)||data.factors.some((v:unknown)=>!Number.isSafeInteger(v)))return;
 if(s.pricingModel!=='SHEET_BASED'&&data.size!==x.size)return;
 for(const k of Object.keys(x) as (keyof Selection)[]) if(typeof x[k]!==typeof data[k])return;
 const clean=Object.fromEntries(Object.keys(x).map(k=>[k,data[k]])) as Selection;
 if(!calculateQuote(card,clean).error)return clean;
 }catch{}
}
export default function Home(){
 const [card,setCard]=useState<Card>(base);
 const [x,set]=useState(()=>defaults(base.services[0]));
 const [admin,showAdmin]=useState(false),[ready,mount]=useState(false);
 const [notice,say]=useState(''),[open,expand]=useState(false),[busy,setBusy]=useState(false);
 const dialog=useRef<HTMLDialogElement>(null);
 const [pdfError,fail]=useState('');
 const [link,setLink]=useState('');
 useEffect(()=>{
   const live=localCard();
   function restore(){
     const spec=loadShared(live);
     const target=canonical(new URLSearchParams(location.search).get('tab')||'');
     const requested=live.services.find(s=>s.active&&s.id===target);
     set(spec??defaults(requested??live.services.find(s=>s.active)!));
     if(location.hash.startsWith('#spec='))say(spec?'Shared specifications loaded at current preview rates.':'These options are unavailable. Showing the default configuration.');
   }
   setCard(live);restore();mount(true);
   const refresh=()=>{if(location.hash.startsWith('#spec=')) location.reload()};
   const sync=(e:StorageEvent)=>{if(e.key===key)say('Preview rates changed in another tab. Reload to use the latest version.')};
   window.addEventListener('hashchange',refresh);window.addEventListener('storage',sync);
   return ()=>{window.removeEventListener('hashchange',refresh);window.removeEventListener('storage',sync)};
 },[]);
 function publish(next:Card){
   try{localStorage.setItem(key,JSON.stringify(next))}catch{say('Storage unavailable. Changes last until you reload.')}
   setCard(next);
   if(calculateQuote(next,x).error)set(defaults(next.services.find(s=>s.active)!));
 }
 const services=card.services.filter(s=>s.active);
 const s=services.find(s=>s.id===x.service)??services[0];
 const stock=s.materials.find(m=>m.id===x.material);
 const sheet=s.pricingModel==='SHEET_BASED', area=s.pricingModel==='AREA_BASED', fixed=!sheet&&!area;
 const extras=s.addons.filter(a=>a.active);
 const chosen=extras.filter(a=>x.addons.includes(a.id)).map(a=>a.name);
 const unit=sheet?'mm':s.dimensionUnit??'ft';
 const per=s.unitLabel??(fixed?'item':'piece');
 const factorRows=(s.factors??[]).map((f,i)=>[f.label,num(x.factors?.[i]??0)]);
 const quantityLabel=s.quantityLabel??'Quantity';
 const canonicalTab=s.id==='cards'?'printing':s.id;
 const official=base.services.some(t=>t.id===canonicalTab)?'/calculator/?tab='+canonicalTab+(s.id==='cards'?'&product=business-card':''):'';
 const dimension=x.size==='Custom'?x.width+' × '+x.height+' '+unit:x.size;
 const result=calculateQuote(card,x);
 const {total,nudge,error}=result;
 const quantities=sheet?[500,1000,5000]:s.moq>1?[s.moq,s.moq*2,s.moq*5]:[1,2,5,10];
 function update(changes:Partial<Selection>){set({...x,...changes});say('');setLink('')}
 function choose(service:Service){
   set(defaults(service));say('');setLink('');
   const url=new URL(location.href);
   url.hash='';url.searchParams.set('tab',service.id);
   history.replaceState(history.state,'',url);
 }
 const description=[s.id==='printing'?'Printing (flyers / brochures)':s.name,quantityLabel+' '+num(x.quantity),...factorRows.map(row=>row.join(' ')),!fixed&&dimension,stock?.name,sheet&&(x.double?'Double-sided':'Single-sided'),...chosen].filter(Boolean).join(' • ');
 const help='https://wa.me/923117778601?text='+encodeURIComponent('Please review my project request. '+description);
 async function share(){
   const url=location.origin+location.pathname+'#spec='+encodeURIComponent(JSON.stringify(x));
   try{await navigator.clipboard.writeText(url);say('Configuration link copied. Prices recalculate when opened.')}catch{setLink(url)}
 }
 function requestPDF(){fail('');dialog.current?.showModal()}
 return <>
 <header className="top"><div className="shell flex items-center justify-between gap-3">
 <img src="/estimator-preview/wordmark.svg" alt="Stateart" width="146" height="29"/>
 <nav aria-label="Preview pages" className="flex gap-1">{['Estimator','Rate manager'].map((title,i)=><button key={title} aria-pressed={admin===!!i} onClick={()=>{showAdmin(!!i);say('');expand(false);window.scrollTo(0,0)}}>{i?<SlidersHorizontal size={16}/>:<FileText size={16}/>}{title}</button>)}</nav>
 <a className="help" href={help} target="_blank" rel="noreferrer" aria-label="Get help on WhatsApp"><MessageCircle size={18}/><span>WhatsApp</span><ArrowUpRight size={14}/></a>
 </div></header>
 {notice&&<div className="shell note flex items-center justify-between gap-3" role="status">{notice}<button aria-label="Dismiss message" onClick={()=>say('')}><X size={18}/></button></div>}
 <main className="shell" hidden={admin}>
 <div className="intro flex items-center justify-between gap-3"><div><h1>Print &amp; design estimator</h1><p>Configure your project and see the price update as you go.</p></div>
 <span className="tag">Sample rates · v{card.version}</span></div>
 <div className="workspace">
 <div className="options">
 <Step n="01" title="Choose a service">
 <ServicePicker current={s} services={services} choose={choose}/>
 </Step>
 <Step n="02" title={fixed?'Project quantities':'Size & quantity'}>
 <div className="sizes">
 {sheet&&<label> {s.id==='packaging'?'Flat dieline size':'Finished size'}
 <select value={x.size} onChange={e=>{const k=e.target.value;const [width,height]=sizes[k]??[x.width,x.height];update({size:k,width,height})}}>
 {(s.id==='cards'?['Card']:s.id==='packaging'?[]:['A4','A5','A6','DL']).map(k=><option key={k} value={k}>{k} · {sizes[k].join(' × ')} mm</option>)}<option value="Custom">Custom dimensions</option></select></label>}
 <div className="qty"><label htmlFor="qty">{quantityLabel} <small>Min. {num(s.moq)}</small></label>
 <div className="flex items-center flex-wrap gap-2"><div className="counter flex items-center">
 <button aria-label="Decrease quantity" disabled={x.quantity<=s.moq} onClick={()=>update({quantity:x.quantity-1})}><Minus size={15}/></button>
 <input id="qty" inputMode="numeric" type="number" min={s.moq} max="1000000" value={x.quantity||''} onChange={e=>update({quantity:Number(e.target.value)})}/>
 <button aria-label="Increase quantity" onClick={()=>update({quantity:x.quantity+1})}><Plus size={15}/></button></div>
 {quantities.filter(q=>q>=s.moq).map(q=><button className="pill" key={q} aria-pressed={x.quantity===q} onClick={()=>update({quantity:q})}>{num(q)}</button>)}</div></div></div>
 {!fixed&&x.size==='Custom'&&<div className="grid grid-cols-2 gap-4 mt-4">{(['width','height'] as const).map(k=><label key={k}>{k==='width'?(s.widthLabel??'Width'):(s.heightLabel??'Height')} ({unit})<input type="number" min="0" step="0.01" value={x[k]||''} onChange={e=>update({[k]:Number(e.target.value)})}/></label>)}</div>}
 {!!s.factors?.length&&<div className="grid grid-cols-2 gap-4 mt-4">{s.factors.map((f,i)=><label key={f.label}>{f.label}<input type="number" min="1" step="1" value={x.factors?.[i]||''} onChange={e=>update({factors:x.factors?.map((v,j)=>i===j?Number(e.target.value):v)})}/></label>)}</div>}
 {nudge&&<button onClick={()=>update({quantity:nudge.quantity})} className="nudge"><TrendingDown size={18}/>Choose {num(nudge.quantity)} for {rs(nudge.unit)} each instead of {rs(result.unit)} · {rs(nudge.total)} total <ArrowUpRight size={15}/></button>}
 </Step>
 {!fixed&&<Step n="03" title={area?'Material & production':'Paper & printing'}>
 <fieldset><legend>{area?'Material':'Paper stock'}</legend><div className="stocks">
 {s.materials.filter(m=>m.active).map(m=><label key={m.id} className="choice"><input type="radio" name="material" checked={x.material===m.id} onChange={()=>update({material:m.id})}/><span>{m.name}</span></label>)}</div></fieldset>
 {sheet&&<fieldset className="mt-5"><legend>Colour printing</legend><div className="sides">{[false,true].map(v=><button key={String(v)} aria-pressed={x.double===v} onClick={()=>update({double:v})}>{v?'Double-sided (4+4)':'Single-sided (4+0)'}</button>)}</div></fieldset>}
 </Step>}
 {!!extras.length&&<Step n={fixed?'03':'04'} title={fixed?'Project options':'Finishing & add-ons'}><div className="addons">{extras.map(a=><label key={a.id} className="choice"><input type="checkbox" checked={x.addons.includes(a.id)} onChange={e=>update({addons:e.target.checked?[...x.addons,a.id]:x.addons.filter(k=>k!==a.id)})}/><span>{a.name}</span><small>+ {rs(a.cost)} / {a.per==='job'?'job':a.per==='sqft'?'ft²':per}</small></label>)}</div></Step>}
 <button className="reset" onClick={()=>choose(s)}><RotateCcw size={15}/> Reset specifications</button>
 </div>
 <aside className={'estimate '+(open?'expanded':'')} aria-label="Estimate summary">
 <button className="drawer" aria-expanded={open} onClick={()=>expand(!open)}><span>{open?'Hide breakdown':'View estimate'}<ChevronDown size={17}/></span><strong>{error?'Review inputs':rs(total)}</strong></button>
 <div className="receipt"><div className="inkbar"/><div className="billHead flex items-center justify-between"><h2>Live estimate</h2><span>PKR</span></div>
 <div className="specs">
 {[['Service',s.id==='printing'?'Flyers & brochures':s.name],[quantityLabel,num(x.quantity)],...factorRows,...(factorRows.length?[['Total units',num(totalUnits(x))]]:[]),...(area&&!error?[['Area',result.usage]]:[]),...(!fixed?[['Size',dimension],['Material',stock?.name]]:[]),...(sheet?[['Print',x.double?'Double-sided · 4+4':'Single-sided · 4+0']]:[]),['Extras',chosen.join(', ')||'None']].map(([k,v])=><div className="line" key={k}><span>{k}</span><strong>{v}</strong></div>)}</div>
 {error?<p role="alert" className="problem">{error}</p>:<>
 <div className="breakdown">{[[fixed?'Base price':area?'Production & material':'Printing & paper',result.base],['Add-ons',result.extras],...(!fixed?[['Design / pre-press',result.design]]:[]),['Tax ('+card.tax+'%)',result.tax]].map(([k,v])=><div className="line" key={k}><span>{k}</span><strong>{rs(Number(v))}</strong></div>)}</div>
 <div className="total" aria-live="polite"><p>Total estimate</p><h3>{rs(total)}</h3><span>{rs(result.unit)} per {per}</span></div></>}
 <button className="primary" disabled={!!error} onClick={requestPDF}><Download size={18}/>Download PDF Quote</button>
 <div className="links"><button disabled={!!error} onClick={share}><Link2 size={16}/>Share link</button><a href={help} target="_blank" rel="noreferrer">Request order<ArrowUpRight size={16}/></a></div>
 {link&&<input aria-label="Copy this configuration link" readOnly value={link} onFocus={e=>e.target.select()}/>}
 {official&&<a className="official" href={official}>Open the official calculator <ArrowUpRight size={14}/></a>}
 <p className="fine">Sample pricing · {card.validDays}-day example validity<br/>Final price subject to production review.</p>
 </div></aside></div>
 {error&&<div className="mobileError" role="alert">{error}</div>}
 </main>
 <div hidden={!admin}>{ready&&<Admin card={card} publish={publish}/>}</div>
 <dialog ref={dialog} aria-labelledby="pdf-heading">
 <form onSubmit={async e=>{e.preventDefault();const form=e.currentTarget;const data=new FormData(form);const contact=String(data.get('contact')).trim();const name=String(data.get('name')).trim();
 if(!name||!(/^\S+@\S+\.\S+$/.test(contact)||/^\+?[\d ()-]{7,25}$/.test(contact)&&contact.replace(/\D/g,'').length>=7)){fail('Enter a name and valid email or WhatsApp number.');return}
 setBusy(true);try{const {downloadQuote}=await import('../lib/pdf');await downloadQuote(card,x,result,{name,contact});form.reset();dialog.current?.close()}catch{fail('PDF generation failed. Please retry.')}finally{setBusy(false)}}}>
 <div className="flex items-center justify-between"><h2 id="pdf-heading">Your PDF quote</h2><button aria-label="Close dialog" type="button" onClick={()=>dialog.current?.close()}><X/></button></div>
 <p className="my-4">Your details appear on the sample PDF only. They stay on this device.</p>
 <label>Your name<input name="name" required maxLength={70} autoComplete="name"/></label>
 <label>WhatsApp or email<input name="contact" required maxLength={110}/></label>
 {pdfError&&<p role="alert" className="problem">{pdfError}</p>}
 <button className="primary mt-5" disabled={busy}>{busy?'Preparing PDF…':'Download PDF Quote'}<Download size={18}/></button>
 </form></dialog></>
}
