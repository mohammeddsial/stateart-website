'use client';
import {useLayoutEffect, useRef, useState, type ReactNode} from 'react';
import {createRoot} from 'react-dom/client';
import {ToolHeader, ToolIntro, ToolFooter} from '../components/ToolLayout';
import {ServicePicker} from '../components/ServicePicker';
import {connectCalculator} from './engine';
import {emptyChoices,labels,type Choices,type Locale} from './sample';
import {ProductionOptions,describe,prepareSpecs} from './ProductionOptions';
import catalogue from '../lib/mock-card.json';
type SiteService={id:string;name:string;ur:string;media:boolean};
const pages:SiteService[]=JSON.parse(document.getElementById('sa-service-pages')?.textContent||'[]');
const extraServices=pages.filter(page=>!catalogue.services.some(s=>s.id===page.id));
const builtins=catalogue.services.filter(s=>s.id!=='cards').map(({id,name,group})=>({id,name,group}));
const services=[...builtins,...extraServices.map(({id,name,media})=>({id,name,group:media?'Media & campaigns':'Other services'}))];
import '../components/tools.css';
import './calculator.css';
import '../../../assets/css/stateart-apps.css';

const source=document.querySelector<HTMLTemplateElement>('#calculator-copy')!.content;
const copy=Object.fromEntries(Array.from(source.querySelectorAll<HTMLElement>('[data-t]'),el=>[el.dataset.t!,el.textContent]));
const embedded=document.documentElement.classList.contains('embedded');

type PaneProps={children:ReactNode;urdu:boolean};
function ProjectCalculator({children,urdu}:PaneProps){
  return (
  <section className="pane" id="project" aria-labelledby="projectTitle">
    <div className="card">
      <div className="project-head">
        <h2 id="projectTitle"></h2>
        <label id="measure"><span data-t="units">{copy.units}</span>
          <select id="unit">
            <option value="ft">{urdu?'فٹ':'ft'}</option><option value="m">{urdu?'میٹر':'m'}</option>
            <option value="cm">{urdu?'سینٹی میٹر':'cm'}</option><option value="in">{urdu?'انچ':'in'}</option>
          </select>
        </label>
      </div>
      <form id="projectFields"></form>
      {children}
      <p className="rate-hint" id="projectRateHint" role="status" hidden></p>
    </div>
    <div aria-live="polite">
      <p id="plannerHint"></p>
      <div className="card res" id="projectResult" hidden>
        <h2 id="resultLabel"></h2>
        <div className="big" id="totalValue"></div>
        <div className="sub" id="breakdown"></div>
        <p id="estimateCost"></p>
        <p className="note" id="resultNote"></p>
      </div>
    </div>
  </section>
  );
}

// Keep each original in its own picker. Only a quotation request may transfer it.
function ArtworkPreview({screen=false,locale}:{screen?:boolean;locale:Locale}){
  const t=labels(locale);
  const id=screen?'sArtwork':'fArtwork';
  const button=useRef<HTMLButtonElement>(null);
  const picker=useRef<HTMLInputElement>(null);
  const [file,setFile]=useState<File|null>(null);
  const [src,setSrc]=useState('');
  const [error,setError]=useState<'format'|'size'|null>(null);
  useLayoutEffect(()=>{
    setSrc('');
    if(!file)return;
    const url=URL.createObjectURL(file);
    const image=new Image();
    image.onload=()=>setSrc(url);
    image.onerror=()=>{if(picker.current)picker.current.value='';setError('format');setFile(null)};
    image.src=url;
    return ()=>{
      image.onload=image.onerror=null;
      URL.revokeObjectURL(url);
    };
  },[file]);
  const add=t('Preview your design','Apna design dekhein','اپنا ڈیزائن دیکھیں');
  const replace=t('Change design','Design badlein','ڈیزائن بدلیں');
  return <div className="artwork">
    <div className={'preview'+(src?' has-art':'')}>
      <div className={screen?'screen':'panel'} id={screen?'sPrev':'fPrev'} aria-hidden={src?true:undefined}/>
      {src && <img className={screen?'art-screen':'art-flex'} src={src}
        alt={t('Your design at the selected proportions','Chunay huay size mein aap ka design','منتخب سائز کے مطابق آپ کا ڈیزائن')}/>}
    </div>
    <div className="art-controls">
      <input hidden type="file" id={id} ref={picker} accept="image/jpeg,image/png,image/webp"
        aria-label={add} onChange={e=>{
          const chosen=e.currentTarget.files?.[0];
          if(!chosen)return;
          if(!['image/jpeg','image/png','image/webp'].includes(chosen.type)||!chosen.size||chosen.size>10*1024*1024){
            e.currentTarget.value='';
            setFile(null);
            return setError(chosen.size>10*1024*1024?'size':'format');
          }
          setError(null);
          setFile(chosen);
        }}/>
      <button type="button" ref={button} className="art-choose" aria-describedby={id+'Hint'} onClick={()=>picker.current?.click()}>
        <svg aria-hidden="true" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinejoin="round">
          <rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m3 18 5-5 3 3 5-6 5 6"/>
        </svg>{file?replace:add}
      </button>
      {file && <button type="button" className="art-remove" onClick={()=>{
        if(picker.current)picker.current.value='';
        setFile(null);setError(null);button.current?.focus({preventScroll:true});
      }}>{t('Remove','Hataein','ہٹائیں')}</button>}
    </div>
    <p className="note" id={id+'Hint'}>
      {!file && <><bdi dir="ltr">JPG, PNG, WebP · 10 MB</bdi><br/></>}
      {t('Your design goes to Stateart when you submit the quote request. You can remove it first.',
        'Quotation ki darkhwast bhejne par design Stateart ko milega. Aap pehle isay hata sakte hain.',
        'کوٹیشن کی درخواست بھیجنے پر ڈیزائن اسٹیٹ آرٹ کو ملے گا۔ آپ اسے پہلے ہٹا سکتے ہیں۔')}
    </p>
    {error && <p role="alert">{error==='size'
      ?t('Choose an image up to 10 MB.','10 MB tak ki tasveer chunein.','۱۰ ایم بی تک کی تصویر منتخب کریں۔')
      :t('Choose a valid JPG, PNG or WebP image.','JPG, PNG ya WebP tasveer chunein.','درست JPG، PNG یا WebP تصویر منتخب کریں۔')}</p>}
  </div>;
}

