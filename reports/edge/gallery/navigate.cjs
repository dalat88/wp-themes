const {chromium}=require(process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const assert=require('node:assert/strict')
const mode=process.argv[2],host=mode==='review'?'http://127.0.0.1:24906':'https://demo.1gom.dev'
;(async()=>{
 const b=await chromium.launch({args:['--no-proxy-server']})
 try{
 for(const [st,width] of [['001',1440],['003',390],['146',1440],['124',390],['225',1440],['339',390]]){
 const p=await b.newPage({viewport:{width,height:900}})
 const errors=[]
 p.on('console',m=>{if(/sandbox|Content Security Policy|script-src/.test(m.text()))errors.push(m.text().slice(0,95))})
 p.on('pageerror',e=>errors.push(e.message.slice(0,90)))
 p.on('response',r=>{if(r.status()>=400&&r.url().startsWith(host))errors.push([r.status(),new URL(r.url()).pathname])})
 try{
 await p.goto(host+'/',{waitUntil:'domcontentloaded'})
 await p.fill('#find',st+'-')
 await p.click('[data-key^="'+st+'-"] a.primary',{timeout:6000})
 await p.waitForSelector('#fold',{timeout:8000})
 const iframe=p
 await iframe.locator('main').first().waitFor({timeout:18000})
 await p.click('#fold');assert.equal(await p.getAttribute('#fold','aria-expanded'),'false')
 await p.click('#fold')
 await p.waitForTimeout(600)
 await p.screenshot({path:mode+'-'+st+'.png'})
 const f=p
 const check=await f.evaluate(()=>[document.styleSheets.length,document.documentElement.scrollWidth-innerWidth])
 const a=await f.evaluate(st=>{
 const el=[...document.querySelectorAll('nav a[href],main a[href]')].find(el=>el.pathname.startsWith('/'+st+'/')&&el.pathname.length>5&&el.getBoundingClientRect().width>0&&!el.hasAttribute('data-demo-disabled'))
 if(el){el.setAttribute('data-qa','yes');return el.pathname}
 },st)
 if(a){
 await Promise.all([f.waitForNavigation({waitUntil:'domcontentloaded',timeout:18000}),f.click('[data-qa=yes]',{timeout:5000})])
 await p.waitForTimeout(400)
 }
 console.log(JSON.stringify({st,a,check,url:p.url(),errors:errors.slice(0,5)}))
 if(!a||check[0]<1||errors.length)process.exitCode=1
 }catch(e){console.log(st,e.message.slice(0,150),errors.slice(0,3));process.exitCode=1}
 await p.close()
 }
 }finally{await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1})
