import json,sys,os,hashlib,concurrent.futures,urllib.request as u,tomllib,time
from pathlib import Path
out=Path(sys.argv[1]);keys=json.loads((out/'keys.json').read_bytes())
assert len(keys)==len(set(keys.values()))==339
base='https://api.cloudflare.com/client/v4/accounts/'+os.environ['CLOUDFLARE_ACCOUNT_ID']+'/r2/buckets/img/objects'
auth={'Authorization':'Bearer '+tomllib.loads((Path.home()/'.wrangler/config/default.toml').read_text())['oauth_token']}
existing={row['key']:row for row in json.load(u.urlopen(u.Request(base+'?prefix=screenshot%2F&per_page=500',headers=auth),timeout=20))['result']}
print('already present',len(existing),flush=True)
def put(item):
 n,(key,name)=item
 st=f'{n:03}'
 assert key.startswith(st+'-')
 b=(out/'media'/name).read_bytes()
 assert hashlib.sha256(b).hexdigest()+'.webp'==name
 obj='screenshot/'+st
 if obj in existing:
  remote=u.urlopen(u.Request(base+'/'+obj,headers=auth),timeout=25).read()
  assert remote==b,'existing object differs '+st
  return
 for attempt in range(4):
  try:
   r=u.urlopen(u.Request(base+'/'+obj,data=b,method='PUT',headers={**auth,'Content-Type':'image/webp','Cache-Control':'public,max-age=3600'}),timeout=35)
   assert r.status==200
   return
  except u.HTTPError as e:
   if e.code not in [429,500,502,503,504] or attempt==3:raise
   time.sleep(3*(attempt+1))
with concurrent.futures.ThreadPoolExecutor(8)as pool:
 for n,_ in enumerate(pool.map(put,enumerate(sorted(keys.items()),1)),1):
  if n%50==0 or n==339:print(n,flush=True)
