(()=>{
 const prefix='/'+location.pathname.split('/')[1]+'/'
 document.addEventListener('submit',e=>{
  e.preventDefault()
  const f=e.target
  if(f.method!=='get')return
  const args=new URLSearchParams(new FormData(f))
  if(args.size&&[...args.keys()].every(k=>/^(ngay|date|day|d|tinh|mien|vong|round|season|league|team|game|sport|filter|sort|status|year|month)$/.test(k)))location.search=args.toString()
 },true)
 document.addEventListener('click',e=>{
  const a=e.target.closest('a')
  if(!a)return
  if(a.hasAttribute('data-demo-disabled')||a.href&&(a.origin!==location.origin||!a.pathname.startsWith(prefix))){
   e.preventDefault();e.stopImmediatePropagation()
   const note=document.getElementById('on-demand-state')
   if(note)note.textContent='Liên kết ngoài, tài khoản hoặc chức năng chưa có quyền.'
  }
 },true)
 navigator.sendBeacon=()=>false
 const native=window.fetch.bind(window)
 window.fetch=(input,opts)=>{
  const url=new URL(input?.url||input,location.href)
  if(url.origin===location.origin&&url.pathname.startsWith(prefix)&&/^\/\d{3}\/wp-json\/[a-z0-9-]+\/v1\/scores$/.test(url.pathname)){
   const d=(url.searchParams.get('d')||'').replaceAll('-','')
   if(/^\d{8}$/.test(d))return native(prefix+'_scores/'+(url.pathname.includes('/7m/')?'7m/':'m/')+d+'/').then(r=>{
    const note=document.getElementById('on-demand-state')
    const stamp=r.headers.get('X-Data-As-Of')
    if(note)note.textContent=r.ok&&stamp?'Bảng tỷ số · Nguồn cập nhật '+new Date(stamp).toLocaleString('vi-VN'):'Chưa có tỷ số mới · Dữ liệu hiển thị là bản lưu'
    return r
   })
  }
  return Promise.resolve(new Response('{}',{status:503,headers:{'Content-Type':'application/json'}}))
 }
})()
