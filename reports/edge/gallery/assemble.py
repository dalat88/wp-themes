from pathlib import Path
import os,json,hashlib,shutil
def assemble(here,out):
 from verified_badges import prepare
 prepare(out/'site')
 from es_archive import prepare as seasons
 seasons(out/'site')
 dest=out/'site/parts'
 dest.mkdir(exist_ok=True)
 for h in json.loads((out/'bundles.json').read_bytes())['parts']:
  b=(out/'objects'/h).read_bytes()
  assert hashlib.sha256(b).hexdigest()==h
  (dest/(h+'.bin')).write_bytes(b)
 tools=Path(os.environ['TOOLS'])
 pilot=(tools/'hybrid-pilot/live.mjs').read_text()
 guard="!['localhost','127.0.0.1'].includes(u.hostname)||env.ACCESS!=='LOCAL_PILOT'||"
 assert guard in pilot
 pilot=pilot.replace(guard,"!['demo.1gom.dev','127.0.0.1','localhost'].includes(u.hostname)||")
 assert pilot.count("main=detail(st,title,groups.map")==1 and pilot.count("clean(j.teams[r[1]][1])")==1
 pilot="import {badge} from './market.mjs'\n"+pilot.replace("main=detail(st,title,groups.map","main=detail(st,title,badge('leagues',id,36)+groups.map").replace("clean(j.teams[r[1]][1])","badge('teams',r[1],24)+clean(j.teams[r[1]][1])")
 import subprocess,sys
 subprocess.run([sys.executable,str(here/'thumbnails.py'),str(out)],check=True)
 for part in ['shared.mjs','contracts.json','fixture-index.json']:shutil.copy(here/part,out)
 shutil.copy(here/'detail.mjs',out)
 shutil.copy(here/'market.mjs',out)
 pilot+='\nexport {decode,esport,competitions}\n'
 (out/'pilot.mjs').write_text(pilot)
 src=(tools/'on-demand/worker.mjs').read_text()
 (out/'scores.mjs').write_text(src[:src.index('function checkRate')]+'\nexport {scores}\n')
 (out/'bar.mjs').write_text('export default '+json.dumps((here/'bar.html').read_text()))
 shutil.copy(here/'adapter.mjs',out)
 shutil.copy(here/'demo-ui.js',out/'site/demo-ui.js')
 return b''.join(hashlib.sha256((out/p).read_bytes()).digest() for p in ['shared.mjs','contracts.json','fixture-index.json','detail.mjs','videos.json','market.mjs','bundles.json','pilot.mjs','scores.mjs','bar.mjs','adapter.mjs','site/demo-ui.js',*sorted((out/'site').glob('es-season-*.json'))])
