"""Recover source into an empty NEW sibling directory. No network or activation."""
import argparse,hashlib,json,shutil,os,sys
from pathlib import Path as P
repo=P(__file__).resolve().parents[1]
reports=repo/'reports'
def check(ok,item):
 if not ok:raise SystemExit('STOP: '+str(item))
def digest(b):return hashlib.sha256(b).hexdigest()
def read(p):return json.loads(p.read_bytes())
def safe(root,name):
 p=root/name
 check(not P(name).is_absolute()and '..'not in P(name).parts and p.resolve().is_relative_to(root.resolve()),name)
 return p
def unpack(name):
 return json.loads((reports/name).read_bytes().split(b'__halt_compiler();',1)[1])
arg=argparse.ArgumentParser(description=__doc__)
arg.add_argument('destination',type=P)
arg.add_argument('--artifacts',type=P,help='Optional trusted Local phase2-local/production directory. Reads only the approved manifest and three generated files.')
args=arg.parse_args()
root=args.destination.expanduser().resolve()
check(not root.exists()and not root.is_relative_to(repo),'use a fresh directory outside checkout')
os.umask(0o077)
bundle=unpack('restore-core.php')
idx=json.loads(bundle['source-index.json'][1])
for n,h in idx['files'].items():check(digest(safe(reports,n).read_bytes())==h,n)
for f in repo.rglob('*'):
 if '.git' in f.parts:continue
 check(not f.is_symlink(),f)
root.mkdir(parents=True)
themes=root/'app/public/wp-content/themes'
shutil.copytree(repo,themes,ignore=shutil.ignore_patterns('.git','.DS_Store','__pycache__','*.pyc'))
written={}
def write(name,data,h=None):
 p=safe(root,name)
 if h is not None:check(digest(data)==h,name)
 if p.exists():check(p.read_bytes()==data,name)
 else:
  p.parent.mkdir(parents=True,exist_ok=True)
  p.write_bytes(data)
 written[name]=digest(data)
for n,(h,s)in bundle.items():write(n,s.encode(),h)
r=unpack('recovery.php')
for n,s in r['source'].items():write(n,s.encode())
for n,(ref,h)in {**r['links'],**idx['links']}.items():
 check(ref not in idx['excluded'],ref)
 write(n,safe(themes,ref).read_bytes(),h)
for name,target in {
 'owner-center':'package-center/owner-center','package-center':'package-center/tools',
 'package-rc':'package-center/rc-manager','static-demo-v11':'static-demo-v1/exporter',
 'package-builder-v1':'package-local-v1/tools','phase2-article':'theme-src/phase2/branch/smart-articles'
}.items():
 for n,(h,s)in unpack(name+'.php').items():write(target+'/'+n,s.encode(),h)
for folder in ['gallery','on-demand','hybrid-pilot']:
 src=reports/('edge/gallery'if folder=='gallery'else folder)
 shutil.copytree(src,root/'theme-src/tools'/folder,ignore=shutil.ignore_patterns('__pycache__','*.pyc'))
for n in ('AGENTS.md','CLAUDE.md'):
 for parent in [root,root/'app/public']:shutil.copyfile(repo/n,parent/n)
ids=read(root/'theme-ids.json')
check(len(ids)==339 and len(list(root.glob('theme-*/sites/*/site.json')))==339,'339 site sources')
for slug in ids.values():check((safe(themes,slug)/'style.css').is_file(),slug)
lab=root/'phase2-local';worker=lab/'production/deploy'
sites=read(worker/'contracts.json')['sites']
check(set(sites)=={str(i).zfill(3)for i in range(1,340)},'STT')
for st,site in sites.items():check(site['id'] in {slug[:3] for slug in ids.values()},st)
if args.artifacts:
 original=args.artifacts.expanduser().resolve()
 m=safe(original,'manifest.json').read_bytes()
 write('phase2-local/production/manifest.json',m,read(lab/'production/release-manifest.json')['manifest'])
 for n in ['routes.json','keys.json','site/index.html']:
  write('phase2-local/production/deploy/'+n,safe(original,'deploy/'+n).read_bytes(),json.loads(m)[n])
 write('doi-soat/data-quality-339-20261227/video/stable/public/routes.json',(worker/'routes.json').read_bytes())
for n,h in read(lab/'filters/patch.json').items():check(digest((lab/'filters/worker'/n).read_bytes())==h,n)
for n,h in written.items():check(digest((root/n).read_bytes())==h,n)
(root/'restored-source.json').write_text(json.dumps(written,indent=1))
print('SOURCE OK',len(written),'files,',len(sites),'sites. Release assets and secrets are not installed.')
for n in idx['excluded']:print('LOCAL SECURITY REVIEW:',n)

