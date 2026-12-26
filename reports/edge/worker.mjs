import release from './manifest.json' with {type:'json'}
import bar from './toolbar.js'
const locked=()=>reply('Chưa phát hành',404,{'Content-Type':'text/plain; charset=utf-8'})
const headers = {
 'X-Robots-Tag':'noindex, nofollow, noarchive',
 'X-Content-Type-Options':'nosniff',
 'Referrer-Policy':'no-referrer',
 'Cache-Control':'no-store',
 'Content-Security-Policy':"frame-ancestors 'self'; object-src 'none'; base-uri 'self'"
}
function reply(body,status=200,extra={}) {
 return new Response(body,{status,headers:{...headers,...extra}})
}
export async function route(req,env,rc=release){
 const url=new URL(req.url),p=url.pathname
 if(!['GET','HEAD'].includes(req.method))return reply(null,405)
 if(url.hostname!==rc.host || url.protocol!=='https:' || !rc.approved || env.TARGET!==rc.env)return reply(null,403)
 if(rc.env==='staging'){
  if(!env.STAGING_ACCESS || env.STAGING_ACCESS.length<24)return reply(null,403)
  const expected='Basic '+btoa('review:'+env.STAGING_ACCESS)
  const hash=val=>crypto.subtle.digest('SHA-256',new TextEncoder().encode(val))
  const a=new Uint8Array(await hash(expected)),b=new Uint8Array(await hash(req.headers.get('Authorization')||''))
  let mismatch=0
  for(let i=0;i<a.length;i++)mismatch|=a[i]^b[i]
  if(mismatch)return reply(null,401,{'WWW-Authenticate':'Basic realm="Review"'})
 }else if(rc.env!=='production')return reply(null,403)
 if(p==='/manifest/')return reply(req.method==='HEAD'?null:JSON.stringify({release:rc.release,packages:rc.packages,demos:rc.demos}),200,{'Content-Type':'application/json'})
 const dl=p.match(/^\/download\/(\d{3})\/$/)
 if(dl){
  const row=rc.packages[dl[1]]
  if(!row||row.status!=='PUBLIC_DISTRIBUTION_READY'||!(/^[a-f0-9]{64}$/.test(row.sha256)))return locked()
  if(!(await env.DOWNLOAD_LIMIT.limit({key:req.headers.get('CF-Connecting-IP')||'unknown'})).success)return reply(null,429,{'Retry-After':'60'})
  const obj=await env.PACKAGES.get('sha256/'+row.sha256+'.zip')
  if(!obj||obj.size!==row.size)return reply(null,503)
  const bytes=await obj.arrayBuffer()
  const hash=Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256',bytes)),n=>n.toString(16).padStart(2,'0')).join('')
  if(hash!==row.sha256)return reply(null,503)
  return reply(req.method==='HEAD'?null:bytes,200,{'Content-Type':'application/zip','X-SHA256':row.sha256,'X-Version':row.version,'Content-Disposition':'attachment; filename="'+dl[1]+'-'+row.slug+'-'+row.version+'.zip"'})
 }
 if(/^\/assets\/[a-f0-9]{64}\.[a-z0-9]+$/.test(p)){
  if(!rc.assets.includes(p))return reply(null,404)
  const obj=await env.MEDIA.get(p.slice(1))
  if(!obj)return reply(null,404)
  return reply(req.method==='HEAD'?null:obj.body,200,{'Content-Type':obj.httpMetadata?.contentType||'application/octet-stream','Cache-Control':'public,max-age=31536000,immutable'})
 }
 if(!(/^\/(?:guide\/|\d{3}\/(?:[a-z0-9_-]+\/)*)?$/.test(p)))return reply(null,404)
 if(p!=='/'&&p!=='/guide/'){
  const st=p.split('/')[1]
  if(!rc.demos.includes(st))return locked()
  if(!rc.pages.includes(p))return reply(null,404)
  if(req.headers.get('Sec-Fetch-Dest')!=='iframe' && url.search!=='?frame=1'){
   const title=st+' · '+rc.names[st].replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
   const link=rc.packages[st]?'<a href="/download/'+st+'/">Tải ZIP</a>':'<span>ZIP chưa phát hành</span>'
   return reply(req.method==='HEAD'?null:bar.replaceAll('__PREFIX__','/'+st+'/').replace('__PATH__',p+'?frame=1').replace('__DOWNLOAD__',link).replaceAll('__TITLE__',()=>title),200,{'Content-Type':'text/html; charset=utf-8'})
  }
  url.search=''
 }
 const res=await env.SITE.fetch(new Request(url,{method:req.method}))
 if(!res.ok)return reply(null,404)
 return reply(req.method==='HEAD'?null:res.body,200,{'Content-Type':'text/html; charset=utf-8','Cache-Control':'public,max-age=0,must-revalidate'})
}
export default {async fetch(req,env){
 const response=await route(req,env)
 response.headers.set('Vary','Sec-Fetch-Dest')
 if(env.TARGET==='staging')response.headers.set('Cache-Control','private,no-store')
 return response
}}
