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
    echo '<svg class="sdc-mm-material-tile-icon" data-mm-icon="'.esc_attr($kind).'" data-mm-art-version="65" viewBox="-4 -4 88 82" aria-hidden="true" focusable="false"><ellipse cx="40" cy="62" rx="31" ry="7" fill="#f4f4f3"/><ellipse cx="40" cy="61" rx="25" ry="4" fill="#e9e9e7"/>'.$art.'</svg>';
}
