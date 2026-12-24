#!/usr/bin/env python3
"""One-shot category packshots from SDC's own legacy catalog. Never import prices/products."""
import hashlib, io, json, re, time, unicodedata
from pathlib import Path
from urllib.parse import urljoin, urlparse
import requests
from playwright.sync_api import sync_playwright
from bs4 import BeautifulSoup
from PIL import Image, ImageChops, ImageOps

ROOT=Path(__file__).resolve().parents[1]
THEME=ROOT/'themes/sdc-premium'
DEST=THEME/'assets/menu/kr-packshots'
DEST.mkdir(parents=True,exist_ok=True)
CATALOG=(THEME/'inc/kr-catalog-v56.php').read_text()
SOURCES=['https://sdc.kr.ua/','https://sdc-stroy.com.ua/','https://sdc.ua/']
HOSTS={'sdc.kr.ua','www.sdc.kr.ua','sdc-stroy.com.ua','www.sdc-stroy.com.ua','sdc.ua','www.sdc.ua'}
session=requests.Session()
session.headers['User-Agent']='SDC catalog migration/1.0 (own site asset migration)'
def get(url,limit=5_000_000):
    if urlparse(url).scheme!='https' or urlparse(url).hostname not in HOSTS:
        raise ValueError('outside SDC source')
    with session.get(url,timeout=(8,18),stream=True,allow_redirects=False) as r:
        r.raise_for_status()
        if r.status_code!=200: raise ValueError('unexpected status')
        data=bytearray()
        for chunk in r.iter_content(65536):
            data.extend(chunk)
            if len(data)>limit: raise ValueError('size limit')
        return bytes(data)
def norm(t):
    return re.sub(r'[^a-zа-яіїєґ0-9]+',' ',unicodedata.normalize('NFKC',t).lower()).strip()
browser_manager=None
browser=None
context=None
def soup(url):
    global browser_manager,browser,context
    time.sleep(.15)
    raw=get(url)
    doc=BeautifulSoup(raw,'html.parser')
    if len(doc.select('a[href]'))>0:return doc
    # Normal public browser navigation: allow the website's own JS to render.
    # No challenge solving, header spoofing, cookie injection or access bypass.
    if browser is None:
        browser_manager=sync_playwright().start()
        browser=browser_manager.chromium.launch(headless=True)
        context=browser.new_context()
    page=context.new_page()
    try:
        page.goto(url,wait_until='domcontentloaded',timeout=15000)
        try:page.locator('a[href]').first.wait_for(timeout=9000)
        except Exception:pass
        if urlparse(page.url).hostname not in HOSTS:raise ValueError('unexpected domain')
        return BeautifulSoup(page.content(),'html.parser')
    finally:page.close()
def source_url(base,href):
    if not href:return None
    u=urljoin(base,href)
    if urlparse(u).scheme=='https' and urlparse(u).hostname in HOSTS:return u
def images_from_category(url):
    doc=soup(url)
    print('DIAG',url,'title',doc.title.get_text(strip=True) if doc.title else '', 'images',len(doc.select('img')),'links',len(doc.select('a[href]')),flush=True)
    # Inspect gallery images only, not banners or editorial illustrations.
    seen=set()
    selectors=['.catalogCard-image img','.catalogCard-img','.catalogCard img','.catalog-card img','[itemtype$="/Product"] img','[itemtype$="Product"] img']
    for im in doc.select(','.join(selectors)):
        for key in ('data-src','data-original','data-lazy-src','src'):
            v=source_url(url,im.get(key))
            if v and '/content/images/' in v and v not in seen:
                seen.add(v);yield v
    for im in doc.select('.product-gallery img,.gallery__photos img,.product-photo img,.product__photo img,.product-gallery__image img'):
        for key in ('data-src','data-original','src'):
            v=source_url(url,im.get(key))
            if v and '/content/images/' in v and v not in seen:
                seen.add(v);yield v
    # If the catalog card uses an image link but no standard class, restrict
    # to product-schema image tags, never editorial/category banners.
    for im in doc.select('[itemprop="image"]'):
        v=source_url(url,im.get('content') or im.get('src'))
        if v and '/content/images/' in v and v not in seen:
            seen.add(v);yield v
