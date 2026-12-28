import {routeView,sites as contracts} from './shared.mjs'
import videos from './videos.json' with {type:'json'}
import {isMarket} from './market.mjs'
import packages from './packages.json' with {type:'json'}
import bundles from './bundles.json' with {type:'json'}
import sites from './routes.json' with {type:'json'}
import bar from './bar.mjs'
import pilot from './pilot.mjs'
import {resolve,FEED,source} from './adapter.mjs'
import {scores} from './scores.mjs'
const esc=x=>String(x).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const headers={'X-Robots-Tag':'noindex,nofollow,noarchive','X-Content-Type-Options':'nosniff','Cache-Control':'no-store','Referrer-Policy':'no-referrer','Content-Type':'text/html; charset=utf-8','Content-Security-Policy':"frame-ancestors 'self'; object-src 'none'; base-uri 'self'"}
const page=(body,status=200,mode='TOOLBAR')=>new Response(body,{status,headers:{...headers,'X-Demo-Mode':mode}})
const types={css:'text/css',js:'application/javascript',svg:'image/svg+xml',jpg:'image/jpeg',jpeg:'image/jpeg',woff:'font/woff',woff2:'font/woff2',webp:'image/webp',png:'image/png',ico:'image/x-icon',gif:'image/gif',ttf:'font/ttf'}
async function read(env,path){
 const entry=bundles.entries[path]
 if(!entry)return page(null,404)
 const [part,offset,length]=entry
 const asset=path.startsWith('/assets/')
 const response=await env.SITE.fetch('https://demo.1gom.dev/parts/'+bundles.parts[part]+'.bin',{headers:{Range:'bytes='+offset+'-'+(offset+length-1)}})
 if(!response.ok)return page(null,503)
 const body=response.status===206?response.body:new Response((await response.arrayBuffer()).slice(offset,offset+length)).body
 if(asset)return new Response(body,{headers:{...headers,'Content-Type':types[path.split('.').pop()]||'application/octet-stream','Cache-Control':env.STAGE==='review'?'private,no-store':'public,max-age=31536000,immutable'}})
 const html=page(body.pipeThrough(new DecompressionStream('gzip')),200,'STATIC')
 const ids=videos.index[path]
 if(!ids)return html
 let pos=0
 return new HTMLRewriter().on('img[src="data:,"]',{element(el){
  const id=ids[pos++]
  if(!id||!videos.ready[id])return
  el.removeAttribute('srcset')
  el.setAttribute('src','/video-covers/'+id+'.jpg')
  el.setAttribute('data-youtube',id)
  el.setAttribute('loading','lazy')
 }}).transform(html)
}
// Only live-player documents may create a media blob or demux in a worker.
// Keep the default, script, frame, and other fetch directives intact.
// Stream records use the same defaults and PC/mobile preference as WP Video.
function liveStreamsFromFeed(j,now) {
  if(j?.schema!=='livestream'||!Array.isArray(j.events)||!Number.isFinite(j.updated_at)||
     j.updated_at<now-300||j.updated_at>now+90)return []
  const events=[]
  const object=(ref,table,kind)=>({...j.object_defaults?.[kind],...(typeof ref==='object'?ref:j[table]?.[ref])})
  const url=ref=>{
    if(!Array.isArray(ref)||ref[0]!=='u'||j.hosts?.[ref[1]]!=='https://pzhgifbkllliv.vcdn.cloud')return ''
    if(typeof ref[2]!=='string'||!/^\/[a-z0-9_./@-]+\.m3u8(?:\?[^\s\\#]*)?$/i.test(ref[2])||ref[2].startsWith('//')||ref[2].includes('..'))return ''
    return j.hosts[ref[1]]+ref[2]
  }
  for(const raw of j.events) {
    const e={...j.defaults,...raw}
    if(!Number.isSafeInteger(e.ts)||!raw.id||!/^[a-z0-9_-]{1,64}$/i.test(String(raw.id))||!['LIVE','1H','2H','HT'].includes(e.st)||!Array.isArray(e.bl))continue
    const sport=j.types?.[e.ty],league=object(e.lg,'leagues','league').name
    const names=[e.tm?.h,e.tm?.a].map(x=>object(x,'teams','team').name)
    if(![sport,league,...names].every(x=>typeof x==='string'&&x.trim()))continue
    const sources=[]
    for(const entry of e.bl){
      if(!entry)continue
      const b={...j.commentators?.[entry.id],...entry}
      const u=url(b.pc)||url(b.mb)
      if(u&&!sources.some(x=>x.u===u))sources.push({n:String(b.name||'Live'),u})
    }
    if(sources.length)events.push({id:String(raw.id),sport,league,names,sources,ty:e.ty,ts:e.ts,code:e.st,goals:Array.isArray(e.sc?.ft)&&e.sc.ft.length===2&&e.sc.ft.every(Number.isInteger)?e.sc.ft:null,score:Array.isArray(e.sc?.ft)&&e.sc.ft.length===2&&e.sc.ft.every(Number.isInteger)?e.sc.ft.join(' - '):'vs'})
  }
  return events
}

// Executed before the existing deferred player. Keep its markup and controls.
function bindLiveStreams(events) {
  const labels={football:'Bóng đá',basketball:'Bóng rổ',tennis:'Quần vợt',volleyball:'Bóng chuyền',esports:'Esports',baseball:'Bóng chày',ice_hockey:'Khúc côn cầu',american_football:'Bóng bầu dục'}
  const hero=document.querySelector('.ck-hero [data-player] [data-match]')
  if(hero&&location.pathname==='/261/'){
    const section=hero.closest('.ck-hero')
    const queue=section.querySelector('[data-playlist]')
    const template=section.querySelector('.ck-pitem')
    const box=hero.closest('[data-player]')
    if(!queue||!template)return
    if(!events.length){
      for(const node of [hero,queue]){
        const data=JSON.parse(node.textContent)
        for(const m of [].concat(data))m.streams=[]
        node.textContent=JSON.stringify(data)
      }
      return
    }
    const matches=events.map(e=>{
      const stamp=new Date(e.ts*1000+25200000).toISOString()
      return {id:0,ts:e.ts,time:stamp.slice(11,16),date:stamp.slice(0,10),code:e.code,el:'',ex:'',
        gh:e.goals?.[0]??'',ga:e.goals?.[1]??'',league:e.league,llogo:'',round:'',
        home:{name:e.names[0],id:0,logo:''},away:{name:e.names[1],id:0,logo:''},
        eid:e.id,url:location.pathname+'#live-'+e.id,venue:'',sport:labels[e.sport]||e.sport,
        streams:e.sources.map(s=>({label:s.n,url:s.u,type:'hls',q:''}))}
    })
    const current=matches.find(m=>location.hash==='#live-'+m.eid)||matches[0]
    hero.textContent=JSON.stringify(current)
    queue.textContent=JSON.stringify(matches)
    box.dataset.eid=current.eid
    box.dataset.ty=String(events[matches.indexOf(current)].ty)
    section.querySelectorAll('.ck-scene-team img,.ck-hero-lg .ck-ph').forEach(el=>el.remove())
    for(const [selector,value] of [['[data-hn]',current.home.name],['[data-an]',current.away.name],['[data-hi-title]',current.home.name+' vs '+current.away.name],['[data-hi-league]',current.league],['.ck-scene-lg',current.league],['.ck-stat.ck-tv b',matches.length],['.ck-playlist-h span',matches.length+' trận']]){
      const el=section.querySelector(selector)
      if(el)el.textContent=value
    }
    const link=section.querySelector('[data-hi-link]')
    if(link)link.href=current.url
    template.parentElement.replaceChildren(...matches.map((m,i)=>{
      const el=template.cloneNode(true)
      el.classList.toggle('ck-on',m===current)
      el.dataset.play=String(i);el.dataset.eid=m.eid;el.href=m.url
      el.querySelectorAll('img').forEach(x=>x.remove())
      el.querySelectorAll('em').forEach((x,j)=>x.textContent=events[i].names[j])
      el.querySelector('small').textContent=m.streams[0].label
      return el
    }))
    return
  }
  const player=document.querySelector('[data-player][data-sources]')
  const list=document.querySelector('[data-stream-list]')||document.querySelector('a[data-stream-id]')?.parentElement
  if(!list)return
  const cards=Array.from(list.querySelectorAll('a[data-stream-id]'))
  if(!cards.length)return
  const slug=location.pathname.split('/').filter(Boolean)
  const item=slug[2]
  const selected=item?events.find(x=>item===x.id||item.endsWith('-'+x.id)):
    events.find(x=>location.hash==='#live-'+x.id)||events[0]
  const active=cards.find(x=>x.getAttribute('aria-current')==='page')||cards[0]
  const other=cards.find(x=>x!==active)||active
  const base=player?'/'+slug.slice(0,2).join('/')+'/':new URL(cards[0].href).pathname.split('/').slice(0,3).join('/')+'/'
  const update=(el,event)=>{
    el.dataset.sources=JSON.stringify(event.sources)
    el.dataset.sport=event.sport
    const pair=el.querySelector('em')?.parentElement
    if(pair){
      pair.querySelectorAll('img').forEach(img=>img.remove())
      pair.querySelectorAll('b').forEach((node,i)=>{if(i<2)node.textContent=event.names[i]})
    }
  }
  if(player&&selected){
    update(player,selected)
    const controls=player.querySelector('[data-player-sources]')
    const template=controls?.querySelector('button')
    if(template)controls.replaceChildren(...selected.sources.map((s,i)=>{
      const b=template.cloneNode(false);b.dataset.source=String(i);b.textContent=s.n;b.setAttribute('aria-pressed',String(!i));return b
    }))
  }else if(player){
    player.dataset.sources='[]'
    const message=player.querySelector('[data-player-msg]')
    const text=player.querySelector('[data-player-msg-text]')
    if(text)text.textContent='Chưa có luồng trực tiếp khả dụng cho trận này.'
    if(message)message.hidden=false
  }
  list.replaceChildren(...events.map(event=>{
    const card=(event===selected?active:other).cloneNode(true)
    update(card,event)
    card.href=base+'#live-'+event.id
    card.dataset.streamId=event.id
    card.dataset.title=event.names.join(' vs ')
    card.dataset.league=event.league
    const league=card.querySelector('small')
    if(league)league.textContent=event.league
    const sport=league?.parentElement.querySelector('span')
    if(sport)sport.textContent=labels[event.sport]||event.sport
    const score=card.querySelector('em')
    if(score)score.textContent=event.score
    const info=card.querySelector('svg')?.parentElement
    if(info)for(const n of info.childNodes)if(n.nodeType===3&&n.textContent.trim())n.textContent=' BLV '+event.sources[0].n
    return card
  }))
  const count=document.querySelector('[data-stream-count]')
  if(count)count.textContent=String(events.length)
}
async function liveStreamResponse(res,st,p) {
  if(!res.ok||!res.headers.get('Content-Type')?.includes('text/html')||(!/^\/(071|104|261|264)\/$/.test(p)&&routeView(st,p.split('/')[2])!=='stream'))return res
  let events=[]
  try{events=liveStreamsFromFeed(JSON.parse(await source('football/video/livestream')),Date.now()/1000)}catch{}
  const data=JSON.stringify(events).replaceAll('<','\\u003c')
  const script='<script>('+bindLiveStreams.toString()+')('+data+')</script>'
  const rewrite=new HTMLRewriter().on('main',{element(e){e.append(script,{html:true})}})
  // Published CK pages inherit a WordPress Local scores URL. Restore the official
  // API base only for verified HLS events. The demo fetch allowlist still applies.
  if(events.length&&p==='/261/'){
    let text=''
    rewrite.on('script#ck-data[type="application/json"]',{text(chunk){
      text+=chunk.text
      if(!chunk.lastInTextNode){chunk.remove();return}
      const config=text.replace('"api": "/261/?tc-api="','"api": "https://api.383.im/football/"')
      chunk.replace(config,{html:true})
      text=''
    }})
  }
  return rewrite.transform(res)
}

function liveMediaPolicy(policy, st, pathname) {
  const view = routeView(st, pathname.split('/')[2])
  const home = /^\/(071|104|261|264)\/$/.test(pathname)
  if (view !== 'stream' && !home) return policy
  const host = 'https://pzhgifbkllliv.vcdn.cloud'
  const list = policy.split(';').map(s => s.trim()).filter(Boolean)
  if (!list.includes("connect-src 'self'")) return policy
  const has = name => list.some(s => s.toLowerCase().startsWith(name + ' '))
  if (!has('media-src')) list.push("media-src 'self' blob: " + host)
  if (!has('worker-src')) list.push("worker-src 'self' blob:")
  return list.map(s => s === "connect-src 'self'" ? s + ' ' + host : s).join('; ')
}
function decorate(res,site,st, pathname){
 if(!res.ok||!res.headers.get('content-type')?.includes('text/html'))return res
 const tools=bar.replace('/#download-__ST__',packages[st]?'/download/'+st+'/':'/#download-__ST__').replaceAll('__ST__',st).replaceAll('__TITLE__',()=>esc(st+' · '+site.name))
 return new HTMLRewriter()
  .on('meta[http-equiv="Content-Security-Policy"]',{element(e){
   const policy=e.getAttribute('content')
   if(policy)e.setAttribute('content',liveMediaPolicy(policy, st, pathname).replace("frame-src 'none'","frame-src https://www.youtube-nocookie.com").replace("script-src 'self' 'unsafe-inline'", "script-src 'self' 'unsafe-inline' https://static.cloudflareinsights.com/beacon.min.js/").replace('https://img.383.im','https://img.383.im https://img.1gom.dev'))
  }})
  .on('script[src="/assets/d8acb5f3c403b8b8648b586c3ffb012c2d4a9130ea965e435312b8ee1b8fb52b.js"]',{element(e){e.remove()}})
  .on('img[src]',{element(e){
   const src=e.getAttribute('src')
   if(/^https:\/\/img\.383\.im\/(teams|leagues)\/\d+\.webp$/.test(src))e.setAttribute('src',src.replace('img.383.im','img.1gom.dev'))
  }})
  .on('script[src="/demo-ui.js"]',{element(e){e.setAttribute('src','/demo-ui.js?v=c00b62c7a374')}})
  .on('body',{element(e){e.prepend(tools,{html:true})}}).transform(res)
}
function stamp(res,label,mode){
 return new HTMLRewriter().on('head',{element(e){e.prepend('<meta name="demo-state" content="'+esc(label)+'">',{html:true})}}).transform(page(res.body,200,mode))
}
export async function demo(req,env){
 const u=new URL(req.url),p=u.pathname
 if(p.startsWith('/assets/')){
  if(!bundles.entries[p])return page(null,404)
  const key=new Request(u.origin+p)
  if(env.STAGE==='public'){
   const cached=await caches.default.match(key)
   if(cached)return cached
  }
  const r=await read(env,p)
  if(r.ok&&env.STAGE==='public')await caches.default.put(key,r.clone()).catch(()=>{})
  return r
 }
 const st=p.slice(1,4),site=sites[st]
 const res=await render(req,env,u,p,st,site)
 return site?decorate(await liveStreamResponse(res,st,p),site,st, p):res
}
async function render(req,env,u,p,st,site){
 const root='/'+st+'/'
 if(p.includes('%')){
  try{
   const decoded=decodeURIComponent(p)
   if(!/^\/\d{3}\/(?:[\p{L}\p{M}0-9_-]+\/)*$/u.test(decoded)||decoded.split('/').length!==p.split('/').length)return page(null,404)
   p=decoded
  }catch{return page(null,404)}
 }
 if(!site||!/^\/\d{3}(?:\/[\p{L}\p{M}0-9_-]+)*\/?$/u.test(p)||p.length+u.search.length>420)return page('Không tìm thấy trang',404)
 if(!p.endsWith('/'))return Response.redirect(u.origin+p+'/'+u.search,308)
 const route=p.slice(5),base=route.split('/')[0]
 const scoring=route.match(/^_scores\/(m|7m)\/(\d{8})\/$/)
 if(!(routeView(st,base)==='live'&&/^dang-da(-hom-nay)?$/.test(base))&&/^(wp-|xmlrpc|admin|api$|download|login|register|dang-|tai-khoan|mat-khau|feed$)/.test(base))return page(null,403)
 const present=!!bundles.entries[p],view=routeView(st,base)
 if(!scoring&&!present&&!/^xo-so-[a-z-]+$/.test(base)&&!(Object.hasOwn(contracts[st].views,base)||Object.hasOwn(site.paths,base)||site.dynamic.includes(base)||bundles.families[st].includes(base)||['tran-dau','cau-lac-bo','giai-dau','tran','bang-xep-hang'].includes(base)&&route.split('/').length===3))return page('Trang này chưa có bộ hiển thị phù hợp. <a href="'+root+'">Trang chủ</a>',404)
 u.searchParams.delete('_frame')
  if((!present||u.search||scoring||isMarket(base))&&!(await env.DEMO_LIMIT.limit({key:req.headers.get('CF-Connecting-IP')||'unknown'})).success)return page('Vui lòng thử lại sau một phút.',429)
 if(scoring)return scores({FEED},scoring[2],scoring[1])
 if(!['match','stream','es-match','team','rounds','player','club-next','club-done'].includes(view)&&!isMarket(base)&&['146','147','336','124','225'].includes(st)){
  try{
   const res=await pilot.fetch(new Request(u),{FEED,STATIC:{fetch:input=>read(env,new URL(input).pathname)}})
   const state=res.headers.get('X-Data-State')
   if(res.ok&&state&&state!=='STATIC')return stamp(res,state==='API'?'API · Các khối khác dùng bản lưu':'Bản lưu · Nguồn chưa cập nhật',state)
   await res.body?.cancel()
  }catch{}
 }
 const dated=u.searchParams.has('ngay')||u.searchParams.has('date')
 const refresh=/^(xo-so-mien-(bac|trung|nam)|xsmb|xsmt|xsmn)$/.test(base)||(base&&['club-table','es-results','es-leagues','es-teams','sport-stats','es-day','fixtures','results','sport-day','lot-day','lottery','lot-province','vl-game','club-next','club-done','rounds','live'].includes(view))||(base==='ty-so-truc-tiep'&&site.profile==='operator_information')||(st==='074'&&base==='lich-v-league')||isMarket(base)||!present||dated||/^(lich-thi-dau|ket-qua-bong-da|ket-qua|esports)\/$/.test(route)||route.split('/').length>2&&!route.startsWith('category/')
 let result
 if(refresh)try{result=await resolve(st,route,u,site)}catch{}

 if(result||!present||dated){
  const shell=await read(env,bundles.entries[root+base+'/']?root+base+'/':root)
  if(!shell.ok)return shell
  const label=result?(result.origin==='ARCHIVE'?'Bảng mùa trước · ':result.origin==='CACHE'?'Bản lưu gần nhất · ':['FIXTURES','SEASON','ES_SCHEDULE'].includes(result.origin)?'Lịch đã ghi nhận · ':'Dữ liệu API · ')+result.stamp+' · Khối khác dùng bản lưu':'Chưa có dữ liệu xác minh cho trang này'
  const content='<section style="margin:1rem auto;padding:16px;width:min(100%,1100px);min-width:0;max-width:100%;box-sizing:border-box;overflow-wrap:anywhere"><a href="'+root+'">← '+esc(site.name)+'</a><h1>'+esc(result?.title||label)+'</h1>'
   +(!['rounds','club-next','club-done'].includes(view)&&base!=='lich-v-league'&&/^(lich-|ket-qua|esports|xo-so-mien-)/.test(base)?'<label>Chọn ngày <input type="date" onchange="if(this.value)location.href=\''+root+base+'/?ngay=\'+this.value"></label>':'')
   +(result?.body||'<p>Hãy chọn trang khác từ menu hoặc quay lại trang chủ.</p>')+'</section>'
  const rw=new HTMLRewriter().on('main',{element(e){e.setInnerContent(content,{html:true})}}).on('title',{element(e){e.setInnerContent(result?.title||label)}})
  if(result)rw.on('[data-page-h1]',{element(e){e.setInnerContent(result.title)}}).on('.m7-topline-h',{element(e){e.setInnerContent(result.title)}})
  return stamp(rw.transform(shell),label,result?(['FIXTURES','SEASON','ES_SCHEDULE','LIVE','CACHE','ARCHIVE'].includes(result.origin)?'API_SUMMARY':'API_DETAIL'):'UNAVAILABLE')
 }
 const res=await read(env,p)
 if(!res.ok)return res
 const captured=bundles.captured?.[p]
 const label='Bản lưu'+(captured?' '+captured:'')+' · Không phải dữ liệu trực tiếp'
 // Keep filter keys and the captured score. Qualify old match states in place.
 const marked=new HTMLRewriter()
  .on('main [data-state="live"], main [class*="-is-live"], main [data-status="live"]',{
   element(e){
    if(e.hasAttribute('data-recorded-state'))return
    e.setAttribute('data-recorded-state','true')
    const title=e.getAttribute('aria-label')
    if(title)e.setAttribute('aria-label',label+' · '+title.replace(/Trực tiếp|đang đấu/gi,'lúc ghi nhận'))
    e.prepend('<small data-recorded-label style="display:block;grid-column:1/-1;flex-basis:100%;font-size:12px;line-height:1.45;white-space:normal">'+esc(label)+'</small>',{html:true})
   }
  })
  .on('main [data-state="live"], main [class*="-is-live"], main [data-status="live"]',{
   text(t){
    if(!t.text.trim()||t.text.includes('{'))return
    const value=t.text.replace(/^(\s*)(?:đang live|live|trực tiếp|đang đấu)(\s*)$/iu,'$1Lúc ghi nhận$2').replace(/đang đấu|đang diễn ra/giu,'đang đấu lúc ghi nhận')
    if(value!==t.text)t.replace(value)
   }
  })
 return stamp(marked.transform(res),label,'STATIC')
}