function FlexCalculator({children,urdu,locale}:PaneProps & {locale:Locale}){
  return (
  <section className="pane" id="flex" role="tabpanel" aria-label={urdu?'فلیکس پرنٹنگ':'Flex printing'}>
    <div className="card">
      <h2 data-t="fType">{copy.fType}</h2>
      <div className="types" id="fT" role="group" aria-label={urdu?'فلیکس کی قسم':'Flex type'}></div>
      <h2 data-t="size">{copy.size}</h2>
      <div className="seg" id="fUnit" role="group" aria-label={urdu?'پیمائش کی اکائی':'Unit'}>
        <button type="button" data-u="ft" aria-pressed="true">{urdu?'فٹ':'ft'}</button>
        <button type="button" data-u="in" aria-pressed="false">{urdu?'انچ':'inch'}</button>
        <button type="button" data-u="m" aria-pressed="false">{urdu?'میٹر':'metre'}</button>
      </div>
      <div className="row">
        <label className="f"><span data-t="w">{copy.w}</span><input type="number" inputMode="decimal" id="fW" min="0" step="any" defaultValue="6"/></label>
        <label className="f"><span data-t="h">{copy.h}</span><input type="number" inputMode="decimal" id="fH" min="0" step="any" defaultValue="3"/></label>
      </div>
      <div className="row" style={{marginTop:12}}>
        <label className="f"><span data-t="copies">{copy.copies}</span><input type="number" inputMode="numeric" id="fQ" min="1" step="1" defaultValue="5"/></label>
      </div>
      <div className="chips" id="fPresets">
        <button type="button" className="chip" data-p="6,3,1" data-t="p1">{copy.p1}</button>
        <button type="button" className="chip" data-p="10,4,1" data-t="p2">{copy.p2}</button>
        <button type="button" className="chip" data-p="2.5,6,1" data-t="p3">{copy.p3}</button>
        <button type="button" className="chip" data-p="40,20,1" data-t="p4">{copy.p4}</button>
      </div>
      {children}
    </div>
    <div className="card res" aria-live="polite">
      <h2><span data-t="total">{copy.total}</span> · <span id="fTypeName"></span></h2>
      <div className="big" id="fTot">90<small>sq ft</small></div>
      <div className="sub" id="fSub">5 × 18 sq ft</div>
      <ArtworkPreview locale={locale}/>
      <div className="grid">
        <div className="stat"><b id="fEach">18</b><span data-t="each">{copy.each}</span></div>
        <div className="stat"><b id="fM2">8.36</b><span data-t="m2">{copy.m2}</span></div>
        <div className="stat"><b id="fRun">30 ft</b><span data-t="run">{copy.run}</span></div>
        <div className="stat hl" id="fCostBox"><b id="fCost">—</b><span data-t="cost">{copy.cost}</span></div>
      </div>
      <p className="note" data-t="fNote">{copy.fNote}</p>
    </div>
  </section>
  );
}

