const clean=x=>String(x??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';')
export const badge=(type,id,size=22)=>/^\d+$/.test(String(id))?'<img data-badge="'+type+'" width="'+size+'" height="'+size+'" style="display:inline-block;vertical-align:middle;object-fit:contain;margin-right:6px;flex:none" loading="lazy" alt="" src="https://img.1gom.dev/'+type+'/'+id+'.webp">':''
const liveRoutes=/^(keo-live|ty-le-trong-tran|soi-keo-trong-tran|ty-le-dang-chay|keo-dang-da|keo-truc-tiep|keo-trong-tran|keo-khi-dang-da)$/
const dayRoutes=/^(ty-le-keo(-nha-cai|-bong-da|-hom-nay)?|bang-keo(-soi)?|keo-hiep-1|ty-le-hiep-1|keo-tai-xiu|keo-chau-au|keo-chau-a|keo-chap-chau-a|ty-le-1x2|keo-cac-tran|bang-so-keo)$/
export const isMarket=base=>dayRoutes.test(base)||liveRoutes.test(base)
export async function market(source,base,item,d,root,matchPath,site){
 const live=liveRoutes.test(base)||item==='truc-tiep'||item==='live'
 if(item&&!live&&!/^\d{4}-\d\d-\d\d$/.test(item))return
 const j=JSON.parse(await source('football/odds/'+(live?'live':d.replaceAll('-',''))))
 const {meta:m,schema:s,fixture_index:fixtures,teams,leagues,odds}=j
 if(m.sport!=='football'||m.type!==(live?'odds-live':'odds')||(!live&&m.date!==d)||!Array.isArray(fixtures)||!s.fixture_index.includes('fid')||!s.odds.v.includes('mw'))throw Error('odds contract')
 if(live&&(!m.updated_ts||Math.abs(Date.now()-1000*m.updated_ts)>180000))throw Error('stale')
 const books=new Map((j.bookmaker_index||[]).map(b=>[b[0],b[1]]))
 const groups=new Map(),prefix=/hiep-1/.test(base)?'h1_':''
 for(const row of fixtures){
  const f=Object.fromEntries(s.fixture_index.map((k,i)=>[k,row[i]])),id=+f.fid,lg=+f.lg
  const home=teams[f.h],away=teams[f.a],league=leagues[lg],entry=odds[id]
  if(!id||!lg||!entry||!Array.isArray(entry.v)||+home?.[0]!==+f.h||+away?.[0]!==+f.a||+league?.[0]!==lg||+f.blocked||+f.stopped||+f.finished)continue
  const cell=k=>{
   const index=s.odds.v.indexOf(prefix+k),values=entry.v[index]
   if(!Array.isArray(values)||!values.some(v=>v!=null&&v!==''))return '<td>—</td>'
   const provider=books.get(entry.s?.[index]||entry.m)
   return '<td>'+values.map(x=>clean(x==null||x===''?'—':x)).join(' · ')+(provider?'<small>'+clean(provider)+'</small>':'')+'</td>'
  }
  if(!groups.has(lg))groups.set(lg,[])
  const tm=live?clean(f.elapsed)+'′':new Date((Number(f.ts)+25200)*1000).toISOString().slice(11,16)
  groups.get(lg).push('<tr data-mid="'+id+'"><td>'+tm+'</td><td><a href="'+root+matchPath+'/'+lg+'-'+id+'-match/">'+badge('teams',f.h)+clean(home[1])+'<br>'+badge('teams',f.a)+clean(away[1])+'</a></td>'+cell('ah')+cell('ou')+cell('mw')+'</tr>')
 }
 if(fixtures.length&&!groups.size)throw Error('no mapped market')
 const date=n=>new Date(Date.parse(d)+n*86400000).toISOString().slice(0,10)
 const button=n=>'<a href="'+root+base+'/?ngay='+date(n)+'">'+(n<0?'← Hôm trước':'Hôm sau →')+'</a>'
 const control=live?'':'<div class="od-days">'+button(-1)+'<input aria-label="Ngày tỷ lệ" type="date" value="'+d+'" onchange="if(this.value)location.href=\''+root+base+'/?ngay=\'+this.value">'+button(1)+'</div>'
 const css='<style>.od-market{font:inherit;font-variant-numeric:tabular-nums;min-width:0}.od-market h2{font-size:1.1rem;margin:24px 0 8px}.od-market table{width:100%;min-width:650px;border-collapse:collapse;font:inherit}.od-market th,.od-market td{padding:9px;text-align:left;border-bottom:1px solid #8898a633;white-space:nowrap}.od-market th,.od-days{background:#71869a13}.od-market small{display:block;opacity:.78}.od-days{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:10px}.od-days input{max-width:145px;font:inherit;color:inherit;background:transparent;border:1px solid #8898a677;padding:5px}</style>'
 const tables=[...groups].map(([id,rows])=>'<h2>'+badge('leagues',id,26)+clean(leagues[id][5]||leagues[id][1])+'</h2><div style="overflow:auto"><table><thead><tr><th>Giờ VN</th><th>Trận đấu</th><th>Châu Á</th><th>Tài / Xỉu</th><th>1 · X · 2</th></tr></thead><tbody>'+rows.join('')+'</tbody></table></div>').join('')
 return {stamp:m.updated_at,title:(live?'Tỷ lệ trong trận':(site.paths[base]||'Tỷ lệ bóng đá')+' · '+d),body:css+'<div class="od-market">'+control+'<p>Cập nhật '+clean(m.updated_at)+'</p>'+(tables||'<p>Nguồn chưa có tỷ lệ cho thời điểm này.</p>')+'</div>'}
}
