"""Validate a sealed release and switch only existing versions. No upload/DNS/R2."""
import json,os,hashlib,sys,re,urllib.request as http,uuid,time
from pathlib import Path
D=Path(__file__).resolve().parent
def require(ok,reason):
 if not ok:raise SystemExit(reason)
def sha(b):return hashlib.sha256(b).hexdigest()
def read(p):return json.loads((D/p).read_bytes())
def validate():
 raw=(D/'seal.json').read_bytes()
 lock=json.loads(raw)
 for name,digest in lock['files'].items():
  p=(D/name).resolve()
  require(p.is_relative_to(D) and p.is_file() and sha(p.read_bytes())==digest,'Changed input '+name)
 m=read('site/manifest/index.html')
 require(m['release']==lock['release']and m['packages']==read('packages.json'),'manifest')
 require(m['demos']==[f'{i:03}'for i in range(1,340)]and set(m['packages'])==set(m['demos']),'STT')
 for i,x in m['packages'].items():
  require(x['status']=='PUBLIC_DISTRIBUTION_READY' and x['name'].startswith(i+'-')and re.fullmatch('[0-9a-f]{64}',x['sha256'])and x['size']>0,'distribution '+i)
 for target,x in lock['workers'].items():
  require(target in ('theme','theme-staging')and x['worker']==target,'scope')
  for k in ['target','previous']:uuid.UUID(x[k])
 print('VALID 339',sha(raw),flush=True)
 return lock,sha(raw)
class NoRedirect(http.HTTPRedirectHandler):
 def redirect_request(self,*args):return None
def run(op,worker):
 lock,digest=validate()
 x=lock['workers'][worker]
 reverse=op=='rollback'
 source,target=(x['target'],x['previous']) if reverse else (x['previous'],x['target'])
 scope=':'.join([worker,op,target,digest])
 print('Plan',scope)
 if op=='validate':return
 require(op in ('deploy','rollback','verify'),'operation')
 if op!='verify':
  require(os.getenv('OWNER_SCOPE')==scope==os.getenv('REQUEST_SCOPE'),'Missing explicit owner approval')
 a=os.environ['CLOUDFLARE_ACCOUNT_ID']
 require(re.fullmatch('[a-f0-9]{32}',a),'account')
 def api(name,path,body=None):
  url='https://api.cloudflare.com/client/v4/accounts/'+a+'/workers/scripts/'+name+'/'+path
  req=http.Request(url,headers={'Authorization':'Bearer '+os.environ['CLOUDFLARE_API_TOKEN'],'Content-Type':'application/json'},data=json.dumps(body).encode() if body else None)
  with http.build_opener(NoRedirect).open(req,timeout=25)as r:v=json.load(r)
  require(v['success'],'Cloudflare error')
  return v['result']
 def active(name,v):return api(name,'deployments')['deployments'][0]['versions']==[dict(version_id=v,percentage=100)]
 def bindings(v):return {b['name']:b for b in api(worker,'versions/'+v)['resources']['bindings']}
 require(bindings(source)==bindings(target),'binding drift')
 if active(worker,target):print('Already active');return
 require(op!='verify'and active(worker,source),'Unexpected active version')
 if worker=='theme'and not reverse:require(active('theme-staging',lock['workers']['theme-staging']['target']),'staging mismatch')
 api(worker,'deployments',dict(strategy='percentage',versions=[dict(version_id=target,percentage=100)]))
 time.sleep(4)
 require(active(worker,target),'verify deployment')
 print('Active',target)
if __name__=='__main__':run(*sys.argv[1:])
