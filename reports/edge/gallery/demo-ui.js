(()=>{
const prefix='/'+location.pathname.split('/')[1]+'/'
const videoSelector='[data-video],[data-yt],[data-ball]'
const clip=el=>el.closest(videoSelector)||el.closest('[data-clip]')
document.addEventListener('DOMContentLoaded',()=>{
 for(const img of document.querySelectorAll('img[data-youtube]')){
  const control=img.closest(videoSelector)||img.parentElement.closest('a,button')||img
  control.dataset.clip=img.dataset.youtube
  for(const k of ['data-demo-disabled','aria-disabled','target','title'])control.removeAttribute(k)
  control.setAttribute('aria-label','Mở YouTube trong tab mới · '+(control.dataset.title||img.alt||'Video'))
  if(control.tagName==='A')control.href='https://www.youtube.com/watch?v='+img.dataset.youtube
  control.tabIndex=0
  control.style.cursor='pointer'
 }
})
function openVideo(e){
 const el=clip(e.target)
 const id=el?.dataset.clip||el?.querySelector('img[data-youtube]')?.dataset.youtube
 if(!id||!/^[a-zA-Z0-9_-]{11}$/.test(id))return
 e.preventDefault();e.stopImmediatePropagation()
 window.open('https://www.youtube.com/watch?v='+id,'_blank','noopener,noreferrer')
}
window.addEventListener('click',openVideo,true)
window.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' ')openVideo(e)},true)
const panel=()=>document.querySelector('demo-toolbar')?.shadowRoot
const info=t=>{const el=panel()?.querySelector('#state');if(el)el.textContent=t}
document.addEventListener('error',e=>{
 const img=e.target
 if(!(img instanceof HTMLImageElement))return
 if(img.dataset.badgeTried){img.style.visibility='hidden';return}
 if(/^https:\/\/img\.1gom\.dev\/(teams|leagues)\/\d+\.webp$/.test(img.src)){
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
 if(url.origin===location.origin&&url.pathname.startsWith(prefix)&&/^\/\d{3}\/wp-json\/[a-z0-9-]+\/v1\/scores$/.test(url.pathname)){
  const d=(url.searchParams.get('d')||'').replaceAll('-','')
  if(/^\d{8}$/.test(d))return native(prefix+'_scores/'+(url.pathname.includes('/7m/')?'7m/':'m/')+d+'/')
 }
 return Promise.resolve(new Response('{}',{status:503,headers:{'Content-Type':'application/json'}}))
}
})()
