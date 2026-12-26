import urllib.request as u,sys,json,base64,re,concurrent.futures,time
from pathlib import Path
review=sys.argv[1]=='review'
host='http://127.0.0.1:24906' if review else 'https://demo.1gom.dev'
headers={'User-Agent':'1GOM-Release-Verification/1.0'}
def read(p):
 for n in range(3):
  try:
   with u.urlopen(u.Request(host+p,headers=headers),timeout=25)as r:
    b=r.read().decode()
    mode=r.headers.get('X-Demo-Mode')
    return [p,r.status,mode,len(b),'<main' in b,'/demo-ui.js' in b, len(re.findall('<a [^>]*href=',b)),re.findall('<title>(.*?)</title>',b)[:1]]
  except Exception as e:
   if n==2:return [p,str(e)]
   time.sleep(n+1)
paths=['/001/','/003/','/003/tran-dau/762-1660714-gendrim-vs-nouakchott-kings/','/003/cau-lac-bo/39-42-arsenal/','/003/lich-thi-dau/2026-12-26/','/124/xo-so-mien-bac/ngay-23-12-2026/','/146/','/146/giai-dau/ngoai-hang-anh-39/','/146/tran-dau/aston-villa-vs-leeds-39-1557527/','/146/bang-xep-hang/ngoai-hang-anh-39/','/146/lich-thi-dau-bong-da/?ngay=2026-12-27','/147/cau-lac-bo/39-42-arsenal/','/225/esports/','/336/tran-dau/39-1557529-crystal-palace-vs-arsenal/','/339/']
if len(sys.argv)>2:paths=['/%03d/'%i for i in range(1,340)]
with concurrent.futures.ThreadPoolExecutor(5)as pool:
 for row in pool.map(read,[p+('&'if'?'in p else '?')+'_frame=1' for p in paths]):print(json.dumps(row,ensure_ascii=False),flush=True)
