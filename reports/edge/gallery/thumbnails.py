"""Restore YouTube thumbnails from verified static pages to Worker assets."""
import os,json,hashlib,re,sys,concurrent.futures,urllib.request as u
from pathlib import Path
out=Path(sys.argv[1]);root=Path(os.environ['STATIC'])
checks=json.loads((root/'checksum.json').read_bytes())
dest=out/'site'/'video-covers';dest.mkdir(exist_ok=True)
index={}
for path in json.loads((out/'bundles.json').read_bytes())['entries']:
 if not path.endswith('/'):continue
 key=path[1:]+'index.html'
 body=(root/'public'/key).read_bytes()
 if b'i.ytimg.com/vi/' not in body:continue
 assert hashlib.sha256(body).hexdigest()==checks[key]
 ids=re.findall(r'<img [^>]*?\bsrc="https://i\.ytimg\.com/vi/([\w-]{11})/',body.decode(),re.ASCII)
 if ids:
  assert b'src="data:,"' not in body
  index[path]=ids
ids=sorted(set(sum(index.values(),[])))
def get(i):
 file=dest/(i+'.jpg')
 if file.exists():return
 for size in ('mqdefault','hqdefault','default'):
  try:
   with u.urlopen('https://i.ytimg.com/vi/'+i+'/'+size+'.jpg',timeout=8) as r:
    data=r.read(500001)
    if r.status==200 and data.startswith(b'\xff\xd8') and data.endswith(b'\xff\xd9') and len(data)<500000:
     file.write_bytes(data);return
  except OSError:pass
 print('Missing thumbnail',i)
with concurrent.futures.ThreadPoolExecutor(6)as pool:list(pool.map(get,ids))
ready={p.stem:hashlib.sha256(p.read_bytes()).hexdigest()for p in sorted(dest.glob('*.jpg'))}
assert set(ready)<=set(ids)
(out/'videos.json').write_text(json.dumps(dict(index=index,ready=ready),separators=(',',':')))
print('pages, images, videos, downloaded',len(index),sum(map(len,index.values())),len(ids),len(ready))
