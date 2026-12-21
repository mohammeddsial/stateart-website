/* Only values are editable; no front-end styles, markup or scripts are exposed. */
(() => {
 'use strict';
 const boot=()=>{
  const host=document.getElementById('stateart-page-editor');
  const source=document.getElementById('stateart-editor-data');
  const hidden=document.getElementById('stateart-editor-values');
  if(!host||!source||!hidden||host.dataset.ready)return;
  host.dataset.ready='1';
  let data;try{data=JSON.parse(source.textContent)}catch{return}
  let values=data.values && typeof data.values==='object' && !Array.isArray(data.values)?{...data.values}:{};
  const fields=Array.isArray(data.fields)?data.fields:[];
  const toolbar=document.createElement('div');toolbar.style.cssText='display:flex;gap:12px;flex-wrap:wrap;margin:16px 0';
  const search=document.createElement('input');search.type='search';search.placeholder='Search page text, image or link';search.setAttribute('aria-label','Search page content');search.style.minWidth='270px';
  const groups=document.createElement('select');groups.setAttribute('aria-label','Page section');
  for(const name of ['All sections',...new Set(fields.map(f=>f.group))]){const option=document.createElement('option');option.value=name;option.textContent=name;groups.append(option)}
  const status=document.createElement('p');status.setAttribute('role','status');
  const list=document.createElement('div');toolbar.append(search,groups);host.append(toolbar,status,list);
  let limit=30;
  const save=(field,value)=>{
   if(value===field.default)delete values[field.id];else values[field.id]=value;
   hidden.value=JSON.stringify(values);hidden.dispatchEvent(new Event('input',{bubbles:true}));hidden.dispatchEvent(new Event('change',{bubbles:true}));
   // The native block editor tracks this registered meta value and its revisions.
   try{const store=window.wp?.data;if(store){const meta=store.select('core/editor')?.getEditedPostAttribute('meta')||{};store.dispatch('core/editor')?.editPost({meta:{...meta,_stateart_editor_values:{...values}}})}}catch{}
  };
  function render(){
   list.replaceChildren();const query=search.value.trim().toLocaleLowerCase();
   const matches=fields.filter(f=>(groups.value==='All sections'||f.group===groups.value)&&(!query||(f.label+' '+f.default+' '+(values[f.id]??'')+' '+f.group).toLocaleLowerCase().includes(query)));
   status.textContent=`${matches.length} editable fields. ${Object.keys(values).length} field overrides. Use Update to publish changes.`;
   for(const field of matches.slice(0,limit)){
    const row=document.createElement('div');row.style.cssText='border-top:1px solid #dcdcde;padding:16px 0;max-width:1000px';
    const label=document.createElement('label');label.htmlFor='sa-field-'+field.id;label.style.cssText='display:block;font-weight:600;margin-bottom:8px';label.textContent=field.group+' — '+field.label;
    const input=document.createElement(field.type==='text'&&field.default.length>100?'textarea':'input');input.id=label.htmlFor;input.value=Object.hasOwn(values,field.id)?values[field.id]:field.default;input.style.cssText='display:block;width:100%;margin-bottom:8px';
    if(input.tagName==='TEXTAREA')input.rows=3;else input.type='text';
    if(/[\u0600-\u06ff]/.test(input.value))input.dir='rtl';
    input.addEventListener('input',()=>{save(field,input.value);input.dir=/[\u0600-\u06ff]/.test(input.value)?'rtl':'ltr'});row.append(label,input);
    if(field.type==='image'){
     const choose=document.createElement('button');choose.type='button';choose.className='button';choose.textContent='Choose finished artwork from Media Library';
     choose.onclick=()=>{if(!window.wp?.media)return;const frame=wp.media({title:'Choose finished artwork',button:{text:'Use this artwork'},multiple:false});frame.on('select',()=>{input.value=frame.state().get('selection').first().toJSON().url;save(field,input.value)});frame.open()};row.append(choose);
    }
    const reset=document.createElement('button');reset.type='button';reset.className='button-link';reset.style.marginInlineStart='12px';reset.textContent='Reset field';reset.onclick=()=>{input.value=field.default;save(field,input.value)};row.append(reset);list.append(row);
   }
   if(matches.length>limit){const more=document.createElement('button');more.type='button';more.className='button';more.textContent='Show more fields';more.onclick=()=>{limit+=30;render()};list.append(more)}
  }
  search.addEventListener('input',()=>{limit=30;render()});groups.addEventListener('change',()=>{limit=30;render()});render();
 };
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',boot);else boot();
})();
