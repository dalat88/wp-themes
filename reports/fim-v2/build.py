from pathlib import Path
import os,sys,shutil,json,subprocess,hashlib
lab=Path.home()/'Public/theme/app/public/.theme-work'
src=lab/'theme-src'
live=lab/'live-center'
core=src/'families/_core'
studio=Path.home()/'Downloads/fim-studio'
pack=studio/'.local/v2'
dest=studio/'.local/wp-stage'
php=os.environ.get('PHP_BIN',str(Path.home()/'Library/Application Support/Local/lightning-services/php-8.2.36+4/bin/darwin-arm64/bin/php'))
assert not list(src.glob('*claude*lock*'))
def put(name,data):
 p=t/name;p.parent.mkdir(parents=True,exist_ok=True)
 if isinstance(data,bytes):p.write_bytes(data)
 else:p.write_text(data)
def hashdir(t):
 return {str(p.relative_to(t)):hashlib.sha256(p.read_bytes()).hexdigest() for p in sorted(t.rglob('*')) if p.is_file()}
reg=json.loads((live/'fim-registry.json').read_text())
manifest={}
checks=[]
for k,d in reg.items():
 i=int(k)-351
 slug=d['slug']
 assert 0<=i<12 and slug==k+'-fim-'+str(i+2).zfill(3)
 pkg=pack/(d['code']+'-wp')
 t=dest/slug
 t.mkdir(exist_ok=True,parents=True)
 for f in core.rglob('*.php'):
  if f.parent==core or f.parent in [core/'parts',core/'inc/core']:
   put(f.relative_to(core),f.read_bytes())
 # Load the shared template module only. Core's editorial activation hooks seed posts.
 put('functions.php',(core/'functions.php').read_text().replace("require_once __DIR__ . '/inc/core/bootstrap.php';","require_once __DIR__.'/inc/site.php';\nrequire_once __DIR__.'/inc/core/templates.php';"))
 put('inc/site.php',"<?php defined('ABSPATH')||exit;\nconst BDL_SITE=['brand'=>'FIM','family'=>'fim','load'=>['setup','routes']];\nconst BDL_STORE='"+slug+"';")
 hooks=(src/'fim-v2/functions.php').read_text().replace("require_once __DIR__.'/inc/core/templates.php';",'')
 setup,route=hooks.split("add_action('template_redirect'",1)
 guard="<?php defined('ABSPATH')||exit;\n"
 put('inc/setup.php',setup)
 put('inc/routes.php',guard+"add_action('template_redirect'"+route.replace("__DIR__.'/parts/entry.php'","dirname(__DIR__).'/templates/home.php'"))
 put('templates/home.php',guard+"require dirname(__DIR__).'/inc/api.php';")
 for f in ['assets','helpers','cache','seo']:put('inc/'+f+'.php',guard+'// The live template uses the shared PHP renderer in inc/api.php.\n')
 api=(pkg/'index.php').read_text().replace('namespace FimV2;', "namespace FimV2;\ndefined('ABSPATH')||exit;").replace("$base.'brand/","$base.'assets/img/").replace("$base.$css","$base.'assets/css/'.$css").replace("esc($base).'boot.js","esc($base).'assets/js/boot.js")
 put('inc/api.php',api)
 for f in ['site','categories','menus','posts','pages']:put('content/'+f+'.json','{}\n' if f=='site' else '[]\n')
 for d0 in ['fonts','brand']:
  for f in (pkg/d0).iterdir():put('assets/'+('img' if d0=='brand' else 'fonts')+'/'+f.name,f.read_bytes())
 for f in pkg.glob('*.css'):put('assets/css/'+f.name,f.read_text().replace('url(./fonts/','url(../fonts/'))
 for f in pkg.glob('*.js'):put('assets/js/'+f.name,f.read_bytes())
 put('assets/fonts/OFL.txt',(pkg/'OFL.txt').read_bytes())
 orig=live/'site/wp-content/themes'/slug
 for f in ['style.css','README.md']:put(f,(orig/f).read_bytes())
 put('screenshot.jpg',(studio/'.local/proof'/f'{i}-0.jpg').read_bytes())
 subprocess.run([php,'-r','require $argv[1]; $e=structure_errors(structure_scan($argv[2])); if($e){print_r($e);exit(1);}',src/'lib/structure.php',t],check=True)
 hashes=hashdir(t)
 checks.extend(v+'  '+slug+'/'+f for f,v in hashes.items())
 manifest[k]={**d,'family':'fim','profile':'film_streaming','xep_loai':'FIM','preview':'/?fim_theme='+k,'sha256':hashlib.sha256(json.dumps(hashes,sort_keys=True).encode()).hexdigest(),'files':len(hashes)}
assert len(manifest)==12
(dest/'checksums.sha256').write_text('\n'.join(checks)+'\n')
(dest/'manifest.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=1))
print('12 structure checks OK')

