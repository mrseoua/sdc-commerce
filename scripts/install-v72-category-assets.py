#!/usr/bin/env python3
"""Install exactly the reviewed V72 category-only illustrations; no product data changes."""
import base64, hashlib, io, json
from pathlib import Path
from PIL import Image
root=Path(__file__).resolve().parents[1]
dest=root/'themes/sdc-premium/assets/menu/kr-packshots'
registry=dest/'sources.json'
existing=json.loads(registry.read_text())
transfer=json.loads((root/'scripts/v72-generated-source/transfer.json').read_text())
expected=set(["hazobetonovi-peremychky","shlakobloky","pokrivelni-planky","bordyury","kutova-klinkerna-plytka","plytka-ruchnoho-formuvannia","zatyrky-dlia-shviv","kladochni-sumishi","montazhna-pina","vinilovyi-saiding","kriplennia-fasadnykh-panelei","sofity","fibrotsementnyi-saiding","yevroparkany","komplektuiuchi-dlia-ohorozhi","aksesuary-dlia-mansardnykh-vikon","oklady-dlia-mansardnykh-vikon","dekoratyvnyi-kamin","metaleva-sitka","metalevi-lysty","profilni-truby","staleva-armatura","pylomaterialy","tsviakhy","komplektuiuchi-polikarbonatu","profili-polikarbonatu"])
assert set(transfer['images'])==set(transfer['sources'])==expected
assert not expected.intersection(existing), 'Never replace an existing verified photograph'
digests={v['sha256'] for v in existing.values()}
staged={}
for slug in sorted(expected):
    meta=transfer['sources'][slug]
    raw=base64.b64decode(transfer['images'][slug],validate=True)
    sha=hashlib.sha256(raw).hexdigest()
    assert meta['generated'] and meta['reviewed'] and meta['source_type']=='category_illustration'
    assert sha==meta['sha256'] and sha not in digests
    with Image.open(io.BytesIO(raw)) as im:
        assert im.format=='WEBP' and im.size==(336,280)
        im.load()
    assert not (dest/(slug+'.webp')).exists()
    digests.add(sha)
    staged[slug]=raw
for slug,raw in staged.items():
    (dest/(slug+'.webp')).write_bytes(raw)
    existing[slug]=transfer['sources'][slug]
registry.write_text(json.dumps(existing,ensure_ascii=False,indent=2,sort_keys=True)+'\n')
print('Installed',len(staged),'category illustrations; registry',len(existing))
