<?php
defined('ABSPATH') || exit;

const S234_STORE = '100-phantichtrandau';
const S234_SITE = array(
    'brand' => 'PhanTichTranDau',
    'color' => '#f9f3e6',
    'title' => 'Phân tích trận đấu qua tám chỉ số | PhanTichTranDau',
    'desc' => 'Đọc chuỗi năm trận, lịch sử đối đầu và tỷ lệ cho từng kết quả trên cùng một hình.',
    'about' => 'PhanTichTranDau vẽ mỗi trận thành một hình có đường chỉ dẫn, để con số nào cũng có chỗ đứng và lời giải thích ngắn.',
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
        'modules/people',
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
        'tips' => array(
            'page' => 'phan-tich-tran-dau',
            'view' => 'tips',
        ),
        'stats' => array(
            'page' => 'thong-ke-tran-dau',
            'view' => 'stats',
        ),
        'lineups' => array(
            'page' => 'doi-hinh',
            'view' => 'lineups',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
            'view' => 'h2h',
        ),
        'best' => array(
            'page' => 'cau-thu-hay-nhat',
            'view' => 'best',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
        ),
        'match' => array(
            'page' => 'tran-dau',
            'view' => 'match',
            'args' => array(
                'focus' => 'stats',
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
    'content' => '603c8f3d775e',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
