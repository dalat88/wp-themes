const fs=require('node:fs'),assert=require('node:assert/strict')
const {chromium}=require(process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const review=process.argv[2]==='review'
const origin=review?'http://127.0.0.1:24906':'https://demo.1gom.dev'
const auth={}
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
 assert([12,24].includes(await page.locator('article').count()))
 assert.equal(await page.locator('#group option').count(),22)
 assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth))
 assert.equal(await page.locator('#grid').evaluate(el=>getComputedStyle(el).gridTemplateColumns.split(' ').length),width===390?1:4)
 await page.screenshot({path:process.argv[2]+'-'+width+'.png'})
 await page.fill('#find','bongda-tv')
 assert.equal(await page.locator('article .primary').first().getAttribute('href'),'/005/')
 await page.click('article .cover')
 await page.waitForFunction(()=>document.querySelector('#large').naturalWidth===1200,{},{timeout:12000})
 assert((await page.innerText('#heading')).startsWith('005-bongda-tv'))
 await page.click('#close')
 const [dl]=await Promise.all([page.waitForEvent('download',{timeout:25000}),page.click('article [data-op=download]')])
 assert.equal(dl.suggestedFilename(),'005-bongda-tv.zip')
 assert.equal(await dl.failure(),null)
 const metadata=await (await page.request.get(origin+'/manifest/')).json()
 assert.equal(require('crypto').createHash('sha256').update(fs.readFileSync(await dl.path())).digest('hex'),metadata.packages['005'].sha256)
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
