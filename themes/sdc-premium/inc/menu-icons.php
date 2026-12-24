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

/* V64: original vector material illustrations, independent of photo thumbnails. */
function sdc_mm_material_tile_icon(string $slug,string $root): void {
    static $shapes=[
        'block'=>['M9 23 39 10 72 24 42 38Z M9 23v24l33 13 30-15V24 M42 38v22','M18 26l29-13'],
        'partition'=>['M23 12 48 5 59 12v45l-25 8-11-8Z M23 12l11 8 25-8 M34 20v45','M27 15l25-7'],
        'u-block'=>['M8 20 37 8 72 22v32L42 66 8 52Z M8 20l12 5v16l22 9V34l12-5V14 M42 34 72 22 M42 50v16','M20 25 49 13'],
        'lintel'=>['M5 33 59 12 76 20 76 32 22 54 5 46Z M5 33l17 8 54-21 M22 41v13','M18 31l42-16'],
        'brick'=>['M8 14h64v43H8Z M8 28h64 M8 43h64 M29 14v14 M51 14v14 M19 28v15 M42 28v15 M61 28v15 M29 43v14 M51 43v14','M9 14h63'],
        'ceramic'=>['M8 23 39 9 72 23 42 38Z M8 23v27l34 13 30-14V23 M42 38v25 M18 21l8-4 9 4-8 4Z M34 15l8-3 9 4-8 4Z M35 27l8-4 9 4-8 4Z M50 21l8-4 9 4-8 4Z','M8 23l34 15'],
        'roof'=>['M5 47 32 12 75 25 53 59Z M14 36l46 13 M22 25l46 13 M32 12 12 48 M46 17 27 52 M60 21 42 56','M5 47l48 12'],
        'roofroll'=>['M12 23h43a13 13 0 0 1 0 26H12z M55 23a13 13 0 0 0 0 26 M55 29a7 7 0 0 1 0 14 M12 49l-5 11h40l8-11','M12 23h43'],
        'roofvent'=>['M5 54 32 25 75 43 58 64Z M32 25V9h18v24 M27 9h28 M36 15h10','M27 9h28'],
        'gutter'=>['M7 15h66v10H7z M12 25v13c0 14 56 14 56 0V25 M12 38l17 17h21l18-17','M7 15h66'],
        'pipe'=>['M30 7h21v17l13 14v22H43V45L30 31Z M30 7l21 0 M43 45h21 M30 18h21','M43 60h21'],
        'funnel'=>['M9 10h62v12L50 43v17H30V43L9 22Z M9 22h62 M30 43h20','M9 10h62'],
        'elbow'=>['M10 9h24v16l27 16h11v23H53L10 39Z M10 25h24 M53 41v23','M10 9h24'],
        'bracket'=>['M10 12h10v18a20 20 0 0 0 40 0V12h10v18a30 30 0 0 1-60 0Z M10 12h10 M60 12h10','M10 12v18'],
        'cap'=>['M13 15h54v27a27 17 0 0 1-54 0Z M13 15l12-5h54v27l-12 5 M67 15l12-5','M13 15h54'],
        'paving'=>['M8 10h64v54H8Z M8 28h64 M8 46h64 M29 10v18 M51 10v18 M19 28v18 M42 28v18 M61 28v18 M29 46v18 M51 46v18','M8 46h21'],
        'curb'=>['M8 28 55 9 73 19v31L26 69 8 58Z M8 28l18 10 47-19 M26 38v31','M26 38l47-19'],
        'tile'=>['M9 13h52v43H9z M19 22h52v43H19Z M24 27h42v33H24Z','M19 22h52'],
        'corner'=>['M10 9h56v19H30v36H10Z M30 28l12 8h36V17L66 9 M30 64l12 6V36','M10 9h56'],
        'steps'=>['M6 54h22V38h22V22h23v42H6Z M6 54l8-5h14 M28 38l8-5h14 M50 22l8-5h15','M50 22h23'],
        'bag'=>['M25 7h30l-4 10 10 17v29H19V34l10-17Z M29 17h22 M27 38h26v15H27Z','M30 11h20'],
        'trowel'=>['M8 42h62L59 59H19Z M28 42V27h23v15 M32 27V14h15v13','M19 59h40'],
        'tube'=>['M14 49 51 12l14 14-37 37Z M51 12l8-8 14 14-8 8 M14 49l14 14-19 7Z','M51 12l14 14'],
        'can'=>['M20 14h40v48H20Z M20 21h40 M26 31h28v21H26Z M32 14V6h16v8','M26 31h28'],
        'sand'=>['M7 58 21 40 31 45 44 21 73 58Z M21 50h1 M38 48h1 M49 39h1 M55 52h1 M30 55h1','M44 21l11 17'],
        'insulation'=>['M9 23 39 9 71 23 42 37Z M9 23v24l33 15 29-15V23 M42 37v25 M11 32l29 14 29-14 M11 40l29 14 29-14','M9 23l33 14'],
        'facade'=>['M10 9h60v56H10Z M10 23h60 M10 37h60 M10 51h60 M30 9v14 M50 23v14 M30 37v14 M50 51v14','M10 9h60'],
        'profile'=>['M6 54V28l9-15 9 15v26l9-15 9 15V28l9-15 9 15v26l9-15 6 10 M6 60h69','M6 28l9-15 9 15'],
        'fence'=>['M9 61V19l8-9 8 9v42 M32 61V19l8-9 8 9v42 M55 61V19l8-9 8 9v42 M9 30h62 M9 49h62','M9 19l8-9 8 9'],
        'window'=>['M12 8h56v56H12Z M18 14h44v44H18Z M40 14v44 M18 36h44','M22 18l12 12'],
        'ladder'=>['M20 6 10 65 M59 6 69 65 M19 15h42 M17 26h46 M15 37h50 M13 48h54 M11 59h58','M19 15h42'],
        'stone'=>['M8 48 18 24 39 10 62 18 73 43 57 61 29 64Z M18 24l21 15 23-21 M39 39l18 22 M39 39 8 48','M18 24l21-14'],
        'rebar'=>['M10 57 58 9 M19 66 67 18 M4 42 42 4 M17 49l-7-7 M27 39l-7-7 M37 29l-7-7 M47 19l-7-7 M37 48l-7-7 M47 38l-7-7 M57 28l-7-7','M10 57 58 9'],
        'mesh'=>['M9 9h62v56H9Z M9 23h62 M9 37h62 M9 51h62 M24 9v56 M40 9v56 M56 9v56','M9 9h62'],
        'metalpipe'=>['M8 24 50 8 72 18v22L30 59 8 48Z M8 24l22 10 42-16 M30 34v25 M13 28l12 6v18l-12-6Z','M50 8l22 10'],
        'wood'=>['M8 19 58 6 72 15v12L22 40 8 31Z M8 19l14 9 50-13 M22 28v12 M8 43l50-13 14 9v12L22 64 8 55Z M8 43l14 9 50-13 M22 52v12','M27 25l28-8'],
        'sheet'=>['M9 17 58 5 72 14 23 27Z M9 17v8l14 10 49-13v-8 M9 34l49-12 14 9-49 13Z M9 34v8l14 10 49-13v-8 M9 51l49-12 14 9-49 13Z M9 51v8l14 10 49-13v-8','M23 27l49-13'],
        'screw'=>['M14 10 26 2 68 47 56 59Z M14 10l12 12 12-8 M31 28l10-9 M40 37l10-9 M49 46l10-9 M56 59l16 8-4-20','M14 10l12-8'],
        'nail'=>['M9 17 25 3 31 10 15 24Z M21 18l44 44 7 5-5-7-44-44','M9 17l16-14'],
        'poly'=>['M8 18 56 5 72 15v41L24 69 8 58Z M8 18l16 10 48-13 M24 28v41 M15 23v39 M33 25v41 M43 22v41 M53 19v41 M63 16v41','M24 28l48-13'],
        'paint'=>['M18 22h44v42H18Z M16 22h48v-7H16z M24 15V7h32v8 M27 34h26v16H27Z','M16 22h48'],
        'stove'=>['M13 10h54v53H13Z M21 19h38v34H21Z M40 47c-10 0-12-10-5-18 0 6 5 6 5 1 7 5 13 17 0 17Z','M13 10h54'],
    ];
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

    // V65: orthographic material objects; x right/down, y left/down, z up.
    // All geometry is internal, not a representation of a specific SKU.
    $art='';
    $project=static fn($x,$y,$z)=>[40+0.75*($x-$y),48+0.32*($x+$y)-0.9*$z];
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
    switch($kind){
    case 'block': $box(-24,-15,0,48,30,24,$con);break;
    case 'partition': $box(-25,-5,0,50,10,36,$con);break;
    case 'u-block': $box(-24,-16,0,48,32,7,$con);$box(-24,-16,7,48,7,20,$con);$box(-24,9,7,48,7,20,$con);break;
    case 'lintel': $box(-34,-7,0,68,14,14,$con);break;
    case 'brick': $box(-24,-12,0,48,24,15,$clay);$box(-18,-9,15,36,18,15,$clay);break;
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
    case 'bag': case 'trowel': $box(-16,-11,0,32,22,39,['#e5d3af','#c7b28c','#a78e64']);$poly([[-12,11.1,10],[12,11.1,10],[12,11.1,26],[-12,11.1,26]],'#838f91');$line([-12,11.2,32],[12,11.2,32],'#a78e64',2);break;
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
    echo '<svg class="sdc-mm-material-tile-icon" data-mm-icon="'.esc_attr($kind).'" data-mm-art-version="65" viewBox="0 0 80 74" aria-hidden="true" focusable="false"><ellipse cx="40" cy="62" rx="31" ry="7" fill="#f4f4f3"/><ellipse cx="40" cy="61" rx="25" ry="4" fill="#e9e9e7"/>'.$art.'</svg>';
}
