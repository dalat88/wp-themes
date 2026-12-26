"""Upload only the immutable catalog covers in keys.json using the signed-in Wrangler account."""
import json,sys,os,hashlib,concurrent.futures,urllib.request as u,tomllib,time
from pathlib import Path
out=Path(sys.argv[1]);keys=json.loads((out/'keys.json').read_bytes())
assert len(keys)==len(set(keys.values()))==339
base='https://api.cloudflare.com/client/v4/accounts/'+os.environ['CLOUDFLARE_ACCOUNT_ID']+'/r2/buckets/theme-gallery-1gom-339/objects'
auth={'Authorization':'Bearer '+tomllib.loads((Path.home()/'.wrangler/config/default.toml').read_text())['oauth_token']}
existing={row['key'] for row in json.load(u.urlopen(u.Request(base+'?prefix=covers%2F&limit=1000',headers=auth),timeout=20))['result']}
def put(name):
 b=(out/'media'/name).read_bytes()
 assert hashlib.sha256(b).hexdigest()+'.webp'==name
 if 'covers/'+name in existing:return
 for attempt in range(4):
  try:
   r=u.urlopen(u.Request(base+'/covers/'+name,data=b,method='PUT',headers={**auth,'Content-Type':'image/webp'}),timeout=25)
   assert r.status==200
   return
  except u.HTTPError as e:
   if e.code not in [429,500,502,503,504] or attempt==3:raise
   time.sleep(3*(attempt+1))
with concurrent.futures.ThreadPoolExecutor(5)as pool:
 for n,_ in enumerate(pool.map(put,keys.values()),1):
  if n%50==0 or n==339:print(n,flush=True)
