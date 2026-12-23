// Run with Playwright and Sharp installed locally. Only accepts a loopback site.
const {chromium}=require('playwright'),fs=require('fs'),sharp=require('sharp')
const base='http://127.0.0.1:'+Number(process.env.WB_PORT||8131)+'/'
const output=process.env.WB_SHOTS||'dist/v2.1.0/screenshots/'
;(async()=>{
const browser=await chromium.launch({channel:'chrome'})
try{
const p=await browser.newPage({viewport:{width:1440,height:900}})
p.setDefaultTimeout(20000)
p.on('pageerror',e=>console.log('JS',e.message.slice(0,120)))
p.on('response',r=>{if(r.status()>=400)console.log('HTTP',r.status(),new URL(r.url()).pathname)})
p.on('requestfailed',r=>console.log('failed',r.failure()?.errorText,new URL(r.url()).pathname))
p.on('console',m=>{if(m.type()==='error')console.log('console',m.text().slice(0,80))})
const go=async path=>{await p.goto(new URL(path,base).href,{waitUntil:'load'})}
const shot=async(name,fullPage=true)=>{
 await p.evaluate(async()=>{for(let i of document.images)i.loading='eager';await document.fonts.ready;await Promise.all([...document.images].map(i=>i.decode().catch(()=>{})))})
 await p.waitForTimeout(420);const file=output+name+'.png'
 await p.screenshot({path:file,fullPage,animations:'disabled'})
 await sharp(file).resize(310).toFile(name+'.jpg')
}
if(!process.env.ADMIN_ONLY){
for(let l of ['vi','ko']){
 await go(l+'/')
 for(let width of [360,375,390,430,768,1024,1366,1440,1920]){
 await p.setViewportSize({width,height:900})
 const metrics=await p.evaluate(()=>[document.documentElement.scrollWidth,document.documentElement.lang,document.querySelectorAll('h1').length,document.querySelectorAll('.family').length,document.querySelectorAll('.machines .card').length,document.querySelectorAll('link[rel=canonical]').length])
 if(JSON.stringify(metrics)!==JSON.stringify([width,l,1,6,6,1]))throw Error(JSON.stringify(metrics))
 if(width===1440||width===390)await shot((width===1440?(l==='vi'?'01':'02'):(l==='vi'?'03':'04'))+'-homepage-'+l+(width===1440?'-desktop':'-mobile'))
 }
 console.log(l,'9 widths, broken images',await p.locator('img').evaluateAll(a=>a.filter(i=>!i.naturalWidth).length))
}
await p.setViewportSize({width:1440,height:900})
await go('vi/')
await p.click('.bar button');await shot('10-language-switcher',false);await p.keyboard.press('Escape')
for(let [url,name] of [['vi/san-pham/','05-product-list'],['vi/tin-tuc/','07-news-list'],['vi/lien-he/','09-contact'],['vi/danh-muc/xrf-vi/','category']]){
 await go(url);console.log(url,await p.locator('.card').count())
 await shot(name)
 if(name.startsWith('05')||name.startsWith('07')){
 await p.locator('.card').first().click()
 await shot(name.startsWith('05')?'06-product-detail':'08-news-detail')
 }
 await p.click('.bar button');await p.click('a[lang=ko]')
 await p.waitForLoadState('networkidle');console.log(p.url(),await p.innerText('h1'))
}
}
if(!process.env.WB_QA_KEY)return
await go('wp-login.php')
await p.fill('#user_login','tester');await p.fill('#user_pass',fs.readFileSync(process.env.WB_QA_KEY,'utf8'));await p.click('#wp-submit')
await p.waitForLoadState('load')
for(let [url,name] of [['admin.php?page=wb','11-admin-overview'],['admin.php?page=wb-general','12-admin-general-settings'],['edit-tags.php?taxonomy=wb_product_category&post_type=wb_device','18-admin-categories'],['admin.php?page=mlang','19-admin-polylang'],['admin.php?page=wb-upgrade','20-admin-migration']]){
 await go('wp-admin/'+url);console.log(name,await p.title())
 await shot(name,false)
}
for(let [id,groups] of [[process.env.WB_HOME||7,{'slides':'13-admin-banner','blocks':'14-admin-homepage'}],[process.env.WB_DEVICE||11,{'model':'15-admin-product','gallery':'16-admin-gallery','specs':'17-admin-specifications'}]]){
 await go('wp-admin/post.php?post='+id+'&action=edit')
 await p.waitForTimeout(5000)
 await p.keyboard.press('Escape')
 const splitter=p.locator('[role=separator][aria-label="Drag to resize"]')
 if(await splitter.count()){
 const r=await splitter.first().boundingBox()
 if(r && r.y>320){await p.mouse.move(r.x+r.width/2,r.y+r.height/2);await p.mouse.down();await p.mouse.move(r.x+r.width/2,210,{steps:30});await p.mouse.up()}
 }
 for(let [key,name] of Object.entries(groups)){
 const el=p.locator('[data-name=wbc_'+key+']').first()
 if(!await el.count()){console.log('missing',key);continue}
 await el.evaluate(e=>e.scrollIntoView({block:'center'}))
 await p.waitForTimeout(350)
 await shot(name,false)
 }
}
}finally{await browser.close()}
})()
