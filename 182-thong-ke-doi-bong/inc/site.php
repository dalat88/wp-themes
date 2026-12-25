<?php
defined('ABSPATH') || exit;

const S128_STORE = '182-thong-ke-doi-bong';
const S128_SITE = array(
    'brand' => 'Phòng Thay Đồ',
    'color' => '#27496d',
    'title' => 'Phòng Thay Đồ | Thống kê đội bóng theo sân và giải',
    'desc' => 'Mở tủ từng câu lạc bộ để so bàn thắng, bàn thua, trận sạch lưới và thành tích sân nhà với sân khách.',
    'about' => 'Phòng Thay Đồ cất số liệu của mỗi câu lạc bộ trong một ngăn tủ riêng. Mở cửa ra là thấy đội ấy đá thế nào cả mùa.',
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
            'football/standings/340.json',
            'football/standings/39.json',
            'football/standings/61.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            39,
            61,
            78,
            135,
            140,
            340,
        ),
    ),
    'views' => array(
        'stats' => array(
            'page' => 'con-so',
        ),
        'form' => array(
            'page' => 'phong-do',
        ),
        'standings' => array(
            'page' => 'bang-xep-hang',
        ),
        'h2h' => array(
            'page' => 'doi-dau',
        ),
        'fixtures' => array(
            'page' => 'lich-thi-dau',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => 'eec944f02b13',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
