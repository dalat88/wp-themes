import sys,hashlib,json,zipfile,re
from pathlib import Path
from collections import Counter
out=Path(sys.argv[1]);results=json.load(open(sys.argv[2]))
ok=Counter()
for issue in results:
 file,inner=issue['File'].split('!')
 assert issue['RuleID']=='generic-api-key' and inner.endswith('/manifest.json') and issue['StartLine']==issue['EndLine']
 with zipfile.ZipFile(out/file)as z:
  raw=z.read(inner)
  line=raw.decode().splitlines()[issue['StartLine']-1]
  match=re.fullmatch(r'\s*"([^"]+)": "([0-9a-f]{64})",?',line)
  if not match:ok['other']+=1;continue
  k,d=match.groups()
  if k not in json.loads(raw)['files']:ok[k]+=1;continue
  assert hashlib.sha256(z.read(inner[:-len('manifest.json')]+k)).hexdigest()==d
  ok['verified_file_hash']+=1
print(ok)
assert ok['verified_file_hash']==len(results)
