(()=>{
 const grid=document.querySelector('.page-logos .logo-grid');
 const rows=document.querySelector('#logo-rows') || document.createElement('div');
 const logos=grid ? Array.from(grid.querySelectorAll('img'),img=>({name:img.alt,src:img.src})) : window.STATEART?.data?.logos;
 if(!logos?.length)return;
 rows.className='logo-rows';
 const asset=path=>new URL(path,document.currentScript.src).href;
 const labels={'Team 9':'Team 99','School crest':'Forman Christian College'};
 const items=logos.map(x=>({...x,name:labels[x.name]||x.name}));
 // Project artwork supplements the CMS until individual logo files are supplied.
 const additions=[
  {name:'String Knots',src:asset('../img/studies/string-knots-1.webp')},
  {name:'Rumi Sultan',src:asset('../img/studies/rumi-sultan-1.webp')},
  {name:'Reidius Technologies',src:asset('../img/studies/reidius-technologies-2.webp')},
  {name:'H2O Water',src:asset('../img/work/portfolio/h2o-water-79-s.webp')},
  {name:'Krusteez',src:asset('../img/work/branding/01-s.webp')},
  {name:'Shah Noor Developers',src:asset('../img/studies/shah-noor-developers-1.webp')},
  {name:'Golden Kebab',src:asset('../img/studies/golden-kebab-2.webp'),sheet:true}
 ];
 additions.forEach((item,r)=>{
  if(!items.some(x=>x.name.toLowerCase()===item.name.toLowerCase())) items.splice(2+r*13,0,item);
 });
 const work=new Map([
  ['Socioon','socioon'],
  ['Team 99','team-99'],
  ['Technoor','technoor'],
  ['Victoria’s','victorias-coffee'],['Victoria’s Coffee','victorias-coffee'],
  ['Wise Market','wise-market'],
  ['Savour Foods','savour-foods'],
  ['Reidius Technologies','reidius-technologies'],
  ['String Knots','string-knots'],['Rumi Sultan','rumi-sultan'],
  ['OZ Developers','oz-developers'],['Lahore Sky','oz-developers'],
  ['Government of Punjab','punjab-government'],['Shah Noor Developers','shah-noor-developers'],
  ['Golden Kebab','golden-kebab'],['Krusteez','krusteez']
 ]);
 const per=Math.ceil(items.length/3);
 function tile(item,duplicate){
  const slug=work.get(item.name);
  const brandGallery=item.name==='H2O Water';
  const cell=document.createElement(slug||brandGallery?'a':'div');
  if(slug||brandGallery){
   cell.href=slug?'/case-studies/'+slug+'/':'/services/branding/#work';
   cell.setAttribute('aria-label','View '+item.name+' work');
   cell.dataset.cursor='View';
   if(duplicate)cell.tabIndex=-1;
  }
  cell.className='logo-tile';
  if(duplicate)cell.setAttribute('aria-hidden','true');
  const img=new Image();
  img.alt=duplicate?'':item.name;
  img.loading='lazy';
  img.style.cssText='max-width:min(140px,100%);object-fit:contain';
  if(item.name==='Shah Noor Developers')img.style.maxHeight='90px';
  if(item.sheet){
   // Display the white upper-right variant from the four-colour sheet.
   const frame=document.createElement('span');
   frame.style.cssText='display:block;width:94px;aspect-ratio:1.53;overflow:hidden';
   img.style.cssText+=';width:204%;max-width:none;max-height:none;transform:translate(-50%,0)';
   frame.append(img);
   cell.append(frame);
  }else cell.append(img);
  img.src=item.src;
  return cell;
 }
 const motion=matchMedia('(prefers-reduced-motion: reduce)');
 const phone=matchMedia('(max-width:560px)');
 let lastLayout='';
 function render(){
  const mosaic=!grid&&window.stateartMosaic;
  const pitch=mosaic?(phone.matches?106:152):(phone.matches?142:192);
  const groups=[0,1,2].map(r=>items.slice(r*per,(r+1)*per)).filter(group=>group.length);
  const copies=groups.map(group=>motion.matches||mosaic?1:1+Math.ceil(innerWidth/(pitch*group.length)));
  const layout=[pitch,mosaic?Math.ceil(innerWidth/pitch):0,...copies].join(',');
  if(layout===lastLayout)return;
  lastLayout=layout;
  rows.replaceChildren();
  groups.forEach((group,r)=>{
   const row=document.createElement('div');
   row.className=r%2?'logo-row rev':'logo-row';
   // Travel exactly one set, including the final gap, at a constant speed.
   const distance=pitch*group.length;
   row.style.setProperty('--travel',-distance+'px');
   row.style.animationDuration=distance/(phone.matches?26:38)+'s';
   for(let n=0;n<copies[r];n++)group.forEach(item=>row.append(tile(item,n>0)));
   rows.append(row);
  });
  if(mosaic)window.stateartMosaic(rows);
 }
 render();
 if(grid)grid.replaceWith(rows);
 window.addEventListener('resize',render);
 motion.addEventListener('change',render);
})();
