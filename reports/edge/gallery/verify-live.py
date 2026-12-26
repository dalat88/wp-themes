"""Offline release checks. The evidence directory stays outside version control."""
import csv, json, sys, collections
from pathlib import Path
root = Path(sys.argv[1])
def records(name):
    with (root / (name + '.ndjson')).open() as stream:
        yield from map(json.loads, stream)
def require(ok, message):
    if not ok:
        raise ValueError(message)
sites = json.loads(Path(__file__).with_name('contracts.json').read_bytes())['sites']
require(set(sites) == {f'{i:03}' for i in range(1,340)}, 'catalog')
homes = list(records('homes-final'))
require(len(homes)==339 and {r[0] for r in homes}=={'/'+i+'/' for i in sites}, 'home coverage')
require(all(r[1]==200 and r[4] and r[5] for r in homes), 'home response')
modules = list(records('all-modules'))
require(len(modules)==339 and {r[0] for r in modules}==set(sites), 'module coverage')
require(all(r[2]==200 and r[4]>0 for r in modules), 'module response')
print('Review', [r[0] for r in modules if not r[3].startswith('API')])
cases = list(records('candidates'))
require(len({r['path'] for r in cases}) == len(cases) == 769, 'candidates')
require(all(r['correct'] and r['origin']!='MISSING' and r['len'] for r in cases),'entity')
pages = list(records('browser-final'))
require(all(r['status']==200 and not r['overflow'] and not r['errors'] for r in pages),'browser')
require(len({(r['width'],r['page']) for r in pages})>=76 and {r['width'] for r in pages}=={390,1440},'viewport')
totals = collections.Counter()
with (root/'routes.tsv').open() as stream:
    for r in csv.DictReader(stream, delimiter='\t'):
        require(sites[r['stt']]['id']==r['technical'] and r['url'].startswith('/'+r['stt']+'/'),r['url'])
        totals[r['status']] += 1
require(sum(totals.values()) == 476229, 'route inventory')
print(dict(totals))
