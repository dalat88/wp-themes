"""Private stdio bridge. Use only the existing isolated Theme Center and V1.1 asset transformer."""
import sys,os,json,html,re,csv,base64,http.client,datetime,urllib.parse as U
from pathlib import Path
H=Path.home()/'Public/theme'
sys.path.insert(0,str(H/'static-demo-v1/v11/tools'))
import publish as exporter
S=H/'static-demo-v1/current'
themes={v['stt']:v for v in json.load(open(S/'manifest.json'))['themes'].values()}
registry=exporter.reg
assert len(themes)==339 and all(registry[t['id']]['hash']==t['build']for t in themes.values())
public=Path(sys.argv[1])
exporter.web=public
(public/'assets').mkdir(exist_ok=True,parents=True)
deny=re.compile(r'^(?:wp-|xmlrpc|dang-(?:nhap|ky|xuat)|login|logout|admin|register|tai-khoan|mat-khau|quen-mat-khau|feed$|embed$|comments|download$|api$|release$|resources$|review$)')
params={'ngay','date','day','d','thu','vong','round','mua','season','nam','year','thang','month','page','paged','trang','limit','league','league_id','team','team_id','match','id','giai','doi','tinh','dai','mien','type','tab','group','region','game','sport','filter','sort','status','view','time','tz','mode','kenh','ky','so','province','from','to','weekday','competition','quoc-gia','country'}
def valid(raw,st):
 u=U.urlsplit(raw)
 if u.scheme or u.netloc or not u.path.startswith('/'+st+'/') or len(raw)>420:return False
 tail=u.path[5:].strip('/')
 if tail and (not re.fullmatch('[a-z0-9_-]+(?:/[a-z0-9_-]+)*',tail) or any(deny.match(v) for v in tail.split('/'))):return False
 try:
  pairs=U.parse_qsl(u.query,keep_blank_values=True,strict_parsing=True,max_num_fields=10)
  if len(set(k for k,v in pairs))!=len(pairs):return False
  for k,v in pairs:
   if k not in params or not re.fullmatch('[a-zA-Z0-9_-]{1,84}',v):return False
   if k in {'ngay','date','day','d'} and re.fullmatch('[0-9-]{8,10}',v):
    datetime.datetime.strptime(v,'%Y%m%d' if '-'not in v else '%Y-%m-%d'if v[4]=='-'else'%d-%m-%Y')
 except ValueError:return False
 return True
class Alias(dict):
 def get(self,k,default=None):
  return k if '?' in k and valid(k,self.st) else default
 def __contains__(self,k):return '?' in k and valid(k,self.st)
 def __getitem__(self,k):return k
def transform(st,path,body):
 t=themes[st];e=exporter
 e.slug=registry[t['id']]['slug'];e.prefix='/'+st+'/';e.current=path
 e.aliases=Alias();e.aliases.st=st;e.allowed={path.split('?')[0]};e.used=set();e.cached={};e.raw=e.calls=e.disabled=0;e.stats.clear();e.uses_disabled=False
 e.snapshot='';e.guard='/_viewer.js'
 def classify(target,route,active):
  if target.netloc or target.scheme:return 'external'
  if target.query or not valid(route,st):return 'backend'
  active.add(route.partition('?')[0]);return 'exported'
 e.classify=classify
 page=e.rewrite(body.decode('utf8')).decode()
 page=page.replace("connect-src 'none'","connect-src 'self'")
 return page.encode()
def render(path):
 st=path[1:4]
 if st not in themes or not valid(path,st):return 403,b''
 t=themes[st];slug=registry[t['id']]['slug'];prefix='/'+slug+'/'
 raw=prefix+path[5:]
 for _ in range(5):
  c=http.client.HTTPConnection('127.0.0.1',24720,timeout=14)
  try:
   c.request('GET',raw,headers={'Host':'theme.local','Accept':'text/html'})
   r=c.getresponse();body=r.read(10000001)
   if len(body)>10000000:return 502,b''
   if r.status in (301,302,307,308):
    nxt=U.urlsplit(U.urljoin(raw,r.getheader('location','')))
    if nxt.hostname not in (None,'theme.local')or not nxt.path.startswith(prefix):return 403,b''
    raw=nxt.path+('?'+nxt.query if nxt.query else '')
    if not valid('/'+st+'/'+raw[len(prefix):],st):return 403,b''
    continue
   if r.status!=200:return r.status,b''
   if r.getheader('X-Child')!=slug or r.getheader('X-Build')!=t['build']:return 409,b''
   if b'<html' not in body.lower() or b'TEST_ONLY' in body:return 502,b''
   return 200,transform(st,'/'+st+'/'+raw[len(prefix):],body)
  finally:c.close()
 return 508,b''
if __name__=='__main__':
 for line in sys.stdin:
  try:
   status,body=render(json.loads(line))
  except Exception as exc:
   print('render',str(line)[:115],type(exc).__name__,str(exc)[:65],file=sys.stderr,flush=True)
   status,body=503,b''
  print(json.dumps([status,base64.b64encode(body).decode()]),flush=True)
