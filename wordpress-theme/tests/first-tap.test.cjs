// Run with node tests/first-tap.test.cjs
const {readFileSync} = require('node:fs');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const header = readFileSync(require('node:path').join(__dirname, '../header.php'), 'utf8');
const script = header.match(/<script id="stateart-first-tap" data-no-optimize="1" data-no-defer="1">([\s\S]*?)<\/script>/)[1];
function test({handled=false, cancel=false, other=false, open=false, connected=true, expanded=false, delayed=true}={}) {
  const window = new EventTarget();
  const document = new EventTarget();
  document.querySelector = sel => sel.startsWith('script') ? delayed : open;
  let count = 0;
  const button = {getAttribute:()=>String(expanded), isConnected:connected, click:()=>count++};
  vm.runInNewContext(script, {window, document});
  document.dispatchEvent(new Event('DOMContentLoaded'));
  const tap = new Event('click', {cancelable:true});
  Object.defineProperty(tap,'target',{value:{closest:()=>button}});
  if (handled) tap.preventDefault();
  window.dispatchEvent(tap);
  window.dispatchEvent(tap);
  if (cancel) window.dispatchEvent(Object.assign(new Event('keydown'), {key:'Escape'}));
  if (other) window.dispatchEvent(new Event('click'));
  document.dispatchEvent(new Event('DOMContentLiteSpeedLoaded'));
  window.dispatchEvent(tap);
  document.dispatchEvent(new Event('DOMContentLiteSpeedLoaded'));
  return count;
}
assert.equal(test(),1);
for (const opt of [{handled:true},{cancel:true},{other:true},{open:true},{connected:false},{expanded:true},{delayed:false}]) {
  assert.equal(test(opt),0,JSON.stringify(opt));
}
console.log('PASS: one delayed activation, no repeats, no stale or cancelled actions');
