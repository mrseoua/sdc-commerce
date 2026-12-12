import hashlib
import json
import pathlib
import time
import urllib.request
import urllib.parse
from html.parser import HTMLParser

root = pathlib.Path('.')
raw = (root/'catalog/current.json').read_bytes()
data = json.loads(raw)
if data.get('structure_version') != 'sdc-unified-v1':
    print('No unified structure manifest; no live structure claim.')
    raise SystemExit(0)
expected = {c['slug']: (c['name'], c.get('parent', '')) for c in data['categories']}
roots = {k for k, v in expected.items() if not v[1]}
assert len(expected) == len(data['categories']) and len(roots) == 16 and len(expected) <= 160
assert all(not parent or parent in expected for _, parent in expected.values())
assert expected['gazobeton'][1] == 'budivelni-bloky'
assert expected['cement'][1] == 'cement-ta-sypuchi'
assert expected['armatura'][0] == 'Композитна арматура та сітка'
digest = hashlib.sha256(raw).hexdigest()
origin = 'https://www.sdc-dev.mrseo.com.ua'
base = origin + '/wp-content/themes/sdc-premium'
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None
opener = urllib.request.build_opener(NoRedirect())
def fetch(url, limit=4000000):
    with opener.open(urllib.request.Request(url, headers={'Cache-Control':'no-cache', 'User-Agent':'SDC-catalog-QA/1'}), timeout=12) as r:
        assert r.status == 200, r.status
        body = r.read(limit+1)
        assert len(body) <= limit
        return body, r.headers
class Nav(HTMLParser):
    def __init__(self):
        super().__init__()
        self.home = {}
        self.menu = {}
        self.links = set()
    def handle_starttag(self, tag, attrs):
        if tag != 'a': return
        a = dict(attrs)
        href = a.get('href')
        if not href: return
        self.links.add(urllib.parse.urljoin(origin, href))
        if 'data-home-category' in a: self.home[a['data-home-category']] = href
        if 'data-mega-target' in a: self.menu[a['data-mega-target']] = href
deadline = time.monotonic()+420
while True:
    try:
        receipt, _ = fetch(base+'/catalog-structure-receipt.json?sha='+digest, 200000)
        result = json.loads(receipt)
        assert result['verified'] is True and result['schema']=='sdc-unified-v1'
        assert result['manifest_sha256']==digest, 'stale manifest receipt'
        got = {c['slug']:(c['name'],c['parent']) for c in result['categories']}
        assert got==expected, 'taxonomy mismatch'
        ids = {c['id'] for c in result['categories']}
        assert len(ids)==len(expected) and all(type(i) is int and i>0 for i in ids)
        urls = {c['slug']:c['url'] for c in result['categories']}
        assert len(set(urls.values()))==len(urls)
        for url in urls.values():
            u=urllib.parse.urlsplit(url)
            assert u.scheme=='https' and u.netloc=='www.sdc-dev.mrseo.com.ua'
        body, headers = fetch(origin+'/?catalogqa='+digest)
        p=Nav(); p.feed(body.decode('utf-8'))
        assert set(p.home)==roots, 'home directions differ'
        assert set(p.menu)==roots, 'mega menu directions differ'
        assert all(urllib.parse.urljoin(origin, p.home[k])==urls[k] and urllib.parse.urljoin(origin,p.menu[k])==urls[k] for k in roots), 'root link mismatch'
        assert set(urls.values()).issubset(p.links), 'missing nested category links'
        for path in ['assets/store-header.js','assets/store-header.css']:
            b,_=fetch(base+'/'+path+'?qa='+digest)
            assert b==(root/'themes/sdc-premium'/path).read_bytes(), path+' bytes mismatch'
        for slug in ['gazobeton','cement','klinkerna-plytka','armatura']:
            category_body, hdr = fetch(urls[slug])
            assert 'noindex' in hdr.get('X-Robots-Tag','').lower() or b'noindex' in category_body.lower(), 'staging noindex not observed'
            print('Verified category URL: '+slug+' '+urls[slug])
        print(f'PASS: {len(roots)} roots, {len(expected)-len(roots)} nested categories, {len(ids)} distinct IDs, all navigation links and deployed menu assets.')
        break
    except Exception as e:
        print('Staging check: '+repr(e), flush=True)
        if time.monotonic()>=deadline: raise
        time.sleep(15)
