<?php
defined('ABSPATH') || exit;
/** Original decorative material symbols; link text provides accessible name. */
function sdc_menu_material_icon(string $slug):void {
 static $paths=[
  'cegla'=>'M2.5 5.5h19v13h-19zM2.5 12h19M9 5.5V12m6.5 0v6.5',
  'budivelni-bloky'=>'m3 7 9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10',
  'trotuarna-plytka'=>'M3 3h18v18H3zM3 9h18M3 15h18M9 3v6m6 0v6m-6 0v6',
  'pokrivlia'=>'M2.5 11.5 12 3l9.5 8.5M5 10v10h14V10M9 20v-6h6v6',
  'klinkerna-plytka'=>'m3 6 15-3 3 15-15 3zM4.5 13.5l15-3M10.5 4.5l1.5 7.5M13.5 12l1.5 7.5',
  'budivelni-sumishi'=>'M7 3h10l-1 4 3 5v9H5v-9l3-5zM8 7h8M9 12h6M9 15h6',
  'cement-ta-sypuchi'=>'M5 3h14l-2 5 3 13H4L7 8zM7 8h10M8 15h8M10 12h4',
  'uteplennia'=>'m3 7 9-4 9 4-9 4zM3 12l9 4 9-4M3 17l9 4 9-4',
  'profnastyl-ta-shtakhetnyk'=>'M3 20V5l3-2 3 2v15M9 20h3V5l3-2 3 2v15h3M3 10h18',
  'vodostichni-systemy'=>'M3 4h18M5 4v4a7 7 0 0 0 14 0V4M12 15v2h5v4',
  'mansardni-vikna-ta-skhody'=>'m5 3 13 3v15l-13-3zM11.5 4.5v15M5 10.5l13 3M3 21h18',
  'fasadni-paneli'=>'M3 3h18v18H3zM3 9h18M3 15h18M9 9v6m6-12v6m0 6v6',
  'hipsokarton-ta-lystovi-materialy'=>'M6 3h15v15H6zM3 6v15h15M9 7h9M9 10h6',
  'materialy-dlia-pechei-ta-kaminiv'=>'M12 2c1 5 6 7 6 12a6 6 0 0 1-12 0c0-3 2-5 4-7 0 3 1 4 2 5 1-3 1-6 0-10zM9 20c0-3 1-5 3-7 2 2 3 4 3 7',
  'armatura'=>'M3 3h18v18H3zM3 9h18M3 15h18M9 3v18M15 3v18',
  'lakofarbovi-materialy'=>'M3 3h14v6H3zM17 6h4v6h-9v9M10 17h4v4h-4z',
 ];
 echo '<svg class="sdc-mm-symbol" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="'.esc_attr($paths[$slug]??'M3 7l9-4 9 4v10l-9 4-9-4z').'"/></svg>';
}

