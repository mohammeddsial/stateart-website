const urBrief=document.documentElement.lang==='ur';
/* Stateart site behaviour. Widehue-style motion, written from scratch, no libraries. */
{
const $=(s,c=document)=>c.querySelector(s),$$=(s,c=document)=>[...c.querySelectorAll(s)];
const clamp=(v,a,b)=>Math.min(b,Math.max(a,v));
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const root=document.documentElement;
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine=matchMedia('(hover:hover) and (pointer:fine)').matches;

/* ---------- content (comes from WordPress: Customizer and the Projects, Clients and Packages menus) ---------- */
const D=(window.STATEART&&window.STATEART.data)||{};
const index=D.index||[],industries=D.industries||[],packs=D.packs||{},projects=D.projects||{};
const fallback=D.email||'';
/* one drawing per service, in the logo's colours; keyed by the service's address */
const art={
 'printing':'<path d="M13 16V7h18v9M13 31H7V16h30v15h-6M13 26h18v12H13zM17 31h10M17 34h6"/>',
 'branding':'<path d="M22 6l4.7 10.5 11.3 1.200-8.5 7.6 2.4 11.200L22 30.800l-9.9 5.7 2.400-11.200-8.500-7.6 11.300-1.200z"/>',
 'corporate-gifts':'<path d="M7 15h30v7H7zM10 22v16h24V22M22 15v23M22 15c-3-8-12-8-9-2 1 2 5 2 9 2M22 15c3-8 12-8 9-2-1 2-5 2-9 2"/>',
 'packaging':'<path d="M22 6l15 8v16l-15 8-15-8V14zM7 14l15 8 15-8M22 22v16M14.5 10l15 8v7"/>',
 'custom-calligraphy':'<path d="M8 36l3-10L29 8l7 7-18 18zM25 12l7 7M8 36l8-8M22 38h16"/>',
 'medals':'<path d="M15 6l5 12M29 6l-5 12M12 6h20M22 18a10 10 0 1 0 .1 0zM22 23l1.6 3.3 3.600.500-2.6 2.500.6 3.600-3.200-1.700-3.2 1.700.600-3.600-2.600-2.5 3.600-.500z"/>',
 'albums':'<path d="M22 11c-4-3-10-3-15-1v25c5-2 11-2 15 1 4-3 10-3 15-1V10c-5-2-11-2-15 1zM22 11v25M11 17h7M11 22h7M26 17h7M26 22h7"/>',
 'trophies':'<path d="M13 7h18v9a9 9 0 0 1-18 0zM13 10H7c0 6 3 9 7 9M31 10h6c0 6-3 9-7 9M22 25v7M16 38h12M18 32h8v6h-8z"/>',
 'flags':'<path d="M10 39V6M10 8c8-4 14 4 24 0v17c-10 4-16-4-24 0M6 39h8"/>',
 'signage':'<path d="M7 9h30v17H7zM15 26v13M29 26v13M10 39h24M13 15h18M13 20h11"/>',
 'outdoor-advertising':'<path d="M6 7h32v20H6zM22 27v12M15 39h14M11 22l7-7 5 5 4-4 6 6M31 12h.1"/>',
 'project-execution':'<path d="M10 38V8h4v30M14 8h24M14 16l8-8M32 8v10M28 18h8v7h-8zM6 38h16"/>',
 'events-stages':'<path d="M5 30h34v6H5zM9 36v4M35 36v4M10 30V9h24v21M14 9l4 9M30 9l-4 9M22 9v6"/>',
 'exhibition-stands':'<path d="M7 38V8h30v30M7 15h30M13 38V26h18v12M17 21h10M4 38h36"/>',
 'interiors-fit-outs':'<path d="M10 22v-8h24v8M6 22h6v6h20v-6h6v12H6zM10 34v4M34 34v4"/>',
 'architectural-models':'<path d="M6 38h32M10 38V18h11v20M21 38V8h13v30M14 23h3M14 29h3M26 14h3M26 20h3M26 26h3"/>',
 'sculptures-monuments':'<path d="M17 38h10M14 38h16M17 38v-6h10v6M20 32l1-20 1-5 1 5 1 20M10 40h24"/>',
 'festive-decor':'<path d="M27 8a15 15 0 1 0 9 22 13 13 0 0 1-9-22zM33 12l1.5 3.5 3.5 1.500-3.5 1.500L33 22l-1.500-3.500L28 17l3.500-1.500z"/>',
 'lights':'<path d="M22 6a11 11 0 0 0-6 20c1.5 1.5 2 3 2 5h8c0-2 .500-3.5 2-5a11 11 0 0 0-6-20zM18 35h8M20 39h4M19 18l3 4 3-4"/>',
 'advertising-agency':'<path d="M8 18h7l17-9v26l-17-9H8zM15 26l3 12h5l-2-10M36 17c2 2 2 8 0 10"/>',
 'creative-campaigns':'<path d="M22 9a13 13 0 1 0 13 13M22 16a6 6 0 1 0 6 6M22 22L36 8M36 8h-6M36 8v6"/>',
 'trade-marketing':'<path d="M7 9h5l4 20h18l4-14H14M19 36h.1M31 36h.1M17 37a2 2 0 1 0 4 0 2 2 0 1 0-4 0M29 37a2 2 0 1 0 4 0 2 2 0 1 0-4 0"/>',
 'transit-advertising':'<path d="M7 10h30v23H7zM7 24h30M11 14h22v6H11zM12 33v5M32 33v5M13 29h.1M31 29h.1"/>',
 'digital-outdoor-advertising':'<path d="M5 8h34v23H5zM22 31v8M14 39h16M18 14l10 5.500L18 25z"/>',
 'newspaper-advertising':'<path d="M7 9h25v29H10a3 3 0 0 1-3-3zM32 16h5v19a3 3 0 0 1-5 0M12 15h15M12 21h6v8h-6zM22 21h5M22 25h5M12 33h15"/>'
};
const serviceIcon=url=>{const name=String(url||'').replace(/[?#].*/,'').replace(/\/+$/,'').split('/').pop();return art[name]?'<svg viewBox="0 0 44 44" fill="none" stroke="#00aeef" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">'+art[name]+'</svg>':''};
const ico={
 a:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="22" cy="22" r="18"/><circle cx="22" cy="22" r="9"/><path d="M22 4v36M4 22h36"/></svg>',
 b:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M22 4l16 9v18l-16 9-16-9V13z"/><path d="M6 13l16 9 16-9M22 22v18"/></svg>',
 c:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="6" y="6" width="32" height="32" rx="16"/><rect x="14" y="14" width="16" height="16"/></svg>'
};
/* ---------- render ---------- */
if($('#names'))$('#names').innerHTML=index.map(x=>{const inner=`<span class="t">${esc(x.sector)}</span><span class="n"><span>${esc(x.name)}</span></span><span class="l">${esc(x.location)}</span>`;return `<li data-img="${esc(x.image)}">${x.url?`<a class="names-a" href="${esc(x.url)}" aria-label="${esc(x.name)}${urBrief?' کا کام دیکھیں':': view project'}">${inner}<span class="go" aria-hidden="true">${urBrief?'کام دیکھیں ↖':'View project ↗'}</span></a>`:inner}</li>`}).join('');
/* preload client hover images only on hover devices, once the list is close to view (not on every page load) */
{const pre=()=>index.forEach(x=>{if(x.image){const i=new Image();i.decoding='async';i.src=x.image}});const ul=$('#names');if(ul&&matchMedia('(hover:hover) and (pointer:fine)').matches){if('IntersectionObserver' in window){const o=new IntersectionObserver(e=>{if(e.some(x=>x.isIntersecting)){o.disconnect();pre()}},{rootMargin:'900px'});o.observe(ul)}else pre()}}
$('#industries').innerHTML=industries.map(x=>`<li>${esc(x)}</li>`).join('');
/* the markup of one group of campaign cards; lead opens its first card */
function packCards(key,lead){
 return (packs[key]||[]).map((p,k)=>{const first=k===0&&lead;return `<article class="pack${first?' open':''}" data-group="${esc(key)}"><button class="pack-head" aria-expanded="${first}"><div class="pack-ico">${serviceIcon(p.u)||ico[p.i]||ico.a}</div><h3>${esc(p.label||p.t)}: <span>${esc(p.s)}</span></h3><p>${esc(p.d)}</p></button><div class="pack-body"><div class="pack-inner"><div class="pack-cols"><div><h4>${urBrief?'ہم کیا کرتے ہیں':'WHAT WE DO'}</h4><ul>${p.box.map(x=>`<li>${esc(x)}</li>`).join('')}</ul></div><div><h4>${urBrief?'طریقۂ کار':'HOW IT WORKS'}</h4><ul>${p.p.map(x=>`<li>${esc(x)}</li>`).join('')}</ul></div></div><div class="pack-ready"><b>${urBrief?'کام کے مطابق قیمت':'Price: on quote'}</b><p>${urBrief?'اپنے کام کی تفصیلات بھیجیں تاکہ ہم آپ کو اس کے مطابق قیمت بتا سکیں۔':'Every job is sized to your brief. Tell us what you need and we reply with a quote.'}</p><div class="btns"><button class="btn" data-brief data-service="${esc(p.t)}">${urBrief?'قیمت معلوم کریں':'Get a quote'}</button>${p.u?`<a class="u" href="${esc(p.u)}">${urBrief?esc(p.label||p.t)+' کی تفصیل':'See '+esc(p.t)}</a>`:''}${fallback?`<a class="u" href="mailto:${esc(fallback)}">${urBrief?'ای میل کریں':'Email us'}</a>`:''}</div></div></div></div></article>`}).join('');
}
function renderPacks(key,animate){
 const box=$('#packs');
 box.innerHTML=packCards(key,true);
 if(animate){box.classList.remove('swap');void box.offsetWidth;box.classList.add('swap')}
}
/* when the cards slide sideways (home-motion.js adds .rail) every group sits in one row */
const inRail=()=>!!$('#packs')?.closest('.rail');
const renderRail=()=>{$('#packs').innerHTML=$$('[role=tab]').map((t,i)=>packCards(t.dataset.tab,false)).join('')};
{const first=$('[role=tab][aria-selected=true]')||$('[role=tab]');if(inRail())renderRail();else if(first)renderPacks(first.dataset.tab)}
document.addEventListener('stateart:rail',renderRail);
$$('[role=tab]').forEach(t=>t.addEventListener('click',()=>{if(inRail())return;$$('[role=tab]').forEach(x=>x.setAttribute('aria-selected',String(x===t)));renderPacks(t.dataset.tab,true)}));
$('#packs').addEventListener('click',e=>{const h=e.target.closest('.pack-head');if(!h||inRail())return;const p=h.parentElement,open=!p.classList.contains('open');$$('.pack',$('#packs')).forEach(x=>{x.classList.remove('open');$('.pack-head',x).setAttribute('aria-expanded','false')});if(open){p.classList.add('open');h.setAttribute('aria-expanded','true')}});

/* ---------- dialogs and form ---------- */
const brief=$('#brief-dialog'),proj=$('#project-dialog');
/* drawer v1 */
function shut(d){if(!d||!d.open||d.classList.contains('closing'))return;if(reduced||!d.classList.contains('drawer')){d.close();return}d.classList.add('closing');setTimeout(()=>{d.classList.remove('closing');d.close()},430)}
document.addEventListener('click',e=>{const b=e.target.closest('[data-brief]');if(!b)return;e.preventDefault();const sv=b.dataset.service;if(sv!==undefined){const want=sv.split('|').filter(Boolean);$$('input[name=service]',brief).forEach(i=>{i.checked=want.includes(i.value)})}if(proj&&proj.open)proj.close();brief.showModal()});
$$('dialog').forEach(d=>d.addEventListener('cancel',e=>{e.preventDefault();shut(d)}));
$$('.close-dialog').forEach(b=>b.addEventListener('click',()=>shut(b.closest('dialog'))));
$$('dialog').forEach(d=>d.addEventListener('click',e=>{if(e.target===d){const r=d.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)shut(d)}}));
$$('[data-project]').forEach(c=>{c.dataset.cursor=urBrief?'دیکھیں':'View';c.addEventListener('click',e=>{if(c.getAttribute('href')!=='#')return;e.preventDefault();const pr=projects[c.dataset.project];if(!pr)return;const [k,t,d]=pr;$('#project-kind').textContent=k;$('#project-title').textContent=t;$('#project-description').textContent=d;proj.showModal()})});
$('#project-brief').addEventListener('click',()=>{proj.close();brief.showModal()});
const form=$('#brief-form'),status=$('#form-status');
if(form && /(?:\/stateart\/v1\/brief|\/contact-forms\/\d+\/feedback)\/?$/.test(new URL(form.action).pathname)){
 const updates=document.createElement('label');
 updates.className='field-hint';
 updates.style.cssText='display:flex;align-items:flex-start;gap:10px;cursor:pointer;margin-block:12px';
 const box=document.createElement('input');
 box.type='checkbox';
 box.name='sa_email_updates';
 box.defaultChecked=true;
 box.value='yes';
 box.style.cssText='appearance:auto;width:18px;height:18px;flex:none;margin:2px 0;accent-color:#192955';
 updates.append(box,document.documentElement.lang.startsWith('ur')?'مجھے اسٹیٹ آرٹ کی خبریں اور خصوصی پیشکشیں ای میل کریں۔ (اختیاری)':'Email me Stateart news and special offers (optional).');
 form.querySelector('button.submit')?.before(updates);
}
const setStatus=(t,k)=>{status.textContent=t;status.className=k||''};
form.addEventListener('submit',async e=>{
 e.preventDefault();const data=new FormData(form);if(data.get('_gotcha'))return;
 const services=data.getAll('service');data.delete('service');data.set('services',services.join(', ')||'Not specified');
 if(form.action.includes('YOUR_FORM_ID')){const body=`Name: ${data.get('name')}\nEmail: ${data.get('email')}\nPhone: ${data.get('phone')}\nCity: ${data.get('city')}\nServices: ${data.get('services')}\n\n${data.get('message')}`;const a=document.createElement('a');a.href=`mailto:${fallback}?subject=${encodeURIComponent('Stateart project brief — '+data.get('name'))}&body=${encodeURIComponent(body)}`;a.click();setStatus(urBrief?`ای میل ایپ میں اپنی درخواست بھیجیں۔ ایپ نہ کھلے تو ${fallback} پر رابطہ کریں۔`:`Your email app should open with the brief. If it didn’t, email ${fallback}.`);return}
 const btn=$('.submit',form);btn.disabled=true;setStatus(urBrief?'آپ کی درخواست بھیجی جا رہی ہے۔':'Sending your brief…');
 try{const cf=form.action.match(/contact-forms\/(\d+)\/feedback/);let body=data;if(cf){body=new FormData();[['your-name','name'],['your-email','email'],['your-phone','phone'],['your-city','city'],['your-services','services'],['your-message','message']].forEach(([k,f])=>body.set(k,data.get(f)||''));for(const key of ['gift-design','quote-design'])if(data.get(key)?.size)body.set(key,data.get(key));for(const key of ['sa_wa_ref','sa_wa_phone_ref','sa_email_updates'])if(data.has(key))body.set(key,data.get(key));body.set('_wpcf7',cf[1]);body.set('_wpcf7_unit_tag','wpcf7-f'+cf[1]+'-o1');body.set('_wpcf7_container_post','0');body.set('_wpcf7_locale','en_US');body.set('cf-turnstile-response',data.get('cf-turnstile-response')||'')}const r=await fetch(form.action,{method:'POST',body,headers:{Accept:'application/json'}});if(r.status===410&&data.has('sa_wa_phone_ref')){form.dispatchEvent(new Event('wa-expired'));setStatus(urBrief?'واٹس ایپ لنک کی مدت ختم ہو گئی ہے۔ فون نمبر لکھیں یا نیا لنک حاصل کریں۔':'WhatsApp link expired. Enter your phone number or request a new link.','error');return}if(r.status===403)throw 'captcha';if(!r.ok)throw 0;if(cf){const j=await r.json();if(j.status==='spam')throw 'captcha';if(j.status!=='mail_sent')throw 0}else if(/\/stateart\/v1\/brief\/?$/.test(new URL(form.action).pathname)){const j=await r.json();if(j.ok!==true)throw 0}document.dispatchEvent(new Event('stateart:brief-sent'));briefDone(data.get('name'));form.reset();setStatus('','')}
 catch(err){if(err==='captcha'){setStatus(urBrief?'براہ کرم تصدیق مکمل کر کے دوبارہ کوشش کریں۔':'Please complete the “I’m human” check and try again.','error');return}setStatus(urBrief?`درخواست نہیں بھیجی جا سکی۔ دوبارہ کوشش کریں یا ${fallback} پر ای میل کریں۔`:`Sorry, the brief didn’t send. Please try again, or email ${fallback}.`,'error')}
 finally{btn.disabled=false;if(window.turnstile&&window.saTsId!==undefined)try{window.turnstile.reset(window.saTsId)}catch(x){}}
});
$('#year').textContent=new Date().getFullYear();

/* ---------- hero slideshow ---------- */
const slidesImg=$$('#hero-media img');let si=0,heroTimer=null;
if(slidesImg[0])slidesImg[0].classList.add('on');
const nextSlide=()=>{if(slidesImg.length<2)return;slidesImg[si].classList.remove('on');si=(si+1)%slidesImg.length;slidesImg[si].classList.add('on')};
const pauseBtn=$('#hero-pause');
const heroVideo=$('#hero-media video');
function play(on){clearInterval(heroTimer);if(heroVideo){if(on)heroVideo.play().catch(()=>{if(heroVideo.paused)play(false)});else heroVideo.pause()}else if(on)heroTimer=setInterval(nextSlide,2600);const what=heroVideo?'video':'slideshow';pauseBtn.setAttribute('aria-pressed',String(!on));pauseBtn.setAttribute('aria-label',urBrief?((heroVideo?'ویڈیو':'سلائیڈ شو')+(on?' روکیں':' چلائیں')):on?'Pause '+what:'Play '+what);pauseBtn.textContent=on?'Ⅱ':'▷'}
pauseBtn.addEventListener('click',()=>play(pauseBtn.getAttribute('aria-pressed')==='true'));
if(heroVideo){
 if(heroVideo.dataset.mobilePoster && matchMedia('(orientation: portrait)').matches)heroVideo.poster=heroVideo.dataset.mobilePoster;
 heroVideo.addEventListener('error',()=>{pauseBtn.hidden=true});
 /* background tabs: stop the hero video, carry on when the tab is shown again */
 document.addEventListener('visibilitychange',()=>{if(document.hidden){if(!heroVideo.paused){heroVideo.pause();heroVideo.dataset.bg='1'}}else if(heroVideo.dataset.bg){delete heroVideo.dataset.bg;heroVideo.play().catch(()=>{})}});
}
const autoHero=!reduced && !navigator.connection?.saveData;
const deferHero=heroVideo && autoHero && document.querySelector('#loader');
if(!deferHero)play(autoHero);
else heroVideo.preload='metadata';

/* ---------- statement slider ---------- */
const sl=$$('.slide'),dots=$('#dots');let cur=0,slTimer;
if(!sl.length)$('#slider').hidden=true;
dots.innerHTML=sl.map((_,i)=>`<button aria-label="${urBrief?'بیان ':'Statement '}${i+1}"></button>`).join('');
function go(i){cur=(i+sl.length)%sl.length;sl.forEach((s,k)=>s.classList.toggle('on',k===cur));$$('button',dots).forEach((d,k)=>d.setAttribute('aria-current',String(k===cur)));if(!reduced){clearInterval(slTimer);slTimer=setInterval(()=>go(cur+1),6500)}}
$$('button',dots).forEach((d,k)=>d.addEventListener('click',()=>go(k)));
$('#prev').addEventListener('click',()=>go(cur-1));$('#next').addEventListener('click',()=>go(cur+1));
go(0);

/* ---------- text splitting ---------- */
function splitChars(el){const t=el.textContent;el.textContent='';[...t].forEach((c,i)=>{const s=document.createElement('span');s.className='ch';s.textContent=c;s.style.transitionDelay=(i*.05)+'s';el.append(s)})}
$$('.hero-word,.foot-word').filter(e=>!e.querySelector('svg')).forEach(splitChars);
function splitLines(el){const parts=el.innerHTML.split(/<br\s*\/?>/i);el.innerHTML=parts.map((p,i)=>`<span class="ln"><span style="transition-delay:${i*.1}s">${p}</span></span>`).join('')}
$$('.lines').forEach(splitLines);
function splitWords(el){const words=[];(function walk(n){[...n.childNodes].forEach(c=>{if(c.nodeType===3){const f=document.createDocumentFragment();c.textContent.split(/(\s+)/).forEach(p=>{if(!p)return;if(/^\s+$/.test(p)){f.append(p);return}const s=document.createElement('span');s.className='w';s.textContent=p;words.push(s);f.append(s)});c.replaceWith(f)}else if(c.nodeType===1&&c.tagName!=='BR')walk(c)})})(el);return words}
const fills=$$('.fill').map(el=>({el,words:splitWords(el)}));

if(reduced){
 $('#loader').remove();root.classList.add('ready');
 $$('.w').forEach(w=>w.classList.add('lit'));
}else{

/* ---------- 1. loader ---------- */
const readyHome=()=>{if(deferHero)play(true);root.classList.add('ready')};
if(window.stateartGlass) stateartGlass.intro($('#loader'),readyHome);
else { $('#loader')?.remove(); readyHome(); }

/* ---------- smooth scroll ---------- */
let target=scrollY,curY=scrollY,anim=false;
const maxY=()=>root.scrollHeight-innerHeight;
function frame(){curY+=(target-curY)*.1;if(Math.abs(target-curY)<.5){curY=target;anim=false}scrollTo(0,curY);if(anim)requestAnimationFrame(frame)}
if(fine){
 root.classList.add('smooth');
 addEventListener('wheel',e=>{
  if(e.ctrlKey||$('dialog[open]')||document.body.classList.contains('locked'))return;
  e.preventDefault();
  const d=e.deltaMode===1?e.deltaY*40:e.deltaMode===2?e.deltaY*innerHeight:e.deltaY;
  if(!anim){curY=scrollY;target=scrollY}
  target=clamp(target+d,0,maxY());
  if(!anim){anim=true;requestAnimationFrame(frame)}
 },{passive:false});
 addEventListener('scroll',()=>{if(!anim)target=curY=scrollY},{passive:true});
}
const jump=y=>{anim=false;target=curY=y;scrollTo(0,y)};

window.stateartGlass?.links(jump);

/* ---------- service hover: images appear one by one at random spots (Widehue style) ---------- */
const svcLayer=$('.svc-stack'),svcList=$('.svc');let trailTimers=[];
function trail(link){
 trailTimers.forEach(clearTimeout);trailTimers=[];if(svcLayer)svcLayer.replaceChildren();
 $$('.svc a').forEach(a=>a.classList.toggle('on',a===link));if(svcList)svcList.classList.toggle('trail',!!link);
 if(!link||!svcLayer||!link.dataset.imgs)return;
 const srcs=link.dataset.imgs.split(',').filter(Boolean).sort(()=>Math.random()-.5);
 srcs.forEach((src,i)=>trailTimers.push(setTimeout(()=>{
  const im=new Image();im.alt='';im.src=src;svcLayer.append(im);
  const w=im.offsetWidth||380,h=im.offsetHeight||280;
  im.style.left=Math.round(Math.random()*Math.max(0,innerWidth-w))+'px';im.style.top=Math.round(Math.random()*Math.max(0,innerHeight-h))+'px';im.style.zIndex=1+i;
 },i*750)));
}
addEventListener('scroll',()=>{if(lastSvcGlobal&&!lastSvcGlobal.matches(':hover'))trail(null)},{passive:true});
let lastSvcGlobal=null;
/* ---------- cursor, hover stacks, index peek ---------- */
if(fine){
 const c=document.createElement('div');c.className='cursor';c.setAttribute('aria-hidden','true');c.innerHTML='<div class="cursor-ball"><span></span></div>';document.body.append(c);
 const lab=$('span',c),peek=$('.index-peek'),peekImg=peek&&$('img',peek);
 let mx=0,my=0,cx=0,cy=0,sx=0,sy=0,px=0,py=0,lastSvc=null,lastName=null;
 addEventListener('pointermove',e=>{
  mx=e.clientX;my=e.clientY;const t=e.target.closest?e.target:document.body;
  const cu=t.closest('[data-cursor]');if(cu){lab.textContent=cu.dataset.cursor;c.classList.add('on')}else c.classList.remove('on');
  const s=t.closest('.svc a');
  if(s!==lastSvc){lastSvc=s;lastSvcGlobal=s;trail(s)}
  const n=t.closest('.names li');
  if(n!==lastName){lastName=n;if(n){peekImg.src=n.dataset.img;peek.classList.toggle('logo',n.dataset.img.includes('/logos/'));peek.classList.add('on')}else peek.classList.remove('on')}
 },{passive:true});
 /* the follow loop sleeps once the cursor has settled, so idle tabs use no CPU */
 let looping=false;function loop(){cx+=(mx-cx)*.2;cy+=(my-cy)*.2;sx+=(mx-sx)*.12;sy+=(my-sy)*.12;px+=(mx-px)*.14;py+=(my-py)*.14;
  c.style.transform=`translate3d(${cx}px,${cy}px,0)`;if(peek)peek.style.transform=`translate3d(${px-150}px,${py-110}px,0)`;if(Math.abs(mx-cx)+Math.abs(my-cy)+Math.abs(mx-px)+Math.abs(my-py)>.3)requestAnimationFrame(loop);else looping=false}
 addEventListener('pointermove',()=>{if(!looping){looping=true;requestAnimationFrame(loop)}},{passive:true});
}

/* ---------- reveal on enter ---------- */
$$('.intro-foot, .row h3, .row ul, .dark-kicker, .clients-kicker, .score, .slider, .tabs, .packs, .cta-btn, .foot-top>*, .foot-bar').forEach((e,i)=>{e.classList.add('rv');e.style.transitionDelay=(i%3*.08)+'s'});
$$('.tiles li').forEach((e,i)=>{e.classList.add('rv');e.style.transitionDelay=(i%6*.05)+'s'});
const io=new IntersectionObserver(es=>es.forEach(en=>{if(!en.isIntersecting)return;const el=en.target;el.classList.add('in');io.unobserve(el);$$('[data-count]',el).forEach(count);if(el.dataset.count)count(el)}),{rootMargin:'0px 0px -12% 0px'});
/* portfolio cards: image wipe on the card, caption animates when the caption itself comes into view */
function capLines(h){
 const t=h.dataset.text||(h.dataset.text=($$('.ln>span',h).map(s=>s.textContent.trim()).join(' ')||h.textContent).replace(/\s+/g,' ').trim());
 h.textContent='';const ws=t.split(' ').map(w=>{const s=document.createElement('span');s.style.display='inline-block';s.style.whiteSpace='pre';s.textContent=w+' ';h.append(s);return s});
 const lines=[];let top=null;ws.forEach(s=>{const y=Math.round(s.offsetTop);if(top===null||Math.abs(y-top)>3){lines.push([]);top=y}lines[lines.length-1].push(s.textContent.trim())});
 h.textContent='';h.setAttribute('aria-label',t);
 lines.forEach((l,k)=>{const m=document.createElement('span');m.className='ln';m.setAttribute('aria-hidden','true');const s=document.createElement('span');s.style.transitionDelay=(120+k*95)+'ms';s.textContent=l.join(' ');m.append(s);h.append(m)});
 h.style.setProperty('--after',(120+lines.length*95+150)+'ms');
}
const caps=$$('.card .cap');
caps.forEach(cap=>{if(!$('.circle',cap)){const o=document.createElement('span');o.className='circle';o.setAttribute('aria-hidden','true');o.textContent='+';cap.append(o)}});
const splitCaps=()=>caps.forEach(cap=>{const h=$('h3',cap);if(h){capLines(h);cap.style.setProperty('--after',h.style.getPropertyValue('--after'))}});
splitCaps();if(document.fonts)document.fonts.ready.then(splitCaps);
let capRz;addEventListener('resize',()=>{clearTimeout(capRz);capRz=setTimeout(splitCaps,180)});
$$('.card').forEach((c,i)=>c.style.setProperty('--d',(i%2*100)+'ms'));
const capIO=new IntersectionObserver(es=>es.forEach(en=>{if(en.isIntersecting){en.target.classList.add('in');capIO.unobserve(en.target)}}),{threshold:.35,rootMargin:'0px 0px -6% 0px'});
caps.forEach(c=>reduced?c.classList.add('in'):capIO.observe(c));
document.addEventListener('focusin',e=>{const c=e.target.closest&&e.target.closest('.card');if(c){c.classList.add('in');const cap=$('.cap',c);if(cap)cap.classList.add('in')}});
$$('.rv,.lines,.svc,.card,.names,.row,.foot-word,.score').filter(e=>e.classList.contains('card')||!e.closest('.card')).forEach(e=>io.observe(e));
function count(el){if(el.dataset.done)return;el.dataset.done=1;const end=+el.dataset.count,suf=el.dataset.suffix||'',t=performance.now();(function st(n){const p=clamp((n-t)/1500,0,1);el.textContent=Math.round(end*(1-Math.pow(1-p,4)))+suf;if(p<1)requestAnimationFrame(st)})(t)}

/* ---------- scroll-linked ---------- */
const nav=$('#nav'),hero=$('.hero'),heroWord=$('.hero-word'),heroFoot=$('.hero-foot'),heroMedia=$('#hero-media');let lastY=scrollY;
function onScroll(){
 const vh=innerHeight,y=scrollY;
 fills.forEach(({el,words})=>{const r=el.getBoundingClientRect();const p=clamp((vh*.9-r.top)/(vh*.55+r.height*.3),0,1);const lit=Math.round(p*words.length);words.forEach((w,i)=>w.classList.toggle('lit',i<lit))});
 if(y<vh*1.1){const p=clamp(y/vh,0,1);heroWord.style.transform=`translate3d(0,${p*vh*.3}px,0)`;heroFoot.style.transform=`translate3d(0,${-p*80}px,0)`;heroFoot.style.opacity=1-p*1.3;heroMedia.style.transform=`scale(${1+p*.15})`}
 nav.classList.toggle('show-logo',y>vh*.8);
 if(y>vh&&y>lastY+4)nav.classList.add('hide');else if(y<lastY-4||y<vh)nav.classList.remove('hide');
 lastY=y;
}
let tick=false;addEventListener('scroll',()=>{if(!tick){tick=true;requestAnimationFrame(()=>{onScroll();tick=false})}},{passive:true});
addEventListener('resize',onScroll);onScroll();
}

/* ---------- phone and tablet menu ---------- */
{
 const menu=$('#menu'),mBtn=$('.nav-menu');
 if(menu&&mBtn){
  let lastFocus=null;
  const openMenu=()=>{lastFocus=document.activeElement;menu.hidden=false;requestAnimationFrame(()=>requestAnimationFrame(()=>menu.classList.add('open')));mBtn.setAttribute('aria-expanded','true');document.body.classList.add('locked');setTimeout(()=>$('.menu-close',menu).focus(),60)};
  const closeMenu=(keep)=>{menu.classList.remove('open');mBtn.setAttribute('aria-expanded','false');document.body.classList.remove('locked');setTimeout(()=>{if(!menu.classList.contains('open'))menu.hidden=true},reduced?0:750);if(!keep&&lastFocus)lastFocus.focus()};
  mBtn.addEventListener('click',openMenu);
  $('.menu-close',menu).addEventListener('click',()=>closeMenu());
  $$('a',menu).forEach(a=>a.addEventListener('click',()=>closeMenu(true)));
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&menu.classList.contains('open'))closeMenu()});
  addEventListener('resize',()=>{if(innerWidth>900&&menu.classList.contains('open'))closeMenu(true)});
 }
}
}

