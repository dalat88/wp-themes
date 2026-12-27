"""Incremental fallback only. Read trusted WordPress main fragments from an approved capture list."""
from pathlib import Path
import gzip,hashlib,json,re,html
from html.parser import HTMLParser
class Safe(HTMLParser):
 def handle_starttag(self,tag,attrs):
  if tag not in 'p i path strong em div img figure s td li span th meter tr time article circle section dl g header h2 label a h1 br rect text b small figcaption dt table tbody nav input ul summary dd details h3 ol thead svg button'.split():raise ValueError(tag)
  for k,v in attrs:
   if k.startswith('on')or k in ('style','srcset','formaction','action','srcdoc','xlink:href')or v and 'url('in v.lower():raise ValueError(k)
   if k=='href' and not re.fullmatch('(?:/'+self.st+'/(?:[a-z0-9_-]+/)*(?:[?][a-z0-9_=&-]+)?(?:#[a-z0-9_-]+)?|#[a-z0-9_-]+)',v):raise ValueError(v[:80])
   if k=='src' and not re.fullmatch(r'(?:https://img[.]383[.]im/(?:teams|leagues|players|flags|coaches)/[a-zA-Z0-9_-]+[.]webp|/video-covers/[a-zA-Z0-9_-]{11}[.]jpg)',v):raise ValueError(v)
 def handle_endtag(self,tag):self.handle_starttag(tag,())
 def handle_comment(self,data):raise ValueError('comment')
def refresh(out,records,stamp):
 p=out/'bundles.json';b=json.loads(p.read_bytes());buf=bytearray()
 for st,slug,key,fragment in records:
  if not key.startswith('/'+st+'/')or not re.fullmatch('[0-9]{3}',st):raise ValueError(key)
  fragment=fragment.replace('http://theme.local/'+slug+'/', '/'+st+'/')
  fragment=re.sub(r'src="https://i[.]ytimg[.]com/vi/([A-Za-z0-9_-]{11})/mqdefault[.]jpg"',r'src="/video-covers/\1.jpg" data-youtube="\1"',fragment)
  if re.search('theme[.]local|wp-admin|wp-content|nonce|secret|token|/Users/|wp-config|[<]!',fragment,re.I):raise ValueError(key)
  parser=Safe();parser.st=st;parser.feed(fragment);parser.close()
  part,start,length=b['entries'][key]
  chunk=(out/'site/parts'/(b['parts'][part]+'.bin')).read_bytes()
  if hashlib.sha256(chunk).hexdigest()!=b['parts'][part]:raise ValueError('checksum')
  raw=gzip.decompress(chunk[start:start+length]).decode()
  updated,n=re.subn(r'(<main\b[^>]*>).*?(</main>)',lambda m:m[1]+fragment+m[2],raw,flags=re.S)
  if n!=1:raise ValueError(key)
  z=gzip.compress(updated.encode(),mtime=0)
  b.setdefault('captured',{})[key]=stamp
  b['entries'][key]=[len(b['parts']),len(buf),len(z)]
  buf.extend(z)
 if not buf:return
 h=hashlib.sha256(buf).hexdigest()
 (out/'site/parts'/(h+'.bin')).write_bytes(buf)
 b['parts'].append(h)
 tmp=p.with_suffix('.next');tmp.write_text(json.dumps(b,separators=(',',':')));tmp.replace(p)
 return h
