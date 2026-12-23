// node --experimental-strip-types --test lib/calculateQuote.test.mjs
import test from 'node:test';
import assert from 'node:assert/strict';
import {calculateQuote, defaults, totalUnits, validateCard} from './calculateQuote.ts';
import card from './mock-card.json' with {type:'json'};

const byId = Object.fromEntries(card.services.map(row=>[row.id,row]));
const {printing:flyers,cards,flex:banners,branding:design}=byId;
const quote=(change={},service=flyers)=>calculateQuote(card,{...defaults(service),...change});

test('published mock defaults and line rounding',()=>{
  assert.deepEqual(validateCard(card),[]);
  for(const s of card.services) assert.ok(quote({},s).total>0);
  assert.deepEqual(quote(),{base:11502, extras:2500, design:0, tax:2520.36,total:16522.36,unit:16.52,process:'Digital',usage:'6 up · 180 sheets incl. 8% waste'});
  assert.equal(quote({double:false}).base,9882);
  assert.equal(quote({addons:['uv','design','matte']}).extras,6500);
  assert.equal(quote({addons:['uv','design','matte']}).design,3000);
});
test('slab edges, MOQ, quantity and actual savings',()=>{
  for(const [quantity,process] of [[500,'Digital'],[501,'Digital'],[2116,'Digital'],[2117,'Offset'],[5000,'Offset'],[5001,'Bulk offset']]) assert.equal(quote({quantity}).process,process);
  for(const quantity of [0,1.1,1000001,NaN]) assert.ok(quote({quantity}).error);
  assert.ok(quote({quantity:99},cards).error);
  assert.equal(quote({quantity:799}).nudge,undefined);
  assert.equal(quote({quantity:950}).nudge,undefined);
  assert.deepEqual(quote({quantity:5000}).nudge,{quantity:5001,unit:15.02,total:75125.04});
  assert.equal(quote({quantity:4999}).nudge.quantity,5001);
  assert.equal(quote({quantity:4800}).nudge.quantity,5000);
  assert.equal(quote({quantity:490,addons:['design']}).nudge.quantity,500);
});
test('the lowest eligible press depends on actual parent sheets and sides',()=>{
  const run=(quantity,params={})=>calculateQuote({...card,tax:0},{...defaults(flyers),quantity,...params});
  assert.equal(run(500).total,7001);
  assert.equal(run(501).total,7067.40);
  assert.equal(run(1000).total,14002);
  assert.equal(run(5001).total,63665.29);
  assert.equal(run(2117,{size:'A5'}).process,'Digital');
  assert.equal(run(4233,{double:false}).process,'Digital');
  assert.equal(run(4234,{double:false}).process,'Offset');
  assert.equal(quote({quantity:5001},cards).process,'Digital');
  assert.equal(quote({quantity:100000},cards).process,'Bulk offset');
  assert.equal(run(501,{size:'Custom',width:570,height:900}).process,'Offset');
  assert.equal(run(500,{size:'Custom',width:570,height:900}).process,'Digital');
});
test('sheet selection respects active minima, discounts and edits without relying on tier names or order',()=>{
  const draft=structuredClone(card);
  const tiers=draft.services[0].tiers;
  const input=defaults(flyers);
  const run=()=>calculateQuote(draft,input);
  const offset=tiers[1];
  offset.name='Other press';
  offset.setup=0;
  tiers.reverse();
  assert.equal(run().process,'Other press');
  offset.active=false;
  assert.equal(run().process,'Digital');
  offset.active=true;
  offset.rate=20000;
  assert.equal(run().process,'Digital');
  offset.discount=10;
  assert.equal(run().process,'Other press');
  offset.min=1001;
  assert.equal(run().process,'Digital');
});
test('custom dimensions include bleed, can rotate and must actually fit',()=>{
  const custom=(width,height)=>quote({size:'Custom',width,height});
  assert.equal(custom(297,210).total,quote().total);
  assert.equal(custom(578.2,900).error,undefined);
  assert.ok(custom(578.21,900).error);
  assert.ok(custom(22,40).error);
  assert.ok(custom(150,901).error);
});
test('area and fixed billing',()=>{
  assert.equal(quote({},banners).base,990);
  assert.equal(quote({quantity:2,addons:['eyelets','coating','design']},banners).extras,560);
  assert.equal(quote({quantity:2},design).total,7080);
  assert.ok(quote({height:0},banners).error);
});
test('reject unavailable choices and malformed drafts before publication',()=>{
  assert.ok(quote({addons:['matte','matte']}).error);
  assert.ok(quote({material:'unknown'}).error);
  for(const mutate of [
    c=>c.tax=101, c=>c.validDays=-1, c=>c.services[0].tiers[0].min=2,
    c=>c.services[0].tiers[0].discount=100, c=>c.services[0].materials[0].cost=-1,
    c=>c.services[0].materials=[], c=>c.services[0].addons[0].cost=NaN,
    c=>c.services[1].id='printing', c=>c.services.forEach(s=>s.active=false),
  ]) {
    const draft=structuredClone(card); mutate(draft);
    assert.ok(validateCard(draft).length);
  }
});

test('all 26 services and the card option have usable defaults',()=>{
  const canonical = 'printing flex packaging albums signage 3d-sign-boards smd lights exhibition-stands exhibition-stall-fabrication events-stages festive-decor branding retail-branding vehicle-branding outdoor-advertising billboard-advertising flags interiors-fit-outs architectural-models sculptures-monuments custom-calligraphy project-execution corporate-gifts medals trophies'.split(' ');
  assert.deepEqual(Object.keys(byId).sort(), [...canonical,'cards'].sort());
  assert.equal(new Set(card.services.map(s=>s.group)).size,6);
  for(const s of card.services) {
    const input=defaults(s), result=calculateQuote(card,input);
    assert.equal(result.error,undefined,s.id);
    assert.ok(Array.isArray(input.factors));
    assert.equal(result.unit,Number((result.total/totalUnits(input)).toFixed(2)),s.id);
    assert.ok(quote({quantity:0},s).error);
    assert.ok(quote({addons:['invalid']},s).error);
    assert.ok(quote({factors:[0]},s).error);
    assert.ok(quote({factors:[1000001]},s).error);
    if(s.factors) {
      assert.ok(quote({factors:[]},s).error);
      assert.ok(quote({quantity:1000000,factors:s.factors.map(()=>2)},s).error);
    }
  }
});
test('crew days and shelf strips price multiplied units at the correct tier',()=>{
  const crew=byId['project-execution'];
  const price=quote({quantity:2,factors:[3,2],addons:['travel-allowance']},crew);
  assert.equal(price.usage,'12 crew days');
  assert.equal(price.base,74100);
  assert.equal(price.extras,14400);
  assert.equal(price.unit,8702.5);
  const retail=quote({quantity:12,factors:[4,3]},byId['retail-branding']);
  assert.equal(retail.usage,'144 shelf strips');
  assert.equal(retail.base,16416);
  for(const factor of [1.5,0,-1,NaN,Infinity]) assert.ok(quote({factors:[1,factor]},crew).error);
});
test('metric screen pricing and area limits',()=>{
  const screen=byId.smd;
  assert.equal(quote({},screen).usage,'9 m²');
  assert.equal(quote({},screen).base,76500);
  assert.equal(quote({width:0.1,height:100},screen).usage,'10 m²');
  assert.ok(quote({width:0.09},screen).error);
  assert.ok(quote({width:100.01},screen).error);
  assert.ok(quote({width:0.1},banners).error);
  assert.ok(quote({height:0.25},banners).total>0);
});
