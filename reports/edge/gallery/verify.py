"""Verify a public release against the build from the same staging tests."""
import json,hashlib,urllib.request as u,sys
from pathlib import Path
out=Path(sys.argv[1])
def read(p,expected=200):
 try:r=u.urlopen(u.Request('https://demo.1gom.dev'+p,headers={'User-Agent':'1GOM-Release-Verification/1.0'}),timeout=40)
 except u.HTTPError as e:r=e
 assert r.status==expected,(p,r.status)
 return r.read()
m=json.loads(read('/manifest/'))
assert m==json.loads((out/'site/manifest/index.html').read_bytes())
html=read('/')
assert html.count(b'"key":')==339 and b'repeat(4,' in html and b'img.1gom.dev/screenshot/' in html
for p in ['/340/','/000/','/review/','/release/','/download/340/','/qa/005-bongda-tv.zip','/parts/'+json.loads((out/'bundles.json').read_bytes())['parts'][0]+'.bin']:
 read(p,404)
for p in ['/001/wp-admin/','/001/wp-json/']:read(p,403)
for st in ['001','146','339']:
 assert b'<demo-toolbar>' in read('/'+st+'/')
 if st in m['packages']:
  assert hashlib.sha256(read('/download/'+st+'/')).hexdigest()==m['packages'][st]['sha256']
print('OK',m['release'],len(m['demos']),len(m['packages']))