/* brief sent: hide the form, show the thank-you panel */
function briefDone(name){const f=document.getElementById('brief-form');if(!f)return;const dlg=f.closest('dialog')||f.parentNode;const h=dlg.querySelector('h2');const e=s=>String(s||'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
 let p=dlg.querySelector('.brief-done');if(!p){p=document.createElement('div');p.className='brief-done';p.setAttribute('role','status');f.after(p);
  if(dlg.tagName==='DIALOG')dlg.addEventListener('close',()=>{p.hidden=true;f.hidden=false;if(h)h.hidden=false})}
 const msg=f.dataset.thanks||'Our Client Servicing team will call you back within 120 minutes with an estimated quote based on your brief.';
 p.innerHTML=`<div class="bd-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div><h3>${urBrief?'شکریہ':'Thank you'}${name?', '+e(String(name).split(' ')[0]):''}${urBrief?'۔':'.'}</h3><p>${urBrief?'آپ کی درخواست موصول ہو گئی ہے۔':'Your brief is with us.'} ${e(msg)}</p><p>${document.documentElement.lang.startsWith('ur')?'براہ کرم تصدیق کے لیے اپنی ای میل چیک کریں۔':'Please check your email for confirmation.'}</p><button type="button" class="btn bd-again">${urBrief?'ایک اور درخواست بھیجیں':'Send another brief'}</button>`;
 f.hidden=true;if(h)h.hidden=true;p.hidden=false;p.querySelector('.bd-again').onclick=()=>{p.hidden=true;f.hidden=false;if(h)h.hidden=false;f.querySelector('input,textarea')?.focus()};p.querySelector('.bd-again').focus({preventScroll:true})}

/* brief form: validation + CAPTCHA (Cloudflare Turnstile when a site key is set) */
(()=>{const f=document.getElementById('brief-form');if(!f)return;f.noValidate=true;
 const msgs=urBrief?{
  email:'درست ای میل درج کریں۔',name:'اپنا پورا نام لکھیں۔',phone:'درست فون نمبر درج کریں۔',
  message:'کام کی تفصیل کم از کم ۱۵ حروف میں لکھیں۔',service:'کم از کم ایک خدمت منتخب کریں۔',captcha:'براہ کرم تصدیق مکمل کریں۔'
 }:{email:'Please enter a valid email, e.g. name@company.com',name:'Please enter your full name',phone:'Please enter a phone number, e.g. 0300 1234567',message:'Tell us a little more: at least 15 characters',service:'Pick at least one service',captcha:'Please complete the “I’m human” check'};
 const field=n=>f.querySelector(`[name="${n}"]`);
 const holder=n=>n==='service'?f.querySelector('fieldset'):n==='captcha'?f.querySelector('.ts-box'):field(n).closest('label');
 const setErr=(n,on)=>{const h=holder(n);if(!h)return;let e=h.querySelector(':scope > .f-err');if(on){if(!e){e=document.createElement('span');e.className='f-err';e.id='err-'+n;h.appendChild(e)}e.textContent=msgs[n];h.classList.add('invalid')}else{if(e)e.remove();h.classList.remove('invalid')}
  const el=n==='service'||n==='captcha'?null:field(n);if(el){el.setAttribute('aria-invalid',on?'true':'false');const ids=(el.getAttribute('aria-describedby')||'').split(/\s+/).filter(id=>id&&id!=='err-'+n);if(on)ids.push('err-'+n);ids.length?el.setAttribute('aria-describedby',ids.join(' ')):el.removeAttribute('aria-describedby')}};
 const checks={email:()=>/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(field('email').value.trim()),name:()=>field('name').value.trim().length>=2&&!/\d{3,}/.test(field('name').value),phone:()=>!!(field('phone').readOnly&&f.querySelector('[name=sa_wa_phone_ref]'))||field('phone').value.replace(/\D/g,'').length>=7,message:()=>field('message').value.trim().length>=15,service:()=>!!f.querySelector('input[name=service]:checked'),captcha:()=>!f.querySelector('.ts-box')||!!(f.querySelector('[name="cf-turnstile-response"]')||{}).value};
 const run=(names,show)=>{let first=null;names.forEach(n=>{const ok=checks[n]();if(show)setErr(n,!ok);if(!ok&&!first)first=n});return first};
 const all=Object.keys(checks);const touched=new Set();
 f.addEventListener('submit',e=>{all.forEach(n=>touched.add(n));const bad=run(all,true);if(bad){e.preventDefault();e.stopImmediatePropagation();const st=document.getElementById('form-status');if(st){st.textContent=urBrief?'براہ کرم نشان زدہ خانوں کو درست کریں۔':'Please fix the highlighted fields.';st.className='error'}const el=bad==='service'?f.querySelector('input[name=service]'):bad==='captcha'?null:field(bad);el&&el.focus()}},true);
 ['email','name','phone','message'].forEach(n=>{const el=field(n);el.addEventListener('blur',()=>{if(el.value.trim()){touched.add(n);setErr(n,!checks[n]())}});el.addEventListener('input',()=>{if(touched.has(n))setErr(n,!checks[n]())})});
 f.addEventListener('change',e=>{if(e.target.name==='service'&&touched.has('service'))setErr('service',!checks.service())});
 const key=f.dataset.turnstile;if(key){const box=document.createElement('div');box.className='ts-box';f.querySelector('.submit').before(box);
  window.saTurnstile=()=>{window.saTsId=window.turnstile.render(box,{sitekey:key,action:'brief',theme:'light',callback:()=>setErr('captcha',false)})};
  let tsOn=false;const tsLoad=()=>{if(tsOn)return;tsOn=true;io&&io.disconnect();const s=document.createElement('script');s.src='https://challenges.cloudflare.com/turnstile/v0/api.js?onload=saTurnstile&render=explicit';s.async=true;s.defer=true;document.head.appendChild(s)};
  /* load the CAPTCHA only when the form is used or shown, not on every page load */
  const io='IntersectionObserver' in window?new IntersectionObserver(e=>{if(e.some(x=>x.isIntersecting))tsLoad()},{rootMargin:'200px'}):null;io?io.observe(f):tsLoad();['focusin','pointerdown'].forEach(t=>f.addEventListener(t,tsLoad,{once:true}))}
})();

/* Contact links open the brief form full page */
(()=>{const d=document.getElementById("brief-dialog");if(!d||!d.showModal)return;document.addEventListener("click",e=>{const a=e.target.closest("a[href$=\"#contact\"]");if(!a||a.hasAttribute("data-brief")||e.button||e.metaKey||e.ctrlKey)return;e.preventDefault();d.classList.add("full");if(!d.open)setTimeout(()=>d.showModal(),a.closest(".menu")?260:0)},true);d.addEventListener("close",()=>d.classList.remove("full"))})();
