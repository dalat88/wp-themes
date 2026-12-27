"""Build opt-in metadata overlay only for the approved 1.6.3 packages."""
from patch163 import sha,enc,replace_once
from pathlib import Path
import re,json,zipfile,sys
IDS='002 065 139 170 177 220 266 339'.split()
def build(index,dest):
    base=Path(__file__).parent
    ui=(base/'demo-ui.js').read_text()
    popup=ui[ui.index('const videoSelector'):ui.index('const panel=')].replace('dataset.yt\n','dataset.yt||el?.dataset.ball\n')
    popup=popup.replace(' root.append(frame)',""" const retry=document.createElement('button')
 retry.type='button'
 retry.style.cssText='width:100%;height:32px;border-radius:0;font:14px system-ui'
 retry.textContent='Không phát được? Thử lại'
 retry.onclick=()=>{frame.src=frame.src}
 root.append(frame,retry)""")
    results=[]
    for row in json.loads(index.read_bytes()):
        i=row['id']
        if i not in IDS:continue
        slug=row['slug'];source=Path(row['file'])
        assert row['version']=='1.6.3' and sha(source.read_bytes())==row['sha256']
        with zipfile.ZipFile(source)as z:
            files={k[len(slug)+1:]:z.read(k)for k in z.namelist()}
        m=json.loads(files.pop('manifest.json'))
        assert m['stt']==i and m['files']=={k:sha(b)for k,b in files.items()}
        path='inc/package-setup.php';s=files[path].decode()
        pre=re.search(r'function (\w+)_pkg_path',s)[1]
        head=f'function {pre}_pkg_path(string $path): bool {{'
        s=replace_once(s,head,head+"""
    if (str_starts_with($path, 'football/video/')) {
        return PRE_pkg_origin() === 'https://api.383.im/'
            && (bool) get_option('PRE_api_enabled', false)
            && (bool) get_option('PRE_video_enabled', false)
            && in_array($path, ['football/video/live.json', 'football/video/news.json', 'football/video/playlists.json'], true);
    }""".replace('PRE',pre))
        key=f"update_option('{pre}_api_enabled',isset($_POST['feed']) ? 1 : 0);"
        s=replace_once(s,key,key+f"\n            update_option('{pre}_video_enabled', isset($_POST['feed'], $_POST['video']) ? 1 : 0);")
        s=s.replace(', khóa video và tỷ lệ',', khóa tỷ lệ').replace(', khóa video','')
        key='<p><label>Giới hạn thời gian cache'
        s=replace_once(s,key,"""<p><label><input type="checkbox" name="video" value="1" <?php checked((bool) get_option('PRE_video_enabled', false)); disabled(PRE_pkg_origin() !== 'https://api.383.im/'); ?>> Bật thông tin video từ 1GOM. Cần bật dữ liệu bóng đá. Khi bạn chọn phát, trình duyệt kết nối với YouTube.</label></p>
        """.replace('PRE',pre)+key)
        files[path]=s.encode()
        path='inc/api.php'
        s=files[path].decode()
        guard=f'if (!{pre}_pkg_source()) {{ return self::pack(\'missing\'); }}'
        files[path]=replace_once(s,guard,guard.replace('())','() || !self::allowed($path))')).encode()
        path='inc/modules/video.php'
        s=files[path].decode()
        line=f'return {pre}_state($list, $empty) .'
        files[path]=replace_once(s,line,f"if (!$list['items']) return {pre}_none($list, $empty);\n    "+line).encode()
        path='assets/js/app.js'
        js=files[path].decode()
        start=js.index("document.addEventListener('click', (event) => {\n  const button = event.target.closest('[data-video]');")
        end=js.index('\n});',start)+4
        if i=='266':end=js.index('\n});',js.index("const ball = event.target.closest('[data-ball]');"))+4
        files[path]=(js[:start]+';(() => {\n'+popup+'})();\n'+js[end:]).encode()
        for k in ['style.css','inc/helpers.php']:
            files[k]=replace_once(files[k].decode(),'1.6.3','1.6.4').encode()
        records=json.loads(files['resource-license.json'])
        for r in records:r['sha256']=sha(files[r['source']])
        files['resource-license.json']=enc(records)
        m.update(version='1.6.4',qa='VERIFY_REQUIRED',previous_candidate_sha256=row['sha256'],patch_sha256=sha(Path(__file__).read_bytes()),files={k:sha(b)for k,b in files.items()})
        files['manifest.json']=enc(m)
        f=dest/(source.name.split('-v163')[0]+'-v164.zip')
        with zipfile.ZipFile(f,'w')as z:
            for k,b in sorted(files.items()):
                zi=zipfile.ZipInfo(slug+'/'+k);zi.external_attr=0o100644<<16
                z.writestr(zi,b,compress_type=8)
        results.append(dict(row,file=str(f),name=f.name,sha256=sha(f.read_bytes()),version='1.6.4',size=f.stat().st_size))
    assert [x['id']for x in results]==IDS
    (dest/'index.json').write_bytes(enc(results))
if __name__=='__main__':build(*map(Path,sys.argv[1:]))
