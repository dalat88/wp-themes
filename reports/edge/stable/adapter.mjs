import {seasonView,windowData,roundSlug,calendarYears,sites,routeView,leagueId,event,esportsData,sportData,lottoCode,lottery,filterLinks} from './shared.mjs'
import routing from './contracts.json' with {type:'json'}
import fixtureIndex from './fixture-index.json' with {type:'json'}
import {detail,schedule,fixtureList} from './detail.mjs'
import {env} from 'cloudflare:workers'
import {market,isMarket,badge,leagueLogo,teamLogo} from './market.mjs'
import {decode,esport,competitions} from './pilot.mjs'
const pending=new Map(),cache=new Map()
const esc=x=>String(x??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const today=()=>new Date(Date.now()+25200000).toISOString().slice(0,10)
const validDate=x=>/^\d{4}-\d\d-\d\d$/.test(x)&&Number.isFinite(Date.parse(x))&&new Date(x).toISOString().slice(0,10)===x
const slug=s=>String(s).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replaceAll('đ','d').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')
const contract=/^(sports\/\d{8}|football\/(live|video\/(all|livestream)|leagues|odds\/(live|\d{8})|fixtures\/\d{8}|match\/\d{1,6}\/\d{5,10}|leagues\/\d{1,6}\/20\d\d|standings\/\d{1,6})|esports\/\d{8}|lottery\/(province\/[a-z-]{3,30}|region\/(mb|mn|mt)|vietlott\/(keno|mega645|power655|lotto535|max3d|max3dpro|bingo18)(?:\/\d{4,9})?))$/
export async function source(key){
 if(!contract.test(key))throw Error('contract')
 const hit=cache.get(key)
 if(hit&&hit.until>Date.now())return hit.body
 if(!pending.has(key))pending.set(key,(async()=>{
 const url='https://api.383.im/'+key+'.json'
 const ttl=key.endsWith('live')||key.includes('/video/')?15:/fixtures|odds|match|esports|lottery/.test(key)?45:300
 // Only the validated sports key can reach the existing data bucket.
 let body
 if(env.PACKAGES){
  try{
   const file=await env.PACKAGES.get(key+'.json',{onlyIf:{uploadedAfter:new Date(Date.now()-ttl*1000)}})
   if(file?.body&&file.size<10000000){
    const raw=await file.text(),data=JSON.parse(raw)
    if(key.startsWith('sports/')&&data.s==='sports'||key.startsWith('football/video/')&&data.schema==='livestream'||data.meta?.sport===key.split('/')[0]||key.startsWith('lottery/')&&['lottery','lottery_province_v1'].includes(data.schema))body=raw
   }
  }catch{}
 }
 if(!body){
 const r=await fetch(url,{headers:{Accept:'application/json','User-Agent':'1GOM-Release-Verification/1.0'},redirect:'manual',signal:AbortSignal.timeout(5800),cf:{cacheEverything:true,cacheTtlByStatus:{'200-299':ttl,'404':60,'500-599':0}}})
 if(!r.ok||Number(r.headers.get('Content-Length'))>10000000)throw Error('feed')
 body=await r.text()
 }
 if(body.length>10000000||body[0]!=='{')throw Error('body')
 const checked=JSON.parse(body)
 if(!checked||checked.error||Array.isArray(checked))throw Error('invalid feed')
 if(body.length<1300000){
  if(cache.size>=12)cache.delete(cache.keys().next().value)
  cache.set(key,{body,fallbackUntil:Date.now()+ttl*1000,until:Date.now()+Math.min(ttl,30)*1000})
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
const isFresh=j=>Number.isFinite(j.meta?.updated_ts)&&Math.abs(Date.now()-j.meta.updated_ts*1000)<180000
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
 const view=routeView(st,base),scope=sites[st]
 const matchPath=Object.keys(scope.views).find(k=>scope.views[k]==='match')||paths.find(x=>/^(tran-dau|chi-tiet-tran|match|thong-tin-tran|dien-bien-tran)(-1gom)?$/.test(x))||'tran-dau'
 if(view==='stream'&&item&&!validDate(item)){
  const info=await event(source,item)
  if(info||base!=='truc-tiep-bong-da'||!fixtureIndex[item.split('-').at(-1)])return info
  return resolve(st,'tran-dau/'+item+'/',u,t)
 }
 const seasonal=['043','213','243','259'].includes(st)
 const archive=()=>seasonView(st,view,d,()=>env.SITE.fetch('https://local/es-season-'+st+'.json').then(r=>r.json()),key=>source(key).then(JSON.parse)).catch(()=>null)
 if(seasonal&&!item&&['es-results','es-leagues','es-teams'].includes(view)&&!u.searchParams.has('league')){
  const result=await archive()
  if(result)return result
 }
 if(['es-results','es-leagues','es-teams','sport-stats'].includes(view)&&!item)
  return windowData(st,view,d,key=>source(key).then(JSON.parse),u.searchParams.get('league'))
 if(view==='es-match'||view==='es-day'||t.profile==='esports'&&base==='esports'){
  const pair=item.match(/^(\d{8})-(\d{4,12})(?:-|$)/)
  if(item&&!validDate(item)&&!pair)return
  const ymd=pair?.[1]||day
  if(!validDate(ymd.replace(/(....)(..)(..)/,'$1-$2-$3')))return
  const j=await load('esports/'+ymd)
  return esportsData(st,j,pair?.[2],ymd)||(!item&&seasonal&&view==='es-day'?await archive():undefined)
 }
 if(view==='sport-day'||view==='sport-wait'||t.profile==='sports'&&!(st==='274'&&['fixtures','results'].includes(view))&&/^(lich-thi-dau|ket-qua|ty-so)/.test(base)){
  if(item&&!validDate(item))return
  const readDay=key=>source('sports/'+key).then(JSON.parse).catch(()=>null)
  const renderDay=async key=>{
   const iso=key.slice(0,4)+'-'+key.slice(4,6)+'-'+key.slice(6)
   const prev=new Date(Date.parse(iso)-86400000).toISOString().slice(0,10).replaceAll('-','')
   const [current,prior,football]=await Promise.all([readDay(key),readDay(prev),scope.sports?.includes('football')?load('football/fixtures/'+key).catch(()=>null):null])
   if(!current||current.s!=='sports'||current.ymd!==key)return
   return sportData(st,current,key,u.searchParams.get('league'),prior?.ymd===prev&&prior.s==='sports'?prior:null,base,football,matchPath)
  }
  const selected=await renderDay(day)
  if(selected||item||u.search||!['ket-qua','da-xong'].includes(base))return selected
  return renderDay(new Date(Date.parse(d)-86400000).toISOString().slice(0,10).replaceAll('-',''))
 }
 if(view==='vl-stats'&&item){
  const code=lottoCode(item)
  if(!code)return
  const j=JSON.parse(await source('lottery/vietlott/'+code))
  if(j.schema!=='lottery'||j.id!==code)return
  const counts=new Map(),list=j.items.slice(0,30)
  for(const x of list)for(const n of x.numbers||Object.values(x.pr||{}).flat()){
   if(/^\d+$/.test(String(n)))counts.set(n,(counts.get(n)||0)+1)
  }
  if(counts.size)return data(j,'Tần suất '+code.toUpperCase(),'<p>'+list.length+' kỳ trong nguồn</p>'+table([...counts].sort().map(([n,k])=>row(esc(n),k))))
  return
 }
 if(['vl-game','vl-list'].includes(view)||base==='vietlott'||item==='vietlott'){
  const chain=route.split('/').filter(Boolean)
  const code=chain.map(lottoCode).find(Boolean),ky=chain.at(-1)?.match(/^ky-(\d{4,9})$/)?.[1]
  if(!code&&chain.at(-1)==='vietlott'){
   const parts=await Promise.all(['mega645','power655'].map(k=>lottery(source,k)))
   if(parts.every(Boolean))return {stamp:parts[0].stamp,title:'Vietlott',body:parts.map(x=>'<h2>'+esc(x.title)+'</h2>'+x.body).join(''),origin:'DRAW'}
  }
  if(!code||chain.some(x=>x.startsWith('ky-'))&&!ky)return
  return lottery(source,code,ky)
 }
 if((view==='lotstats'||view==='lot-stats'||base==='thong-ke-xo-so'||base==='thong-ke'&&t.profile.startsWith('lottery'))&&item&&/^[a-z-]{3,30}$/.test(item)){
  const kind=item.match(/^(tong|dau-duoi|chan-le|lo-gan|giai-dac-biet|lo-roi|tan-suat)-/)?.[1]
  const area=kind?item.slice(kind.length+1):item
  const rg=({'mien-bac':'mb','mien-trung':'mt','mien-nam':'mn'})[area]
  const j=JSON.parse(await source('lottery/'+(rg?'region/'+rg:'province/'+area)))
  if(j.id!==(rg||area)||!j.items?.length)return
  const count=new Map(),list=j.items.slice(0,30),lines=[]
  let prev
  for(const [i,draw] of list.entries()){
   const numbers=[]
   for(const obj of draw.ps||[{g:draw.pr||draw.g}])for(const [level,values] of Object.entries(obj.g||{})){
    if(kind==='giai-dac-biet'&&level!=='db')continue
    for(const n of values)if(/^\d{2,}$/.test(String(n)))numbers.push(String(n))
   }
   const pairs=numbers.map(n=>n.slice(-2))
   if(kind==='giai-dac-biet'){if(numbers.length)lines.push(row(esc(draw.d),numbers.join(' · ')));continue}
   if(kind==='lo-roi'){
    const both=prev?.filter(k=>pairs.includes(k))
    if(both?.length)lines.push(row(esc(list[i-1].d)+' / '+esc(draw.d),[...new Set(both)].join(' · ')))
    prev=pairs;continue
   }
   for(const k of pairs){
    if(kind==='lo-gan'){if(!count.has(k))count.set(k,i);continue}
    const keys=kind==='tong'?[(+k[0]+ +k[1])%10]:kind==='dau-duoi'?['Đầu '+k[0],'Đuôi '+k[1]]:kind==='chan-le'?[+k%2?'Lẻ':'Chẵn']:[k]
    for(const key of keys)count.set(key,(count.get(key)||0)+1)
   }
  }
  const label=({'tong':'Tổng hai số cuối theo hàng đơn vị','dau-duoi':'Đầu đuôi','chan-le':'Chẵn lẻ','lo-gan':'Số kỳ từ lần xuất hiện gần nhất','giai-dac-biet':'Giải đặc biệt','lo-roi':'Số lặp hai kỳ liên tiếp'})[kind]||'Tần suất hai số cuối'
  if(count.size||lines.length)return data(j,label+' · '+area,'<p>'+list.length+' kỳ gần nhất trong nguồn</p>'+table(lines.length?lines:[...count].sort().map(([k,n])=>row(esc(k),n))))
  return
 }
 if(view==='lottery'&&item&&base!=='xo-so')return resolve(st,'xo-so/'+item+'/',u,t)
 if(view==='lot-province'&&item&&base!=='xo-so'&&/^[a-z-]{3,30}$/.test(item))return resolve(st,'xo-so/'+item+'/',u,t)
 if(view==='lot-region'&&!base.startsWith('xo-so')&&!base.startsWith('xs')&&/mien-(bac|nam|trung)/.test(base))return resolve(st,'xo-so-mien-'+base.split('mien-')[1]+'/'+item+'/',u,t)
 if((view==='lot-day'||!item&&['lottery','lot-province'].includes(view))&&(!item||validDate(item))){
  const draws=await Promise.all(['mb','mt','mn'].map(async key=>{
   try{const j=await load('lottery/region/'+key),x=j.items.find(x=>x.d===d)||(!item&&!u.search?j.items[0]:null)
    if(x)return '<h2>'+esc(key.toUpperCase()+' · '+x.d)+'</h2>'+(x.ps||[{g:x.pr,i:x.draw_i}]).map(p=>'<h2>'+esc(p.i)+'</h2>'+table(Object.entries(p.g).map(([k,v])=>row(esc(k),esc(v.join(' ')))))).join('')
   }catch{}
  }))
  if(draws.some(Boolean))return {title:'Xổ số '+(!item&&!u.search?'theo kỳ gần nhất':d),stamp:!item&&!u.search?'Ngày ghi tại từng miền':d,body:draws.join(''),origin:'LOTTERY'}
  return
 }
 if(st==='074'&&base==='lich-v-league'&&(!item||/^vong-\d+$/.test(item))){
  const lg=(await seasons()).find(x=>x[0]===340)
  if(lg)return schedule(await load('football/leagues/340/'+lg[6]),u,item,root)
 }
 if(isMarket(base))return market(source,base,item,d,root,matchPath,t)
 if((view==='live'||base==='ty-so-truc-tiep')&&!item&&!scope.team&&!scope.league&&(!['sports','esports'].includes(t.profile)||st==='225'&&base==='ty-so-1gom')){
  const j=await load('football/fixtures/'+day)
  let fresh
  if(d===today())try{const r=await load('football/live');if(isFresh(r)&&r.meta.updated_ts>=j.meta.updated_ts)fresh=r}catch{}
  if(fresh){
   const byId=new Map(j.games.map(m=>[m.id,m]))
   for(const x of fresh.games)byId.set(x.id,x)
   j.games=[...byId.values()];j.leagues={...j.leagues,...fresh.leagues};j.teams={...j.teams,...fresh.teams};j.meta=fresh.meta
  }
  const live=j.games.filter(m=>['1H','2H','HT','ET','BT','P','LIVE'].includes(m.sts))
  const other=j.games.filter(m=>!live.includes(m))
  const block=(title,list)=>list.length?'<h2>'+title+' ('+list.length+')</h2>'+fixtureList(j,list,root,matchPath):''
  const html=block('Đang đá lúc ghi nhận',live)||'<p>Không có trận đang đá trong bản ghi này.</p>'
  return data(j,'Tỷ số · '+d,'<p>Cập nhật '+esc(j.meta.updated_at)+'</p>'+html+block('Các trận khác trong ngày',other))
 }
 const matches=(games,j)=>table(games.map(m=>row(esc(m.dt),leagueLogo(j,m.lg)+teamLogo(j,m.h)+link(root+matchPath+'/'+m.lg+'-'+m.id+'-'+slug(m.home+' vs '+m.away)+'/',m.home+' – '+m.away)+teamLogo(j,m.a),esc(score(m)),esc(m.sts))))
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
   if(!['lottery','lottery_province_v1'].includes(j.schema)||j.type!=='province'||j.id!==province)return
   const draw=find(j.items)
   if(draw)x={d:draw.d,pr:draw.g,draw_i:province}
  }
  if(!x)return
  return data(j,'Xổ số '+(rg||j.id).toUpperCase()+' · '+x.d,(x.ps||[{g:x.pr,i:x.draw_i}]).map(p=>'<h3>'+esc(p.i)+'</h3>'+table(Object.entries(p.g).map(([k,v])=>row(esc(k.toUpperCase()),esc(v.join(' · ')))))).join(''))
 }
 if(!(st==='056'&&['fixtures','results'].includes(view))&&['sports','vietlott','lottery_results','lottery_statistics'].includes(t.profile)&&!['match','league','leagues','standings','team'].includes(view)&&st!=='274')return
 if((view==='match'||!view&&/tran|match|^soi-keo$/.test(base))&&item){
  const id=item.match(/(?:^|-)(\d{6,10})(?:-|$)/)?.[1]
  if(!id)return
  const pair=item.match(/^(\d{1,6})-(\d{6,10})(?:-|$)/)
  const ref=fixtureIndex[id]
  if(pair&&ref&&+pair[1]!==ref[0])return
  let league=ref?.[0]||Number(pair?.[1])
  let known
  if(!league){
   for(const path of ['football/live','football/fixtures/'+day]){
    try{
     const listing=await load(path)
     if(path==='football/live'&&!isFresh(listing))continue
     const match=listing.games.find(x=>String(x.id)===id)
     if(!match)continue
     league=match.lg
     if(path.includes('/fixtures/'))known=listing
     break
    }catch{}
   }
  }
  const linked=scope.linkedGames?.includes(id)
  if(!league||!linked&&scope.league&&league!==scope.league)return
  const verify=m=>m&&m.id===+id&&m.lg===league&&(!ref||m.h===ref[1]&&m.a===ref[2])&&(linked||!scope.team||[m.h,m.a].includes(scope.team))
  const detailKey='football/match/'+league+'/'+id
  const render=(j,m,origin)=>({...data(j,m.home+' – '+m.away,detail(j,m,root,origin)),origin})
  try{
   const j=await load(detailKey),m=j.games[0]
   if(verify(m))return render(j,m,'MATCH')
  }catch{}
  const keys=[]
  if(!ref?.[3]||ref[3]===today().replaceAll('-',''))keys.push('football/live')
  if(ref?.[3]||!ref)keys.push('football/fixtures/'+(ref?.[3]||day))
  if(ref?.[4])keys.push('football/leagues/'+league+'/'+ref[4])
  for(const key of keys){
   try{
    const feed=key.includes('/fixtures/')&&known||await load(key),m=feed.games.find(verify)
    if(key==='football/live'&&!isFresh(feed))continue
    if(!m)continue
    const lg=feed.leagues?.[league]||[league,feed.meta.name||'Giải '+league,null,null,null,feed.meta.name_vi]
    return render({...feed,league:lg},m,key==='football/live'?'LIVE':key.startsWith('football/fixtures/')?'FIXTURES':'SEASON')
   }catch{}
  }
  const saved=cache.get(detailKey)
  if(saved?.fallbackUntil>Date.now()){
   try{
    const j=decode(detailKey,JSON.parse(saved.body)),m=j.games[0]
    if(verify(m))return render(j,m,'CACHE')
   }catch{}
  }
  return
 }
 if(['club-next','club-done','club-table'].includes(view)&&scope.team&&!item){
  const list=await seasons()
  const panels=[],seen=new Set(),stamps=[],failed=[]
  let club=''
  for(const pair of scope.leagues){
   const [id,season]=Array.isArray(pair)?pair:[pair,list.find(l=>l[0]===pair)?.[6]]
   try{
    const j=await load('football/leagues/'+id+'/'+season)
    if(view==='club-table'){
     const g=j.standings?.find(g=>g.some(row=>row[1]===scope.team))
     if(g)return data(j,j.meta.name,table(g.map(r=>row(esc(r[0]),esc(j.teams[r[1]]?.[1]),esc(r[9])))))
     continue
    }
    const list=j.games.filter(m=>[m.h,m.a].includes(scope.team)&&(view==='club-done'?['FT','AET','PEN']:['NS','TBD']).includes(m.sts))
    const unique=list.filter(m=>!seen.has(m.id)&&seen.add(m.id))
    if(unique.length){
     club=j.teams[scope.team][1]
     panels.push('<h2>'+esc(j.meta.name_vi||j.meta.name||id)+' · '+season+'</h2>'+matches(unique,j))
     stamps.push(j.meta.updated_at)
    }
   }catch{
    failed.push(id)
    const cupDay=st==='139'&&id===66?['20261220',1653661]:st==='220'&&id===547?['20261223',1643514]:null
    if(cupDay&&season===2026&&view==='club-done'){
     const daily=await load('football/fixtures/'+cupDay[0]).catch(()=>null)
     const game=daily?.games.find(m=>m.id===cupDay[1]&&m.lg===id&&m.ss===season&&m.sts==='FT'&&m.dt.replaceAll('-','')===cupDay[0]&&[m.h,m.a].includes(scope.team))
     if(game&&!seen.has(game.id)){
      seen.add(game.id)
      club=daily.teams[scope.team][1]
      panels.push('<h2>'+esc(daily.leagues[id]?.[1]||id)+' · '+season+'</h2>'+matches([game],daily))
      stamps.push(daily.meta.updated_at)
     }
    }
   }
  }
  if(panels.length)return {title:club,stamp:stamps.sort()[0],body:panels.join('')+(failed.length?'<p>Chưa đủ dữ liệu cả mùa giải '+failed.map(esc).join(', ')+'</p>':'')}
  return
 }
 if(['league','leagues','standings','scorers','player','players','team','teams','rounds','form','stats','records'].includes(view)&&(item||scope.league||view==='rounds'&&scope.roundLeague)){
  const team=view==='team',tableView=view==='standings'
  const pair=item.match(/^(\d+)-(\d+)(?:-|$)/),round=item.match(/^vong-(\d+)$/)
  const list=await seasons()
  const lg=view==='rounds'?list.find(l=>l[0]===scope.roundLeague):!item&&scope.league?list.find(l=>l[0]===scope.league):leagueId(st,item,list,view,routing.aliases)
  if(!lg||team&&!pair||scope.league&&lg[0]!==scope.league&&!item)return
  const id=lg[0],name=lg[8]||lg[1]
  let year=lg[6]
  const standings=(j,groups)=>data(j,'Bảng xếp hạng · '+name+' '+year,badge('leagues',id,36)+groups.map(g=>table([row('#','CLB','Trận','HS','Điểm'),...g.map(r=>row(esc(r[0]),badge('teams',r[1],24)+link(root+'cau-lac-bo/'+id+'-'+r[1]+'-doi/',j.teams[r[1]]?.[1]||r[1]),esc(r[2]),esc(r[8]),esc(r[9])))] )).join(''))
  let previous
  if(tableView)try{
   const j=await load('football/standings/'+id),groups=j.seasons[year]
   if(groups?.some(g=>g.length))return standings(j,groups)
   const last=Object.keys(j.seasons).filter(k=>/^20\d\d$/.test(k)&&+k<year&&j.seasons[k]?.some(g=>g.length)).sort().pop()
   if(last)previous=()=>{
    year=+last
    const result=standings(j,j.seasons[last])
    return {...result,origin:'ARCHIVE',season:year,provider:'football/standings/'+id,title:'Mùa đã lưu · '+result.title}
   }
  }catch{}
  let j
  for(const season of calendarYears(lg)){
   try{
    const current=await load('football/leagues/'+id+'/'+season)
    if(!current.games?.length&&!current.standings?.length)continue
    j=current;year=season;break
   }catch{}
  }
  if(tableView)return j?.standings?.some(g=>g.length)?standings(j,j.standings):previous?.()
  if(!j)return
  if(['player','players','scorers'].includes(view)){
   const players=j.topscorers?.filter(r=>view!=='player'||pair&&+pair[2]===r[0])
   if(!players?.length||j.schema.topscorers[12]!=='goals')return
   return data(j,name+' · '+year,table([row('Cầu thủ','Đội','Bàn','Kiến tạo'),...players.map(r=>row(...[r[1],r[8],r[12],r[13]].map(esc)))]))
  }
  if(view==='teams'){
   const ids=new Set(j.games.flatMap(m=>[m.h,m.a]))
   if(!ids.size)return
   return data(j,name,table([...ids].map(t=>row(badge('teams',t),esc(j.teams[t][1])))))
  }
  if(view==='form'){
   const rows=j.standings?.flat().filter(r=>r[10])
   if(!rows?.length)return
   return data(j,name+' · Phong độ',table(rows.map(r=>row(esc(j.teams[r[1]]?.[1]),esc(r[10])))))
  }
  const games=j.games.filter(m=>(!team||[m.h,m.a].includes(+pair[2]))&&(view!=='rounds'||!item||roundSlug(m.rd)===item))
  if(!games.length)return
  if(view==='stats'||view==='records'){
   const done=games.filter(m=>Number.isInteger(m.gh)&&Number.isInteger(m.ga)&&['FT','AET','PEN','AWD','WO'].includes(m.sts))
   if(!done.length)return
   const goals=m=>m.gh+m.ga,high=Math.max(...done.map(goals))
   return data(j,name+' · '+year,table([row('Trận đã kết thúc',done.length),row('Tổng bàn thắng',done.reduce((x,m)=>x+goals(m),0))])+'<h2>Trận nhiều bàn nhất</h2>'+matches(done.filter(m=>goals(m)===high),j))
  }
  return data(j,(team?j.teams[pair[2]][1]:name)+' · '+year,badge('leagues',id,32)+(team?badge('teams',pair[2],32):'')+matches(games,j))
 }
 if((['fixtures','results'].includes(view)||!view&&/^(lich-thi-dau|ket-qua-bong-da|ket-qua|ty-so)/.test(base))&&!scope.team&&!scope.league&&(!item||validDate(item))){
  const j=await load('football/fixtures/'+day)
  const all=(view==='results'||base.startsWith('ket-qua'))?j.games.filter(m=>['FT','AET','PEN','AWD','WO'].includes(m.sts)):j.games
  // Match the WP results landing page. An explicit selection must never change days.
  if(view==='results'&&!all.length&&!item&&!['league','date','ngay'].some(k=>u.searchParams.has(k))){
   const prior=new URL(u)
   prior.searchParams.set('ngay',new Date(Date.parse(d)-86400000).toISOString().slice(0,10))
   try{
    const recent=await resolve(st,route,prior,t)
    if(recent?.body?.includes('fixture-link'))return recent
   }catch{}
  }
  const filter=u.searchParams.get('league')
  const games=all.filter(m=>!filter||String(m.lg)===filter)
  if(!games.length)return data(j,(t.paths[base]||'Bóng đá')+' · '+d,'<p>'+(all.length?'Không có trận thuộc bộ lọc đã chọn.':j.games.length?'Chưa có trận kết thúc trong ngày đã chọn.':'Nguồn chưa ghi nhận trận trong ngày đã chọn.')+'</p>')
  return data(j,(t.paths[base]||'Bóng đá')+' · '+d,filterLinks(all.map(m=>({...m,lgName:j.leagues[m.lg]?.[5]||j.leagues[m.lg]?.[1]})),root,base+'/',d)+fixtureList(j,games,root,matchPath))
 }
}
