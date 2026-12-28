from pathlib import Path
import shutil,sys
lab=Path.home()/'Public/theme/app/public/.theme-work'
live=lab/'live-center'
assert (live/'fim-registry.json').exists()
src=lab/'theme-src/fim-v2'
undo='--undo' in sys.argv
old="define('WP_ACCESSIBLE_HOSTS','api.383.im,img.383.im,127.0.0.1')"
new="""define('WP_ACCESSIBLE_HOSTS','api.383.im,img.383.im,127.0.0.1'.((($_SERVER['REQUEST_METHOD']??'')==='GET'&&($_SERVER['SCRIPT_NAME']??'')==='/index.php'&&is_string($_GET['fim_theme']??null)&&preg_match('/^3(5[1-9]|6[0-2])$/D',$_GET['fim_theme']))?',api.1gom.dev':''))"""
tc=[
("add_filter('pre_http_request'", "if(PHP_SAPI!=='cli'&&isset($_GET['fim_theme']))require TC.'/fim-preview.php';\nadd_filter('pre_http_request'"),
('function($prev,$a,$url){',"""function($prev,$a,$url){
 if(defined('FIM_TC_ID')&&$a['method']==='GET'&&preg_match('~^https://api[.]1gom[.]dev/phim/(?:web|movies|index|content|taxonomy)/[a-zA-Z0-9_/-]+[.]json$~D',$url))return $prev;
 """),("if(PHP_SAPI==='cli')return;","if(PHP_SAPI==='cli'||defined('FIM_TC_ID'))return;")]
pairs={'tc.php':tc,'site/wp-content/mu-plugins/tc.php':tc,'site/wp-config.php':[(old,new)],'catalog.php':[('<title>Thư viện giao diện · Theme Center', '<link rel="icon" href="data:,"><title>Thư viện giao diện · Theme Center'),('$reg=json_decode',"if(($_GET['fim_group']??'')==='1'){?><!doctype html><html lang=\"vi\"><meta charset=\"utf-8\"><meta name=\"robots\" content=\"noindex\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><link rel=\"icon\" href=\"/wp-content/themes/351-fim-002/assets/img/favicon.ico\"><title>FIM · Movies / Streaming</title><body style=\"margin:0;font:16px system-ui\"><a style=\"display:block;padding:10px\" href=\"/\">← Theme Center</a><iframe style=\"display:block;border:0;width:100%;height:calc(100dvh - 45px)\" title=\"FIM / Movies / Streaming\" src=\"http://127.0.0.1:5277/\"></iframe></body></html><?php exit;}\n$reg=json_decode"),('<main class="wrap">',"<main class=\"wrap\"><a href=\"/?fim_group=1\" style=\"display:inline-block;padding:12px 0\">FIM / Movies / Streaming · 12 mẫu · 48 phiên bản →</a>")]}
updates={}
for key,patches in pairs.items():
 path=live/key
 before=s=path.read_text()
 for a,b in patches:
  if undo:
   if b not in s:assert a in s;continue
   a,b=b,a
  elif b in s:continue
  assert s.count(a)==1,key
  s=s.replace(a,b,1)
 if before!=s:updates[path]=s
if not undo and '--check' not in sys.argv:shutil.copy(src/'preview.php',live/'fim-preview.php')
for path,data in updates.items():
 if '--check' not in sys.argv:path.write_text(data)
print(len(updates),'local files')

