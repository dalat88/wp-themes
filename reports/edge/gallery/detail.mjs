import {badge,teamLogo,leagueLogo,footballImage} from './market.mjs'
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
const date=v=>v.split('-').reverse().join('/')
const period=x=>x.replace('Regular Season - ','Vòng ')
const styles='<style>.matchbox{font:inherit;line-height:1.5;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}.matchbox .pair{display:grid;grid-template-columns:1fr minmax(62px,auto) 1fr;gap:8px;align-items:center;text-align:center}.matchbox .pair img{display:block!important;margin:0 auto 6px!important;max-width:100%}.matchbox .scoreline{padding:18px 8px;background:#102740;color:white;border-radius:16px}.matchbox .scoreline a,.matchbox .scoreline strong{color:white!important}.matchbox .scoreline strong{font-size:clamp(20px,4vw,32px)}.matchbox .scoreline p{color:#cee2ee!important;text-align:center;margin:8px 0;font-size:14px}.matchbox h2{font:700 18px/1.4 system-ui;margin:24px 0 10px}.matchbox .line{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.55fr) minmax(0,1fr);align-items:center;text-align:center;gap:6px;padding:11px 5px;border-bottom:1px solid #8899aa44;font-size:14px}.matchbox .line:nth-child(even){background:#879ba912}.matchbox .event{grid-template-columns:48px 1fr 1.35fr;text-align:left}.matchbox select{max-width:100%;padding:9px 6px;font-size:16px}.matchbox .filters{display:flex;gap:10px;flex-wrap:wrap;margin:12px 0}.matchbox .teamsheet{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;font-size:14px}.matchbox .teamsheet p{margin:5px 0}.matchbox .pair a{font-weight:650}.matchbox .pair{min-width:0}</style>'
const line=(a,b,c,k='')=>'<div class="line '+k+'"><b>'+esc(a)+'</b><span>'+esc(b)+'</span><b>'+esc(c)+'</b></div>'
const valid=n=>Number.isInteger(n)&&n>=0
const score=m=>valid(m.gh)&&valid(m.ga)?m.gh+' – '+m.ga:m.tm
const translate={'Yellow Card':'Thẻ vàng','Red Card':'Thẻ đỏ','Own Goal':'Phản lưới','Normal Goal':'Bàn thắng','Penalty':'Phạt đền','Ball Possession':'Kiểm soát bóng','Shots on Goal':'Sút trúng đích','Total Shots':'Tổng cú sút','Shots off Goal':'Sút lệch','Blocked Shots':'Sút bị chặn','Fouls':'Phạm lỗi','Corner Kicks':'Phạt góc','Offsides':'Việt vị','Yellow Cards':'Thẻ vàng','Red Cards':'Thẻ đỏ','Goalkeeper Saves':'Cứu thua','Total passes':'Đường chuyền','Passes accurate':'Chuyền đúng','Passes %':'Tỷ lệ chuyền đúng','expected_goals':'Bàn thắng kỳ vọng','Shots insidebox':'Sút trong vòng cấm','Shots outsidebox':'Sút ngoài vòng cấm','goals_prevented':'Bàn thua ngăn chặn'}
const rows=(j,k)=>Array.isArray(j[k])&&Array.isArray(j.schema[k])?j[k].map(r=>Object.fromEntries(j.schema[k].map((v,i)=>[v,r[i]]))):[]
export function detail(j,m,root,origin){
 const team=id=>j.teams[id]?.[1]||''
 const club=id=>'<a href="'+root+'cau-lac-bo/'+m.lg+'-'+id+'-doi/">'+teamLogo(j,id,48)+esc(team(id))+'</a>'
 const state=({NS:'Chưa diễn ra',FT:'Kết thúc',HT:'Nghỉ giữa hiệp','1H':'Hiệp 1','2H':'Hiệp 2',PST:'Hoãn',AET:'Hết hiệp phụ',PEN:'Kết thúc luân lưu'})[m.sts]||m.stl
 const body=['<div class="scoreline"><p>'+leagueLogo(j,m.lg)+esc(j.league[5]||j.league[1])+' · '+esc(period(m.rd||''))+'</p><div class="pair">'+club(m.h)+'<strong>'+esc(score(m))+'</strong>'+club(m.a)+'</div><p>'+esc([state,valid(m.el)?m.el+'′':'',valid(m.hth)&&valid(m.hta)?'H1 '+m.hth+' – '+m.hta:''].filter(Boolean).join(' · '))+'</p><p>'+esc([date(m.dt),m.tm,j.venue?.[1]||m.vid,m.rf].filter(Boolean).join(' · '))+'</p></div>']
 const summary=origin==='LIVE'||origin==='FIXTURES'||origin==='SEASON'
 body.push('<p data-source="'+origin+'">'+(summary?(origin==='LIVE'?'Tỷ số trực tiếp':origin==='FIXTURES'?'Lịch thi đấu':'Lịch mùa giải'):'Chi tiết trận')+' · '+esc(j.meta.updated_at||m.dt)+'</p>')
 if(summary){
  body.push('<p>Chưa có bản chi tiết cho trận này. Chỉ hiển thị dữ liệu đã ghi nhận.</p>')
  return styles+'<div class="matchbox" data-fixture="'+m.id+'">'+body.join('')+'</div>'
 }
 const add=(name,html)=>{if(html)body.push('<section><h2>'+name+'</h2>'+html+'</section>')}
 add('Diễn biến',rows(j,'events').map(e=>line(e.el+(e.ex?'+'+e.ex:'')+'′',team(e.tid),[e.type==='subst'?'Thay người':translate[e.detail]||e.detail||e.type,e.pn,e.an].filter(Boolean).join(' · '),'event')).join(''))
 if(!j.events?.length)body.push('<p>'+(m.sts==='PST'?'Trận đã hoãn.':m.sts==='NS'?'Trận chưa bắt đầu.':'Nguồn chưa cung cấp diễn biến.')+'</p>')
 const stats=new Map()
 for(const s of rows(j,'statistics'))if([m.h,m.a].includes(s.tid)){
 if(!stats.has(s.type))stats.set(s.type,{})
 stats.get(s.type)[s.tid]=s.value}
 if(stats.size)add('Thống kê',line(m.home,'Chỉ số',m.away)+Array.from(stats,([k,v])=>line(v[m.h]??'—',translate[k]||k,v[m.a]??'—')).join(''))
 const formations=rows(j,'lineups'),players=rows(j,'players')
 for(const [key,label] of [['xi','Đội hình xuất phát'],['subs','Dự bị']]){
 const squad=rows(j,key)
 if(squad.length)add(label,'<div class="teamsheet">'+[m.h,m.a].map(id=>{
 const f=formations.find(x=>x.tid===id)
 return '<div><b>'+esc(team(id))+'</b>'+(key==='xi'&&f?'<p>'+esc([f.formation,f.coach_name].filter(Boolean).join(' · '))+'</p>':'')+squad.filter(x=>x.tid===id).map(x=>{
 const player=players.find(r=>r.tid===id&&r.pid===x.pid),rating=player?.rating
 return '<p>'+footballImage('players',x.pid,player?.photo,26)+esc([x.num,x.name,rating?rating+' điểm':''].filter(Boolean).join(' · '))+'</p>'}).join('')+'</div>'}).join('')+'</div>')
 }
 const standings=j.standings_mini
 if(standings?.season===m.ss&&Array.isArray(standings.schema)){
  const records=rows({schema:{table:standings.schema},table:[standings.home,standings.away].filter(Array.isArray)},'table')
  if(records.length===2&&records[0].tid===m.h&&records[1].tid===m.a)add('Vị trí trong giải',line(m.home,'CLB',m.away)+[['rk','Hạng'],['pl','Số trận'],['gd','Hiệu số'],['pts','Điểm']].map(([k,label])=>line(records[0][k],label,records[1][k])).join(''))
 }
 const form=value=>Array.from(value||'').filter(x=>'WDL'.includes(x)).map(x=>({W:'T',D:'H',L:'B'})[x]).join(' ')
 const ctx=j.team_context
 if(ctx?.home?.form&&ctx.away?.form)add('Phong độ',line(m.home,'T thắng · H hòa · B thua',m.away)+line(form(ctx.home.form),'Gần đây',form(ctx.away.form)))
 const h=j.h2h
 if(h?.matches&&Array.isArray(h.schema))add('Đối đầu',rows({schema:{matches:h.schema},matches:h.matches},'matches').filter(x=>x.id!==m.id&&x.ts<m.ts&&valid(x.gh)&&valid(x.ga)&&[m.h,m.a].includes(x.h)&&[m.h,m.a].includes(x.a)).sort((a,b)=>b.ts-a.ts).slice(0,8).map(x=>line(team(x.h),date(x.dt)+' · '+score(x),team(x.a))).join(''))
 const odds=j.odds
 if(odds?.odds){
 const books=new Map()
 for(const x of rows(odds,'odds'))if(String(x.bt)==='1'&&['Home','Draw','Away'].includes(x.value)&&!x.suspended&&Number(x.odd)>0){
 if(!books.has(x.bk))books.set(x.bk,{})
 books.get(x.bk)[x.value]=x.odd}
 add('Tỷ lệ 1X2',Array.from(books,([k,v])=>v.Home&&v.Draw&&v.Away?'<b>'+esc(odds.bookmakers[k])+'</b>'+line('Chủ '+v.Home,'Hòa '+v.Draw,'Khách '+v.Away):'').join(''))
 }
 return styles+'<div class="matchbox" data-fixture="'+m.id+'">'+body.join('')+'</div>'
}
export function schedule(j,u,item,root){
 const games=j.games.filter(m=>/^Regular Season - \d+$/.test(m.rd)&&/^\d{4}-\d\d-\d\d$/.test(m.dt))
 if(!games.length)return
 const round=m=>m.rd.split(' - ').pop(),rounds=[...new Set(games.map(round))].sort((a,b)=>a-b)
 const chosen=item.match(/^vong-(\d+)$/)?.[1]||u.searchParams.get('vong')||u.searchParams.get('round')
 const day=u.searchParams.get('ngay')||u.searchParams.get('date')
 const now=Math.floor(Date.now()/1000)
 const defaultGame=games.find(x=>x.dt===day)||games.find(x=>x.ts>=now)||games.at(-1)
 const active=chosen||round(defaultGame)
 const subset=games.filter(m=>round(m)===active)
 const dates=[...new Set(subset.map(m=>m.dt))].sort()
 const path=root+'lich-v-league/vong-'
 const opt=(v,label,s)=>'<option value="'+esc(v)+'"'+(s?' selected':'')+'>'+esc(label)+'</option>'
 const url=path+active+'/'
 const filter='<div class="filters"><select aria-label="Vòng đấu" onchange="location.href=this.value">'+rounds.map(n=>opt(path+n+'/','Vòng '+n,n===active)).join('')+'</select><select aria-label="Ngày thi đấu" onchange="location.href=this.value">'+opt(url,'Cả vòng',!day)+dates.map(d=>opt(url+'?ngay='+d,date(d),day===d)).join('')+'</select></div>'
 if(!rounds.includes(active)||day&&!dates.includes(day))return {title:'Lịch V-League',stamp:j.meta.updated_at,body:styles+'<div class="matchbox">Ngày hoặc vòng này không có trận. '+filter+'</div>'}
 const cards=leagueLogo(j,340)+dates.filter(d=>!day||d===day).map(d=>'<h2>'+date(d)+'</h2>'+subset.filter(m=>m.dt===d).map(m=>'<a data-game="'+m.id+'" class="pair" style="padding:14px 0;border-bottom:1px solid #8995ae44" href="'+root+'tran-dau/340-'+m.id+'-match/"><span>'+badge('teams',m.h,28)+esc(m.home)+'</span><strong>'+esc(score(m))+'</strong><span>'+badge('teams',m.a,28)+esc(m.away)+'</span></a>').join('')).join('')
 return {title:'V-League · Vòng '+active,stamp:j.meta.updated_at,body:styles+'<div class="matchbox">'+filter+cards+'</div>'}
}