/* V65: original isometric material illustrations, independent of photo thumbnails. */
function sdc_mm_material_tile_icon(string $slug,string $root): void {
    // Ordered exact families before root fallback; no source or product data in SVG.
    $rules=[
        'u-block'=>'/hazobetonovi-u-bloky/',
        'lintel'=>'/peremych/',
        'partition'=>'/perehorodkov/',
        'ceramic'=>'/keramichni-bloky|shlakoblok/',
        'brick'=>'/tsehla|cegla/',
        'roofroll'=>'/membran|plivk|hidroizoliatsi|paroizoliatsi/',
        'roofvent'=>'/ventyliatsi/',
        'gutter'=>'/zholob/',
        'pipe'=>'/vodostichni-truby/',
        'funnel'=>'/liiky|voronk/',
        'elbow'=>'/kolina|vidvody/',
        'bracket'=>'/kronshtein|khomut/',
        'cap'=>'/zahylush|ziednuv/',
        'curb'=>'/bordyur|lotky/',
        'corner'=>'/kutova/',
        'steps'=>'/skhodyn/',
        'trowel'=>'/klei|shtukatur|shpakliv|zatyr/',
        'tube'=>'/hermetyk/',
        'can'=>'/pina/',
        'sand'=>'/pisok|shchebin|sypuchi/',
        'fence'=>'/shtakhetnyk|ohorozh|parkany/',
        'profile'=>'/profnastyl|profil-dlia-hipsokartonu/',
        'ladder'=>'/skhody/',
        'window'=>'/vikna|vikon|oklady/',
        'stone'=>'/kamin|travertyn|marmur|piskovyk/',
        'mesh'=>'/sitka/',
        'metalpipe'=>'/profilni-truby/',
        'rebar'=>'/armatura/',
        'wood'=>'/pylomaterial|derevyna/',
        'sheet'=>'/fanera|osb|hipsokarton|metalevi-lysty/',
        'nail'=>'/tsviakh/',
        'screw'=>'/samoriz|kriplennia|dyubel/',
        'poly'=>'/polikarbonat/',
        'paint'=>'/farb|emal|laky/',
        'stove'=>'/pechi|pichna|pechei/',
    ];
    $roots=['gazobeton'=>'block','budivelni-bloky'=>'block','cegla'=>'brick','pokrivlia'=>'roof','vodostichni-systemy'=>'gutter','trotuarna-plytka'=>'paving','klinkerna-plytka'=>'tile','budivelni-sumishi'=>'bag','cement'=>'bag','cement-ta-sypuchi'=>'bag','uteplennia'=>'insulation','fasadni-paneli'=>'facade','profnastyl-ta-shtakhetnyk'=>'profile','mansardni-vikna-ta-skhody'=>'window','pryrodnyi-ta-dekoratyvnyi-kamin'=>'stone','armatura'=>'rebar','derevyna-ta-plyty'=>'wood','kriplennia'=>'screw','polikarbonat'=>'poly','hipsokarton'=>'sheet','lakofarbovi-materialy'=>'paint','materialy-dlia-pechei-ta-kaminiv'=>'stove'];
    $kind=$roots[$root]??'tile';
    foreach($rules as $key=>$pattern)if(preg_match($pattern,$slug)){$kind=$key;break;}
    if(isset($roots[$slug]))$kind=$roots[$slug];


    // V66: specific material families take priority over generic root art.
    $specific=[
        'betonni-bloky'=>'concrete-block','shlakobloky'=>'cinder-block',
        'bitumna-cherepytsia'=>'shingle','keramichna-cherepytsia'=>'roof-ceramic','kompozytna-cherepytsia'=>'roof-composite','tsementno-pishchana-cherepytsia'=>'roof-cement',
        'metalocherepytsia'=>'roof-metal','pokrivelni-planky'=>'flashing','snihzatrymuvachi'=>'snowguard','aksesuary-dlia-pokrivli'=>'flashing',
        'plastykovi-vodostoky'=>'gutter-plastic','metalevi-vodostoky'=>'gutter-metal','vodovidvidni-lotky'=>'drain-channel',
        'betonna-brukivka'=>'paving','klinkerna-brukivka'=>'paving-clay',
        'fasadna-plytka'=>'tile-facade','pidlohova-plytka'=>'tile-floor','plytka-ruchnoho-formuvannia'=>'tile-hand',
        'pinoplast'=>'foam','mineralna-vata'=>'wool','ekstrudovanyi-pinopolistyrol'=>'xps',
        'fibrotsementni-paneli'=>'fiber-panel','fibrotsementnyi-saiding'=>'fiber-siding','vinilovyi-saiding'=>'vinyl-siding','sofity'=>'soffit',
        'osb-plyty'=>'osb','fanera'=>'plywood','metalevi-lysty'=>'metal-sheet',
        'vohnestiikyi-hipsokarton'=>'gypsum-fire','stinovyi-hipsokarton'=>'gypsum-wall','stelovyi-hipsokarton'=>'gypsum-ceiling',
        'shtukaturni-maiaky'=>'beacon','oklady-dlia-mansardnykh-vikon'=>'flashing-window','aksesuary-dlia-mansardnykh-vikon'=>'window-accessory',
        'yevroparkany'=>'fence-concrete','profili-polikarbonatu'=>'poly-profile','komplektuiuchi-polikarbonatu'=>'fastener',
        'inshi-kriplennia'=>'fastener','kriplennia-fasadnykh-panelei'=>'fastener','komplektuiuchi-dlia-ohorozhi'=>'fastener',
        'plyty-dlia-pechi'=>'fireboard','izoliatsiia-dlia-kamina'=>'wool-fire','teploizoliatsiinyi-karton'=>'cardboard','vohnetryvni-shnury'=>'cord',
        'pisok-u-mishkakh'=>'sand','shchebin-u-mishkakh'=>'gravel','hidroizoliatsiia'=>'waterproof',
        'sypuchi-materialy'=>'aggregate','paroizoliatsiini-plivky'=>'film','pichna-shpaklivka'=>'bag',
    ];
    if(isset($specific[$slug]))$kind=$specific[$slug];
    // Different compositions of related materials, without implying SKU specifications.
    $seed=hexdec(substr(hash('sha256',$slug),0,7));
    $variant=$seed%7;
    $offset=($seed%5)-2;

    // V66: orthographic material objects; x right/down, y left/down, z up.
    // All geometry is internal, not a representation of a specific SKU.
    $art='';
    $bounds=[INF,INF,-INF,-INF];
    $project=static function($x,$y,$z)use(&$bounds){
        $px=40+0.75*($x-$y);$py=48+0.32*($x+$y)-0.9*$z;
        $bounds=[min($bounds[0],$px),min($bounds[1],$py),max($bounds[2],$px),max($bounds[3],$py)];
        return [$px,$py];
    };
    $poly=static function($points,$color,$stroke='none')use(&$art,$project){
        $p=[];foreach($points as $v){[$x,$y]=$project(...$v);$p[]=round($x,2).','.round($y,2);}
        $art.='<polygon points="'.implode(' ',$p).'" fill="'.$color.'" stroke="'.$stroke.'" stroke-width=".25" stroke-linejoin="round"/>';
    };
    $box=static function($x,$y,$z,$w,$d,$h,$c)use($poly){
        $X=$x+$w;$Y=$y+$d;$Z=$z+$h;
        $poly([[$x,$Y,$z],[$X,$Y,$z],[$X,$Y,$Z],[$x,$Y,$Z]],$c[1]);
        $poly([[$X,$y,$z],[$X,$Y,$z],[$X,$Y,$Z],[$X,$y,$Z]],$c[2]);
        $poly([[$x,$y,$Z],[$X,$y,$Z],[$X,$Y,$Z],[$x,$Y,$Z]],$c[0]);
    };
    $line=static function($a,$b,$c,$w=1)use(&$art,$project){
        [$x,$y]=$project(...$a);[$X,$Y]=$project(...$b);
        $art.='<path d="M'.$x.' '.$y.'L'.$X.' '.$Y.'" stroke="'.$c.'" stroke-width="'.$w.'" stroke-linecap="round"/>';
    };
    $cyl=static function($x,$y,$z,$r,$h,$c,$hole=false)use($poly){
        $n=24;$p=[];$q=[];
        for($i=0;$i<$n;$i++){ $a=2*M_PI*$i/$n;$p[]=[$x+$r*cos($a),$y+$r*sin($a),$z];$q[]=[$x+$r*cos($a),$y+$r*sin($a),$z+$h];}
        for($i=0;$i<$n/2;$i++){$j=($i+1)%$n;$poly([$p[$i],$p[$j],$q[$j],$q[$i]],$i<6?$c[2]:$c[1]);}
        $poly($q,$c[0]);
        if($hole){$inner=[];for($i=0;$i<$n;$i++){$a=2*M_PI*$i/$n;$inner[]=[$x+.72*$r*cos($a),$y+.72*$r*sin($a),$z+$h+.02];}$poly($inner,$c[2]);}
    };
    $con=['#e1ded4','#bfbdb4','#96968f'];$clay=['#d99771','#b56543','#914931'];$steel=['#cbd3d8','#8e9da5','#65747f'];$wood=['#e3bd83','#ba884c','#996634'];$dark=['#727c84','#46515a','#2b343b'];$wool=['#ebd78b','#c5aa59','#ab8b43'];$white=['#f3f2ed','#d4d3cb','#afafaa'];$green=['#b1ccac','#7c9c78','#587957'];

    $paper=['#e5d3af','#c7b28c','#a78e64'];
    $brickColors=[
        'sylikatna-tsehla'=>['#efeee5','#d5d2c6','#b8b6aa'],
        'vohnetryvka-tsehla'=>['#e4c58b','#c9a46b','#a88751'],
        'pichna-tsehla'=>['#d8845b','#b45a39','#91402b'],
        'klinkerna-tsehla'=>['#b77453','#925039','#713a2b'],
        'klinkerna-tsehla-kerameya'=>['#bd8060','#975a43','#754232'],
        'klinkerna-tsehla-evroton'=>['#aa715e','#895342','#653b30'],
        'hiperpresovana-tsehla-evrotsehla'=>['#d0b29a','#a58a74','#806855'],
        'oblytsiuvalna-tsehla'=>['#d6a57d','#ae7c57','#885d42'],
        'tsehla-ruchnoho-formuvannia'=>['#c88f72','#a36851','#805040'],
    ];
    switch($kind){
    case 'concrete-block': case 'cinder-block':
        $c=$kind==='cinder-block'?['#a2a09a','#777873','#555752']:$con;
        $box(-24,-16,0,48,32,25,$c);for($i=0;$i<2;$i++){$x=-18+$i*23;$poly([[$x,-10,25.1],[$x+15,-10,25.1],[$x+15,10,25.1],[$x,10,25.1]],$c[2]);}break;
    case 'shingle': case 'roof-ceramic': case 'roof-composite': case 'roof-cement': case 'roof-metal':
        $c=$kind==='shingle'?$dark:($kind==='roof-cement'?$con:($kind==='roof-metal'?$steel:$clay));
        for($y=-20;$y<20;$y+=12)for($x=-25;$x<25;$x+=17){$box($x,$y,0,16,13,3,$c);if($kind!=='shingle')$box($x+4,$y,3,7,13,4,$c);}break;
    case 'flashing': case 'flashing-window': case 'poly-profile': case 'beacon':
        $c=$kind==='poly-profile'?$green:$steel;$box(-29,-10,0,58,20,2,$c);$box(-29,-10,2,58,3,12,$c);if($kind==='flashing-window')$box(-29,7,2,58,3,12,$c);break;
    case 'snowguard': $box(-26,-12,0,52,24,3,$steel);foreach([-20,20] as $x)$box($x,-7,3,4,14,24,$steel);$box(-26,-3,19,52,6,4,$steel);$box(-26,-3,9,52,6,4,$steel);break;
    case 'gutter-plastic': case 'gutter-metal': case 'drain-channel':
        $c=$kind==='gutter-plastic'?$dark:($kind==='drain-channel'?$con:$steel);
        $box(-28,-13,0,56,26,4,$c);$box(-28,-13,4,56,4,15,$c);$box(-28,9,4,56,4,15,$c);if($kind==='drain-channel')for($x=-25;$x<28;$x+=5)$box($x,-9,19,2,18,2,$steel);break;
    case 'paving-clay': for($y=-18;$y<19;$y+=12)for($x=-24;$x<25;$x+=17)$box($x,$y,0,15,10,8,$clay);break;
    case 'tile-floor': case 'tile-facade': case 'tile-hand':
        $c=$kind==='tile-floor'?$con:$clay;for($i=0;$i<3;$i++)$box(-24+$i*3,-18+$i*2,$i*4,($kind==='tile-facade'?43:35),($kind==='tile-facade'?17:31),3,$c);break;
    case 'foam': case 'xps': case 'wool': case 'wool-fire': case 'fireboard': case 'cardboard':
        $c=$kind==='foam'?$white:($kind==='xps'?['#a6cddd','#7aa9bd','#608b9c']:($kind==='wool'||$kind==='wool-fire'?$wool:($kind==='cardboard'?$paper:$con)));
        for($i=0;$i<3;$i++)$box(-25+$i*2,-17+$i*2,$i*7,45,31,($kind==='cardboard'?2:7),$c);break;
    case 'fiber-panel': case 'fiber-siding': case 'vinyl-siding': case 'soffit':
        $c=$kind==='vinyl-siding'?$white:($kind==='soffit'?$steel:$con);for($i=0;$i<4;$i++){$box(-25,-12+$i*7,$i*3,50,10,3,$c);if($kind==='soffit')for($x=-20;$x<25;$x+=7)$line([$x,-10+$i*7,$i*3+3.1],[$x+2,-10+$i*7,$i*3+3.1],$c[2],1);}break;
    case 'osb': case 'plywood': case 'metal-sheet': case 'gypsum-fire': case 'gypsum-wall': case 'gypsum-ceiling':
        $c=$kind==='metal-sheet'?$steel:($kind==='osb'||$kind==='plywood'?$wood:($kind==='gypsum-fire'?['#e0b4b5','#c99999','#a97f7f']:$white));
        for($i=0;$i<3;$i++)$box(-25+$i*2,-16+$i*2,$i*5,46,30,($kind==='gypsum-ceiling'?2:4),$c);
        if($kind==='osb')for($i=0;$i<25;$i++){$x=-19+($i*13)%38;$y=-11+($i*7)%24;$line([$x,$y,14.1],[$x+3,$y+1,14.1],$wood[2],.8);}break;
    case 'window-accessory': case 'fastener': for($i=0;$i<3;$i++){$x=-18+$i*18;$cyl($x,0,0,7,5,$steel,true);$cyl($x,0,5,3,18,$steel);}break;
    case 'fence-concrete': for($i=0;$i<3;$i++)$box(-25,-4,$i*11,50,8,10,$con);$box(-29,-6,0,5,12,36,$con);$box(25,-6,0,5,12,36,$con);break;
    case 'cord': for($i=0;$i<3;$i++)$cyl(0,0,$i*4,18,4,$white,true);break;
    case 'film': $box(-26,-18,0,52,36,1,$green);$cyl(10,0,1,12,25,$green,true);break;
    case 'waterproof': $cyl(0,0,0,16,27,$dark);$cyl(0,0,27,17,3,$steel);break;
    case 'gravel': case 'aggregate': for($i=0;$i<10;$i++){$x=-21+($i*13)%42;$y=-13+($i*7)%26;$box($x,$y,0,8+($i%3),8,5+($i%4)*2,$con);}break;

    case 'block': $box(-24,-15,0,48,30,24,$con);break;
    case 'partition': $box(-25,-5,0,50,10,36,$con);break;
    case 'u-block': $box(-24,-16,0,48,32,7,$con);$box(-24,-16,7,48,7,20,$con);$box(-24,9,7,48,7,20,$con);break;
    case 'lintel': $box(-34,-7,0,68,14,14,$con);break;
    case 'brick': $c=$brickColors[$slug]??$clay;$box(-24,-12,0,48,24,12+$variant,$c);$box(-18+$offset,-9,12+$variant,36,18,12,$c);break;
    case 'ceramic': $box(-22,-16,0,44,32,26,$clay);for($x=-17;$x<20;$x+=9)for($y=-11;$y<15;$y+=9)$poly([[$x,$y,26.1],[$x+5,$y,26.1],[$x+5,$y+5,26.1],[$x,$y+5,26.1]],'#703b2b');break;
    case 'roof': case 'profile': $c=$kind==='roof'?['#a76b58','#79483b','#63382f']:$steel;for($i=0;$i<6;$i++){$x=-27+$i*9;$box($x,-20,0,9,40,2,$c);$box($x+2,-20,2,4,40,4,$c);}break;
    case 'roofroll': $box(-24,-17,0,48,34,1,$dark);$cyl(12,-7,1,14,30,$dark,true);break;
    case 'roofvent': $box(-24,-17,0,48,34,3,$dark);$cyl(0,0,3,9,31,$steel);$cyl(0,0,34,13,4,$dark);break;
    case 'gutter': $box(-28,-12,0,56,24,3,$steel);$box(-28,-12,3,56,3,13,$steel);$box(-28,9,3,56,3,13,$steel);break;
    case 'pipe': $cyl(0,0,0,11,44,$steel,true);break;
    case 'funnel': $cyl(0,0,0,7,18,$steel,true);$cyl(0,0,18,16,15,$steel,true);break;
    case 'elbow': $cyl(-8,0,0,9,18,$steel,true);$box(-8,-8,12,26,16,15,$steel);$cyl(18,0,26,9,12,$steel,true);break;
    case 'bracket': $cyl(0,0,0,18,5,$steel,true);$box(-3,-27,0,6,12,5,$steel);break;
    case 'cap': $cyl(0,0,0,19,12,$steel);break;
    case 'paving': for($y=-18;$y<19;$y+=13)for($x=-24;$x<25;$x+=17)$box($x,$y,0,15,11,7,$con);break;
    case 'curb': $box(-29,-7,0,58,14,23,$con);break;
    case 'tile': case 'sheet': case 'poly': case 'insulation': $c=$kind==='tile'?$clay:($kind==='insulation'?$wool:($kind==='poly'?$green:$white));for($i=0;$i<3;$i++)$box(-25+$i*2,-18+$i*2,$i*6,46,32,$kind==='insulation'?5:2,$c);break;
    case 'corner': $box(-24,-16,0,48,8,6,$clay);$box(-24,-8,0,8,28,6,$clay);break;
    case 'steps': for($i=0;$i<3;$i++)$box(-24,-18+$i*12,0,48,12,8*(3-$i),$con);break;
    case 'bag': case 'trowel': $bands=['#71848c','#b2804b','#89986b','#997b72','#687d99','#a99b6a','#849a98'];$w=15+$offset;$h=35+$variant;$box(-$w,-11,0,2*$w,22,$h,$paper);$poly([[-$w+3,11.1,9],[$w-3,11.1,9],[$w-3,11.1,19+$variant],[-$w+3,11.1,19+$variant]],$bands[$variant]);$line([-$w+3,11.2,$h-5],[$w-3,11.2,$h-5],'#a78e64',2);break;
    case 'tube': case 'can': case 'paint': $r=$kind==='paint'?15:($kind==='tube'?6:8);$h=$kind==='paint'?24:41;$cyl(0,0,0,$r,$h,$white);$cyl(0,0,$h,$r+1,3,$steel);if($kind==='tube')$cyl(0,0,$h+3,2,7,$white);break;
    case 'sand': case 'stone': $c=$kind==='sand'?['#d9be85','#baa06b','#a28759']:$con;$poly([[-30,-17,0],[22,-17,0],[28,18,0],[-22,21,0]],$c[1]);$poly([[-30,-17,0],[22,-17,0],[0,0,29]],$c[0]);$poly([[22,-17,0],[28,18,0],[0,0,29]],$c[2]);$poly([[28,18,0],[-22,21,0],[0,0,29]],$c[1]);break;
    case 'facade': for($i=0;$i<4;$i++)$box(-25,-6,$i*8,50,8,7,$clay);break;
    case 'fence': $box(-26,-3,8,52,3,4,$dark);$box(-26,-3,27,52,3,4,$dark);for($i=0;$i<5;$i++)$box(-24+$i*10,0,0,6,3,42,$steel);break;
    case 'window': $box(-24,-4,0,48,8,43,$wood);$poly([[-19,4.1,5],[19,4.1,5],[19,4.1,38],[-19,4.1,38]],'#b6d6e3');$box(-2,4,5,4,2,33,$wood);break;
    case 'ladder': $box(-17,-4,0,4,8,47,$wood);$box(13,-4,0,4,8,47,$wood);for($z=5;$z<47;$z+=9)$box(-13,-3,$z,26,6,3,$wood);break;
    case 'rebar': case 'mesh': for($i=0;$i<5;$i++){$y=-16+$i*8;$line([-27,$y,2],[27,$y,2],$steel[2],2.8);if($kind==='rebar')for($x=-25;$x<28;$x+=6)$line([$x,$y-1,3],[$x+2,$y+1,3],$steel[0],1);}if($kind==='mesh')for($x=-25;$x<=25;$x+=10)$line([$x,-19,4],[$x,19,4],$steel[1],2);break;
    case 'metalpipe': $box(-25,-10,0,50,20,20,$steel);$poly([[25.1,-7,3],[25.1,7,3],[25.1,7,17],[25.1,-7,17]],$dark[2]);break;
    case 'wood': for($i=0;$i<3;$i++)$box(-27,-15+$i*10,0,54,9,9,$wood);$box(-27,-10,9,54,9,9,$wood);break;
    case 'screw': case 'nail': for($i=0;$i<3;$i++){$y=-10+$i*10;$line([-24,$y,3],[23,$y,3],$steel[2],3);$box(-26,$y-3,0,4,6,6,$steel);if($kind==='screw')for($x=-17;$x<20;$x+=4)$line([$x,$y-2,4],[$x+2,$y+2,4],$steel[0],1.4);}break;
    case 'stove': $box(-18,-14,0,36,28,38,$dark);$poly([[-13,14.1,7],[13,14.1,7],[13,14.1,30],[-13,14.1,30]],'#22272b');$poly([[-8,14.2,8],[8,14.2,8],[3,14.2,22],[0,14.2,15],[-4,14.2,19]],'#d98a3e');$cyl(0,0,38,6,10,$dark);break;
    default: $box(-23,-15,0,46,30,12,$con);
    }
    // Fit each silhouette to a common optical size, with padding for strokes.
    $w=max(1,$bounds[2]-$bounds[0]);$h=max(1,$bounds[3]-$bounds[1]);
    $scale=min(70/$w,65/$h);
    $tx=40-$scale*($bounds[0]+$bounds[2])/2;
    $ty=37-$scale*($bounds[1]+$bounds[3])/2;
    $art='<g transform="translate('.round($tx,3).' '.round($ty,3).') scale('.round($scale,4).')">'.$art.'</g>';
    echo '<svg class="sdc-mm-material-tile-icon" data-mm-icon="'.esc_attr($kind).'" data-mm-art-version="66" viewBox="0 0 80 74" aria-hidden="true" focusable="false"><ellipse cx="40" cy="69" rx="30" ry="4" fill="#f4f4f3"/><ellipse cx="40" cy="68" rx="25" ry="2" fill="#e9e9e7"/>'.$art.'</svg>';
}
