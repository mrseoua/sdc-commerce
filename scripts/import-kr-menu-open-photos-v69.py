#!/usr/bin/env python3
"""Only reusable product/category photographs, with explicit source credits.
Candidate images are staged in a branch for visual review."""
import hashlib,html,io,json,re,time
from pathlib import Path
from urllib.parse import urlparse
import requests
from PIL import Image,ImageChops,ImageOps,ImageDraw
from bs4 import BeautifulSoup

ROOT=Path(__file__).resolve().parents[1]
DEST=ROOT/'themes/sdc-premium/assets/menu/kr-packshots'
MP=DEST/'sources.json'
m=json.loads(MP.read_text())
s=requests.Session()
s.headers['User-Agent']='SDC-Category-Photo-Audit/1.0 (category image sourcing; info@sdc.ua)'
queries={
 'betonni-bloky':'concrete masonry block',
 'shlakobloky':'cinder block',
 'hazobetonovi-peremychky':'aerated concrete lintel',
 'bordyury':'concrete kerb stone',
 'vodovidvidni-lotky':'linear drainage channel grate',
 'pokrivelna-ventyliatsiia':'roof ventilation vent',
 'pokrivelni-planky':'roof flashing metal',
 'snihzatrymuvachi':'roof snow guard',
 'kutova-klinkerna-plytka':'corner brick slip',
 'plytka-ruchnoho-formuvannia':'handmade clay tile',
 'kladochni-sumishi':'masonry mortar bag',
 'zatyrky-dlia-shviv':'tile grout bag',
 'montazhna-pina':'expanding polyurethane foam can',
 'klei-dlia-teploizoliatsii':'insulation adhesive mortar bag',
 'ekstrudovanyi-pinopolistyrol':'extruded polystyrene insulation board',
 'paroizoliatsiini-plivky':'vapor barrier membrane roll',
 'teploizoliatsiinyi-karton':'refractory insulation board',
 'fibrotsementni-paneli':'fiber cement board',
 'fibrotsementnyi-saiding':'fiber cement siding sample',
 'vinilovyi-saiding':'vinyl siding sample',
 'sofity':'perforated soffit panel',
 'kriplennia-fasadnykh-panelei':'cladding fixing clip',
 'yevroparkany':'precast concrete fence panel',
 'komplektuiuchi-dlia-ohorozhi':'fence bracket',
 'oklady-dlia-mansardnykh-vikon':'roof window flashing',
 'aksesuary-dlia-mansardnykh-vikon':'roof window blind',
 'pryrodnyi-kamin':'natural building stone sample',
 'dekoratyvnyi-kamin':'decorative stone veneer sample',
 'travertyn':'travertine stone sample',
 'marmur':'marble stone sample',
 'piskovyk':'sandstone sample',
 'staleva-armatura':'steel rebar',
 'profilni-truby':'square steel tube',
 'metalevi-lysty':'steel sheet metal',
 'metaleva-sitka':'welded wire mesh',
 'fanera':'plywood sample',
 'pylomaterialy':'sawn timber boards',
 'samorizy':'self tapping screw',
 'tsviakhy':'metal nail',
 'inshi-kriplennia':'anchor bolt',
 'lysty-polikarbonatu':'multiwall polycarbonate sheet',
 'profili-polikarbonatu':'polycarbonate joining profile',
 'komplektuiuchi-polikarbonatu':'polycarbonate fixing washer',
 'kompozytna-armatura-arvit':'fiberglass rebar',
 'trotuarna-plytka':'concrete paving stone',
 'lakofarbovi-materialy':'paint can',
 'uteplennia':'mineral wool insulation',
 'materialy-dlia-pechei-ta-kaminiv':'firebrick',
 'armatura':'steel reinforcement bar',
 'cement-ta-sypuchi':'cement bag',
 'fasadni-paneli':'facade cladding panel',
 'profnastyl-ta-shtakhetnyk':'corrugated metal panel',
 'mansardni-vikna-ta-skhody':'roof window',
 'pryrodnyi-ta-dekoratyvnyi-kamin':'building stone sample',
 'derevyna-ta-plyty':'wood boards',
 'kriplennia':'metal fasteners bolts screws',
 'polikarbonat':'polycarbonate panel',
}
def get(u,maxsize=12_000_000):
    host=urlparse(u).hostname or ''
    if urlparse(u).scheme!='https' or host not in {'upload.wikimedia.org','udk.ua','www.udk.ua'}:
        raise ValueError('unapproved asset host')
    with s.get(u,timeout=(8,20),stream=True,allow_redirects=False) as r:
        r.raise_for_status()
        if r.status_code!=200:raise ValueError('redirect')
        out=bytearray()
        for block in r.iter_content(65536):
            out.extend(block)
            if len(out)>maxsize:raise ValueError('size')
        return bytes(out)
