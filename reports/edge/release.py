import hashlib,json,os,sys,re,shutil,subprocess,tempfile,zipfile,mimetypes,urllib.request as http,urllib.error,base64
from pathlib import Path
src=Path(__file__).resolve().parent
def read(f):return json.loads(f.read_bytes())
def check(b,msg):
 if not b:raise SystemExit(msg)
def sha(p):return hashlib.sha256(p.read_bytes()).hexdigest()
def write(p,o):p.write_text(json.dumps(o,ensure_ascii=False,sort_keys=True))
def shell(*args):
 subprocess.run(['wrangler',*args],check=True,env=dict(os.environ,WRANGLER_SEND_METRICS='false'))
def config(env):
 conf=read(src/(env+'.jsonc'))
 host=conf['routes'][0]['pattern']
 if env=='staging':
  conf.pop('routes');conf['workers_dev']=True;host=conf['name']+'.frosty-snow-fc82.workers.dev'
 check(conf['name']=='owner-demo-'+env and conf['vars']['TARGET']==env and conf['assets']['run_worker_first'] and host==('demo.1gom.dev' if env=='production' else 'owner-demo-staging.frosty-snow-fc82.workers.dev'),'wrong target')
 return conf,host
groups=dict(zip('football_club football_media football_schedule lottery_statistics sports odds_data operator_information football_data football_results football_portal football_knowledge multi_portal football_analysis football_live football_national football_league esports football_news vietlott football_stats lottery_results'.split(),'Câu lạc bộ|Media|Lịch thi đấu|Thống kê xổ số|Thể thao|Tỷ lệ|Nhà cung cấp|Dữ liệu bóng đá|Kết quả bóng đá|Cổng bóng đá|Kiến thức|Tổng hợp|Phân tích|Trực tiếp|Đội tuyển|Giải đấu|Esports|Tin bóng đá|Vietlott|Thống kê bóng đá|Kết quả xổ số'.split('|')))
def build(env,work,inputs):
 conf,host=config(env);rows=read(src/'catalog.json')
 check([x['stt']for x in rows]==[f'{i:03}'for i in range(1,340)] and len(set(t['id']for t in rows))==339,'mapping')
 site=work/'site';site.mkdir();(site/'guide').mkdir()
 shutil.copy(src/'guide.html',site/'guide/index.html');shutil.copy(src/'worker.mjs',work)
 (work/'toolbar.js').write_text('export default '+json.dumps((src/'bar.html').read_text()))
 write(work/'wrangler.jsonc',conf)
 plan=read(src/'rights.json')
 check(set(plan)<=set(t['id'] for t in rows),'unknown ID')
 objects={};cards=[];pages=[];names={};packages={};assets=set()
 for t in rows:
  i=t['id'];st=t['stt'];v=plan.get(i,{})
  card=dict(stt=st,name=t['name'],version=t['version'],size=t['size'],group=groups[t['group']])
  cards.append(card)
  if not v:continue
  check(v['build']==t['build'] and v['stt']==st and v['visual_approved'] is True and v['proof'] and env in v['targets'],'scope')
  def blob(h):
   check(re.fullmatch('[a-f0-9]{64}',h),'hash')
   f=inputs/h
   if not f.exists() and os.getenv('GITHUB_ACTIONS')=='true':
    subprocess.run(['gh','release','download','edge-'+h[:16],'-p',h,'-D',str(inputs),'-R','dalat88/wp-themes'],check=True)
   check(f.is_file() and not f.is_symlink() and sha(f)==h,'bad content')
   return f
  if v.get('demo') is True:
   check(all(v[k] is True for k in ['snapshot_allowed','assets_allowed','api_demo_allowed','screenshots_allowed']),'demo license')
   check('/'+st+'/' in v['pages'],'home')
   for route,h in v['pages'].items():
    check(re.fullmatch('/'+st+'/([a-z0-9_-]+/)*',route),'route')
    f=blob(h);html=f.read_text()
    check('noindex' in html.lower() and not re.search(r'localhost|127\.0\.0\.1|theme\.local|/Users/|wp-admin|/owner/|INTERNAL_TEST_ONLY|https?://(img|api)\.383\.im',html,re.I),'private')
    dest=site/route[1:]/'index.html';dest.parent.mkdir(parents=True,exist_ok=True);shutil.copyfile(f,dest);pages.append(route)
   for path in v['assets']:
    check(re.fullmatch('/assets/[a-f0-9]{64}\\.(css|js|png|jpg|jpeg|webp|svg|gif|woff2?|avif|ico|json)',path),'asset')
    objects[path[1:]]=blob(Path(path).stem);assets.add(path)
   check(len(v['shots'])==2 and set(v['shots'])<=set(v['assets']),'shots')
   card.update(demo=True,shots=v['shots']);names[st]=t['name']
  if v.get('package') is True:
   check(v['redistribution'] is True and v['api_distribution_verified'] is True and v['public_sha']!=t['zip'],'package license')
   h=v['public_sha'];f=blob(h);slug=v['slug']
   check(re.fullmatch(i+'-[a-z0-9-]+',slug) and f.stat().st_size<25000000 and re.fullmatch('[0-9.]+',t['version']),'slug')
   with zipfile.ZipFile(f) as z:
    check(len(set(z.namelist()))==len(z.namelist()) and all(k.startswith(slug+'/') and '..' not in k and chr(92)not in k for k in z.namelist()) and z.testzip() is None,'zip')
    m=json.loads(z.read(slug+'/manifest.json'));lic=json.loads(z.read(slug+'/resource-license.json'))
    check(m['distribution']=='PUBLIC_DISTRIBUTION_READY' and m['qa']=='PASSED' and m['id']==i and m['stt']==st and m['version']==t['version'] and m['build']==t['build'] and m['slug']==slug,'package')
    check(lic and all(a['distribution']is True and a['status']in ['REDISTRIBUTION_ALLOWED','ATTRIBUTION_REQUIRED']for a in lic),'resources')
   packages[st]=dict(slug=slug[4:],sha256=h,size=f.stat().st_size,version=t['version'],status='PUBLIC_DISTRIBUTION_READY')
   objects['sha256/'+h+'.zip']=f;card.update(pkg=True,size=f.stat().st_size)
 html=(src/'catalog.html').read_text().replace('__ROWS__',json.dumps(cards,ensure_ascii=False).replace('<',r'\u003c'))
 (site/'index.html').write_text(html)
 files=list(site.rglob('*.html'))
 check(len(files)<=20000 and max(p.stat().st_size for p in files)<=25*1024**2,'Workers limit')
 tag=hashlib.sha256(''.join(sha(src/k) for k in ['catalog.json','rights.json','release.py','worker.mjs','catalog.html','bar.html','guide.html','production.jsonc','staging.jsonc']).encode()).hexdigest()
 meta=dict(approved=True,env=env,host=host,release=tag,packages=packages,assets=sorted(assets),demos=sorted(names),pages=sorted(pages),names=names)
 if env=='production':
  check(not plan and not packages and not objects,'Static-only cost gate. Review cost before opening any content.')
  conf={k:conf[k] for k in ('name','compatibility_date','workers_dev','preview_urls')}
  conf.update(routes=[dict(pattern='demo.1gom.dev/*',zone_name='1gom.dev')],assets=dict(directory='./site',not_found_handling='404-page',html_handling='auto-trailing-slash'))
  write(work/'wrangler.jsonc',conf)
  (site/'manifest').mkdir()
  (site/'manifest/index.html').write_text(json.dumps(dict(release=tag,demos=[],packages={})))
  (site/'404.html').write_text('<!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><meta name="robots" content="noindex,nofollow"><title>Chưa phát hành</title><main style="font:18px system-ui;margin:10vw"><h1>Chưa phát hành</h1><a href="/">← Danh mục giao diện</a></main></html>')
  (site/'_headers').write_text("/*\n  X-Robots-Tag: noindex, nofollow, noarchive\n  X-Content-Type-Options: nosniff\n  Referrer-Policy: no-referrer\n  Cache-Control: no-store\n  Content-Security-Policy: frame-ancestors 'self'; object-src 'none'; base-uri 'self'\n/manifest/\n  Content-Type: application/json; charset=utf-8\n")
  files=list(site.rglob('*.html'))
 write(work/'manifest.json',meta)
 print(host,tag,len(cards),'cards',len(names),'demos',len(packages),'packages',len(files),'static',max(p.stat().st_size for p in files),'max bytes',flush=True)
 return meta,objects
