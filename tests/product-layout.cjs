// Run with Playwright and local WordPress product URLs as arguments.
const {chromium}=require('playwright')
const assert=require('node:assert/strict')
const urls=process.argv.slice(2)
assert(urls.length && urls.every(url=>['localhost','127.0.0.1'].includes(new URL(url).hostname)))
;(async()=>{
 const browser=await chromium.launch({channel:'chrome'})
 try{
  const page=await browser.newPage()
  const errors=[]
  page.on('pageerror',error=>errors.push(error.message))
  for(const url of urls){
   const response=await page.goto(url)
   assert.equal(response.status(),200)
   assert.equal(await page.locator('h1').count(),1,url)
   if(await page.locator('.post-password-form').count()){
    assert.equal(await page.locator('.ml-overview,.ml-section,.ml-doc,[data-ml-doc]').count(),0)
    continue
   }
   for(const width of [320,360,375,390,430,768,820,1024,1280,1366,1440,1536,1920,2560]){
    await page.setViewportSize({width,height:width===1366?768:width===1536?864:900})
    const ok=await page.evaluate(()=>{
     const box=selector=>document.querySelector(selector)?.getBoundingClientRect()
     const media=box('.ml-gallery'),summary=box('.ml-summary'),first=box('.ml-section')
     return document.documentElement.scrollWidth<=innerWidth &&
      (innerWidth>850?Math.abs(media.top-summary.top)<1:media.bottom<=summary.top) &&
      (!first||first.top>=Math.max(media.bottom,summary.bottom)) &&
      [...document.querySelectorAll('.ml-jumps a')].every(a=>document.getElementById(a.hash.slice(1)))
    })
    assert(ok,url+' '+width)
   }
   const thumbs=page.locator('[data-large]')
   const sources=await thumbs.evaluateAll(items=>items.map(item=>item.dataset.large))
   assert.equal(new Set(sources).size,sources.length)
   if(sources.length>1){
    await thumbs.nth(1).press('Enter')
    assert.equal(await page.locator('[data-main]').getAttribute('href'),sources[1])
    assert.equal(await thumbs.nth(1).getAttribute('aria-pressed'),'true')
   }
  }
  assert.deepEqual(errors,[])
  console.log('OK',urls.length)
 }finally{await browser.close()}
})()
