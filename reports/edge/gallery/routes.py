"""Verify release mapping and collect only approved routing metadata."""
import re,json,hashlib,html,os,collections
from pathlib import Path
def build_routes(cards,meta,out):
 static=Path(os.environ['STATIC'])
 packages=Path(os.environ['PACKAGES'])
 read=lambda p: json.loads(p.read_bytes())
 manifest=read(static/'manifest.json')['themes']
 hashes=read(static/'checksum.json')
 idx=read(packages/'index.json')
 info=read(packages/'manifest.json')
 assert len(info)==len(manifest)==len(idx)==339
 sites={}
 titles=collections.defaultdict(collections.Counter)
 count=0
 for c,t in zip(cards,meta):
  st=t['stt'];i=t['id'];m=manifest[i];k=idx[st]
  assert k['id']==i and st==m['stt'] and m['build']==t['build']==k['build']==info[i]['build'] and t['zip']==k['zip_sha256']
  assert not info[i]['DISTRIBUTION_READY'] and not info[i]['API_READY']
  paths=[];labels={};dynamic=set()
  for p in m['pages']:
   path=p['path'];file=path[1:]+'index.html'
   assert path.startswith('/'+st+'/') and hashes[file]==p['hash']
   raw=(static/'public'/file).read_bytes()
   assert hashlib.sha256(raw).hexdigest()==p['hash']
   count+=1
   slug=path[5:-1]
   if p['kind']=='home':
    root=raw.decode()
   elif p['kind'] in ('page','cat') and re.fullmatch('[a-z0-9-]+(?:/[a-z0-9-]+)*',slug):
    paths.append(slug)
   elif '/' in slug:dynamic.add(slug.split('/')[0])
  # Extract menu labels only from links to known, fixed internal pages.
  for link,body in re.findall(r'<a\b[^>]*?\shref="/'+st+r'/([a-z0-9/-]+)/"[^>]*>(.*?)</a>',root,re.S|re.I):
   if link not in paths:continue
   text=' '.join(html.unescape(re.sub(r'<[^>]+>',' ',body)).split()).strip(' →↗›»')
   if not 2<=len(text)<=44 or not re.fullmatch(r'[\w /&.,–+()\-]+',text) or re.search(r'\d{4}|\d/|[<>@]|\b(?:Hôm nay|Xem thêm)\b',text,re.I):continue
   titles[link][text]+=1
   labels.setdefault(link,text)
  sites[st]=dict(profile=t['group'],key=c['key'],name=c['name'],group=c['group'],paths=paths,labels=labels,dynamic=sorted(dynamic))
 assert count==10908 and len(sites)==339
 for site in sites.values():
  local=site.pop('labels')
  site['paths']={s:local.get(s) or (titles[s].most_common(1)[0][0] if titles[s] else s.replace('-',' ').capitalize()) for s in site['paths']}
  assert site['paths']
 print(count,'verified',sum(len(t['paths']) for t in sites.values()),'fixed links')
 (out/'routes.json').write_text(json.dumps(sites,ensure_ascii=False,separators=(',',':')))
