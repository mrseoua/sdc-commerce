#!/usr/bin/env python3
"""Retrieve specific genuine source photos. Stop on rate limiting, review before publishing."""
import base64,hashlib,io,json,math,re,time
from pathlib import Path
from urllib.parse import urljoin,urlparse
from PIL import Image,ImageDraw,ImageOps,ImageChops
import requests
from bs4 import BeautifulSoup
from rembg import remove,new_session
from playwright.sync_api import sync_playwright
ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'scripts/v72-photo-review'
OUT.mkdir(parents=True,exist_ok=True)
rec={}
session=requests.Session()
session.headers['User-Agent']='SDC catalogue migration/1.0 (info@sdc.ua)'
HOSTS={'sdc.ua','www.sdc.ua','sdc.kr.ua','www.sdc.kr.ua','sdc-stroy.com.ua','www.sdc-stroy.com.ua','commons.wikimedia.org','upload.wikimedia.org','thumb.wikimedia.org','udk.ua','www.udk.ua'}
class RateLimit(Exception):pass
def download(u):
    if urlparse(u).scheme!='https' or urlparse(u).hostname not in HOSTS:raise ValueError('host')
    with session.get(u,timeout=(6,15),stream=True,allow_redirects=False) as r:
        if r.status_code==429:raise RateLimit('rate limited')
        r.raise_for_status()
        if r.status_code!=200:raise ValueError('redirect')
        data=bytearray()
        for c in r.iter_content(65536):
            data.extend(c)
            if len(data)>15_000_000:raise ValueError('size')
        return bytes(data)
