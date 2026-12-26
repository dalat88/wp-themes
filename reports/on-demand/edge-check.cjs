const {Miniflare,Response,convertV4MiniflareOptions}=require(process.env.MINIFLARE||'/opt/homebrew/lib/node_modules/wrangler/node_modules/miniflare')
const fs=require('fs'),path=require('path'),assert=require('node:assert/strict')
const S=process.env.HOME+'/Public/theme/static-demo-v1/current'
const sums=JSON.parse(fs.readFileSync(S+'/checksum.json'))
async function feed(req){
 const p=new URL(req.url).pathname
 if(!/^\/(lottery\/region\/mb|esports\/\d{8}|football\/(live|fixtures\/\d{8}|leagues\/\d{1,6}\/202[67]|standings\/\d{1,6}|match\/\d{1,6}\/\d{5,10}))\.json$/.test(p))return new Response(null,{status:403})
 const r=await fetch('http://127.0.0.1:24721'+p,{redirect:'error',signal:AbortSignal.timeout(6000)})
 console.log('feed',p,r.status)
 return new Response(await r.arrayBuffer(),{status:r.status,headers:{'X-Source':'LOCAL_CACHE'}})
}
;(async()=>{
 const mf=new Miniflare(convertV4MiniflareOptions({host:'127.0.0.1',port:0,workers:[{name:'edge',modulesRoot:path.dirname(__dirname),modules:[{type:'ESModule',path:__dirname+'/edge.mjs'},{type:'ESModule',path:path.resolve(__dirname,'../hybrid-pilot/live.mjs')}],compatibilityDate:'2026-03-01',bindings:{MODE:'local'},r2Buckets:['BASELINE'],serviceBindings:{FEED:feed}}]}))
 try{
 await mf.ready
 const bucket=await mf.getR2Bucket('BASELINE')
 for(const name of ['146','147','336','124/xo-so-mien-bac','225/esports','146/bang-xep-hang','146/lich-thi-dau-bong-da','146/ket-qua-bong-da','146/truc-tiep-bong-da']){
  const key=name+'/index.html',b=fs.readFileSync(S+'/public/'+key)
  assert.equal(require('crypto').createHash('sha256').update(b).digest('hex'),sums[key])
  await bucket.put('baseline/'+key,b,{httpMetadata:{contentType:'text/html; charset=utf-8'}})
 }
 for(const p of ['/146/tran-dau/aston-villa-vs-leeds-39-1557527/','/147/cau-lac-bo/39-42-arsenal/','/336/tran-dau/39-1557529-crystal-palace-vs-arsenal/','/124/xo-so-mien-bac/ngay-23-12-2026/','/225/esports/','/146/giai-dau/ngoai-hang-anh-39/','/146/bang-xep-hang/ngoai-hang-anh-39/','/146/lich-thi-dau-bong-da/?ngay=2026-12-27','/146/ket-qua-bong-da/','/146/truc-tiep-bong-da/']){
  const r=await mf.dispatchFetch('http://localhost'+p),s=await r.text(),state=r.headers.get('X-Data-State')
  console.log(p,r.status,state,s.length,s.includes('data-freshness'))
  if(r.status!==200||!s.includes('data-freshness')||!['LOCAL_CACHE','API'].includes(state))process.exitCode=1
 }
 }finally{await mf.dispose()}
})().catch(e=>{console.error(e);process.exitCode=1})
