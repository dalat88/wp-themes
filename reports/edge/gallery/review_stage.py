"""Derive only theme-staging from a validated Local review kit. No deploy or credentials."""
import hashlib,json,re,shutil,sys
from pathlib import Path
def prepare(src,out,sub):
    assert re.fullmatch('[a-z0-9-]+',sub) and src.resolve()!=out.resolve()
    out.mkdir(exist_ok=False)
    host='theme-staging.'+sub+'.workers.dev'
    cfg=dict(name='theme-staging',main='worker.mjs',compatibility_date='2026-03-01',workers_dev=True,preview_urls=False,vars={'STAGE':'review','REVIEW_HOST':host},assets=dict(directory='./site',binding='SITE',run_worker_first=True,html_handling='auto-trailing-slash',not_found_handling='none'),ratelimits=[dict(name='DEMO_LIMIT',namespace_id='33989',simple={'limit':120,'period':60})])
    (out/'wrangler.jsonc').write_text(json.dumps(cfg,indent=2))
    for name in 'adapter.mjs bar.mjs bundles.json contracts.json detail.mjs fixture-index.json market.mjs pilot.mjs routes.json scores.mjs shared.mjs videos.json demo.mjs keys.json worker.mjs packages.json'.split():
        shutil.copyfile(src/name,out/name)
    assert json.loads((out/'packages.json').read_bytes())=={}
    assert {k[:3]for k in json.loads((out/'keys.json').read_bytes())}=={f'{n:03}'for n in range(1,340)}
    p=out/'worker.mjs'
    s=p.read_text()
    start=s.index(" if(!['127.0.0.1'")
    s=s[:start]+""" if(u.protocol!=='https:'||u.hostname!==env.REVIEW_HOST)return reply(403)
 if(!env.STAGING_ACCESS||env.STAGING_ACCESS.length<32)return reply(503)
 const given=req.headers.get('Authorization')||''
 const expected='Basic '+btoa('review:'+env.STAGING_ACCESS)
 const bytes=new TextEncoder()
 if(given.length!==expected.length||!crypto.subtle.timingSafeEqual(bytes.encode(given),bytes.encode(expected))){
  return new Response('Cần đăng nhập để xem staging.',{status:401,headers:{...headers,'WWW-Authenticate':'Basic realm="1GOM staging"'}})
 }
 req=new Request(u.href,{method:req.method})
"""+s[s.index(" if(req.method!=='GET'"):]
    s=s.replace(" if(u.pathname.startsWith('/parts/'))"," if(/^\\/(?:parts\\/|es-season-)/.test(u.pathname))")
    s=s.replace('export default {async fetch(req,env){',"""export default {async fetch(req,env){
 const r=await render(req,env)
 const h=new Headers(r.headers)
 h.set('Cache-Control','private, no-store')
 h.set('X-Robots-Tag','noindex,nofollow,noarchive')
 return new Response(req.method==='HEAD'?null:r.body,{status:r.status,headers:h})
}}
async function render(req,env){""")
    p.write_text(s.rstrip()[:-1]+'\n')
    p=out/'pilot.mjs';p.write_text(p.read_text().replace('__STAGING_HOST__',host))
    p=out/'bar.mjs';s=json.loads(p.read_text().split('export default ')[1]);s=re.sub(r'<a href="/#(?:download|feedback)-__ST__">[^<]+</a>','',s);p.write_text('export default '+json.dumps(s))
    parts=set(json.loads((out/'bundles.json').read_bytes())['parts'])
    for path in (src/'site').rglob('*'):
        if not path.is_file():continue
        k=path.relative_to(src/'site').as_posix()
        if not re.fullmatch(r'(?:parts/[a-f0-9]{64}[.]bin|video-covers/[a-zA-Z0-9_-]{11}[.]jpg|thumb/teams/(28741-433f50ce15726b40|28736-68d60486bd577582)[.]png|thumb/[a-f0-9]{64}[.]webp|_headers|index.html|guide/index.html|demo-ui.js|es-season-(043|213|243|259)[.]json)',k):raise ValueError(k)
        if k.startswith('parts/'):
            if path.stem not in parts:continue
            assert hashlib.sha256(path.read_bytes()).hexdigest()==path.stem
        target=out/'site'/k;target.parent.mkdir(parents=True,exist_ok=True)
        if k=='index.html':
            target.write_text(path.read_text().replace('</style>','[data-op="download"],[data-op="feedback"]{display:none!important}</style>'))
        else:shutil.copyfile(path,target)
    assert all((out/'site/parts'/(h+'.bin')).exists()for h in parts)
    files={p.relative_to(out).as_posix():hashlib.sha256(p.read_bytes()).hexdigest()for p in out.rglob('*')if p.is_file()}
    (out.parent/'stage-manifest.json').write_text(json.dumps(dict(host=host,files=files,bytes=sum((out/k).stat().st_size for k in files)),indent=2))
if __name__=='__main__':prepare(Path(sys.argv[1]),Path(sys.argv[2]),sys.argv[3])
