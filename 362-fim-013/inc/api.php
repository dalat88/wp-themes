<?php
declare(strict_types=1);
namespace FimV2;
defined('ABSPATH')||exit;
const THEME=11;
const API='https://api.1gom.dev/phim/';
const IMG='https://img.1gom.dev/';
function esc($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function fail($code=503){if(defined('ABSPATH'))status_header($code);else http_response_code($code);header('Cache-Control: no-store');if($code===503)header('Retry-After: 45');echo '<meta charset="utf-8"><meta name="robots" content="noindex"><h1>FIM · '.$code.'</h1><a href="?">Trang chủ</a>';exit;}
function obj($path,$optional=false){
 static $memo=[];
 if(!preg_match('~^(index|web|movies|content|taxonomy)/[a-z0-9_/-]+$~iD',$path))throw new \Exception('key');
 if(isset($memo[$path]))return $memo[$path];
 $url=API.$path.'.json';
 $dir=sys_get_temp_dir().'/fim-v2-'.hash('sha256',API.lease());
 if(!is_dir($dir))@mkdir($dir,0700);
 $key=$dir.'/'.hash('sha256',$url.($path==='web/meta'?'':(obj('web/meta')['generated_at']??'')));$ttl=$path==='web/meta'?45:120;
 if(!str_starts_with($path,'movies/')&&is_file($key)&&filemtime($key)>time()-$ttl)$s=file_get_contents($key);
 else{
 if(defined('ABSPATH')){
 $r=wp_safe_remote_get($url,['timeout'=>10,'redirection'=>0,'limit_response_size'=>5000000]);
 if(is_wp_error($r))throw new \Exception('WP HTTP failed');
 $code=wp_remote_retrieve_response_code($r);$s=wp_remote_retrieve_body($r);
 }else{
 $ch=curl_init($url);
 curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>10,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS]);
 $s=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
 }
 if($code===404&&$optional)return null;
 if($code!==200||!is_string($s))throw new \Exception('Source '.$code.' '.$path);
 json_decode($s,true,512,JSON_THROW_ON_ERROR);
 if(!str_starts_with($path,'movies/')&&is_writable($dir)){
 $tmp=tempnam($dir,'tmp');file_put_contents($tmp,$s,LOCK_EX);rename($tmp,$key);
 if(random_int(1,30)===1)foreach(glob($dir.'/*') as $f)if(is_file($f)&&filemtime($f)<time()-300)@unlink($f);
 }
 }
 return $memo[$path]=json_decode($s,true,512,JSON_THROW_ON_ERROR);
}
function lease(){return defined('ABSPATH')?ABSPATH:dirname(__DIR__);}
function num($s){return (int)base_convert($s,36,10);}
function fid($n){return '1g'.str_pad(base_convert((string)$n,10,36),6,'0',STR_PAD_LEFT);}
function decode($s){
 $ret=[];$n=0;
 if(str_starts_with($s,'b:')){foreach(str_split(base64_decode(substr($s,2))) as $i=>$x)for($j=0;$j<8;$j++)if(ord($x)&(1<<$j))$ret[]=8*$i+$j;}
 elseif($s!=='')foreach(explode(',',$s) as $k){$n+=num($k);$ret[]=$n;}
 return $ret;
}
function allowed(){static $set;return $set??=array_flip(decode(obj('index/sets/x/pub')));}
function card($t){
 if(!$t||!isset(allowed()[$t[0]])||!empty($t[17]))return null;
 $d=obj('index/dict');
 return ['id'=>fid($t[0]),'title'=>$t[2],'origin'=>$t[3]?:'','year'=>$t[4]?:null,'kind'=>['','movie','series','animation','tvshow'][$t[5]]??'','quality'=>['','4K','FHD','HD','SD','CAM'][$t[7]]??'','ep'=>$t[9]?:'','im'=>$t[10]??0,'genres'=>array_map(fn($n)=>$d['g'][$n-1]??'',$t[12]?:[]),'countries'=>array_map(fn($n)=>$d['c'][$n-1]??'',$t[13]?:[]),'duration'=>$t[14]??'','updated'=>$t[18]??0];
}
function cards($ids){
 $b=obj('index/bundle/home');$out=[];
 foreach(array_slice(array_unique($ids),0,24) as $n){
 if(!isset(allowed()[$n]))continue;
 $t=$b['cards'][$n]??obj('index/card/'.fid($n),true);
 if($t&&$t[0]==$n&&($m=card($t)))$out[]=$m;
 }return $out;
}
function home($meta){
 $b=obj('index/bundle/home');$keys=array_keys($b['lists']);
 $rot=THEME%count($keys);$keys=array_merge(array_slice($keys,$rot),array_slice($keys,0,$rot));
 $keys=array_values(array_unique(array_merge([['phim-chieu-rap','noi-bat','phim-moi','anime','the-loai/hanh-dong','phim-le','phim-bo','phim-dang-chieu','noi-bat','quoc-gia/han-quoc','phim-moi','hoat-hinh'][THEME]],$keys)));
 $seen=[];$rows=[];$heroes=[];$pool=[];
 $labels=['anime'=>'Anime','hoat-hinh'=>'Hoạt hình','noi-bat'=>'Nổi bật','phim-bo'=>'Phim bộ','phim-le'=>'Phim lẻ','phim-moi'=>'Mới cập nhật','phim-sap-chieu'=>'Sắp chiếu','phim-chieu-rap'=>'Chiếu rạp','phim-dang-chieu'=>'Đang chiếu'];
 foreach($keys as $k){
 if(!isset($b['lists'][$k]))continue;
 $row=$b['lists'][$k];$a=[];
 foreach($row['n'] as $n){
 $m=card($b['cards'][$n]??null);if(!$m||!$m['im'])continue;
 $pool[$n]=$m;
 if(isset($seen[$n]))continue;
 if(count($heroes)<5)$heroes[]=$m;
 elseif(count($a)<10)$a[]=$m;
 else continue;
 $seen[$n]=1;
 }
 $title=$labels[$k]??$row['name']??ucfirst(str_replace('-',' ',basename($k)));
 $href='?'.(str_starts_with($k,'the-loai/')?'genre=':(str_starts_with($k,'quoc-gia/')?'country=':'category=')).basename($k);
 if($a)$rows[]=['key'=>$k,'href'=>$href,'title'=>$title,'items'=>$a];
 }
 foreach(['genres','countries','year'] as $f){
 $groups=[];
 foreach(array_diff_key($pool,$seen) as $n=>$m)foreach((array)$m[$f] as $label)if($label)$groups[$label][$n]=$m;
 uasort($groups,fn($a,$b)=>count($b)<=>count($a));
 foreach($groups as $title=>$group){
 if(count($rows)>=29)break 2;
 $pick=array_slice(array_diff_key($group,$seen),0,10,true);if(count($pick)<4)continue;
 $seen+=$pick;
 $rows[]=['key'=>'collection','title'=>'Tuyển tập · '.$title,'items'=>array_values($pick)];
 }}
 if(!$heroes)throw new \Exception('no public data');
 $out=[];foreach(array_chunk($rows,4) as $j=>$chunk)$out[]=['hero'=>$j?[]:$heroes,'rows'=>$chunk,'more'=>($j+1)*4<count($rows),'total'=>count($seen),'sections'=>count($rows)];
 return $out;
}
function clean($v){return trim(preg_replace('~https?://\S+~i','',strip_tags((string)$v)));}
function movie($id){
 if(!preg_match('/^1g[0-9a-z]{6}$/D',$id)||!isset(allowed()[num(substr($id,2))]))fail(404);
 $doc=obj('movies/'.$id,true);$m=card(obj('index/card/'.$id,true));
 if(!$m||$m['id']!==$id||($doc['id']??'')!==$id||$doc['catalog']!=='main'||($doc['age']??0)>=18)fail(404);
 $m['servers']=[];
 foreach($doc['servers']??[] as $j=>$sv){
 $eps=[];$urls=[];foreach($sv['episodes']??[] as $ep){
 $eps[]=clean($ep['name']??(count($eps)+1));
 $urls[]=media($ep);
 }
 if($eps)$m['servers'][]=['label'=>'Máy chủ '.($j+1),'episodes'=>$eps,'urls'=>$urls];
 }
 $m['actors']=array_map(__NAMESPACE__.'\\clean',$doc['actors']??[]);
 $m['directors']=array_map(__NAMESPACE__.'\\clean',$doc['directors']??[]);
 $m['description']=clean($doc['description']??'');
 $m['related']=cards(array_slice(obj('index/related/'.$id,true)['r']??[],0,6));
 return $m;
}
function media($ep){
 foreach(['embed','m3u8'] as $k)if(!empty($ep[$k])){
 $u=$ep[$k];$p=parse_url($u);
 if(($p['scheme']??'')==='https'&&!isset($p['user'])&&!isset($p['port'])&&preg_match('/(^|\.)(phimapi\.com|phim1280\.tv|kkphimplayer6\.com|kkphimplayer261206\.com|kvp1202\.com|streamvsmov\.com|streamc\.xyz|playembed\.vip)$/iD',$p['host']??'')&&!preg_match('/[?&](token|hash|signature|auth|key|session)=/i',$u))return [$k,$u];
 }return null;
}
function listing($p){
 $page=min(5000,max(1,(int)($p['page']??1)));$off=($page-1)*24;
 $cat=$p['category']??'';$q=$p['q']??'';
 $facets=array_filter(array_intersect_key($p,array_flip(['genre','country','year','kind','status','quality'])));
 $items=[];$name='';$total=0;
 if($q!==''){
 $needle=strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/',' ',iconv('UTF-8','ASCII//TRANSLIT//IGNORE',str_replace(['đ','Đ'],['d','D'],$q)))));
 $pre=obj('index/search/meta')['pre']??[];
 $b=in_array($needle,$pre,true)?obj('index/search/broad/'.$needle,true):null;
 if(!isset($b['main']['first']))$b=null;
 if($b){
 $total=$b['main']['count'];if($page===1)$items=array_values(array_filter(array_map(__NAMESPACE__.'\\card',$b['main']['first'])));
 else $items=cards(array_map(__NAMESPACE__.'\\num',array_slice(explode(',',$b['main']['ids']),$off-24,24)));
 }elseif($needle!==''){
 $ids=decode(obj('index/attrs')['n']);$hits=[];
 foreach(obj('index/titles') as $k=>$title)if(isset(allowed()[$ids[$k]])&&str_contains($title,$needle)){$hits[]=$ids[$k];if(count($hits)===480)break;}
 $total=count($hits);$items=cards(array_slice($hits,$off,24));
 }
 }elseif(count($facets)>1||isset($p['sort'])||array_intersect_key($facets,array_flip(['kind','status','quality']))){
 $ok=allowed();
 foreach($facets as $k=>$v){
 $prefix=['genre'=>'g','country'=>'c','year'=>'y','kind'=>'k','status'=>'s','quality'=>'q'][$k];
 $ok=array_intersect_key($ok,array_flip(decode(obj('index/sets/'.$prefix.'/'.$v,true)??'')));
 }
 $total=count($ok);$order=['nam-moi'=>'y','ten'=>'t','danh-gia'=>'r'][$p['sort']??'']??'u';
 $ids=[];for($j=0;$j<ceil(count(allowed())/8192)&&count($ids)<$off+24;$j++){
 $chunk=obj('index/sort/'.$order.'/'.$j,true);if(!$chunk)break;
 foreach(explode(',',$chunk['ids']) as $n)if(isset($ok[num($n)]))$ids[]=num($n);
 }
 $items=cards(array_slice($ids,$off,24));
 }else{
 $term='l/'.($cat?:'phim-moi');
 foreach(['genre'=>'g','country'=>'c','year'=>'y','slug'=>($p['role']??'')==='director'?'d':'a'] as $k=>$prefix)if(!empty($p[$k]))$term=$prefix.'/'.$p[$k];
 $base='index/list/'.$term;
 $hd=obj($base.'/h',true);
 if(!$hd&&$cat)fail(404);
 $name=$hd['name']??$cat;$total=$hd['total']??0;
 for($at=$off;$at<min($off+24,$total);$at++){
 $v=$hd['items'][$at]??null;
 if($at>=48){$start=48;foreach($hd['dir']??[] as [$anchor,$count]){
 if($at<$start+$count){$v=obj($base.'/a/'.base_convert((string)$anchor,10,36))[$at-$start]??null;break;}$start+=$count;
 }}
 if($m=card($v))$items[]=$m;
 }
 }
 return ['items'=>$items,'total'=>$total,'pages'=>ceil($total/24),'page'=>$page,'name'=>$name];
}
function site(){
 $wp=defined('ABSPATH');
 $base=$wp?get_stylesheet_directory_uri().'/':'/';
 $host=$_SERVER['HTTP_HOST']??'';
 $site=getenv('SITE_URL')?:((preg_match('/^127[.]0[.]0[.]1:[0-9]+$/D',$host))?'http://'.$host:'');
 if(!$wp&&!$site)fail();
 $domain=$wp?home_url('/'):rtrim($site,'/').'/';
 if(defined('FIM_TC_ID')){
 $base='/wp-content/themes/'.get_stylesheet().'/';
 $domain='http://127.0.0.1:24720/?fim_theme='.FIM_TC_ID;
 }
 $path=basename(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
 header('X-Robots-Tag: noindex, nofollow');header('Cache-Control: no-store');
 if($path==='robots.txt'){header('Content-Type: text/plain');echo "User-agent: *\nDisallow: /";exit;}
 parse_str($_SERVER['QUERY_STRING']??'', $input);
 $p=array_intersect_key($input,array_flip(['page','q','category','tax','id','play','episodes','genre','country','year','kind','quality','status','sort','slug','role','letter','error','ids','heart','clock','article','search','browse','sets','people']));
 foreach($p as $k=>$v)if(!is_string($v)||strlen($v)>440||($k!=='q'&&!preg_match('/^[a-z0-9,-]*$/iD',$v)))fail(404);
 $m=obj('web/meta');
 if($m['catalog']!=='main'||!empty($m['age18']['count'])||count(allowed())!==$m['movies'])throw new \Exception('public scope');
 if($path==='sitemap.xml'){
 header('Content-Type: application/xml');echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
 foreach(array_keys(allowed()) as $n)echo '<url><loc>'.esc($domain.'?id='.fid($n)).'</loc></url>';
 foreach(['genres'=>'genre','countries'=>'country','years'=>'year'] as $k=>$arg)foreach($m[$k] as $x)echo '<url><loc>'.esc($domain.'?'.$arg.'='.($x['slug']??$x['year'])).'</loc></url>';
 echo '</urlset>';exit;
 }
 $m['version']=$m['generated_at'];$state=['meta'=>$m];$title='FIM';$desc='Điện ảnh trong tầm tay';$list=[];$body='';$movie=null;$code=200;
 if(isset($p['error'])){$title='404';if($wp)status_header(404);else http_response_code(404);}
 elseif(isset($p['id'])){
 $movie=$state['movie']=movie($p['id']);$title=$movie['title'];$desc=$movie['description'];$list=$movie['related'];$body='<p>'.esc(implode(' · ',array_merge([$movie['origin'],$movie['year']],$movie['genres'],$movie['actors']))).'</p><p>'.esc($desc).'</p>';
 }elseif(isset($p['tax'])){
 $k=$p['tax'];if(!in_array($k,['genres','countries','years'],true))fail(404);
 $title=['genres'=>'Thể loại','countries'=>'Quốc gia','years'=>'Năm'][$k];foreach($m[$k] as $r)$body.='<p>'.esc($r['name']??$r['year']).'</p>';
 }elseif(isset($p['people'])){
 $key='index/people/'.($p['people']==='actor'?'a':'d');$rs=obj($key);$letter=$p['letter']??'';$rows=$letter?obj($key.'/'.$letter):$rs['top'];$pg=max(1,(int)($p['page']??1));$title=$p['people']==='actor'?'Diễn viên':'Đạo diễn';
 $state['people']=['page'=>$pg,'pages'=>ceil(count($rows)/48),'letters'=>$rs['letters'],'items'=>array_map(fn($v)=>['slug'=>$v[0],'name'=>$v[1],'total'=>$v[2]],array_slice($rows,48*($pg-1),48))];
 foreach($state['people']['items'] as $r)$body.='<p>'.esc($r['name']).'</p>';
 }elseif(isset($p['article'])){
 $a=obj('content/pages/'.$p['article'],true);if(($a['status']??'')!=='published')fail(404);$a=$a['editorial'];$title=clean($a['h1']);$t=[clean($a['intro_html']??''),clean($a['body_html']??'')];$state['article']=['title'=>$title,'paragraphs'=>$t];$body='<p>'.esc(implode(' ',$t)).'</p>';
 }elseif(isset($p['heart'])||isset($p['clock'])){
 $title=isset($p['heart'])?'Yêu thích':'Lịch sử';$state['cards']=['items'=>cards(array_map(fn($s)=>num(substr($s,2)),array_filter(explode(',',$p['ids']??''),fn($s)=>preg_match('/^1g[a-z0-9]{6}$/D',$s))))];
 }elseif(!$p||isset($p['sets'])){
 $a=obj('content/home',true);
 if(($a['status']??'')==='published'){
 $editorial=$a['editorial'];
 $state['home']=['title'=>clean($editorial['h1']??''),'paragraphs'=>[clean($editorial['intro_html']??''),clean($editorial['body_html']??'')]];
 }
 $state['shelves']=home($m);$list=$state['shelves'][0]['hero'];foreach($state['shelves'] as $part)foreach($part['rows'] as $row)$list=array_merge($list,$row['items']);
 }else{$state['list']=listing($p);$title=($p['q']??'')?:($state['list']['name']?:'Khám phá');$list=$state['list']['items'];}
 $json=fn($x)=>json_encode($x,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_THROW_ON_ERROR);
 $canonical=$domain.($p?(defined('FIM_TC_ID')?'&':'?').http_build_query($p):'');
 $graph=[['@type'=>'WebSite','name'=>'FIM','url'=>$domain],['@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'FIM','item'=>$domain]]]];
 if($movie)$graph[]=['@type'=>$movie['kind']==='series'?'TVSeries':'Movie','name'=>$title,'description'=>$desc,'genre'=>$movie['genres'],'actor'=>array_map(fn($n)=>['@type'=>'Person','name'=>$n],$movie['actors'])];
 elseif($list)$graph[]=['@type'=>'ItemList','itemListElement'=>array_map(fn($i,$x)=>['@type'=>'ListItem','position'=>$i+1,'name'=>$x['title'],'url'=>$domain.(defined('FIM_TC_ID')?'&id=':'?id=').$x['id']],array_keys($list),$list)];
 $brand=$wp?get_theme_mod('fim_name','FIM'):'FIM';
 $logo=$wp?get_theme_mod('fim_logo',$base.'assets/img/logo-44.webp'):$base.'assets/img/logo-44.webp';
 $icon=$wp?get_theme_mod('fim_icon',$base.'assets/img/favicon.ico'):$base.'assets/img/favicon.ico';
 $full=esc($title.' · '.$brand);
 echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,follow"><title>'.$full.'</title><meta name="description" content="'.esc($desc).'"><link rel="canonical" href="'.esc($canonical).'"><meta property="og:title" content="'.$full.'"><meta property="og:url" content="'.esc($canonical).'"><meta property="og:description" content="'.esc($desc).'"><meta name="twitter:card" content="summary_large_image"><link rel="icon" href="'.esc($icon).'"><script type="application/ld+json">'.$json(['@context'=>'https://schema.org','@graph'=>$graph]).'</script>';
 foreach(['tokens','themes','view'] as $css)echo '<link rel="stylesheet" href="'.esc($base.'assets/css/'.$css).'.css">';
 echo '</head><body data-brand="'.esc($brand).'" data-logo="'.esc($logo).'" data-theme="'.THEME.'" class="frame t'.THEME.'"><div class="site"><header><img src="'.esc($logo).'" alt="FIM"></header><main><h1>'.esc($title).'</h1>'.$body;
 foreach($list as $x)echo '<a href="?id='.esc($x['id']).'">'.esc($x['title']).'</a> ';
 echo '</main></div><script id="fim-state" type="application/json">'.$json($state).'</script><script type="module" src="'.esc($base).'assets/js/boot.js"></script></body></html>';
}
try{site();}catch(\Throwable $e){error_log('FIM live: '.$e->getMessage());fail();}

