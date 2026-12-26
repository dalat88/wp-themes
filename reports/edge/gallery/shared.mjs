import config from './contracts.json' with {type:'json'}
import {badge} from './market.mjs'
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
export function esportsData(st,j,id,day){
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
  if(!r||id&&String(r[0])!==id||!id&&(!Number.isFinite(+r[2])||vn(r[2]).slice(0,10).replaceAll('-','')!==day))continue
  const vg=j.videogames[r[7]],lg=j.leagues[r[9]]
  if(!accept(vg?.[2],lg?.[1])||!Number(r[2]))continue
  const teams=(r[14]||[]).map(k=>j.actors[k]).filter(x=>x?.[2])
  const pts=new Map(r[15]||[])
  const score=teams.length===2&&['running','finished'].includes(r[4])&&teams.every(x=>Number.isInteger(pts.get(x[0])))?teams.map(x=>pts.get(x[0])).join(' – '):''
  const title=teams.length===2?teams.map(x=>x[2]).join(' – '):lg[1]
  if(teams.length!==2)short=true
  info={key:r[0],league:lg[0],sport:vg[2],title}
  rows.push(cell(vn(r[2]),vg[1]+' · '+lg[1],teams.map(x=>x[2]).join(' – '),score||r[4]))
 }
 if(rows.length)return {...(id?info:{title:'Esports · '+j.meta.date}),origin:id&&short?'ES_SCHEDULE':'ESPORTS',stamp:j.meta.updated_at,body:table(rows)}
}
export function sportData(st,j,day,league,prior,base){
 if(j.s!=='sports'||j.ymd!==day||!j.data)return
 const scope=st==='299'?['basketball']:st==='195'&&base==='cac-mon-khac'?['basketball','baseball','volleyball','nfl','hockey','handball','afl','rugby']:sites[st].sports||[]
 const blocks=[]
 for(const sport of scope){
  const rows=[]
  const merged=new Map()
  for(const src of [prior,j]){
   for(const x of src?.data?.[sport]?.it||[]){
    if(!x.i||x.k!==sport||!Number.isFinite(+x.ts)||vn(x.ts).slice(0,10).replaceAll('-','')!==day)continue
    if(src===prior&&+x.ts*1000<Date.now()&&!['finished','postponed','cancelled'].includes(x.st))continue
    merged.set(String(x.i),x)
   }
  }
  for(const x of [...merged.values()].sort((a,b)=>a.ts-b.ts)){
   if(['ket-qua','da-xong'].includes(base)&&x.st!=='finished')continue
   if(st==='299'&&base!=='bong-ro-cac-giai'&&x.l?.n!=='NBA'||x.k!==sport||!x.h?.n||!x.a?.n||!x.l?.n||!x.ts||league&&String(x.l.i)!==league&&x.l.n!==league)continue
   const sc=x.sc
   const value=sc?.ok&&Number.isInteger(sc.h)&&Number.isInteger(sc.a)&&x.ss!=='NS'?sc.h+' – '+sc.a:''
   rows.push(cell(vn(x.ts).slice(-5),x.l.n,x.h.n+' – '+x.a.n,value||x.ss).replace('<tr>','<tr data-sport="'+esc(sport)+'" data-event="'+esc(x.i)+'">'))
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
