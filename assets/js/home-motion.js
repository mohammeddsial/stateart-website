/* Home page motion: logo mosaic, service pills fly-in. */
(()=>{
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const SHAPES=['sq','circle','leaf','arch','tri','quarter','diamond','bite'];
 const TONES=4,STEP_MS=1100,GAP=2,ROWS=3,NARROW=800,FILLED=.76,MOVES=5,SWAPS=3,RESIZE_EVERY=7,BELOW_LOGOS=480;
 const pick=n=>Math.floor(Math.random()*n);
 const el=(tag,cls)=>{const e=document.createElement(tag);e.className=cls;if(tag!=='a')e.setAttribute('aria-hidden','true');return e};
 const dress=cell=>{cell.dataset.shape=SHAPES[pick(SHAPES.length)];cell.dataset.tone=pick(TONES)};
 let timer=null,watcher=null;
 const roomy=matchMedia('(min-width:901px) and (min-height:600px) and (prefers-reduced-motion: no-preference)');
 const stop=()=>{clearInterval(timer);if(watcher)watcher.disconnect()};

 /* Logo puzzle: three lines with gaps. Tiles slide up, down, left or right into a gap,
    new ones drop from above, and the block narrows to NARROW px and widens again. */
 window.stateartMosaic=rows=>{
  stop();
  rows.classList.add('mosaic');
  const logos=[...rows.querySelectorAll('.logo-tile:not([aria-hidden])')];
  const items=[];
  logos.forEach((logo,i)=>{
   items.push(logo);
   if(i%2){const shape=el('span','logo-tile shape');dress(shape);items.push(shape)}
  });
  /* a small Stateart logo in a white square holds the middle of the middle row */
  const mark=document.querySelector('.nav-logo svg'),heart=el('span','mosaic-heart');
  if(mark)heart.append(mark.cloneNode(true));
  rows.replaceChildren(...items,heart);
  /* on a desktop screen the cells shrink so logos, score and slider share one screen */
  /* phones and tablets show whole columns, so no logo is cut at the edge */
  const wide=rows.parentElement.clientWidth||innerWidth,per=wide<=900?(wide<600?3:5):0;
  const cell=per?Math.floor((wide-(per-1)*GAP)/per):roomy.matches?Math.max(84,Math.min(150,Math.floor((innerHeight-BELOW_LOGOS)/ROWS))):150;
  rows.style.setProperty('--cell',cell+'px');
  const pitch=cell+GAP;
  const full=per||Math.max(3,Math.ceil(wide/pitch));
  const narrow=per||Math.max(3,Math.min(full,Math.floor(NARROW/pitch)));
  const still=reduced.matches;
  let cols=full,lines=still?Math.ceil(items.length/full):ROWS;
  const at=new Map(),queue=[...items];
  const key=(x,y)=>x+','+y;
  const taken=()=>new Set([...at.values()].map(p=>key(p.x,p.y)));
  const core=()=>{const span=cols%2?1:2;return{x:Math.floor((cols-span)/2),y:Math.floor((lines-1)/2),span}};
  const held_=(x,y)=>{const c=core();return y===c.y&&x>=c.x&&x<c.x+c.span};
  const gaps=()=>{const t=taken(),out=[];for(let y=0;y<lines;y++)for(let x=0;x<cols;x++)if(!t.has(key(x,y))&&!held_(x,y))out.push({x,y});return out};
  const place=(item,x,y)=>{item.style.transform=`translate(${x*pitch}px,${y*pitch}px)`};
  const move=(item,x,y)=>{at.set(item,{x,y});place(item,x,y)};
  const hide=item=>{item.classList.add('away');at.delete(item);queue.push(item)};
  const drop=(cell,delay=0)=>{
   const item=queue.shift();
   if(!item)return;
   item.style.transition='none';place(item,cell.x,-1);
   void item.offsetWidth;
   item.style.transition='';item.style.transitionDelay=delay+'ms';
   item.classList.remove('away');move(item,cell.x,cell.y);
  };
  const size=()=>{
   rows.style.width=cols*pitch-GAP+'px';rows.style.height=lines*pitch-GAP+'px';
   const c=core();
   heart.style.transform=`translate(${c.x*pitch+(c.span*pitch-GAP-cell)/2}px,${c.y*pitch}px)`;heart.style.width=heart.style.height=cell+'px';
  };
  items.forEach(item=>item.classList.add('away'));
  size();
  const share=()=>still?1:FILLED;
  const fill=stagger=>{
   const open=gaps().sort(()=>Math.random()-.5);
   const need=Math.round(cols*lines*share())-at.size;
   open.slice(0,Math.max(0,need)).forEach((cell,i)=>drop(cell,stagger?i*45:0));
  };
  if(still){fill(false);return}
  let visible=false,held=false,started=false,tick=0;
  watcher=new IntersectionObserver(es=>{
   visible=es[0].isIntersecting;
   if(visible&&!started){started=true;fill(true)}
  },{threshold:.2});
  watcher.observe(rows);
  rows.onpointerenter=rows.onfocusin=()=>{held=true};
  rows.onpointerleave=rows.onfocusout=()=>{held=false};
  const slide=()=>{
   const busy=new Set();
   gaps().sort(()=>Math.random()-.5).slice(0,MOVES).forEach(gap=>{
    const near=[...at].filter(([item,p])=>!busy.has(item)&&Math.abs(p.x-gap.x)+Math.abs(p.y-gap.y)===1);
    if(!near.length||taken().has(key(gap.x,gap.y)))return;
    const [item]=near[pick(near.length)];
    busy.add(item);item.style.transitionDelay='0ms';move(item,gap.x,gap.y);
   });
  };
  const swap=()=>{
   const out=[...at.keys()];
   for(let n=0;n<SWAPS&&out.length;n++)hide(out.splice(pick(out.length),1)[0]);
   fill(true);
  };
  const resize=()=>{
   cols=cols===full?narrow:full;
   size();
   [...at].forEach(([item,p])=>{if(p.x>=cols||held_(p.x,p.y))hide(item)});
   if(at.size>Math.round(cols*lines*FILLED)){const all=[...at.keys()];while(at.size>Math.round(cols*lines*FILLED))hide(all.splice(pick(all.length),1)[0])}
   fill(true);
  };
  timer=setInterval(()=>{
   if(!started||!visible||held||document.hidden)return;
   tick++;
   if(full>narrow&&tick%RESIZE_EVERY===0)resize();
   else if(tick%3===0)swap();
   else slide();
   const shapes=[...at.keys()].filter(i=>i.classList.contains('shape'));
   for(let n=0;n<2&&shapes.length;n++)dress(shapes[pick(shapes.length)]);
  },STEP_MS);
 };

 /* Estimator tour: Next moves a spotlight over the real estimator screen. */
 const tour=document.querySelector('.tour');
 if(tour){
  const stage=tour.querySelector('.tour-stage'),pan=tour.querySelector('.tour-pan'),spot=tour.querySelector('.tour-spot');
  const steps=[...tour.querySelectorAll('.tour-steps li')],count=tour.querySelector('.tour-count');
  const tip=tour.querySelector('.tour-tip'),tipTitle=tip.querySelector(':scope>b'),tipText=tip.querySelector('p');
  const back=tour.querySelector('.tour-back'),next=tour.querySelector('.tour-next'),label=next.textContent;
  const WIDTH=1280,HEIGHT=1420,EDGE=20,PHONE_VIEW=340;
  let at=0;
  /* replaced on desktop, where the page scroll drives the tour */
  let go=i=>{at=i;show()};
  /* put the tooltip beside the highlighted area, wherever there is room, with its arrow on it */
  const GAP_TIP=16,PAD=12;
  const point=(box,sw,sh)=>{
   tip.style.left=tip.style.top='';
   if(sw<700){delete tip.dataset.side;return}
   const tw=tip.offsetWidth,th=tip.offsetHeight;
   const within=(v,size,max)=>Math.max(PAD,Math.min(max-size-PAD,v));
   const cx=box.left+box.width/2,cy=box.top+box.height/2;
   const spots=[
    ['below',sh-box.top-box.height>=th+GAP_TIP,cx-tw/2,box.top+box.height+GAP_TIP],
    ['above',box.top>=th+GAP_TIP,cx-tw/2,box.top-th-GAP_TIP],
    ['right',sw-box.left-box.width>=tw+GAP_TIP+PAD,box.left+box.width+GAP_TIP,cy-th/2],
    ['left',box.left>=tw+GAP_TIP+PAD,box.left-tw-GAP_TIP,cy-th/2]
   ];
   const [side,,left,top]=spots.find(spot=>spot[1])||['inside',true,sw-tw,sh-th];
   const l=within(left,tw,sw),t=within(top,th,sh);
   Object.assign(tip.style,{left:l+'px',top:t+'px'});
   tip.dataset.side=side;
   tip.style.setProperty('--ax',within(cx-l,0,tw)+'px');
   tip.style.setProperty('--ay',within(cy-t,0,th)+'px');
  };
  steps.forEach((li,i)=>li.firstElementChild.addEventListener('click',()=>go(i)));
  const show=()=>{
   const [x,y,w,h]=steps[at].dataset.rect.split(',').map(Number);
   /* a pinned phone tour sizes the screenshot so it and the tooltip fit the screen together */
   const view=tour.closest('.tour-hold')?Math.max(190,Math.min(PHONE_VIEW,innerHeight-470)):PHONE_VIEW;
   stage.style.setProperty('--view',view+'px');
   const sw=stage.clientWidth,sh=sw<700?view:stage.clientHeight;
   const k=sw<700?Math.min(sw/(w+EDGE*2),sh/(h+EDGE*2)):sw/WIDTH;
   const clamp=(v,min)=>Math.max(min,Math.min(0,v));
   const tx=clamp(sw/2-(x+w/2)*k,sw-WIDTH*k),ty=clamp(sh/2-(y+h/2)*k,sh-HEIGHT*k);
   pan.style.transform=`translate(${tx}px,${ty}px) scale(${k})`;
   Object.assign(spot.style,{left:x+'px',top:y+'px',width:w+'px',height:h+'px'});
   steps.forEach((li,i)=>{li.classList.toggle('on',i===at);li.firstElementChild.setAttribute('aria-current',i===at?'step':'false')});
   tipTitle.textContent=steps[at].querySelector('b').textContent;
   tipText.textContent=steps[at].querySelector('span').textContent;
   count.textContent=(at+1)+' / '+steps.length;
   back.disabled=!at;
   next.textContent=at===steps.length-1?next.dataset.again:label;
   point({left:tx+x*k,top:ty+y*k,width:w*k,height:h*k},sw,sh);
  };
  next.addEventListener('click',()=>go((at+1)%steps.length));
  back.addEventListener('click',()=>go(Math.max(0,at-1)));
  /* about one mouse wheel notch per step, so the section holds for four notches */
  /* a finger swipe travels further than a wheel notch */
  const NOTCH=matchMedia('(pointer:coarse)').matches?220:110;
  tour.scrollWithPage=(section,hold)=>{
   hold.style.setProperty('--hold-end',steps.length*NOTCH+'px');
   const start=()=>hold.getBoundingClientRect().top+scrollY-parseFloat(section.style.top||0);
   const follow=()=>{
    const step=Math.max(0,Math.min(steps.length-1,Math.floor((scrollY-start())/NOTCH)));
    if(step!==at){at=step;show()}
   };
   go=i=>{at=i;show();scrollTo({top:start()+i*NOTCH+NOTCH/2,behavior:'instant'})};
   addEventListener('scroll',follow,{passive:true});
   follow();
  };
  new ResizeObserver(show).observe(stage);
  tour.classList.add('ready');
 }

 /* "Our agency" stays put; a tiled colour field sweeps up over it, its heading stops
    in the middle of the screen, and the services window rises over the heading. */
 const about=document.querySelector('.reveal-wrap .intro'),stageBox=document.querySelector('.reveal-wrap .stage');
 if(about&&stageBox){
  let queued=false,frame=stageBox;
  if(!reduced.matches){
   const wrap=about.parentElement,field=document.createElement('div'),title=document.createElement('h2');
   frame=document.createElement('div');
   field.className='rise-field';title.className='rise-title';frame.className='rise-window';
   title.textContent=document.documentElement.lang.startsWith('ur')?'خدمات':'Services';
   field.style.setProperty('--some',`url(${tileArt(52,100,83,true)})`);
   field.style.setProperty('--tiles',`url(${tileArt(52,100,83)})`);
   frame.innerHTML='<i aria-hidden="true"></i><i aria-hidden="true"></i><i aria-hidden="true"></i>';
   stageBox.before(field);
   frame.append(stageBox);
   for(const name of ['some','all']){
    const layer=document.createElement('span');
    layer.className=`rise-boxes ${name}`;layer.setAttribute('aria-hidden','true');field.append(layer);
   }
   /* see-through boxes in shades of yellow, arriving a few at a time */
   const boxes=document.createElement('span');
   boxes.className='rise-squares';boxes.setAttribute('aria-hidden','true');
   /* column, row */
   boxes.innerHTML=[[[1,1],[6,0],[0,4]],[[2,5],[7,2],[4,0],[3,4]],[[0,1],[6,4],[2,2],[7,6]],[[1,3],[5,1],[3,0],[4,5]]]
    .flatMap((group,g)=>group.map(([x,y],i)=>`<i style="--x:${x};--y:${y};--c:${['#ffe600','#ffd000','#fff066'][(g+i)%3]};--wait:${g*.22+i*.02}"></i>`)).join('');
   field.append(boxes);
   field.append(title,frame);
   wrap.classList.add('rise');
  }
  const scrub=frame===stageBox?null:splitScene(stageBox,frame);
  const paint=()=>{
   queued=false;
   if(frame.getBoundingClientRect().top<innerHeight*.35)stageBox.classList.add('open');
   if(scrub){
    /* plain yellow first; a few boxes surface with one scroll and the rest with the next */
    const field=frame.parentElement,past=-field.getBoundingClientRect().top;
    for(const [name,from] of [['--few',0],['--full',200]])
     field.style.setProperty(name,Math.max(0,Math.min(1,(past-from)/280)).toFixed(3));
    /* boxes follow the scroll; the heading sinks as the black screen rises over it */
    field.style.setProperty('--show',Math.max(0,Math.min(1,past/440)).toFixed(3));
    field.style.setProperty('--cover',Math.max(0,Math.min(1,1-frame.getBoundingClientRect().top/innerHeight)).toFixed(3));
    scrub();
    /* inset and rounded while it moves over the yellow, full screen once it is in place */
    const off=frame.getBoundingClientRect().top-Math.min(0,innerHeight-frame.offsetHeight);
    const gap=Math.min(innerWidth*.03,Math.abs(off)*.16);
    stageBox.style.clipPath=gap>.5?`inset(0 ${gap.toFixed(1)}px round ${(gap*.6).toFixed(1)}px)`:'';
   }
  };
  const queue=()=>{if(!queued){queued=true;requestAnimationFrame(paint)}};
  /* a section taller than the screen pins only once its end is in view */
  const pin=()=>{
   about.style.top=Math.min(0,innerHeight-about.offsetHeight)+'px';
   frame.style.top=Math.min(0,innerHeight-frame.offsetHeight)+'px';
   queue();
  };
  addEventListener('scroll',queue,{passive:true});
  addEventListener('resize',pin);
  const sizes=new ResizeObserver(pin);
  sizes.observe(about);sizes.observe(frame);
  pin();
 }

 /* Scroll plays the services scene: the two headlines start together around closed
    brackets, split apart, and the pills grow out of the gap while guide lines open. */
 function splitScene(stage,frame){
  const [lead,tail]=stage.querySelectorAll('.svc-side'),cloud=stage.querySelector('.svc-cloud');
  const brackets=stage.querySelectorAll('.svc-bracket'),pills=[...stage.querySelectorAll('.svc a')];
  const more=stage.querySelector('.work-more'),lines=document.createElement('div');
  if(!lead||!tail||!cloud)return null;
  lines.className='svc-lines';lines.setAttribute('aria-hidden','true');
  lines.innerHTML='<i></i><i></i><i></i><i></i><b></b><b></b><b></b><b></b>';
  stage.querySelector('.svc-back')?.after(lines);
  stage.classList.add('scrub');
  const clamp=v=>Math.max(0,Math.min(1,v)),ease=v=>1-Math.pow(1-clamp(v),3);
  /* how far a headline moves so its words stop just beside the closed brackets */
  const BESIDE=85,join=(side,fromRight)=>{
   const range=document.createRange();range.selectNodeContents(side);
   const words=Math.max(0,...[...range.getClientRects()].map(r=>r.width)),middle=stage.clientWidth/2;
   return fromRight?middle+BESIDE-(side.offsetLeft+side.offsetWidth-words):middle-BESIDE-(side.offsetLeft+words);
  };
  /* where an element sits inside the stage, ignoring its own movement */
  const spot=el=>{let x=0,y=0;for(let n=el;n&&n!==stage;n=n.offsetParent){x+=n.offsetLeft;y+=n.offsetTop}return{x,y}};
  return()=>{
   const box=frame.getBoundingClientRect(),field=frame.parentElement;
   const hold=parseFloat(getComputedStyle(field,'::after').height)||1;
   /* a window that fits the screen plays while pinned; a taller one plays as it arrives */
   const p=stage.offsetHeight<=innerHeight+1
    ?clamp(1-(field.getBoundingClientRect().bottom-box.bottom)/hold)
    :clamp((innerHeight*.7-box.top)/(box.height*.6));
   const split=ease(p/.4),narrow=innerWidth<=900;
   const gapY=narrow?cloud.offsetHeight/2:parseFloat(getComputedStyle(lead).fontSize)*.55;
   const drift=narrow?0:cloud.offsetHeight*.52*split;
   const inward=1-split;
   const rtl=getComputedStyle(stage).direction==='rtl';
   lead.style.transform=`translate(${narrow?0:join(lead,rtl)*inward}px,${(narrow?gapY:-gapY)*inward-drift}px)`;
   tail.style.transform=`translate(${narrow?0:join(tail,!rtl)*inward}px,${(narrow?-gapY:gapY)*inward+drift}px)`;
   /* closed in the middle at first, then "(" goes to the first pill and ")" to the last */
   brackets.forEach((b,i)=>{
    const own=spot(b),pill=spot(pills[i?pills.length-1:0]);
    const startX=stage.clientWidth/2+(i?18:-18-b.offsetWidth),startY=cloud.offsetTop+(cloud.offsetHeight-b.offsetHeight)/2;
    const endX=Math.max(4,i?pill.x+pills[pills.length-1].offsetWidth+8:pill.x-b.offsetWidth-8);
    const endY=pill.y+(pills[i?pills.length-1:0].offsetHeight-b.offsetHeight)/2;
    b.style.translate=`${startX+(endX-startX)*split-own.x}px ${startY+(endY-startY)*split-own.y}px`;
   });
   pills.forEach((pill,i)=>{
    const q=ease((p-.18-((i*5)%pills.length)/pills.length*.5)/.2);
    pill.style.opacity=q;
    pill.style.transform=`scale(${.25+.75*q})`;
    pill.style.filter=q<1?`blur(${(1-q)*10}px)`:'';
    pill.style.pointerEvents=q>.6?'':'none';
   });
   lines.style.setProperty('--open',split);
   if(more)more.style.opacity=ease((p-.75)/.2);
  };
 }

 /* a repeating patch of brand-yellow squares, each a slightly different shade */
 function tileArt(hue=52,sat=98,light=54,sparse=false){
  const COUNT=8,SIZE=110,canvas=document.createElement('canvas'),ink=canvas.getContext('2d');
  canvas.width=canvas.height=COUNT*SIZE;
  for(let y=0;y<COUNT;y++)for(let x=0;x<COUNT;x++){
   const shade=(x*37+y*61+x*y*13)%9;
   ink.fillStyle=`hsl(${hue+shade%3} ${sat}% ${light+shade*1.6}%)`;
   if(!sparse||(x*5+y*3+x*y)%5===0)ink.fillRect(x*SIZE,y*SIZE,SIZE,SIZE);
  }
  return canvas.toDataURL();
 }

 /* "What does your campaign need?": the cards slide sideways while the section stays put. */
 const plans=document.querySelector('.home #solutions');
 if(plans&&matchMedia('(min-height:560px) and (prefers-reduced-motion: no-preference)').matches){
  const pane=document.createElement('div');
  pane.className='plans-pane';
  pane.append(...plans.children);
  plans.append(pane);
  plans.classList.add('rail');
  const track=plans.querySelector('#packs'),view=track.parentElement,REST=110,SPEED=1.7;
  let travel=0,queued=false;
  const tabs=[...plans.querySelectorAll('[role=tab]')];
  const offset=card=>card.offsetLeft-track.children[0].offsetLeft;
  const firstOf=group=>[...track.children].find(card=>card.dataset.group===group);
  /* light the tab of the card now at the left edge */
  const mark=moved=>{
   const lead=[...track.children].filter(card=>offset(card)<=moved+card.offsetWidth/2).pop();
   if(lead)tabs.forEach(tab=>tab.setAttribute('aria-selected',String(tab.dataset.tab===lead.dataset.group)));
  };
  const slideCards=()=>{queued=false;const moved=Math.max(0,Math.min(travel,(-plans.getBoundingClientRect().top-REST)*SPEED));track.style.translate=-moved+'px';mark(moved)};
  const show=card=>{if(card)scrollTo({top:plans.getBoundingClientRect().top+scrollY+REST+Math.min(travel,offset(card))/SPEED+1,behavior:'smooth'})};
  tabs.forEach(tab=>tab.addEventListener('click',()=>show(firstOf(tab.dataset.tab))));
  track.addEventListener('focusin',e=>{if(e.target.matches(':focus-visible'))show(e.target.closest('.pack'))});
  const queueCards=()=>{if(!queued){queued=true;requestAnimationFrame(slideCards)}};
  const measure=()=>{
   /* far enough for the last group to reach the left edge too */
   const last=tabs.length&&track.children.length?firstOf(tabs[tabs.length-1].dataset.tab):null;
   travel=Math.max(0,track.scrollWidth-view.clientWidth,last?offset(last):0);
   plans.style.height=pane.offsetHeight+travel/SPEED+REST*2+'px';
   slideCards();
  };
  addEventListener('scroll',queueCards,{passive:true});
  addEventListener('resize',measure);
  const sizes=new ResizeObserver(measure);
  sizes.observe(track);sizes.observe(view);
  document.dispatchEvent(new Event('stateart:rail'));
  measure();
  track.addEventListener('click',e=>{const card=e.target.closest('.pack');if(card)lift(card)});
 }

 /* A clicked card comes to the front and the page waits. Scrolling past the end
    of the card's own content sends it back to its place in the row. */
 function lift(card){
  const PUSH_WHEEL=120,PUSH_TOUCH=60,TIME=420,EASE='cubic-bezier(.16,1,.3,1)';
  const dialog=document.createElement('dialog'),scroller=document.createElement('div'),shut=document.createElement('button');
  dialog.className='lift';
  dialog.setAttribute('aria-label',card.querySelector('h3').textContent);
  scroller.className='lift-scroll';
  shut.type='button';shut.className='lift-close';shut.textContent='×';
  shut.setAttribute('aria-label',document.documentElement.lang.startsWith('ur')?'بند کریں':'Close');
  const copy=card.cloneNode(true);
  copy.classList.add('open');
  copy.querySelector('.pack-head').setAttribute('aria-expanded','true');
  scroller.append(copy);
  dialog.append(shut,scroller);
  document.body.append(dialog);
  dialog.showModal();
  scroller.tabIndex=0;scroller.focus({preventScroll:true});
  /* from where the card sits in the row to the middle of the screen */
  const flight=()=>{
   const from=card.getBoundingClientRect(),to=dialog.getBoundingClientRect();
   const x=from.left+from.width/2-to.left-to.width/2,y=from.top+from.height/2-to.top-to.height/2;
   return {transform:`translate(${x}px,${y}px) scale(${from.width/to.width},${from.height/to.height})`,opacity:.4};
  };
  dialog.animate([flight(),{transform:'none',opacity:1}],{duration:TIME,easing:EASE});
  card.style.visibility='hidden';
  let leaving=false,pushed=0,touchY=null,atEndOnTouch=false;
  const finish=()=>{if(!dialog.isConnected)return;dialog.close();dialog.remove();card.style.visibility=''};
  const back=()=>{
   if(leaving)return;
   leaving=true;
   dialog.animate([{transform:'none',opacity:1},flight()],{duration:TIME,easing:EASE,fill:'forwards'}).finished.then(finish,finish);
  };
  const atEnd=()=>scroller.scrollTop+scroller.clientHeight>=scroller.scrollHeight-2;
  shut.addEventListener('click',back);
  dialog.addEventListener('cancel',e=>{e.preventDefault();back()});
  dialog.addEventListener('click',e=>{
   if(e.target===dialog)back();
   /* the quote form opens in place of the card */
   else if(e.target.closest('[data-brief],a[href]'))finish();
  });
  dialog.addEventListener('wheel',e=>{
   const inside=scroller.contains(e.target);
   if(inside&&((e.deltaY>0&&!atEnd())||(e.deltaY<0&&scroller.scrollTop>0))){pushed=0;return}
   e.preventDefault();
   pushed=e.deltaY>0?pushed+e.deltaY:0;
   if(pushed>PUSH_WHEEL)back();
  },{passive:false});
  dialog.addEventListener('touchstart',e=>{touchY=e.touches[0].clientY;atEndOnTouch=atEnd()},{passive:true});
  dialog.addEventListener('touchmove',e=>{
   if(touchY===null)return;
   const up=touchY-e.touches[0].clientY,inside=scroller.contains(e.target);
   if(!inside||(up>0&&atEnd())||(up<0&&scroller.scrollTop<=0))e.preventDefault();
   if(atEndOnTouch&&up>PUSH_TOUCH){touchY=null;back()}
  },{passive:false});
 }

 /* Phones and tablets: only the estimator pins, so its tour can follow the scroll there too. */
 const flow=document.querySelector('.home .flow'),guide=flow&&flow.querySelector('.tour');
 if(!roomy.matches&&guide&&guide.scrollWithPage&&matchMedia('(min-height:560px) and (prefers-reduced-motion: no-preference)').matches){
  const hold=document.createElement('div');
  hold.className='hold tour-hold';
  flow.before(hold);hold.append(flow);
  flow.classList.add('screen');
  const pinFlow=()=>{flow.style.top=Math.min(0,innerHeight-flow.offsetHeight)+'px'};
  new ResizeObserver(pinFlow).observe(flow);
  pinFlow();
  guide.scrollWithPage(flow,hold);
 }

 /* Home sections other than the projects fill the screen and hold for about two wheel scrolls. */
 if(roomy.matches){
  const screens=document.querySelectorAll('.home main :is(.index,.flow,#proof,.clients,#solutions:not(.rail),#faq,#contact)');
  const pinAll=new ResizeObserver(()=>screens.forEach(box=>{box.style.top=Math.min(0,innerHeight-box.offsetHeight)+'px'}));
  screens.forEach(box=>{
   const hold=document.createElement('div');
   hold.className='hold';
   box.before(hold);hold.append(box);
   box.classList.add('screen');
   pinAll.observe(box);
   const guided=box.querySelector('.tour');
   if(guided&&guided.scrollWithPage){
    box.style.top=Math.min(0,innerHeight-box.offsetHeight)+'px';
    guided.scrollWithPage(box,hold);
   }
  });
 }

 /* The estimator follows the services screen: a cyan tiled field, its heading, and the
    estimator rising over it as a window. */
 const agencyWrap=document.querySelector('.reveal-wrap');
 /* a cyan tiled field: its heading stays put while the panel rises over it */
 const cyanScreen=(panel,held,en,ur)=>{
  const field=document.createElement('div'),title=document.createElement('h2');
    field.className='rise-field quote-field';title.className='rise-title';
  title.textContent=document.documentElement.lang.startsWith('ur')?ur:en;
  /* plain cyan first; the background and heading stay put while the estimator slides over */
  const back=document.createElement('div');
  back.className='quote-back';back.setAttribute('aria-hidden','true');/* 7 hairlines down make 8 columns (fewer show on small screens), each starting at its own moment; rows follow across */
  back.innerHTML=Array.from({length:7},(_,i)=>`<i style="--n:${i+1};--wait:${((i*5)%7)/7*.35}"></i>`).join('')
   +Array.from({length:30},(_,i)=>`<b style="--n:${i+1};--wait:${.3+i*.01}"></b>`).join('');
  const lines=()=>{
   /* white lines grow downwards, then black lines draw across, closing the boxes */
   field.style.setProperty('--draw',Math.max(0,Math.min(1,-field.getBoundingClientRect().top/480)).toFixed(3));
   /* the heading sinks as the estimator rises over it */
   field.style.setProperty('--cover',Math.max(0,Math.min(1,1-held.getBoundingClientRect().top/innerHeight)).toFixed(3));
   /* inset and rounded while it travels, edge to edge once it stops */
   const gap=Math.min(innerWidth*.03,Math.max(0,held.getBoundingClientRect().top)*.16);
   panel.style.clipPath=gap>.5?`inset(0 ${gap.toFixed(1)}px round ${(gap*.6).toFixed(1)}px)`:'';
  };
  addEventListener('scroll',lines,{passive:true});
  field.append(back,title,held);lines();
  return field;
 };
 if(flow&&agencyWrap&&!reduced.matches){
  const held=flow.parentElement.classList.contains('hold')?flow.parentElement:flow;
  agencyWrap.after(cyanScreen(flow,held,'Quote Estimator','تخمینہ کار'));
 }
 /* the questions get the same screen as the estimator */
 const faq=document.querySelector('.home #faq');
 if(faq&&!reduced.matches){
  const mark=document.createComment('faq');
  faq.before(mark);
  const field=cyanScreen(faq,faq,'FAQs','سوالات'),back=field.querySelector('.quote-back');
  /* many diagonal crosses: one set runs down from the top left, the other rises from the bottom, right side first */
  back.classList.add('cross');
  back.innerHTML=[0,22,44,66,88,110].map((x,i)=>`<i style="--x:${x}%;--wait:${i*.07}"></i>`).join('')
   +[100,78,56,34,12,-10].map((x,i)=>`<i class="up" style="--x:${x}%;--wait:${.04+i*.07}"></i>`).join('');
  mark.replaceWith(field);
 }

 /* Before the service films: a gradient of the three brand colours, circles that
    surface with the scroll, then the heading. */
 const slides=document.querySelector('.home .svc-full');
 if(slides&&!reduced.matches){
  const band=document.createElement('div'),screen=document.createElement('div'),title=document.createElement('h2');
  band.className='top-field';screen.className='top-screen';title.className='rise-title';
  title.textContent=document.documentElement.lang.startsWith('ur')?'ہماری مہارت':'What We Do Best';
  /* see-through circles open from a dot as the page scrolls, three or four at a time */
  /* left %, top %, size vmin */
  const groups=[[[50,50,30],[14,22,26],[84,74,30]],
   [[50,50,52],[82,18,20],[18,78,22],[93,48,12]],
   [[50,50,76],[7,52,18],[68,88,16],[34,10,11]],
   [[50,50,100],[96,90,28],[4,92,20],[66,8,9]]];
  screen.innerHTML=groups.flatMap((group,g)=>group.map(([x,y,size],i)=>`<i class="${(g+i)%2?'':'ring'}" aria-hidden="true" style="left:${x}%;top:${y}%;width:${size}vmin;--c:var(--${['cyan','magenta','yellow'][(g+i)%3]});--wait:${g*.22+i*.02}"></i>`)).join('');
  screen.append(title);band.append(screen);slides.before(band);
  const surface=()=>{
   const show=Math.max(0,Math.min(1,-band.getBoundingClientRect().top/700));
   band.style.setProperty('--show',show.toFixed(3));
   /* how far the first film has risen over the pinned screen */
   band.style.setProperty('--cover',Math.max(0,Math.min(1,1-slides.getBoundingClientRect().top/innerHeight)).toFixed(3));
  };
  addEventListener('scroll',surface,{passive:true});surface();
 }

 /* Before the case studies: pale magenta, ribbons that slide in from both sides with the
    scroll, then the work rises over the pinned heading. */
 const work=slides?.nextElementSibling;
 if(work?.classList.contains('work')&&!reduced.matches){
  const band=document.createElement('div'),screen=document.createElement('div'),title=document.createElement('h2');
  band.className='case-field';screen.className='case-screen';title.className='rise-title';
  title.textContent=document.documentElement.lang.startsWith('ur')?'کیس اسٹڈیز':'Case Studies';
  /* top %, height %, width %, from the right?, order */
  screen.innerHTML=[[4,11,62,0,0],[17,7,38,1,2],[27,4,24,0,5],[68,5,30,1,4],[76,8,46,0,1],[87,12,70,1,3]]
   .map(([y,h,w,end,n])=>`<i aria-hidden="true" style="top:${y}%;height:${h}%;width:${w}%;${end?'right:0;--from:1':'left:0;--from:-1'};--wait:${n*.11}"></i>`).join('');
  screen.append(title);band.append(screen);work.before(band);
  const sweep=()=>{
   const top=band.getBoundingClientRect().top;
   band.style.setProperty('--show',Math.max(0,Math.min(1,(innerHeight*.5-top)/700)).toFixed(3));
   band.style.setProperty('--cover',Math.max(0,Math.min(1,1-work.getBoundingClientRect().top/innerHeight)).toFixed(3));
  };
  addEventListener('scroll',sweep,{passive:true});sweep();
 }

 /* "Our process": the steps become cards that ride an arc as the page scrolls. */
 const process=document.querySelector('.home .proof-process');
 if(process&&matchMedia('(min-height:560px) and (prefers-reduced-motion: no-preference)').matches){
  const pane=document.createElement('div'),cards=[...process.querySelectorAll('.proof-steps li')];
  pane.className='arc-pane';
  pane.append(...process.children);
  /* loading line in the logo colours: fills while the cards are turning */
  const load=document.createElement('div');
  load.className='arc-load';load.setAttribute('aria-hidden','true');pane.append(load);
  process.append(pane);
  process.classList.add('arc');
  process.style.setProperty('--n',cards.length);
  cards.forEach((card,i)=>card.style.setProperty('--i',i));
  const REST=.15,TINTS=['#d9a300','#1494c9','#d0287c','#6d7fd1','#e2761b'];
  let waiting=false;
  const turn=()=>{
   waiting=false;
   const travel=process.offsetHeight-pane.offsetHeight;
   const k=Math.max(0,Math.min(1,-process.getBoundingClientRect().top/travel))*(cards.length-1);
   /* each card rests at the top for a moment before the next one swings in */
   const step=Math.floor(k),f=Math.max(0,Math.min(1,(k-step-REST)/(1-REST*2)));
   const at=step+f*f*(3-2*f);
   pane.style.setProperty('--p',at.toFixed(3));
   pane.style.setProperty('--done',(k/Math.max(1,cards.length-1)).toFixed(3));
   pane.style.setProperty('--tint',TINTS[Math.round(at)%TINTS.length]);
  };
  const queueTurn=()=>{if(!waiting){waiting=true;requestAnimationFrame(turn)}};
  addEventListener('scroll',queueTurn,{passive:true});
  addEventListener('resize',queueTurn);
  turn();
 }

 /* Capabilities, values and industries: square tiles tilt up into place as the page scrolls. */
 const groups=[...document.querySelectorAll('.home :is(.proof-metrics,.proof-principles)')];
 groups.forEach(group=>{
  group.classList.add('pop');
  [...group.children].forEach((tile,i)=>tile.style.setProperty('--side',i%2?1:-1));
 });
 if(groups.length&&!reduced.matches){
  /* share of the screen a tile travels while settling, and the delay between neighbours */
  const RUN=.4,LAG=.09;
  let pending=false;
  const settle=()=>{
   pending=false;
   groups.forEach(group=>{
    const top=group.getBoundingClientRect().top;
    [...group.children].forEach(tile=>{
     const column=Math.round(tile.offsetLeft/(tile.offsetWidth||1));
     const t=Math.max(0,Math.min(1,(innerHeight-top-tile.offsetTop)/(innerHeight*RUN)-column*LAG));
     tile.style.setProperty('--t',t.toFixed(3));
    });
   });
  };
  const queueSettle=()=>{if(!pending){pending=true;requestAnimationFrame(settle)}};
  groups.forEach(group=>group.classList.add('scrub'));
  addEventListener('scroll',queueSettle,{passive:true});
  addEventListener('resize',queueSettle);
  settle();
 }

 /* Service slides: the whole slide opens its service. Each film opens from a dot over
    the one before, then its copy appears and it holds; the copy sinks as the next opens. */
 const panels=[...document.querySelectorAll('.home .svc-slide')];
 /* phones scroll faster than a script can follow, so there the slides are plain sticky cards */
 const phone=matchMedia('(max-width:900px), (hover:none) and (pointer:coarse) and (max-height:500px)');
 panels.forEach(panel=>panel.addEventListener('click',event=>{
  if(!event.target.closest('a'))panel.querySelector('a')?.click();
 }));
 /* the whole film stays visible; a blurred copy of it fills the rest of the width */
 panels.forEach(panel=>{
  const media=panel.querySelector(':scope>video,:scope>img');
  if(!media)return;
  /* a film is never loaded twice: its fill is a tiny canvas painted from the one video */
  const film=media.tagName==='VIDEO',fill=film?document.createElement('canvas'):media.cloneNode();
  fill.className='svc-fill';fill.setAttribute('aria-hidden','true');
  media.before(fill);
  if(!film)return;
  fill.width=64;fill.height=36;
  const brush=fill.getContext('2d');
  const draw=(source,w,h)=>{
   if(!w||!brush)return;
   const k=Math.max(64/w,36/h);
   brush.drawImage(source,(64-w*k)/2,(36-h*k)/2,w*k,h*k);
  };
  /* a phone keeps the blur of the still: repainting it from the film is heavy, and Safari can hand back an empty frame */
  const paint=()=>{if(!phone.matches)draw(media,media.videoWidth,media.videoHeight)};
  media.addEventListener('loadeddata',paint);
  media.addEventListener('timeupdate',paint);
  media.addEventListener('still',({detail})=>{if(phone.matches||media.readyState<2)draw(detail,detail.naturalWidth,detail.naturalHeight)});
 });
 if(panels.length&&!reduced.matches){
  const stack=panels[0].parentElement,clamp=v=>Math.max(0,Math.min(1,v));
  const open=()=>{
   if(phone.matches)return;
   const top=stack.getBoundingClientRect().top,h=panels[0].offsetHeight;
   const step=h+parseFloat(getComputedStyle(panels[0]).marginBottom);
   const reach=Math.hypot(panels[0].offsetWidth,h)/2;
   panels.forEach((panel,i)=>{
    const past=-(top+i*step),grow=clamp(1+past/innerHeight),copy=panel.querySelector('.svc-slide-copy');
    /* while it opens, the slide is held in place instead of riding up with the page */
    panel.style.transform=past<0&&grow>0?`translateY(${past.toFixed(1)}px)`:'';
    panel.style.clipPath=grow>=1?'':`circle(${grow?(8+reach*grow**1.7).toFixed(1):0}px at 50% 50%)`;
    if(!copy)return;
    const appear=clamp(past/(innerHeight*.35)),leave=i<panels.length-1?clamp(1+(past-step)/innerHeight):0;
    copy.style.transform=`translateY(${((1-appear)*60+leave*180).toFixed(1)}px)`;
    copy.style.opacity=clamp(appear-leave*1.5).toFixed(3);
   });
  };
  addEventListener('scroll',open,{passive:true});
  addEventListener('resize',open);
  /* phones: each card slides over the one before and its picture follows more slowly. Only
     the picture is scripted; a CSS scroll timeline leaves films drawn out of place in Safari. */
  let queued=false;
  const lift=()=>{
   queued=false;
   if(!phone.matches)return;
   panels.forEach(panel=>panel.style.setProperty('--lift',clamp(panel.getBoundingClientRect().top/innerHeight).toFixed(3)));
  };
  addEventListener('scroll',()=>{if(!queued){queued=true;requestAnimationFrame(lift)}},{passive:true});
  const arrange=()=>{
   stack.classList.toggle('svc-dot',!phone.matches);
   stack.classList.toggle('svc-cards',phone.matches);
   if(phone.matches)panels.forEach(panel=>[panel,panel.querySelector('.svc-slide-copy')].forEach(part=>part?.removeAttribute('style')));
   lift();
   open();
  };
  phone.addEventListener('change',arrange);
  arrange();
 }

 /* Service slides: each video plays only while its slide is on screen. */
 const films=document.querySelectorAll('.svc-slide>video');
 if(films.length&&!reduced.matches){
  /* a phone gets the lighter, silent copy of each film */
  if(phone.matches)films.forEach(film=>{if(film.dataset.lite)film.src=film.dataset.lite});
  const shown=new Set();
  /* on a phone only the top card's film runs: the pinned cards under it are still "on screen" */
  const run=()=>{
   const top=phone.matches?panels.filter(panel=>shown.has(panel)).pop():null;
   films.forEach(film=>{
    const on=phone.matches?film.parentElement===top:shown.has(film.parentElement);
    if(on)film.play().catch(()=>{});else film.pause();
   });
  };
  const watch=new IntersectionObserver(seen=>{
   seen.forEach(({target,isIntersecting})=>shown[isIntersecting?'add':'delete'](target));
   run();
  },{threshold:.35});
  panels.forEach(panel=>watch.observe(panel));
  phone.addEventListener('change',run);
  /* a phone saving power refuses to start a film until the screen is touched */
  addEventListener('touchend',()=>{if(phone.matches&&shown.size)run()},{passive:true});
 }

 /* Stills are fetched well before the slides arrive, so a slide is never an empty black
    screen. On a phone the film itself also starts loading one or two screens early. */
 if(panels.length){
  const early=(margin,ready)=>{
   const io=new IntersectionObserver(seen=>seen.forEach(({target,isIntersecting})=>{
    if(isIntersecting){io.unobserve(target);ready(target)}
   }),{rootMargin:margin});
   return io;
  };
  const stills=early('300% 0px',()=>{
   panels.forEach(panel=>panel.querySelectorAll('img[loading=lazy]').forEach(img=>{img.loading='eager'}));
   films.forEach(film=>{
    if(!film.dataset.poster||film.poster)return;
    const still=new Image();
    still.onload=()=>film.dispatchEvent(new CustomEvent('still',{detail:still}));
    film.poster=still.src=film.dataset.poster;
    /* Safari drops the still as soon as play is asked for, even with nothing loaded; keep one behind the film */
    still.className='svc-still';still.alt='';
    film.before(still);
   });
  });
  stills.observe(panels[0].parentElement);
  if(!reduced.matches){
   const buffer=early('150% 0px',panel=>{
    const film=panel.querySelector(':scope>video');
    if(film&&phone.matches&&film.preload==='none')film.preload='auto';
   });
   panels.forEach(panel=>buffer.observe(panel));
  }
 }

 /* Services: "( )" opens and the service pills fly in one by one. */
 document.querySelectorAll('.home .services .svc li').forEach((li,i)=>li.style.setProperty('--i',i));
 /* Every section heading reads the same way: badge, heading, one line of description. */
 const urdu=document.documentElement.lang.startsWith('ur');
 const line=(cls,text)=>{const p=document.createElement('p');p.className=cls;p.textContent=text;return p;};
 /* heading, [badge, description] in English, then in Urdu */
 [
  ['.home .reveal-wrap .rise-field .rise-title',['What we offer','Print, signage, events and fit-outs, handled by one team.'],['ہماری پیشکش','پرنٹ، سائن ایج، ایونٹس اور فٹ آؤٹ، ایک ہی ٹیم کے ساتھ۔']],
  ['.home .quote-field .rise-title',['Instant pricing','Choose a service, add the details and see a sample estimate.'],['فوری قیمت','سروس چنیں، تفصیل لکھیں اور نمونہ تخمینہ دیکھیں۔']],
  ['.home .top-field .rise-title',['Our work','Services we design, make and install.'],['ہمارا کام','وہ خدمات جو ہم ڈیزائن، تیار اور نصب کرتے ہیں۔']],
  ['.home .case-field .rise-title',['Proof','Campaigns we have taken from design to delivery.'],['ثبوت','مہمات جو ہم نے ڈیزائن سے ڈیلیوری تک مکمل کیں۔']],
  ['.home .dark>h2',['Our method','Every step planned, approved and checked.'],['ہمارا طریقہ','ہر مرحلہ منصوبہ بندی، منظوری اور جانچ کے ساتھ۔']],
  ['.home .dark-kicker',['Clients','Brands and organisations across many sectors.'],['ہمارے کلائنٹس','مختلف شعبوں کے برانڈز اور ادارے۔']],
  ['.home .plans h2',['Solutions','Pick the kind of work and see what is included.'],['حل','کام کی قسم چنیں اور دیکھیں کہ اس میں کیا شامل ہے۔']],
  ['.home .faq-h',['FAQs','Short answers before you get in touch.'],['سوالات','رابطے سے پہلے مختصر جوابات۔']],
  ['.home .cta h2',['Contact','Tell us what you need and we will prepare a quote.'],['رابطہ','اپنی ضرورت بتائیں، ہم کوٹیشن تیار کریں گے۔']]
 ].forEach(([where,en,ur])=>{
  const title=document.querySelector(where);
  if(!title)return;
  const [badge,desc]=urdu?ur:en;
  if(title.classList.contains('rise-title')){
   /* the pinned headings keep their place: a box takes over the heading's position */
   const box=document.createElement('div');
   box.className='rise-title';
   title.className='rise-name';
   title.replaceWith(box);
   box.append(line('sec-badge',badge),title,line('sec-desc',desc));
   return;
  }
  title.before(line('sec-badge',badge));
  title.after(line('sec-desc',desc));
 });
 document.querySelectorAll('.home :is(.proof-eyebrow,.intro-kicker)').forEach(el=>el.classList.add('sec-badge'));
 /* The dark section and the client wall: each heading gets a full screen of its own, in
    the section's colour, and whatever follows rises over it. */
 const dark=document.querySelector('.home .dark'),rowsBox=dark?.querySelector('.proof-rows');
 const clients=document.querySelector('.home .clients');
 if(!reduced.matches){
  const unit=v=>Math.max(0,Math.min(1,v)),screens=[],blocks=[];
  /* shades of the section's own colour on the dark screens, greys on the white one */
  const shade=n=>['#ffffff','#000000','#9aa4ae'][n%3];
  const decor={
   ribbons:()=>[[4,11,62,0],[17,7,38,1],[27,4,24,0],[68,5,30,1],[76,8,46,0],[87,12,70,1]]
    .map(([y,h,w,end],n)=>`<i style="top:${y}%;height:${h}%;width:${w}%;${end?'right:0;--from:1':'left:0;--from:-1'};--c:${shade(n)};--wait:${n*.09}"></i>`),
   squares:()=>[[6,8],[78,6],[18,70],[86,58],[64,82],[4,44],[90,26],[38,6],[46,86],[70,20],[26,16],[10,84],[56,10],[80,76]]
    .map(([x,y],n)=>`<i style="left:${x}%;top:${y}%;--c:${shade(n)};--wait:${n*.045}"></i>`),
   circles:(colour=shade)=>[[50,50,62],[12,20,24],[86,78,30],[82,14,18],[16,80,20],[94,46,12],[6,52,14],[50,50,96],[30,14,9],[70,88,11]]
    .map(([x,y,d],n)=>`<i class="${n%3===2||n===7?'ring':''}" style="left:${x}%;top:${y}%;width:${d}vmin;--c:${colour(n)};--wait:${n*.06}"></i>`),
   bubbles:()=>decor.circles(n=>['#8c8c8c','#b9b9b9','#5f5f5f'][n%3]),
   lines:()=>Array.from({length:14},(_,n)=>n<7?`<i style="left:${(n+1)*12.5}%;--wait:${n*.05}"></i>`:`<b style="top:${(n-6)*12.5}%;--wait:${(n-7)*.05}"></b>`)
  };
  const screen=(kind,parts)=>{
   const box=document.createElement('div'),art=document.createElement('div'),text=document.createElement('div');
   box.className='deck-screen';art.className='deck-art '+kind;art.setAttribute('aria-hidden','true');text.className='deck-text';
   art.innerHTML=decor[kind]().join('');
   text.append(...parts);box.append(art,text);screens.push(box);
   /* stays where the screen starts, to measure how far the page has moved past it */
   const mark=document.createElement('i');mark.className='deck-mark';box.mark=mark;
   return box;
  };
  const headline=source=>{
   const h=document.createElement('h2');h.className='deck-title';
   h.textContent=(source.innerText||source.textContent).trim().replace(/\.$/,'');
   return h;
  };
  if(dark&&rowsBox){
   dark.classList.add('deck');
   dark.style.setProperty('--deck',getComputedStyle(dark).backgroundColor);
   const top=dark.querySelector(':scope>h2');
   if(top){
    const badge=top.previousElementSibling,desc=top.nextElementSibling;
    const first=screen('ribbons',[badge,headline(top),desc]);
    rowsBox.prepend(first.mark,first);
    top.hidden=true;
   }
   [['.proof-portfolio','squares'],['.proof-values','circles']].forEach(([which,kind])=>{
    const article=rowsBox.querySelector(which),head=article?.querySelector('.proof-feature-head');
    if(!head)return;
    const title=head.querySelector('h3');
    const front=screen(kind,[head.querySelector('.proof-eyebrow'),headline(title),head.querySelector('.proof-summary'),head.querySelector('.proof-link')].filter(Boolean));
    article.before(front.mark,front);
    head.remove();
    /* the cards become a list with its own short heading */
    const list=article.querySelector('dl,ol');
    if(!list)return;
    const values=list.tagName==='OL',sub=document.createElement('h3');
    sub.className='deck-sub';
    sub.textContent=urdu?(values?'آپ کیا توقع رکھ سکتے ہیں':'ایک ٹیم سے آپ کو کیا ملتا ہے'):(values?'What you can expect':'What one team gives you');
    list.classList.remove('pop','scrub');
    list.classList.add(values?'deck-cols':'deck-rows');
    article.prepend(sub);
   });
   const kicker=dark.querySelector(':scope>.dark-kicker'),tiles=dark.querySelector(':scope>.tiles');
   if(kicker&&tiles){
    const badge=kicker.previousElementSibling,desc=kicker.nextElementSibling,block=document.createElement('div');
    block.className='deck-block';
    const front=screen('lines',[badge,headline(kicker),desc]);
    rowsBox.append(front.mark,front,block);
    block.append(tiles);kicker.remove();
    /* one line under each industry, in the order they are listed */
    const about=urdu?['سائٹ برانڈنگ، ماڈلز اور لانچ ایونٹس','مینو، سائن بورڈ اور پیکجنگ','عوامی مہمات اور سڑک کے نشانات','دکان کی برانڈنگ اور ڈسپلے','ایونٹس، ٹرافیاں اور تمغے','لیبل، پرچار اور آؤٹ ڈور اشتہارات','نمائشی اسٹال اور ڈسپلے','شو روم برانڈنگ اور ایونٹس','رہنما نشانات اور پرنٹ','پیکجنگ اور تشہیری مواد','ڈبے، ڈسپلے اور کیٹلاگ','اسٹور سجاوٹ اور مہمات','سائٹ سائن ایج اور ہورڈنگز','تہوار کی سجاوٹ اور اشتہارات','اندرونی سائن ایج اور تحائف','اسٹیج، اسکرین اور روشنی']
     :['Site branding, scale models and launch events','Menus, signboards and food packaging','Public campaigns and roadside signs','Shopfront branding and displays','Events, trophies and medals','Labels, promotions and outdoor ads','Exhibition stands and product displays','Showroom branding and events','Wayfinding signs and printed material','Packaging and promotional material','Boxes, displays and catalogues','Store décor and campaigns','Site signage and hoardings','Festive décor and advertising','Interior signs and guest gifts','Stages, screens and lighting'];
    tiles.classList.add('deck-industries');
    /* site.js redraws this list after us, so the lines are put back whenever it does */
    const describe=()=>[...tiles.children].forEach((li,i)=>{if(about[i]&&!li.querySelector('.tile-text'))li.append(line('tile-text',about[i]))});
    new MutationObserver(describe).observe(tiles,{childList:true,subtree:true});
    describe();
   }
   blocks.push(...[...rowsBox.children].filter(e=>!e.classList.contains('deck-mark')));
  }
  if(clients){
   const [badge,title,desc]=urdu?['ہمارے کلائنٹس','جن برانڈز کے ساتھ ہم نے کام کیا','خوراک اور ریٹیل سے لے کر حکومت اور رئیل اسٹیٹ تک۔']:['Our clients','Brands we work with','From food and retail to government and real estate.'];
   const h=document.createElement('h2');h.className='deck-title';h.textContent=title;
   const intro=screen('bubbles',[line('sec-badge',badge),h,line('sec-desc',desc)]);
   intro.classList.add('light');
   // A wrapper of its own, so the pinned screen lets go after the client section
   // and does not stay on top of everything further down the page.
   const hold=document.createElement('div');hold.className='deck-hold';
   clients.before(hold);
   hold.append(intro.mark,intro,clients);
   clients.classList.add('over-intro');
  }
  /* every dark block sticks once its end is on screen, so the next one can cover it */
  const pin=()=>blocks.forEach(b=>{b.style.top=Math.min(0,innerHeight-b.offsetHeight)+'px'});
  /* list rows arrive early and are all in place before the next screen can rise over them */
  const arrive=()=>document.querySelectorAll('.deck-rows,.deck-cols').forEach(list=>{
   const t=(innerHeight*.95-list.getBoundingClientRect().top)/(innerHeight*.35);
   [...list.children].forEach((row,i)=>row.style.setProperty('--r',unit(t-i*.12).toFixed(3)));
  });
  addEventListener('scroll',()=>requestAnimationFrame(arrive),{passive:true});
  arrive();
  const build=()=>screens.forEach(box=>{
   /* plain colour when it lands; shapes arrive with the next scroll */
   const next=box.nextElementSibling,past=-box.mark.getBoundingClientRect().top;
   box.style.setProperty('--show',unit(past/(innerHeight*.45)).toFixed(3));
   box.style.setProperty('--cover',next?unit(1-next.getBoundingClientRect().top/innerHeight).toFixed(3):0);
  });
  if(screens.length){
   const watch=new ResizeObserver(pin);
   blocks.forEach(b=>watch.observe(b));
   addEventListener('resize',pin);
   addEventListener('scroll',build,{passive:true});
   pin();build();
   dispatchEvent(new Event('resize'));
  }
 }
})();
