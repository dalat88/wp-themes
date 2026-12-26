const {themes,start}=require('./run.cjs'),fs=require('fs')
const selected=process.argv.slice(2)
;(async()=>{
 const ctx=await start(0,2000),base='http://localhost'
 const queue=themes.filter(t=>!selected.length||selected.includes(t.stt))
 async function read(path,st){
 const a=Date.now(),r=await ctx.mf.dispatchFetch(base+path),s=await r.text()
 const links=Array.from(s.matchAll(/<a\s[^>]*?\shref="([^"]+)"/gi),m=>m[1].replaceAll('&amp;','&')).filter(x=>x.startsWith('/'))
 return {path,code:r.status,mode:r.headers.get('X-Render-Mode'),ms:Date.now()-a,bytes:s.length,cross:links.filter(x=>!x.startsWith('/'+st+'/')).length,credit:s.includes("api.383.im"),leak:/theme\.local|\/\/api\.383\.im|\/Users\//i.test(s),links}
 }
 async function loop(){
 while(queue.length){
 const t=queue.shift(),st=t.stt,home=await read('/'+st+'/',st),exported=new Set(t.pages.map(v=>v.path))
 const candidates=[...new Set(home.links.map(x=>x.split('#')[0]).filter(k=>!exported.has(k)))]
 candidates.sort((a,b)=>Number(!/\/\w*tran|giai-dau|cau-lac-bo|ngay=/.test(a))-Number(!/\/\w*tran|giai-dau|cau-lac-bo|ngay=/.test(b)))
 const path=candidates[0]||home.links.find(k=>k!=='/'+st+'/'&&!k.includes('#'))||t.pages[1]?.path
 const child=path?await read(path,st):null
 delete home.links;if(child)delete child.links
 console.log(JSON.stringify({st,id:t.id,profile:t.profile,candidates:candidates.length,home,child}))
 }}
 try{await Promise.all([loop(),loop(),loop()])}finally{await ctx.stop()}
})().catch(err=>{console.error(err);process.exitCode=1})
