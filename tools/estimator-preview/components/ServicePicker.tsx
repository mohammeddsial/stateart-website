'use client';
import {useState,useRef} from 'react';
import {Check,Search,X,ArrowRight,Monitor,PanelsTopLeft,Box,MapPinned,PanelTop,Car,Store,HardHat,Drama,Landmark,Hammer,Armchair,Building2,Shapes,Sparkles,Gift,PenTool,Medal,BookOpen,Trophy,Lightbulb,Flag,SwatchBook} from 'lucide-react';
import PrintArt from './PrintArt';
import type {Service} from '../lib/types';

const icons:Record<string,typeof Monitor>={smd:Monitor,signage:PanelsTopLeft,'3d-sign-boards':Box,'outdoor-advertising':MapPinned,'billboard-advertising':PanelTop,'vehicle-branding':Car,'retail-branding':Store,'project-execution':HardHat,'events-stages':Drama,'exhibition-stands':Landmark,'exhibition-stall-fabrication':Hammer,'interiors-fit-outs':Armchair,'architectural-models':Building2,'sculptures-monuments':Shapes,'festive-decor':Sparkles,'corporate-gifts':Gift,'custom-calligraphy':PenTool,medals:Medal,albums:BookOpen,trophies:Trophy,lights:Lightbulb,flags:Flag};
const aliases:Record<string,string>={printing:'flyer brochure stationery business cards',flex:'banners vinyl',smd:'led display',branding:'graphic design logo',packaging:'carton box boxes'};
type Option=Pick<Service,'id'|'name'|'group'>;
const category=(s:Option)=>s.group||'Other services';
export function ServicePicker<T extends Option>({services,current,choose}:{services:T[];current:T;choose:(s:T)=>void}){
 const modal=useRef<HTMLDialogElement>(null);
 const [term,search]=useState('');
 const print=services.filter(s=>['printing','cards'].includes(s.id));
 const list=services.filter(s=>s.id!=='cards'||print.length===1);
 const active=current.id==='cards'&&print.length>1?'printing':current.id;
 const group=category(list.find(s=>s.id===active)??current);
 const categories=[...new Set(list.map(category))];
 function select(s:T){choose(s);modal.current?.close();search('')}
 const found=list.filter(s=>[s.name,s.id,aliases[s.id],category(s)].join(' ').toLowerCase().includes(term.trim().toLowerCase()));
 return <>
 <div className="browse"><span>{group}</span><button onClick={()=>{search('');modal.current?.showModal();modal.current?.querySelector('input')?.focus()}}><Search size={16}/> Browse all {list.length} services</button></div>
 <div className="services">{list.filter(s=>category(s)===group).map(s=>{
    const Icon=icons[s.id]??SwatchBook;
    return <button className="service" key={s.id} aria-pressed={s.id===active} onClick={()=>select(s)}>
     {s.id===active&&<b><Check size={12} strokeWidth={3}/></b>}
     {['printing','flex','branding','packaging','cards'].includes(s.id)?<PrintArt id={s.id==='flex'?'banners':s.id==='branding'?'design':s.id}/>:<span className="service-icon"><Icon size={32} strokeWidth={1.6}/></span>}
     <span>{s.name}</span>
    </button>
 })}</div>
 {active==='printing'&&print.length>1&&<fieldset className="mt-4"><legend>Print product</legend><div className="sides">{print.map(s=><button key={s.id} aria-pressed={s.id===current.id} onClick={()=>select(s)}>{s.id==='cards'?'Business cards':'Flyers & brochures'}</button>)}</div></fieldset>}
 <dialog className="directory" ref={modal} aria-labelledby="directory-title">
 <div className="flex items-center justify-between gap-2"><h2 id="directory-title">All services</h2><button onClick={()=>modal.current?.close()} aria-label="Close services"><X/></button></div>
 <input type="search" aria-label="Search services" value={term} placeholder="Search for a service or product" onChange={e=>search(e.target.value)}/>
 <div className="directory-list">{categories.map(g=>{
   const rows=found.filter(s=>category(s)===g);
   if(!rows.length)return null;
   return <section key={g}><h3>{g}</h3>{rows.map(s=><button key={s.id} data-id={s.id} aria-pressed={s.id===active} onClick={()=>select(s)}>{s.name}{active===s.id?<Check size={16}/>:<ArrowRight size={14}/>}</button>)}</section>
 })}{!found.length&&<p role="status">No service matches. Try a shorter name.</p>}</div>
 </dialog></>
}
