const {make,calls,observed,setOutage}=require('./run.cjs'),assert=require('node:assert/strict')
const sleep=t=>new Promise(r=>setTimeout(r,t))
;(async()=>{
 const m=make(0,'450')
 try{
 await m.ready
 const hit=async route=>{
 const r=await m.dispatchFetch('http://localhost'+route)
 const b=await r.text()
 console.log(route,r.status,r.headers.get('x-data-state'),r.headers.get('x-source-checks'))
 return {status:r.status,state:r.headers.get('x-data-state'),b}
 }
 setOutage(true)
 assert.equal((await hit('/146/truc-tiep-bong-da/')).state,'FALLBACK')
 setOutage(false);await sleep(550)
 const list=await Promise.all([hit('/147/'),hit('/336/'),hit('/147/bang-xep-hang/')])
 assert(list.every(t=>t.state==='API'))
 assert.equal(calls['football/standings/39.json'],1);assert.equal(calls['football/leagues/39/2026.json'],1)
 const route='/146/truc-tiep-bong-da/'
 const live=await hit(route);assert.equal(live.state,'API')
 const j=observed['football/live.json']
 for(const a of j.matches){
 const g=Object.fromEntries(j.schema.matches.map((k,n)=>[k,a[n]]))
 if(!['1H','HT','2H','ET','P','LIVE','BT','INT'].includes(g.sts))continue
 const html=live.b.split('data-mid="'+g.id+'"').pop().split('</a>')[0]
 assert(html.includes('data-gh>'+g.gh+'<')&&html.includes('data-ga>'+g.ga+'<'))
 console.log('score',g.id,g.gh,g.ga,g.sts,g.el)
 }
 const count=calls['football/live.json']
 await hit(route);assert.equal(count,calls['football/live.json'])
 setOutage(true);await sleep(600);assert.equal((await hit(route)).state,'STALE')
 await hit(route);assert.equal(count+1,calls['football/live.json'])
 setOutage(false);await sleep(600);assert.equal((await hit(route)).state,'API')
 assert.equal((await hit('/001/')).status,404)
 assert.equal((await hit('/146/?ngay=2026-02-31')).status,400)
 assert.equal((await hit('/147/cau-lac-bo/39-999999-missing/')).status,404)
 assert.equal((await hit('/336/tran-dau/39-1557527-aston-villa-vs-leeds/')).status,404)
 assert.equal((await hit('/225/esports/')).state,'LOCAL_CACHE')
 console.log('PASS direct, dedup, ttl, outage, recovery, invalid, scope')
 }finally{await m.dispose()}
})().catch(e=>{console.error(e);process.exitCode=1})
