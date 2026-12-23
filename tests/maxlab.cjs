// Playwright on the local upgrade fixture with manual VI and KO choices.
const {chromium}=require('playwright'),assert=require('node:assert/strict')
const base='http://127.0.0.1:'+Number(process.env.WB_PORT||8137)+'/'
const dir=process.env.WB_SHOTS||'dist/v2.2.0/screenshots/'
;(async()=>{
 const browser=await chromium.launch({channel:'chrome'})
 const p=await browser.newPage({viewport:{width:1440,height:920}})
 const issues=[]
 p.on('response',r=>{if(r.status()>=400)issues.push([r.status(),r.url()])})
 p.on('pageerror',e=>issues.push(e.message))
 p.on('requestfailed',r=>issues.push([p.url(),r.url(),r.failure()?.errorText]))
 p.on('console',m=>{if(m.type()==='error')issues.push(m.text())})
 async function go(path){
  await p.waitForLoadState('networkidle');await p.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(()=>resolve()))))
  const response=await p.goto(base+path)
  assert.equal(response.status(),200)
  await p.evaluate(async()=>{await document.fonts.ready;await Promise.all([...document.images].map(i=>{i.loading='eager';return i.decode()}))})
  assert.equal(await p.locator('link[rel=canonical]').count(),1)
  assert(await p.locator('link[hreflang]').count()>=2)
  assert.equal(await p.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false)
 }
 async function shot(name,selector){
  const opt={path:dir+name+'.png',animations:'disabled'}
  if(selector)await p.locator(selector).screenshot(opt)
  else await p.screenshot({...opt,fullPage:true})
 }
 try{
  await go('vi/')
  console.log(await p.locator('.family b').allTextContents(),await p.locator('.lead h3').allTextContents())
  assert.equal(await p.locator('.family').count(),3)
  assert((await p.locator('.family b').allTextContents()).includes('Handheld XRF'))
  assert.equal(await p.locator('.news-secondary').count(),3)
  assert.equal(new Set(await p.locator('.lead a').evaluateAll(a=>a.map(x=>x.href))).size,4)
  assert((await p.locator('.news-featured').boundingBox()).x<(await p.locator('.news-secondary').first().boundingBox()).x)
  assert(!(await p.innerText('body')).includes('Web Bư'))
  await shot('01-homepage-desktop')
  await shot('07-frontend-category-cards','section.groups')
  await shot('14-frontend-featured-news','section.news')
  await shot('18-footer-maxlab','footer')
  await p.setViewportSize({width:390,height:880});await p.waitForTimeout(1500)
  await shot('02-homepage-mobile')
  await p.click('.toggle');assert(await p.locator('nav').isVisible());await p.click('.toggle')
  await p.setViewportSize({width:1440,height:920});await p.waitForTimeout(1500)
  await go('ko/');assert.equal(await p.locator('.family').count(),2)
  console.log('KO',await p.locator('.family h3').allTextContents(),await p.locator('.news-featured h3').innerText())
  await shot('03-homepage-ko')
  for(const [path,name] of [['san-pham/','08-product-list'],['danh-muc/handheld-vi/','09-product-category'],['thiet-bi/icp-750/','10-product-detail'],['san-pham/?find=ICP','11-product-search'],['tin-tuc/','15-news-list'],['bai-viet/doc-pho-xrf-tu-vi-tri-va-cuong-do-dinh/','16-news-detail'],['lien-he/','17-contact']]){
   await go('vi/'+path);await shot(name)
  }
  for(const [path,q] of [['vi/san-pham/','ICP'],['vi/san-pham/','ICP-750'],['vi/san-pham/','DF-1600'],['vi/san-pham/','XRF'],['vi/san-pham/','750'],['vi/san-pham/','cầm tay'],['ko/products/','휴대용'],['vi/san-pham/','no-match-000']]){
   await go(path+'?find='+encodeURIComponent(q))
   const count=await p.locator('.machines a').count()
   console.log(q,count);assert.equal(count>0,!q.startsWith('no-match'))
  }
  await go('vi/san-pham/?group=nothing');assert.equal(await p.locator('.machines a').count(),0)
  await go('vi/san-pham/?group=xrf&find=DF');assert((await p.locator('a[lang=ko]').getAttribute('href')).includes('xrf-ko'))
  console.log('issues',issues);assert.equal(issues.length,0)
 }finally{await browser.close()}
})()
