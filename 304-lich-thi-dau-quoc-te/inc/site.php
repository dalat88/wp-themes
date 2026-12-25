<?php
defined('ABSPATH') || exit;

const S114_STORE = '304-lich-thi-dau-quoc-te';
const S114_SITE = array(
    'brand' => 'Đường Bay Cầu',
    'color' => '#0a2540',
    'title' => 'Lịch thi đấu quốc tế: đội tuyển và cúp | Đường Bay Cầu',
    'desc' => 'Lịch thi đấu quốc tế trên từng tấm vé: Asian Cup, Nations League, giao hữu đội tuyển và cúp châu lục, có ngày giờ Việt Nam và sân đấu.',
    'about' => 'Đường Bay Cầu in mỗi trận quốc tế thành một tấm vé, gồm nơi đi, nơi đến, ngày và giờ Việt Nam. Vé chỉ để xem lịch, không dùng để vào sân.',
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
        1,
        5,
        4,
        9,
        7,
        6,
        2,
        17,
    ),
    'warm' => array(
        'feeds' => array(
            'football/leagues.json',
            'football/standings/1.json',
            'football/standings/17.json',
            'football/standings/2.json',
            'football/standings/4.json',
            'football/standings/5.json',
            'football/standings/6.json',
            'football/standings/7.json',
            'football/standings/9.json',
        ),
        'leagues' => array(
            1,
            2,
            4,
            5,
            6,
            7,
            9,
            10,
            17,
        ),
    ),
    'views' => array(
        'fixtures' => array(
            'page' => 'lich-dau',
        ),
        'live' => array(
            'page' => 'bang-ty-so',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'thu-hang',
        ),
        'leagues' => array(
            'page' => 'giai-dau',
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
        'scorers' => array(
            'page' => 'vua-pha-luoi',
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
    'content' => 'fa9aba6a234d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
