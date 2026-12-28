(()=>{
const prefix='/'+location.pathname.split('/')[1]+'/'
const videoSelector='[data-video],[data-yt],[data-ball],[data-clip]'
const validClip=id=>/^[a-zA-Z0-9_-]{11}$/.test(id||'')
document.addEventListener('DOMContentLoaded',()=>{
 for(const img of document.querySelectorAll('img[data-youtube]')){
  const control=img.closest(videoSelector)||img.closest('a,button')||img
  control.dataset.clip=img.dataset.youtube
  for(const k of ['data-demo-disabled','aria-disabled','target','title','disabled','href'])control.removeAttribute(k)
  control.setAttribute('aria-label','Phát video · '+(control.dataset.title||img.alt||'YouTube'))
  control.setAttribute('aria-haspopup','dialog')
  if(control.tagName!=='BUTTON')control.setAttribute('role','button')
  control.tabIndex=0
  control.style.cursor='pointer'
 }
})
function openVideo(e){
 const el=e.target.closest?.(videoSelector)
 const id=el?.dataset.clip||el?.querySelector('img[data-youtube]')?.dataset.youtube||el?.dataset.video||el?.dataset.yt
 if(!validClip(id))return
 e.preventDefault();e.stopImmediatePropagation()
 if(e.repeat||document.querySelector('dialog[data-demo-player]'))return
 const dialog=document.createElement('dialog')
 dialog.dataset.demoPlayer=''
 dialog.setAttribute('aria-label','Xem video')
 const host=document.createElement('div');dialog.append(host)
 const root=host.attachShadow({mode:'open'})
 const style=document.createElement('style')
 style.textContent='dialog[data-demo-player]{position:fixed!important;inset:0!important;margin:auto!important;width:min(1080px,96vw,calc((100dvh - 72px)*1.7778))!important;max-width:96vw!important;height:fit-content!important;max-height:98dvh!important;padding:0!important;background:#0c1220!important;color:white!important;border:0!important;border-radius:14px!important;box-shadow:0 20px 80px #0008!important;overflow:hidden!important}dialog[data-demo-player]::backdrop{background:rgba(3,7,18,.88)}'
 dialog.append(style)
 root.innerHTML='<style>header{display:flex;align-items:center;gap:8px;padding:4px 6px 4px 16px;font:600 14px/1.4 system-ui}span{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}button{border:0;background:#ffffff18;color:white;font:26px/1 system-ui;cursor:pointer;border-radius:50%;width:44px;height:44px}button:hover{background:#ffffff36}iframe{display:block;border:0;width:100%;aspect-ratio:16/9;background:black}</style><header><span></span><button type="button" aria-label="Đóng video" autofocus>×</button></header>'
 const title=el.dataset.title||el.querySelector('img')?.alt||'Video'
 root.querySelector('span').textContent=title
 const frame=document.createElement('iframe')
 frame.title=title
 frame.allow='autoplay; encrypted-media; picture-in-picture; fullscreen'
 frame.allowFullscreen=true
 frame.referrerPolicy='strict-origin-when-cross-origin'
 frame.src='https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1&playsinline=1&rel=0'
 root.append(frame)
 const page=document.documentElement,previous=page.style.overflow
 const close=()=>{
  if(!dialog.isConnected)return
  dialog.close()
  frame.remove();dialog.remove()
  page.style.overflow=previous
  el.focus({preventScroll:true})
 }
 dialog.addEventListener('cancel',event=>{event.preventDefault();close()})
 dialog.addEventListener('close',close,{once:true})
 dialog.addEventListener('click',event=>{
  if(event.composedPath()[0]===dialog)close()
 })
 root.querySelector('button').onclick=close
 document.body.append(dialog)
 dialog.showModal()
 page.style.overflow='hidden'
}
window.addEventListener('click',openVideo,true)
window.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' ')openVideo(e)},true)
const panel=()=>document.querySelector('demo-toolbar')?.shadowRoot
const info=t=>{const el=panel()?.querySelector('#state');if(el)el.textContent=t}
document.addEventListener('error',e=>{
 const img=e.target
 if(!(img instanceof HTMLImageElement))return
 if(img.dataset.badgeTried){img.dataset.imageStatus='IMAGE_LOAD_ERROR';img.hidden=true;return}
 if(/^https:\/\/img\.1gom\.dev\/(?:teams|leagues|players|venues|flags)\/[a-z0-9-]+\.webp$/.test(img.src)){
  img.dataset.badgeTried='1'
  img.src=img.src.replace('img.1gom.dev','img.383.im')
 }
},true)
document.addEventListener('click',e=>{
 const a=e.target.closest('a')
 if(!a)return
 if(a.hasAttribute('data-demo-disabled')||a.href&&(a.origin!==location.origin||!a.pathname.startsWith(prefix))){
  e.preventDefault();e.stopImmediatePropagation()
  info('Chức năng cần WordPress hoặc nguồn ngoài chưa được hỗ trợ.')
 }else if(a.href)a.target='_self'
},true)
document.addEventListener('submit',e=>{
 e.preventDefault()
 if(e.target.method!=='get')return
 const q=new URLSearchParams(new FormData(e.target))
 if(q.size&&[...q.keys()].every(k=>/^(ngay|date|day|d|tinh|mien|vong|round|season|league|team|game|sport|filter|sort|status|year|month)$/.test(k)))location.search=q.toString()
},true)
navigator.sendBeacon=()=>false
document.addEventListener('DOMContentLoaded',()=>{
 const shadow=panel()
 const btn=shadow?.querySelector('#fold')
 if(btn)btn.onclick=()=>{
  const mini=shadow.querySelector('nav').classList.toggle('mini')
  btn.textContent=mini?'▼ 1GOM':'▲'
  btn.setAttribute('aria-expanded',String(!mini))
  btn.setAttribute('aria-label',mini?'Mở thanh công cụ':'Thu gọn thanh công cụ')
 }
 if(btn)btn.disabled=false
 const data=document.querySelector('meta[name="demo-state"]')
 info(data?.content||'Bản lưu · Không phải dữ liệu trực tiếp')
 document.querySelectorAll('[data-demo-disabled]').forEach(a=>a.title='Chức năng cần WordPress hoặc nguồn ngoài')
})
const native=window.fetch.bind(window)
window.fetch=(input,opts)=>{
 const url=new URL(input?.url||input,location.href)
 if(url.origin==='https://pzhgifbkllliv.vcdn.cloud' && !url.username && !url.password &&
    /^(GET|HEAD)$/i.test(opts?.method||input?.method||'GET')){
  return native(input,{...opts,credentials:'omit',mode:'cors',referrerPolicy:'no-referrer'})
 }
 if(url.origin===location.origin&&url.pathname.startsWith(prefix)&&/^\/\d{3}\/wp-json\/[a-z0-9-]+\/v1\/scores$/.test(url.pathname)){
  const d=(url.searchParams.get('d')||'').replaceAll('-','')
  if(/^\d{8}$/.test(d))return native(prefix+'_scores/'+(url.pathname.includes('/7m/')?'7m/':'m/')+d+'/')
 }
 return Promise.resolve(new Response('{}',{status:503,headers:{'Content-Type':'application/json'}}))
}
})()
