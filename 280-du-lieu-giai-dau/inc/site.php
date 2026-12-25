<?php
defined('ABSPATH') || exit;

const S194_STORE = '280-du-lieu-giai-dau';
const S194_SITE = array(
    'brand' => 'Danh Bạ Giải',
    'color' => '#fab005',
    'title' => 'Dữ liệu giải đấu bóng đá xếp theo vần | Danh Bạ Giải',
    'desc' => 'Tra dữ liệu giải đấu bóng đá như tra danh bạ: chọn chữ cái, chọn nước, mở giải để xem mã giải, lịch, bảng điểm, chân sút và số liệu cả mùa.',
    'about' => 'Danh Bạ Giải xếp mọi giải có trong nguồn theo quốc gia và chữ cái đầu, mỗi giải một dòng, một mã.',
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
        'modules/apidocs',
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
            'football/standings/135.json',
            'football/standings/140.json',
            'football/standings/2.json',
            'football/standings/39.json',
            'football/standings/78.json',
        ),
        'leagues' => array(
            2,
            39,
            78,
            135,
            140,
        ),
    ),
    'views' => array(
        'api-docs' => array(
            'page' => 'kham-pha-du-lieu',
        ),
        'schema' => array(
            'page' => 'cau-truc-dong-tran',
        ),
        'api-status' => array(
            'page' => 'tinh-trang-nguon',
        ),
        'leagues' => array(
            'page' => 'danh-sach-giai',
        ),
        'standings' => array(
            'page' => 'thu-hang',
        ),
        'stats' => array(
            'page' => 'con-so',
        ),
        'scorers' => array(
            'page' => 'chan-sut',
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
    'content' => '7bba4251c563',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
