import test from 'node:test';
import assert from 'node:assert/strict';
import {calculateQuote, defaults} from './calculateQuote.ts';
import {handoff} from './handoff.ts';
import card from './mock-card.json' with {type:'json'};

function transfer(id,changes={}){
  const service=card.services.find(s=>s.id===id);
  const selection={...defaults(service),...changes};
  const quote=calculateQuote(card,selection);
  const links=handoff(service,selection,quote,service.name);
  if(!links)return null;
  const url=new URL(links.official,'https://stateart.pk');
  const data=JSON.parse(decodeURIComponent(url.hash.slice('#estimate='.length)));
  assert.equal(url.pathname,'/calculator/');
  assert.equal(data.tab,url.searchParams.get('tab'));
  assert.equal(data.product,url.searchParams.get('product'));
  assert.ok(links.order.startsWith('/contact/#calc-quote='));
  const request=new URLSearchParams(links.order.split('#')[1]);
  assert.equal(data.summary,request.get('summary'));
  assert.ok(data.summary.includes('Total '+quote.total));
  assert.ok(!Object.hasOwn(data.values,'rate'));
  return {...data,type:request.get('calc-quote')};
}
test('every built-in service has both destinations',()=>{
  for(const {id} of card.services)assert.ok(transfer(id)?.type,id);
});
test('print variations, stock, copies and finishing',()=>{
  const flyer=transfer('printing');
  assert.equal(flyer.product,'flyer');
  assert.deepEqual(flyer.values,{size:'a4',copies:1000,designs:1,stock:'art',gsm:'150',sides:'two',ink:'cmyk',finish:'matte'});
  const cards=transfer('cards',{quantity:1500,double:false,material:'card350',addons:['uv']});
  assert.equal(cards.product,'business-card');
  assert.equal(cards.values.gsm,'350');
  assert.equal(cards.values.copies,1500);
  assert.equal(cards.values.sides,'one');
  assert.equal(cards.values.finish,'uv');
  const custom=transfer('printing',{size:'Custom',width:140,height:199});
  assert.equal(custom.product,null);
  assert.match(custom.values.format,/140 × 199 mm/);
  assert.equal(transfer('printing',{quantity:0}),null);
});
test('keeps flat sheets separate from box dimensions and preserves factors and units',()=>{
  assert.equal(transfer('packaging').values.width,undefined);
  assert.equal(transfer('smd').unit,'m');
  assert.equal(transfer('flex').unit,'ft');
  assert.deepEqual(transfer('retail-branding',{quantity:3,factors:[4,5]}).values,{shops:3,shelves:4,strips:5});
  assert.equal(transfer('3d-sign-boards').type,'Signage');
});
