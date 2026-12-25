<?php
defined('ABSPATH') || exit;

const S224_STORE = '013-handicapvn';
const S224_SITE = array(
    'brand' => 'HandicapVN',
    'color' => '#14213d',
    'title' => 'Kèo châu Á và mức chấp hiệp một | HandicapVN',
    'desc' => 'Đọc mức chấp trên cán cân HandicapVN, phân biệt đồng banh với dòng thiếu dữ liệu và đối chiếu hiệp một với cả trận.',
    'about' => 'HandicapVN đặt hai đội lên cán cân và đọc mức chấp như số quả cân cần thêm cho đội yếu hơn. Trang chỉ giải thích giá, không nhận cược.',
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
        'modules/knowledge',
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
            'page' => 'keo-chau-a',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'ah',
                    'h1_ah',
                ),
                'name' => 'Kèo châu Á',
            ),
        ),
        'half' => array(
            'page' => 'keo-hiep-1',
            'view' => 'odds',
            'args' => array(
                'markets' => array(
                    'h1_ah',
                    'h1_ou',
                ),
                'name' => 'Kèo chấp hiệp 1',
            ),
        ),
        'odds-live' => array(
            'page' => 'keo-live',
            'view' => 'odds-live',
        ),
        'tips' => array(
            'page' => 'soi-keo',
            'view' => 'tips',
        ),
        'form' => array(
            'page' => 'phong-do',
            'view' => 'form',
        ),
        'results' => array(
            'page' => 'ket-qua-bong-da',
            'view' => 'results',
        ),
        'terms' => array(
            'page' => 'thuat-ngu-bong-da',
            'view' => 'terms',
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
    'content' => '8438987c7538',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
