<?php
defined('ABSPATH') || exit;
// Ordered approved navigation; real taxonomy links resolve at runtime.
$sdc_directions = [
 'cegla' => ['name'=>'Цегла','image'=>'cegla.webp','label'=>'Кладка та фасад'],
 'budivelni-bloky' => ['name'=>'Будівельні блоки','image'=>'gazobeton.webp','label'=>'Стінові матеріали'],
 'trotuarna-plytka' => ['name'=>'Тротуарна плитка','image'=>'trotuarna-plytka.webp','label'=>'Благоустрій'],
 'pokrivlia' => ['name'=>'Покрівля','image'=>'pokrivlia.webp','label'=>'Покрівельні матеріали'],
 'klinkerna-plytka' => ['name'=>'Клінкерна плитка','image'=>'','label'=>'Облицювання'],
 'budivelni-sumishi' => ['name'=>'Будівельні суміші','image'=>'budivelni-sumishi.webp','label'=>'Ремонт та оздоблення'],
 'cement-ta-sypuchi' => ['name'=>'Цемент та сипучі матеріали','image'=>'cement.webp','label'=>'Основи будівництва'],
 'uteplennia' => ['name'=>'Утеплення та ізоляція','image'=>'uteplennia.webp','label'=>'Теплоізоляція'],
 'profnastyl-ta-shtakhetnyk' => ['name'=>'Профнастил та штахетник','image'=>'','label'=>'Огородження'],
 'vodostichni-systemy' => ['name'=>'Водостічні системи','image'=>'','label'=>'Відведення води'],
 'mansardni-vikna-ta-skhody' => ['name'=>'Мансардні вікна та сходи','image'=>'','label'=>'Облаштування горища'],
 'fasadni-paneli' => ['name'=>'Фасадні панелі','image'=>'','label'=>'Оздоблення фасадів'],
 'hipsokarton-ta-lystovi-materialy' => ['name'=>'Гіпсокартон та листові матеріали','image'=>'','label'=>'Внутрішні роботи'],
 'materialy-dlia-pechei-ta-kaminiv' => ['name'=>'Матеріали для печей та камінів','image'=>'','label'=>'Термостійкі матеріали'],
 'armatura' => ['name'=>'Композитна арматура та сітка','image'=>'','label'=>'Армування конструкцій'],
 'lakofarbovi-materialy' => ['name'=>'Лакофарбові матеріали','image'=>'','label'=>'Фарбування'],
];
$sdc_featured = ['budivelni-bloky','cegla','trotuarna-plytka','pokrivlia','klinkerna-plytka','budivelni-sumishi','cement-ta-sypuchi','uteplennia'];