function ScreenCalculator({children,urdu,locale}:PaneProps & {locale:Locale}){
  return (
  <section className="pane" id="smd" role="tabpanel" aria-label={urdu?'ایس ایم ڈی اسکرینیں':'SMD screens'}>
    <div className="card">
      <h2 data-t="sModel">{copy.sModel}</h2>
      <div className="types t3" id="sM" role="group" aria-label={urdu?'اسکرین کا ماڈل':'Screen model'}></div>
      <h2 data-t="sSize">{copy.sSize}</h2>
      <div className="seg" id="sUnit" role="group" aria-label={urdu?'پیمائش کی اکائی':'Unit'}>
        <button type="button" data-u="m" aria-pressed="true">{urdu?'میٹر':'metre'}</button>
        <button type="button" data-u="ft" aria-pressed="false">{urdu?'فٹ':'ft'}</button>
      </div>
      <div className="row">
        <label className="f"><span data-t="w">{copy.w}</span><input type="number" inputMode="decimal" id="sW" min="0" step="any" placeholder="4"/></label>
        <label className="f"><span data-t="h">{copy.h}</span><input type="number" inputMode="decimal" id="sH" min="0" step="any" placeholder="2.25"/></label>
      </div>
      <div className="row row3" style={{marginTop:12}}>
        <label className="f"><span data-t="pitch">{copy.pitch}</span>
          <select id="sP"></select></label>
        <label className="f"><span data-t="cab">{copy.cab}</span>
          <select id="sC">
            <option value="auto">{urdu?'خودکار':'Auto'}</option>
            <option value="640x480">640 × 480</option>
            <option value="500x500">500 × 500</option>
            <option value="500x1000">500 × 1000</option>
            <option value="960x960">960 × 960</option>
          </select></label>
        <label className="f"><span data-t="screens">{copy.screens}</span><input type="number" inputMode="numeric" id="sQ" min="1" step="1" defaultValue="1"/></label>
      </div>
      <div className="chips" id="sPresets">
        <button type="button" className="chip" data-p="3,1.5" data-t="q1">{copy.q1}</button>
        <button type="button" className="chip" data-p="4,2.25" data-t="q2">{copy.q2}</button>
        <button type="button" className="chip" data-p="6,3.5" data-t="q3">{copy.q3}</button>
        <button type="button" className="chip" data-p="9.6,5.76" data-t="q4">{copy.q4}</button>
      </div>
      {children}
    </div>
    <p id="sPrompt" role="status" data-t="dimensions">{copy.dimensions}</p>
    <div className="card res" id="sResult" aria-live="polite" hidden>
      <h2><span data-t="build">{copy.build}</span> · <span id="sModelName"></span></h2>
      <div className="big" id="sSz">3.84 × 2.4<small>m</small></div>
      <div className="sub" id="sSub">6 × 5 cabinets</div>
      <ArtworkPreview screen locale={locale}/>
      <div className="grid">
        <div className="stat hl"><b id="sRes">960 × 600</b><span data-t="res">{copy.res}</span></div>
        <div className="stat"><b id="sArea">9.2 m²</b><span><span id="sAreaFt"></span><span data-t="area">{copy.area}</span></span></div>
        <div className="stat"><b id="sRatio">16:10</b><span data-t="ratio">{copy.ratio}</span></div>
        <div className="stat"><b id="sView">4 m+</b><span data-t="view">{copy.view}</span></div>
        <div className="stat wide"><b id="sBright">800 – 1,200 nits</b><span data-t="bright">{copy.bright}</span></div>
      </div>
      <p id="sCost" hidden></p>
      <p className="note" data-t="sNote">{copy.sNote}</p>
    </div>
  </section>
  );
}

function Contact(){
  return (
  <div className="card">
    <label className="f" htmlFor="clientEmail"><span data-t="email">{copy.email}</span></label>
    <input id="clientEmail" type="email" inputMode="email" autoComplete="email" autoCapitalize="none" spellCheck="false" required maxLength={254} placeholder="name@company.com" aria-describedby="emailHint emailError"/>
    <p className="note" id="emailHint" data-t="emailHint">{copy.emailHint}</p>
    <p className="note" id="linkedPhone" role="status" hidden></p>
    <p className="note" id="emailError" data-t="emailError" role="alert" hidden>{copy.emailError}</p>
  </div>
  );
}

