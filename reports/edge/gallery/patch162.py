"""Build only affected 1.6.1 public packages. Inputs stay immutable."""
import zipfile,json,re,hashlib,sys
from pathlib import Path
src,out,registry=map(Path,sys.argv[1:4])
sha=lambda b:hashlib.sha256(b).hexdigest()
enc=lambda d:json.dumps(d,sort_keys=True,ensure_ascii=False,indent=2).encode()
index=json.loads(Path(__file__).with_name('fixture-index.json').read_bytes())
if not all(k.isdecimal() and 0<r[0]<=999999 and all(isinstance(x,int) and x>0 for x in r[:3])for k,r in index.items()):raise ValueError('fixture index')
records=json.loads(registry.read_bytes())
dest=out/'packages';dest.mkdir(exist_ok=True,parents=True)
fix=r"""    $mid = (int) $p[2];
    $file = __DIR__ . '/fixture-index.json';
    $ref = (json_decode((string) file_get_contents($file), true)[$mid] ?? null);
    $lid = (int) ($ref[0] ?? UPPER_API::league_of($mid));
    // Only a bare numeric pair explicitly denotes a league. Team names may end in digits.
    if (!$lid && preg_match('/^(\d{1,6})-\d+$/D', (string) get_query_var('LOW_slug'), $pair)) {
        $lid = (int) $pair[1];
    }
    $scheduled = static function (string $path) use ($ref, $mid, &$lid): ?array {
        $feed = LOW_match_feed($path);
        if (is_wp_error($feed) || ($path === 'live.json' &&
            (!empty($feed['stale']) || abs(time() - $feed['updated']) > 180))) {
            return null;
        }
        foreach ($feed['matches'] as $game) {
            $league = $game['league'];
            if ($game['id'] !== $mid || !$league || ($lid && $league !== $lid)
                || empty($feed['leagues'][$league]) || !$game['home']['id'] || !$game['away']['id']
                || ($ref && ($game['home']['id'] !== $ref[1] || $game['away']['id'] !== $ref[2]))) {
                continue;
            }
            $lid = $league;
            $game['league_info'] = $feed['leagues'][$league];
            UPPER_API::remember($mid, $league);
            return array('match' => $game, 'context' => array('home' => array('recent'=>array(),'next'=>array()), 'away' => array('recent'=>array(),'next'=>array())),
                'events'=>array(), 'stats'=>array(), 'lineups'=>array(), 'xi'=>array(), 'subs'=>array(),
                'players'=>array(), 'prediction'=>array(), 'h2h'=>array(), 'table'=>array(), 'odds'=>array(),
                'books'=>array(), 'form'=>array('home'=>'','away'=>''), 'stale'=>$feed['stale'], 'lite'=>true);
        }
        return null;
    };
    $fallback = static function () use ($scheduled, $ref): ?array {
        $today = LOW_today('Ymd');
        $day = $ref[3] ?? $today;
        if ($day === $today && ($live = $scheduled('live.json'))) {
            return $live;
        }
        return $scheduled('fixtures/' . $day . '.json');
    };
    $known = $lid ? null : $fallback();
    if (!$lid && !is_file(LOW_search_file())) {
        LOW_search_index();
        $lid = UPPER_API::league_of($mid);
    }
    if (!$lid) {
        return null;
    }
    $detail = LOW_match_detail($lid, $mid);
    if (is_wp_error($detail)) {
        $status = $detail->get_error_data()['status'] ?? 503;
        $lite = $known ?? $fallback() ?? LOW_post_match_lite($lid, $mid);
"""
changes={}
for st,rec in records.items():
 file=src/rec['name']
 if sha(file.read_bytes())!=rec['sha256']:raise ValueError(st)
 with zipfile.ZipFile(file)as z:
  slug=z.namelist()[0].split('/')[0]
  route=z.read(slug+'/inc/routes.php').decode()
  if '::league_of($mid) ?: (int) $p[1]' not in route:continue
  files={k[len(slug)+1:]:z.read(k) for k in z.namelist()}
 m=json.loads(files.pop('manifest.json'))
 assert m['stt']==st and m['version']==rec['version']=='1.6.1' and m['files']=={k:sha(b)for k,b in files.items()}
 pre=re.search(r'function (\w+)_controller_match',route)[1]
 start=route.index('    $mid = (int) $p[2];',route.index('function '+pre+'_controller_match'))
 end=route.index('        if (!$lite)',start)
 assert '::league_of($mid) ?: (int) $p[1]' in route[start:end]
 files['inc/routes.php']=(route[:start]+fix.replace('LOW_',pre+'_').replace('UPPER_',pre.upper()+'_')+route[end:]).encode()
 files['inc/fixture-index.json']=json.dumps(index,separators=(',',':')).encode()
 for k in ['inc/helpers.php','style.css']:
  assert files[k].count(b'1.6.1')==1
  files[k]=files[k].replace(b'1.6.1',b'1.6.2')
 m.update(version='1.6.2',previous_public_sha256=rec['sha256'],patch_sha256=sha(Path(__file__).read_bytes()),qa_scope='Base installation plus isolated WordPress routing regression, release 1.6.2',files={k:sha(b)for k,b in files.items()})
 files['manifest.json']=enc(m)
 name=file.stem+'-v162.zip';target=dest/name
 with zipfile.ZipFile(target,'w')as z:
  for k,b in sorted(files.items()):
   zi=zipfile.ZipInfo(slug+'/'+k);zi.external_attr=0o100644<<16
   z.writestr(zi,b,compress_type=8)
 with zipfile.ZipFile(target)as z:
  assert not z.testzip() and all(z.read(slug+'/'+k)==b for k,b in files.items())
 changes[st]=[slug,pre,name]
 rec.update(name=name,version='1.6.2',size=target.stat().st_size,sha256=sha(target.read_bytes()))
assert len(changes)==119 and len(records)==339
(out/'patch.json').write_bytes(enc(changes))
(out/'packages.json').write_bytes(enc(records))
