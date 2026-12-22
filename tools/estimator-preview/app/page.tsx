'use client';
import {useEffect} from 'react';
import {handoff} from '../lib/handoff';
import seed from '../lib/mock-card.json';
import {calculateQuote,defaults} from '../lib/calculateQuote';
import type {Card,Selection} from '../lib/types';

const base=seed as Card;
const canonical=(id:string)=>id==='flyers'?'printing':id==='banners'?'flex':id==='design'?'branding':id;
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

// Only old bookmarks and installed previews reach this page. Validate legacy
// specifications before converting them, and never forward arbitrary URLs.
function destination(){
  const x=loadShared(base);
  if(x){
    const s=base.services.find(t=>t.id===x.service)!;
    const stock=s.materials.find(m=>m.id===x.material);
    const description=[s.name,x.quantity,stock?.name,...s.addons.filter(a=>x.addons.includes(a.id)).map(a=>a.name)]
      .filter(Boolean).join(' · ');
    const link=handoff(s,x,calculateQuote(base,x),description);
    if(link)return link.official;
  }
  const current=new URL(location.href);
  const url=new URL('/calculator/',location.origin);
  const tab=canonical(current.searchParams.get('tab')??'printing');
  if(base.services.some(s=>s.id===tab))url.searchParams.set('tab',tab==='cards'?'printing':tab);
  const product=tab==='cards'?'business-card':current.searchParams.get('product');
  if(product&&/^[a-z0-9-]+$/.test(product))url.searchParams.set('product',product);
  if(/^#wa=[a-f0-9]{32}$/.test(current.hash))url.hash=current.hash;
  return url.href;
}
export default function LegacyLink(){
  useEffect(()=>{location.replace(destination())},[]);
  return <main className="tool-width">
    <h1>Stateart Smart Estimator</h1>
    <a href="/calculator/">Open Smart Estimator</a>
  </main>;
}
