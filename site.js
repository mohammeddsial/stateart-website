/* Stateart site behaviour. Widehue-style motion, written from scratch, no libraries. */
{
const $=(s,c=document)=>c.querySelector(s),$$=(s,c=document)=>[...c.querySelectorAll(s)];
/* contact email: info@ + this site's domain; stateart.pk on preview hosts */
const siteHost=location.hostname.replace(/^www\./,''),siteEmail=(/(^|\.)stateart\.pk$/.test(siteHost)?'info@'+siteHost:'info@stateart.pk');
const clamp=(v,a,b)=>Math.min(b,Math.max(a,v));
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const root=document.documentElement;
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine=matchMedia('(hover:hover) and (pointer:fine)').matches;

/* ---------- content ---------- */
const logoNames=['Microsoft','Intel','Savour Foods','HTC','i-mate','Client crest','OZ Developers','Lahore Sky','Bahria Sky','Wise Wheels','Simba Dickie Group','Wasl','Al-Futtaim Group','Al Masraf','Mubadala','Emirates Global Aluminium','RTA Dubai','Leo Burnett','Doyle Dane Bernbach','Department of Economic Development','Client crest','AquaSafe','Emax','Nedaa','Department of Municipal Affairs','TDIC','Tech Work','Onic','Time Machine','Stoon','Aries Filmworks','MRM','Wise Market','Government of Punjab','GetGroup','Aesthetica Clinic','Landmark Retail','IDC','Flippin Pizza','Technoor','Team 9','Kingdom Group','Dubai Electricity & Water Authority','Studio 5D','PROW','Ginza','Cover Me','CompuMSTR','Pearl-Continental','Muhafiz City','School crest','Socioon','Victoria’s','Al Asal Developers','Master Plastic Pack','Wise Pakistan','Lahore crest','GBA Group','GlobBiz Avenue Gwadar','The Grand City','Gwadar CPEC Holding','Smart Green Farms'];
const logo=i=>`img/logos/${String(i).padStart(2,'0')}.webp`;
// name, type, location, hover image
const index=[
 ['Wasl','Brand / Real estate','Dubai, UAE','img/case-wasl.jpg'],
 ['Al Masraf','Brand / Banking','UAE','img/case-almasraf.jpg'],
 ['RTA','Campaign / Government','Dubai, UAE',logo(16)],
 ['PROW','Exhibition / Cybersecurity','UAE','img/case-prow.jpg'],
 ['Mubadala','Brand','Abu Dhabi, UAE',logo(14)],
 ['EGA','Brand / Metals','UAE',logo(15)],
 ['DEWA','Campaign / Utilities','Dubai, UAE',logo(42)],
 ['Al-Futtaim','Brand / Retail','Dubai, UAE',logo(12)],
 ['TDIC','Brand / Tourism','Abu Dhabi, UAE',logo(25)],
 ['Emax','Campaign / Retail','UAE',logo(22)],
 ['Pearl-Continental','Campaign / Hospitality','Pakistan',logo(48)],
 ['Savour Foods','Campaign / F&B','Pakistan',logo(2)],
 ['Gwadar CPEC Holding','Brand / Real estate','Gwadar, Pakistan',logo(60)],
 ['Smart Green Farms','Brand / Real estate','Lahore, Pakistan',logo(61)]
];
const industries=['Automotive','Bakeries','Catering','Clinics','Consultancy','Dental services','Energy','Engineering','Events','Exhibitions','Fashion','Food & beverage','Finance','Free zones','Government','Healthcare','Homeland security','Hospitality','Information tech','Leisure & entertainment','Legal','Logistics','Lubricants','Media','Metals','Oil & gas','Real estate','Retail','Schools','Special needs','Supply chain','Sustainable living','Telecom','Training','Travel','Universities','Urban development','Tobacco'];
const brandSteps=['Detailed project briefing','Ideation and concepts','Presentation with written rationale','Up to three rounds of feedback','Finalisation and sign-off','Supply of digital brand assets'];
const campSteps=['Client briefing session','Strategic planning','Studio brainstorming','Creative director approval','Milestone updates','Weekly status report'];
const prodSteps=['Concept development','Filming with a professional crew','Uncompressed editing','Graphics and animation','Quality assurance','Timely delivery'];
const ico={
 a:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="22" cy="22" r="18"/><circle cx="22" cy="22" r="9"/><path d="M22 4v36M4 22h36"/></svg>',
 b:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M22 4l16 9v18l-16 9-16-9V13z"/><path d="M6 13l16 9 16-9M22 22v18"/></svg>',
 c:'<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="6" y="6" width="32" height="32" rx="16"/><rect x="14" y="14" width="16" height="16"/></svg>'
};
const packs={"print": [{"i": "a", "t": "Printing", "s": "Offset printing, Digital printing", "d": "From one box of business cards to a city-wide campaign, we design, proof, print and deliver from our own production unit in Lahore.", "box": ["Business cards, letterheads and full stationery sets", "Brochures, catalogues, company profiles and annual reports", "Flyers, posters and leaflets for campaigns", "Packaging, boxes, labels and stickers", "Flex, vinyl and banner printing in large format", "Standees, roll-ups, backdrops and event print", "Corporate gifts and branded merchandise"], "p": ["Brief: you tell us the quantity, size, paper and deadline.", "Design or file check: our studio designs it, or checks your files for print.", "Proof: you approve a digital or physical proof before anything is printed.", "Print and finish: cutting, binding, lamination, foiling or die-cutting as needed.", "Delivery: to your office, shop or event site."], "u": "https://stateart.pk/services/printing/"}, {"i": "b", "t": "Signage", "s": "Shop signboards, 3D letters", "d": "We design, fabricate and install signage for shops, offices, showrooms and buildings, from a single signboard to a full branch rollout.", "box": ["Shop front signboards and fascia", "3D acrylic, steel and brass letters", "LED, neon and backlit light-box signs", "Panaflex and flex face signboards", "Office reception logos and interior signage", "Wayfinding, directional and safety signs", "Pylon, pole and building signs"], "p": ["Site survey: we measure the wall or space and check power and access.", "Design: placement, size and material options with a visual on your site photo.", "Approval: you sign off the design and material.", "Fabrication: made at our production unit.", "Installation: our team fixes, wires and tests on site."], "u": "https://stateart.pk/services/signage/"}, {"i": "c", "t": "Outdoor advertising", "s": "Billboards, Streamers", "d": "We plan, design, print and install outdoor and on-ground advertising, so a campaign goes from idea to the street with one team.", "box": ["Billboards and hoardings", "Streamers, pole signs and bunting", "Mall, retail and in-store branding", "Vehicle and fleet branding", "Shop and market branding drives", "Event, exhibition and activation branding", "Campaign creative for outdoor and print"], "p": ["Plan: the audience, areas and formats that suit your budget.", "Create: campaign design adapted to each size and site.", "Produce: printing and fabrication at our production unit.", "Install: our team puts it up and sends photo proof.", "Maintain and remove: on the dates agreed."], "u": "https://stateart.pk/services/outdoor-advertising/"}, {"i": "a", "t": "Corporate gifts & awards", "s": "Gift sets, Branded merchandise", "d": "We source, brand and pack corporate gift sets, merchandise and uniforms, and make award shields, plaques and frames for events and recognition.", "box": ["Executive gift boxes with diaries, bottles and pens", "Branded bags, mugs, keychains and power banks", "Jackets, caps, safety vests and helmets with your logo", "Award shields, plaques and souvenirs", "Framing for shirts, certificates and memorabilia", "Custom gift packaging and inserts"], "p": ["Brief: quantity, budget and who it is for.", "Options and samples.", "Branding by printing, embroidery or engraving.", "Packing and delivery."], "u": "https://stateart.pk/services/corporate-gifts/"}, {"i": "b", "t": "Packaging design", "s": "Box design, Rigid boxes", "d": "We design packaging and print it: product boxes, rigid gift boxes, kraft tubes, paper bags, sleeves and labels, with inserts and finishes such as foil and embossing.", "box": ["Packaging design and dielines", "Product and mailer boxes", "Rigid gift boxes with inserts", "Kraft tubes and cylinders", "Paper and gift bags", "Labels, sleeves and stickers"], "p": ["Brief: product size, quantity and style.", "Design and dieline.", "Sample or mock-up for approval.", "Printing, die-cutting and finishing.", "Delivery."], "u": "https://stateart.pk/services/packaging/"}], "events": [{"i": "a", "t": "Events & stages", "s": "Stages & backdrops, Truss & LED screens", "d": "We plan, print, build and light event setups for corporate launches, signing ceremonies, conferences, sports finals, weddings and public events, and our team stays on site until the event ends.", "box": ["Stages, risers and printed backdrops", "Truss structures, entry gates and photo walls", "LED screens, sound and stage lighting", "Step-and-repeat media walls and welcome walls", "Hall decor, table setups and directional signage", "Branded games and activations such as spin wheels", "Opening and ground-breaking ceremony setups"], "p": ["Brief: date, venue, guest count and the look you want.", "Design: 3D view of the stage, backdrop and entry.", "Production: print, fabrication and equipment booking.", "Setup: our crew builds and tests everything on site a day ahead where possible.", "Event day and dismantling: we stay on site, then clear the venue."], "u": "https://stateart.pk/services/events-stages/"}, {"i": "b", "t": "Exhibition stands", "s": "Exhibition stands, Kiosks", "d": "We design and build exhibition stands, mall kiosks, product displays and point-of-sale units, then install them at the venue or in your stores.", "box": ["Custom exhibition stands for expos and trade shows", "Mall kiosks and pop-up stalls", "Product display units and gondola ends", "Point-of-sale stands, shelf branding and dispensers", "Backlit panels and lightboxes for stands", "Storage, counters and meeting areas inside the stand"], "p": ["Brief: event, stand size and what you want to show.", "Design: 3D stand design and material plan for approval.", "Fabrication: built and printed in our workshop.", "Installation: set up at the venue before opening.", "Dismantling and storage when the show ends."], "u": "https://stateart.pk/services/exhibition-stands/"}, {"i": "c", "t": "Sculptures & monuments", "s": "Statues & busts, Landmark monuments", "d": "We design and make statues, busts, life-size heritage scenes and landmark monuments for housing societies, parks, roundabouts and corporate campuses, then install them on site.", "box": ["Statues and busts in stone finish or fibreglass", "Life-size heritage and cultural scenes", "Landmark monuments and entrance features", "Roundabout and park installations", "Lettering and plaques for monuments"], "p": ["Concept sketch or 3D model for approval.", "Sculpting and moulding.", "Finishing and painting.", "Foundation and installation on site."], "u": "https://stateart.pk/services/sculptures-monuments/"}, {"i": "a", "t": "Festive & Ramadan decor", "s": "Ramadan & Eid decor, Light installations", "d": "We design, fabricate and install festive decor for Ramadan, Eid, Independence Day and other seasons, for malls, housing societies, hotels, roads and roundabouts.", "box": ["Ramadan and Eid arches, lanterns and crescents", "LED and neon greeting installations", "Roundabout and road decor", "Mall atriums, lobbies and entrances", "Photo spots and seasonal stages", "Installation, maintenance and removal after the season"], "p": ["Brief: location, season and budget.", "Design: concept and 3D views.", "Fabrication and lighting in our workshop.", "Night-time installation and testing.", "Maintenance during the season and removal after."], "u": "https://stateart.pk/services/festive-decor/"}], "build": [{"i": "a", "t": "Branding", "s": "Logo design, Brand identity", "d": "We build brand identities and then make them real in print, signage and spaces, so nothing gets lost between the design and the final product.", "box": ["Logo design and brand identity", "Brand guidelines", "Stationery and company profiles", "Packaging design", "Office, shop and showroom branding", "Social media and digital design", "Brand refresh for existing businesses"], "p": ["Discover: your business, audience and competitors.", "Concept: two or three identity directions.", "Refine: one direction developed into a full system.", "Guidelines: rules for colours, type and use.", "Roll out: print, signage and digital, made by us."], "u": "https://stateart.pk/services/branding/"}, {"i": "b", "t": "Project execution", "s": "Retail rollouts, Exhibition stands", "d": "We take a branding or advertising project from plan to handover: survey, design, production, installation and snag list, with one team accountable.", "box": ["Shop, showroom and office branding fit-outs", "Exhibition stands and kiosks", "Event stages, backdrops and setups", "Multi-branch retail branding rollouts", "Interior graphics, wall wraps and frosting", "Site surveys, installation and maintenance"], "p": ["Survey: measurements, photos and site conditions.", "Plan: drawings, materials, budget and timeline.", "Produce: printing and fabrication at our production unit.", "Install: on-site work by our own team.", "Handover: final check, snag fixes and photos."], "u": "https://stateart.pk/services/project-execution/"}, {"i": "c", "t": "Interiors & fit-outs", "s": "Restaurants & cafes, Retail stores", "d": "We design interiors in 3D, then carry out the fit-out: false ceilings, lighting, wall finishes, branded walls, counters and furniture for restaurants, shops and offices.", "box": ["3D interior design and walkthrough views", "Restaurant, cafe and food-court fit-outs", "Retail store and showroom interiors", "Office, lobby and corridor interiors", "False ceilings, lighting and wall finishes", "Branded walls, neon and graphic murals", "Counters, seating and custom furniture"], "p": ["Site visit and measurements.", "Concept and 3D design for approval.", "Bill of quantities and timeline.", "Fit-out by our team with regular site updates.", "Handover with signage and branding in place."], "u": "https://stateart.pk/services/interiors-fit-outs/"}, {"i": "a", "t": "Architectural models", "s": "Building models, Master plans", "d": "We make detailed scale models of towers, housing schemes, malls and mosques for sales centres, exhibitions and launches, with working lights, landscaping, cars and display cases.", "box": ["Scale models of towers, apartments and commercial buildings", "Master plan models for housing societies", "Interior lighting and night-view effects", "Landscaping, roads, cars and people to scale", "Glass display cases and branded bases", "Repair and update of existing models"], "p": ["Brief: drawings, scale and size of the model.", "Plan: material, lighting and timeline.", "Build: cut, assembled and finished by hand.", "Lighting and landscaping.", "Delivery and placement at your sales centre or event."], "u": "https://stateart.pk/services/architectural-models/"}]};
const projects={
 wasl:['Branding · Real estate','Wasl Properties','Branding for a leading real estate entity in Dubai, built in partnership with the Dubai Real Estate Corporation. A testament to effective branding and strategic partnership.'],
 almasraf:['Brand, customer and employee experience · Banking','Al Masraf','Brand strategy, portfolio architecture, messaging, visual identity and guidelines, verbal branding, signage, customer journey mapping, service design, EVP and culture activation, and campaign production for a bank modernizing joint economic ventures among the UAE, Libya and Algeria.'],
 rta:['Customer experience and campaign · Government','RTA Dubai','Customer and employee experience activation, internal and external branding, and campaign assets across print ads, OOH, lamp posts and wayfinders for Dubai’s Roads and Transport Authority.'],
 prow:['Brand experience and campaign · Cybersecurity','PROW Information Technology','Brand activation plan, exhibition experience design and branding, concept and creative copy and graphic design for a regional leader in cybersecurity, information security and data management.'],
 media:['Service','Media planning','Our media team plans with statistics from monitoring companies and professional knowledge, using every major planning tool to make your spend effective.'],
 digital:['Service','Digital media marketing','Customised marketing plans and flexible packages for SEO, social media, Google and YouTube. We make your brand prominent at the right time, on the right screen.'],
 tv:['Service','TV production','Broadcast-quality TV commercials, infomercials and documentaries, with advanced cameras, lighting, cranes, a professional crew, uncompressed editing, graphics and animation.'],
 design:['Service','Creative & design','Big ideas at a bigger scale, with high efficiency. Brochures, giveaways, stationery, packaging and outdoor displays like hoardings.'],
 pr:['Service','PR services','Press conferences, press releases, interviews in newspapers and on TV channels, and promotional campaigns through cross-promotion with other brands.']
};

/* ---------- render ---------- */
$('#names').innerHTML=index.map(([n,t,l,img])=>`<li data-img="${esc(img)}"><span class="t">${esc(t)}</span><span class="n"><span>${esc(n)}</span></span><span class="l">${esc(l)}</span></li>`).join('');
$('#industries').innerHTML=industries.map(x=>`<li>${esc(x)}</li>`).join('');
{const all=logoNames.map((n,i)=>i),per=Math.ceil(all.length/3);
 $('#logo-rows').innerHTML=[0,1,2].map(r=>{const ids=all.slice(r*per,r*per+per);const tile=(i,dup)=>`<div class="logo-tile"${dup?' aria-hidden="true"':''}><img src="${logo(i)}" alt="${dup?'':esc(logoNames[i])}" loading="lazy"></div>`;return `<div class="logo-row${r%2?' rev':''}">${ids.map(i=>tile(i)).join('')}${ids.map(i=>tile(i,1)).join('')}</div>`}).join('')}
function renderPacks(key,animate){
 const box=$('#packs');
 box.innerHTML=packs[key].map((p,k)=>`<article class="pack${k===0?' open':''}"><button class="pack-head" aria-expanded="${k===0}"><div class="pack-ico">${ico[p.i]}</div><h3>${esc(p.t)}: <span>${esc(p.s)}</span></h3><p>${esc(p.d)}</p></button><div class="pack-body"><div class="pack-inner"><div class="pack-cols"><div><h4>WHAT WE DO</h4><ul>${p.box.map(x=>`<li>${esc(x)}</li>`).join('')}</ul></div><div><h4>HOW IT WORKS</h4><ul>${p.p.map(x=>`<li>${esc(x)}</li>`).join('')}</ul></div></div><div class="pack-ready"><b>Price: on quote</b><p>Every job is sized to your brief. Tell us what you need and we reply with a quote.</p><div class="btns"><button class="btn" data-brief>Get a quote</button>${p.u?`<a class="u" href="${esc(p.u)}">See ${esc(p.t)}</a>`:''}<a class="u" href="mailto:${siteEmail}">Email us</a></div></div></div></div></article>`).join('');
 if(animate){box.classList.remove('swap');void box.offsetWidth;box.classList.add('swap')}
}
renderPacks('print');
$$('[role=tab]').forEach(t=>t.addEventListener('click',()=>{$$('[role=tab]').forEach(x=>x.setAttribute('aria-selected',String(x===t)));renderPacks(t.dataset.tab,true)}));
$('#packs').addEventListener('click',e=>{const h=e.target.closest('.pack-head');if(!h)return;const p=h.parentElement,open=!p.classList.contains('open');$$('.pack',$('#packs')).forEach(x=>{x.classList.remove('open');$('.pack-head',x).setAttribute('aria-expanded','false')});if(open){p.classList.add('open');h.setAttribute('aria-expanded','true')}});

/* ---------- dialogs and form ---------- */
const brief=$('#brief-dialog'),proj=$('#project-dialog');
/* drawer v1 */
function shut(d){if(!d||!d.open||d.classList.contains('closing'))return;if(reduced||!d.classList.contains('drawer')){d.close();return}d.classList.add('closing');setTimeout(()=>{d.classList.remove('closing');d.close()},430)}
document.addEventListener('click',e=>{const b=e.target.closest('[data-brief]');if(!b)return;e.preventDefault();const sv=b.dataset.service;if(sv!==undefined){const want=sv.split('|').filter(Boolean);$$('input[name=service]',brief).forEach(i=>{i.checked=want.includes(i.value)})}if(proj&&proj.open)proj.close();brief.showModal()});
$$('dialog').forEach(d=>d.addEventListener('cancel',e=>{e.preventDefault();shut(d)}));
$$('.close-dialog').forEach(b=>b.addEventListener('click',()=>shut(b.closest('dialog'))));
$$('dialog').forEach(d=>d.addEventListener('click',e=>{if(e.target===d){const r=d.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)shut(d)}}));
$$('[data-project]').forEach(c=>{c.dataset.cursor='View';c.addEventListener('click',e=>{if(c.getAttribute('href')!=='#')return;e.preventDefault();const [k,t,d]=projects[c.dataset.project];$('#project-kind').textContent=k;$('#project-title').textContent=t;$('#project-description').textContent=d;proj.showModal()})});
$('#project-brief').addEventListener('click',()=>{proj.close();brief.showModal()});
const form=$('#brief-form'),status=$('#form-status'),fallback=siteEmail;$$('a[href^="mailto:info@stateart.pk"]').forEach(a=>{a.href='mailto:'+siteEmail;if(a.textContent.includes('@'))a.textContent=siteEmail});
const setStatus=(t,k)=>{status.textContent=t;status.className=k||''};
form.addEventListener('submit',async e=>{
 e.preventDefault();const data=new FormData(form);if(data.get('_gotcha'))return;
 const services=data.getAll('service');data.delete('service');data.set('services',services.join(', ')||'Not specified');
 if(form.action.includes('YOUR_FORM_ID')){const body=`Name: ${data.get('name')}\nEmail: ${data.get('email')}\nPhone: ${data.get('phone')}\nCity: ${data.get('city')}\nServices: ${data.get('services')}\n\n${data.get('message')}`;const a=document.createElement('a');a.href=`mailto:${fallback}?subject=${encodeURIComponent('Stateart project brief — '+data.get('name'))}&body=${encodeURIComponent(body)}`;a.click();setStatus(`Your email app should open with the brief. If it didn’t, email ${fallback}.`);return}
 const btn=$('.submit',form);btn.disabled=true;setStatus('Sending your brief…');
 try{const cf=form.action.match(/contact-forms\/(\d+)\/feedback/);let body=data;if(cf){body=new FormData();[['your-name','name'],['your-email','email'],['your-phone','phone'],['your-city','city'],['your-services','services'],['your-message','message']].forEach(([k,f])=>body.set(k,data.get(f)||''));body.set('_wpcf7',cf[1]);body.set('_wpcf7_unit_tag','wpcf7-f'+cf[1]+'-o1');body.set('_wpcf7_container_post','0');body.set('_wpcf7_locale','en_US');body.set('cf-turnstile-response',data.get('cf-turnstile-response')||'')}const r=await fetch(form.action,{method:'POST',body,headers:{Accept:'application/json'}});if(r.status===403)throw 'captcha';if(!r.ok)throw 0;if(cf){const j=await r.json();if(j.status==='spam')throw 'captcha';if(j.status!=='mail_sent')throw 0}briefDone(data.get('name'));form.reset();setStatus('','')}
 catch(err){if(err==='captcha'){setStatus('Please complete the “I’m human” check and try again.','error');return}setStatus(`Sorry, the brief didn’t send. Please try again, or email ${fallback}.`,'error')}
 finally{btn.disabled=false;if(window.turnstile&&window.saTsId!==undefined)try{window.turnstile.reset(window.saTsId)}catch(x){}}
});
$('#year').textContent=new Date().getFullYear();

