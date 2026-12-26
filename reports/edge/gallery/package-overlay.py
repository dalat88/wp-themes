"""Replace only the package registry, matching catalog versions and release hash."""
from pathlib import Path
import json,hashlib,sys,shutil
base,patch,out=map(Path,sys.argv[1:])
sha=lambda b:hashlib.sha256(b).hexdigest()
read=lambda p:json.loads(p.read_bytes())
records=read(patch/'packages.json')
prior=read(base/'packages.json')
changes=read(patch/'patch.json')
assert len(records)==339 and records.keys()==prior.keys()
assert {i for i in records if prior[i]!=records[i]}==set(changes)
assert not (base/'site/samples').exists() and not (base/'site/qa').exists()
out.mkdir()
for f in base.iterdir():
 if f.suffix in ('.mjs','.json','.jsonc') and f.is_file():shutil.copyfile(f,out/f.name)
shutil.copytree(base/'site',out/'site')
shutil.copyfile(patch/'packages.json',out/'packages.json')
for i,(_,_,file) in changes.items():
 assert records[i]['name']==file and sha((patch/'packages'/file).read_bytes())==records[i]['sha256']
site=out/'site'
page=site/'index.html'
html=page.read_text()
before,raw=html.split('const cards=',1)
cards,n=json.JSONDecoder().raw_decode(raw)
assert {x['key'][:3]for x in cards}==set(records)
for x in cards:x['version']=records[x['key'][:3]]['version']
page.write_text(before+'const cards='+json.dumps(cards,ensure_ascii=False).replace('<',r'\u003c')+raw[n:])
parts=b''.join(hashlib.sha256((out/p).read_bytes()).digest()for p in ['shared.mjs','contracts.json','fixture-index.json','detail.mjs','videos.json','market.mjs','bundles.json','pilot.mjs','scores.mjs','bar.mjs','adapter.mjs','site/demo-ui.js'])
m=site/'manifest/index.html'
meta=read(m)
assert meta['packages']==prior
meta.update(packages=records,release=sha((out/'packages.json').read_bytes()+parts+b''.join((out/p).read_bytes() for p in ['routes.json','demo.mjs','site/index.html','worker.mjs','site/_headers','site/guide/index.html'])))
m.write_text(json.dumps(meta))
print(meta['release'])
