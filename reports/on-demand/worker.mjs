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
function checkRate(key,max){
 const now=Date.now(),prev=rates.get(key)
 if(rates.size>1024)for(const [k,v]of rates)if(v.end<=now)rates.delete(k)
 if(!prev||prev.end<=now){rates.set(key,{end:now+60000,n:1});return true}
 return ++prev.n<=max
}
const html=(body,mode,tag,st)=>{
 const label=mode==='STATIC_FALLBACK'?'Bản lưu Static V1.0 · Nguồn đang gián đoạn':mode==='ARCHIVE'?'Bản lưu · Không có xác minh mới':'WordPress Local · Chưa xác minh thời gian thực'
 const note='<div id="on-demand-state" role="status" style="font:12px/1.5 system-ui;padding:4px 12px;background:#172239;color:#fff">'+label+'</div>'
 const page=body.replace(/<body\b[^>]*>/i,m=>m+note)
 return reply(page,200,'text/html; charset=utf-8',{'X-Render-Mode':mode,'X-Render-Cache':tag,'X-Theme-STT':st})
}
async function fallback(env,path,st){
 if(path.includes('?'))return reply('Nguồn tạm gián đoạn',503)
 const key='baseline/'+path.slice(1)+'index.html'
 let obj=await env.BASELINE.get(key)
 if(!obj&&env.MODE==='local'){
  const res=await env.SNAPSHOT.fetch('https://snapshot/'+key.slice(9))
  if(res.ok){await env.BASELINE.put(key,await res.arrayBuffer());obj=await env.BASELINE.get(key)}
 }
 if(!obj)return reply('Nguồn tạm gián đoạn',503)
 return html(await obj.text(),'STATIC_FALLBACK','R2',st)
}
export default {async fetch(req,env){
 const u=new URL(req.url),p=u.pathname
 if(req.method!=='GET'||env.MODE!=='local' || !['127.0.0.1','localhost'].includes(u.hostname))return reply('Chưa được phép phát hành',403)
 if(p==='/'||p==='/_viewer.js'||/^\/assets\/[a-f0-9]{64}\.[a-z0-9]+$/.test(p))return env.STATIC.fetch('https://static'+p)
 if(/^\/\d{3}(?:\/[a-z0-9_-]+)*$/.test(p)&&Number(p.slice(1,4))>=1&&Number(p.slice(1,4))<=339)return Response.redirect(u.origin+p+'/'+u.search,308)
 const st=p.slice(1,4)
 if(!/^\/\d{3}\/(?:[a-z0-9_-]+\/)*$/.test(p)||Number(st)<1||Number(st)>339||p.length+u.search.length>420)return reply('Không có route',404)
 if(!checkRate(req.headers.get('CF-Connecting-IP')||'local',+env.MAX_RATE||120))return reply('Thử lại sau',429,'text/plain',{'Retry-After':'60'})
 const sm=p.match(/^\/\d{3}\/_scores\/(m|7m)\/(\d{8})\/$/)
 if(sm&&!u.search)return scores(env,sm[2],sm[1])
 if(p.includes('/_scores/'))return reply('Tham số không hợp lệ',400)
 u.searchParams.sort()
 const path=p+u.search
 try{
  const result=await once('page:'+path,async()=>{
   const r=await env.PAGES.fetch('https://render'+path,{redirect:'manual',signal:AbortSignal.timeout(24000)})
   if(!r.ok)return {status:r.status}
   return {body:await r.text(),cache:r.headers.get('X-Cache')}
  })
  if(result.body)return html(result.body,'WP_LOCAL',result.cache,st)
  if([400,403,404,409,429].includes(result.status))return reply('Không có trang hợp lệ hoặc chưa được cấp quyền',result.status)
 }catch{}
 return fallback(env,path,st)
}}