def verify(env,tag):
 host=config(env)[1]
 def fetch(route,status=200,auth=True):
  req=http.Request('https://'+host+route,headers={'User-Agent':'1GOM-Release-Verification/1.0'})
  if env=='staging' and auth:req.add_header('Authorization','Basic '+base64.b64encode(('review:'+os.environ['STAGING_ACCESS']).encode()).decode())
  for attempt in range(3):
   try:r=http.build_opener(NoRedirect).open(req,timeout=12);break
   except urllib.error.HTTPError as e:r=e;break
   except (TimeoutError,urllib.error.URLError):
    if attempt==2:raise
  check(r.status==status and 'noindex' in r.headers.get('X-Robots-Tag','') and r.headers.get('X-Content-Type-Options')=='nosniff',route+' HTTP '+str(r.status))
  print(route,status,r.headers.get('Content-Type'),r.headers.get('Cache-Control'))
  return r.read()
 if env=='staging':fetch('/',401,False)
 m=json.loads(fetch('/manifest/'));check(m['release']==tag,'release mismatch')
 check(fetch('/').count(b'"stt"')==339,'catalog');fetch('/guide/')
 for p in ['review','release','api','resources']:fetch('/'+p+'/',404)
 for st in set(m['demos'])|set(m['packages'])|{'001','339'}:
  fetch('/'+st+'/',200 if st in m['demos']else 404)
  pkg=m['packages'].get(st)
  f=fetch('/download/'+st+'/',200 if pkg else 404)
  if pkg:check(hashlib.sha256(f).hexdigest()==pkg['sha256'],'download checksum')
