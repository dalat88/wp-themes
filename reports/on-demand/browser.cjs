const {chromium}=require(process.env.HOME+'/Public/theme/app/public/brand/generator/node_modules/playwright-core')
const {start}=require('./run.cjs'),fs=require('fs')
;(async()=>{
 const all=fs.readFileSync('matrix.ndjson','utf8').trim().split('\n').map(JSON.parse)
 const pilots=['146','147','336','124','225']
 const cases=new Map()
 for(const x of all.sort((a,b)=>Number(pilots.includes(b.st))-Number(pilots.includes(a.st))||b.candidates-a.candidates)){
 if(!cases.has(x.profile)&&x.child?.code===200)cases.set(x.profile,x)
 }
 const browser=await chromium.launch({args:['--no-proxy-server']}),ctx=await start(0,1500),base=(await ctx.mf.ready).origin
 const queue=[...cases.values()]
 async function loop(){
 const p=await browser.newPage()
 let errors=[]
 p.on('pageerror',e=>errors.push(e.message.slice(0,100)))
 p.on('response',r=>{if(r.status()>=400)errors.push([r.status(),new URL(r.url()).pathname])})
 await p.route('**/*',r=>new URL(r.request().url()).origin===base?r.continue():r.abort())
 while(queue.length){
 const t=queue.shift();errors=[]
 const v={st:t.st,profile:t.profile,overflow:[],errors}
 try{
 await p.setViewportSize({width:1440,height:900})
 const r=await p.goto(base+t.home.path,{waitUntil:'domcontentloaded',timeout:32000})
 v.home=r.status();await p.waitForTimeout(180)
 const inspect=async()=>{for(const width of [1440,390]){
 await p.setViewportSize({width,height:900});await p.waitForTimeout(80)
 v.overflow.push(await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth))
 }}
 await inspect()
 if(pilots.includes(t.st))await p.screenshot({path:t.st+'-mobile.png'})
 const link=await p.evaluate(path=>{
 const visible=[...document.querySelectorAll('main a[href]')].filter(a=>a.pathname.startsWith(path)&&a.getClientRects().length&&a.offsetWidth>0&&a.pathname!==path)
 const a=visible.find(a=>/\/[^/]+\/[^/]+\/[^/]+\//.test(a.pathname)||a.search)||visible[0]
 if(a){a.setAttribute('data-qa-click','');return a.pathname+a.search}
 },t.home.path)
 v.link=link
 if(link){
 const [dest]=await Promise.all([p.waitForNavigation({timeout:24000,waitUntil:'domcontentloaded'}),p.click('[data-qa-click]',{timeout:4200})])
 v.child=dest?.status();v.mode=dest?.headers()['x-render-mode'];v.final=new URL(p.url()).pathname
 await inspect()
 }
 }catch(e){v.failure=e.message.slice(0,160)}
 console.log(JSON.stringify(v))
 }
 await p.close()
 }
 try{await Promise.all([loop(),loop()])}finally{await browser.close();await ctx.stop()}
})().catch(e=>{console.error(e);process.exitCode=1})
