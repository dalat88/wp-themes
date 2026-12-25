<?php
defined('ABSPATH') || exit;

const S102_STORE = '192-ty-so-bong-da-truc-tuyen';
const S102_SITE = array(
    'brand' => 'Tỷ Số Xanh',
    'color' => '#1b1a17',
    'title' => 'Tỷ Số Xanh | Bảng tỷ số bóng đá trực tuyến theo giờ Việt Nam',
    'desc' => 'Tìm đội nhà và đội khách trên bảng lật Tỷ Số Xanh, tra giờ bóng lăn và xem những trận đã kết thúc trong ngày.',
    'about' => 'Tỷ Số Xanh xếp các trận trong ngày lên một bảng chung, đọc từ trái sang phải như bảng giờ ở nhà ga.',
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
            'football/standings/39.json',
        ),
    ),
    'views' => array(
        'live' => array(
            'page' => 'truc-tiep',
        ),
        'fixtures' => array(
            'page' => 'lich-dau',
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
        'odds' => array(
            'page' => 'ty-le-1x2',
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
    'content' => '64f509e6c6f9',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
