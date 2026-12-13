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
      "assets/menu/groups/gas-blocks.webp",
      "budivelni-bloky"
    ],
    "Керамічні матеріали": [
      "assets/menu/groups/ceramic-blocks.webp",
      "budivelni-bloky"
    ]
  },
  "trotuarna-plytka": {
    "Бруківка": [
      "assets/menu/groups/paving.webp",
      "trotuarna-plytka"
    ],
    "Благоустрій": [
      "assets/menu/groups/landscape.webp",
      "trotuarna-plytka"
    ]
  },
  "pokrivlia": {
    "Металева покрівля": [
      "assets/menu/groups/metal-roof.webp",
      "pokrivlia"
    ],
    "Черепиця та сланець": [
      "assets/menu/groups/roof-tiles.webp",
      "pokrivlia"
    ],
    "Комплектуючі": [
      "assets/menu/groups/roof-accessories.webp",
      "pokrivlia"
    ]
  },
  "klinkerna-plytka": {
    "Фасад та огорожа": [
      "assets/menu/groups/clinker-facade.webp",
      "klinkerna-plytka"
    ],
    "Підлога та сходи": [
      "assets/menu/groups/clinker-floor.webp",
      "klinkerna-plytka"
    ]
  },
  "budivelni-sumishi": {
    "Клеї та монтаж": [
      "assets/menu/groups/adhesives.webp",
      "budivelni-sumishi"
    ],
    "Підготовка та оздоблення": [
      "assets/menu/groups/plaster.webp",
      "budivelni-sumishi"
    ],
    "Підлога та захист": [
      "assets/menu/groups/floor-mixes.webp",
      "budivelni-sumishi"
    ]
  },
  "cement-ta-sypuchi": {
    "В’яжучі матеріали": [
      "assets/menu/groups/cement-binder.webp",
      "cement-ta-sypuchi"
    ],
    "Заповнювачі": [
      "assets/menu/groups/aggregates.webp",
      "cement-ta-sypuchi"
    ]
  },
  "uteplennia": {
    "Теплоізоляція": [
      "assets/menu/groups/thermal-insulation.webp",
      "uteplennia"
    ],
    "Монтаж та захист": [
      "assets/menu/groups/insulation-install.webp",
      "uteplennia"
    ]
  },
  "profnastyl-ta-shtakhetnyk": {
    "Листові матеріали": [
      "assets/menu/groups/profile-sheets.webp",
      "profnastyl-ta-shtakhetnyk"
    ],
    "Огорожі": [
      "assets/menu/groups/fence.webp",
      "profnastyl-ta-shtakhetnyk"
    ]
  },
  "vodostichni-systemy": {
    "Основні елементи": [
      "assets/menu/groups/gutters.webp",
      "vodostichni-systemy"
    ],
    "Комплектуючі": [
      "assets/menu/groups/gutter-fittings.webp",
      "vodostichni-systemy"
    ]
  },
  "mansardni-vikna-ta-skhody": {
    "Вікна та монтаж": [
      "assets/menu/groups/roof-windows.webp",
      "mansardni-vikna-ta-skhody"
    ],
    "Доступ на горище": [
      "assets/menu/groups/attic-ladders.webp",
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
