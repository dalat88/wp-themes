<?php
defined('ABSPATH') || exit;

const S228_STORE = '311-keogoc';
const S228_SITE = array(
    'brand' => 'KeoGoc',
    'color' => '#276221',
    'title' => 'KeoGoc | Phạt góc cả trận, hiệp một và chấp góc',
    'desc' => 'So mốc phạt góc giữa các cặp đấu, nhận diện phần chấp của chủ và khách, kiểm tra giờ cập nhật bảng giá trên KeoGoc.',
    'about' => 'KeoGoc chỉ để mắt tới những quả đá ở cột cờ và những tấm thẻ. Trang ghi lại mốc và giá, không nhận cược.',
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
            'page' => 'keo-phat-goc',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'corner',
                    'h1_corner',
                    'corner_ah',
                ),
                'name' => 'Kèo phạt góc',
            ),
        ),
        'card' => array(
            'page' => 'keo-the-phat',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'card',
                    'ou',
                ),
                'name' => 'Kèo thẻ phạt',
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
        'fixtures' => array(
            'page' => 'lich-thi-dau',
            'view' => 'fixtures',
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
    'content' => 'cdf7dd737596',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
