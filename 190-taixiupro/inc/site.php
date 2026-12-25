<?php
defined('ABSPATH') || exit;

const S225_STORE = '190-taixiupro';
const S225_SITE = array(
    'brand' => 'TaiXiuPro',
    'color' => '#d72631',
    'title' => 'TaiXiuPro | Đọc mốc tổng bàn và đối chiếu tỷ số bóng đá',
    'desc' => 'Xem thang tổng bàn, tách giá Tài và Xỉu theo hiệp, đối chiếu kết quả từng đội với thống kê của giải trên TaiXiuPro.',
    'about' => 'TaiXiuPro đo mỗi trận bằng mốc tổng bàn thắng rồi xếp lên cùng một thước. Giá ở đây để tham khảo, trang không nhận cược.',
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
        'modules/price',
        'modules/football',
        'modules/odds',
        'modules/match-page',
        'modules/team',
        'modules/video',
        'modules/stories',
        'modules/views-common',
        'modules/views-football',
        'modules/views-odds',
        'modules/look',
        'modules/news',
    ),
    'feeds' => array(
        'football',
        'market',
        'video',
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
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/odds/{0}.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'odds' => array(
            'page' => 'keo-tai-xiu',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'ou',
                    'h1_ou',
                    'btts',
                ),
                'name' => 'Kèo tài xỉu',
            ),
        ),
        'btts' => array(
            'page' => 'hai-doi-ghi-ban',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'btts',
                    'ou',
                ),
                'name' => 'Hai đội ghi bàn',
            ),
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'scores' => array(
            'page' => 'du-doan-ti-so',
            'view' => 'scores',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'odds',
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
    'content' => '0f6c1e122ee1',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
