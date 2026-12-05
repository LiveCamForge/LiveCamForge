// Runs the production Random script against a minimal DOM/fetch fixture in Node.
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const assert = require('node:assert/strict');
function element(extra={}) {
  return Object.assign({listeners:{},attributes:{},dataset:{},innerHTML:'',textContent:'',
    classList:{toggle(){}},setAttribute(k,v){this.attributes[k]=v;},
    addEventListener(k,fn){this.listeners[k]=fn;},querySelectorAll(){return[];}},extra);
}
const next=element({href:'https://lcf.test/?next=1&gender=f&niche=cosplay'});
const issue=element({href:'https://lcf.test/?next=1&issue=1&gender=f&niche=cosplay'});
const host=element(),meta=element(),join=element(),status=element();
const stage=element({querySelector(s){return {'[data-random-player-host]':host,'[data-random-meta]':meta,'[data-random-join]':join}[s]||null;}});
const app=element({dataset:{nextUrl:'https://lcf.test/index.php?route=random-next',gender:'f',niche:'cosplay',swipe:'1',performerId:'1',emptyLabel:'Empty'},querySelector(s){return {'[data-random-stage]':stage,'[data-random-status]':status,'[data-random-next]':next,'[data-random-issue]':issue}[s]||null;}});
const requests=[],navigations=[];let fail=false;
const context={URLSearchParams,AbortController,performance,setTimeout,clearTimeout,
  document:{querySelector(s){return s==='[data-random-cam]'?app:null;}},
  window:{setTimeout,clearTimeout,location:{assign(url){navigations.push(url);}}},
  fetch:async url=>{requests.push(new URL(url));return {ok:!fail,headers:{get:()=> 'application/json'},json:async()=>fail?{ok:false,code:'NO_ELIGIBLE_PERFORMER'}:{ok:true,performer:{id:42,name:'Test',show_name:true,join_url:'https://lcf.test/?random_go=42',player:{mode:'iframe',url:'about:blank'}}}};}
};
vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../public/assets/random-cam.js'),'utf8'),context);
const wait=()=>new Promise(resolve=>setTimeout(resolve,5));
(async()=>{
  next.listeners.click({preventDefault(){}});await wait();
  assert.equal(requests[0].searchParams.get('niche'),'cosplay');assert.equal(requests[0].searchParams.get('gender'),'f');assert.equal(requests[0].searchParams.get('reason'),'button');
  assert(meta.innerHTML.includes('Test'));assert.equal(join.href,'https://lcf.test/?random_go=42');
  issue.listeners.click({preventDefault(){}});await wait();
  assert.equal(requests[1].searchParams.get('niche'),'cosplay');assert.equal(requests[1].searchParams.get('current_id'),'42');assert.equal(requests[1].searchParams.get('reason'),'stream_issue');
  stage.listeners.pointerdown({pointerType:'touch',clientX:250,clientY:50});stage.listeners.pointerup({pointerType:'touch',clientX:100,clientY:50});await wait();
  assert.equal(requests[2].searchParams.get('reason'),'swipe');assert.equal(requests[2].searchParams.get('niche'),'cosplay');
  fail=true;next.listeners.click({preventDefault(){}});await wait();
  assert.equal(navigations[0],next.href);assert.equal(next.attributes['aria-disabled'],'false');
  console.log('PASS: Next, issue, swipe, niche/gender persistence, CTA update, empty-result fallback and busy reset.');
})().catch(error=>{console.error(error);process.exitCode=1;});
