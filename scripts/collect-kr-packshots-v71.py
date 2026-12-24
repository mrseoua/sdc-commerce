#!/usr/bin/env python3
"""Recover category photos from actual, owned SDC product pages; candidates require visual review."""
import base64, hashlib, io, json, re, math, time
from pathlib import Path
from urllib.parse import urlparse,urljoin,unquote
from concurrent.futures import ThreadPoolExecutor
from PIL import Image,ImageOps,ImageDraw,ImageChops
from bs4 import BeautifulSoup
import requests
from playwright.sync_api import sync_playwright

ROOT=Path(__file__).resolve().parents[1]
DEST=ROOT/'scripts/v71-photo-review'
DEST.mkdir(parents=True,exist_ok=True)
REG=ROOT/'themes/sdc-premium/assets/menu/kr-packshots/sources.json'
M=json.loads(REG.read_text())
HOSTS={'sdc.ua','www.sdc.ua','sdc.kr.ua','www.sdc.kr.ua','sdc-stroy.com.ua','www.sdc-stroy.com.ua'}
session=requests.Session()
session.headers['User-Agent']='SDC catalogue migration/1.0'
# Exact product pages verified in the SDC public catalogue.
direct={
 'ekstrudovanyi-pinopolistyrol':'https://sdc.kr.ua/utepliuvach-ekstrudovanyi-xps-styroplit-tekhnopleks-pinopolistyrol-118058040-upakovka-10-plyt/',
 'klei-dlia-teploizoliatsii':'https://sdc.kr.ua/udk-tig-kleyova-sumish-dlya-teploizolyatsiyi-pps-ta-mv/',
 'teploizoliatsiinyi-karton':'https://sdc.kr.ua/karton-bazaltovyi-teploizoliatsiinyi-zhorstkyi-tk-1-5-118085010/',
 'plytka-ruchnoho-formuvannia':'https://sdc.ua/ua/plitka-ruchnoy-formovki-muhr-klinker-em-nf-6-niederrhein-rot-gefl/',
}
rules={
 'hazobetonovi-peremychky':r'(gazobeton|gazoblok).*(peremych|peremich)|(peremych|peremich).*(gazobeton|gazoblok)',
 'shlakobloky':r'shlakoblok',
 'pokrivelni-planky':r'plank.*(karniz|karnyz|konk|konyok|torcev|tortsev|endov|prymyk|primyk)',
 'pokrivelna-ventyliatsiia':r'(aerator|ventilyatsionn|ventyliatsiin|ventilyator).*(krov|pokr|cherep|vilpe)|(krov|pokr|cherep).*(aerator|ventilyatsionn)',
 'snihzatrymuvachi':r'sneg[o-]?zaderzh|snihzatrym',
 'bordyury':r'bord[uy][ry]|bortov',
 'vodovidvidni-lotky':r'(lotok|lotki|lotky).*(vodootvod|vodovidvid|drenazh)|(vodootvod|vodovidvid).*lot',
 'kutova-klinkerna-plytka':r'(uglov|kutov).*(plitk|plytk)|(plitk|plytk).*(uglov|kutov)',
 'plytka-ruchnoho-formuvannia':r'(plitka|plytka).*(ruchn|muhr)',
 'zatyrky-dlia-shviv':r'(zatirk|zatyrk|fuga)',
 'kladochni-sumishi':r'(kladochn|muruvaln).*(smes|sumish|rastvor|rozchyn)|(smes|sumish).*(kladochn|muruvaln)',
 'montazhna-pina':r'(montazhn).*(pena|pina)|(pena|pina).*montazhn',
 'klei-dlia-teploizoliatsii':r'(klei|kley).*(teploizol|utepl)',
 'ekstrudovanyi-pinopolistyrol':r'(xps|ekstrud).*(pinopol|penopol|styro)|(styroplit|styrodur)',
 'vinilovyi-saiding':r'(vinil|vinyl).*sa[iy]d|sa[iy]d.*vinil',
 'kriplennia-fasadnykh-panelei':r'(klyammer|kliamer|klyamer|klammer).*(fasad|panel)',
 'sofity':r'sofit',
 'fibrotsementnyi-saiding':r'(fibrotsement|fibrocement).*sa[iy]d|sa[iy]d.*(fibrotsement|fibrocement)',
 'yevroparkany':r'(evrozabor|yevroparkan)',
 'komplektuiuchi-dlia-ohorozhi':r'(kronshtein|kriplenn|krepezh|stolb|stovp).*(zabor|parkan|ohor)',
 'aksesuary-dlia-mansardnykh-vikon':r'(shtor|zhalyuz|markiz|rolstav).*(fakro|roto|velux)|(fakro|roto|velux).*(shtor|zhalyuz|markiz)',
 'oklady-dlia-mansardnykh-vikon':r'oklad',
 'dekoratyvnyi-kamin':r'dekorativn.*kamen|dekoratyvn.*kamin',
 'marmur':r'(mramor|marmur)',
 'piskovyk':r'(peschanik|piskovyk)',
 'pryrodnyi-kamin':r'(prirodn|naturaln).*kamen|pryrodn.*kamin',
 'travertyn':r'travert[yi]n',
 'kompozytna-armatura-arvit':r'(armatur).*arvit|arvit.*armatur',
 'metaleva-sitka':r'(metallich|metalev|staln|stalev|svarn|zvarn).*(setk|sitk)|(setk|sitk).*(metallich|metalev|staln|stalev)',
 'metalevi-lysty':r'(metallich|metalev|staln|stalev).*(list|lyst)|(list|lyst).*(metallich|metalev|staln|stalev)',
 'profilni-truby':r'(profil).*(trub)|(trub).*profil',
 'staleva-armatura':r'(staln|stalev).*armatur|armatur.*(staln|stalev)',
 'pylomaterialy':r'(pilomaterial|pylomaterial|doska-obrez|doshka-obriz|brus-derev)',
 'fanera':r'fanera',
 'tsviakhy':r'(gvozd|tsviakh)',
 'komplektuiuchi-polikarbonatu':r'(termosha[iy]b|termoshayb|termoshajb)',
 'profili-polikarbonatu':r'profil.*(polikarbonat|polikarbonatu)',
 'teploizoliatsiinyi-karton':r'karton.*(teploizol|bazalt)',
}
def allowed(u):return urlparse(u).scheme=='https' and urlparse(u).hostname in HOSTS
def get(u,limit=10_000_000):
    if not allowed(u):raise ValueError('outside source')
    with session.get(u,timeout=(5,12),stream=True,allow_redirects=False) as r:
        if r.status_code!=200:raise ValueError('HTTP '+str(r.status_code))
        data=bytearray()
        for b in r.iter_content(65536):
            data.extend(b)
            if len(data)>limit:raise ValueError('size')
        return bytes(data)
