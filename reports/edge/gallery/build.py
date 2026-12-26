import hashlib,json,subprocess,sys,csv,concurrent.futures,os,shutil,re
from pathlib import Path
here=Path(__file__).resolve().parent
root=Path(os.environ['THEMES']).resolve()
edge=root/'reports/edge'
sys.path.insert(0,str(edge))
from release import groups
out=Path(sys.argv[1]).resolve()
site=out/'site'
for p in [site/'thumb',out/'media',site/'guide',site/'manifest']:p.mkdir(parents=True,exist_ok=True)
mapping=list(csv.DictReader(open(root/'reports/theme-order.csv',encoding='utf-8-sig')))
meta=json.loads((edge/'catalog.json').read_bytes())
assert len(mapping)==len(meta)==339 and not json.loads((edge/'rights.json').read_bytes())
sha=lambda b:hashlib.sha256(b).hexdigest()
def prepare(item):
 n,(m,t)=item
 k=m['sample_slug']
 assert re.fullmatch(f'{n:03}-[a-z0-9-]+',k) and m['theme_id']==t['id'] and t['name']==m['brand'] and t['stt']==k[:3]
 assert re.fullmatch('[0-9]{3}-[a-z0-9-]+',m['theme_slug'])
 image,=(root/m['theme_slug']).glob('screenshot.*')
 assert not image.is_symlink() and image.suffix in ['.jpg','.png']
 def render(size,quality,folder):
  data=subprocess.check_output(['magick',str(image),'-auto-orient','-resize',str(size)+'x>','-strip','-quality',str(quality),'webp:-'])
  name=sha(data)+'.webp'
  (folder/name).write_bytes(data)
  return name
 return dict(key=k,name=t['name'],group=groups[t['group']],version=t['version'],thumb=render(640,81,site/'thumb'),cover=render(1200,91,out/'media'))
with concurrent.futures.ThreadPoolExecutor(4) as pool: cards=list(pool.map(prepare,enumerate(zip(mapping,meta),1)))
assert len({c['cover'] for c in cards})==339
(out/'keys.json').write_text(json.dumps({c['key']:c['cover'] for c in cards}))
if '--images-only' in sys.argv:sys.exit(0)
from routes import build_routes
build_routes(cards,meta,out)
shutil.copy(here/'demo.mjs',out/'demo.mjs')
packages=json.loads((out/'packages.json').read_bytes())
for c in cards:c['ready']=c['key'][:3] in packages
html=(here/'index.html').read_text().replace('__CARDS__',json.dumps(cards,ensure_ascii=False).replace('<',r'\u003c'))
(site/'index.html').write_text(html)
(site/'_headers').write_text("/*\n  X-Robots-Tag: noindex, nofollow, noarchive\n  Referrer-Policy: no-referrer\n  X-Content-Type-Options: nosniff\n  Content-Security-Policy: default-src 'self'; img-src 'self' https://img.1gom.dev; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline' https://static.cloudflareinsights.com/beacon.min.js/; frame-ancestors 'none'; base-uri 'none'; object-src 'none'; form-action 'self'\n/thumb/*\n  Cache-Control: public,max-age=31536000,immutable\n/manifest/\n  Content-Type: application/json\n")
shutil.copy(edge/'guide.html',site/'guide/index.html')
shutil.copy(here/'worker.mjs',out/'worker.mjs')
(out/'keys.json').write_text(json.dumps({c['key']:c['cover'] for c in cards}))
from assemble import assemble
version=sha((out/'packages.json').read_bytes()+assemble(here,out)+(out/'routes.json').read_bytes()+(out/'demo.mjs').read_bytes()+html.encode()+(out/'worker.mjs').read_bytes()+(site/'_headers').read_bytes()+(site/'guide/index.html').read_bytes())
(site/'manifest/index.html').write_text(json.dumps(dict(release=version,covers=339,navigation=339,demos=[t['stt'] for t in meta],static_pages=10908,live='partial',packages=packages)))
print(version)
