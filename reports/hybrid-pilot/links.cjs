const {chromium}=require(process.env.PLAYWRIGHT||process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core'),assert=require('node:assert/strict')
;(async()=>{
 const browser=await chromium.launch({args:['--no-proxy-server']}),base='http://127.0.0.1:24895'
 try{
 const p=await browser.newPage({viewport:{width:390,height:844}})
 await p.route('**/*',r=>r.request().url().startsWith(base+'/')?r.continue():r.abort())
 const cases=[
 ['146/truc-tiep-bong-da/','a[data-mid][href]','[data-fixture]'],
 ['146/lich-thi-dau-bong-da/','.m7-days-item:nth-child(2)','[data-matchlist]'],
 ['146/','a[href="/146/bang-xep-hang/ngoai-hang-anh-39/"]:visible','tr[data-team]'],
 ['147/bang-xep-hang/','a.s261-byname[href]','.s261-table'],
 ['336/','a.s273-depart[href]','[data-fixture]'],
 ['124/xo-so-mien-bac/','.smb-switches a[href*="ngay-"]','.smb-class-db'],
 ['225/','.goar-arena aside a[href="/225/esports/"]','[data-es-id]']]
 let bad=0
 for(const [from,sel,dest]of cases){
 try{
 await p.goto(base+'/'+from,{waitUntil:'domcontentloaded'})
 const a=p.locator(sel).first(),to=await a.getAttribute('href',{timeout:4000})
 assert(to.startsWith('/'+from.split('/')[0]+'/'))
 const [r]=await Promise.all([p.waitForNavigation({waitUntil:'domcontentloaded',timeout:11000}),a.click({timeout:4500})])
 assert.equal(r.status(),200);assert(['API','LOCAL_CACHE'].includes(r.headers()['x-data-state']));assert(await p.locator(dest).count())
 console.log('PASS',from,to,r.status(),r.headers()['x-data-state'])
 }catch(e){console.log('FAIL',from,e.message.slice(0,190));bad++}
 }
 assert.equal(bad,0)
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1})