model=None
def save(slug,i,src,meta):
    global model
    data=download(src)
    im=ImageOps.exif_transpose(Image.open(io.BytesIO(data))).convert('RGBA')
    if im.width*im.height>35_000_000 or min(im.size)<90:raise ValueError('dimensions')
    im.thumbnail((900,900))
    original=im.convert('RGB')
    bg=Image.new('RGBA',im.size,'white');bg.alpha_composite(im);flat=bg.convert('RGB')
    sm=flat.copy();sm.thumbnail((100,100));w,h=sm.size
    border=[sm.getpixel((x,y)) for x in range(w) for y in (0,h-1)]+[sm.getpixel((x,y)) for y in range(h) for x in (0,w-1)]
    if sum(min(x)>=230 for x in border)/len(border)<.83:
        if model is None:model=new_session('u2netp',providers=['CPUExecutionProvider'])
        im=remove(im,session=model)
        bg=Image.new('RGBA',im.size,'white');bg.alpha_composite(im);flat=bg.convert('RGB')
    mask=ImageChops.difference(flat,Image.new('RGB',flat.size,'white')).convert('L').point(lambda x:255 if x>22 else 0)
    box=mask.getbbox()
    if not box:raise ValueError('blank')
    crop=flat.crop(box)
    if min(crop.size)<25:raise ValueError('tiny')
    crop=ImageOps.contain(crop,(300,246),Image.Resampling.LANCZOS)
    out=Image.new('RGB',(336,280),'white');out.paste(crop,((336-crop.width)//2,(280-crop.height)//2))
    buf=io.BytesIO();out.save(buf,'WEBP',quality=88,method=6);data=buf.getvalue()
    key=slug+'-'+str(i);(OUT/(key+'.webp')).write_bytes(data)
    original.thumbnail((500,500));original.save(OUT/(key+'-original.webp'),'WEBP',quality=85)
    rec[key]={'slug':slug,**meta,'sha256':hashlib.sha256(data).hexdigest()}
    print('CANDIDATE',key,flush=True)
pages={
 'bordyury':'https://sdc-stroy.com.ua/bordiur-trotuarnyi-brukland/',
 'vodovidvidni-lotky':'https://sdc-stroy.com.ua/ru/vodostik-betonnyi-trotuarnyi-brukland/',
 'kladochni-sumishi':'https://udk.ua/products/udk-cps/',
}
with sync_playwright() as pw:
    browser=pw.chromium.launch(headless=True)
    ctx=browser.new_context()
    for slug,u in pages.items():
        page=ctx.new_page()
        try:
            page.goto(u,wait_until='domcontentloaded',timeout=15000)
            page.locator('h1').first.wait_for(timeout=7000)
            doc=BeautifulSoup(page.content(),'html.parser')
            title=doc.select_one('h1').get_text(' ',strip=True)
            tags=doc.select('meta[property="og:image"],[itemprop="image"],.product-gallery img,.gallery__photos img,.product-photo img,.product__photo img')
            urls=[]
            for t in tags:
                for a in ('content','data-src','src','data-original'):
                    x=urljoin(u,t.get(a) or '')
                    if ('/content/images/' in x or (urlparse(x).hostname in ('udk.ua','www.udk.ua') and '/wp-content/uploads/' in x)) and x not in urls:urls.append(x)
            for i,src in enumerate(urls[:3]):
                try:
                    meta={'source_page':u,'source_image':src,'product_title':title}
                    if 'udk.ua' in u:meta.update(credit='ТОВ «ЮДК»',license='manufacturer source credit required',license_url='https://udk.ua/')
                    save(slug,i,src,meta)
                except RateLimit:break
                except Exception as e:print('REJECT',slug,str(e),flush=True)
        except Exception as e:print('PAGE',slug,str(e),flush=True)
        finally:page.close()
    browser.close()
# Specific commercially reusable Commons files, sequential requests only.
# Do not circumvent a server's rate limit: stop that source on 429.
commons={
 'pokrivelna-ventyliatsiia':'Gravity Roof Vent.jpg',
 'shlakobloky':'Cinder block.jpg',
 'bordyury':'Concrete Curbs - PREFA Sučany - Slovakia 03.jpg',
 'vodovidvidni-lotky':'Beton channel super 300.jpg',
 'fanera':'Birch plywood.jpg',
 'tsviakhy':'Metal nails.jpg',
 'staleva-armatura':'Rebarbundles.jpg',
 'travertyn':'Travertine (GeoDIL number - 489).jpg',
 'marmur':'Brown marble (GeoDIL number - 508).jpg',
 'pryrodnyi-kamin':'Marble breccia (GeoDIL number - 467).jpg',
 'pylomaterialy':'Stacked Lumber (53832000192).jpg',
 'profilni-truby':'Metal pipes 24.jpg',
 'metaleva-sitka':'GI welded mesh 100mm 6mm (1).jpg',
}
for slug,name in commons.items():
    try:
        resp=session.get('https://commons.wikimedia.org/w/api.php',params={'action':'query','titles':'File:'+name,'prop':'imageinfo','iiprop':'url|extmetadata','iiurlwidth':500,'format':'json'},timeout=(5,12))
        if resp.status_code==429:break
        resp.raise_for_status()
        page=next(iter(resp.json()['query']['pages'].values()));inf=page['imageinfo'][0];md=inf['extmetadata']
        def val(k):return BeautifulSoup(md.get(k,{}).get('value',''),'html.parser').get_text(' ',strip=True)
        lic=val('LicenseShortName');artist=val('Artist')
        if not re.match(r'^(CC BY(?:-SA)? [1-4]\.0|CC0|Public domain)',lic,re.I):continue
        if not artist and not lic.lower().startswith(('cc0','public domain')):continue
        src=inf.get('thumburl') or inf['url']
        if urlparse(src).hostname not in ('upload.wikimedia.org','thumb.wikimedia.org'):src=inf['url']
        time.sleep(2)
        save(slug,10,src,{'source_page':inf['descriptionurl'],'source_image':inf['url'],'credit':artist,'license':lic,'license_url':val('LicenseUrl'),'source_title':page['title'],'transformation':'background isolated; resized to category tile'})
    except RateLimit:print('COMMONS rate limited; stop',flush=True);break
    except Exception as e:print('REJECT SOURCE',slug,str(e),flush=True)
    time.sleep(2)
(OUT/'candidates.json').write_text(json.dumps(rec,ensure_ascii=False,indent=2)+'\n')
if rec:
    keys=list(rec);sheet=Image.new('RGB',(720,math.ceil(len(keys)/4)*142),'white');draw=ImageDraw.Draw(sheet)
    for i,key in enumerate(keys):
        im=Image.open(OUT/(key+'.webp'));im.thumbnail((174,118));x=(i%4)*180;y=(i//4)*142
        sheet.paste(im,(x+(180-im.width)//2,y));draw.text((x+2,y+120),key[:29],fill='black')
    b=io.BytesIO();sheet.save(b,'WEBP',quality=85);(OUT/'review.b64').write_text(base64.b64encode(b.getvalue()).decode())
print('TOTAL',len(rec),flush=True)
