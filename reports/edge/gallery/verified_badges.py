"""Pin independently checked API-Sports originals absent from both image mirrors."""
import hashlib
from pathlib import Path
from urllib.request import Request, urlopen

LOGOS = {
    28736: '68d60486bd5775825f8ce6dce2291f26181c8e115a9d135c5f6b2ef5acf6d18e',
    28741: '433f50ce15726b40ab27c620fa2727c969bd3319d75a7d7428719b31eee008e0',
}

def prepare(site):
    folder = Path(site) / 'thumb' / 'teams'
    folder.mkdir(parents=True, exist_ok=True)
    for team, digest in LOGOS.items():
        dest = folder / f'{team}-{digest[:16]}.png'
        if dest.exists() and hashlib.sha256(dest.read_bytes()).hexdigest() == digest:
            continue
        req = Request(f'https://media.api-sports.io/football/teams/{team}.png',
                      headers={'User-Agent': '1GOM-Release-Verification/1.0'})
        with urlopen(req, timeout=12) as res:
            if res.geturl() != req.full_url or res.headers.get_content_type() != 'image/png':
                raise ValueError(f'Unexpected image response for {team}')
            body = res.read(500001)
        if hashlib.sha256(body).hexdigest() != digest:
            raise ValueError(f'Review changed team image for {team} before release')
        dest.write_bytes(body)
