<?php
defined('ABSPATH') || exit;

const S101_STORE = '330-livescore';
const S101_SITE = array(
    'brand' => 'Nhịp Sân',
    'color' => '#0b1512',
    'title' => 'Nhịp Sân | Livescore bóng đá theo phút',
    'desc' => 'Theo dõi một trận chuyển từ lịch chờ sang bảng đang đá, đọc phút và tỷ số trước khi có bàn.',
    'about' => 'Bảng livescore xếp theo giải, làm mới liên tục khi bóng còn lăn.',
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
            'football/fixtures/{0}.json',
            'football/hot.json',
            'football/leagues.json',
            'football/live.json',
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'dang-da',
        ),
        'fixtures' => array(
            'page' => 'lich-bong-da',
        ),
        'results' => array(
            'page' => 'da-ket-thuc',
        ),
        'standings' => array(
            'page' => 'bxh',
        ),
        'leagues' => array(
            'page' => 'danh-sach-giai',
        ),
        'league' => array(
            'page' => 'trang-giai',
        ),
        'match' => array(
            'page' => 'chi-tiet-tran',
        ),
        'team' => array(
            'page' => 'cau-lac-bo',
        ),
        'scorers' => array(
            'page' => 'chan-sut',
        ),
        'stats' => array(
            'page' => 'con-so',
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
    'content' => '041da5e6acf6',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
