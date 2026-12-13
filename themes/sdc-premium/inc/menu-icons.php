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