def save(slug,im,meta):
    im=ImageOps.contain(im.convert('RGB'),(300,246),Image.Resampling.LANCZOS)
    canvas=Image.new('RGB',(336,280),'white')
    canvas.paste(im,((336-im.width)//2,(280-im.height)//2))
    bio=io.BytesIO();canvas.save(bio,'WEBP',quality=89,method=6)
    data=bio.getvalue();digest=hashlib.sha256(data).hexdigest()
    if any(v['sha256']==digest for k,v in m.items() if k!=slug):raise ValueError('duplicate')
    (DEST/(slug+'.webp')).write_bytes(data)
    m[slug]={**meta,'sha256':digest}
    print('OK',slug,meta['source_page'],flush=True)
def packshot(data):
    im=Image.open(io.BytesIO(data))
    if im.width*im.height>24000000 or min(im.size)<150:raise ValueError('dimensions')
    im=ImageOps.exif_transpose(im).convert('RGBA')
    bg=Image.new('RGBA',im.size,'white');bg.alpha_composite(im);im=bg.convert('RGB')
    small=im.copy();small.thumbnail((120,120))
    w,h=small.size
    edge=[small.getpixel((x,y)) for x in range(w) for y in (0,h-1)]+[small.getpixel((x,y)) for y in range(h) for x in (0,w-1)]
    if sum(min(v)>=235 for v in edge)/len(edge)<.9:raise ValueError('not isolated on white')
    mask=ImageChops.difference(im,Image.new('RGB',im.size,'white')).convert('L').point(lambda x:255 if x>24 else 0)
    bounds=mask.getbbox()
    if not bounds:raise ValueError('blank')
    crop=im.crop(bounds)
    if min(crop.size)<35 or max(crop.size)/min(crop.size)>8:raise ValueError('shape')
    return crop
# Product manufacturer explicitly requires a link for partial use of site materials.
# Crop only the exact subject polygon from its published product image (not branding or dimensions).
try:
    url='https://udk.ua/wp-content/uploads/2025/03/UDK-600x200x300.jpeg'
    im=Image.open(io.BytesIO(get(url))).convert('RGB')
    sx,sy=im.width/1000,im.height/923
    pts=[(161,430),(646,323),(838,381),(837,569),(327,721),(162,626)]
    mask=Image.new('L',im.size,0);ImageDraw.Draw(mask).polygon([(round(x*sx),round(y*sy)) for x,y in pts],fill=255)
    bg=Image.new('RGB',im.size,'white');bg.paste(im,mask=mask)
    save('stinovyi-hazobeton',bg.crop(mask.getbbox()),{'source_page':'https://udk.ua/gazobeton/stinovyj-udk-block/','source_image':url,'credit':'ТОВ «ЮДК»','license':'manufacturer source credit required','license_url':'https://udk.ua/','transformation':'isolated product silhouette on white'})
except Exception as e:print('UDK',str(e),flush=True)
# Preserve official source for a direct review of the partition block, without guessing its silhouette.
try:
    url='https://udk.ua/wp-content/uploads/2025/03/UDK-600x200x100.jpeg'
    data=get(url);im=Image.open(io.BytesIO(data)).convert('RGB')
    im.thumbnail((700,700));out=io.BytesIO();im.save(out,'WEBP',quality=80)
    import base64
    (ROOT/'scripts/v69-partition-review.b64').write_text(base64.b64encode(out.getvalue()).decode())
except Exception as e:print('UDK PARTITION',str(e),flush=True)
def clean(x):return BeautifulSoup(x or '', 'html.parser').get_text(' ',strip=True)
used={urlparse(v.get('source_image','')).path.rsplit('/',1)[-1] for v in m.values()}
for slug,query in queries.items():
    if slug in m:continue
    try:
        resp=s.get('https://commons.wikimedia.org/w/api.php',params={'action':'query','generator':'search','gsrsearch':query+' filetype:bitmap','gsrnamespace':6,'gsrlimit':25,'prop':'imageinfo','iiprop':'url|extmetadata|mime','iiurlwidth':600,'format':'json'},timeout=(8,20))
        resp.raise_for_status()
        for page in sorted(resp.json().get('query',{}).get('pages',{}).values(),key=lambda p:p.get('index',999)):
            info=(page.get('imageinfo') or [{}])[0]
            meta=info.get('extmetadata',{})
            def v(k):return clean(meta.get(k,{}).get('value',''))
            license=v('LicenseShortName');creator=v('Artist')
            if not re.match(r'^(CC BY(?:-SA)? [1-4]\.0|CC0|Public domain)',license,re.I):continue
            if not creator and not license.lower().startswith(('cc0','public domain')):continue
            title=page.get('title','')
            if re.search(r'(diagram|logo|icon|symbol|map|drawing|illustration|render|sketch|patent|screenshot)',title,re.I):continue
            src=info.get('thumburl') or info.get('url','')
            if not src or not info.get('descriptionurl'):continue
            name=urlparse(info.get('url',src)).path.rsplit('/',1)[-1]
            if name in used:continue
            try:
                im=packshot(get(src))
                save(slug,im,{'source_page':info['descriptionurl'],'source_image':info.get('url',src),'credit':creator,'license':license,'license_url':v('LicenseUrl'),'source_title':title,'transformation':'cropped and normalized white background','review_required':True})
                used.add(name);break
            except Exception:continue
    except Exception as e:print('COMMONS',slug,type(e).__name__,str(e),flush=True)
    time.sleep(.4)
MP.write_text(json.dumps(m,ensure_ascii=False,indent=2,sort_keys=True)+'\n')
print('TOTAL',len(m),flush=True)
# Contact sheet for human visual validation of new licensed candidates.
new=[k for k,v in m.items() if v.get('review_required')]
if new:
    import base64,math
    sheet=Image.new('RGB',(660,math.ceil(len(new)/4)*125),'white');d=ImageDraw.Draw(sheet)
    for i,slug in enumerate(new):
        im=Image.open(DEST/(slug+'.webp')).convert('RGB');im.thumbnail((156,100))
        x=(i%4)*165;y=(i//4)*125
        sheet.paste(im,(x+(165-im.width)//2,y))
        d.text((x+2,y+103),slug[:25],fill='black')
    bio=io.BytesIO();sheet.save(bio,'WEBP',quality=75)
    (ROOT/'scripts/v69-commons-review.b64').write_text(base64.b64encode(bio.getvalue()).decode())
