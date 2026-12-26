(()=>{
const prefix='/'+location.pathname.split('/')[1]+'/'
const info=t=>{if(parent!==window)parent.postMessage({notice:t},location.origin)}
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
