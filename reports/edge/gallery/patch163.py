"""Local candidate only. Repair packages with reproduced missing rewrite rules or the XP lottery adapter."""
import json,hashlib,re,sys,zipfile
from pathlib import Path
def sha(b):return hashlib.sha256(b).hexdigest()
def enc(obj):return json.dumps(obj,ensure_ascii=False,indent=2,sort_keys=True).encode()
def replace_once(s,a,b):
    if s.count(a)!=1:raise ValueError(a[:48])
    return s.replace(a,b)
def fix(files,xp):
    setup='inc/package-setup.php'
    s=files[setup].decode()
    pre=re.search(r'function (\w+)_pkg_path',s)[1]
    if xp:
        assert pre.isidentifier()
        groups=['lottery']
        old='false'
    else:
        r=files['inc/routes.php'].decode()
        assert "add_rewrite_rule('^' . preg_quote($path" in r
        # Reuse the exact init callback, after the wizard has committed the page IDs.
        start=r.index("add_action('init', function () {")
        end=r.index("}, 35);",start)
        name=pre+'_register_view_rules'
        r=r[:start]+'function '+name+'() {'+r[start+len("add_action('init', function () {"):end]+"}\nadd_action('init', '"+name+"', 35);"+r[end+7:]
        files['inc/routes.php']=r.encode()
        s=replace_once(s,'        flush_rewrite_rules(false);','        '+name+'();\n        flush_rewrite_rules(false);')
        groups=re.findall("'([a-z-]+)'",re.search(r"'feeds' => array\((.*?)\)",files['inc/site.php'].decode(),re.S)[1])
        old="in_array('football', "+pre.upper()+"_SITE['feeds'] ?? [], true)"
    supported=[g for g in groups if g in ('sports','esports','football','lottery')]
    if not supported:raise ValueError(pre)
    if xp:
        s=s.replace('!false || !'+pre+'_pkg_origin()', '!'+pre+'_pkg_origin()').replace('disabled(!false)','disabled(!'+pre+'_pkg_origin())')
    else:s=s.replace(old,"(bool) array_intersect(['football','sports','esports','lottery'], "+pre.upper()+"_SITE['feeds'] ?? [])")
    # The feed class still applies its individual anchored GROUPS regex after this check.
    s=s.replace('// Local pilot accepts only approved football contracts. Reject even cached media and odds.', '// Only the data families declared by this theme are eligible.')
    s=replace_once(s,"return str_starts_with($path, 'football/')","return in_array(explode('/', $path, 2)[0], "+repr(supported)+", true)")
    probe={'football':"'football/hot.json'",'lottery':"'lottery/region/mb.json'",'sports':"'sports/'.wp_date('Ymd', null, new DateTimeZone('Asia/Ho_Chi_Minh')).'.json'",'esports':"'esports/'.wp_date('Ymd', null, new DateTimeZone('Asia/Ho_Chi_Minh')).'.json'"}[supported[0]]
    s=s.replace("'football/hot.json'",probe).replace('nguồn bóng đá','nguồn dữ liệu').replace('Chỉ dữ liệu bóng đá được duyệt','Dữ liệu đã cấu hình').replace(' Các môn khác đang chờ quyền.','')
    if 'market' in groups:
        s=replace_once(s,"video|odds|market|stream|media","video|market|stream|media").replace("khóa video và tỷ lệ","khóa video")
    if xp and pre=='xp':
        s+="""
add_action('init', static function () {
    if (get_stylesheet() !== XP_STORE) return;
    foreach (['xsmb'=>'xsmb-xo-so-mien-bac','xsmt'=>'xsmt-xo-so-mien-trung','xsmn'=>'xsmn-xo-so-mien-nam'] as $slug=>$page) {
        if (!get_page_by_path($slug)) add_rewrite_rule('^'.$slug.'/?$', 'index.php?pagename='.$page, 'top');
    }
}, 90);
"""
    files[setup]=s.encode()
    if not xp:return
    a=files['inc/api.php'].decode()
    for signature,guard in [('route','return null;'),('http',"return new WP_Error('restricted','Nguồn bị khóa');"),('prefetch','return;')]:
        start=a.index('function '+pre+'_api_'+signature+'(')
        pos=a.index('    '+guard,start)
        assert pos-start<116
        condition='!xp_pkg_source()'+(" || !xp_api_route($path)" if signature=='http' else '')
        a=a[:pos]+'    if ('+condition.replace('xp_',pre+'_')+') '+a[pos:].lstrip()
    a=replace_once(a,"apply_filters( '"+pre+"_api_base', 'https://api.383.im/lottery/' )","apply_filters( '"+pre+"_api_base', "+pre+"_pkg_origin().'lottery/' )")
    files['inc/api.php']=a.encode()
    if pre!='xp':return
    path='inc/modules/url-system/class-xoso-urls.php'
    u=files[path].decode()
    for target,var in [("$path = trim( $parts['path'] ?? '', '/' );",'$path'),("$raw = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );",'$raw')]:
        u=replace_once(u,target,target+"""
        $basePath = rtrim( (string) wp_parse_url( self::base(), PHP_URL_PATH ), '/' );
        if ( $basePath !== '' && rtrim( '/' . ltrim( VAR, '/' ), '/' ) === $basePath ) VAR = '';
        if ( $basePath !== '' && str_starts_with( '/' . ltrim( VAR, '/' ), $basePath . '/' ) ) {
            VAR = substr( '/' . ltrim( VAR, '/' ), strlen( $basePath ) OFFSET );
        }""".replace('VAR',var).replace('OFFSET','+ 1' if var=='$path' else ''))
    files[path]=u.encode()
