<?php
defined('ABSPATH') || exit;
// Ordered approved navigation; real taxonomy links resolve at runtime.
$sdc_directions = [
 'cegla' => ['name'=>'Цегла','image'=>'cegla.webp','label'=>'Кладка та фасад'],
 'budivelni-bloky' => ['name'=>'Будівельні блоки','image'=>'gazobeton-v2.webp','label'=>'Стінові матеріали'],
 'trotuarna-plytka' => ['name'=>'Тротуарна плитка','image'=>'trotuarna-plytka-v2.webp','label'=>'Благоустрій'],
 'pokrivlia' => ['name'=>'Покрівля','image'=>'pokrivlia.webp','label'=>'Покрівельні матеріали'],
 'klinkerna-plytka' => ['name'=>'Клінкерна плитка','image'=>'klinkerna-plytka.webp','label'=>'Облицювання'],
 'budivelni-sumishi' => ['name'=>'Будівельні суміші','image'=>'budivelni-sumishi.webp','label'=>'Ремонт та оздоблення'],
 'cement-ta-sypuchi' => ['name'=>'Цемент та сипучі матеріали','image'=>'cement.webp','label'=>'Основи будівництва'],
 'uteplennia' => ['name'=>'Утеплення та ізоляція','image'=>'uteplennia-v2.webp','label'=>'Теплоізоляція'],
 'profnastyl-ta-shtakhetnyk' => ['name'=>'Профнастил та штахетник','image'=>'profnastyl-ta-shtakhetnyk.webp','label'=>'Огородження'],
 'vodostichni-systemy' => ['name'=>'Водостічні системи','image'=>'vodostichni-systemy.webp','label'=>'Відведення води'],
 'mansardni-vikna-ta-skhody' => ['name'=>'Мансардні вікна та сходи','image'=>'mansardni-vikna-ta-skhody.webp','label'=>'Облаштування горища'],
 'fasadni-paneli' => ['name'=>'Фасадні панелі','image'=>'fasadni-paneli.webp','label'=>'Оздоблення фасадів'],
 'hipsokarton-ta-lystovi-materialy' => ['name'=>'Гіпсокартон та листові матеріали','image'=>'hipsokarton-ta-lystovi-materialy.webp','label'=>'Внутрішні роботи'],
 'materialy-dlia-pechei-ta-kaminiv' => ['name'=>'Матеріали для печей та камінів','image'=>'materialy-dlia-pechei-ta-kaminiv.webp','label'=>'Термостійкі матеріали'],
 'armatura' => ['name'=>'Композитна арматура та сітка','image'=>'kompozytna-armatura.webp','label'=>'Армування конструкцій'],
 'lakofarbovi-materialy' => ['name'=>'Лакофарбові матеріали','image'=>'lakofarbovi-materialy.webp','label'=>'Фарбування'],
];
$sdc_featured = ['budivelni-bloky','cegla','trotuarna-plytka','pokrivlia','klinkerna-plytka','budivelni-sumishi','cement-ta-sypuchi','uteplennia'];
