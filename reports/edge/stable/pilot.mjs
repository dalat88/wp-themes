import {badge} from './market.mjs'
// Local pilot only. No outbound URL can be supplied by a visitor.
const ids={'146':'154','147':'155','336':'347','124':'131','225':'235'}
const competitions={"39":["ngoai-hang-anh-39",2026,"LKBTS"],"140":["vdqg-tay-ban-nha-140",2026,"LKBTS"],"135":["vdqg-y-135",2026,"LKBTS"],"61":["vdqg-phap-61",2026,"LKBTS"],"340":["v-league-1-340",2026,"LKB"],"17":["cup-c1-chau-a-17",2026,"LKBTS"],"40":["hang-nhat-anh-40",2026,"LKBTS"],"144":["vdqg-bi-144",2026,"LKBTS"],"188":["vdqg-uc-188",2026,"LKBTS"],"296":["vdqg-thai-lan-296",2026,"LKBTS"],"726":["sultan-cup-726",2026,"LK"],"186":["vdqg-algeria-186",2026,"LKBTS"],"417":["vdqg-bahrain-417",2026,"LKB"],"398":["vdqg-bangladesh-398",2027,"LKB"],"386":["vdqg-bo-bien-nga-386",2026,"B"],"410":["vdqg-campuchia-410",2026,"LKBTS"],"424":["vdqg-chdc-congo-424",2026,"B"],"844":["vdqg-congo-844",2026,"B"],"363":["vdqg-ethiopia-363",2026,"LKB"],"570":["vdqg-ghana-570",2026,"LKB"],"274":["vdqg-indonesia-274",2026,"LKBTS"],"584":["vdqg-libya-584",2026,"B"],"762":["vdqg-mauritania-762",2026,"LKB"],"403":["vdqg-senegal-403",2026,"LKB"],"402":["vdqg-sudan-402",2027,"B"],"425":["vdqg-syria-425",2026,"LKB"],"202":["vdqg-tunisia-202",2026,"LKBTS"],"110":["ngoai-hang-xu-wales-110",2026,"LKB"],"94":["vdqg-bo-dao-nha-94",2026,"LKBTS"],"1252":["premier-league-u22-1252",2026,"LKB"],"95":["hang-nhi-bo-dao-nha-95",2026,"LKBTS"],"233":["vdqg-ai-cap-233",2026,"LKBTS"],"78":["vdqg-duc-78",2026,"LKBTS"]}
const pool=new Map(),pending=new Map(),backoff=new Map()
const clean=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const slug=s=>String(s).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replaceAll('đ','d').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')
const fail=(status,message)=>{throw Object.assign(Error(message),{status})}
const check=(ok,message='Dữ liệu không đúng hợp đồng')=>{if(!ok)fail(502,message)}
const localDay=()=>new Date(Date.now()+25200000).toISOString().slice(0,10)
const score=m=>[m.gh,m.ga].every(Number.isInteger)?m.gh+' – '+m.ga:m.tm
const finished=m=>['FT','AET','PEN','AWD','WO'].includes(m.sts)
const playing=m=>['1H','HT','2H','ET','BT','P','LIVE','INT'].includes(m.sts)
const row=(j,key,data)=>Object.fromEntries(j.schema[key].map((n,k)=>[n,data[k]]))
function decode(key,j){
 const [sport,type,x,y]=key.split('/'),m=j.meta
 if(sport==='lottery'){
  check(j.schema==='lottery'&&j.type==='region'&&j.id===x&&Array.isArray(j.items))
  return j
 }
 check(m?.sport===sport)
 if(sport==='esports'){
  check(m.date_key===type&&m.type==='daily_5stage'&&j.schema.matches.slice(0,16).join()==='id,sec,ts,dt,status,name,slug,vg,vt,lg,sr,tr,type,bo,op,rs'&&j.actors&&j.videogames)
  return j
 }
 if(type==='standings'){
  check(m.type==='standings'&&m.league===+x&&j.schema.standings.slice(0,10).join()==='rk,tid,pl,w,d,l,gf,ga,gd,pts'&&j.seasons)
  return j
 }
 if(type==='leagues')check(m.type==='league-season'&&m.league===+x&&m.season===+y)
 else if(type==='match')check(m.type==='match-detail'&&m.league===+x&&m.fixture===+y)
 else check(m.type===type&&m.date===(type==='live'?localDay():x.replace(/(....)(..)(..)/,'$1-$2-$3')))
 const name=type==='match'?'info':type==='leagues'?'fixtures':'matches'
 check(Array.isArray(j[name])&&['id','dt','lg','ss','h','a','gh','ga','sts'].every(k=>j.schema[name].includes(k)))
 j.games=(name==='info'?[j.info]:j[name]).map(r=>{
  const v=row(j,name,r)
  check(v.id>0&&v.lg>0&&j.teams[v.h]?.[0]===v.h&&j.teams[v.a]?.[0]===v.a)
  if(name==='info')check(v.id===+y&&v.lg===+x&&v.h===m.home&&v.a===m.away)
  if(name==='fixtures')check(v.lg===+x&&v.ss===+y)
  return {...v,home:j.teams[v.h][1],away:j.teams[v.a][1]}
 })
 return j
}
async function get(env,key,notes){
 const now=Date.now(),old=pool.get(key)
 const record=(v,s)=>{notes.push([key,s,v.data.meta?.updated_at||v.data.updated_at,v.mode]);return v.data}
 if(old?.until>now)return record(old,'HIT')
 if(!pending.has(key)&&!(backoff.get(key)>now)){
  const ttl=key.endsWith('/live')||key.includes('/match/')?15:key.includes('/fixtures/')?60:180
  pending.set(key,(async()=>{
   const res=await env.FEED.fetch('https://feed/'+key+'.json',{redirect:'manual',signal:AbortSignal.timeout(6500)})
   if(!res.ok)fail(res.status===404?404:503,'Nguồn chưa trả dữ liệu')
   const data=decode(key,await res.json()),mode=res.headers.get('X-Source')
   const v={data,mode,until:Date.now()+(env.TEST_TTL?+env.TEST_TTL:ttl*1000),expires:Date.now()+ttl*5000}
   if(pool.size>=24)pool.delete(pool.keys().next().value)
   pool.set(key,v);backoff.delete(key);return v
  })().finally(()=>pending.delete(key)))
 }
 try{
  if(!pending.has(key))fail(503,'Đang chờ nguồn khôi phục')
  return record(await pending.get(key),'MISS')
 }catch(err){
  if(backoff.size>64)backoff.clear()
  backoff.set(key,now+(env.TEST_TTL?+env.TEST_TTL:5000))
  if(old?.expires>now&&err.status!==404)return record(old,'STALE')
  throw err
 }
}
const url=(st,m)=>'/'+st+'/tran-dau/'+(st==='146'?slug(m.home+' vs '+m.away)+'-'+m.lg+'-'+m.id:m.lg+'-'+m.id+'-'+slug(m.home+' vs '+m.away))+'/'
const club=(st,id,name,league)=>'/'+st+'/cau-lac-bo/'+league+'-'+id+'-'+slug(name)+'/'
function board(st,j){
 const p=st==='147'?'s261':'s273',hide=p+(st==='147'?'-stretched':'-expanse')
 const rows=j.seasons['2026']?.flat()||[]
 check(rows.length===(j.meta.league===39?20:36)&&new Set(rows.map(r=>r[1])).size===rows.length)
 return rows.map(([rank,id,pl,w,d,l,gf,ga,gd,pts,form])=>{
 const name=j.teams[id][1]
 return '<tr data-team="'+id+'"><td class="'+p+'-rank-no">'+rank+'</td><th scope="row"><a class="'+p+'-'+(st==='147'?'byname':'speaker')+'" href="'+club(st,id,name,j.meta.league)+'"><img width="24" height="24" alt="" loading="lazy" src="https://img.383.im/teams/'+id+'.webp"><span>'+clean(name)+'</span></a></th>'+[pl,w,d,l,gf+':'+ga,gd>0?'+'+gd:gd,pts,form].map((x,k)=>'<td class="'+(k===6?p+'-rank-points':[0,5].includes(k)?'':hide)+'">'+clean(x)+'</td>').join('')+'</tr>'
 }).join('')
}
function schedule(j,games){
 const groups=new Map()
 for(const g of games){if(!groups.has(g.lg))groups.set(g.lg,[]);groups.get(g.lg).push(g)}
 return [...groups].map(([id,ms])=>{
 const league=j.leagues?.[id]||[],name=league[5]||league[1]||j.meta.name_vi||j.meta.name
 const teams=(m,k,side)=>'<span class="m7-match-team m7-is-'+side+'"><span class="m7-logo m7-logo-22 m7-logo-team"><img src="https://img.383.im/teams/'+m[k]+'.webp" width="22" height="22" loading="lazy" alt=""></span><span class="m7-match-name">'+clean(m[side])+'</span></span>'
 return '<section class="m7-card m7-league" data-league data-search="'+slug(name)+'"><header class="m7-league-head"><button class="m7-league-toggle" data-collapse aria-expanded="true"><span class="m7-league-name"><small>'+clean(league[6]||league[2])+'</small><b>'+clean(name)+'</b></span><span class="m7-league-count">'+ms.length+'</span></button>'+(competitions[id]?'<span class="m7-league-links">'+(competitions[id][2].includes('B')?'<a href="/146/bang-xep-hang/'+competitions[id][0]+'/">BXH</a>':'')+(competitions[id][2].includes('L')?'<a href="/146/giai-dau/'+competitions[id][0]+'/">Giải đấu</a>':'')+'</span>':'')+'</header><div class="m7-league-body">'+ms.map(m=>{
 const state=playing(m)?'live':finished(m)?'done':'upcoming'
 return '<a href="'+url('146',m)+'" class="m7-match m7-is-'+state+'" data-mid="'+m.id+'" data-state="'+state+'"><span class="m7-match-status" data-status><span data-label>'+clean(playing(m)?m.sts+' '+m.el:finished(m)?m.sts:m.sts==='NS'?m.tm:m.sts)+'</span></span>'+teams(m,'h','home')+'<span class="m7-match-score" data-score><b data-gh>'+clean(m.gh)+'</b><i>'+ (Number.isInteger(m.gh)?'–':'vs')+'</i><b data-ga>'+clean(m.ga)+'</b></span>'+teams(m,'a','away')+'<span class="m7-match-ht" data-ht>'+clean(Number.isInteger(m.hth)?m.hth+'-'+m.hta:'')+'</span></a>'
 }).join('')+'</div></section>'
 }).join('')||'<p>Chưa có trận phù hợp.</p>'
}
function esport(j){
 const games=[]
 for(const [id,r]of Object.entries(j.matches)){
  const g=j.videogames[r[7]],lg=j.leagues[r[9]],actors=r[14]?.map(k=>j.actors[k])
  if(+id!==r[0]||!['dota-2','cs-go','league-of-legends','valorant','mlbb','kog','ow','starcraft-2','r6-siege','cod-mw','rl','fifa'].includes(g?.[2])||lg?.[0]!==r[9]||actors?.length!==2||actors.some(a=>!a?.[2]||!['Team','Player'].includes(a[1])))continue
  if(!['running','not_started','finished'].includes(r[4])||r[4]==='not_started'&&r[2]*1000<Date.now())continue
  const [a,b]=actors,sc=new Map(r[15]||[])
  const result=r[4]!=='not_started'&&sc.has(a[0])&&sc.has(b[0])?sc.get(a[0])+' – '+sc.get(b[0]):'vs'
  games.push({id,ts:r[2],game:g[2],name:g[1],state:r[4],title:a[2]+' '+result+' '+b[2],meta:r[3]+' · '+g[1]+' · '+lg[1]})
 }
 return games
}
const link=(e,path)=>{for(const k of ['data-demo-disabled','aria-disabled','role','tabindex','title'])e.removeAttribute(k);e.setAttribute('href',path)}
const inside=(rw,sel,s)=>rw.on(sel,{element(e){e.setInnerContent(s,{html:true})}})
function detail(st,title,body){
 const p=st==='147'?'s261':'s273'
 return st==='146'?'<div class="m7-wrap"><section class="m7-card"><h2>'+clean(title)+'</h2>'+body+'</section></div>':'<div class="'+p+(st==='147'?'-shellbox':'-holder')+'"><article class="'+p+'-canvas"><header class="'+p+'-canvas-head"><h2 class="'+p+'-canvas-title">'+clean(title)+'</h2></header><div class="'+p+'-canvas-body">'+body+'</div></article></div>'
}
function table(st,ms){
 const p=st==='147'?'s261':'s273'
 return '<div class="'+p+'-slider"><table class="'+p+'-table"><tbody>'+ms.map(m=>'<tr><td>'+clean(m.dt)+'</td><td><a href="'+url(st,m)+'">'+clean(m.home+' – '+m.away)+'</a></td><td>'+clean(score(m))+'</td><td>'+clean(m.sts)+'</td></tr>').join('')+'</tbody></table></div>'
}
async function handle(req,env){
 const u=new URL(req.url),path=u.pathname,st=path.split('/')[1],route=path.slice(5)
 if(!['demo.1gom.dev','127.0.0.1','localhost'].includes(u.hostname)||req.method!=='GET')fail(403,'Local only')
 if(/^\/assets\/[a-f0-9]{64}\.[a-z0-9]+$/.test(path))return env.STATIC.fetch('https://static'+path)
 if(!ids[st]||!/^\/\d{3}\/([a-z0-9-]+\/)*$/.test(path))fail(404,'Ngoài pilot')
 const notes=[],rw=new HTMLRewriter(),root='/'+st+'/',load=k=>get(env,k,notes)
 const snapshot=await env.STATIC.fetch('https://static'+path)
 const fallback=snapshot.ok&&!u.search
 let shell=snapshot,main='',title='',active=false,resolveAnchor=()=>null
 function status(body,state){
  const headers=new Headers({'Content-Type':'text/html; charset=utf-8','X-Robots-Tag':'noindex,nofollow','Cache-Control':'no-store','X-Pilot-ID':ids[st],'X-Data-State':state,'X-Source-Checks':JSON.stringify(notes)})
  return new Response(body,{headers})
 }
 try{
 const today=localDay(),day=u.searchParams.get('ngay')||today
 if(!/^\d{4}-\d\d-\d\d$/.test(day)||!Number.isFinite(Date.parse(day))||new Date(day).toISOString().slice(0,10)!==day||Math.abs(Date.parse(day)-Date.parse(today))>31*86400000)fail(400,'Ngày không hợp lệ')
 const match=route.match(/^tran-dau\/(?:[a-z0-9-]+-)?(\d{1,6})-(\d{5,10})(?:-[a-z0-9-]+)?\/$/)
 const team=route.match(/^cau-lac-bo\/(39|2)-(\d{1,6})-[a-z0-9-]+\/$/)
 const league=/^giai-dau\/(39-ngoai-hang-anh|ngoai-hang-anh-39)\/$/.test(route)
 const football=['146','147','336'].includes(st)
 const season=()=>load('football/leagues/39/2026')
 const comp=st==='146'&&route.match(/^(giai-dau|bang-xep-hang)\/([a-z0-9-]+)-(\d+)\/$/)
 if(comp){
  const id=+comp[3],scope=competitions[id],rank=comp[1]==='bang-xep-hang'
  if(!scope||scope[0]!==comp[2]+'-'+comp[3]||!scope[2].includes(rank?'B':'L'))fail(404,'Giải chưa xác minh')
  const year=scope[1],j=await load(rank?'football/standings/'+id:'football/leagues/'+id+'/'+year)
  title=(rank?'Bảng xếp hạng ':'')+(j.meta.name_vi||j.meta.name)+' · '+year
  if(rank){
   const groups=j.seasons[year];if(!groups?.length)fail(404,'Chưa có bảng đúng mùa')
   main=detail(st,title,badge('leagues',id,36)+groups.map(a=>'<table class="m7-table"><thead><tr><th>#</th><th>Đội</th><th>ST</th><th>HS</th><th>Đ</th></tr></thead><tbody>'+a.map(r=>'<tr data-team="'+Number(r[1])+'"><td>'+clean(r[0])+'</td><td>'+badge('teams',r[1],24)+clean(j.teams[r[1]][1])+'</td><td>'+clean(r[2])+'</td><td>'+clean(r[8])+'</td><td class="m7-is-pts">'+clean(r[9])+'</td></tr>').join('')+'</tbody></table>').join(''))
  }else main=detail(st,title,schedule(j,j.games))
 }else if(football&&match){
  const [,lg,id]=match
  if(st==='147'&&lg!=='39')fail(404,'Sai giải')
  const j=await load('football/match/'+lg+'/'+id)
  let m=j.games[0]
  if(m.dt===today){
   const feed=await load('football/live').catch(()=>null)
   const live=feed?.games.find(t=>t.id===m.id&&t.lg===m.lg&&t.h===m.h&&t.a===m.a)
   if(live&&feed.meta.updated_ts>=j.meta.updated_ts&&!finished(m))m={...m,...live}
  }
  if(st==='336'&&![m.h,m.a].includes(42))fail(404,'Sai đội')
  title=m.home+' – '+m.away
  const p=st==='146'?'m7-scoreboard':st==='147'?'s261-section':'s273-gatehouse'
  const data='<section class="'+p+'"><strong>'+clean(m.home)+'</strong><div><b>'+clean(score(m))+'</b> · '+clean(m.sts)+' '+clean(m.el)+'</div><strong>'+clean(m.away)+'</strong></section><p>'+clean([m.dt,m.tm,m.rd,m.vid,m.rf].filter(Boolean).join(' · '))+'</p>'
  main=detail(st,title,'<div data-fixture="'+m.id+'">'+data+'</div>')
 }else if(football&&(league||team)){
  if(team&&st!=='336'&&team[1]!=='39')fail(404,'Sai giải')
  const j=team?await load('football/leagues/'+team[1]+'/2026'):await season()
  if(team&&!j.games.some(r=>[r.h,r.a].includes(+team[2])))fail(404,'Đội ngoài giải')
  title=team?j.teams[team[2]][1]:j.meta.name_vi
  const games=j.games.filter(m=>!team||[m.h,m.a].includes(+team[2]))
  main=detail(st,title+' · 2026/27',st==='146'?schedule(j,games):table(st,games))
 }else if(st==='146'&&['','lich-thi-dau-bong-da/','ket-qua-bong-da/','truc-tiep-bong-da/'].includes(route)){
  const onlyLive=route==='truc-tiep-bong-da/'
  if(onlyLive){
   rw.on('[data-panel="ty-so"]',{element(e){e.removeAttribute('hidden')}})
   rw.on('[data-panel="xem"]',{element(e){e.setAttribute('hidden','')}})
   rw.on('[data-tab]',{element(e){e.setAttribute('aria-selected',String(e.getAttribute('data-tab')==='ty-so'))}})
  }
  const j=await load(onlyLive?'football/live':'football/fixtures/'+day.replaceAll('-',''))
  let games=j.games
  if(!onlyLive&&day===today){
   const live=await load('football/live').catch(()=>null)
   if(live){
    const byId=new Map(live.games.map(m=>[m.id,m]))
    games=games.map(m=>{const l=byId.get(m.id);return l&&l.lg===m.lg&&l.a===m.a&&l.h===m.h&&!finished(m)&&live.meta.updated_ts>=j.meta.updated_ts-60?l:m})
   }else notes.push(['football/live','PARTIAL'])
  }
  if(route==='ket-qua-bong-da/')games=games.filter(finished)
  if(onlyLive)games=games.filter(playing)
  const dates=onlyLive?'':'<nav class="m7-tabs">'+[-1,0,1].map(n=>{
   const d=new Date(Date.parse(day)+n*864e5).toISOString().slice(0,10)
   return '<a href="'+path+'?ngay='+d+'">'+(n===0?day:n===-1?'← Hôm trước':'Hôm sau →')+'</a>'
  }).join(' · ')+'</nav>'
  inside(rw,'.m7-pagehead-sub',onlyLive?games.length+' trận đang đá':day+' · '+games.length+' trận · '+new Set(games.map(m=>m.lg)).size+' giải đấu')
  const index=new Map(games.map(m=>[m.id,m]))
  if(!route){
   const tomorrow=new Date(Date.parse(day)+86400000).toISOString().slice(0,10).replaceAll('-','')
   const extra=await load('football/fixtures/'+tomorrow).catch(()=>null)
   for(const match of extra?.games||[])index.set(match.id,match)
   resolveAnchor=(a,body)=>{
    if(!a.includes('m7-upnext-item'))return
    const pair=Array.from(body.matchAll(/teams\/(\d+)[.]webp/g),x=>+x[1])
    const found=[...index.values()].filter(m=>m.h===pair[0]&&m.a===pair[1])
    if(found.length===1)return url(st,found[0])
   }
  }
  rw.on('a[data-mid]',{element(e){const m=index.get(+e.getAttribute('data-mid'));if(m)link(e,url(st,m))}})
  if(!onlyLive){
   const links=Array.from({length:7},(_,i)=>{
    const n=i-(route==='ket-qua-bong-da/'?6:0),d=new Date(Date.parse(day)+n*86400000).toISOString().slice(0,10)
    return '<a class="m7-days-item'+(n===0?' m7-is-active':'')+'" href="'+path+'?ngay='+d+'"><small>'+(d===today?'Hôm nay':new Intl.DateTimeFormat('vi',{weekday:'short'}).format(new Date(d)))+'</small><b>'+d.slice(8)+'/'+d.slice(5,7)+'</b></a>'
   })
   inside(rw,'.m7-days-list',links.join(''))
  }
  rw.on('[data-matchlist][data-scores]',{element(e){e.setAttribute('data-scores',day);e.setInnerContent(dates+schedule(j,games),{html:true})}})
  active=true
 }else if(['147','336'].includes(st)&&['','bang-xep-hang/','lich-thi-dau/','ket-qua-bong-da/'].includes(route)){
  const [j,b]=await Promise.all([season(),load('football/standings/39')])
  const p=st==='147'?'s261':'s273',byId=new Map(j.games.map(m=>[m.id,m]))
  if(!route&&st==='336'){
   const extra=await load('football/leagues/2/2026').catch(()=>null)
   for(const match of extra?.games||[])if([match.h,match.a].includes(42))byId.set(match.id,match)
  }
  if(st==='147')resolveAnchor=(a,body)=>{
   const id=body.match(/teams\/(\d+)[.]webp/)?.[1]
   if(id&&b.teams[id]&&j.teams[id]&&body.includes('s261-logotype'))return club(st,id,j.teams[id][1],39)
  }
  if(route==='lich-thi-dau/'||route==='ket-qua-bong-da/'){
   title=route==='lich-thi-dau/'?'Lịch thi đấu':'Kết quả'
   main=detail(st,title+' · Ngoại hạng Anh',table(st,j.games.filter(m=>(st==='147'||[m.h,m.a].includes(42))&&(route==='lich-thi-dau/'?!finished(m):finished(m)))))
  }else{
   const ranks=[board(st,b)]
   if(st==='336'&&route==='bang-xep-hang/')ranks.push(board(st,await load('football/standings/2')))
   rw.on('table.'+p+'-rank tbody',{element(e){const html=ranks.shift();if(html)e.setInnerContent(html,{html:true})}})
   let current
   rw.on('a[data-event]',{element(e){
    current=byId.get(+e.getAttribute('data-event').split('-').pop())
    if(current&&(st==='147'||[current.h,current.a].includes(42)))link(e,url(st,current))
   }})
   rw.on('.s261-ferry-mid b',{element(e){if(current)e.setInnerContent(score(current))}})
   rw.on('.s273-depart time',{element(e){if(current)e.setInnerContent(score(current))}})
   if(st==='147')rw.on('a[data-demo-disabled]',{element(e){
    const t=Object.values(j.teams).find(v=>v[1]===e.getAttribute('title')&&b.teams[v[0]])
    if(t)link(e,club(st,t[0],t[1],39))
   }})
  }
  active=true
 }else if(st==='124'&&/^(xo-so-mien-bac\/(ngay-\d\d-\d\d-\d{4}\/)?)?$/.test(route)){
  const j=await load('lottery/region/mb'),requested=u.searchParams.get('ngay')||u.searchParams.get('date')
  const d=route.match(/ngay-([0-9-]+)/)?.[1]||(/^\d{4}-\d{2}-\d{2}$/.test(requested)?requested.split('-').reverse().join('-'):requested)
  const item=d?j.items.find(i=>i.d===d.split('-').reverse().join('-')):j.items[0]
  if(!item?.pr)fail(404,'Không có kỳ quay này')
  const prefix='section.smb-slate-mb[data-latest]',dt=item.d.split('-').reverse().join('-')
  if(d||!shell.ok)shell=await env.STATIC.fetch('https://static/124/xo-so-mien-bac/')
  check(['db','g1','g2','g3','g4','g5','g6','g7'].every((k,i)=>item.pr[k]?.length===[1,1,2,6,4,6,3,4][i]&&item.pr[k].every(n=>/^\d+$/.test(n))),'Kỳ quay chưa đủ số')
  rw.on(prefix,{element(e){e.setAttribute('data-date',item.d)}})
  rw.on(prefix+' .smb-slate-title a',{element(e){link(e,'/124/xo-so-mien-bac/ngay-'+dt+'/');e.setInnerContent('XSMB '+dt)}})
  const station={'hai-phong':'Hải Phòng','ha-noi':'Hà Nội','bac-ninh':'Bắc Ninh','quang-ninh':'Quảng Ninh','thai-binh':'Thái Bình','nam-dinh':'Nam Định'}[item.draw_i]||item.draw_i
  inside(rw,'.smb-butt-figure',clean(item.pr.db[0]))
  inside(rw,'.smb-butt dd:nth-of-type(1)',clean(station))
  inside(rw,'.smb-butt dd:nth-of-type(2)',dt.replaceAll('-','/'))
  if(!route)resolveAnchor=(a,body)=>{
   const hint=body.match(/<small>(\d\d)\/(\d\d)<\/small>/)
   if(!hint)return
   const text=body.replace(/<[^>]*>/g,'')
   const found=j.items.find(i=>i.d.endsWith('-'+hint[2]+'-'+hint[1])&&i.pr?.db?.[0]&&text.includes(i.pr.db[0]))
   if(found)return '/124/xo-so-mien-bac/ngay-'+found.d.split('-').reverse().join('-')+'/'
  }
  const draws=j.items.filter(i=>i.pr).slice(0,14)
  rw.on(prefix+' .smb-slate-head',{element(e){e.after('<nav class="smb-switches">'+draws.map(i=>{const v=i.d.split('-').reverse().join('-');return '<a href="/124/xo-so-mien-bac/ngay-'+v+'/">'+v+'</a>'}).join(' ')+'</nav>',{html:true})}})
  rw.on(prefix+' [data-k]',{element(e){
   const [,k,n]=e.getAttribute('data-k').split('|'),v=item.pr[k]?.[n]
   if(typeof v==='string'&&/^\d+$/.test(v)){e.setAttribute('data-n',v);e.setAttribute('data-l',v.slice(-2));e.setInnerContent(v)}
  }})
  if(d){
   inside(rw,'.smb-pagetitle','XSMB '+clean(dt))
   rw.on('section.smb-slate-mb:not([data-latest])',{element(e){e.remove()}})
  }
  rw.on(prefix+' .smb-lastwo',{element(e){e.remove()}})
  if(!d)rw.on('section.smb-slate-mb:not([data-latest])',{element(e){if(e.getAttribute('data-date')>=item.d)e.remove()}})
  active=true
 }else if(st==='225'&&['','esports/'].includes(route)){
  const next=new Date(Date.parse(day)+86400000).toISOString().slice(0,10)
  const dated=route&&u.searchParams.has('ngay')
  const sources=await Promise.all((dated?[day]:[day,next]).map(d=>load('esports/'+d.replaceAll('-','')).catch(()=>null)))
  if(!sources.some(Boolean))fail(503,'Chưa đọc được nguồn')
  if(sources.includes(null))notes.push(['esports','PARTIAL'])
  const games=[...new Map(sources.filter(Boolean).flatMap(esport).filter(x=>!dated||Number.isFinite(+x.ts)&&new Date(+x.ts*1000+25200000).toISOString().slice(0,10)===day).reverse().map(x=>[x.id,x])).values()].sort((a,b)=>a.ts-b.ts)
  const list=a=>'<ul class="goar-handbook-catalog">'+(a.map(x=>'<li class="goar-es-lineitem" data-es-id="'+x.id+'"><small>'+clean(x.meta)+'</small><strong>'+clean(x.title)+'</strong></li>').join('')||'<li>Chưa có trận phù hợp</li>')+'</ul>'
  const order=['running','not_started','finished']
  games.sort((a,b)=>order.indexOf(a.state)-order.indexOf(b.state)||(a.state==='finished'?b.ts-a.ts:a.ts-b.ts))
  const groups=route?[['running','Đang đấu'],['not_started','Sắp đấu'],['finished','Kết quả hôm nay']]:[['running','Đang đấu'],...new Map(games.map(x=>[x.game,x.name]))]
  const section=groups.map(([key,label],i)=>{
   const a=games.filter(x=>x.state===key||(x.game===key&&x.state!=='running')).slice(0,route?(dated?games.length:100):8)
   if(!a.length)return ''
   return '<section class="goar-shelf"'+(!route&&i?' id="game-'+(i-1)+'"':'')+'><header class="goar-shelf-capline"><h2>'+clean(label)+'</h2></header><div class="goar-shelf-core">'+list(a)+'</div></section>'
  }).join('')
  if(!route){
   inside(rw,'.goar-arena aside','<h2>Trò chơi</h2>'+groups.slice(1).map(([key,label],i)=>'<a href="#game-'+i+'">'+clean(label)+'<b>'+games.filter(x=>x.game===key).length+'</b></a>').join('')+'<a href="/225/esports/">Tất cả esports ↗</a>')
   inside(rw,'.goar-arena > div',section)
  }
  let first=true
  if(route)rw.on('main section.goar-shelf:not(.goar-wording)',{element(e){if(first){e.replace(section,{html:true});first=false}else e.remove()}})
  active=true
 }
 if(main){
  active=true
  shell=await env.STATIC.fetch('https://static'+root)
  inside(rw,'main',main);inside(rw,'title',clean(title))
  rw.on('h1',{element(e){e.setInnerContent(title)}})
 }
 if(!shell.ok)fail(404,'Chưa có route phù hợp')
 if(!active&&u.search)fail(404,'Tham số chưa được hỗ trợ')
 const state=!active?'STATIC':notes.some(n=>['STALE','PARTIAL'].includes(n[1]))?'STALE':notes.some(n=>n[3]==='LOCAL_CACHE')?'LOCAL_CACHE':'API'
 if(active){
  rw.on('main',{element(e){e.before('<small data-freshness>'+clean(state+' · '+notes.map(n=>n[2]||n[1]).join(' / ')+' · Các khối còn lại dùng bản tĩnh')+'</small>',{html:true})}})
  if(st==='146'&&route==='truc-tiep-bong-da/')rw.on('head',{element(e){e.append('<meta http-equiv="refresh" content="30">',{html:true})}})
 }
 if(!active)return status(shell.body,state)
 // The snapshot guard runs in the head. Allow only links in this response handled by this pilot.
 if(st==='146')for(const [id,[key,,cap]] of Object.entries(competitions)){
  if(cap.includes('B'))rw.on('[data-panel="bxh-'+id+'"] a.m7-widget-more',{element(e){link(e,'/146/bang-xep-hang/'+key+'/')}})
 }
 const html=(await rw.transform(shell).text()).replace(/<a\b([^>]*data-demo-disabled[^>]*)>([\s\S]*?)<\/a>/g,(raw,attrs,body)=>{
  let target=resolveAnchor(attrs,body)
  if(st==='146'&&!target&&attrs.includes('outside_dynamic')){
   const hint=slug(body.replace(/<[^>]+>/g,' ').trim())
   const item=Object.values(competitions).find(([key,,cap])=>cap.includes('L')&&key.replace(/-\d+$/,'')===hint)
   if(item)target='/146/giai-dau/'+item[0]+'/'
  }
  if(!target)return raw
  return '<a'+attrs.replace(/\s(?:role|aria-disabled|aria-label|tabindex|data-demo-disabled|title)="[^"]*"/g,'')+' href="'+target+'">'+body+'</a>'
 }),paths=new Set()
 for(const [,href] of html.matchAll(/<a\b[^>]*?\shref="([^"]+)"/g)){
  const k=href.split('?')[0]
  if(k.startsWith(root)&&/^(?:tran-dau|cau-lac-bo|giai-dau|bang-xep-hang|xo-so-mien-bac)\/[a-z0-9-]+\/$/.test(k.slice(5)))paths.add(k)
 }
 return status(html.replace(/(<script type="application\/json" id="demo-routes">)([^<]+)(<\/script>)/,(_,a,data,b)=>a+JSON.stringify([...new Set([...JSON.parse(data),...paths])])+b),state)
 }catch(error){
  if(error.status===400||error.status===404||!fallback)throw error
  return status(new HTMLRewriter().on('main',{element(e){e.before('<p role="status">Nguồn tạm gián đoạn · Bản lưu Static V1.0</p>',{html:true})}}).transform(snapshot).body,'FALLBACK')
 }
}
export default {async fetch(req,env){
 try{return await handle(req,env)}
 catch(e){return new Response(e.status?e.message:'Nguồn chưa sẵn sàng',{status:e.status||503,headers:{'X-Robots-Tag':'noindex','Cache-Control':'no-store','Content-Type':'text/plain; charset=utf-8'}})}
}}

export {decode,esport,competitions}
