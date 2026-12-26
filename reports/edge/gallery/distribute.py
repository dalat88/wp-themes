"""Write new public packages only to data/theme/ and verify R2's MD5 for each exact file."""
import json,sys,os,hashlib,concurrent.futures,urllib.request as u,tomllib,time,re
from pathlib import Path
out=Path(sys.argv[1]);records=json.loads((out/'packages.json').read_bytes())
base='https://api.cloudflare.com/client/v4/accounts/'+os.environ['CLOUDFLARE_ACCOUNT_ID']+'/r2/buckets/data/objects'
auth={'Authorization':'Bearer '+tomllib.loads((Path.home()/'.wrangler/config/default.toml').read_text())['oauth_token']}
def listing():
 rows=json.load(u.urlopen(u.Request(base+'?prefix=theme%2F&per_page=500',headers=auth),timeout=30))
 assert rows.get('success') and not (rows.get('result_info')or{}).get('cursor')
 return {x['key']:x for x in rows['result']}
old=listing()
def publish(item):
 st,m=item;name=m['name']
 assert re.fullmatch(st+'-[a-z0-9-]+\\.zip',name) and m['status']=='PUBLIC_DISTRIBUTION_READY'
 body=(out/'packages'/name).read_bytes()
 assert len(body)==m['size'] and hashlib.sha256(body).hexdigest()==m['sha256']
 key='theme/'+name; etag=hashlib.md5(body,usedforsecurity=False).hexdigest()
 if key in old:
  assert old[key]['etag'].strip('"')==etag,key
  return key,etag
 for attempt in range(4):
  try:
   with u.urlopen(u.Request(base+'/'+key,data=body,method='PUT',headers={**auth,'Content-Type':'application/zip','Content-Disposition':'attachment; filename="'+name+'"'}),timeout=100)as r:
    assert r.status==200
   return key,etag
  except u.HTTPError as e:
   if e.code not in [429,500,502,503,504] or attempt==3:raise
   time.sleep(4*(attempt+1))
  except (TimeoutError,u.URLError):
   if attempt==3:raise
checks={}
with concurrent.futures.ThreadPoolExecutor(8)as pool:
 for key,etag in pool.map(publish,sorted(records.items())):
  checks[key]=etag
  if len(checks)%25==0:print(len(checks),flush=True)
current=listing()
for key,h in checks.items():assert current[key]['etag'].strip('"')==h,key
print(len(checks),'R2_OK')