/* ---------- hero slideshow ---------- */
const slidesImg=$$('#hero-media img');let si=0,heroTimer=null;
slidesImg[0].classList.add('on');
const nextSlide=()=>{slidesImg[si].classList.remove('on');si=(si+1)%slidesImg.length;slidesImg[si].classList.add('on')};
const pauseBtn=$('#hero-pause');
function play(on){clearInterval(heroTimer);if(on)heroTimer=setInterval(nextSlide,2600);pauseBtn.setAttribute('aria-pressed',String(!on));pauseBtn.setAttribute('aria-label',on?'Pause slideshow':'Play slideshow');pauseBtn.textContent=on?'Ⅱ':'▷'}
pauseBtn.addEventListener('click',()=>play(pauseBtn.getAttribute('aria-pressed')==='true'));
if(!reduced)play(true);else play(false);

/* ---------- statement slider ---------- */
const sl=$$('.slide'),dots=$('#dots');let cur=0,slTimer;
dots.innerHTML=sl.map((_,i)=>`<button aria-label="Statement ${i+1}"></button>`).join('');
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
let arrived=false;try{arrived=sessionStorage.getItem('saWipe')==='1';sessionStorage.removeItem('saWipe')}catch(x){}
const loader=$('#loader');if(arrived){loader.remove();root.classList.add('ready')}else{document.body.classList.add('locked');
requestAnimationFrame(()=>loader.classList.add('lit'));
let left=false;const t0=performance.now();
function leave(){if(left)return;const wait=Math.max(0,1400-(performance.now()-t0));left=true;setTimeout(()=>{loader.classList.add('out');document.body.classList.remove('locked');root.classList.add('ready');setTimeout(()=>loader.remove(),1300)},wait)}
['wheel','touchmove','keydown','pointerdown'].forEach(ev=>addEventListener(ev,leave,{once:true,passive:true}));
setTimeout(leave,3400);}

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

