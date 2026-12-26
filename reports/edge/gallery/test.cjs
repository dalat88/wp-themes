const fs=require('node:fs'),assert=require('node:assert/strict')
const {chromium}=require(process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const review=process.argv[2]==='review'
const origin=review?'https://gallery-review-339.frosty-snow-fc82.workers.dev':'https://demo.1gom.dev'
const auth=review?{httpCredentials:{origin,username:'review',password:JSON.parse(fs.readFileSync(process.env.HOME+'/Public/theme/package-center/owner-private/staging-access.json')).STAGING_ACCESS}}:{}
;(async()=>{
 const browser=await chromium.launch({args:['--no-proxy-server']})
 try{
 for(const width of [1440,390]){
 const page=await browser.newPage({...auth,viewport:{width,height:920}})
 const errors=[]
 page.on('pageerror',e=>errors.push(e.message))
 const r=await page.goto(origin,{waitUntil:'domcontentloaded'})
 assert.equal(r.status(),200)
 await page.waitForSelector('article',{timeout:12000})
 await page.waitForFunction(()=>document.images[0].naturalWidth>0)
 await page.waitForTimeout(500)
 assert.equal(await page.locator('article').count(),12)
 assert.equal(await page.locator('#group option').count(),22)
 assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth))
 await page.screenshot({path:process.argv[2]+'-'+width+'.png'})
 await page.fill('#find','bongda-tv')
 await page.click('article .primary')
 await page.waitForFunction(()=>document.querySelector('#large').naturalWidth===1200,{},{timeout:12000})
 assert((await page.innerText('#heading')).startsWith('005-bongda-tv'))
 await page.click('#close')
 await page.click('article [data-op=download]')
 assert((await page.innerText('#hint')).includes('ZIP'))
 await page.click('#close')
 await page.click('article [data-op=feedback]')
 if(review){
 await page.fill('[name=email]','check@example.invalid')
 await page.fill('textarea','Kiểm thử trên staging')
 const [res]=await Promise.all([page.waitForResponse(r=>r.url()===origin+'/feedback'),page.click('#send')])
 assert.equal(res.status(),204)
 }
 await page.click('#close')
 await page.fill('#find','')
 await page.selectOption('#group',{label:'Esports'})
 assert((await page.locator('article').count())>0)
 await page.selectOption('#group','')
 await page.evaluate(()=>window.scrollTo(0,document.body.scrollHeight))
 await page.waitForFunction(()=>document.querySelectorAll('article').length>12)
 await page.evaluate(async()=>{
  for(let i=0;i<40&&document.querySelectorAll('article').length<339;i++){
   window.scrollTo(0,document.body.scrollHeight)
   await new Promise(resolve=>setTimeout(resolve,110))
  }
 })
 assert.equal(await page.locator('article').count(),339)
 assert.equal(await page.locator('article').last().getAttribute('data-key'),'339-footballreplay')
 assert.deepEqual(errors,[])
 console.log(width,'OK',await page.locator('article').count())
 await page.close()
 }
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1})