function Calculator(){
  const controller=useRef<ReturnType<typeof connectCalculator>|null>(null);
  const drafts=useRef(new Map<string,Choices>());
  function options(id:string){
    if(!drafts.current.has(id))drafts.current.set(id,emptyChoices());
    return drafts.current.get(id)!;
  }
  const [selection,select]=useState({id:'flex',language:document.documentElement.lang==='ur'?'ur-PK':'en',title:copy.title,names:{} as Record<string,string>});
  useLayoutEffect(()=>{
    controller.current=connectCalculator((id:string,language:string,title:string)=>{
      const picker=document.querySelector<HTMLSelectElement>('#service')!;
      select({id,language,title,names:Object.fromEntries(Array.from(picker.options,o=>[o.value,o.text]))});
    },options,
      (id:string)=>describe(id,options(id),document.documentElement.lang==='ur'?'ur-PK':'en'),extraServices);
  },[]);
  const {id,language}=selection;
  const urdu=language==='ur-PK';
  const choose=(slug:string)=>controller.current?.selectTab(slug);
  const active=services.find(s=>s.id===id)??services[0];
  const locale:Locale=urdu?'ur-PK':language==='ur'?'ur':'en';
  const t=labels(locale);
  useLayoutEffect(()=>{
    const prepare=()=>prepareSpecs(id,locale,options(id));
    window.addEventListener('beforeprint',prepare);
    return ()=>window.removeEventListener('beforeprint',prepare);
  },[id,locale]);
  const byQuote=extraServices.some(s=>s.id===id);
  const optionsPanel=!byQuote && <ProductionOptions key={id} id={id} lang={locale} choices={options(id)}
    onChange={value=>{drafts.current.set(id,value);controller.current?.refresh()}}/>;
  const pickerServices=locale==='en'?services:services.map(s=>({...s,name:selection.names[s.id]||s.name}));
  const pane=id==='flex'||id==='smd'?id:'project';
  return <>
    {!embedded && <ToolHeader calculator urdu={urdu}>
      <a id="calcLocale" href={urdu?'/calculator/':'/urdu/calculator/'} lang={urdu?'en':'ur'} dir={urdu?'ltr':'rtl'}><span>{urdu?'English':'اردو'}</span></a>
      <button id="lang" type="button" hidden={urdu}>Roman Urdu</button>
    </ToolHeader>}
    {embedded && <div hidden><a id="calcLocale" href={urdu?'/calculator/':'/urdu/calculator/'}>Language</a><button id="lang"/></div>}
    <main id="calculator" className="sa-wrap" data-pane={pane}>
      {!embedded && <ToolIntro calculator urdu={urdu}>
        <h1>{urdu?selection.title:<>Stateart Smart <span>Estimator</span></>}</h1>
        <p data-t="tag">{copy.tag}</p>
      </ToolIntro>}
      <p hidden={byQuote} className="sample-disclosure">{t('Sample estimates use example rates. Stateart confirms the final price after reviewing your specifications.',
        'Misali andazay mein namoona rates hain. Stateart tafseel dekh kar qeemat confirm karega.',
        'نمونہ تخمینے میں مثالی نرخ استعمال ہوتے ہیں۔ اسٹیٹ آرٹ تفصیلات دیکھ کر حتمی قیمت بتائے گا۔')}</p>
      <section className="picker">
        {!embedded && <>
          <h2 className="tool-step"><span>01</span>{t('Choose a service','Service chunein','سروس منتخب کریں')}</h2>
          <ServicePicker services={pickerServices} current={active} choose={s=>choose(s.id)} locale={locale}/>
        </>}
        <label className="service-picker" hidden>
          <span data-t="service">{copy.service}</span>
          <select id="service" onChange={e=>choose(e.target.value)}/>
        </label>
  <div className="tabs" role="tablist">
    <button className="tab" role="tab" id="t-flex" aria-controls="flex" aria-selected="true">Flex <small data-t="tFlex">{copy.tFlex}</small></button>
    <button className="tab" role="tab" id="t-smd" aria-controls="smd" aria-selected="false">SMD <small data-t="tSmd">{copy.tSmd}</small></button>
  </div>
      </section>
  <details id="estimateSource" hidden>
    <summary>Original estimator details</summary>
    <p id="originalSpec" dir="auto"></p>
    <p id="estimateHelp"></p>
    <button type="button" id="clearSpec">Remove reference</button>
  </details>
      <ProjectCalculator urdu={urdu}>{pane==='project' && optionsPanel}</ProjectCalculator>
      <FlexCalculator urdu={urdu} locale={locale}>{pane==='flex' && optionsPanel}</FlexCalculator>
      <ScreenCalculator urdu={urdu} locale={locale}>{pane==='smd' && optionsPanel}</ScreenCalculator>
      <button type="button" className="spec-print" onClick={()=>{if(controller.current?.valid()){prepareSpecs(id,locale,options(id));window.print()}}}>
        {t('Print specifications / Save PDF','Tafseel print karein / PDF','تفصیلات پرنٹ کریں یا پی ڈی ایف محفوظ کریں')}
      </button>
      <Contact/>
    </main>
    <article id="specSheet" aria-hidden="true"/>
    <ToolFooter copy={copy} urdu={urdu}/>
  </>;
}
createRoot(document.getElementById('calculator-root')!).render(<Calculator/>);
