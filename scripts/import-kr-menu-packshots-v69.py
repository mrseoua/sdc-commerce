#!/usr/bin/env python3
"""Supplement category photography from existing public SDC product pages only."""
import hashlib, io, json, re, time
from pathlib import Path
from urllib.parse import urljoin,urlparse
import requests
from bs4 import BeautifulSoup
from PIL import Image,ImageOps,ImageChops
from playwright.sync_api import sync_playwright

ROOT=Path(__file__).resolve().parents[1]
DEST=ROOT/'themes/sdc-premium/assets/menu/kr-packshots'
HOSTS={'sdc.kr.ua','sdc-stroy.com.ua','sdc.ua','www.sdc.kr.ua','www.sdc-stroy.com.ua','www.sdc.ua'}
manifest=json.loads((DEST/'sources.json').read_text())
# Search by the actual product title, not a general category/banner.
rules={
 'stinovyi-hazobeton':r'(газобетон|газоблок).*(600.{0,4}200.{0,4}(250|300|375|400|500))',
 'hazobetonovi-peremychky':r'(газобетон|газоблок).*(перемыч|перемич)|(перемыч|перемич).*(газобетон|газоблок)',
 'betonni-bloky':r'(?<!газо)бетонн[ыиі]?й?\s+(стенов[оыий]+\s+)?блок|блок\s+бетонн',
 'shlakobloky':r'шлакоблок',
 'klinkerna-tsehla-kerameya':r'(клинкер|клінкер).*(керамей|kerameya)|(керамей|kerameya).*(кирпич|цегл)',
 'tsehla-ruchnoho-formuvannia':r'(кирпич|цегл).*(ручн|handform)',
 'bitumna-cherepytsia':r'(битумн|бітумн).*(черепиц|черепиця)',
 'kompozytna-cherepytsia':r'(композитн).*(черепиц|черепиця)',
 'tsementno-pishchana-cherepytsia':r'(цементно.песчан|цементно.піщан).*(черепиц|черепиця)',
 'pokrivelna-ventyliatsiia':r'(вентиляцион|вентиляційн|аэратор|аератор|вентилятор)',
 'pokrivelni-planky':r'(планка|планки).*(коньк|карниз|торцев|покрів|кров|ендов|примык|примик)',
 'snihzatrymuvachi':r'(снегозадерж|снігозатрим)',
 'vodostichni-truby':r'(водосточ|водостіч|galeco|ruukki).*(труба)|(труба).*(водосточ|водостіч|galeco|ruukki)',
 'vodostichni-liiky':r'(воронка|лійка).*(galeco|ruukki|водост)|(galeco|ruukki|водост).*(воронка|лійка)',
 'vodostichni-kolina':r'(колено|коліно).*(galeco|ruukki|водост)|(galeco|ruukki|водост).*(колено|коліно)',
 'kronshteiny-vodostoku':r'(кронштейн|хомут).*(galeco|ruukki|водост|желоб|жолоб)|(galeco|ruukki|водост).*(кронштейн|хомут)',
 'zahylushky-vodostoku':r'(заглушка|соединитель|з.єднувач).*(galeco|ruukki|желоб|жолоб)|(galeco|ruukki).*(заглушка|соединитель)',
 'klinkerna-brukivka':r'(клинкер|клінкер).*(брусчат|бруків)|(брусчат|бруків).*(клинкер|клінкер)',
 'bordyury':r'(бордюр|бортовий камінь)',
 'vodovidvidni-lotky':r'(лоток|лотки).*(водоотвод|водовідвід|дренаж)',
 'fasadna-plytka':r'(фасадн|облицовоч|облицювальн).*(плитк)',
 'kutova-klinkerna-plytka':r'(углов|кутов).*(плитк)',
 'plytka-ruchnoho-formuvannia':r'плитк.*ручн',
 'kladochni-sumishi':r'(кладочн|мурувальн|кладочна).*(смес|суміш|раствор|розчин)|(смес|суміш).*(кладочн|мурувальн)',
 'zatyrky-dlia-shviv':r'(затирк|затірк|фуга)',
 'montazhna-pina':r'(монтажн).*(пена|піна)|(пена|піна).*монтажн',
 'hermetyky':r'(герметик)',
 'klei-dlia-teploizoliatsii':r'(клей|клеєва).*(теплоизол|теплоізол|утепл)',
 'teploizoliatsiinyi-karton':r'(картон).*(теплоизол|теплоізол|огнеупор|вогнетрив)|(теплоизол|теплоізол).*картон',
 'pichna-shpaklivka':r'(шпакл|шпатл).*(печ|піч|камин|камін)|(печ|піч).*шпакл',
 'kompozytna-armatura-arvit':r'(арматур).*(arvit|арвіт)|(arvit|арвіт).*арматур',
 'ekstrudovanyi-pinopolistyrol':r'(xps|екстру[дз]|экстру[дз])',
 'paroizoliatsiini-plivky':r'(пароизол|пароізол)',
 'fibrotsementni-paneli':r'(фиброцемент|фіброцемент|kmew).*(панел|плит)|(панел|плит).*(фиброцемент|фіброцемент|kmew)',
 'fibrotsementnyi-saiding':r'(фиброцемент|фіброцемент).*сайдинг|сайдинг.*(фиброцемент|фіброцемент)',
 'vinilovyi-saiding':r'(винил|вініл).*сайдинг|сайдинг.*(винил|вініл)',
 'sofity':r'(софит|софіт)',
 'kriplennia-fasadnykh-panelei':r'(кляммер|клямер|кляймер).*(фасад|панел|плит)',
 'yevroparkany':r'(еврозабор|європаркан)',
 'komplektuiuchi-dlia-ohorozhi':r'(кронштейн|крепеж|кріплення|столб|стовп).*(забор|паркан|огор)',
 'oklady-dlia-mansardnykh-vikon':r'(оклад).*(fakro|roto|velux|окн|вік)',
 'aksesuary-dlia-mansardnykh-vikon':r'(штор|жалюз|маркиз|маркiз|рольстав).*(fakro|roto|velux)',
 'pryrodnyi-kamin':r'(природн|натуральн).*(камень|камінь)',
 'dekoratyvnyi-kamin':r'(декоративн).*(камень|камінь)',
 'travertyn':r'(травертин)','marmur':r'(мрамор|мармур)','piskovyk':r'(песчаник|пісковик)',
 'staleva-armatura':r'(стальн|сталев).*(арматур)|(арматур).*(стальн|сталев)',
 'profilni-truby':r'(профильн|профільн).*труб|труб.*(профильн|профільн)',
 'metalevi-lysty':r'(металлическ|металев|стальн|сталев).*(лист)|(лист).*(металлическ|металев|стальн|сталев)',
 'metaleva-sitka':r'(металлическ|металев|стальн|сталев|сварн|зварн).*(сетк|сітк)|(сетк|сітк).*(металлическ|металев|стальн|сталев)',
 'fanera':r'фанера','pylomaterialy':r'(пиломатериал|пиломатеріал|доска обрез|дошка обріз|брус дерев)',
 'samorizy':r'(саморез|саморіз)','tsviakhy':r'(гвозд|цвях)','inshi-kriplennia':r'(анкер|дюбель|болт)',
 'lysty-polikarbonatu':r'(лист|сотовый|стільниковий|монолитн|монолітн).*поликарбонат|полікарбонат.*(лист|стільниковий|монолітн)',
 'profili-polikarbonatu':r'(профил|профіл).*(поликарбонат|полікарбонат)',
 'komplektuiuchi-polikarbonatu':r'(термошайб|лента|стрічка).*(поликарбонат|полікарбонат)|термошайб',
}
# Explicit verified category/product URLs to scan. Only the own catalogues.
seeds=['https://sdc.kr.ua/gazobeton/','https://sdc.kr.ua/hazobetonnyi-blok-hazoblok-udk-block-400-600200300-mm/','https://sdc.kr.ua/hazobetonnyi-blok-hazoblok-udk-block-400-600200500-mm/','https://sdc.ua/vodostochnye-sistemy/','https://sdc.ua/bitumnaya-cherepitsa/','https://sdc.ua/kompozitnaya-cherepitsa/','https://sdc.ua/tsementno-peschanaya-cherepitsa-alyaska/','https://sdc.ua/tsementno-peschanaya-cherepitsa-alyaska-dvoynaya-rimskaya-korichnevaya-matovaya/','https://sdc.ua/krovelnye-materialy/','https://sdc.kr.ua/klinkerna-tsehla-kerameiia/','https://sdc.ua/kirpich-ruchnoy-formovki/','https://sdc.ua/klinkernaya-bruschatka/','https://sdc.ua/klinkernaya-plitka-dlya-sten/','https://sdc.ua/plitka-ruchnoy-formovki/','https://sdc.ua/ventilyatsiya/','https://sdc.ua/fasadnye-paneli-kmew/']
session=requests.Session()
def valid(u):return urlparse(u).scheme=='https' and urlparse(u).hostname in HOSTS
def get(u):
    if not valid(u):raise ValueError('source')
    with session.get(u,timeout=(5,12),allow_redirects=False,stream=True) as r:
        if r.status_code!=200:raise ValueError('HTTP')
        data=bytearray()
        for chunk in r.iter_content(65536):
            data.extend(chunk)
            if len(data)>8000000:raise ValueError('size')
        return bytes(data)
