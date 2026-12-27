const pending=new Map(), recent=new Map(), rates=new Map()
const headers={'Cache-Control':'private,no-store','X-Robots-Tag':'noindex,nofollow,noarchive','X-Content-Type-Options':'nosniff','Referrer-Policy':'no-referrer'}
const reply=(text,status=200,type='text/plain; charset=utf-8',extra={})=>new Response(text,{status,headers:{...headers,'Content-Type':type,...extra}})
const day=()=>new Date(Date.now()+25200000).toISOString().slice(0,10).replaceAll('-','')
const dateOK=d=>{if(!/^\d{8}$/.test(d))return false
 const date=new Date(d.slice(0,4)+'-'+d.slice(4,6)+'-'+d.slice(6))
 return Number.isFinite(+date)&&date.toISOString().slice(0,10).replaceAll('-','')===d}
function once(key,fn){
 if(!pending.has(key))pending.set(key,Promise.resolve().then(fn).finally(()=>pending.delete(key)))
 return pending.get(key)
}
async function readFeed(env,key){
 if(!/^football\/(live|fixtures\/\d{8})\.json$/.test(key))throw Error('contract')
 const cached=recent.get(key)
 if(cached&&cached.expires>Date.now())return cached
 return once('feed:'+key,async()=>{
 const res=await env.FEED.fetch('https://adapter/'+key,{redirect:'manual',signal:AbortSignal.timeout(8000)})
 if(!res.ok)throw Error('source')
 const j=await res.json(),live=key==='football/live.json'
 if(j.meta?.sport!=='football'||j.meta.type!==(live?'live':'fixtures')||!Array.isArray(j.matches)||!['id','gh','ga','h','a','sts','lg','tm'].every(x=>j.schema.matches.includes(x))||j.meta.date.replaceAll('-','')!==(live?day():key.slice(-13,-5)))throw Error('schema')
 const stamp=Number(j.meta.updated_ts)*1000
 if(!Number.isFinite(stamp)||stamp>Date.now()+90000)throw Error('time')
 const games={}
 for(const row of j.matches){
  const r=Object.fromEntries(j.schema.matches.map((name,i)=>[name,row[i]]))
  if(!(r.id>0&&r.lg>0&&j.teams[r.h]?.[0]===r.h&&j.teams[r.a]?.[0]===r.a))throw Error('entity')
  const active=['1H','2H','HT','ET','BT','P','LIVE'].includes(r.sts),done=['FT','AET','PEN'].includes(r.sts)
  games[r.id]={h:Number.isInteger(r.gh)?r.gh:null,a:Number.isInteger(r.ga)?r.ga:null,ht:Number.isInteger(r.hth)&&Number.isInteger(r.hta)?r.hth+'-'+r.hta:'',s:active?'live':done?'ft':r.sts.toLowerCase(),l:active&&Number.isInteger(r.el)?r.el+"'":r.sts==='NS'?r.tm:r.sts}
 }
 const data={stamp,games,expires:Date.now()+(live?15000:45000)}
 if(recent.size>=32)recent.delete(recent.keys().next().value)
 recent.set(key,data);return data
 })
}
async function scores(env,d,style){
 if(!dateOK(d)||!['7m','m'].includes(style))return reply('Invalid date',400)
 try{
  const today=d===day()
  const [f,l]=await Promise.all([readFeed(env,'football/fixtures/'+d+'.json'),today?readFeed(env,'football/live.json'):null])
  const age=Date.now()-(l||f).stamp
  const all={...f.games,...l?.games}
  if((today||Object.values(all).some(x=>x.s==='live'))&&age>180000)return reply('{"stale":true}',503,'application/json')
  for(const [id,x] of Object.entries(all)){
   if(x.s==='live'&&(!today||!l?.games[id]))delete all[id]
  }
  const packed=Object.fromEntries(Object.entries(all).map(([id,x])=>[id,[x.h,x.a,x.s==='ns'?'upcoming':x.s==='ft'?'done':x.s,x.l,x.ht]]))
  const body=style==='7m'?{scores:packed,live:Object.keys(l?.games||{}).length,stale:false,updated:(l||f).stamp/1000}:{m:all}
  return reply(JSON.stringify(body),200,'application/json',{'X-Data-As-Of':new Date((l||f).stamp).toISOString()})
 }catch{return reply('{"stale":true}',503,'application/json')}
}

export {scores}
