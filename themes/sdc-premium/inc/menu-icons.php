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
    [$outline,$accent]=$shapes[$kind];
    echo '<svg class="sdc-mm-material-tile-icon" data-mm-icon="'.esc_attr($kind).'" viewBox="0 0 80 74" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="'.esc_attr($outline).'" stroke="#555b60" stroke-width="1.8" fill="#555b60" fill-opacity=".035"/><path d="'.esc_attr($accent).'" stroke="#d65a18" stroke-width="2.2"/></svg>';
}
