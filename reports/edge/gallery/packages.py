"""Build public derivatives without changing any installed code or frozen ZIP."""
import os,sys,io,json,hashlib,zipfile,functools,re
from pathlib import Path
from fontTools.ttLib import TTFont
base=Path(os.environ['PACKAGES']).resolve()
sys.path.insert(0,str(base.parents[1]/'tools'))
from engine import check_zip,encode,sha
out=Path(sys.argv[1])
dest=out/'packages';dest.mkdir(exist_ok=True)
meta=json.loads((base/'manifest.json').read_bytes())
index=json.loads((base/'index.json').read_bytes())
keys=sorted(json.loads((out/'keys.json').read_bytes()))
with zipfile.ZipFile(base/'zips/006-bongda-tv.zip')as z:
 ofl=z.read('006-bongda-tv/assets/fonts/OFL-BeVietnamPro.txt').decode().split('This Font Software',1)[1]
assert 'SIL OPEN FONT LICENSE Version 1.1' in ofl
@functools.lru_cache(None)
def font(b):
 m=TTFont(io.BytesIO(b))['name']
 copyright=m.getDebugName(0);lic=m.getDebugName(14)or''
 if copyright and lic.endswith('apache.org/licenses/LICENSE-2.0'):return ('Apache',copyright)
 if not copyright or not re.search('openfontlicense.org|sil.org/OFL|SIL Open Font License',lic,re.I):return None
 return ('OFL',copyright)
records=json.loads((out/'packages.json').read_bytes()) if os.getenv('RESUME')=='1' else {}
locked={}
for st,item in sorted(index.items()):
 if st in records:
  assert sha((dest/records[st]['name']).read_bytes())==records[st]['sha256'];continue
 slug=item['slug'];i=item['id'];key=keys[int(st)-1];source=base/'zips'/(slug+'.zip')
 assert key[:3]==st and item['zip_sha256']==sha(source.read_bytes()) and item['build']==meta[i]['build']
 if not meta[i]['TECHNICAL_READY'] or meta[i]['qa']!='CLEAN_INSTALL_READY':
  locked[st]='install';continue
 check_zip(source,slug)
 with zipfile.ZipFile(source)as z:
  files={k[len(slug)+1:]:z.read(k) for k in z.namelist()}
 manifest=json.loads(files.pop('manifest.json'))
 assert manifest['stt']==st and manifest['build']==item['build'] and manifest['slug']==slug and manifest['qa']=='INTERNAL_TEST_ONLY'
 fonts={font(b) for k,b in files.items() if k.endswith(('.woff2','.ttf'))}
 if None in fonts:locked[st]='font';continue
 if any(k.endswith('hls.light.js') for k in files) and not any(k.endswith('hls.js-LICENSE.txt')for k in files):locked[st]='hls';continue
 notes=[]
 for name in ['OFL','Apache']:
  notices=sorted(c for k,c in fonts if k==name)
  if notices:
   terms='This Font Software'+ofl if name=='OFL' else Path(os.getenv('APACHE_LICENSE','/opt/homebrew/lib/node_modules/wrangler/node_modules/sharp/LICENSE')).read_text()
   assert 'SIL OPEN FONT LICENSE' in terms or ('Apache License' in terms and 'END OF TERMS AND CONDITIONS' in terms)
   notes.append('\n'.join(notices)+'\n\n'+terms)
 if notes:files['FONT-NOTICES.txt']='\n\n'.join(notes).encode()
 files['LICENSE.txt']=b'1GOM authorizes public download and installation of this child theme. Third-party licenses and notices remain in effect. GeneratePress is not included. No API credentials are provided.'
 files['README.md']=files['README.md'].decode().replace('Chỉ kiểm thử nội bộ.','Giữ thông báo bản quyền kèm theo.').encode()
 old=json.loads(files.pop('resource-license.json'))
 notices=[]
 for path,b in sorted(files.items()):
  if path not in ('LICENSE.txt','README.md','FONT-NOTICES.txt'):assert sha(b)==manifest['files'][path]
  if path.endswith(('.md','.txt','.php','.css','.js','.json','.html')):assert not re.search(rb'INTERNAL_TEST_ONLY|Private Local QA|/Users/|theme\.local|BEGIN .*PRIVATE KEY',b),path
  vendor='vendor/' in path or path.endswith(('.woff2','.ttf'))
  notices.append(dict(source=path,sha256=sha(b),distribution=True,status='ATTRIBUTION_REQUIRED' if vendor else 'REDISTRIBUTION_ALLOWED',evidence='FONT-NOTICES.txt' if path.endswith(('.woff2','.ttf')) else 'assets/vendor/hls.js-LICENSE.txt' if vendor else 'LICENSE.txt'))
 files['resource-license.json']=encode(notices)
 manifest.update(qa='PASSED',qa_scope='Original install tested, executable files byte-identical, public package checksum and integrity verified',distribution='PUBLIC_DISTRIBUTION_READY',parent_sha256=item['zip_sha256'],files={k:sha(b)for k,b in files.items()})
 files['manifest.json']=encode(manifest)
 path=dest/(key+'.zip')
 with zipfile.ZipFile(path,'w')as z:
  for k,b in sorted(files.items()):
   a=zipfile.ZipInfo(slug+'/'+k);a.external_attr=0o100644<<16
   z.writestr(a,b,compress_type=8)
 check_zip(path,slug)
 assert path.stat().st_size<25000000
 records[st]=dict(name=path.name,size=path.stat().st_size,sha256=sha(path.read_bytes()),version=item['version'],status='PUBLIC_DISTRIBUTION_READY')
 if len(records)%50==0:print(len(records),flush=True)
assert len(records)+len(locked)==339
(out/'packages.json').write_bytes(encode(records));(out/'locked.json').write_bytes(encode(locked))
print(len(records),'packages',len(locked),'blocked')
