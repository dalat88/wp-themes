const {Miniflare,Response,convertV4MiniflareOptions}=require(process.env.MINIFLARE||'/opt/homebrew/lib/node_modules/wrangler/node_modules/miniflare')
const fs=require('fs'),path=require('path'),os=require('os'),{spawn}=require('child_process'),{createInterface}=require('readline')
const home=path.join(os.homedir(),'Public/theme'),S=home+'/static-demo-v1/current'
const themes=Object.values(JSON.parse(fs.readFileSync(S+'/manifest.json')).themes).sort((a,b)=>a.stt.localeCompare(b.stt))
const sums=JSON.parse(fs.readFileSync(S+'/checksum.json'))
const hash=b=>require('crypto').createHash('sha256').update(b).digest('hex')
const tmp=fs.mkdtempSync(path.join(os.tmpdir(),'on-demand-'))
const types={css:'text/css',js:'application/javascript',svg:'image/svg+xml',jpg:'image/jpeg',jpeg:'image/jpeg',woff:'font/woff',woff2:'font/woff2',webp:'image/webp',png:'image/png',ico:'image/x-icon',gif:'image/gif',ttf:'font/ttf'}
const pool=[],queue=[],buffer=new Map(),metrics={pages:0,cached:0,feeds:0}
let stopped=false,fault=false,feedFailure=false
function renderer(){
 const child=spawn('python3',['-Bu',path.join(__dirname,'bridge.py'),tmp],{stdio:['pipe','pipe','inherit']})
 const slot={child,busy:null};pool.push(slot)
 createInterface({input:child.stdout}).on('line',line=>{
  const task=slot.busy
  if(!task)return
  clearTimeout(task.timer)
  try{const [status,data]=JSON.parse(line);task.resolve([status,Buffer.from(data,'base64')])}catch{task.resolve([502])}
  slot.busy=null;drain()
 })
 child.on('exit',()=>{
  pool.splice(pool.indexOf(slot),1)
  if(slot.busy){clearTimeout(slot.busy.timer);slot.busy.resolve([503])}
  if(!stopped)setTimeout(()=>{renderer();drain()},500)
 })
}
function drain(){
 for(const slot of pool){
  if(slot.busy||!queue.length)continue
  const task=slot.busy=queue.shift()
  task.timer=setTimeout(()=>slot.child.kill(),21000)
  slot.child.stdin.write(JSON.stringify(task.key)+'\n')
 }
}
async function render(req){
 const u=new URL(req.url),key=u.pathname+u.search
 if(fault)return new Response(null,{status:503})
 const old=buffer.get(key)
 if(old&&old.expires>Date.now()){metrics.cached++;return new Response(old.data,{headers:{'X-Cache':'HIT'}})}
 if(queue.length>=16)return new Response(null,{status:429})
 metrics.pages++
 const [status,data]=await new Promise(resolve=>{queue.push({key,resolve});drain()})
 if(status!==200)return new Response(null,{status})
 if(buffer.size>=36)buffer.delete(buffer.keys().next().value)
 buffer.set(key,{data,expires:Date.now()+12000})
 return new Response(data,{headers:{'X-Cache':'MISS'}})
}
function baseline(req){
 const p=new URL(req.url).pathname.slice(1)
 if(!/^\d{3}\/(?:[a-z0-9_-]+\/)*index\.html$/.test(p)||!sums[p])return new Response(null,{status:404})
 const body=fs.readFileSync(S+'/public/'+p)
 return new Response(body,{status:hash(body)===sums[p]?200:409})
}
function asset(req){
 const p=new URL(req.url).pathname
 if(p==='/')return new Response('<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="viewport" content="width=device-width"><title>339 · On-demand</title><style>body{font:16px system-ui;margin:5%;background:#eef2f7;color:#19304c}main{display:grid;grid-template-columns:repeat(auto-fit,minmax(245px,1fr));gap:10px}a,input{font:inherit;color:inherit;text-decoration:none;padding:14px;background:white;border:0;border-radius:10px}input{margin-bottom:20px}a:hover{color:#03756a}</style><h1>339 giao diện · Local</h1><input type="search" placeholder="STT, ID hoặc tên"><main>'+themes.map(t=>'<a href="/'+t.stt+'/">'+t.stt+' · '+t.name.replaceAll('&','&amp;').replaceAll('<','&lt;')+' <small>('+t.id+')</small></a>').join('')+'</main><script>document.querySelector("input").oninput=e=>document.querySelectorAll("a").forEach(a=>a.hidden=!a.textContent.toLowerCase().includes(e.target.value.toLowerCase()))</script>',{headers:{'Content-Type':'text/html; charset=utf-8'}})
 if(p==='/_viewer.js')return new Response(fs.readFileSync(__dirname+'/viewer.js'),{headers:{'Content-Type':types.js}})
 if(!/^\/assets\/[a-f0-9]{64}\.[a-z0-9]+$/.test(p))return new Response(null,{status:404})
 try{
 const b=fs.readFileSync(fs.existsSync(tmp+p)?tmp+p:S+'/public'+p)
 if(hash(b)!==path.parse(p).name)throw Error()
 return new Response(b,{headers:{'Content-Type':types[p.split('.').pop()]||'application/octet-stream','Cache-Control':'private,max-age=86400,immutable'}})
 }catch{return new Response(null,{status:404})}
}
async function feed(req){
 const p=new URL(req.url).pathname
 if(!/^\/football\/(live|fixtures\/\d{8})\.json$/.test(p))return new Response(null,{status:403})
 metrics.feeds++
 if(feedFailure)return new Response(null,{status:503})
 const r=await fetch('http://127.0.0.1:24721'+p,{redirect:'error',signal:AbortSignal.timeout(7500)})
 return new Response(await r.arrayBuffer(),{status:r.status})
}
async function start(port,rate=120){
 for(let i=0;i<4;i++)renderer()
 const mf=new Miniflare(convertV4MiniflareOptions({host:'127.0.0.1',port,workers:[{name:'ondemand',modulesRoot:__dirname,modules:true,scriptPath:__dirname+'/worker.mjs',compatibilityDate:'2026-03-01',bindings:{MODE:'local',MAX_RATE:String(rate)},r2Buckets:['BASELINE'],serviceBindings:{PAGES:render,FEED:feed,STATIC:asset,SNAPSHOT:baseline}}]}))
 await mf.ready
 const bucket=await mf.getR2Bucket('BASELINE')
 // Seed only when a fallback is requested. Do not duplicate the 339 static sites.
 return {mf,bucket,metrics,stop:async()=>{stopped=true;pool.forEach(s=>s.child.kill());await mf.dispose();fs.rmSync(tmp,{recursive:true,force:true})},outage:(a,b)=>{fault=a;feedFailure=b}}
}
if(require.main===module)start(24896).then(ctx=>{console.log('http://127.0.0.1:24896/');for(const s of ['SIGINT','SIGTERM'])process.once(s,async()=>{await ctx.stop();process.exit(0)})})
module.exports={start,themes}
