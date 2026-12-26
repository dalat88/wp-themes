const fs=require('node:fs'),path=require('node:path'),{promisify}=require('node:util'),exec=promisify(require('node:child_process').execFile)
const {Miniflare,Response,convertV4MiniflareOptions}=require(process.env.MINIFLARE||'/opt/homebrew/lib/node_modules/wrangler/node_modules/miniflare')
const root=process.env.HOME+'/Public/theme',stat=root+'/static-demo-v1/current',shared=root+'/live-center/shared'
const sha=b=>require('crypto').createHash('sha256').update(b).digest('hex')
const sums=JSON.parse(fs.readFileSync(stat+'/checksum.json')),meta=JSON.parse(fs.readFileSync(stat+'/manifest.json')).themes
const map={'154':'146','155':'147','347':'336','131':'124','235':'225'},allowed=new Set()
for(const [id,st]of Object.entries(map)){
 if(meta[id].stt!==st)throw Error('mapping')
 for(const k of meta[id].assets)allowed.add(k)
 for(const v of meta[id].pages)allowed.add(v.path)
}
const types={html:'text/html; charset=utf-8',css:'text/css',js:'application/javascript',png:'image/png',jpg:'image/jpeg',webp:'image/webp',svg:'image/svg+xml',woff2:'font/woff2',ico:'image/x-icon'}
const calls={},observed={}
let outage=false
async function feed(req){
 const k=new URL(req.url).pathname.slice(1)
 calls[k]=(calls[k]||0)+1
 if(outage)return new Response(null,{status:503})
 const local=/^(lottery\/region\/mb|esports\/\d{8})\.json$/.test(k)
 if(!local&&!/^football\/(live|fixtures\/\d{8}|leagues\/\d{1,6}\/202[67]|standings\/\d{1,6}|match\/\d{1,6}\/\d{5,10})\.json$/.test(k))return new Response(null,{status:403})
 try{
  let body,mode
  if(local){
   const cached=root+'/live-center/cache/'+sha('api.383.im/'+k)
   const info=JSON.parse(await fs.promises.readFile(cached+'.json'))
   if(info.path!=='/'+k||info.code!==200)throw Error('invalid cache')
   body=await fs.promises.readFile(cached)
   mode='LOCAL_CACHE'
  }else{
   const r=await exec('/usr/bin/curl',['-q','--silent','--show-error','--max-time','6','--max-filesize','10000000','-w','\n%{http_code}','https://api.383.im/'+k],{maxBuffer:11000000})
   const code=+r.stdout.slice(-3)
   if(code!==200)return new Response(null,{status:code===404?404:503})
   body=r.stdout.slice(0,-4);mode='API'
  }
  const data=JSON.parse(body)
  observed[k]=data
  console.log('source',k,mode,data.meta?.updated_at||data.updated_at,sha(body).slice(0,12))
  return new Response(body,{headers:{'Content-Type':'application/json','X-Source':mode}})
 }catch(e){console.log('source error',k,e.code);return new Response(null,{status:503})}
}
function make(port,ttl=''){
 return new Miniflare(convertV4MiniflareOptions({host:'127.0.0.1',port,workers:[{name:'pilot',modulesRoot:__dirname,modules:true,scriptPath:path.join(__dirname,'live.mjs'),compatibilityDate:'2026-03-01',bindings:{ACCESS:'LOCAL_PILOT',TEST_TTL:ttl},serviceBindings:{
 FEED:feed,STATIC:async req=>{
 const p=new URL(req.url).pathname
 if(!allowed.has(p))return new Response(null,{status:404})
 const key=p.slice(1)+(p.endsWith('/')?'index.html':'')
 const bytes=await fs.promises.readFile(stat+'/public/'+key)
 if(sums[key]!==sha(bytes))return new Response(null,{status:409})
 return new Response(bytes,{headers:{'Content-Type':types[key.split('.').pop()]||'application/octet-stream'}})
 }}}]}))
}
if(require.main===module){const mf=make(24895);mf.ready.then(console.log);process.on('SIGTERM',async()=>{await mf.dispose();process.exit(0)})}
module.exports={make,calls,observed,setOutage:x=>outage=x}
