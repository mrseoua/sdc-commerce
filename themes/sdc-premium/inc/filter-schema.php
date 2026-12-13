<?php
defined('ABSPATH') || exit;
return json_decode(<<<'SDC_FACETS'
{
  "cegla": [
    {
      "slug": "strength",
      "label": "Марка міцності"
    },
    {
      "slug": "brick-body",
      "label": "Повнотілість"
    },
    {
      "slug": "format",
      "label": "Формат"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "budivelni-bloky": [
    {
      "slug": "block-thickness",
      "label": "Товщина блока"
    },
    {
      "slug": "density",
      "label": "Щільність"
    },
    {
      "slug": "format",
      "label": "Формат"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "trotuarna-plytka": [
    {
      "slug": "thickness",
      "label": "Товщина"
    },
    {
      "slug": "shape",
      "label": "Форма"
    },
    {
      "slug": "collection",
      "label": "Колекція"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "pokrivlia": [
    {
      "slug": "material",
      "label": "Матеріал"
    },
    {
      "slug": "coating",
      "label": "Покриття"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "klinkerna-plytka": [
    {
      "slug": "format",
      "label": "Формат"
    },
    {
      "slug": "texture",
      "label": "Фактура"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "budivelni-sumishi": [
    {
      "slug": "application",
      "label": "Призначення"
    },
    {
      "slug": "base-material",
      "label": "Основа"
    },
    {
      "slug": "pack-weight",
      "label": "Вага упаковки"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "cement-ta-sypuchi": [
    {
      "slug": "pack-weight",
      "label": "Вага упаковки"
    },
    {
      "slug": "fraction",
      "label": "Фракція"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "uteplennia": [
    {
      "slug": "thickness",
      "label": "Товщина"
    },
    {
      "slug": "density",
      "label": "Щільність"
    },
    {
      "slug": "application",
      "label": "Призначення"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "profnastyl-ta-shtakhetnyk": [
    {
      "slug": "application",
      "label": "Призначення"
    },
    {
      "slug": "metal-thickness",
      "label": "Товщина металу"
    },
    {
      "slug": "coating",
      "label": "Покриття"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "vodostichni-systemy": [
    {
      "slug": "material",
      "label": "Матеріал"
    },
    {
      "slug": "diameter",
      "label": "Діаметр"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "mansardni-vikna-ta-skhody": [
    {
      "slug": "size",
      "label": "Розмір"
    },
    {
      "slug": "material",
      "label": "Матеріал"
    },
    {
      "slug": "opening-type",
      "label": "Тип відкривання"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "fasadni-paneli": [
    {
      "slug": "format",
      "label": "Формат"
    },
    {
      "slug": "texture",
      "label": "Фактура"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "hipsokarton-ta-lystovi-materialy": [
    {
      "slug": "thickness",
      "label": "Товщина"
    },
    {
      "slug": "sheet-size",
      "label": "Розмір листа"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "materialy-dlia-pechei-ta-kaminiv": [
    {
      "slug": "temperature",
      "label": "Робоча температура"
    },
    {
      "slug": "format",
      "label": "Формат"
    },
    {
      "slug": "weight",
      "label": "Вага"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "armatura": [
    {
      "slug": "diameter",
      "label": "Діаметр"
    },
    {
      "slug": "material",
      "label": "Матеріал"
    },
    {
      "slug": "mesh-size",
      "label": "Розмір комірки"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ],
  "lakofarbovi-materialy": [
    {
      "slug": "base-material",
      "label": "Основа"
    },
    {
      "slug": "color",
      "label": "Колір"
    },
    {
      "slug": "gloss",
      "label": "Ступінь блиску"
    },
    {
      "slug": "volume",
      "label": "Об’єм"
    },
    {
      "slug": "brand",
      "label": "Бренд"
    }
  ]
}
SDC_FACETS
,true,32,JSON_THROW_ON_ERROR);
