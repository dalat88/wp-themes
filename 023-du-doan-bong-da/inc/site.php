<?php
defined('ABSPATH') || exit;

const S132_STORE = '023-du-doan-bong-da';
const S132_SITE = array(
    'brand' => 'Phần Trăm',
    'color' => '#1b1035',
    'title' => 'Dự đoán bóng đá theo xác suất 1X2 | Phần Trăm',
    'desc' => 'So ba khả năng chủ thắng, hòa và khách thắng trên vòng tròn, kiểm tra giá 1X2 và xem số trận dự đoán đúng hôm qua.',
    'about' => 'Phần Trăm vẽ mỗi trận thành một chiếc đĩa ba phần. Hôm sau trang chấm lại: phần lớn nhất có đúng là kết quả đã xảy ra hay không.',
    'load' => array(
        'helpers',
        'api',
        'setup',
        'assets',
        'cache',
        'routes',
        'seo',
        'modules/states',
        'modules/events',
        'modules/kit',
        'modules/posts',
        'modules/contact',
        'modules/football',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
    ),
    'feeds' => array(
        'football',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        39,
        2,
        140,
        135,
        78,
        61,
        3,
        340,
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{-1}.json',
            'football/fixtures/{0}.json',
            'football/fixtures/{1}.json',
            'football/fixtures/{2}.json',
            'football/fixtures/{3}.json',
            'football/odds/{-1}.json',
            'football/odds/{0}.json',
            'football/odds/{1}.json',
            'football/odds/{2}.json',
            'football/odds/{3}.json',
        ),
    ),
    'views' => array(
        'predict' => array(
            'page' => 'du-doan-hom-nay',
        ),
        'odds' => array(
            'page' => 'ty-le-1x2',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
        ),
        'league' => array(
            'page' => 'giai',
        ),
        'match' => array(
            'page' => 'tran-dau',
        ),
        'team' => array(
            'page' => 'doi-bong',
        ),
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => 'ab74d5e8ff9b',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