def main(registry,folders,proof,out,only):
    records=json.loads(registry.read_bytes())
    if only and (out/'packages.json').exists():
        prev=json.loads((out/'packages.json').read_bytes())
        records.update({i:r for i,r in prev.items() if i not in only})
    dest=out/'packages';dest.mkdir(exist_ok=True,parents=True)
    for i,rec in records.items():
        report=proof/(i+'.json')
        if not report.exists() or only and i not in only:continue
        count,missing,_,enabled=json.loads(report.read_bytes())
        lottery = not count and not enabled
        if not missing and not lottery:continue
        assert count==len(missing) and rec['version']=='1.6.0'
        file=next(p/rec['name']for p in folders if (p/rec['name']).exists())
        assert sha(file.read_bytes())==rec['sha256']
        with zipfile.ZipFile(file)as z:
            slug=z.namelist()[0].split('/')[0]
            files={k[len(slug)+1:]:z.read(k)for k in z.namelist()}
        m=json.loads(files.pop('manifest.json'))
        assert m['stt']==i and m['files']=={k:sha(b) for k,b in files.items()}
        if lottery:assert b'!false || !' in files['inc/package-setup.php'] and b'api.383.im/lottery/' in files['inc/api.php']
        fix(files,lottery)
        for k in ['style.css','inc/helpers.php']:
            if k=='inc/helpers.php' and lottery:continue
            assert files[k].count(b'1.6.0')==1
            files[k]=files[k].replace(b'1.6.0',b'1.6.3')
        m.update(version='1.6.3',qa='VERIFY_REQUIRED',qa_scope='Local data recovery',previous_public_sha256=rec['sha256'],patch_sha256=sha(Path(__file__).read_bytes()),files={k:sha(b)for k,b in files.items()})
        files['manifest.json']=enc(m)
        path=dest/(file.stem+'-v163.zip')
        with zipfile.ZipFile(path,'w')as z:
            for k,b in sorted(files.items()):
                zi=zipfile.ZipInfo(slug+'/'+k);zi.external_attr=0o100644<<16
                z.writestr(zi,b,compress_type=8)
        with zipfile.ZipFile(path)as z:assert not z.testzip()and all(z.read(slug+'/'+k)==b for k,b in files.items())
        rec.update(name=path.name,status='LOCAL_CANDIDATE',sha256=sha(path.read_bytes()),version='1.6.3',size=path.stat().st_size)
    (out/'packages.json').write_bytes(enc(records))
if __name__=='__main__':
    main(Path(sys.argv[1]),[Path(sys.argv[2])],Path(sys.argv[3]),Path(sys.argv[4]),sys.argv[5:])
