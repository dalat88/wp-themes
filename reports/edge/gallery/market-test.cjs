const {chromium}=require(process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const assert=require('node:assert/strict')
const mode=process.argv[2],host=mode==='review'?'http://127.0.0.1:24906':'https://demo.1gom.dev'
;(async()=>{
 const b=await chromium.launch({args:['--no-proxy-server']})
 try{
 const p=await b.newPage({viewport:{width:390,height:900}})
 const errors=[]
 p.on('pageerror',e=>errors.push(e.message.slice(0,100)))
 p.on('console',e=>{if(/sandbox|Content Security Policy|script-src/.test(e.text()))errors.push(e.text().slice(0,150))})
 for(const route of ['/146/ty-le-keo-bong-da/?ngay=2026-12-27','/146/bang-xep-hang/ngoai-hang-anh-39/','/003/bang-xep-hang/39-ngoai-hang-anh/','/001/bang-xep-hang/ngoai-hang-anh/','/146/bang-xep-hang/','/001/bang-xep-hang/']){
 const r=await p.goto(host+route,{waitUntil:'domcontentloaded'})
 await p.waitForSelector('main tr',{timeout:8000})
 await p.waitForSelector('demo-toolbar #fold')
 const result=await p.evaluate(async()=>{
 const read=async selector=>{
 const imgs=[...document.querySelectorAll(selector)].slice(0,20)
 await Promise.all(imgs.map(i=>{i.loading='eager';return i.decode().catch(()=>{})}))
 return [imgs.length,imgs.filter(i=>i.naturalWidth>0).length]
 }
 return {title:document.title,teams:await read('main img[src*="/teams/"]'),leagues:await read('main img[src*="/leagues/"]'),rows:document.querySelectorAll('main tr').length,overflow:document.documentElement.scrollWidth-innerWidth,iframe:document.querySelectorAll('iframe').length}
 })
 console.log(JSON.stringify({route,mode:r.headers()['x-demo-mode'],...result,errors}))
 assert.equal(result.iframe,0)
 assert.equal(result.overflow,0)
 assert(result.teams[1]&&result.leagues[1])
 assert.equal(errors.length,0)
 if(route.includes('ty-le-keo')){
 assert.match(await p.innerText('.m7-topline-h'),/2026-12-27/)
 await p.screenshot({path:mode+'-market.png'})
 assert.equal(await p.inputValue('.od-days input'),'2026-12-27')
 await p.click('.od-days a:first-child')
 await p.waitForSelector('.od-days input')
 assert.equal(await p.inputValue('.od-days input'),'2026-12-26')
 console.log('DATE_OK',p.url())
 }else if(route.includes('ngoai-hang-anh-39'))await p.screenshot({path:mode+'-rank.png'})
 }
 }finally{await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1})
