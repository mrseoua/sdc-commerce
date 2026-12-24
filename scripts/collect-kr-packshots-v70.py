#!/usr/bin/env python3
"""Collect explicitly identified, reusable photographs; do not auto-publish unreviewed assets."""
import base64,html,io,json,re,math,hashlib
from pathlib import Path
from urllib.parse import urlparse, urljoin
from concurrent.futures import ThreadPoolExecutor
import requests
from bs4 import BeautifulSoup
from PIL import Image,ImageDraw,ImageOps,ImageChops
from rembg import remove,new_session

ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'scripts/v70-photo-review'
OUT.mkdir(parents=True,exist_ok=True)
# These files are specific subject candidates, not a general web image search.
sources={
 'betonni-bloky':['Concrete Masonry blocks.jpg','Concrete block.jpg'],
 'shlakobloky':['Concrete Masonry blocks.jpg'],
 'staleva-armatura':['Арматурный прокат.jpg','Rebar combo.jpg'],
 'metaleva-sitka':['GI welded mesh 100mm 6mm (1).jpg','GI welded Fence 100mm 6mm (2).jpg'],
 'profilni-truby':['Metal pipes 24.jpg'],
 'lysty-polikarbonatu':['Twinwall Polycarbonate Sheet.jpg'],
 'samorizy':['Selftap.jpg','Bohrschraube (fcm).jpg','Phillips screw.jpg'],
 'tsviakhy':['Metal nails.jpg','Steel nails.jpg'],
 'piskovyk':['Jacobsville Sandstone sample.jpg','Sandstone sample, Vosges.jpg'],
 'travertyn':['Travertine 3.jpg','Travertine 8.jpg','Travertino.jpg'],
 'marmur':['Daleti white-ethiope.jpg','Marble - 2920.jpg'],
 'pryrodnyi-kamin':['Travertine 10.jpg'],
 'ekstrudovanyi-pinopolistyrol':['Styrodur.jpg','Foam Board.jpg'],
 'paroizoliatsiini-plivky':['Dampfbremse-WIRBAU-Climaroll-DB2.jpg','Dampfbremsfolie Dachabdichtung baupark24.jpg','Aluminum foil sauna vapor barrier.jpg'],
 'inshi-kriplennia':['Two spire clips.jpg'],
 'pylomaterialy':['Stacked Lumber (53832000192).jpg'],
}
session=requests.Session()
session.headers['User-Agent']='SDC category photo sourcing/1.0 (contact: info@sdc.ua)'
def clean(v):return BeautifulSoup(v or '', 'html.parser').get_text(' ',strip=True)
def getinfo(name):
    r=session.get('https://commons.wikimedia.org/w/api.php',params={'action':'query','titles':'File:'+name,'prop':'imageinfo','iiprop':'url|extmetadata|mime','iiurlwidth':640,'format':'json'},timeout=(8,20))
    r.raise_for_status()
    page=next(iter(r.json()['query']['pages'].values()))
    inf=page['imageinfo'][0];md=inf['extmetadata']
    def val(k):return clean(md.get(k,{}).get('value',''))
    lic=val('LicenseShortName')
    if not re.match(r'^(CC BY(?:-SA)? [1-4]\.0|CC0|Public domain)',lic,re.I):raise ValueError('not commercially reusable')
    artist=val('Artist')
    if not artist and not lic.lower().startswith(('cc0','public domain')):raise ValueError('missing author')
    allowed={'upload.wikimedia.org','commons.wikimedia.org'}
    urls=[urljoin('https://commons.wikimedia.org/',v) for v in (inf.get('thumburl'),inf.get('url')) if v]
    src=next((v for v in urls if urlparse(v).scheme=='https' and urlparse(v).hostname in allowed),None)
    if not src:raise ValueError('asset host '+str([urlparse(v).hostname for v in urls]))
    with session.get(src,timeout=(8,25),stream=True) as a:
        a.raise_for_status()
        if urlparse(a.url).hostname not in allowed:raise ValueError('redirect host '+str(urlparse(a.url).hostname))
        data=bytearray()
        for c in a.iter_content(65536):
            data.extend(c)
            if len(data)>10000000:raise ValueError('oversize')
    return bytes(data),{'source_page':inf['descriptionurl'],'source_image':inf['url'],'credit':artist,'license':lic,'license_url':val('LicenseUrl'),'source_title':page['title'],'transformation':'isolated actual photographic subject on white; normalized to category tile'}
def collect(job):
    slug,i,name=job
    try:return slug,i,name,*getinfo(name)
    except Exception as e:print('REJECT SOURCE',slug,name,str(e),flush=True);return None
jobs=[(k,i,name) for k,vals in sources.items() for i,name in enumerate(vals)]
with ThreadPoolExecutor(max_workers=4) as pool:raw=[x for x in pool.map(collect,jobs) if x]
model=new_session('u2netp',providers=['CPUExecutionProvider']) if raw else None
records={}
for slug,i,name,data,meta in raw:
    try:
        im=ImageOps.exif_transpose(Image.open(io.BytesIO(data))).convert('RGBA')
        if im.width*im.height>25000000 or min(im.size)<100:raise ValueError('dimensions')
        im.thumbnail((800,800))
        # Use alpha or existing white edges first; otherwise remove only background.
        edge=Image.new('RGB',im.size,'white');edge.paste(im,mask=im.getchannel('A'))
        small=edge.copy();small.thumbnail((80,80));w,h=small.size
        border=[small.getpixel((x,y)) for x in range(w) for y in (0,h-1)]+[small.getpixel((x,y)) for y in range(h) for x in (0,w-1)]
        if sum(min(p)>=238 for p in border)/len(border)<.93:
            im=remove(im,session=model)
        bg=Image.new('RGBA',im.size,'white');bg.alpha_composite(im);bg=bg.convert('RGB')
        diff=ImageChops.difference(bg,Image.new('RGB',bg.size,'white')).convert('L').point(lambda x:255 if x>24 else 0)
        box=diff.getbbox()
        if not box:raise ValueError('empty')
        crop=bg.crop(box)
        if min(crop.size)<32:raise ValueError('tiny object')
        crop=ImageOps.contain(crop,(300,246),Image.Resampling.LANCZOS)
        result=Image.new('RGB',(336,280),'white');result.paste(crop,((336-crop.width)//2,(280-crop.height)//2))
        output=io.BytesIO();result.save(output,'WEBP',quality=88,method=6)
        key=f'{slug}-{i}';bb=output.getvalue()
        (OUT/(key+'.webp')).write_bytes(bb)
        records[key]={'slug':slug,**meta,'sha256':hashlib.sha256(bb).hexdigest()}
        print('CANDIDATE',key,name,flush=True)
    except Exception as e:print('REJECT',slug,name,str(e),flush=True)
(OUT/'candidates.json').write_text(json.dumps(records,ensure_ascii=False,indent=2)+'\n')
if records:
    keys=list(records)
    sheet=Image.new('RGB',(720,math.ceil(len(keys)/4)*142),'white')
    draw=ImageDraw.Draw(sheet)
    for i,key in enumerate(keys):
        im=Image.open(OUT/(key+'.webp'));im.thumbnail((174,118));x=(i%4)*180;y=(i//4)*142
        sheet.paste(im,(x+(180-im.width)//2,y))
        draw.text((x+2,y+120),key[:29],fill='black')
    out=io.BytesIO();sheet.save(out,'WEBP',quality=83)
    (OUT/'review.b64').write_text(base64.b64encode(out.getvalue()).decode())
print('REVIEW',len(records),flush=True)
