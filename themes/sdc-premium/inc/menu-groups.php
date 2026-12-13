<?php
defined('ABSPATH') || exit;
// Presentation groups only; the actual hierarchy is WooCommerce product_cat.
return json_decode(<<<'SDC_GROUPS'
{
  "cegla": [
    [
      "Для кладки",
      [
        "riadova-tsehla",
        "keramichna-tsehla",
        "sylikatna-tsehla"
      ]
    ],
    [
      "Для облицювання",
      [
        "klinkerna-tsehla",
        "oblytsiuvalna-tsehla",
        "tsehla-ruchnoho-formuvannia"
      ]
    ],
    [
      "Для печей",
      [
        "vohnetryvka-tsehla",
        "pichna-tsehla"
      ]
    ]
  ],
  "budivelni-bloky": [
    [
      "Газобетонні матеріали",
      [
        "gazobeton"
      ]
    ],
    [
      "Керамічні матеріали",
      [
        "keramichni-bloky"
      ]
    ]
  ],
  "trotuarna-plytka": [
    [
      "Бруківка",
      [
        "betonna-brukivka",
        "klinkerna-brukivka"
      ]
    ],
    [
      "Благоустрій",
      [
        "bordyury",
        "vodovidvidni-lotky"
      ]
    ]
  ],
  "pokrivlia": [
    [
      "Металева покрівля",
      [
        "metalocherepytsia",
        "kompozytna-cherepytsia"
      ]
    ],
    [
      "Черепиця та сланець",
      [
        "keramichna-cherepytsia",
        "bitumna-cherepytsia",
        "tsementno-pishchana-cherepytsia",
        "slantseva-pokrivlia"
      ]
    ],
    [
      "Комплектуючі",
      [
        "aksesuary-dlia-pokrivli"
      ]
    ]
  ],
  "klinkerna-plytka": [
    [
      "Фасад та огорожа",
      [
        "fasadna-plytka",
        "plytka-pid-tsehlu",
        "plytka-ruchnoho-formuvannia",
        "elementy-dlia-ohorozhi"
      ]
    ],
    [
      "Підлога та сходи",
      [
        "pidlohova-plytka",
        "plytka-dlia-skhodynok",
        "plytka-dlia-pidvikon"
      ]
    ]
  ],
  "budivelni-sumishi": [
    [
      "Клеї та монтаж",
      [
        "klei-dlia-plytky",
        "klei-dlia-hazobetonu",
        "sumishi-dlia-utepliuvacha",
        "klei-dlia-teploizoliatsii"
      ]
    ],
    [
      "Підготовка та оздоблення",
      [
        "shtukaturky",
        "gruntovky",
        "shpaklivky",
        "zatyrky-dlia-shviv"
      ]
    ],
    [
      "Підлога та захист",
      [
        "tsementna-stiazhka",
        "tsementno-pishchani-sumishi",
        "samovyrivniuvalni-sumishi",
        "hidroizoliatsiia"
      ]
    ]
  ],
  "cement-ta-sypuchi": [
    [
      "В’яжучі матеріали",
      [
        "cement"
      ]
    ],
    [
      "Заповнювачі",
      [
        "sypuchi-materialy"
      ]
    ]
  ],
  "uteplennia": [
    [
      "Теплоізоляція",
      [
        "mineralna-vata",
        "pinoplast",
        "ekstrudovanyi-pinopolistyrol"
      ]
    ],
    [
      "Монтаж та захист",
      [
        "teploizoliatsiini-dyubeli",
        "fasadna-armuvalna-sitka",
        "paroizoliatsiini-plivky"
      ]
    ]
  ],
  "profnastyl-ta-shtakhetnyk": [
    [
      "Листові матеріали",
      [
        "profnastyl"
      ]
    ],
    [
      "Огорожі",
      [
        "shtakhetnyk",
        "komplektuiuchi-dlia-ohorozhi"
      ]
    ]
  ],
  "vodostichni-systemy": [
    [
      "Основні елементи",
      [
        "vodostichni-zholoby",
        "vodostichni-truby",
        "vodostichni-liiky"
      ]
    ],
    [
      "Комплектуючі",
      [
        "vodostichni-kolina",
        "kronshteiny-vodostoku",
        "zahylushky-vodostoku"
      ]
    ]
  ],
  "mansardni-vikna-ta-skhody": [
    [
      "Вікна та монтаж",
      [
        "mansardni-vikna",
        "oklady-dlia-mansardnykh-vikon",
        "aksesuary-dlia-mansardnykh-vikon"
      ]
    ],
    [
      "Доступ на горище",
      [
        "skhody-na-horyshche"
      ]
    ]
  ],
  "fasadni-paneli": [
    [
      "Облицювання",
      [
        "fibrotsementni-paneli",
        "fibrotsementnyi-saiding"
      ]
    ],
    [
      "Монтаж",
      [
        "kriplennia-fasadnykh-panelei"
      ]
    ]
  ],
  "hipsokarton-ta-lystovi-materialy": [
    [
      "Листові матеріали",
      [
        "hipsokarton",
        "osb-plyty"
      ]
    ],
    [
      "Монтаж та оздоблення",
      [
        "profil-dlia-hipsokartonu",
        "shtukaturni-maiaky",
        "kriplennia-dlia-hipsokartonu",
        "strichky-dlia-shviv"
      ]
    ]
  ],
  "materialy-dlia-pechei-ta-kaminiv": [
    [
      "Ізоляція та плити",
      [
        "plyty-dlia-pechi",
        "izoliatsiia-dlia-kamina",
        "teploizoliatsiinyi-karton",
        "vohnetryvni-shnury"
      ]
    ],
    [
      "Кладка та герметизація",
      [
        "vohnetryvni-sumishi",
        "termostiiki-hermetyky",
        "klei-dlia-kaminiv-ta-pechei",
        "pichna-shpaklivka"
      ]
    ]
  ],
  "armatura": [
    [
      "Стрижневе армування",
      [
        "kompozytna-armatura"
      ]
    ],
    [
      "Армувальні сітки",
      [
        "kompozytna-sitka"
      ]
    ]
  ],
  "lakofarbovi-materialy": [
    [
      "Фарбування та захист",
      [
        "akrylova-emal",
        "farby-dlia-vnutrishnikh-robit",
        "fasadni-farby",
        "laky"
      ]
    ],
    [
      "Інструменти",
      [
        "farbuvalni-instrumenty"
      ]
    ]
  ]
}
SDC_GROUPS
,true,32,JSON_THROW_ON_ERROR);