def gallery_candidates(url):
    doc=soup(url)
    seen=set()
    # Product detail links from the actual catalogue cards only.
    for a in doc.select('.catalogCard a[href],.catalog-card a[href],[itemtype$="/Product"] a[href]'):
        page=source_url(url,a.get('href'))
        if not page or page==url or page in seen:continue
        seen.add(page)
        if len(seen)>5:break
        try:
            d=soup(page)
            for im in d.select('meta[property="og:image"],[itemprop="image"],.product-gallery img,.gallery__photos img,.product-photo img'):
                for k in ('content','data-src','data-original','src'):
                    v=source_url(page,im.get(k))
                    if v and '/content/images/' in v:yield page,v
        except Exception as e:print('GALLERY',page,type(e).__name__,flush=True)
def normalize(data):
    im=Image.open(io.BytesIO(data))
    if im.width*im.height>25_000_000 or min(im.size)<100:raise ValueError('invalid dimensions')
    im=ImageOps.exif_transpose(im).convert('RGBA')
    white=Image.new('RGBA',im.size,'white');white.alpha_composite(im)
    im=white.convert('RGB')
    # Do not confuse a wide photo banner with an isolated object.
    if im.width/im.height>4.0 or im.height/im.width>4.0:raise ValueError('extreme ratio')
    small=im.copy();small.thumbnail((120,120))
    w,h=small.size;p=small.load()
    edge=[p[x,y] for x in range(w) for y in (0,h-1)]+[p[x,y] for y in range(h) for x in (0,w-1)]
    if sum(min(v)>=235 for v in edge)/len(edge)<.85:raise ValueError('not white background')
    mask=ImageChops.difference(im,Image.new('RGB',im.size,'white')).convert('L').point(lambda x:255 if x>22 else 0)
    bounds=mask.getbbox()
    if not bounds:raise ValueError('empty')
    crop=im.crop(bounds)
    if crop.width<30 or crop.height<30:raise ValueError('too small')
    crop.thumbnail((300,246),Image.Resampling.LANCZOS)
    canvas=Image.new('RGB',(336,280),'white')
    canvas.paste(crop,((336-crop.width)//2,(280-crop.height)//2))
    buf=io.BytesIO();canvas.save(buf,'WEBP',quality=88,method=6)
    return buf.getvalue()

labels=dict(re.findall(r"\['([a-z0-9-]+)','([^']+)',\[",CATALOG))
# Legacy labels not identical to the approved regional tree.
aliases={
 'pichna-tsehla':['Пічна цегла'],
 'hiperpresovana-tsehla-evrotsehla':['Облицювальна гіперпресована цегла "Євроцегла"'],
 'klinkerna-tsehla-evroton':['Клінкерна цегла "Євротон"'],
 'osb-plyty':['ОСБ Плита'],
 'pinoplast':['Пінопласт для утеплення'],
 'pisok-u-mishkakh':['Пісок у мішках'],
 'shchebin-u-mishkakh':['Щебінь у мішках'],
 'riadova-tsehla':['Загальнобудівельна цегла М100','Загальнобудівельна цегла М125'],
 'oblytsiuvalna-tsehla':['Облицювальна гіперпресована цегла "Євроцегла"'],
 'klinkerna-tsehla':['Клінкерна цегла Керамейя','Клінкерна цегла "Євротон"'],
 'betonna-brukivka':['Тротуарна плитка'],
 'sypuchi-materialy':['Сипучі матеріали'],
}
# Exact translated labels from the verified SDC.ua public catalogue.
translated={
 'keramichni-bloky':['Керамические блоки','Керамические блоки Porotherm','Керамические блоки КЕРАТЕРМ®'],
 'tsehla-ruchnoho-formuvannia':['Кирпич ручной формовки'],
 'klinkerna-tsehla-kerameya':['Керамейя'],
 'klinkerna-tsehla':['Клинкерный кирпич'],
 'riadova-tsehla':['Рядовой кирпич'],
 'oblytsiuvalna-tsehla':['Облицовочный кирпич'],
 'keramichna-cherepytsia':['Керамическая черепица'],
 'bitumna-cherepytsia':['Битумная черепица'],
 'kompozytna-cherepytsia':['Композитная черепица'],
 'tsementno-pishchana-cherepytsia':['Цементно-песчаная черепица'],
 'aksesuary-dlia-pokrivli':['Аксессуары для кровли'],
 'pokrivelni-membrany':['Кровельные мембраны'],
 'pokrivelna-ventyliatsiia':['Вентиляция'],
 'metalocherepytsia':['Металлочерепица'],
 'vodostichni-systemy':['Водосточные системы'],
 'klinkerna-brukivka':['Клинкерная брусчатка'],
 'betonna-brukivka':['Бетонная брусчатка'],
 'fasadna-plytka':['Фасадная плитка'],
 'pidlohova-plytka':['Напольная плитка'],
 'plytka-dlia-skhodynok':['Плитка для ступеней'],
 'plytka-ruchnoho-formuvannia':['Плитка ручной формовки'],
 'klinkerna-plytka':['Клинкерная плитка'],
 'mansardni-vikna':['Мансардные окна','Мансардные окна Fakro','Мансардные окна Roto','Мансардные окна Velux'],
 'skhody-na-horyshche':['Чердачные лестницы','Чердачные лестницы Oman'],
 'fibrotsementni-paneli':['Фасадные панели','KMEW'],
}
translated.update({
 'plastykovi-vodostoky':['Пластиковые водосточные системы','Водосточные системы Galeco'],
 'metalevi-vodostoky':['Металлические водосточные системы','Водосточные системы Ruukki'],
 'vodostichni-zholoby':['Желоб водосточный'],
 'vodostichni-truby':['Труба водосточная','Водосточная труба'],
 'vodostichni-liiky':['Воронка водосточная','Воронка'],
 'vodostichni-kolina':['Колено трубы','Колено водосточное','Колено'],
 'kronshteiny-vodostoku':['Кронштейн желоба','Кронштейн водосточный','Хомут трубы'],
 'zahylushky-vodostoku':['Заглушка желоба','Соединитель желоба'],
 'pokrivelna-ventyliatsiia':['Вентиляция','Вентиляция крыши'],
 'pokrivelni-planky':['Доборные элементы','Планки'],
 'snihzatrymuvachi':['Снегозадержатели'],
 'bordyury':['Бордюры','Бордюр'],
 'vodovidvidni-lotky':['Водоотводные лотки'],
 'kutova-klinkerna-plytka':['Угловая клинкерная плитка','Угловая плитка'],
 'kladochni-sumishi':['Кладочные смеси','Кладочные растворы'],
 'zatyrky-dlia-shviv':['Затирки','Затирки для швов'],
 'montazhna-pina':['Монтажная пена'],
 'hermetyky':['Герметики'],
 'ekstrudovanyi-pinopolistyrol':['Экструдированный пенополистирол','Экструзионный пенополистирол'],
 'paroizoliatsiini-plivky':['Пароизоляция','Пароизоляционные пленки'],
 'fibrotsementnyi-saiding':['Фиброцементный сайдинг'],
 'vinilovyi-saiding':['Виниловый сайдинг'],
 'sofity':['Софиты'],
 'oklady-dlia-mansardnykh-vikon':['Оклады','Оклады для мансардных окон'],
 'aksesuary-dlia-mansardnykh-vikon':['Аксессуары для мансардных окон'],
 'betonni-bloky':['Бетонные блоки'],
 'shlakobloky':['Шлакоблоки','Шлакоблок'],
 'pryrodnyi-kamin':['Природный камень'],
 'dekoratyvnyi-kamin':['Декоративный камень'],
 'travertyn':['Травертин'],'marmur':['Мрамор'],'piskovyk':['Песчаник'],
 'staleva-armatura':['Стальная арматура'],'profilni-truby':['Профильные трубы'],
 'metalevi-lysty':['Металлические листы'],'metaleva-sitka':['Металлическая сетка'],
 'fanera':['Фанера'],'pylomaterialy':['Пиломатериалы'],
 'samorizy':['Саморезы'],'tsviakhy':['Гвозди'],'inshi-kriplennia':['Крепеж'],
 'lysty-polikarbonatu':['Листы поликарбоната'],'profili-polikarbonatu':['Профили для поликарбоната'],
 'komplektuiuchi-polikarbonatu':['Комплектующие для поликарбоната'],
})
for k,v in translated.items():aliases.setdefault(k,[]).extend(v)
# Avoid ambiguous navigation names with no material context.
for k in ['kriplennia-fasadnykh-panelei','komplektuiuchi-polikarbonatu','lysty-polikarbonatu','profili-polikarbonatu','aksesuary-dlia-mansardnykh-vikon']:
    if k in labels:labels[k]=aliases.get(k,[labels[k]])[0]
# Prefer exact category URLs from the user-owned KR site. No competitor hotlinks.
linkmap={}
for home in SOURCES:
    try:
        doc=soup(home)
        print('DIAG HOME',home,doc.title.get_text(strip=True) if doc.title else '',len(doc.select('a[href]')),flush=True)
        for a in doc.select('a[href]'):
            name=norm(a.get_text(' ',strip=True))
            u=source_url(home,a.get('href'))
            if name and u and urlparse(u).path.strip('/'):
                linkmap.setdefault(name,[])
                if u not in linkmap[name]:linkmap[name].append(u)
    except Exception as e:print('HOME',home,type(e).__name__,str(e))
# Explicit known legacy paths when menu text varies.
explicit={
 'tsehla-m100':'https://sdc.kr.ua/zahalnobudivelna-tsehla-m100/',
 'tsehla-m125':'https://sdc.kr.ua/zahalnobudivelna-tsehla-m125/',
 'pichna-tsehla':'https://sdc.kr.ua/pichna-tsehla-horyn/',
 'klinkerna-tsehla-kerameya':'https://sdc.kr.ua/klinkerna-tsehla-kerameiia/',
 'sylikatna-tsehla':'https://sdc.kr.ua/sylikatna-tsehla/',
 'vohnetryvka-tsehla':'https://sdc.kr.ua/vohnetryvka-tsehla/',
 'hiperpresovana-tsehla-evrotsehla':'https://sdc.kr.ua/oblytsiuvalna-hiperpresovana-tsehla-yevrotsehla/',
 'klinkerna-tsehla-evroton':'https://sdc.kr.ua/klinkerna-tsehla-yevroton/',
 'hazobetonovi-u-bloky':'https://sdc.kr.ua/hazobetonnyi-blok-hazoblok-udk-u-block/',
 'vodostichni-zholoby':'https://sdc.ua/zhelob-vodostochnyy/',
}
manifest_path=DEST/'sources.json'
manifest=json.loads(manifest_path.read_text()) if manifest_path.exists() else {}
used={v['sha256'] for v in manifest.values()}
cache={}
# Direct image link from the actual legacy M125 product gallery.
direct={'tsehla-m125':('https://sdc.kr.ua/tsehla-keramichna-riadova-m-125/','https://sdc.kr.ua/content/images/41/800x526l80mc0/tsehla-keramichna-riadova-m-125-48916916646581.webp')}
direct.update({
 'perehorodkovyi-hazobeton':('https://sdc.kr.ua/hazobetonnyi-blok-hazoblok-udk-block-400-600200100-mm/','https://sdc.kr.ua/content/images/7/500x500l80mc0/hazobetonnyi-blok-hazoblok-udk-block-400-600200100-mm-57202911732316.webp'),
 'vohnestiikyi-hipsokarton':('https://sdc.kr.ua/hipsokarton-knauf-stinovyi-vohnestiikyi-2500kh1200kh125mm-3-m.kv./','https://sdc.kr.ua/content/images/15/500x500l80mc0/hipsokarton-knauf-stinovyi-vohnestiikyi-2500kh1200kh125mm-3-m.kv.-77873258508356.webp'),
 'sylikatna-tsehla':('https://sdc.kr.ua/tsehla-sylikatna-povnotila-khsm-m-150/','https://sdc.kr.ua/content/images/32/1000x625l80mc0/tsehla-sylikatna-povnotila-khsm-m-150-48472708207501.webp'),
 'vohnetryvka-tsehla':('https://sdc.kr.ua/tsehla-shamotna-sha-1-2-5-360sht.-zaporizhzhia/','https://sdc.kr.ua/content/images/2/799x721l80mc0/tsehla-shamotna-sha-1-2-5-360sht.-zaporizhzhia-49704035923808.webp'),
 'klinkerna-tsehla-evroton':('https://sdc.kr.ua/tsehla-klinkerna-yevroton-250kh120kh65-korsika/','https://sdc.kr.ua/content/images/15/894x715l80mc0/81589060314008.gif'),
})
labels.update({'stinovyi-hazobeton':'Стінові блоки','perehorodkovyi-hazobeton':'Перегородкові блоки','hazobetonovi-u-bloky':'U-блоки','hazobetonovi-peremychky':'Газобетонні перемички'})
for slug,(page,src) in direct.items():
    if slug in manifest:continue
    try:
        data=normalize(get(src));digest=hashlib.sha256(data).hexdigest()
        if digest not in used:
            (DEST/(slug+'.webp')).write_bytes(data);manifest[slug]={'source_page':page,'source_image':src,'sha256':digest};used.add(digest);print('OK',slug,src,flush=True)
    except Exception as e:print('DIRECT_FAILED',slug,type(e).__name__,str(e),flush=True)
for slug,label in labels.items():
    if slug in manifest:continue
    pages=list(dict.fromkeys(([explicit[slug]] if slug in explicit else [])+[u for name in [label]+aliases.get(slug,[]) for u in linkmap.get(norm(name),[])]))
    for page in pages[:3]:
        try:
            if page not in cache:cache[page]=list(images_from_category(page))[:16]
            for src in cache[page]:
                try:
                    data=normalize(get(src))
                    digest=hashlib.sha256(data).hexdigest()
                    if digest in used:continue
                    (DEST/(slug+'.webp')).write_bytes(data)
                    manifest[slug]={'source_page':page,'source_image':src,'sha256':digest}
                    used.add(digest);print('OK',slug,src,flush=True);break
                except Exception as e:print('REJECT',slug,type(e).__name__,str(e),flush=True)
            if slug not in manifest:
                for product,src in gallery_candidates(page):
                    try:
                        data=normalize(get(src));digest=hashlib.sha256(data).hexdigest()
                        if digest in used:continue
                        (DEST/(slug+'.webp')).write_bytes(data)
                        manifest[slug]={'source_page':product,'source_image':src,'sha256':digest}
                        used.add(digest);print('OK GALLERY',slug,src,flush=True);break
                    except Exception:continue
            if slug in manifest:break
        except Exception as e:print('PAGE',slug,type(e).__name__,str(e),flush=True)
    if slug not in manifest:print('MISSING',slug,flush=True)
manifest_path.write_text(json.dumps(manifest,ensure_ascii=False,indent=2,sort_keys=True)+'\n')
print('COVERAGE',len(manifest),'/',len(labels))
if browser is not None:browser.close();browser_manager.stop()
if not manifest:raise SystemExit('No verified photos; do not commit empty assets')
