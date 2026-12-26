import os,sys,json
from pathlib import Path
out=Path(sys.argv[1]);mode=sys.argv[2];assert mode in ['review','public']
review=mode=='review'
conf=dict(name='theme',main='worker.mjs',compatibility_date='2026-03-01',workers_dev=False,preview_urls=False,
 vars={'STAGE':mode},assets=dict(directory='./site',binding='SITE',run_worker_first=['/feedback','/cover/*','/parts/*','/download/*'],html_handling='auto-trailing-slash',not_found_handling='none'),
 ratelimits=[dict(name="DOWNLOAD_LIMIT",namespace_id="33950",simple=dict(limit=6,period=60)),dict(name='DEMO_LIMIT',namespace_id='33948',simple=dict(limit=120,period=60)),dict(name='FORM_LIMIT',namespace_id='33945',simple=dict(limit=3,period=60))])
if not review:
 if (out/'local-only').exists() or (out/'site/samples').exists() or '/samples/' in (out/'adapter.mjs').read_text():raise ValueError('Local test fixtures prohibited')
 conf['routes']=[dict(pattern='demo.1gom.dev',custom_domain=True)]
 conf['send_email']=[dict(name='MAIL',destination_address=os.environ['DEST'])]
 conf['r2_buckets']=[dict(binding='PACKAGES',bucket_name='data')]
(out/'wrangler.jsonc').write_text(json.dumps(conf))
