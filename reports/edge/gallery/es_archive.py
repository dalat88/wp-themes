"""Export only public finished scores from the normalized season store. No streams or HTML."""
from pathlib import Path
import json,os,datetime
def prepare(site):
 base=Path(os.environ.get('ES_SEASON_ROOT',Path.home()/'Public/theme/live-center/site/wp-content/cache'))
 for st,slug in [('043','044-lpl'),('213','223-lien-minh-huyen-thoai'),('243','253-valorant'),('259','270-lck')]:
  p=base/slug/'season/rows.json'
  data=json.loads(p.read_bytes())
  out=[]
  for key,r in data['rows'].items():
   if r['state']!='ft':continue
   lg=r['league']
   if not (r['sport']=='esports' and str(r['id'])==key and key.isdecimal() and r['game']==('valorant' if st=='243' else 'lol') and lg['name']=={'043':'LPL','259':'LCK'}.get(st,lg['name'])):raise ValueError(st+': scope')
   out.append([r['id'],r['ts'],lg['id'],lg['name'],r['season'],r['stage'],*[[r[k][v] for v in ('id','name','score','win')]for k in ('home','away')]])
  if not out:raise ValueError(st+': empty')
  (site/('es-season-'+st+'.json')).write_text(json.dumps(dict(st=st,through=max(data['days']),rows=out),ensure_ascii=False,separators=(',',':')))