export function fixtureList(j,games,root,base){
 if(!games.length)return '<p>Không có trận phù hợp trong bản ghi này.</p>'
 const css='<style>.fixture-list{font-size:14px;font-variant-numeric:tabular-nums}.fixture-list a.fixture-link{display:grid;grid-template-columns:48px minmax(0,1fr) 34px;align-items:center;gap:8px;padding:12px 3px;border-bottom:1px solid #869fab55;color:inherit;text-decoration:none}.fixture-list .fixture-link:hover{background:#80bbab22}.fixture-list .fixture-link span{display:block;line-height:1.6;min-width:0}.fixture-list .fixture-link small{display:block;line-height:1.5;font-size:12px;opacity:.84}.fixture-list .fixture-link b{font-size:16px;text-align:center}.fixture-list .fixture-link time,.fixture-list .fixture-link b,.fixture-list .fixture-link time small{white-space:nowrap;overflow-wrap:normal}</style>'
 return css+'<div class="fixture-list">'+games.map(m=>{
 const lg=j.leagues?.[m.lg]
 const state=({FT:'Hết giờ',HT:'Giữa H',NS:'Sắp đá',PST:'Hoãn',CANC:'Hủy',TBD:'Chờ giờ'})[m.sts]||(Number.isInteger(m.el)?m.el+'′':m.sts)
 const href=root+base+'/'+m.lg+'-'+m.id+'-match/'
 return '<a class="fixture-link" href="'+esc(href)+'"><time>'+esc(m.tm)+'<small>'+esc(state)+'</small></time><span><small>'+leagueLogo(j,m.lg)+esc(lg?.[5]||lg?.[1]||period(m.rd||''))+'</small><span>'+teamLogo(j,m.h)+esc(m.home)+'</span><span>'+teamLogo(j,m.a)+esc(m.away)+'</span></span><b><small aria-hidden="true">&nbsp;</small><span>'+(valid(m.gh)?m.gh:'–')+'</span><span>'+(valid(m.ga)?m.ga:'–')+'</span></b></a>'
 }).join('')+'</div>'
}