def normalize(data):
    im=ImageOps.exif_transpose(Image.open(io.BytesIO(data))).convert('RGBA')
    if min(im.size)<90 or im.width*im.height>20_000_000:raise ValueError('dimensions')
    canvas=Image.new('RGBA',im.size,'white');canvas.alpha_composite(im);im=canvas.convert('RGB')
    small=im.copy();small.thumbnail((100,100));w,h=small.size
    border=[small.getpixel((x,y)) for x in range(w) for y in (0,h-1)]+[small.getpixel((x,y)) for y in range(h) for x in (0,w-1)]
    if sum(min(x)>=230 for x in border)/len(border)<.83:raise ValueError('not isolated')
    mask=ImageChops.difference(im,Image.new('RGB',im.size,'white')).convert('L').point(lambda x:255 if x>20 else 0)
    box=mask.getbbox()
    if not box:raise ValueError('blank')
    im=im.crop(box)
    if min(im.size)<20:raise ValueError('too small')
    im=ImageOps.contain(im,(300,246),Image.Resampling.LANCZOS)
    out=Image.new('RGB',(336,280),'white');out.paste(im,((336-im.width)//2,(280-im.height)//2))
    buf=io.BytesIO();out.save(buf,'WEBP',quality=88,method=6);return buf.getvalue()
def sitemap(home):
    try:
        data=get(home+'sitemap.xml',4_000_000)
        xml=BeautifulSoup(data,'xml')
        urls=[v.get_text(strip=True) for v in xml.find_all('loc')]
        allurls=[]
        for u in urls:
            if allowed(u) and (u.endswith('.xml') or '.xml?' in u):
                try:allurls+= [v.get_text(strip=True) for v in BeautifulSoup(get(u,6_000_000),'xml').find_all('loc')]
                except Exception:continue
            else:allurls.append(u)
        return [u for u in allurls if allowed(u)]
    except Exception as e:print('SITEMAP',home,str(e),flush=True);return []
pool=[]
for home in ['https://sdc.kr.ua/','https://sdc-stroy.com.ua/','https://sdc.ua/']:
    pool.extend(sitemap(home))
print('SITEMAP URLS',len(pool),flush=True)
candidates={}
hashes={v['sha256'] for v in M.values()}
names={urlparse(v.get('source_image','')).path.rsplit('/',1)[-1] for v in M.values()}
with sync_playwright() as pw:
    browser=pw.chromium.launch(headless=True)
    ctx=browser.new_context()
    def read(url):
        page=ctx.new_page()
        try:
            page.goto(url,wait_until='domcontentloaded',timeout=10000)
            try:page.locator('h1').first.wait_for(timeout=5000)
            except Exception:pass
            if not allowed(page.url):return None
            return BeautifulSoup(page.content(),'html.parser')
        except Exception:return None
        finally:page.close()
    for slug,pat in rules.items():
        if slug in M:continue
        urls=([direct[slug]] if slug in direct else [])+[u for u in pool if re.search(pat,unquote(urlparse(u).path).lower())]
        urls=list(dict.fromkeys(urls))
        # prefer exact product detail URLs over category index
        urls.sort(key=lambda x:(0 if x==direct.get(slug) else 1,-len(urlparse(x).path)))
        for u in urls[:3]:
            doc=read(u)
            if not doc:continue
            h1=doc.select_one('h1')
            if not h1:continue
            title=h1.get_text(' ',strip=True)
            # Product schema or gallery required; reject category banners.
            gallery=doc.select('.product-gallery img,.gallery__photos img,.product-photo img,.product__photo img,[itemprop="image"],meta[property="og:image"]')
            seen=set()
            for tag in gallery:
                for key in ('data-src','data-original','content','src'):
                    src=urljoin(u,tag.get(key) or '')
                    if not allowed(src) or '/content/images/' not in src or src in seen:continue
                    seen.add(src)
                    name=urlparse(src).path.rsplit('/',1)[-1]
                    if name in names:continue
                    try:
                        data=normalize(get(src));sha=hashlib.sha256(data).hexdigest()
                        if sha in hashes:continue
                        k=slug+'-'+str(sum(1 for v in candidates.values() if v['slug']==slug))
                        (DEST/(k+'.webp')).write_bytes(data)
                        candidates[k]={'slug':slug,'source_page':u,'source_image':src,'product_title':title,'sha256':sha}
                        hashes.add(sha);names.add(name);print('CANDIDATE',k,title,flush=True)
                        if sum(1 for v in candidates.values() if v['slug']==slug)>=2:break
                    except Exception:continue
                if sum(1 for v in candidates.values() if v['slug']==slug)>=2:break
            if any(v['slug']==slug for v in candidates.values()):break
    browser.close()
(DEST/'candidates.json').write_text(json.dumps(candidates,ensure_ascii=False,indent=2)+'\n')
if candidates:
    keys=list(candidates);sheet=Image.new('RGB',(720,math.ceil(len(keys)/4)*142),'white');draw=ImageDraw.Draw(sheet)
    for i,key in enumerate(keys):
        im=Image.open(DEST/(key+'.webp'));im.thumbnail((174,118));x=i%4*180;y=i//4*142
        sheet.paste(im,(x+(180-im.width)//2,y));draw.text((x+2,y+120),key[:29],fill='black')
    bio=io.BytesIO();sheet.save(bio,'WEBP',quality=83);(DEST/'review.b64').write_text(base64.b64encode(bio.getvalue()).decode())
print('TOTAL',len(candidates),flush=True)
