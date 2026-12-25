<?php
defined('ABSPATH') || exit;

const S296_STORE = '086-bongdatre';
const S296_SITE = array(
    'brand' => 'BongDaTre',
    'color' => '#3f7d20',
    'title' => 'Lịch và kết quả bóng đá trẻ theo lứa tuổi | BongDaTre',
    'desc' => 'Tìm đội U17, U19, U20 và U23 theo tên giải, xem bảng điểm và tra thành tích từng mùa.',
    'about' => 'BongDaTre theo lịch, kết quả và nhà vô địch của các giải U17, U20, U23 trong nước và quốc tế.',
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
        'modules/names',
        'modules/football',
        'modules/match-page',
        'modules/team',
        'modules/pool',
        'modules/video',
        'modules/stories',
        'modules/media',
        'modules/views-common',
        'modules/views-football',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'video',
    ),
    'probe' => 'football/hot.json',
    'top_leagues' => array(
        965,
        532,
        908,
        928,
        490,
    ),
    'pool' => array(
        'match' => '\\bU ?(1[5-9]|2[0-3])\\b|youth|primavera',
    ),
    'warm' => array(
        'feeds' => array(
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/standings/965.json',
        ),
    ),
    'views' => array(
        'pool-next' => array(
            'page' => 'lich-thi-dau',
            'view' => 'pool-next',
        ),
        'pool-done' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'pool-done',
        ),
        'pool-tables' => array(
            'page' => 'bang-xep-hang',
            'view' => 'pool-tables',
            'args' => array(
                'leagues' => array(
                    965,
                    1012,
                    532,
                    908,
                    928,
                    490,
                    587,
                ),
            ),
        ),
        'highlights' => array(
            'page' => 'highlight',
            'view' => 'highlights',
        ),
        'scorers' => array(
            'page' => 'vua-pha-luoi',
            'view' => 'scorers',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'live',
            ),
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
            'view' => 'team',
        ),
        'league' => array(
            'page' => 'giai-dau',
            'view' => 'league',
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
    'content' => '10a8a5698338',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
