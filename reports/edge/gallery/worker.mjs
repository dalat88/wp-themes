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
  const expected='Basic '+btoa('review:'+env.STAGING_ACCESS)
  if(!env.STAGING_ACCESS||req.headers.get('Authorization')!==expected)return new Response(null,{status:401,headers:{...headers,'WWW-Authenticate':'Basic realm="Review"'}})
 }else if(env.STAGE!=='public'||u.hostname!=='demo.1gom.dev'||u.protocol!=='https:')return reply(403)
 if(u.pathname==='/feedback')return feedback(req,env)
 if(!['GET','HEAD'].includes(req.method))return reply(405)
 const match=u.pathname.match(/^\/cover\/(\d{3}-[a-z0-9-]+)\.webp$/)
 if(match&&Object.hasOwn(keys,match[1])){
  const name=keys[match[1]]
  const object=await env.MEDIA.get('covers/'+name)
  if(!object)return reply(404)
  return new Response(req.method==='HEAD'?null:object.body,{headers:{...headers,'Cache-Control':env.STAGE==='review'?'private,no-store':'public,max-age=3600','Content-Type':'image/webp','ETag':object.httpEtag}})
 }
 const page=await env.SITE.fetch(req)
 if(!page.ok)return reply(404)
 return page
}}