/* ---------- wipe on in-page links ---------- */
const wipe=document.createElement('div');wipe.className='wipe';wipe.setAttribute('aria-hidden','true');wipe.innerHTML='<i></i><i></i><i></i><i></i><i></i>';document.body.append(wipe);
let wiping=false;
if(arrived){wipe.className='wipe cover instant';requestAnimationFrame(()=>requestAnimationFrame(()=>{wipe.className='wipe cover uncover';setTimeout(()=>{wipe.className='wipe'},900)}))}
addEventListener('pageshow',e=>{if(e.persisted){wipe.className='wipe';wiping=false}});
/* leaving for another page (case studies): colour wipe, then go */
document.addEventListener('click',e=>{const a=e.target.closest('a[href]');if(!a||e.defaultPrevented||e.button||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey||a.target||a.hasAttribute('download')||a.hasAttribute('data-brief'))return;const h=a.getAttribute('href');if(h.startsWith('#'))return;const u=new URL(h,location.href);if(!/^https?:|^file:/.test(u.protocol)||u.origin!==location.origin||u.pathname===location.pathname)return;e.preventDefault();try{sessionStorage.setItem('saWipe','1')}catch(x){}wipe.className='wipe cover';setTimeout(()=>{location.href=u.href},700)});
document.addEventListener('click',e=>{
 const a=e.target.closest('a[href^="#"]');if(!a||e.defaultPrevented)return;const id=a.getAttribute('href');if(id.length<2)return;const el=$(id);if(!el)return;
 e.preventDefault();if(wiping)return;wiping=true;wipe.className='wipe cover';
 setTimeout(()=>{jump(id==='#home'?0:el.getBoundingClientRect().top+scrollY-(id==='#intro'?0:80));history.replaceState(null,'',id);if(!el.hasAttribute('tabindex'))el.setAttribute('tabindex','-1');el.focus({preventScroll:true});wipe.className='wipe cover uncover';setTimeout(()=>{wipe.className='wipe';wiping=false},760)},720);
});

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
 const lab=$('span',c),peek=$('.index-peek'),peekImg=$('img',peek);
 let mx=0,my=0,cx=0,cy=0,sx=0,sy=0,px=0,py=0,lastSvc=null,lastName=null;
 addEventListener('pointermove',e=>{
  mx=e.clientX;my=e.clientY;const t=e.target.closest?e.target:document.body;
  const cu=t.closest('[data-cursor]');if(cu){lab.textContent=cu.dataset.cursor;c.classList.add('on')}else c.classList.remove('on');
  const s=t.closest('.svc a');
  if(s!==lastSvc){lastSvc=s;lastSvcGlobal=s;trail(s)}
  const n=t.closest('.names li');
  if(n!==lastName){lastName=n;if(n){peekImg.src=n.dataset.img;peek.classList.toggle('logo',n.dataset.img.includes('/logos/'));peek.classList.add('on')}else peek.classList.remove('on')}
 },{passive:true});
 (function loop(){cx+=(mx-cx)*.2;cy+=(my-cy)*.2;sx+=(mx-sx)*.12;sy+=(my-sy)*.12;px+=(mx-px)*.14;py+=(my-py)*.14;
  c.style.transform=`translate3d(${cx}px,${cy}px,0)`;peek.style.transform=`translate3d(${px-150}px,${py-110}px,0)`;requestAnimationFrame(loop)})();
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
 const msg=f.dataset.thanks||'Our Client Servicing team will contact you within the next 120 minutes.';
 p.innerHTML=`<div class="bd-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div><h3>Thank you${name?', '+e(String(name).split(' ')[0]):''}.</h3><p>Your brief is with us. ${e(msg)}</p><button type="button" class="btn bd-again">Send another brief</button>`;
 f.hidden=true;if(h)h.hidden=true;p.hidden=false;p.querySelector('.bd-again').onclick=()=>{p.hidden=true;f.hidden=false;if(h)h.hidden=false;f.querySelector('input,textarea')?.focus()};p.querySelector('.bd-again').focus({preventScroll:true})}

