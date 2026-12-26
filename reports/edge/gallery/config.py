import os,sys,json
from pathlib import Path
out=Path(sys.argv[1]);mode=sys.argv[2];assert mode in ['review','public']
review=mode=='review'
conf=dict(name='gallery-review-339' if review else 'theme',main='worker.mjs',compatibility_date='2026-03-01',workers_dev=review,preview_urls=False,
 vars={'STAGE':mode},assets=dict(directory='./site',binding='SITE',run_worker_first=True if review else ['/feedback','/cover/*'],html_handling='auto-trailing-slash',not_found_handling='none'),
 r2_buckets=[dict(binding='MEDIA',bucket_name='theme-gallery-1gom-339')],
 ratelimits=[dict(name='FORM_LIMIT',namespace_id='33944' if review else '33945',simple=dict(limit=3,period=60))])
if not review:
 conf['routes']=[dict(pattern='demo.1gom.dev',custom_domain=True)]
 conf['send_email']=[dict(name='MAIL',destination_address=os.environ['DEST'])]
(out/'wrangler.jsonc').write_text(json.dumps(conf))
