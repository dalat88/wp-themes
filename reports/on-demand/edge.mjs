import pilot from '../hybrid-pilot/live.mjs'
// Private Worker-only path. No WordPress binding. Same R2 layout as the backup renderer.
export default {async fetch(req,env){
 const u=new URL(req.url)
 if(env.MODE!=='local'||!['localhost','127.0.0.1'].includes(u.hostname)||req.method!=='GET')return new Response(null,{status:403})
 const STATIC={async fetch(url){
  const p=new URL(url).pathname.slice(1)
  if(!/^(146|147|336|124|225)\/(?:[a-z0-9_-]+\/)*$/.test(p)&&!/^assets\/[a-f0-9]{64}\.[a-z0-9]+$/.test(p))return new Response(null,{status:404})
  const obj=await env.BASELINE.get('baseline/'+p+(p.endsWith('/')?'index.html':''))
  if(!obj)return new Response(null,{status:404})
  const headers=new Headers()
  obj.writeHttpMetadata(headers)
  return new Response(obj.body,{headers})
 }}
 return pilot.fetch(req,{ACCESS:'LOCAL_PILOT',STATIC,FEED:env.FEED})
}}
