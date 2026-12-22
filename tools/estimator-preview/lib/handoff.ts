import type {Selection, Service, Quote} from './types';

const types:Record<string,string> = {
  printing:'Printing', flex:'Flex', smd:'SMD', signage:'Signage', '3d-sign-boards':'Signage',
  'outdoor-advertising':'Outdoor advertising', 'billboard-advertising':'Outdoor advertising',
  'vehicle-branding':'Outdoor advertising', branding:'Branding', 'retail-branding':'Branding',
  'project-execution':'Project execution', 'events-stages':'Events & stages',
  'exhibition-stands':'Exhibition stands', 'exhibition-stall-fabrication':'Exhibition stands',
  'interiors-fit-outs':'Interiors & fit-outs', 'architectural-models':'Architectural models',
  'sculptures-monuments':'Sculptures & monuments', 'festive-decor':'Festive & Ramadan decor',
  'corporate-gifts':'Corporate gifts & awards', packaging:'Packaging design',
  'custom-calligraphy':'Custom Calligraphy', medals:'Medals', albums:'Albums',
  trophies:'Trophies', lights:'Lights', flags:'Flags'
};
const counts:Record<string,string[]> = {
  albums:['albums','spreads'], lights:['zones','fixtures'], 'festive-decor':['zones','pieces'],
  branding:['brands','items'], 'retail-branding':['shops','shelves','strips'],
  'project-execution':['sites','days','teams'], 'corporate-gifts':['sets','items'],
  medals:['groups','per'], trophies:['groups','per']
};
const footprints=['events-stages','exhibition-stands','exhibition-stall-fabrication',
  'interiors-fit-outs','architectural-models','sculptures-monuments'];

// Transfer specifications only. The calculator uses its own rates and a customer
// enters contact details on the existing quotation form.
export function handoff(service:Service,x:Selection,quote:Quote,description:string){
  const tab=service.id==='cards'?'printing':service.id;
  if(quote.error || !Object.hasOwn(types,tab)) return;
  const {quantity:qty,width,height,addons}=x;
  const material=service.materials.find(m=>m.id===x.material)?.name ?? '';
  const sheet=service.pricingModel==='SHEET_BASED';
  const dimensions=width+' × '+height+' mm';
  const detail=sheet && x.size!=='Custom' ? ' • Size '+dimensions : '';
  const specs=(tab==='packaging'?'Flat dieline • ':'')+description+detail;
  const summary=[specs,quote.process,
    'Sample only (Rs) • Base '+quote.base+' • Extras '+quote.extras+' • Design '+quote.design+
    ' • Tax '+quote.tax+' • Total '+quote.total+' • Subject to review'].filter(Boolean).join('\n');
  const query=new URLSearchParams({tab});
  let values:Record<string,string|number>={qty,material};
  if(tab==='printing'){
    const card=service.id==='cards';
    const supported=card ? x.size==='Card' && ['card300','card350'].includes(x.material)
      : ['A4','A5','A6','DL'].includes(x.size) && ['art130','art150'].includes(x.material);
    if(supported){
      query.set('product',card?'business-card':'flyer');
      values={designs:1,copies:qty,size:x.size.toLowerCase(),stock:card?'card':'art',
        gsm:x.material.slice(-3),sides:x.double?'two':'one',ink:'cmyk',
        finish:addons.includes('matte')?'matte':addons.includes('uv')?'uv':'none'};
    }else{
      values={designs:1,copies:qty,sides:x.double?1:0,format:dimensions+' · '+material};
    }
  }else if(counts[tab]){
    const numbers=[qty,...(x.factors??[])];
    values=Object.fromEntries(counts[tab].map((key,i)=>[key,numbers[i]]));
  }else if(tab!=='packaging'){
    values.width=width;
    values[footprints.includes(tab)?'depth':'height']=height;
    // The supplied dimensions already describe the model, not the original building.
    if(tab==='architectural-models') values.scale=1;
    if(addons.some(a=>['led-backlighting','halo-lighting','illuminated-fascia'].includes(a))) values.lighting=1;
    if(addons.includes('flag-pole')) values.pole=1;
    if(addons.includes('reception-desk')) values.extras='Reception desk';
  }
  const payload={tab,product:query.get('product'),unit:service.dimensionUnit,stock:x.material,values,summary};
  return {
    official:'/calculator/?'+query+'#estimate='+encodeURIComponent(JSON.stringify(payload)),
    order:'/contact/#'+new URLSearchParams({'calc-quote':types[tab],summary})
  };
}
