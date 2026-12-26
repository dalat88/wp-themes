import {env} from 'cloudflare:workers'
import {market,isMarket,badge} from './market.mjs'
import {decode,esport,competitions} from './pilot.mjs'
const pending=new Map(),cache=new Map()
const esc=x=>String(x??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const today=()=>new Date(Date.now()+25200000).toISOString().slice(0,10)
const validDate=x=>/^\d{4}-\d\d-\d\d$/.test(x)&&Number.isFinite(Date.parse(x))&&new Date(x).toISOString().slice(0,10)===x
const slug=s=>String(s).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replaceAll('đ','d').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')
const contract=/^(football\/(live|leagues|odds\/(live|\d{8})|fixtures\/\d{8}|match\/\d{1,6}\/\d{5,10}|leagues\/\d{1,6}\/20\d\d|standings\/\d{1,6})|esports\/\d{8}|lottery\/(province\/[a-z-]{3,30}|region\/(mb|mn|mt)|vietlott\/(keno|mega645|power655|lotto535|max3d|max3dpro|bingo18)(?:\/\d{4,9})?))$/
export async function source(key){
 if(!contract.test(key))throw Error('contract')
 const hit=cache.get(key)
 if(hit&&hit.until>Date.now())return hit.body
 if(!pending.has(key))pending.set(key,(async()=>{
 const url='https://api.383.im/'+key+'.json'
 const ttl=key.endsWith('live')?15:/fixtures|odds|match|esports|lottery/.test(key)?45:300
 // Only the validated sports key can reach the existing data bucket.
 let body
 if(env.PACKAGES){
  try{
   const file=await env.PACKAGES.get(key+'.json',{onlyIf:{uploadedAfter:new Date(Date.now()-ttl*1000)}})
   if(file?.body&&file.size<10000000){
    const raw=await file.text(),data=JSON.parse(raw)
    if(data.meta?.sport===key.split('/')[0]||key.startsWith('lottery/')&&data.schema==='lottery')body=raw
   }
  }catch{}
 }
 if(!body){
 const r=await fetch(url,{headers:{Accept:'application/json','User-Agent':'1GOM-Release-Verification/1.0'},redirect:'manual',signal:AbortSignal.timeout(5800),cf:{cacheEverything:true,cacheTtlByStatus:{'200-299':ttl,'404':60,'500-599':0}}})
 if(!r.ok||Number(r.headers.get('Content-Length'))>10000000)throw Error('feed')
 body=await r.text()
 }
 if(body.length>10000000||body[0]!=='{')throw Error('body')
 if(body.length<1300000){
  if(cache.size>=12)cache.delete(cache.keys().next().value)
  cache.set(key,{body,until:Date.now()+Math.min(ttl,30)*1000})
 }
 return body
 })().finally(()=>pending.delete(key)))
 return pending.get(key)
}
export const FEED={async fetch(input){
 const key=new URL(input).pathname.slice(1,-5)
 try{return new Response(await source(key),{headers:{'X-Source':'API','Content-Type':'application/json'}})}
 catch{return new Response(null,{status:503})}
}}
async function load(key){return decode(key,JSON.parse(await source(key)))}
const score=m=>[m.gh,m.ga].every(Number.isInteger)?m.gh+' – '+m.ga:m.tm
const link=(p,t)=>'<a href="'+esc(p)+'">'+esc(t)+'</a>'
const row=(...a)=>'<tr>'+a.map(v=>'<td>'+v+'</td>').join('')+'</tr>'
const table=rows=>rows.length?'<div style="overflow:auto"><table style="width:100%;font:inherit"><tbody>'+rows.join('')+'</tbody></table></div>':'<p>Chưa có dữ liệu phù hợp.</p>'
const seasons=async()=>{
 const j=JSON.parse(await source('football/leagues'))
 if(j.meta?.type!=='leagues'||j._l?.[6]!=='season')throw Error('season')
 return j.d
}
export async function resolve(st,route,u,t){
 const root='/'+st+'/',[base,item='',last='']=route.split('/')
 const dmy=item.match(/^ngay-(\d\d)-(\d\d)-(\d{4})$/)
 const d=u.searchParams.get('ngay')||u.searchParams.get('date')||(validDate(item)?item:dmy?dmy[3]+'-'+dmy[2]+'-'+dmy[1]:today())
 if(!validDate(d))throw Error('date')
 const day=d.replaceAll('-','')
 const data=(j,title,body)=>({title,body,stamp:j.meta?.updated_at||j.updated_at||d})
 const paths=[...t.dynamic,...Object.keys(t.paths)]
 const matchPath=paths.find(x=>/^(tran-dau|chi-tiet-tran|match|thong-tin-tran|dien-bien-tran)(-1gom)?$/.test(x))||'tran-dau'
 if(isMarket(base))return market(source,base,item,d,root,matchPath,t)
 const matches=games=>table(games.map(m=>row(esc(m.dt),link(root+matchPath+'/'+m.lg+'-'+m.id+'-'+slug(m.home+' vs '+m.away)+'/',m.home+' – '+m.away),esc(score(m)),esc(m.sts))))
 if(/^(xo-so|xsmb|xsmn|xsmt|ket-qua-xo-so|vietlott)/.test(base)){
  if(base==='vietlott'){
   const code=item.replaceAll('-',''),ky=last.match(/^ky-(\d{4,9})$/)?.[1]
   if(last&&!ky)return
   const key='lottery/vietlott/'+code+(ky?'/'+ky:'')
   const j=JSON.parse(await source(key))
   if(j.schema!=='lottery'||j.id!==(ky||code)||ky&&j.items[0]?.r!==code)throw Error('lottery')
   const items=last?j.items.filter(x=>String(x.ky)===last.replace(/^ky-/,'')):j.items.slice(0,20)
   return data(j,j.name||item,table(items.map(x=>row(esc(x.d),esc(x.ky),esc(x.numbers?.join(' ')||Object.entries(x.pr||{}).map(([k,v])=>k+' '+v.join(' ')).join(' · '))))))
  }
  const region=(base+'-'+item).match(/mien-(bac|nam|trung)|xs(mb|mn|mt)/)
  const rg=region?.[2]||({bac:'mb',nam:'mn',trung:'mt'})[region?.[1]]
  let j,x
  const when=last||item
  const week=when.match(/^xs(?:mb|mt|mn)-(thu-[2-7]|chu-nhat)$/)?.[1]
  const weekday=week&&['mon','tue','wed','thu','fri','sat','sun'][week==='chu-nhat'?6:Number(week.slice(-1))-2]
  const dayPart=when.match(/^ngay-(\d\d)-(\d\d)-(\d{4})$/)
  const selected=dayPart?dayPart[3]+'-'+dayPart[2]+'-'+dayPart[1]:d
  const find=rows=>weekday?rows.find(x=>x.w===weekday):dayPart||u.search||validDate(when)?rows.find(x=>x.d===selected):rows[0]
  if(rg){
   j=await load('lottery/region/'+rg)
   x=find(j.items)
  }else{
   const province=base==='xo-so'?item:base.replace(/^xo-so-/,'')
   if(!/^[a-z-]{3,30}$/.test(province))return
   j=JSON.parse(await source('lottery/province/'+province))
   if(j.schema!=='lottery'||j.type!=='province'||j.id!==province)return
   const draw=find(j.items)
   if(draw)x={d:draw.d,pr:draw.g,draw_i:province}
  }
  if(!x)return
  return data(j,'Xổ số '+(rg||j.id).toUpperCase()+' · '+x.d,(x.ps||[{g:x.pr,i:x.draw_i}]).map(p=>'<h3>'+esc(p.i)+'</h3>'+table(Object.entries(p.g).map(([k,v])=>row(esc(k.toUpperCase()),esc(v.join(' · ')))))).join(''))
 }
 if(t.profile==='esports'&&!/^(xo-so|giai-dau|bang-xep-hang|tran-dau-1gom)/.test(base)){
  const date=/^\d{8}-/.test(item)?item.slice(0,8):day
  const j=await load('esports/'+date)
  const game=({'029':'dota-2','057':'cs-go','213':'league-of-legends','243':'valorant','262':'mlbb','043':'league-of-legends','259':'league-of-legends'})[st]
  const gameId=item.match(/^\d{8}-(\d+)/)?.[1]
  const games=esport(j).filter(x=>(!game||x.game===game)&&(!gameId||String(x.id)===gameId)&&(st!=='043'||/\bLPL\b/i.test(x.meta))&&(st!=='259'||/\bLCK\b/i.test(x.meta)))
  if(!games.length)return
  return data(j,gameId?'Chi tiết trận Esports':'Esports · '+d,table(games.map(x=>row(esc(x.meta),link(root+'tran/'+date+'-'+x.id+'-esports/',x.title),esc(x.state)))))
 }
 if(['sports','vietlott','lottery_results','lottery_statistics'].includes(t.profile))return
 if(/tran|match|^soi-keo$/.test(base)&&item){
  const ids=item.match(/(?:^|-)(\d{1,6})-(\d{5,10})(?:-|$)/)
  let league=ids?.[1],id=ids?.[2]
  if(!ids){
   id=item.match(/(?:^|-)(\d{6,10})(?:-|$)/)?.[1]
   if(!id)return
   const f=await load('football/fixtures/'+day)
   league=f.games.find(x=>String(x.id)===id)?.lg
  }
  if(!league)return
  const j=await load('football/match/'+league+'/'+id),m=j.games[0]
  if(st==='336'&&![m.h,m.a].includes(42)||st==='147'&&+league!==39)return
  return data(j,m.home+' – '+m.away,'<h2>'+esc(score(m))+'</h2><p>'+[m.dt,m.tm,m.sts,m.rd,m.rf].filter(Boolean).map(esc).join(' · ')+'</p>'+link(root+'giai-dau/'+league+'-giai/','Giải đấu')+' · '+link(root+'cau-lac-bo/'+league+'-'+m.h+'-doi/',m.home)+' · '+link(root+'cau-lac-bo/'+league+'-'+m.a+'-doi/',m.away))
 }
 if(item&&/giai|bxh|bang-xep|bang-diem|thu-hang|vi-tri|cau-lac-bo|^doi(-bong)?$|club|^team$/.test(base)){
  const team=/cau-lac-bo|^doi(-bong)?$|club|^team$/.test(base)
  const nums=item.match(/\b\d+\b/g)||[]
  const leagues=await seasons()
  const lg=leagues.find(x=>nums.length?x[0]===+nums[0]:[slug(x[1]),slug(x[8]),competitions[x[0]]?.[0].replace(/-\d+$/,'')].includes(item))
  if(!lg||team&&!nums[1]||st==='147'&&lg[0]!==39)return
  const year=lg[6],id=lg[0]
  if(/bxh|bang-xep|bang-diem|thu-hang|vi-tri/.test(base)){
   const j=await load('football/standings/'+id),groups=j.seasons[year]
   if(!groups)return
   return data(j,'Bảng xếp hạng · '+(lg[8]||lg[1])+' '+year,badge('leagues',id,36)+groups.map(g=>table([row('#','CLB','Trận','HS','Điểm'),...g.map(r=>row(esc(r[0]),badge('teams',r[1],24)+link(root+'cau-lac-bo/'+id+'-'+r[1]+'-doi/',j.teams[r[1]][1]),esc(r[2]),esc(r[8]),esc(r[9])))] )).join(''))
  }
  const j=await load('football/leagues/'+id+'/'+year)
  const games=team?j.games.filter(m=>[m.h,m.a].includes(+nums[1])):j.games
  if(!games.length)return
  return data(j,(team?j.teams[nums[1]][1]:lg[8]||lg[1])+' · '+year,badge('leagues',id,32)+(team?badge('teams',nums[1],32):'')+matches(games))
 }
 if(/^(lich-|ket-qua|ty-so|truc-tiep-bong-da)/.test(base)&&!['football_club','football_league','football_national'].includes(t.profile)&&(!item||validDate(item))){
  const j=await load('football/fixtures/'+day)
  const games=base.startsWith('ket-qua')?j.games.filter(m=>['FT','AET','PEN'].includes(m.sts)):j.games
  return data(j,(t.paths[base]||'Bóng đá')+' · '+d,matches(games))
 }
}
