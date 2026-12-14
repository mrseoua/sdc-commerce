<?php
defined('ABSPATH') || exit;
// Decorative category illustrations, not actual product photographs.
return json_decode(<<<'SDC_ART'
{
  "cegla": {
    "Для кладки": [
      "assets/menu/brick-masonry.webp",
      "cegla"
    ],
    "Для облицювання": [
      "assets/menu/brick-facing.webp",
      "klinkerna-plytka"
    ],
    "Для печей": [
      "assets/menu/brick-fireplace.webp",
      "materialy-dlia-pechei-ta-kaminiv"
    ]
  },
  "budivelni-bloky": {
    "Газобетонні матеріали": [
      "assets/menu/groups/gas-blocks-0f70d95f5779.webp",
      "budivelni-bloky"
    ],
    "Керамічні матеріали": [
      "assets/menu/groups/ceramic-blocks-df6920182198.webp",
      "budivelni-bloky"
    ]
  },
  "trotuarna-plytka": {
    "Бруківка": [
      "assets/menu/groups/paving-ecad37ef01ff.webp",
      "trotuarna-plytka"
    ],
    "Благоустрій": [
      "assets/menu/groups/landscape-4c92d2ad0909.webp",
      "trotuarna-plytka"
    ]
  },
  "pokrivlia": {
    "Металева покрівля": [
      "assets/menu/groups/metal-roof-72f48444ee67.webp",
      "pokrivlia"
    ],
    "Черепиця та сланець": [
      "assets/menu/groups/roof-tiles-f9a4ac949af8.webp",
      "pokrivlia"
    ],
    "Комплектуючі": [
      "assets/menu/groups/roof-accessories-c009f5c6b889.webp",
      "pokrivlia"
    ]
  },
  "klinkerna-plytka": {
    "Фасад та огорожа": [
      "assets/menu/groups/clinker-facade-fe63fe1964d6.webp",
      "klinkerna-plytka"
    ],
    "Підлога та сходи": [
      "assets/menu/groups/clinker-floor-db97cc2c74dc.webp",
      "klinkerna-plytka"
    ]
  },
  "budivelni-sumishi": {
    "Клеї та монтаж": [
      "assets/menu/groups/adhesives-3bc2a482fb8a.webp",
      "budivelni-sumishi"
    ],
    "Підготовка та оздоблення": [
      "assets/menu/groups/plaster-cb81aeaf631e.webp",
      "budivelni-sumishi"
    ],
    "Підлога та захист": [
      "assets/menu/groups/floor-mixes-98ff48df5dc9.webp",
      "budivelni-sumishi"
    ]
  },
  "cement-ta-sypuchi": {
    "В’яжучі матеріали": [
      "assets/menu/groups/cement-binder-53214fc1decc.webp",
      "cement-ta-sypuchi"
    ],
    "Заповнювачі": [
      "assets/menu/groups/aggregates-40928ff6b5cd.webp",
      "cement-ta-sypuchi"
    ]
  },
  "uteplennia": {
    "Теплоізоляція": [
      "assets/menu/groups/thermal-insulation-99ded489be79.webp",
      "uteplennia"
    ],
    "Монтаж та захист": [
      "assets/menu/groups/insulation-install-b09b359e6726.webp",
      "uteplennia"
    ]
  },
  "profnastyl-ta-shtakhetnyk": {
    "Листові матеріали": [
      "assets/menu/groups/profile-sheets-750e77a36d3e.webp",
      "profnastyl-ta-shtakhetnyk"
    ],
    "Огорожі": [
      "assets/menu/groups/fence-7142f37344bc.webp",
      "profnastyl-ta-shtakhetnyk"
    ]
  },
  "vodostichni-systemy": {
    "Основні елементи": [
      "assets/menu/groups/gutters-810f746c7185.webp",
      "vodostichni-systemy"
    ],
    "Комплектуючі": [
      "assets/menu/groups/gutter-fittings-ecdd51d7af73.webp",
      "vodostichni-systemy"
    ]
  },
  "mansardni-vikna-ta-skhody": {
    "Вікна та монтаж": [
      "assets/menu/groups/roof-windows-848430072ccd.webp",
      "mansardni-vikna-ta-skhody"
    ],
    "Доступ на горище": [
      "assets/menu/groups/attic-ladders-17f9b34dc5f2.webp",
      "mansardni-vikna-ta-skhody"
    ]
  },
  "fasadni-paneli": {
    "Облицювання": [
      "assets/menu/groups/facade-cladding.webp",
      "fasadni-paneli"
    ],
    "Монтаж": [
      "assets/menu/groups/facade-install.webp",
      "fasadni-paneli"
    ]
  },
  "hipsokarton-ta-lystovi-materialy": {
    "Листові матеріали": [
      "assets/menu/groups/sheet-materials.webp",
      "hipsokarton-ta-lystovi-materialy"
    ],
    "Монтаж та оздоблення": [
      "assets/menu/groups/drywall-profile.webp",
      "hipsokarton-ta-lystovi-materialy"
    ]
  },
  "materialy-dlia-pechei-ta-kaminiv": {
    "Ізоляція та плити": [
      "assets/menu/groups/fire-insulation.webp",
      "materialy-dlia-pechei-ta-kaminiv"
    ],
    "Кладка та герметизація": [
      "assets/menu/groups/fire-mixes.webp",
      "materialy-dlia-pechei-ta-kaminiv"
    ]
  },
  "armatura": {
    "Стрижневе армування": [
      "assets/menu/groups/rebar-rods.webp",
      "armatura"
    ],
    "Армувальні сітки": [
      "assets/menu/groups/rebar-mesh.webp",
      "armatura"
    ]
  },
  "lakofarbovi-materialy": {
    "Фарбування та захист": [
      "assets/menu/groups/paints.webp",
      "lakofarbovi-materialy"
    ],
    "Інструменти": [
      "assets/menu/groups/paint-tools.webp",
      "lakofarbovi-materialy"
    ]
  }
}
SDC_ART
,true,32,JSON_THROW_ON_ERROR);
