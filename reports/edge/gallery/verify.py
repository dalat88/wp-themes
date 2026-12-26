from pathlib import Path
import base64,json,sys,hashlib,concurrent.futures,urllib.request as u,time
review=sys.argv[1]=='review'
base='https://gallery-review-339.frosty-snow-fc82.workers.dev' if review else 'https://demo.1gom.dev'
out=Path(sys.argv[2])
headers={'User-Agent':'1GOM-Release-Verification/1.0'}
if review:
 secret=json.loads((Path.home()/'Public/theme/package-center/owner-private/staging-access.json').read_bytes())['STAGING_ACCESS']
 headers['Authorization']='Basic '+base64.b64encode(('review:'+secret).encode()).decode()
 try:u.urlopen(u.Request(base,headers={'User-Agent':'1GOM-Release-Verification/1.0'}));raise ValueError('missing auth')
 except u.HTTPError as e:assert e.code==401
def get(k):
 for i in range(3):
  try:
   with u.urlopen(u.Request(base+k,headers=headers),timeout=18) as r:
    assert r.status==200
    return r.read()
  except Exception:
   if i==2:raise
   time.sleep(2)
assert json.loads(get('/manifest/'))==json.loads((out/'site/manifest/index.html').read_bytes())
assert get('/').count(b'"key":')==339
for k in ['/review/','/download/001/','/api/','/cover/000.webp']:
 try:get404=u.urlopen(u.Request(base+k,headers=headers));raise ValueError(k)
 except u.HTTPError as e:assert e.code==404
def verify(item):
 path,name=item
 assert hashlib.sha256(get(path)).hexdigest()+'.webp'==name,path
pairs=[('/cover/'+k+'.webp',n)for k,n in json.loads((out/'keys.json').read_bytes()).items()]+[('/thumb/'+x.name,x.name)for x in (out/'site/thumb').glob('*.webp')]
assert len(pairs)==678
with concurrent.futures.ThreadPoolExecutor(10)as pool:
 for n,_ in enumerate(pool.map(verify,pairs),1):
  if n%100==0 or n==678:print(n,'SHA OK',flush=True)