def normalize(data):
    im=Image.open(io.BytesIO(data))
    if min(im.size)<90 or im.width*im.height>25000000:raise ValueError('dimensions')
    im=ImageOps.exif_transpose(im).convert('RGBA')
    white=Image.new('RGBA',im.size,'white');white.alpha_composite(im);im=white.convert('RGB')
    sm=im.copy();sm.thumbnail((100,100));w,h=sm.size
    edge=[sm.getpixel((x,y)) for x in range(w) for y in (0,h-1)]+[sm.getpixel((x,y)) for y in range(h) for x in (0,w-1)]
    if sum(min(p)>=230 for p in edge)/len(edge)<.8:raise ValueError('background')
    mask=ImageChops.difference(im,Image.new('RGB',im.size,'white')).convert('L').point(lambda x:255 if x>20 else 0)
    bounds=mask.getbbox()
    if not bounds:raise ValueError('blank')
    im=im.crop(bounds)
    if min(im.size)<25:raise ValueError('object')
    im=ImageOps.contain(im,(300,246),Image.Resampling.LANCZOS)
    canvas=Image.new('RGB',(336,280),'white');canvas.paste(im,((336-im.width)//2,(280-im.height)//2))
    out=io.BytesIO();canvas.save(out,'WEBP',quality=88,method=6)
    return out.getvalue()
# V69: visually checked U-block asset was incorrectly assigned to concrete blocks.
if 'betonni-bloky' in manifest and 'u-block' in manifest['betonni-bloky'].get('source_image','').lower():
    from shutil import copyfile
    copyfile(DEST/'betonni-bloky.webp',DEST/'hazobetonovi-u-bloky.webp')
    manifest['hazobetonovi-u-bloky']=manifest.pop('betonni-bloky')
    (DEST/'betonni-bloky.webp').unlink()
# The legacy yellow UDK pallet is not a photograph of the block itself.
for bad in ('perehorodkovyi-hazobeton','stinovyi-hazobeton'):
    if bad in manifest and not manifest[bad].get('reviewed'):
        manifest.pop(bad);(DEST/(bad+'.webp')).unlink(missing_ok=True)
used={v['sha256'] for v in manifest.values()}
used_names={urlparse(v['source_image']).path.rsplit('/',1)[-1] for v in manifest.values()}
def save(slug,page,src,title):
    if slug in manifest or not valid(src) or '/content/images/' not in src:return
    name=urlparse(src).path.rsplit('/',1)[-1]
    if name in used_names:return
    try:
        data=normalize(get(src));digest=hashlib.sha256(data).hexdigest()
        if digest in used:return
        (DEST/(slug+'.webp')).write_bytes(data)
        manifest[slug]={'source_page':page,'source_image':src,'sha256':digest,'product_title':title}
        used.add(digest);used_names.add(name)
        print('OK',slug,title,src,flush=True)
    except Exception:pass
def matches(title):return [slug for slug,pat in rules.items() if slug not in manifest and re.search(pat,title.lower())]
def inspect(doc,page):
    for card in doc.select('.catalogCard,.catalog-card,[itemtype$="/Product"]'):
        title=' '.join((card.select_one('.catalogCard-title,.catalogCard-name,[itemprop="name"]') or card).stripped_strings)[:240]
        for img in card.select('img'):
            alt=img.get('alt','')
            for slug in matches(title+' '+alt):
                for k in ('data-src','data-original','src'):
                    src=urljoin(page,img.get(k) or '')
                    save(slug,page,src,title or alt)
    title=doc.select_one('h1')
    if title:
        t=title.get_text(' ',strip=True)
        for slug in matches(t):
            for im in doc.select('meta[property="og:image"],.product-gallery img,.gallery__photos img,.product-photo img,[itemprop="image"]'):
                src=urljoin(page,im.get('content') or im.get('data-src') or im.get('src') or '')
                save(slug,page,src,t)
def main():
    direct={
      'stinovyi-hazobeton':('https://sdc.ua/gazobetonnyy-blok-gazoblok-udk-block-400-600200300-mm/','https://sdc.ua/content/images/20/496x530l80mc0/gazobetonnyy-blok-gazoblok-udk-block-400-600200300-mm-91600494751622.webp'),
      'perehorodkovyi-hazobeton':('https://sdc.ua/gazobetonnyy-blok-gazoblok-udk-block-400-600200100-mm/','https://sdc.ua/content/images/49/496x530l80mc0/gazobetonnyy-blok-gazoblok-udk-block-400-600200100-mm-97987060880162.webp'),
    }
    for slug,(page,src) in direct.items():save(slug,page,src,slug)
    with sync_playwright() as pw:
        browser=pw.chromium.launch(headless=True)
        ctx=browser.new_context()
        def read(u):
            page=ctx.new_page()
            try:
                page.goto(u,wait_until='domcontentloaded',timeout=12000)
                try:page.locator('a[href]').first.wait_for(timeout=5000)
                except Exception:pass
                if not valid(page.url):return None
                return BeautifulSoup(page.content(),'html.parser')
            except Exception:return None
            finally:page.close()
        todo=list(seeds);seen=set()
        # Discover actual links from each public storefront, not guessed paths.
        for home in ['https://sdc.kr.ua/','https://sdc-stroy.com.ua/','https://sdc.ua/']:
            doc=read(home)
            if not doc:continue
            for a in doc.select('a[href]'):
                t=a.get_text(' ',strip=True);u=urljoin(home,a.get('href',''))
                if valid(u) and matches(t) and u not in todo:todo.append(u)
        # Bound the crawl. Category/product titles determine matching.
        for url in todo[:90]:
            if url in seen:continue
            seen.add(url);doc=read(url)
            if not doc:continue
            inspect(doc,url)
            for a in doc.select('.catalogCard a[href],.catalog-card a[href]'):
                t=a.get_text(' ',strip=True);u=urljoin(url,a.get('href',''))
                if valid(u) and matches(t) and u not in seen and u not in todo:todo.append(u)
            (DEST/'sources.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2,sort_keys=True)+'\n')
        browser.close()
    print('COVERAGE',len(manifest),flush=True)
if __name__=='__main__':main()
