const urBrief=document.documentElement.lang==='ur';
/* Stateart inner pages (case studies list and case study pages): motion, brief drawer, menu and page transitions. No libraries. */
{
const $=(s,c=document)=>c.querySelector(s),$$=(s,c=document)=>[...c.querySelectorAll(s)];
const clamp=(v,a,b)=>Math.min(b,Math.max(a,v));
const root=document.documentElement;
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine=matchMedia('(hover:hover) and (pointer:fine)').matches;
const form=$('#brief-form');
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
const siteHost=location.hostname.replace(/^www\./,'');
const siteEmail=(form&&form.dataset.fallback)||((/(^|\.)stateart\.pk$/.test(siteHost)?'info@'+siteHost:'info@stateart.pk'));
$$('a[href^="mailto:info@stateart.pk"]').forEach(a=>{a.href='mailto:'+siteEmail;if(a.textContent.includes('@'))a.textContent=siteEmail});
const yr=$('#year');if(yr)yr.textContent=new Date().getFullYear();

const arrived = window.stateartGlass?.arrived;
window.stateartGlass?.links(jump);

/* ---------- title: words rise one by one ---------- */
function splitWords(el,cls){const words=[];(function walk(n){[...n.childNodes].forEach(c=>{if(c.nodeType===3){const f=document.createDocumentFragment();c.textContent.split(/(\s+)/).forEach(p=>{if(!p)return;if(/^\s+$/.test(p)){f.append(p);return}const s=document.createElement('span');s.className=cls;if(cls==='wm'){const i=document.createElement('span');i.textContent=p;s.append(i);words.push(i)}else{s.textContent=p;words.push(s)}f.append(s)});c.replaceWith(f)}else if(c.nodeType===1&&c.tagName!=='BR')walk(c)})})(el);return words}
$$('.cs-title').forEach(t=>splitWords(t,'wm').forEach((w,i)=>w.style.transitionDelay=(.15+i*.055)+'s'));
const fills=$$('.fill').map(el=>({el,words:splitWords(el,'w')}));

/* ---------- card captions (case studies list) ---------- */
function capLines(h){
 $$('br',h).forEach(b=>b.replaceWith(' '));const t=h.dataset.text||(h.dataset.text=h.textContent.replace(/\s+/g,' ').trim());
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
let rz;addEventListener('resize',()=>{clearTimeout(rz);rz=setTimeout(splitCaps,180)});
$$('.card').forEach((c,i)=>{c.style.setProperty('--d',(i%2*100)+'ms');c.dataset.cursor=c.dataset.cursor||'View'});

/* ---------- filters (case studies list) ---------- */
const gridCards=$$('.list-work .grid > .card');
// Reuse the server-rendered sequence after each filter, including All.
const gridSizes=gridCards.map(card=>['short','tall','wide'].find(size=>card.classList.contains(size)));
// Show 12 at a time; "Load more" adds the next 12 of the current filter.
const moreBox=$('.cs-more'),moreBtn=moreBox&&$('.cs-more-btn',moreBox),per=moreBtn?(+moreBtn.dataset.per||12):Infinity;
let curFilter='all',curIndustry='all',limit=per;
const hasService=(card,key)=>key==='all'||(card.dataset.group||'').split(' ').includes(key);
const hasIndustry=(card,key)=>key==='all'||(card.dataset.industry||'').split(' ').includes(key);
const inFilter=card=>hasService(card,curFilter)&&hasIndustry(card,curIndustry);
const renderGrid=focusFrom=>{
 let slot=0,firstNew=null;
 gridCards.forEach(card=>{
  const show=inFilter(card)&&slot<limit;
  const wasHidden=card.hidden;
  card.hidden=!show;
  if(!show)return;
  card.classList.remove('short','tall','wide');
  card.classList.add(gridSizes[slot]||'short');
  if(wasHidden){card.classList.add('in');const cap=$('.cap',card);if(cap)cap.classList.add('in');if(focusFrom!==undefined&&slot>=focusFrom&&!firstNew)firstNew=card}
  slot++;
 });
 if(moreBox){
  const total=gridCards.filter(inFilter).length;
  $('[data-shown]',moreBox).textContent=Math.min(limit,total);
  $('[data-total]',moreBox).textContent=total;
  moreBtn.hidden=limit>=total;
 }
 if(firstNew)firstNew.focus({preventScroll:true});
};
$$('.cs-filter button').forEach(b=>b.addEventListener('click',()=>{
 const group=b.closest('.cs-filter');
 if(group.hasAttribute('data-industry-filter'))curIndustry=b.dataset.filter;
 else curFilter=b.dataset.filter;
 limit=per;
 // Only show choices that have a match in the other dimension.
 $$('.cs-filter button').forEach(btn=>{
  const industry=btn.closest('.cs-filter').hasAttribute('data-industry-filter');
  const key=btn.dataset.filter;
  const possible=key==='all'||gridCards.some(card=>industry?
   hasService(card,curFilter)&&hasIndustry(card,key):
   hasIndustry(card,curIndustry)&&hasService(card,key));
  btn.hidden=!possible;
 });
 $$('button',group).forEach(x=>x.setAttribute('aria-pressed',String(x===b)));
 renderGrid();
}));
if(moreBtn)moreBtn.addEventListener('click',()=>{const from=limit;limit+=per;renderGrid(from)});

/* ---------- reveal on enter ---------- */
const count=el=>{if(el.dataset.done)return;el.dataset.done=1;const end=+el.dataset.count,suf=el.dataset.suffix||'';if(reduced){el.textContent=end+suf;return}const t=performance.now();(function st(n){const p=clamp((n-t)/1500,0,1);el.textContent=Math.round(end*(1-Math.pow(1-p,4)))+suf;if(p<1)requestAnimationFrame(st)})(t)};
const targets=$$('.rv,.cs-img,.card,.cs-next-list,.foot-word');
if(reduced||!('IntersectionObserver' in window)){targets.forEach(e=>e.classList.add('in'));caps.forEach(c=>c.classList.add('in'));$$('[data-count]').forEach(count);fills.forEach(f=>f.words.forEach(w=>w.classList.add('lit')))}
else{
 const io=new IntersectionObserver(es=>es.forEach(en=>{if(!en.isIntersecting)return;en.target.classList.add('in');io.unobserve(en.target);$$('[data-count]',en.target).forEach(count)}),{rootMargin:'0px 0px -12% 0px'});
 targets.forEach(e=>io.observe(e));
 const capIO=new IntersectionObserver(es=>es.forEach(en=>{if(en.isIntersecting){en.target.classList.add('in');capIO.unobserve(en.target)}}),{threshold:.35,rootMargin:'0px 0px -6% 0px'});
 caps.forEach(c=>capIO.observe(c));
}
document.addEventListener('focusin',e=>{const c=e.target.closest&&e.target.closest('.card');if(c){c.classList.add('in');const cap=$('.cap',c);if(cap)cap.classList.add('in')}});
requestAnimationFrame(()=>setTimeout(()=>root.classList.add('ready'),arrived?380:60));

/* ---------- smooth scroll ---------- */
let target=scrollY,curY=scrollY,anim=false;
const maxY=()=>root.scrollHeight-innerHeight;
function frame(){curY+=(target-curY)*.1;if(Math.abs(target-curY)<.5){curY=target;anim=false}scrollTo(0,curY);if(anim)requestAnimationFrame(frame)}
if(fine&&!reduced){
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
function jump(y){anim=false;target=curY=y;scrollTo({top:y,behavior:reduced?'auto':'smooth'})}

/* ---------- scroll-linked: text fill, cover opening, nav ---------- */
const nav=$('#nav'),cover=$('.cs-cover');let lastY=scrollY;
function onScroll(){
 const vh=innerHeight,y=scrollY;
 fills.forEach(({el,words})=>{const r=el.getBoundingClientRect();const p=clamp((vh*.9-r.top)/(vh*.55+r.height*.3),0,1);const lit=Math.round(p*words.length);words.forEach((w,i)=>w.classList.toggle('lit',i<lit))});
 if(cover&&!reduced){const r=cover.getBoundingClientRect();const p=clamp((vh-r.top)/vh,0,1);const inset=(1-p)*9;cover.style.setProperty('--inset',inset.toFixed(2)+'%');cover.style.setProperty('--zoom',(1+(1-p)*.18).toFixed(3))}
 if(nav){if(y>innerHeight*.6&&y>lastY+4)nav.classList.add('hide');else if(y<lastY-4||y<innerHeight*.6)nav.classList.remove('hide')}
 lastY=y;
}
let tick=false;addEventListener('scroll',()=>{if(!tick){tick=true;requestAnimationFrame(()=>{onScroll();tick=false})}},{passive:true});
addEventListener('resize',onScroll);onScroll();

/* ---------- cursor label and "what's next" image peek ---------- */
if(fine){
 const c=document.createElement('div');c.className='cursor';c.setAttribute('aria-hidden','true');c.innerHTML='<div class="cursor-ball"><span></span></div>';document.body.append(c);
 const lab=$('span',c),peek=$('.next-peek'),peekImg=peek&&$('img',peek);
 let mx=0,my=0,cx=0,cy=0,px=0,py=0,lastN=null;
 addEventListener('pointermove',e=>{
  mx=e.clientX;my=e.clientY;const t=e.target.closest?e.target:document.body;
  const cu=t.closest('[data-cursor]');if(cu){lab.textContent=cu.dataset.cursor;c.classList.add('on')}else c.classList.remove('on');
  if(peek){const n=t.closest('.cs-next-list a[data-img]');if(n!==lastN){lastN=n;if(n){peekImg.src=n.dataset.img;peek.classList.add('on')}else peek.classList.remove('on')}}
 },{passive:true});
 (function loop(){cx+=(mx-cx)*.2;cy+=(my-cy)*.2;px+=(mx-px)*.14;py+=(my-py)*.14;c.style.transform=`translate3d(${cx}px,${cy}px,0)`;if(peek)peek.style.transform=`translate3d(${px+30}px,${py-110}px,0)`;requestAnimationFrame(loop)})();
}

/* ---------- brief drawer (slides in from the right) ---------- */
const brief=$('#brief-dialog');
function shut(d){if(!d.open||d.classList.contains('closing'))return;if(reduced){d.close();return}d.classList.add('closing');setTimeout(()=>{d.classList.remove('closing');d.close()},430)}
function openBrief(svc){
 if(!brief)return;
 if(svc!==undefined){const want=svc.split('|').filter(Boolean);$$('input[name=service]',brief).forEach(i=>{i.checked=want.includes(i.value)})}
 brief.showModal();
}
document.addEventListener('click',e=>{const b=e.target.closest('[data-brief]');if(b){e.preventDefault();openBrief(b.dataset.service)}});
$$('dialog').forEach(d=>{
 d.addEventListener('cancel',e=>{e.preventDefault();shut(d)});
 d.addEventListener('click',e=>{if(e.target===d){const r=d.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)shut(d)}});
 $$('.close-dialog',d).forEach(b=>b.addEventListener('click',()=>shut(d)));
});
if(form){
 const status=$('#form-status');const setStatus=(t,k)=>{status.textContent=t;status.className=k||''};
 form.addEventListener('submit',async e=>{
  e.preventDefault();const data=new FormData(form);if(data.get('_gotcha'))return;
  const services=data.getAll('service');data.delete('service');data.set('services',services.join(', ')||'Not specified');
  if(form.action.includes('YOUR_FORM_ID')||!/^https?:/.test(form.action)){const body=`Name: ${data.get('name')}\nEmail: ${data.get('email')}\nPhone: ${data.get('phone')}\nCity: ${data.get('city')}\nServices: ${data.get('services')}\n\n${data.get('message')}`;const a=document.createElement('a');a.href=`mailto:${siteEmail}?subject=${encodeURIComponent('Stateart project brief — '+data.get('name'))}&body=${encodeURIComponent(body)}`;a.click();setStatus(urBrief?`ای میل ایپ میں اپنی درخواست بھیجیں۔ ایپ نہ کھلے تو ${siteEmail} پر رابطہ کریں۔`:`Your email app should open with the brief. If it didn’t, email ${siteEmail}.`);return}
  const btn=$('.submit',form);btn.disabled=true;setStatus(urBrief?'آپ کی درخواست بھیجی جا رہی ہے۔':'Sending your brief…');
  try{const cf=form.action.match(/contact-forms\/(\d+)\/feedback/);let body=data;if(cf){body=new FormData();[['your-name','name'],['your-email','email'],['your-phone','phone'],['your-city','city'],['your-services','services'],['your-message','message']].forEach(([k,f])=>body.set(k,data.get(f)||''));for(const key of ['gift-design','quote-design'])if(data.get(key)?.size)body.set(key,data.get(key));for(const key of ['sa_wa_ref','sa_wa_phone_ref','sa_email_updates'])if(data.has(key))body.set(key,data.get(key));body.set('_wpcf7',cf[1]);body.set('_wpcf7_unit_tag','wpcf7-f'+cf[1]+'-o1');body.set('_wpcf7_container_post','0');body.set('_wpcf7_locale','en_US');body.set('cf-turnstile-response',data.get('cf-turnstile-response')||'')}const r=await fetch(form.action,{method:'POST',body,headers:{Accept:'application/json'}});if(r.status===410&&data.has('sa_wa_phone_ref')){form.dispatchEvent(new Event('wa-expired'));setStatus(urBrief?'واٹس ایپ لنک کی مدت ختم ہو گئی ہے۔ فون نمبر لکھیں یا نیا لنک حاصل کریں۔':'WhatsApp link expired. Enter your phone number or request a new link.','error');return}if(r.status===403)throw 'captcha';if(!r.ok)throw 0;if(cf){const j=await r.json();if(j.status==='spam')throw 'captcha';if(j.status!=='mail_sent')throw 0}else if(/\/stateart\/v1\/brief\/?$/.test(new URL(form.action).pathname)){const j=await r.json();if(j.ok!==true)throw 0}document.dispatchEvent(new Event('stateart:brief-sent'));briefDone(data.get('name'));form.reset();setStatus('','')}
  catch(err){if(err==='captcha'){setStatus(urBrief?'براہ کرم تصدیق مکمل کر کے دوبارہ کوشش کریں۔':'Please complete the “I’m human” check and try again.','error');return}setStatus(urBrief?`درخواست نہیں بھیجی جا سکی۔ دوبارہ کوشش کریں یا ${siteEmail} پر ای میل کریں۔`:`Sorry, the brief didn’t send. Please try again, or email ${siteEmail}.`,'error')}
  finally{btn.disabled=false;if(window.turnstile&&window.saTsId!==undefined)try{window.turnstile.reset(window.saTsId)}catch(x){}}
 });
}

/* ---------- phone and tablet menu ---------- */
{
 const menu=$('#menu'),mBtn=$('.nav-menu');
 if(menu&&mBtn){
  let lastFocus=null;
  const openMenu=()=>{lastFocus=document.activeElement;menu.hidden=false;requestAnimationFrame(()=>requestAnimationFrame(()=>menu.classList.add('open')));mBtn.setAttribute('aria-expanded','true');document.body.classList.add('locked');setTimeout(()=>$('.menu-close',menu).focus(),60)};
  const closeMenu=keep=>{menu.classList.remove('open');mBtn.setAttribute('aria-expanded','false');document.body.classList.remove('locked');setTimeout(()=>{if(!menu.classList.contains('open'))menu.hidden=true},reduced?0:750);if(!keep&&lastFocus)lastFocus.focus()};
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


// Use the rendered FAQ content so changes in WordPress are searchable immediately.
(()=>{
 const input=document.getElementById('faq-query');
 if(!input)return;
 const search=input.closest('.faq-search');
 const clear=search.querySelector('button');
 const status=search.querySelector('[role=status]');
 const layout=document.querySelector('.faq-layout');
 const dialog=document.getElementById('brief-dialog');
 const ask=document.createElement('button');
 ask.type='button';
 ask.className='view-all';
 ask.textContent=urBrief?'ہماری ٹیم سے پوچھیں ←':'Ask our team →';
 ask.hidden=true;
 search.append(ask);
 let lastPrefill='';
 function askTeam(){
  if(!layout.hidden||!dialog||dialog.open||!input.value.trim())return;
  const message=dialog.querySelector('textarea[name="message"]');
  if(message&&(!message.value||message.value===lastPrefill)){
   message.value=lastPrefill=input.value.trim();
   message.dispatchEvent(new Event('input',{bubbles:true}));
  }
  document.querySelector('.nav-brief[data-brief]').click();
 }
 ask.addEventListener('click',askTeam);
 const normalize=text=>text.toLowerCase()
  .replace(/sign\s*boards?\b/g,'signboard')
  .replace(/\b(costs?|prices?|rates?|pricing)\b/g,'price')
  .replace(/\b(customized|customised)\b/g,'custom')
  .replace(/\b(visiting|business) cards?\b/g,'business card')
  .replace(/[^\p{L}\p{N}]+/gu,' ').trim();
 const groups=Array.from(layout.querySelectorAll('.faq-groups section'),section=>{
  const link=layout.querySelector('a[href="#'+section.id+'"]');
  const name=section.querySelector('h2').textContent;
  const aliases={
   'faq-signage':'Lahore Pakistan',
   'faq-festive-decor':'Ramadan decoration items Pakistan',
   'faq-corporate-gifts':'custom corporate gifts Pakistan'
  };
  const items=Array.from(section.querySelectorAll('details'),el=>({
   el,text:normalize([name,aliases[section.id]||'',el.querySelector('summary h3').textContent,el.querySelector('p').textContent].join(' '))
  }));
  return {section,link,items};
 });
 function filter(event){
  const terms=normalize(input.value).split(' ').filter(Boolean);
  let total=0;
  for(const {section,link,items} of groups){
   let count=0;
   for(const {el,text} of items){
    el.hidden=!terms.every(term=>text.includes(term));
    if(!el.hidden)count++;
   }
   section.hidden=link.hidden=count===0;
   link.querySelector('span').textContent=count;
   total+=count;
  }
  layout.hidden=total===0;
  ask.hidden=!!total||!dialog;
  clear.hidden=!input.value;
  status.textContent=urBrief?(!total?'کوئی سوال نہیں ملا۔ دوسرے الفاظ تلاش کریں یا ہماری ٹیم سے پوچھیں۔':terms.length?'متعلقہ سوالات کی تعداد '+total:''):!total?'No matching questions. Try another search or ask our team.':
   terms.length ? total+(total===1?' matching question':' matching questions') : '';
 }
 clear.addEventListener('click',()=>{input.value='';filter();input.focus()});
 input.addEventListener('input',filter);
 input.addEventListener('keydown',event=>{
  if(event.key==='Escape'&&input.value){event.preventDefault();clear.click()}
  if(event.key==='Enter'&&!event.isComposing){
   if(layout.hidden){event.preventDefault();askTeam();return}
   const first=layout.querySelector('details:not([hidden]) summary');
   if(first){event.preventDefault();first.focus();first.scrollIntoView({block:'center'})}
  }
 });
 search.hidden=false;
 filter();
})();