/* brief form: validation + CAPTCHA (Cloudflare Turnstile when a site key is set) */
(()=>{const f=document.getElementById('brief-form');if(!f)return;f.noValidate=true;
 const msgs={email:'Please enter a valid email, e.g. name@company.com',name:'Please enter your full name',phone:'Please enter a phone number, e.g. 0300 1234567',message:'Tell us a little more: at least 15 characters',service:'Pick at least one service',captcha:'Please complete the “I’m human” check'};
 const field=n=>f.querySelector(`[name="${n}"]`);
 const holder=n=>n==='service'?f.querySelector('fieldset'):n==='captcha'?f.querySelector('.ts-box'):field(n).closest('label');
 const setErr=(n,on)=>{const h=holder(n);if(!h)return;let e=h.querySelector(':scope > .f-err');if(on){if(!e){e=document.createElement('span');e.className='f-err';e.id='err-'+n;h.appendChild(e)}e.textContent=msgs[n];h.classList.add('invalid')}else{if(e)e.remove();h.classList.remove('invalid')}
  const el=n==='service'||n==='captcha'?null:field(n);if(el){el.setAttribute('aria-invalid',on?'true':'false');on?el.setAttribute('aria-describedby','err-'+n):el.removeAttribute('aria-describedby')}};
 const checks={email:()=>/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(field('email').value.trim()),name:()=>field('name').value.trim().length>=2&&!/\d{3,}/.test(field('name').value),phone:()=>field('phone').value.replace(/\D/g,'').length>=7,message:()=>field('message').value.trim().length>=15,service:()=>!!f.querySelector('input[name=service]:checked'),captcha:()=>!f.querySelector('.ts-box')||!!(f.querySelector('[name="cf-turnstile-response"]')||{}).value};
 const run=(names,show)=>{let first=null;names.forEach(n=>{const ok=checks[n]();if(show)setErr(n,!ok);if(!ok&&!first)first=n});return first};
 const all=Object.keys(checks);const touched=new Set();
 f.addEventListener('submit',e=>{all.forEach(n=>touched.add(n));const bad=run(all,true);if(bad){e.preventDefault();e.stopImmediatePropagation();const st=document.getElementById('form-status');if(st){st.textContent='Please fix the highlighted fields.';st.className='error'}const el=bad==='service'?f.querySelector('input[name=service]'):bad==='captcha'?null:field(bad);el&&el.focus()}},true);
 ['email','name','phone','message'].forEach(n=>{const el=field(n);el.addEventListener('blur',()=>{if(el.value.trim()){touched.add(n);setErr(n,!checks[n]())}});el.addEventListener('input',()=>{if(touched.has(n))setErr(n,!checks[n]())})});
 f.addEventListener('change',e=>{if(e.target.name==='service'&&touched.has('service'))setErr('service',!checks.service())});
 const key=f.dataset.turnstile;if(key){const box=document.createElement('div');box.className='ts-box';f.querySelector('.submit').before(box);
  window.saTurnstile=()=>{window.saTsId=window.turnstile.render(box,{sitekey:key,action:'brief',theme:'light',callback:()=>setErr('captcha',false)})};
  const s=document.createElement('script');s.src='https://challenges.cloudflare.com/turnstile/v0/api.js?onload=saTurnstile&render=explicit';s.async=true;s.defer=true;document.head.appendChild(s)}
})();

/* Contact links open the brief form full page */
(()=>{const d=document.getElementById("brief-dialog");if(!d||!d.showModal)return;document.addEventListener("click",e=>{const a=e.target.closest("a[href$=\"#contact\"]");if(!a||a.hasAttribute("data-brief")||e.button||e.metaKey||e.ctrlKey)return;e.preventDefault();d.classList.add("full");if(!d.open)setTimeout(()=>d.showModal(),a.closest(".menu")?260:0)},true);d.addEventListener("close",()=>d.classList.remove("full"))})();
