// CSS/JS fixture tests, not a replacement for PHP/MySQL integration tests.
const {chromium} = require('playwright');
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const root = path.resolve(__dirname, '..');
const css = ['app.css','traffic.css','random-cam.css'].map(f=>fs.readFileSync(path.join(root,'public/assets',f),'utf8')).join('\n');
const js = fs.readFileSync(path.join(root,'public/assets/random-cam.js'),'utf8');
const html = `<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><style>${css}</style>
<body class="random-body"><header class="topbar public-topbar"><div class="topbar-primary"><a class="brand">Camasturbate</a><nav class="topbar-public-actions"><a class="admin-link">Catalog</a><a class="admin-link">Niches</a><a class="admin-link active">Camasturandom</a></nav></div><div class="topbar-actions topbar-admin-actions"><a class="admin-link">Admin</a></div></header>
<main class="container random-page" data-random-cam data-performer-id="1" data-next-url="/index.php?route=random-next" data-gender="f" data-niche="cosplay" data-swipe="1" data-empty-label="No matching performers" data-error-label="Error">
<section class="random-heading"><h1>Random Cam</h1></section><nav class="random-niche-summary"><span>Niche: <strong>Cosplay</strong></span><a href="/niches/?view=random&gender=f">Change</a><a href="/?gender=f">All niches</a></nav>
<section class="random-stage" data-random-stage><div data-random-player-host></div><div data-random-meta></div><div class="random-actions"><a class="button" data-random-next href="/?next=1&niche=cosplay&gender=f">Next</a><a class="button" data-random-join href="#">Join</a></div><a data-random-issue href="/?next=1&issue=1&niche=cosplay&gender=f">Issue</a><div data-random-status></div></section></main><script>${js}</script></body>`;
(async()=>{
  const browser=await chromium.launch({headless:true});
  try {
    for(const width of [1280,768,390,320]) {
      const page=await browser.newPage({viewport:{width,height:900}});
      const errors=[];const requests=[];
      page.on('pageerror',e=>errors.push(e.message));
      await page.route('http://lcf.test/**',async route=>{
        const url=new URL(route.request().url());
        if(url.searchParams.get('route')==='random-next') {
          requests.push(url);
          await route.fulfill({contentType:'application/json',body:JSON.stringify({ok:true,performer:{id:2,name:'Demo',join_url:'http://lcf.test/?random_go=2',show_name:true,player:{mode:'iframe',url:'about:blank',sandbox:true}}})});
        } else await route.fulfill({contentType:'text/html',body:html});
      });
      await page.goto('http://lcf.test/');
      await page.locator('[data-random-next]').click();
      await page.waitForFunction(()=>document.querySelector('[data-random-meta] h2')?.textContent==='Demo');
      assert.equal(requests.length,1);assert.equal(requests[0].searchParams.get('niche'),'cosplay');assert.equal(requests[0].searchParams.get('gender'),'f');
      await page.locator('[data-random-issue]').click();
      await page.waitForFunction(()=>document.querySelector('[data-random-next]').getAttribute('aria-disabled')==='false');
      assert.equal(requests[1].searchParams.get('niche'),'cosplay');assert.equal(requests[1].searchParams.get('reason'),'stream_issue');
      await page.locator('[data-random-stage]').dispatchEvent('pointerdown',{pointerType:'touch',clientX:250,clientY:100});
      await page.locator('[data-random-stage]').dispatchEvent('pointerup',{pointerType:'touch',clientX:120,clientY:100});
      await page.waitForFunction(()=>document.querySelector('[data-random-next]').getAttribute('aria-disabled')==='false');
      assert.equal(requests[2].searchParams.get('niche'),'cosplay');assert.equal(requests[2].searchParams.get('reason'),'swipe');
      assert.deepEqual(errors,[]);
      const layout=await page.evaluate(()=>({overflow:document.documentElement.scrollWidth>innerWidth,brand:document.querySelector('.brand').getBoundingClientRect().right,nav:document.querySelector('.topbar-public-actions').getBoundingClientRect().left,admin:document.querySelector('.topbar-admin-actions').getBoundingClientRect().left}));
      assert.equal(layout.overflow,false,`No page overflow at ${width}`);
      if(width>900){assert(layout.nav>layout.brand);assert(layout.nav<layout.admin);assert(layout.nav-layout.brand<60);}
      console.log(`PASS ${width}px: header layout, Next, issue, swipe, niche/gender persistence, no JS errors`);
      await page.close();
    }
  } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
