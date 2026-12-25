<?php
defined('ABSPATH') || exit;

const S111_STORE = '160-lich-thi-dau-bong-da';
const S111_SITE = array(
    'brand' => 'Lịch Cỏ',
    'color' => '#0b6e4f',
    'title' => 'Lịch Cỏ | Lịch thi đấu bóng đá theo buổi',
    'desc' => 'Tra trận rạng sáng, ngày bóng lăn và kết quả sau hiệp phụ theo giờ Việt Nam.',
    'about' => 'Lịch Cỏ xếp trận đấu như một cuốn lịch bàn: mở đúng ngày, nhìn khung giờ, chọn trận hợp giờ rảnh. Mọi giờ đều là giờ Việt Nam.',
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
        ),
    ),
    'views' => array(
        'fixtures' => array(
            'page' => 'lich-da-bong',
        ),
        'live' => array(
            'page' => 'dang-da',
        ),
        'results' => array(
            'page' => 'ket-qua',
        ),
        'standings' => array(
            'page' => 'bang-diem',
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
        'lien-he' => array(
            'view' => 'contact',
            'page' => 'lien-he',
        ),
        'nguon-du-lieu' => array(
            'view' => 'source',
            'page' => 'nguon-du-lieu',
        ),
    ),
    'content' => 'ebfc89437cfa',
    'owners' => array(
        'bd' => '106-bongdalu-child',
        'ck' => '272-cakhia',
        'xs' => '207-xoso',
        'xoso' => '163-xoso-pro',
        'sm' => '154-7m',
    ),
);
