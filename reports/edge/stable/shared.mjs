import config from './contracts.json' with {type:'json'}
import {badge,teamLogo,leagueLogo} from './market.mjs'
export const sites=config.sites
export const esc=x=>String(x??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const cell=(...values)=>'<tr>'+values.map(v=>'<td>'+esc(v)+'</td>').join('')+'</tr>'
const table=rows=>'<div><table><tbody>'+rows.join('')+'</tbody></table></div>'
const vn=ts=>new Date(Number(ts)*1000+25200000).toISOString().slice(0,16).replace('T',' ')
const canon=x=>String(x||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replaceAll('đ','d').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')
const sportNames={football:'Bóng đá',basketball:'Bóng rổ',nba:'NBA',nfl:'NFL',american_football:'Bóng bầu dục Mỹ',baseball:'Bóng chày',volleyball:'Bóng chuyền',hockey:'Khúc côn cầu',rugby:'Rugby',handball:'Bóng ném',afl:'Bóng bầu dục Úc','formula-1':'F1'}
export const routeView=(st,base)=>sites[st].views[base]||({'giai-dau':'league','bang-xep-hang':'standings','tran-dau':'match','cau-lac-bo':'team','truc-tiep-bong-da':'stream','vietlott':'vl-list','xo-so':'lot-province'})[base]
export function leagueFor(st,item,leagues,view){
 const alias=config.maps[sites[st].map]
 const named=Object.hasOwn(alias,item)?alias[item]:null
 const pair=['player','team'].includes(view)&&item.match(/^(\d+)-(\d+)(?:-|$)/)
 if(pair)return leagues.find(x=>x[0]===+pair[1])
 if(named)return leagues.find(x=>x[0]===named)
 // Only exact registered route aliases, including digit-bearing league names.
 return leagues.find(x=>[x[1],x[8]].filter(Boolean).some(n=>{
  const name=canon(n);return [name,name+'-'+x[0],x[0]+'-'+name].includes(item)
 }))||leagues.find(x=>item===x[0]+'-giai')
}
export function leagueId(st,item,leagues,view,registered){
 if(/^\d+$/.test(item)&&sites[st].directLeague?.includes(+item))return leagues.find(x=>x[0]===+item)
 const record=leagueFor(st,item,leagues,view)
 if(record)return record
 const explicit=registered?.[item]
 return explicit&&leagues.find(x=>x[0]===explicit)
}
export function parseEvent(j,id){
 if(j.schema!=='livestream'||!Array.isArray(j.events))return
 const raw=j.events.find(e=>String(e.id)===id)
 if(!raw)return
 const r={...j.defaults,...raw}
 const obj=(k,x)=>typeof x==='object'?x:j[k]?.[x]
 const h=obj('teams',r.tm?.h),a=obj('teams',r.tm?.a),lg=obj('leagues',r.lg)
 const sport=j.types?.[r.ty]
 if(!sport||!h?.name||!a?.name||!lg?.name||!Number(r.ts))return
 const ft=r.sc?.ft
 const score=['FT','LIVE','1H','2H','HT','PEND'].includes(r.st)&&Array.isArray(ft)&&ft.length===2&&ft.every(Number.isInteger)?ft.join(' – '):''
 return {origin:'EVENT',key:id,league:lg.id||lg.name,sport,date:vn(r.ts).slice(0,10),stamp:vn(j.updated_at),title:h.name+' – '+a.name,body:table([cell(sportNames[sport]||sport,lg.name),cell(vn(r.ts),j.statuses?.[r.st]||r.st),...(score?[cell('Tỷ số ghi nhận',score)]:[])])}
}
export async function event(source,item){
 const id=item.split('-').at(-1)
 if(!/^[a-z0-9]{5,40}$/i.test(id))return
 let best
 for(const type of ['livestream','all']){
  try{
   const j=JSON.parse(await source('football/video/'+type))
   const res=parseEvent(j,id)
   if(res)return {...res,provider:'football/video/'+type}
  }catch{}
 }
}
export function esportsData(st,j,id,day,collect){
 if(j.meta?.date_key!==day||j.meta.sport!=='esports'||j.meta.type!=='daily_5stage'||j.schema.matches.slice(0,16).join()!=='id,sec,ts,dt,status,name,slug,vg,vt,lg,sr,tr,type,bo,op,rs')return
 const g=({'029':'dota-2','057':'cs-go','213':'league-of-legends','243':'valorant','262':'mlbb','043':'league-of-legends','259':'league-of-legends'})[st]
 const accept=(game,lg)=>game&&lg&&(!g||game===g)&&(st!=='043'||/\bLPL\b/i.test(lg))&&(st!=='259'||/\bLCK\b/i.test(lg))
 const extra=j.extra?.matches?.[id]
 if(id&&!j.matches[id]&&extra){
  const lg=j.leagues?.[extra.league_id],game=extra.prefix==='csgo'?'cs-go':extra.prefix==='dota2'?'dota-2':extra.prefix
  if(!accept(game,lg?.[1])||!Number.isFinite(Date.parse(extra.original_scheduled_at)))return
  return {key:id,league:lg[0],sport:game,origin:'ES_SCHEDULE',stamp:j.meta.updated_at,title:lg[1],body:table([cell('Lịch ban đầu',vn(Date.parse(extra.original_scheduled_at)/1000)),cell('Mã trận',id)])}
 }
 const rows=[]
 let info,short=false
 for(const r of id?[j.matches[id]]:Object.values(j.matches)){
  const ts=(['043','213','243','259'].includes(st)&&j.schema.matches[30]==='sd'&&r?.[30])||r?.[2]
  if(!r||id&&String(r[0])!==id||!id&&(!Number.isFinite(+ts)||vn(ts).slice(0,10).replaceAll('-','')!==day))continue
  const vg=j.videogames[r[7]],lg=j.leagues[r[9]]
  if(!accept(vg?.[2],lg?.[1])||!Number(r[2]))continue
  const teams=(r[14]||[]).map(k=>j.actors[k]).filter(x=>x?.[2])
  if(collect){collect.set(r[0],{r,teams,vg,lg});continue}
  const pts=new Map(r[15]||[])
  const score=teams.length===2&&['running','finished'].includes(r[4])&&teams.every(x=>Number.isInteger(pts.get(x[0])))?teams.map(x=>pts.get(x[0])).join(' – '):''
  const title=teams.length===2?teams.map(x=>x[2]).join(' – '):lg[1]
  if(teams.length!==2)short=true
  info={key:r[0],league:lg[0],sport:vg[2],title}
  const route=Object.keys(sites[st].views).find(k=>sites[st].views[k]==='es-match')
  const key=String(r[0])
  if(!/^\d{4,12}$/.test(key))continue
  const anchor=!id&&route&&/^\d{8}$/.test(day)?'<a href="/'+esc(st)+'/'+esc(route)+'/'+day+'-'+key+'-match/">'+esc(title)+'</a>':esc(title)
  rows.push('<tr data-event="'+key+'"><td>'+esc(vn(ts))+'</td><td>'+esc(vg[1]+' · '+lg[1])+'</td><td>'+anchor+'</td><td>'+esc(score||r[4])+'</td></tr>')
 }
 if(rows.length)return {...(id?info:{title:'Esports · '+j.meta.date}),origin:id&&short?'ES_SCHEDULE':'ESPORTS',stamp:j.meta.updated_at,body:table(rows)}
}
export function sportData(st,j,day,league,prior,base,football,matchPath){
 if(j.s!=='sports'||j.ymd!==day||!j.data)return
 const scope=st==='299'?['basketball']:st==='195'&&base==='cac-mon-khac'?['basketball','baseball','volleyball','nfl','hockey','handball']:sites[st].sports||[]
 const blocks=[]
 for(const sport of scope){
  const rows=[]
  const results=['ket-qua','da-xong'].includes(base)
  if(sport==='football'&&football?.meta?.date?.replaceAll('-','')===day&&football.games?.length){
   const marked=new Set()
   for(const m of football.games){
    if(m.dt!==football.meta.date||results&&!['FT','AET','PEN','AWD','WO','AOT','AP'].includes(m.sts))continue
    const name=football.leagues[m.lg]?.[1]
    if(!name||league&&league!==String(m.lg)&&league!==name)continue
    const score=Number.isInteger(m.gh)&&Number.isInteger(m.ga)?m.gh+' – '+m.ga:m.sts
    const crest=marked.has(m.lg)?'':leagueLogo(football,m.lg)
    marked.add(m.lg)
    const path='/'+st+'/'+matchPath+'/'+m.lg+'-'+m.id+'-match/'
    rows.push('<tr data-sport="football" data-event="'+esc(m.id)+'"><td>'+esc(m.tm)+'</td><td>'+crest+esc(name)+'</td><td><a href="'+esc(path)+'">'+teamLogo(football,m.h)+esc(m.home)+' – '+esc(m.away)+teamLogo(football,m.a)+'</a></td><td>'+esc(score)+'</td></tr>')
   }
   if(rows.length)blocks.push('<h2>Bóng đá</h2>'+table(rows))
   continue
  }
  const merged=new Map()
  for(const src of [prior,j]){
   for(const x of src?.data?.[sport]?.it||[]){
    if(!x.i||x.k!==sport||!Number.isFinite(+x.ts)||vn(x.ts).slice(0,10).replaceAll('-','')!==day)continue
    if(src===prior&&+x.ts*1000<Date.now()&&!['finished','postponed','cancelled'].includes(x.st)&&!['FT','AET','PEN','AOT','AP','AWD','PST','POST','CANC','ABD','INT','SUSP'].includes(x.ss))continue
    merged.set(String(x.i),x)
   }
  }
  for(const x of [...merged.values()].sort((a,b)=>a.ts-b.ts)){
   const recorded=sport==='nfl'&&x.st==='unknown'&&!x.ss&&x.sc?.ok&&Number.isInteger(x.sc.h)&&Number.isInteger(x.sc.a)&&x.ts*1000<Date.now()-14*3600000
   if(results&&x.st!=='finished'&&!['FT','AET','PEN','AOT','AP','AWD','WO'].includes(x.ss)&&!recorded)continue
   if(st==='195'&&sport==='formula-1'){
    if(!x.x?.event||league&&String(x.l?.i)!==league)continue
    rows.push(cell(vn(x.ts),x.x.event,x.x.session,x.x.circuit,x.ss).replace('<tr>','<tr data-sport="formula-1" data-event="'+esc(x.i)+'">'))
    continue
   }
   if(st==='299'&&base!=='bong-ro-cac-giai'&&x.l?.n!=='NBA'||x.k!==sport||!x.h?.n||!x.a?.n||!x.l?.n||!x.ts||league&&String(x.l.i)!==league&&x.l.n!==league)continue
   const sc=x.sc
   const value=sc?.ok&&Number.isInteger(sc.h)&&Number.isInteger(sc.a)&&x.ss!=='NS'?sc.h+' – '+sc.a:''
   rows.push(cell(vn(x.ts).slice(-5),x.l.n,x.h.n+' – '+x.a.n,recorded?value+" (nguồn chưa chốt)":value||x.ss).replace('<tr>','<tr data-sport="'+esc(sport)+'" data-event="'+esc(x.i)+'">'))
  }
  if(rows.length)blocks.push('<h2>'+esc(sportNames[sport]||sport)+'</h2>'+table(rows))
 }
 if(blocks.length)return {origin:'SPORTS',sport:scope.join(','),title:'Lịch và kết quả · '+j.d,body:blocks.join(''),stamp:j.u}
}
export function filterLinks(games,root,route,day){
 const leagues=new Map(games.map(m=>[m.lg,m.lgName||String(m.lg)]))
 const base=root+route+'?ngay='+day
 return '<nav aria-label="Lọc giải đấu"><a href="'+base+'">Tất cả</a> '+[...leagues].map(([id,name])=>'<a href="'+base+'&amp;league='+id+'">'+esc(name)+'</a>').join(' · ')+'</nav>'
}
export function lottoCode(str){
 const code=str.replace(/^ket-qua-/,'').replaceAll('-','')
 return /^(mega645|power655|max3dpro|max3d|lotto535|keno|bingo18)$/.test(code)?code:null
}
export async function lottery(source,code,ky){
 if(!code||ky&&!/^\d{4,9}$/.test(ky))return
 for(const key of [...(ky?['lottery/vietlott/'+code+'/'+ky]:[]),'lottery/vietlott/'+code]){
  try{
   const j=JSON.parse(await source(key))
   if(j.schema!=='lottery'||![code,ky].includes(j.id))continue
   const rows=j.items.filter(x=>(x.r||j.id)===code&&(!ky||String(x.ky)===ky)).slice(0,20).map(x=>[x.d,x.ky,x.numbers?.join(' ')||Object.entries(x.pr||{}).map(([k,v])=>k+' '+v.join(' ')).join(' · ')]).filter(x=>x[2])
   if(rows.length)return {origin:'DRAW',provider:key,key:ky,title:code.toUpperCase(),body:table(rows.map(x=>cell(...x))),stamp:j.updated_at}
  }catch{}
 }
}

export function roundSlug(label){
 const text=canon(label)
 const fixed={'play-offs':'play-off','semi-finals':'ban-ket','quarter-finals':'tu-ket','final':'chung-ket','round-of-16':'vong-1-8','round-of-32':'vong-1-16','3rd-place-final':'tranh-hang-ba'}
 return fixed[text]||text.replace(/^regular-season-/,'vong-').replace(/^league-stage-/,'vong-phan-hang-luot-').replace(/^group-stage-/,'vong-bang-luot-').replace(/^group-([a-z])-/,'bang-$1-luot-').replace(/^(\d+)(?:st|nd|rd|th)-qualifying-round$/,'vong-loai-$1')
}
export function calendarYears(lg){
 const years=String(lg[7]||'').split('|').filter(x=>/^[a-z0-9]+:[A-Z]*L/i.test(x)).map(x=>2000+parseInt(x.split(':')[0],36)).sort((a,b)=>b-a)
 return [...new Set([lg[6],years[0]])].filter(Boolean)
}


// These are records in the selected feed window, never a season-wide ranking.
export async function windowData(st,view,date,load,league){
 const sport=view==='sport-stats'
 const offsets=sport?[-3,-2,-1,0,1]:[-2,-1,0]
 const days=offsets.map(n=>new Date(Date.parse(date)+86400000*n).toISOString().slice(0,10).replaceAll('-',''))
 const records=new Map(),seen=[],stamp=[]
 const feeds=await Promise.all(days.map(async day=>{
  try{return await load((sport?'sports/':'esports/')+day)}catch{return null}
 }))
 for(const [index,feed] of feeds.entries()){
  const day=days[index]
  if(!feed)continue
  if(sport){
   if(feed.s!=='sports'||feed.ymd!==day||!feed.data)continue
   for(const name of st==='299'?['basketball']:sites[st].sports||[]){
    for(const x of feed.data[name]?.it||[]){
     if(x.k!==name||!x.i||!x.ts||!x.l?.i||!x.l.n||!x.h?.n||!x.a?.n)continue
     if(st==='299'&&x.l.n!=='NBA'||league&&league!==String(x.l.i))continue
     if(!days.slice(1).includes(vn(x.ts).slice(0,10).replaceAll('-','')))continue
     records.set(name+'/'+x.i,x)
    }
   }
  }else{
   if(feed.meta?.date_key!==day||feed.meta.sport!=='esports'||feed.meta.type!=='daily_5stage')continue
   esportsData(st,feed,null,day,records)
  }
  seen.push(day);stamp.push(feed.u||feed.meta?.updated_at||day)
 }
 if(!seen.length)return
 const groups=new Map()
 const group=(key,init)=>{if(!groups.has(key))groups.set(key,init);return groups.get(key)}
 const rows=[]
 let title
 if(sport){
  title='Thống kê theo giải'
  for(const x of records.values()){
   const g=group(x.k+'/'+x.l.i,{label:sportNames[x.k]+' · '+x.l.n,n:0,done:0,live:0,next:0})
   g.n++
   if(x.st==='finished')g.done++
   if(x.st==='live')g.live++
   if(x.st==='scheduled'&&x.ts*1000>Date.now())g.next++
  }
  if(groups.size)rows.push(cell('Môn · Giải','Trận','Đã xong','Đang đấu lúc ghi nhận','Sắp đấu'))
  for(const g of groups.values())rows.push(cell(g.label,g.n,g.done,g.live,g.next))
 }else{
  const games=[...records.values()].sort((a,b)=>b.r[2]-a.r[2])
  const done=games.filter(x=>x.r[4]==='finished')
  if(view==='es-leagues'){
   title='Giải Esports'
   for(const {lg,vg}of games)group(vg[0]+'/'+lg[0],{label:vg[1]+' · '+lg[1],n:0}).n++
   for(const g of [...groups.values()].slice(0,60))rows.push(cell(g.label,g.n+' trận'))
  }else if(view==='es-teams'){
   title='Thành tích đội'
   for(const {r,teams,vg}of done.slice(0,600)){
    if(teams.length!==2||!r[14].includes(r[16]))continue
    for(const [ix,key] of r[14].entries()){
     const g=group(vg[0]+'/'+key,{name:teams[ix][2],game:vg[1],w:0,l:0})
     if(key===r[16])g.w++;else g.l++
    }
   }
   if(groups.size)rows.push(cell('Game','Đội','Thắng','Thua'))
   for(const g of [...groups.values()].sort((a,b)=>b.w-a.w||a.l-b.l).slice(0,40))rows.push(cell(g.game,g.name,g.w,g.l))
  }else{
   title='Kết quả Esports'
   for(const {r,teams,lg,vg} of done.slice(0,80)){
    const scores=new Map(r[15]||[])
    const score=teams.length===2&&teams.every(t=>Number.isInteger(scores.get(t[0])))?teams.map(t=>scores.get(t[0])).join(' – '):'—'
    rows.push(cell(vn(r[2]),vg[1]+' · '+lg[1],teams.map(t=>t[2]).join(' – '),score).replace('<tr>','<tr data-es-id="'+r[0]+'">'))
   }
  }
 }
 const period=seen.map(s=>s.slice(6)+'/'+s.slice(4,6)+'/'+s.slice(0,4)).join(', ')
 return {origin:'WINDOW',title,stamp:stamp.sort()[0],body:'<p>Tệp nguồn đã đọc · '+esc(period)+'</p>'+(rows.length?table(rows):'<p>Chưa có bản ghi phù hợp trong phạm vi này.</p>')}
}

// Same window, rank ordering and limits as the WordPress season collector.
export async function seasonView(st,view,date,archive,load){
 const a=await archive()
 if(a.st!==st||!a.rows?.length)return
 const end=Date.parse(date+'T00:00:00+07:00')/1000+86400
 const log=new Map(a.rows.filter(v=>v[1]<end).map(v=>[v[0],v]))
 const days=Array.from({length:view==='es-leagues'?13:3},(_,i)=>new Date(Date.parse(date)+(i-2)*86400000).toISOString().slice(0,10).replaceAll('-',''))
 const future=[],seen=[]
 for(let pos=0;pos<days.length;pos+=3){
  await Promise.all(days.slice(pos,pos+3).map(async day=>{
   const j=await load('esports/'+day).catch(()=>null)
   if(j?.meta?.date_key!==day||j.meta.sport!=='esports'||j.schema?.matches?.[30]!=='sd'||j.schema.matches[16]!=='win')return
   seen.push(day)
   for(const [id,r] of Object.entries(j.matches)){
    const ts=r[30]||r[2],lg=j.leagues[r[9]],vg=j.videogames[r[7]]
    if(String(r[0])!==id||!lg||vg?.[2]!== (st==='243'?'valorant':'league-of-legends')||vn(ts).slice(0,10).replaceAll('-','')!==day)continue
    if(st==='043'&&lg[1]!=='LPL'||st==='259'&&lg[1]!=='LCK')continue
    const sides=[0,1].map(i=>{
     const k=r[14]?.[i]||'',points=r[15]?.find(([v],index)=>String(v)!==''?k.endsWith(':'+v):index===i)
     return [k,j.actors[k]?.[2]||'Chờ xác định',points?.[1]??'',!!k&&k===r[16]]
    })
    const row=[r[0],ts,r[9],lg[1],j.series[r[10]]?.[2]||'',j.tournaments[r[11]]?.[1]||'',...sides]
    if(day>=days[2])future.push(row)
    if(day<=days[2]){
     if(r[4]==='finished')log.set(r[0],row)
     else log.delete(r[0])
    }
   }
  }))
 }
 const done=[...log.values()].sort((x,y)=>y[1]-x[1]).slice(0,600)
 const rows=[],groups=new Map()
 let title
 if(view==='es-teams'){
  title='Thành tích đội'
  for(const r of done)for(const i of [6,7]){
   const [key,name,score,win]=r[i]
   if(!key)continue
   const g=groups.get(key)||{key,name,w:0,l:0,mw:0,ml:0,form:[]}
   g[win?'w':'l']++;g.mw+=Number(score);g.ml+=Number(r[13-i][2])
   if(g.form.length<5)g.form.push(win?'T':'B')
   groups.set(key,g)
  }
  const rate=g=>g.w/(g.w+g.l)
  rows.push(cell('Đội','Thắng-thua','Tỷ lệ','Ván','5 trận'))
  for(const g of [...groups.values()].sort((a,b)=>b.w-a.w||rate(b)-rate(a)||b.mw-b.ml-a.mw+a.ml).slice(0,40))
   rows.push(cell(g.name,g.w+'-'+g.l,Math.round(100*rate(g))+'%',g.mw+'-'+g.ml,g.form.join(' ')).replace('<tr>','<tr data-es-team="'+esc(g.key)+'">'))
 }else if(view==='es-leagues'){
  title='Giải Esports'
  for(const [id,ts,k,name,season,stage]of new Map([...done,...future].map(x=>[x[0],x])).values()){
   const key=JSON.stringify([String(k),season,stage])
   const g=groups.get(key)||{k,name,season,stage,from:ts,to:ts,n:0}
   g.from=Math.min(ts,g.from);g.to=Math.max(ts,g.to);g.n++;groups.set(key,g)
  }
  for(const g of [...groups.values()].sort((a,b)=>b.to-a.to).slice(0,60))
   rows.push(cell(g.name+' '+g.season,g.stage,vn(g.from).slice(0,10)+' – '+vn(g.to).slice(0,10),g.n+' trận').replace('<tr>','<tr data-es-league="'+esc(g.k)+'">'))
 }else{
  title=view==='es-day'?'Kết quả gần nhất · Không có trận đã xác minh ngày '+date:'Kết quả Esports'
  const route=Object.keys(sites[st].views).find(k=>sites[st].views[k]==='es-match')
  for(const [id,ts,k,name,season,stage,h,b]of done.slice(0,view==='es-day'?12:80)){
   const day=vn(ts).slice(0,10).replaceAll('-','')
   const label=esc(h[1]+' – '+b[1])
   const link=route?'<a href="/'+st+'/'+esc(route)+'/'+day+'-'+esc(id)+'-match/">'+label+'</a>':label
   rows.push('<tr data-es-id="'+esc(id)+'"><td>'+esc(vn(ts))+'</td><td>'+esc(name)+'</td><td>'+link+'</td><td>'+esc(h[2]!==''&&b[2]!==''?h[2]+' – '+b[2]:'—')+'</td></tr>')
  }
 }
 if(rows.length)return {origin:'CACHE',title,stamp:a.through+' · Đọc thêm '+seen.length+'/'+days.length+' ngày',body:table(rows)}
}
