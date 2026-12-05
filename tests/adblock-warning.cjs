const fs = require('fs');
const vm = require('vm');
const assert = require('assert');
const source = fs.readFileSync(__dirname + '/../public/assets/adblock-warning.js', 'utf8');
function run({blocked = false, mode = 'detected', stored = false} = {}) {
  const listeners = {};
  const storage = new Map(stored ? [['lcf-adblock-warning-dismissed', '1']] : []);
  const button = {addEventListener(type, fn) {this[type] = fn;}};
  const notice = {hidden: true, dataset:{mode}, querySelector(){return button;}};
  const bait = {isConnected: true, className:'',style:{},setAttribute(){},getBoundingClientRect(){return {height:blocked ? 0 : 1};},remove(){this.isConnected=false;}};
  const document = {querySelector(){return notice;},createElement(){return bait;},body:{appendChild(el){el.isConnected=true;}}};
  const window = {getComputedStyle(){return {display:'block',visibility:'visible'};}, setTimeout(fn){fn();}, addEventListener(type,fn){listeners[type]=fn;}};
  const sessionStorage = {getItem(k){return storage.get(k)},setItem(k,v){storage.set(k,v)}};
  vm.runInNewContext(source,{document,window,sessionStorage});
  return {notice,button,listeners,storage};
}
assert.strictEqual(run().notice.hidden,true);
let detected=run({blocked:true}); assert.strictEqual(detected.notice.hidden,false);
detected.button.click();assert.strictEqual(detected.notice.hidden,true);assert.strictEqual(detected.storage.get('lcf-adblock-warning-dismissed'),'1');
assert.strictEqual(run({blocked:true,stored:true}).notice.hidden,true);
let errorOnly=run({blocked:true,mode:'playback_error'});assert.strictEqual(errorOnly.notice.hidden,true);
errorOnly.listeners['lcf-player-failed']();assert.strictEqual(errorOnly.notice.hidden,false);
let randomError=run({blocked:true,mode:'playback_error'});randomError.listeners['lcf-random-player-failed']();assert.strictEqual(randomError.notice.hidden,false);
assert.strictEqual(run({blocked:false,mode:'playback_error'}).notice.hidden,true);
console.log('PASS: no blocker, detection, dismissal, session suppression, model and Random failures');
