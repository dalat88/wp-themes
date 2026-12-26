"""Run in the private evidence directory after matrix.cjs and browser.cjs."""
import json,csv,re,urllib.request
from pathlib import Path
H=Path.home()/'Public/theme'
themes=json.loads((H/'static-demo-v1/current/manifest.json').read_text())['themes']
rows=sorted(map(json.loads,open('matrix.ndjson')),key=lambda r:r['st'])
browser={t['st']:t for t in map(json.loads,open('browser.ndjson'))}
assert len(rows)==len(themes)==339 and len({r['st'] for r in rows})==339
with open('tracker.csv','w',encoding='utf-8-sig') as f:
 w=csv.writer(f)
 w.writerow(['STT','ID','name','profile','build','home','sub','path','not_in_export','candidates','cross','browser','review','release'])
 for r in rows:
  st=r['st'];t=themes[r['id']];h=r['home'];c=r['child'];b=browser.get(st)
  assert t['stt']==st and all(p['code']==200 and p['mode']=='WP_LOCAL' and p['path'].startswith('/'+st+'/') for p in (h,c))
  ok=b and b.get('home')==b.get('child')==200 and not b.get('failure') and not b['errors'] and b['overflow']==[0]*4
  w.writerow([st,r['id'],t['name'],r['profile'],t['build'],h['code'],c['code'],c['path'],int(c['path'] not in {x['path'] for x in t['pages']}),r['candidates'],h['cross']+c['cross'],'OK' if ok else 'CHECK' if b else 'NOT_SAMPLED','CHECK_URL' if h['leak'] or c['leak'] else '', 'PUBLIC_BLOCKED'])
with open('pilot-links.csv','w',encoding='utf-8-sig') as f:
 w=csv.writer(f);w.writerow(['route','mode','status','previous_disabled','current_disabled','labels'])
 for t in csv.DictReader(open(H/'doi-soat/hybrid-live-5-20261226/tracker.csv',encoding='utf-8-sig')):
  k='/'+t['STT']+'/'+t['path']
  with urllib.request.urlopen('http://127.0.0.1:24896'+k,timeout=30) as response:
   main=response.read().decode().partition('<main')[2].partition('</main>')[0]
   assert main
   w.writerow([k,response.headers['X-Render-Mode'],response.status,t['disabled'],main.count('data-demo-disabled'),','.join(re.findall(r'data-demo-disabled="\w+"[^>]*>([^<]{1,30})',main))])
