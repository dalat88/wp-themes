const assert=require('node:assert/strict'),{start}=require('./run.cjs')
;(async()=>{
 const ctx=await start(0,24)
 const get=async p=>{const r=await ctx.mf.dispatchFetch('http://localhost'+p)
 const b=await r.text();return {code:r.status,mode:r.headers.get('X-Render-Mode'),hit:r.headers.get('X-Render-Cache'),time:r.headers.get('X-Data-As-Of'),b}}
 try{
 const key='/146/tran-dau/aston-villa-vs-leeds-39-1557527/'
 const burst=await Promise.all(Array.from({length:5},()=>get(key)))
 assert(burst.every(t=>t.code===200&&t.mode==='WP_LOCAL'&&t.b.includes('Aston Villa')))
 assert.equal(ctx.metrics.pages,1)
 assert.equal((await get(key)).hit,'HIT')
 console.log('page burst/TTL',ctx.metrics)
 const d=new Date(Date.now()+25200000).toISOString().slice(0,10).replaceAll('-','')
 const a=await Promise.all(['/146/_scores/7m/','/004/_scores/m/','/147/_scores/m/'].map(p=>get(p+d+'/')))
 console.log('shared',ctx.metrics,a.map(x=>[x.code,x.time,x.b.length]))
 assert.equal(ctx.metrics.feeds,2)
 if(a[0].code===200){
 const one=JSON.parse(a[0].b),two=JSON.parse(a[1].b)
 assert.deepEqual(Object.keys(one.scores),Object.keys(two.m))
 console.log('same events',Object.keys(two.m).length,one.live)
 }else assert(a.every(v=>v.code===503&&JSON.parse(v.b).stale))
 for(const path of ['/000/','/340/','/146/wp-admin/','/146/?url=https://example.invalid','/146/?ngay=2026-02-31','/146/_scores/m/20260230/','/146/wp-json/','/146/dang-nhap/']){
 const t=await get(path);console.log(path,t.code);assert([400,403,404].includes(t.code))
 }
 ctx.outage(true,true)
 const snapshot=await get('/146/');assert.equal(snapshot.mode,'STATIC_FALLBACK')
 assert((await ctx.bucket.head('baseline/146/index.html')).size>0)
 assert.equal((await get('/146/?ngay=2026-12-27')).code,503)
 console.log('R2 fallback',snapshot.code,snapshot.mode,snapshot.b.length)
 ctx.outage(false,false)
 assert.equal((await get('/146/')).mode,'WP_LOCAL')
 let r
 for(let i=0;i<12;i++){r=await get('/146/');if(r.code===429)break}
 assert.equal(r.code,429);console.log('recovery/rate',r.code)
 }finally{await ctx.stop()}
})().catch(e=>{console.error(e);process.exitCode=1})