class NoRedirect(http.HTTPRedirectHandler):
 def redirect_request(self,*args):return None
def main():
 cmd,env=sys.argv[1:]
 check(env in ('staging','production') and cmd in ('validate','deploy','rollback','verify'),'arguments')
 inputs=Path(os.environ.get('INPUT_DIR',src.parent/'inputs')).resolve()
 with tempfile.TemporaryDirectory()as temp:
  work=Path(temp);os.chdir(work);meta,objects=build(env,work,inputs);tag=meta['release']
  os.environ['WRANGLER_LOG_PATH']=str(work/'logs')
  if cmd=='verify':verify(env,tag);return
  shell('deploy','--dry-run')
  if cmd=='validate':return
  check(os.getenv('APPROVED_SHA')==tag==os.getenv('REQUEST_SHA'),'approval mismatch')
  conf,host=config(env)
  if cmd=='rollback':
   prev=os.environ['ROLLBACK_ID']
   check(re.fullmatch('[a-f0-9-]{36}',prev) and os.environ['ROLLBACK_SCOPE']==host+':'+prev+':'+tag,'rollback scope')
   shell('rollback',prev,'--yes','--message','Restore approved release '+tag)
  else:
   if env=='production':
    verify('staging',tag)
    check(os.getenv('CLOUDFLARE_API_TOKEN'),'token')
    def cf(path):
     req=http.Request('https://api.cloudflare.com/client/v4/'+path,headers={'Authorization':'Bearer '+os.environ['CLOUDFLARE_API_TOKEN']})
     return json.load(http.urlopen(req,timeout=20))['result']
    zones=cf('zones?name=1gom.dev')
    check(len(zones)==1 and zones[0]['account']['id']==os.environ['CLOUDFLARE_ACCOUNT_ID'],'zone')
    z='zones/'+zones[0]['id']
    records=cf(z+'/dns_records?name='+host)
    if not records:
     records=[r for r in cf(z+'/dns_records?name=%2A.1gom.dev') if r['name']=='*.1gom.dev']
     check(records,'Missing wildcard DNS')
     old=http.build_opener(NoRedirect).open(http.Request('https://'+host+'/',headers={'User-Agent':'1GOM-Release-Verification/1.0'}),timeout=20)
     check(old.status==200 and old.headers.get('cf-ray') and old.headers.get('server','').lower()=='cloudflare','DNS proxy not confirmed for exact host')
     print('Proxied wildcard verified for exact route',host)
    check(any(r['proxied'] and r['type'] in ['A','AAAA','CNAME'] for r in records),'proxied DNS required')
    routes=cf(z+'/workers/routes')
    check(not any(r.get('script')!='owner-demo-production' and ('demo.1gom.dev' in r['pattern'] or '*.1gom.dev' in r['pattern']) for r in routes),'route conflict')
    check(os.getenv('DNS_CUTOVER')==host+':'+tag,'DNS cutover not approved')
   opts=[]
   if env=='staging':
    check(len(os.environ.get('STAGING_ACCESS',''))>=24,'access')
    write(work/'access.json',dict(STAGING_ACCESS=os.environ['STAGING_ACCESS']))
    opts=['--secrets-file','access.json']
   for key,f in objects.items():
    bucket=conf['r2_buckets'][int(key.startswith('sha256/'))]['bucket_name']
    target=bucket+'/'+key
    dest=work/'probe'
    result=subprocess.run(['wrangler','r2','object','get',target,'--remote','--file',str(dest)],capture_output=True)
    if result.returncode:
     check(re.search(b'NoSuchKey|does not exist|not found|404',result.stdout+result.stderr,re.I),'R2 read error')
     shell('r2','object','put',target,'--remote','--file',str(f),'--content-type',mimetypes.guess_type(key)[0]or'application/octet-stream')
     shell('r2','object','get',target,'--remote','--file',str(dest))
    check(sha(dest)==Path(key).stem,'R2 mismatch');dest.unlink()
   shell('deploy',*opts)
  verify(env,tag)
if __name__=='__main__':main()
