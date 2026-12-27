import packages from './packages.json' with {type:'json'}
import {demo} from './demo.mjs'
import {EmailMessage} from 'cloudflare:email'
import keys from './keys.json' with {type:'json'}

const headers={'X-Robots-Tag':'noindex,nofollow,noarchive','X-Content-Type-Options':'nosniff','Cache-Control':'no-store'}
const reply=status=>new Response(null,{status,headers})
async function feedback(req,env){
 if(req.method!=='POST')return reply(405)
 if(req.headers.get('Origin')!==new URL(req.url).origin||req.headers.get('Content-Type')!=='application/json')return reply(403)
 const n=Number(req.headers.get('Content-Length'))
 if(!(n>0&&n<=10000))return reply(413)
 const key=req.headers.get('CF-Connecting-IP')||'unknown'
 if(!(await env.FORM_LIMIT.limit({key})).success)return reply(429)
 const data=await req.json().catch(()=>null)
 if(!data||!Object.hasOwn(keys,data.key)||typeof data.key!=='string'||data.website!==''||!['feedback','download'].includes(data.op))return reply(400)
 const {email,message}=data
 if(typeof email!=='string'||email.length>180||!/^[a-zA-Z0-9._+%-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)||typeof message!=='string'||message.trim().length<8||message.length>2000)return reply(400)
 if(env.STAGE==='review')return reply(204)
 if(!env.DEST||!env.MAIL)return reply(503)
 const sender='demo@1gom.dev'
 const subject=(data.op==='download'?'Download':'Feedback')+' - '+data.key
 const body='Theme: '+data.key+'\nEmail: '+email+'\n\n'+message.trim()
 const b64=btoa(String.fromCharCode(...new TextEncoder().encode(body))).match(/.{1,76}/g).join('\r\n')
 const raw=['From: 1GOM Demo <'+sender+'>','To: admin@1gom.dev','Reply-To: '+email,'Subject: [1GOM] '+subject,'Date: '+new Date().toUTCString(),'Message-ID: <'+crypto.randomUUID()+'@1gom.dev>','MIME-Version: 1.0','Content-Type: text/plain; charset=UTF-8','Content-Transfer-Encoding: base64','',b64,''].join('\r\n')
 try{
  await env.MAIL.send(new EmailMessage(sender,env.DEST,raw))
  return reply(202)
 }catch{return reply(503)}
}
export default {async fetch(req,env){
 const u=new URL(req.url)
 if(env.STAGE==='review'){
  if(!['localhost','127.0.0.1'].includes(u.hostname))return reply(403)
 }else if(env.STAGE!=='public'||u.hostname!=='demo.1gom.dev'||u.protocol!=='https:')return reply(403)
 if(u.pathname==='/feedback')return feedback(req,env)
 if(!['GET','HEAD'].includes(req.method))return reply(405)
 const download=u.pathname.match(/^\/download\/(\d{3})\/$/)
 if(download){
  const item=packages[download[1]]
  if(!item||item.status!=='PUBLIC_DISTRIBUTION_READY'||!/^\d{3}-[a-z0-9-]+\.zip$/.test(item.name))return reply(404)
  if(!(await env.DOWNLOAD_LIMIT.limit({key:req.headers.get('CF-Connecting-IP')||'unknown'})).success)return reply(429)
  const file=env.STAGE==='review'?await env.SITE.fetch('https://demo.1gom.dev/qa/'+item.name):await env.PACKAGES.get('theme/'+item.name)
  if(!file)return reply(503)
  const b=await file.arrayBuffer()
  if(b.byteLength!==item.size||Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256',b)),n=>n.toString(16).padStart(2,'0')).join('')!==item.sha256)return reply(503)
  return new Response(req.method==='HEAD'?null:b,{headers:{...headers,'Content-Type':'application/zip','Content-Disposition':'attachment; filename="'+item.name+'"','X-SHA256':item.sha256}})
 }
 if(u.pathname.startsWith('/assets/')||/^\/\d{3}(?:\/|$)/.test(u.pathname))return demo(req,env)
 const match=u.pathname.match(/^\/cover\/(\d{3}-[a-z0-9-]+)\.webp$/)
 if(match&&Object.hasOwn(keys,match[1])){
  return Response.redirect('https://img.1gom.dev/screenshot/'+match[1].slice(0,3),302)
 }
 if(/^\/(?:parts\/|es-season-)/.test(u.pathname))return reply(404)
 const page=await env.SITE.fetch(req)
 if(!page.ok)return reply(404)
 return page
}}
