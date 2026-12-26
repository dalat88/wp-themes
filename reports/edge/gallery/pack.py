import json,os,re,html,hashlib,gzip,concurrent.futures,sys,collections,urllib.parse as url
from pathlib import Path
D=Path(sys.argv[1]);root=Path(os.environ['STATIC']);captures=Path(os.environ['CAPTURES'])
load=lambda f:json.loads(f.read_bytes())
sha=lambda b:hashlib.sha256(b).hexdigest()
m=load(root/'manifest.json')['themes'];checks=load(root/'checksum.json')
folder=D/'objects';folder.mkdir(exist_ok=True)
unsafe=re.compile(rb'(?i)(TEST_ONLY|/Users/|/private/tmp/|theme\.local|wp-config\.php|BEGIN .*PRIVATE KEY|(?:nonce|secret|access_token|api_key)["\x27]?\s*[:=]\s*["\x27][A-Za-z0-9_-]{6,})')
links=re.compile(r'<a\s[^>]*>',re.I)
href=re.compile(r"""\shref=(["'])(.*?)\1""",re.I)
def convert(i):
 t=m[i];st=t['stt'];pre='/'+st+'/';home=captures/i
 rows={x['final']:x for x in load(home/'routes.json') if x['code']==200 and x['build']==t['build']}
 bag=[];count=collections.Counter();families=set()
 for page in t['pages']:
  path=page['path'];b=(root/'public'/path[1:]/'index.html').read_bytes()
  assert sha(b)==checks[path[1:]+'index.html']==page['hash'] and path.startswith(pre)
  raw=(home/rows[page['wp']]['file']).read_text()
  src=links.findall(raw);s=b.decode()
  slug='/'+page['wp'].split('/')[1]+'/'
  it=iter(src)
  def fix(match):
   tag=match[0];orig=next(it)
   if 'data-demo-disabled' not in tag:return tag
   a=href.search(orig)
   if not a:return tag
   u=url.urlsplit(url.urljoin(page['wp'],html.unescape(a[2])))
   if u.netloc not in ('','theme.local') or u.scheme not in ('','http','https') or not u.path.startswith(slug):return tag
   local=u.path[len(slug):]
   if local and not re.fullmatch('(?:[a-z0-9_-]+/)+',local):return tag
   if re.search(r'(^|/)(wp-|dang-|admin|tai-khoan|mat-khau|login|logout|register|download|api/|feed/|tim-kiem)',local):return tag
   if u.query and not re.fullmatch(r'(?:[a-z_-]{1,24}=[a-zA-Z0-9_-]{1,80}&?){1,6}',u.query):return tag
   if u.fragment and not re.fullmatch('[a-zA-Z0-9_-]+',u.fragment):return tag
   new=pre+local+('?'+u.query if u.query else '')+('#'+u.fragment if u.fragment else '')
   if local.count('/')>=2:families.add(local.split('/')[0])
   count['restored']+=1
   return re.sub(r' data-demo-disabled="[^"]*" role="(?:link|button)" tabindex="0" (?:aria-disabled="true"|aria-label="Xem giới hạn của bản demo") title="Ngoài phạm vi bản xem thử"',lambda _: ' href="'+html.escape(new,quote=True)+'"',tag)
  if len(src)==len(links.findall(s)):s=links.sub(fix,s)
  else:count['alignment']+=1
  s=re.sub(r'<script type="application/json" id="demo-routes">[^<]*</script><script src="/assets/[a-f0-9]{64}.js"></script>', '<script src="/demo-ui.js"></script>',s)
  assert '/demo-ui.js'in s,path
  s=s.replace("connect-src 'none'","connect-src 'self'").replace(' https://i.ytimg.com','')
  s=re.sub(r'https?://i\.ytimg\.com/[^ <"\x27]+','data:,',s)
  b=s.encode()
  assert not unsafe.search(b),path
  count['blocked']+=s.count('data-demo-disabled=')
  bag.append((path,gzip.compress(b,compresslevel=5,mtime=0)))
 return bag,count,st,sorted(families)
parts=[];entries={};buf=bytearray()
def finish():
 if not buf:return
 h=sha(buf);(folder/h).write_bytes(buf);parts.append(h);buf.clear()
def add(k,b):
 if len(buf)+len(b)>8000000:finish()
 assert k not in entries
 entries[k]=[len(parts),len(buf),len(b)]
 buf.extend(b)
for key in sorted(set(x for t in m.values()for x in t['assets'])):
 assert re.fullmatch('/assets/[a-f0-9]{64}\\.[a-z0-9]+',key)
 b=(root/'public'/key[1:]).read_bytes();assert sha(b)==Path(key).stem
 if key.endswith(('.css','.js','.svg')):assert not unsafe.search(b)
 add(key,b)
finish()
stats=collections.Counter();families={}
with concurrent.futures.ThreadPoolExecutor(5)as ex:
 for n,(bag,c,st,fam)in enumerate(ex.map(convert,sorted(m)),1):
  for path,b in bag:add(path,b)
  stats.update(c);families[st]=fam
  if n%50==0:print(n,stats,flush=True)
finish()
assert len(entries)==10908+6227
(D/'bundles.json').write_text(json.dumps(dict(parts=parts,entries=entries,families=families),separators=(',',':')))
print(len(parts),len(entries),stats)
