import sys,json,concurrent.futures,urllib.request as u,hashlib,time
from pathlib import Path
keys=json.loads((Path(sys.argv[1])/'keys.json').read_bytes())
def read(item):
 k,name=item
 for i in range(4):
  try:
   r=u.urlopen(u.Request('https://img.1gom.dev/screenshot/'+k[:3],headers={'User-Agent':'1GOM-Release-Verification/1.0'}),timeout=18)
   assert r.headers.get_content_type()=='image/webp' and hashlib.sha256(r.read()).hexdigest()+'.webp'==name,k
   return k
  except Exception:
   if i==3:raise
   time.sleep(i+1)
with concurrent.futures.ThreadPoolExecutor(10)as pool:
 for k in pool.map(read,sorted(keys.items())):print(k,flush=True)
