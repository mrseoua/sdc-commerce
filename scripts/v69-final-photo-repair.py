#!/usr/bin/env python3
import base64, hashlib, io, json
from pathlib import Path
from PIL import Image,ImageDraw,ImageOps
ROOT=Path(__file__).resolve().parents[1]
D=ROOT/'themes/sdc-premium/assets/menu/kr-packshots'
M=D/'sources.json'
m=json.loads(M.read_text())
# Actual official UDK 600x200x100 material photo was visually reviewed.
# Keep the exact block silhouette; exclude printed measurements and yellow logo.
im=Image.open(io.BytesIO(base64.b64decode((ROOT/'scripts/v69-partition-review.b64').read_text()))).convert('RGB')
w,h=im.size
points=[(121,318),(528,222),(580,239),(577,398),(169,523),(122,490)]
mask=Image.new('L',im.size,0)
ImageDraw.Draw(mask).polygon([(round(x*w/700),round(y*h/646)) for x,y in points],fill=255)
white=Image.new('RGB',im.size,'white');white.paste(im,mask=mask)
crop=ImageOps.contain(white.crop(mask.getbbox()),(300,246),Image.Resampling.LANCZOS)
canvas=Image.new('RGB',(336,280),'white');canvas.paste(crop,((336-crop.width)//2,(280-crop.height)//2))
buf=io.BytesIO();canvas.save(buf,'WEBP',quality=89,method=6);data=buf.getvalue()
(D/'perehorodkovyi-hazobeton.webp').write_bytes(data)
m['perehorodkovyi-hazobeton']={'source_page':'https://udk.ua/','source_image':'https://udk.ua/wp-content/uploads/2025/03/UDK-600x200x100.jpeg','credit':'ТОВ «ЮДК»','license':'manufacturer source credit required','license_url':'https://udk.ua/','transformation':'isolated product silhouette on white','sha256':hashlib.sha256(data).hexdigest(),'reviewed':True}
# Reject the discovered construction drawing (not a packshot).
if m.get('betonni-bloky',{}).get('review_required'):
    m.pop('betonni-bloky')
    (D/'betonni-bloky.webp').unlink(missing_ok=True)
m['stinovyi-hazobeton']['reviewed']=True
M.write_text(json.dumps(m,ensure_ascii=False,indent=2,sort_keys=True)+'\n')
print('CORRECTED',len(m))
