"""Create a routing index only from locally verified football metadata."""
import json,re,os,sys,collections
from pathlib import Path
cache=Path(os.environ['SPORT_CACHE'])
out=Path(sys.argv[1]);links=json.loads(Path(sys.argv[2]).read_bytes())
ids=set(links.values())
index={};conflicts=set()
for f in sorted(cache.glob('*.json')):
 m=json.loads(f.read_bytes());key=m['path']
 if not re.fullmatch(r'/football/(match/\d+/\d+|fixtures/\d{8}|leagues/\d+/20\d\d)\.json',key) or m['code']!=200:continue
 try:j=json.loads(f.with_suffix('').read_bytes())
 except (OSError,ValueError):continue
 meta=j.get('meta',{})
 if meta.get('sport')!='football':continue
 if '/match/' in key:
  if meta.get('type')!='match-detail' or key!='/football/match/%s/%s.json'%(meta['league'],meta['fixture']):continue
  field='info';rows=[j[field]]
 elif '/fixtures/' in key:
  if meta.get('type')!='fixtures' or not key.endswith(meta['date'].replace('-','')+'.json'):continue
  field='matches';rows=j[field]
 else:
  if meta.get('type')!='league-season' or key!='/football/leagues/%s/%s.json'%(meta['league'],meta['season']):continue
  field='fixtures';rows=j[field]
 for row in rows:
  x=dict(zip(j['schema'][field],row));fid=str(x['id'])
  if fid not in ids or not all(type(x[v])==int and x[v]>0 for v in ['lg','ss','h','a']):continue
  if field=='matches' and x['dt']!=meta['date'] or field=='fixtures' and (x['lg']!=meta['league'] or x['ss']!=meta['season']):continue
  if field=='info' and (x['id']!=meta['fixture'] or x['lg']!=meta['league']):continue
  r=index.setdefault(fid,[x['lg'],x['h'],x['a'],None,None])
  if r[:3]!=[x['lg'],x['h'],x['a']]:conflicts.add(fid)
  if field=='matches':r[3]=x['dt'].replace('-','')
  if field=='fixtures':r[4]=x['ss']
 for_local=os.environ.get('OFFLINE_SAMPLES')
 if for_local and field=='fixtures' and any(str(r[0]) in ids for r in rows):
  dst=Path(for_local)/key[1:];dst.parent.mkdir(exist_ok=True,parents=True)
  if not dst.exists():dst.write_bytes(f.with_suffix('').read_bytes())
for k in conflicts:index.pop(k)
(out/'fixture-index.json').write_text(json.dumps(index,separators=(',',':'),sort_keys=True))
print(len(index),len(conflicts),sum(1 for k,v in links.items() if k.startswith('/038/') and v in index))
