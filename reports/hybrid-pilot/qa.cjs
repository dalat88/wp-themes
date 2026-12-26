const {chromium}=require(process.env.PLAYWRIGHT||process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const fs=require('fs')
const sites={'146':'154-7m','147':'155-ngoaihanganh','336':'347-arsenalvn','124':'131-xsmb','225':'235-1gom-arena'}
const cases={'146':['','truc-tiep-bong-da/','lich-thi-dau-bong-da/?ngay=2026-12-27','ket-qua-bong-da/','tran-dau/aston-villa-vs-leeds-39-1557527/','giai-dau/ngoai-hang-anh-39/','bang-xep-hang/ngoai-hang-anh-39/'],'147':['','bang-xep-hang/','cau-lac-bo/39-42-arsenal/','lich-thi-dau/'],'336':['','tran-dau/39-1557529-crystal-palace-vs-arsenal/','bang-xep-hang/'],'124':['','xo-so-mien-bac/','xo-so-mien-bac/ngay-23-12-2026/'],'225':['','esports/']}
const base='http://127.0.0.1:24895'
async function run(){
 const browser=await chromium.launch({args:['--no-proxy-server']}),results=[]
 try{for(const [st,paths]of Object.entries(cases)){
 const p=await browser.newPage({viewport:{width:1440,height:900}})
 let errors=[],blocked=0
 p.on('pageerror',e=>errors.push(e.message.slice(0,120)))
 p.on('response',r=>{if(r.status()>=400)errors.push([r.status(),new URL(r.url()).pathname])})
 await p.route('**/*',r=>{const u=new URL(r.request().url());if(![base,'http://theme.local'].includes(u.origin)||r.request().method()!=='GET'||u.pathname.includes('/wp-json/')){blocked++;return r.abort()}return r.continue()})
 for(const [n,path]of paths.entries()){
 const test={st,path}
 for(const key of ['wp','pilot']){
 const link=key==='wp'?'http://theme.local/'+sites[st]+'/'+path:base+'/'+st+'/'+path
 errors=[];blocked=0
 try{
 await p.setViewportSize({width:1440,height:900})
 const start=Date.now(),r=await p.goto(link,{timeout:35000,waitUntil:'domcontentloaded'})
 const elapsed=Date.now()-start
 await p.waitForTimeout(180)
 const stats=await p.evaluate(()=>{
 const list=(sel,attr)=>[...document.querySelectorAll(sel)].map(e=>e.getAttribute(attr))
 const main=document.querySelector('main')
 return {main:main?.className,head:main?.innerText.replace(/\s+/g,' ').slice(0,120),entities:list('main [data-mid]','data-mid').concat(list('main [data-event]','data-event'),list('main [data-es-id]','data-es-id')),numbers:list('main .smb-slate-mb [data-n]','data-n').slice(0,27),rank:[...document.querySelectorAll('table[class*="-rank"] tbody tr')].map(e=>e.querySelector('th')?.innerText.trim()+' '+e.querySelector('[class*="-rank-points"]')?.innerText),active:main?.querySelectorAll('a[href]').length,disabled:main?.querySelectorAll('[data-demo-disabled]').length,css:document.styleSheets.length,wide:document.documentElement.scrollWidth-innerWidth,leaks:location.hostname==='127.0.0.1'&&/theme\.local|api\.383\.im|\/Users\//.test(document.documentElement.innerHTML)}
 })
 if(!n)await p.screenshot({path:st+'-'+key+'-1440.png'})
 await p.setViewportSize({width:390,height:850});await p.waitForTimeout(100)
 stats.mobile=await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth)
 if(!n)await p.screenshot({path:st+'-'+key+'-390.png'})
 test[key]={...stats,status:r.status(),elapsed,errors,blocked,state:r.headers()['x-data-state'],source:r.headers()['x-source-checks'],final:new URL(p.url()).pathname}
 }catch(e){test[key]={failure:e.message.slice(0,150)}}
 }
 const a=test.wp,b=test.pilot
 test.same=a.main===b.main&&!!a.main
 for(const k of ['entities','numbers','rank'])if(a[k]?.length)test[k]=[a[k].length,b[k]?.length,a[k].filter((x,i)=>k==='numbers'?b[k]?.[i]===x:b[k]?.includes(x)).length]
 console.log(st,path,a.status,b.status,b.state,test.same,b.wide,b.mobile,b.errors?.length,test.entities||test.numbers||test.rank)
 results.push(test);fs.writeFileSync('browser.json',JSON.stringify(results,null,1))
 }
 await p.close()
 }}finally{await browser.close()}
}
run().catch(e=>{console.error(e);process.exitCode=1})
