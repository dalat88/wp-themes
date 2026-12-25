<?php
defined('ABSPATH') || exit;

const S126_STORE = '220-thong-ke-tran-dau';
const S126_SITE = array(
    'brand' => 'Mổ Băng',
    'color' => '#16181d',
    'title' => 'Mổ Băng và thống kê trận đấu theo phút',
    'desc' => 'Kéo thanh để xem tỷ số ở từng phút, đối chiếu thứ tự bàn thắng với thông số cả trận.',
    'about' => 'Mổ Băng xếp dữ liệu trận đấu như một bàn dựng phim: ngăn chứa trận, khung giữa, bảng thông số và dải thời gian.',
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
            'football/hot.json',
            'football/leagues.json',
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/3.json',
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            3,
            39,
            61,
            78,
            135,
            140,
            340,
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'dang-da',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'stats' => array(
            'page' => 'thong-ke',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => 'c853e1d4360d',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
